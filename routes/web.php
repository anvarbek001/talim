<?php

use App\Http\Controllers\AiConnectionController;
use App\Http\Controllers\AnagrammaPlayController;
use App\Http\Controllers\Auth\ChooseRoleController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ClaudeGuideController;
use App\Http\Controllers\ClickPaymentController;
use App\Http\Controllers\DtmTrialController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GamePlayController;
use App\Http\Controllers\GroupInviteController;
use App\Http\Controllers\GuestAiTrialController;
use App\Http\Controllers\InteractiveTopicController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LessonFileController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlatformLinkController;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\PublicStorageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPurchaseController;
use App\Http\Controllers\StudentTeacherController;
use App\Http\Controllers\StudentTestController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TelegramLinkController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\YesNoPlayController;
use App\Http\Controllers\YoutubeAuthController;
use App\Http\Controllers\YoutubeGuideController;
use App\Models\PlatformClick;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->middleware('public.locale:uz')->name('welcome');

// Ochiq sahifalar (ro'yxatdan o'tmasdan) — o'zbekcha prefiksiz, ruscha /ru bilan.
// Ikkalasi ham bir xil controller'ga boradi, til SetPublicLocale orqali o'rnatiladi
// (qarang: App\Support\Localized — hreflang va tilga mos havolalar).
$publicPages = function (): void {
    Route::get('/fanlar', [PublicCatalogController::class, 'index'])->name('catalog.index');
    Route::get('/fan/{slug}', [PublicCatalogController::class, 'science'])->name('catalog.science');
    Route::get('/oqituvchi/{teacher}', [PublicCatalogController::class, 'teacher'])->name('catalog.teacher');
    Route::get('/dars/{lesson}', [PublicCatalogController::class, 'lesson'])->name('catalog.lesson');
    Route::get('/narxlar', [PricingController::class, 'index'])->name('pricing');
    Route::get('/dtm-sinov', [DtmTrialController::class, 'index'])->name('dtm-trial');
};

Route::middleware('public.locale:uz')->group($publicPages);
Route::prefix('ru')->name('ru.')->middleware('public.locale:ru')->group(function () use ($publicPages): void {
    Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
    $publicPages();
});

// Kabinetdagi til almashtirgich (uz/ru).
Route::post('/locale', LocaleController::class)->middleware('throttle:20,1')->name('locale.switch');

// Bosh sahifadagi "SI'ni sinab ko'ring" — mehmonlar uchun (kunlik chegara controller ichida).
Route::post('/si-sinov', GuestAiTrialController::class)
    ->middleware('throttle:6,1')
    ->name('guest-ai-trial');

Route::post('/feedback', [FeedbackController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('feedback.store');

// Panel navbaridagi "Taklif / kamchilik" tugmasi — faqat tizimga kirganlar uchun.
Route::post('/suggestions', [SuggestionController::class, 'store'])
    ->middleware(['auth', 'throttle:10,10'])
    ->name('suggestions.store');

// Yuklangan rasmlar: `storage` havolasi veb-ildizda bo'lmasa ham ko'rinishi uchun.
// Sessiya kerak emas, shuning uchun "web" guruhisiz ishlaydi.
Route::get('/storage/{path}', PublicStorageController::class)
    ->where('path', '.*')
    ->withoutMiddleware('web')
    ->name('public-storage');

// SEO: qidiruv tizimlari uchun sitemap (qarang: SitemapController).
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Investorlar uchun loyiha taqdimoti (PDF brauzerda darhol ochiladi).
Route::get('/taqdimot', PresentationController::class)->name('presentation');

// Huquqiy hujjatlar — ommaviy, kirish talab qilinmaydi.
Route::controller(LegalController::class)->group(function () {
    Route::get('/oferta', 'offer')->name('legal.offer');
    Route::get('/maxfiylik-siyosati', 'privacy')->name('legal.privacy');
    Route::get('/foydalanish-shartlari', 'terms')->name('legal.terms');
});

Route::controller(TeacherController::class)->group(function () {
    Route::get('/dashboard', 'index')->middleware(['auth', 'verified', 'platform', 'role:teacher,inspector'])->name('dashboard');
});
Route::controller(StudentController::class)->group(function () {
    Route::get('/student_dashboard', 'index')->middleware(['auth', 'verified', 'platform', 'role:student'])->name('student_dashboard');
});

// Roli yo'q hisob shu yerda o'quvchi/o'qituvchi rolini tanlaydi.
Route::controller(ChooseRoleController::class)->middleware(['auth', 'platform'])->group(function () {
    Route::get('/role/choose', 'show')->name('role.choose');
    Route::post('/role/choose', 'store')->name('role.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/subscription-price', [ProfileController::class, 'updateSubscriptionPrice'])->name('profile.subscription-price');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Claude konnektori qo'llanmasi: kim ulay oladi va qanday ulanadi (o'ngdagi yumaloq tugma).
    Route::get('/claude-ulash', ClaudeGuideController::class)->middleware('platform')->name('claude-guide');

    // Video dars uchun YouTube sozlamasi yo'riqnomasi (avval tashqi havola edi).
    Route::get('/yoriqnoma/youtube', YoutubeGuideController::class)->middleware('platform')->name('guides.youtube');

    // O'z Claude API kalitini ulash — ulangan bo'lsa SI uning kaliti orqali ishlaydi.
    Route::controller(AiConnectionController::class)->middleware('claude.connect')->prefix('ai/connection')->name('ai-connection.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->middleware('throttle:10,10')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
    });
});

