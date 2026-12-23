<?php

namespace App\Providers;

use App\Contracts\AiClient;
use App\Enums\FeedbackStatus;
use App\Enums\SuggestionStatus;
use App\Models\DtmTest;
use App\Models\Feedback;
use App\Models\Grade;
use App\Models\LanguageExamTest;
use App\Models\Science;
use App\Models\SertifikatTest;
use App\Models\Suggestion;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Repositories\BookRepository;
use App\Repositories\Contracts\BookRepositoryInterface;
use App\Repositories\Contracts\DtmTestRepositoryInterface;
use App\Repositories\Contracts\LanguageExamTestRepositoryInterface;
use App\Repositories\Contracts\LessonRepositoryInterface;
use App\Repositories\Contracts\SectionRepositoryInterface;
use App\Repositories\Contracts\SertifikatTestRepositoryInterface;
use App\Repositories\Contracts\TopicRepositoryInterface;
use App\Repositories\Contracts\TopicTestRepositoryInterface;
use App\Repositories\DtmTestRepository;
use App\Repositories\LanguageExamTestRepository;
use App\Repositories\LessonRepository;
use App\Repositories\SectionRepository;
use App\Repositories\SertifikatTestRepository;
use App\Repositories\TopicRepository;
use App\Repositories\TopicTestRepository;
use App\Services\Ai\ClaudeClientFactory;
use App\Services\Ai\GeminiClient;
use App\Services\ReferenceDataService;
use App\Services\TeacherStudentService;
use App\Services\TestQuestionImageService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\LocaleUpdated;
use Illuminate\Pagination\Paginator;
use Illuminate\Session\CacheBasedSessionHandler;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use WeakMap;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(SectionRepositoryInterface::class, SectionRepository::class);
        $this->app->bind(TopicRepositoryInterface::class, TopicRepository::class);
        $this->app->bind(LessonRepositoryInterface::class, LessonRepository::class);
        $this->app->bind(TopicTestRepositoryInterface::class, TopicTestRepository::class);
        $this->app->bind(DtmTestRepositoryInterface::class, DtmTestRepository::class);
        $this->app->bind(SertifikatTestRepositoryInterface::class, SertifikatTestRepository::class);
        $this->app->bind(LanguageExamTestRepositoryInterface::class, LanguageExamTestRepository::class);
        $this->app->bind(BookRepositoryInterface::class, BookRepository::class);

        // SI provayderi: foydalanuvchi o'z Claude kalitini ulagan bo'lsa — uning Claude'i,
        // aks holda platformaning SI'si (Gemini).
        $this->app->bind(AiClient::class, function ($app) {
            $user = $app['auth']->user();

            return $user?->hasOwnClaudeKey()
                ? $app->make(ClaudeClientFactory::class)->make($user->claude_api_key)
                : $app->make(GeminiClient::class);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');
        Paginator::defaultSimpleView('partials.pagination');

        $this->useLatinUzbekDates();

        $this->guardAgainstLazyLoading();

        $this->deleteQuestionImagesOnCascade();

        $this->forgetTeacherResultsCacheOnChange();
        $this->forgetReferenceDataCacheOnChange();
        $this->shareAdminNavigationCounts();
        $this->registerFailoverSessionDriver();

        // Claude (MCP) ulanishida foydalanuvchiga ko'rsatiladigan ruxsat sahifasi.
        Passport::authorizationView(fn (array $parameters) => view('mcp.authorize', $parameters));
    }

    /**
     * Carbon'ning "uz" lokali kirillcha ("2 кун аввал") — sayt lotin yozuvida,
     * shuning uchun sanalar "uz_Latn" lokalida chiqadi ("2 kun avval").
     */
    protected function useLatinUzbekDates(): void
    {
        $apply = function (string $locale): void {
            $dateLocale = $locale === 'uz' ? 'uz_Latn' : $locale;
            Carbon::setLocale($dateLocale);
            CarbonImmutable::setLocale($dateLocale);
        };

        Event::listen(LocaleUpdated::class, fn (LocaleUpdated $event) => $apply($event->locale));
        $apply($this->app->getLocale());
    }

    /**
     * N+1 so'rovlarni erta ushlash: production'dan tashqarida lazy loading
     * taqiqlanadi. Testlarda bu exception tashlaydi, mahalliy muhitda esa
     * sahifa ishlashda davom etadi va buzilish faqat logga yoziladi.
     */
    /**
     * O'qituvchi panelidagi o'quvchilar natijalari keshda turadi
     * (TeacherStudentService::studentsForTeacher). Yakunlangan urinish
     * saqlansa/baholansa/o'chirilsa yoki testning o'zi o'zgarsa — o'sha
     * o'qituvchining keshi tranzaksiya tugagach tozalanadi. Davom etayotgan
     * (in_progress) urinishlarning qoralama saqlanishi keshga tegmaydi.
     */
    protected function forgetTeacherResultsCacheOnChange(): void
    {
        $forgetForAttempt = function (TestAttempt $attempt): void {
            if ($attempt->status !== 'submitted' && $attempt->getOriginal('status') !== 'submitted') {
                return;
            }

            $teacherId = $attempt->loadMissing('testable')->testable?->user_id;
            DB::afterCommit(fn () => TeacherStudentService::forgetCache($teacherId));
        };

        TestAttempt::saved($forgetForAttempt);
        TestAttempt::deleted($forgetForAttempt);

        foreach ([TopicTest::class, DtmTest::class, SertifikatTest::class, LanguageExamTest::class] as $testModel) {
            $forgetForTest = fn (Model $test) => DB::afterCommit(fn () => TeacherStudentService::forgetCache($test->user_id));
            $testModel::saved($forgetForTest);
            $testModel::deleted($forgetForTest);
        }
    }

    /**
     * Fan yoki sinf qo'shilsa/o'zgarsa/o'chirilsa — keshlangan ro'yxatlar
     * (ReferenceDataService) darhol tozalanadi, TTL kutilmaydi.
     */
    protected function forgetReferenceDataCacheOnChange(): void
    {
        $forget = fn () => DB::afterCommit(fn () => app(ReferenceDataService::class)->forget());

        foreach ([Science::class, Grade::class] as $model) {
            $model::saved($forget);
            $model::deleted($forget);
        }
    }

    /**
     * Admin menyusidagi "yangi" belgilari — so'rovlar Blade ichida emas, shu yerda.
     */
    protected function shareAdminNavigationCounts(): void
    {
        View::composer('layouts.admin', function ($view): void {
            $view->with([
                'pendingFeedbackCount' => Feedback::where('status', FeedbackStatus::Pending)->count(),
                'newSuggestionCount' => Suggestion::where('status', SuggestionStatus::New)->count(),
            ]);
        });
    }

    /**
     * SESSION_DRIVER=failover — sessiyalar Redis'da (alohida bazada) turadi,
     * Redis ishlamay qolsa `session_failover` kesh ombori orqali bazaga o'tadi.
     */
    protected function registerFailoverSessionDriver(): void
    {
        Session::extend('failover', fn ($app) => new CacheBasedSessionHandler(
            $app['cache']->store(config('session.store') ?: 'session_failover'),
            (int) config('session.lifetime'),
        ));
    }

    protected function guardAgainstLazyLoading(): void
    {
        Model::preventLazyLoading(! $this->app->environment('production'));

        if (! $this->app->runningUnitTests()) {
            Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation): void {
                Log::warning('N+1: lazy loading ['.$relation.'] on ['.$model::class.']', [
                    'url' => request()->fullUrl(),
                ]);
            });
        }
    }

    /**
     * Mavzu yoki foydalanuvchi o'chirilsa, ularning testlari baza darajasida (cascade)
     * o'chadi va savol rasmlari diskda qolib ketardi. Shuning uchun o'chirishdan oldin
     * aynan shu testlarning rasmlari yig'iladi va o'chirish muvaffaqiyatli bo'lgach,
     * faqat ular diskdan o'chiriladi.
     */
    protected function deleteQuestionImagesOnCascade(): void
    {
        $pendingImages = new WeakMap;
        $questionImages = fn (): TestQuestionImageService => app(TestQuestionImageService::class);

        $owners = [
            Topic::class => 'topic_id',
            User::class => 'user_id',
        ];

        foreach ($owners as $model => $column) {
            $model::deleting(function (Model $owner) use ($pendingImages, $questionImages, $column) {
                $pendingImages[$owner] = $questionImages()->imagesOfTestsWhere($column, $owner->getKey());
            });

            $model::deleted(function (Model $owner) use ($pendingImages, $questionImages) {
                $questionImages()->delete($pendingImages[$owner] ?? []);
                unset($pendingImages[$owner]);
            });
        }
    }
}