// Video darslar — feature-flag orqali boshqariladi (config/features.php: lessons_enabled).
Route::controller(LessonController::class)->middleware(['auth', 'lessons.enabled', 'platform', 'role:teacher,inspector'])->group(function () {
    Route::get('/lesson', 'index')->name('lesson');
    Route::post('/lesson', 'store')->name('lessons.store');
    Route::get('/my-lessons', 'myLessons')->name('lessons.mine');
    Route::put('/my-lessons/{lesson}', 'update')->name('lessons.update');
});

Route::get('/lesson-files/{lessonFile}/stream', [LessonFileController::class, 'stream'])
    ->middleware('lessons.enabled')
    ->name('lesson-files.stream');

// Video havolasini (thumbnail/embed) sahifa HTML'ida oldindan yozmaslik
// uchun — JS shu ikkalasidan kerak bo'lganda so'raydi (qarang: LessonFile::embedUrl(),
// LessonFileController::assertCanView()).
Route::get('/lesson-files/{lessonFile}/thumbnail', [LessonFileController::class, 'thumbnail'])
    ->middleware('lessons.enabled')
    ->name('lesson-files.thumbnail');
Route::get('/lesson-files/{lessonFile}/embed', [LessonFileController::class, 'embed'])
    ->middleware('lessons.enabled')
    ->name('lesson-files.embed');

// Bir martalik YouTube OAuth avtorizatsiyasi — YOUTUBE_REFRESH_TOKEN shu orqali
// olinadi (qarang: YoutubeUploadService, UploadLessonVideoToYoutube). Faqat
// admin kira oladi, chunki callback() xom refresh tokenni ekranga chiqaradi.
Route::controller(YoutubeAuthController::class)->middleware(['auth', 'admin'])->prefix('youtube')->name('youtube.')->group(function () {
    Route::get('/authorize', 'redirect')->name('authorize');
    Route::get('/callback', 'callback')->name('callback');
});

Route::middleware(['auth'])->group(function () {

    // ================================================================
    // O'QITUVCHI VA O'QUVCHILAR UCHUN bo'limi — OTM hisoblari kira olmaydi.
    // ================================================================
    Route::middleware('platform')->group(function () {
        // Hisobni Telegram botga ulash (vazifa va takrorlash eslatmalari uchun).
        Route::controller(TelegramLinkController::class)->prefix('telegram/connect')->name('telegram-link.')->group(function () {
            Route::get('/', 'redirect')->middleware('throttle:10,1')->name('redirect');
            Route::delete('/', 'destroy')->name('destroy');
        });

        // Kitob yuklash/tahrirlash — o'qituvchi; o'qish (view/stream/page) — hamma.
        Route::controller(BookController::class)->middleware('role:teacher,inspector')->group(function () {
            Route::get('/books', 'index')->name('book');
            Route::post('/books', 'store')->name('books.store');
            Route::get('/my-books', 'myBooks')->name('books.mine');
            Route::get('/books/{book}/edit', 'edit')->name('books.edit');
            Route::put('/books/{book}', 'update')->name('books.update');
            Route::delete('/books/{book}', 'destroy')->name('books.destroy');
        });

        Route::controller(BookController::class)->group(function () {
            Route::get('/books/{book}/view', 'view')->name('books.view');
            Route::get('/books/{book}/files/{bookFile}/stream', 'stream')->name('books.stream');
            Route::get('/books/{book}/files/{bookFile}/page/{page}', 'page')->whereNumber('page')->name('books.page');
            Route::get('/books/{book}/files/{bookFile}/pages', 'pages')->name('books.pages');
        });

        // O'qituvchi kontenti: bo'limlar, mavzular va testlar.
        Route::middleware('role:teacher,inspector')->group(base_path('routes/teacher-content.php'));

        Route::controller(StudentTestController::class)->group(function () {
            Route::get('/student/tests', 'index')->name('student-tests.index');
            Route::post('/student/tests/{type}/{id}', 'start')->name('student-tests.start');
            Route::get('/student/tests/attempts/{attempt}', 'show')->name('student-tests.show');
            Route::post('/student/tests/attempts/{attempt}/draft', 'saveDraft')
                ->middleware('throttle:120,1')
                ->name('student-tests.draft');
            Route::post('/student/tests/attempts/{attempt}/submit', 'submit')->name('student-tests.submit');
            Route::get('/student/tests/attempts/{attempt}/result', 'result')->name('student-tests.result');
        });

        // O'quvchi kabineti sahifalari.
        Route::middleware('role:student')->group(base_path('routes/student.php'));

        // Interaktiv mavzular — o'qituvchi va o'quvchi uchun umumiy animatsiyalar.
        Route::controller(InteractiveTopicController::class)->middleware('role:teacher,inspector,student')->prefix('interaktiv-mavzular')->name('interactive.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/fan/{science}', 'science')->name('science');
            Route::get('/fan/{science}/{grade}', 'grade')->whereNumber('grade')->name('grade');
            Route::get('/fan/{science}/{grade}/{number}', 'lesson')->whereNumber(['grade', 'number'])->name('lesson');
            Route::get('/{topic}', 'show')->name('show');
        });

    });

    // Umumiy (ikkala bo'lim uchun): to'lovlar tarixi va hisobni to'ldirish.
    Route::controller(PaymentController::class)->middleware('auth')->group(function () {
        Route::get('/payments', 'index')->name('payments.index');
    });

    Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(base_path('routes/admin.php'));

    Route::middleware('platform')->group(function () {
        Route::controller(StudentPurchaseController::class)->middleware('auth')->group(function () {
            Route::post('/student/purchases/{type}/{id}', 'store')->name('student-purchases.store');
        });

        // O'qituvchi kabineti sahifalari.
        Route::middleware('role:teacher,inspector')->group(base_path('routes/teacher.php'));

        // O'quvchi o'qituvchilarni ko'radi va ularga shu yerdan obuna bo'ladi.
        Route::get('/student/teachers', [StudentTeacherController::class, 'index'])->middleware('role:student')->name('student-teachers.index');

        // Guruhlar va jonli darslar — feature-flag orqali boshqariladi (config/features.php: live_lessons_enabled).
        Route::middleware(['auth', 'live.enabled'])->group(base_path('routes/live.php'));

    });

    // ================================================================
    // OTMLAR UCHUN bo'limi — faqat university_id bor hisoblar kira oladi.
    // ================================================================
    Route::middleware('university')->group(base_path('routes/university.php'));

    // ================================================================
    // QIZIQARLI DARSLAR (anagramma, ha/yo'q) — OTM va o'qituvchilar uchun umumiy.
    // ================================================================
    Route::middleware('interesting')->group(base_path('routes/interesting.php'));
});

// Taklif havolasi mehmonlarga ham ko'rinadi (auth ular qo'shilmoqchi bo'lganda so'raladi).
Route::get('/invites/{code}', [GroupInviteController::class, 'show'])
    ->middleware('live.enabled')
    ->name('group-invites.show');
Route::post('/invites/{code}/accept', [GroupInviteController::class, 'accept'])
    ->middleware(['live.enabled', 'auth', 'platform'])
    ->name('group-invites.accept');

Route::controller(ClickPaymentController::class)->prefix('payments/click')->name('click.')->group(function () {
    Route::post('/prepare', 'prepare')->name('prepare');
    Route::post('/complete', 'complete')->name('complete');
    Route::post('/pay/{type}/{id}', 'pay')->name('pay');
    Route::post('/topup', 'topUp')->name('topup');
});

Route::get('/play/anagramma/{token}', [AnagrammaPlayController::class, 'show'])->name('anagramma.play');
Route::post('/play/anagramma/{token}/result', [AnagrammaPlayController::class, 'finish'])
    ->middleware('throttle:30,1')
    ->name('anagramma.finish');

Route::get('/play/game/{token}', [GamePlayController::class, 'show'])->name('games.play');
Route::post('/play/game/{token}/result', [GamePlayController::class, 'finish'])
    ->middleware('throttle:30,1')
    ->name('games.finish');

Route::get('/play/yesno/{token}', [YesNoPlayController::class, 'show'])->name('yesno.play');
Route::post('/play/yesno/{token}/start', [YesNoPlayController::class, 'start'])
    ->middleware('throttle:20,1')->name('yesno.start');
Route::post('/play/yesno/{token}/answer', [YesNoPlayController::class, 'answer'])
    ->middleware('throttle:120,1')->name('yesno.answer');
Route::post('/play/yesno/{token}/next', [YesNoPlayController::class, 'next'])
    ->middleware('throttle:120,1')->name('yesno.next');

require __DIR__.'/auth.php';

// Ijtimoiy tarmoqlarga qo'yiladigan havolalar: qaysi platformadan nechta odam kirgani sanaladi.
Route::get('/{platform}', PlatformLinkController::class)
    ->whereIn('platform', array_keys(PlatformClick::PLATFORMS))
    ->name('platform-link');

// Topilmagan manzillar "web" guruhidan o'tsa, 404 sahifasi tanlangan tilda va kirgan holatda chiqadi.
Route::fallback(fn () => abort(404));
