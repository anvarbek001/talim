<?php

use App\Http\Controllers\Admin\AiSettingController as AdminAiSettingController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\PlatformProfitController as AdminPlatformProfitController;
use App\Http\Controllers\Admin\PurchaseController as AdminPurchaseController;
use App\Http\Controllers\Admin\SuggestionController as AdminSuggestionController;
use App\Http\Controllers\Admin\TeacherPayoutController as AdminTeacherPayoutController;
use App\Http\Controllers\Admin\TestController as AdminTestController;
use App\Http\Controllers\Admin\TrafficController as AdminTrafficController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiConnectionController;
use App\Http\Controllers\AiGameController;
use App\Http\Controllers\AiInsightsController;
use App\Http\Controllers\AnagrammaController;
use App\Http\Controllers\AnagrammaPlayController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ClaudeGuideController;
use App\Http\Controllers\ClickPaymentController;
use App\Http\Controllers\DarsController;
use App\Http\Controllers\DtmTestController;
use App\Http\Controllers\DtmTrialController;
use App\Http\Controllers\FanController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GamePlayController;
use App\Http\Controllers\GameSetController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupInviteController;
use App\Http\Controllers\GroupPlanController;
use App\Http\Controllers\GuestAiTrialController;
use App\Http\Controllers\GuruhController;
use App\Http\Controllers\InterestingLessonController;
use App\Http\Controllers\LanguageExamTestController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LessonFileController;
use App\Http\Controllers\LiveSessionController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlatformLinkController;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SertifikatTestController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StudentBookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentGroupController;
use App\Http\Controllers\StudentLessonController;
use App\Http\Controllers\StudentPaymentController;
use App\Http\Controllers\StudentPurchaseController;
use App\Http\Controllers\StudentStatisticsController;
use App\Http\Controllers\StudentTeacherController;
use App\Http\Controllers\StudentTestController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\TeacherAiController;
use App\Http\Controllers\TeacherAiCurriculumController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherPlanController;
use App\Http\Controllers\TeacherStudentController;
use App\Http\Controllers\TeacherSubscriptionController;
use App\Http\Controllers\TeacherWalletController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\TopicTestController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\UniversityStydentsController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\YesNoController;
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
    Route::get('/dashboard', 'index')->middleware(['auth', 'verified', 'platform'])->name('dashboard');
});
Route::controller(StudentController::class)->group(function () {
    Route::get('/student_dashboard', 'index')->middleware(['auth', 'verified', 'platform'])->name('student_dashboard');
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
Route::controller(LessonController::class)->middleware(['lessons.enabled', 'platform'])->group(function () {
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
        Route::controller(BookController::class)->group(function () {
            Route::get('/books', 'index')->name('book');
            Route::post('/books', 'store')->name('books.store');
            Route::get('/my-books', 'myBooks')->name('books.mine');
            Route::get('/books/{book}/edit', 'edit')->name('books.edit');
            Route::put('/books/{book}', 'update')->name('books.update');
            Route::delete('/books/{book}', 'destroy')->name('books.destroy');
            Route::get('/books/{book}/view', 'view')->name('books.view');
            Route::get('/books/{book}/files/{bookFile}/stream', 'stream')->name('books.stream');
            Route::get('/books/{book}/files/{bookFile}/page/{page}', 'page')->whereNumber('page')->name('books.page');
            Route::get('/books/{book}/files/{bookFile}/pages', 'pages')->name('books.pages');
        });

        Route::controller(SectionController::class)->group(function () {
            Route::post('/section', 'store')->name('sections.store');
            Route::post('/section/find', 'find')->name('section.find');
            Route::put('/section/{section}', 'update')->name('sections.update');
        });

        Route::controller(TopicController::class)->group(function () {
            Route::get('/topics', 'index')->name('topics.index');
            Route::put('/topic/update/{id}', 'update')->name('topic.update');
            Route::delete('/topic/delete/{topic}', 'delete')->name('topic.delete');
        });

        Route::controller(TopicTestController::class)->group(function () {
            Route::get('/tests', 'index')->name('tests.index');
            Route::get('/tests/questions-template', 'questionsTemplate')->name('tests.questions-template');
            Route::get('/tests/questions-template-word', 'questionsTemplateWord')->name('tests.questions-template-word');
            Route::post('/tests/topic', 'store')->name('topic-tests.store');
            Route::put('/tests/topic/{topicTest}', 'update')->name('topic-tests.update');
            Route::delete('/tests/topic/{topicTest}', 'destroy')->name('topic-tests.destroy');
        });

        Route::controller(DtmTestController::class)->group(function () {
            Route::post('/tests/dtm', 'store')->name('dtm-tests.store');
            Route::put('/tests/dtm/{dtmTest}', 'update')->name('dtm-tests.update');
            Route::delete('/tests/dtm/{dtmTest}', 'destroy')->name('dtm-tests.destroy');
        });

        Route::controller(SertifikatTestController::class)->group(function () {
            Route::post('/tests/sertifikat', 'store')->name('sertifikat-tests.store');
            Route::put('/tests/sertifikat/{sertifikatTest}', 'update')->name('sertifikat-tests.update');
            Route::delete('/tests/sertifikat/{sertifikatTest}', 'destroy')->name('sertifikat-tests.destroy');
        });

        Route::controller(LanguageExamTestController::class)->group(function () {
            Route::post('/tests/language-exam', 'store')->name('language-exam-tests.store');
            Route::put('/tests/language-exam/{languageExamTest}', 'update')->name('language-exam-tests.update');
            Route::delete('/tests/language-exam/{languageExamTest}', 'destroy')->name('language-exam-tests.destroy');
        });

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

        // Video darslar — feature-flag orqali boshqariladi (config/features.php: lessons_enabled).
        Route::controller(StudentLessonController::class)->middleware('lessons.enabled')->group(function () {
            Route::get('/student/lessons', 'index')->name('student-lessons.index');
            Route::get('/student/lessons/science/{science}', 'teachers')->name('student-lessons.teachers');
            Route::get('/student/lessons/science/{science}/teacher/{teacher}', 'byTeacher')->name('student-lessons.by-teacher');
            Route::get('/student/lessons/watch/{lesson}', 'show')->name('student-lessons.show');
            Route::post('/student/lessons/watch/{lesson}/save', 'toggleSave')->name('student-lessons.save');
        });

        Route::controller(StudentBookController::class)->group(function () {
            Route::get('/student/books', 'index')->name('student-books.index');
        });

        Route::controller(StudentStatisticsController::class)->group(function () {
            Route::get('/student/statistics', 'index')->name('student-statistics.index');
        });

        // SI: o'quvchining shaxsiy tahlili va "Nega xato?" izohlari (config/features.php: ai_enabled).
        Route::controller(AiInsightsController::class)->middleware(['auth', 'ai.enabled'])->group(function () {
            Route::post('/student/statistics/ai-analysis', 'studentAnalysis')->name('student-ai.analysis');
            Route::post('/student/tests/attempts/{attempt}/answers/{answer}/ai-explain', 'explainMistake')->name('student-ai.explain');
        });

        Route::controller(StudentPaymentController::class)->middleware('auth')->group(function () {
            Route::get('/student/payments', 'index')->name('student-payments.index');
        });

    });

    // Umumiy (ikkala bo'lim uchun): to'lovlar tarixi va hisobni to'ldirish.
    Route::controller(PaymentController::class)->middleware('auth')->group(function () {
        Route::get('/payments', 'index')->name('payments.index');
    });

    Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/trafik', AdminTrafficController::class)->name('traffic');
        Route::get('/foyda', AdminPlatformProfitController::class)->name('profit');

        // Sun'iy intellektni hamma uchun yoqish/o'chirish.
        Route::put('/ai', [AdminAiSettingController::class, 'update'])->name('ai.update');

        Route::controller(AdminUserController::class)->prefix('users')->name('users.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{user}', 'update')->name('update');
            Route::delete('/{user}', 'destroy')->name('destroy');
        });

        Route::controller(AdminBookController::class)->prefix('books')->name('books.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/{book}', 'update')->name('update');
            Route::delete('/{book}', 'destroy')->name('destroy');
        });

        // Video darslar — feature-flag orqali boshqariladi (config/features.php: lessons_enabled).
        Route::controller(AdminLessonController::class)->middleware('lessons.enabled')->prefix('lessons')->name('lessons.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/{lesson}', 'update')->name('update');
            Route::delete('/{lesson}', 'destroy')->name('destroy');
        });

        Route::controller(AdminTestController::class)->prefix('tests')->name('tests.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::delete('/topic/{topicTest}', 'destroyTopic')->name('topic.destroy');
            Route::delete('/dtm/{dtmTest}', 'destroyDtm')->name('dtm.destroy');
            Route::delete('/sertifikat/{sertifikatTest}', 'destroySertifikat')->name('sertifikat.destroy');
            Route::delete('/language-exam/{languageExamTest}', 'destroyLanguageExam')->name('language-exam.destroy');
        });

        Route::controller(AdminPurchaseController::class)->prefix('purchases')->name('purchases.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::delete('/{purchase}', 'destroy')->name('destroy');
        });

        Route::controller(AdminTransactionController::class)->prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', 'index')->name('index');
        });

        // Bosh sahifadagi fikr-mulohazalar moderatsiyasi.
        Route::controller(AdminFeedbackController::class)->prefix('feedback')->name('feedback.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{feedback}', 'update')->name('update');
            Route::patch('/{feedback}/status', 'updateStatus')->name('status');
            Route::delete('/{feedback}', 'destroy')->name('destroy');
        });

        // Foydalanuvchilar panelidan kelgan taklif va kamchiliklar.
        Route::controller(AdminSuggestionController::class)->prefix('suggestions')->name('suggestions.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::patch('/{suggestion}/status', 'updateStatus')->name('status');
            Route::delete('/{suggestion}', 'destroy')->name('destroy');
        });

        // O'qituvchi daromadlari va ularga berilgan pullar.
        Route::controller(AdminTeacherPayoutController::class)->prefix('teacher-payouts')->name('payouts.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/{teacher}', 'store')->name('store');
            Route::patch('/requests/{payoutRequest}/paid', 'markRequestPaid')->name('requests.paid');
            Route::patch('/requests/{payoutRequest}/reject', 'rejectRequest')->name('requests.reject');
        });
    });

    Route::middleware('platform')->group(function () {
        Route::controller(StudentPurchaseController::class)->middleware('auth')->group(function () {
            Route::post('/student/purchases/{type}/{id}', 'store')->name('student-purchases.store');
        });

        Route::controller(TeacherStudentController::class)->group(function () {
            Route::get('/teacher/students', 'index')->middleware(['auth'])->name('teacher-students.index');
            Route::get('/teacher/students/attempts/{attempt}', 'show')->middleware(['auth'])->name('teacher-students.result');
            Route::post('/teacher/students/attempts/{attempt}/answers/{answer}/grade', 'grade')->middleware(['auth'])->name('teacher-students.grade');
        });

        Route::controller(AiInsightsController::class)->middleware(['auth', 'ai.enabled'])->group(function () {
            Route::post('/teacher/students/ai-analysis', 'teacherAnalysis')->name('teacher-ai.analysis');
            Route::post('/teacher/students/attempts/{attempt}/answers/{answer}/ai-score', 'suggestScore')->name('teacher-ai.score');
        });

        // O'qituvchi o'z oylik obuna narxini shu yerda belgilaydi.
        Route::controller(TeacherSubscriptionController::class)->group(function () {
            Route::get('/teacher/subscription', 'index')->name('teacher-subscription.index');
            Route::put('/teacher/subscription', 'update')->name('teacher-subscription.update');
        });

        // SI bilan test tuzish — sinov rejimi (config/features.php: ai_enabled).
        Route::controller(TeacherAiController::class)->middleware(['auth', 'ai.enabled'])->group(function () {
            Route::get('/teacher/ai/test-generator', 'create')->name('teacher-ai.tests.create');
            Route::post('/teacher/ai/test-generator', 'generate')->name('teacher-ai.tests.generate');
            Route::post('/teacher/ai/test-generator/save', 'save')->name('teacher-ai.tests.save');
        });

        Route::controller(TeacherAiCurriculumController::class)->middleware(['auth', 'ai.enabled'])->group(function () {
            Route::get('/teacher/ai/curriculum', 'create')->name('teacher-ai.curriculum.create');
            Route::post('/teacher/ai/curriculum', 'generate')->name('teacher-ai.curriculum.generate');
            Route::post('/teacher/ai/curriculum/save', 'save')->name('teacher-ai.curriculum.save');
            Route::post('/teacher/ai/curriculum/discard', 'discard')->name('teacher-ai.curriculum.discard');
        });

        // O'qituvchi uchun barcha pullik tariflar (Premium paket + alohida tariflar) bitta sahifada.
        Route::get('/teacher/plans', [TeacherPlanController::class, 'index'])->middleware('auth')->name('teacher-plans.index');

        // O'qituvchi hisobi: balans, to'ldirish, sotuvlardan daromad, berilgan pullar.
        Route::get('/teacher/wallet', [TeacherWalletController::class, 'index'])->name('teacher-wallet.index');
        Route::post('/teacher/wallet/payout-requests', [TeacherWalletController::class, 'storePayoutRequest'])
            ->middleware('throttle:10,1')
            ->name('teacher-wallet.payout-requests.store');

        // O'quvchi o'qituvchilarni ko'radi va ularga shu yerdan obuna bo'ladi.
        Route::get('/student/teachers', [StudentTeacherController::class, 'index'])->name('student-teachers.index');

        // Guruhlar va jonli darslar — feature-flag orqali boshqariladi (config/features.php: live_lessons_enabled).
        Route::middleware(['auth', 'live.enabled'])->group(function () {
            Route::controller(GroupController::class)->group(function () {
                Route::get('/groups', 'index')->name('groups.index');
                Route::get('/groups/create', 'create')->name('groups.create');
                Route::post('/groups', 'store')->name('groups.store');
                Route::get('/groups/{group}', 'show')->name('groups.show');
                Route::post('/groups/{group}/members', 'addMember')->name('groups.members.add');
                Route::delete('/groups/{group}/members/{member}', 'removeMember')->name('groups.members.remove');
                Route::delete('/groups/{group}', 'destroy')->name('groups.destroy');
            });

            Route::get('/student/groups', [StudentGroupController::class, 'index'])->name('student-groups.index');

            Route::get('/teacher/group-plans', [GroupPlanController::class, 'index'])->name('group-plans.index');

            Route::controller(LiveSessionController::class)->group(function () {
                Route::post('/groups/{group}/sessions', 'store')->name('live-sessions.store');
                Route::post('/live-sessions/{liveSession}/start', 'start')->name('live-sessions.start');
                Route::post('/live-sessions/{liveSession}/end', 'end')->name('live-sessions.end');
                Route::post('/live-sessions/{liveSession}/cancel', 'cancel')->name('live-sessions.cancel');
                Route::get('/live-sessions/{liveSession}/room', 'room')->name('live-sessions.room');
                Route::post('/live-sessions/{liveSession}/join', 'join')->name('live-sessions.join');
                Route::post('/live-sessions/{liveSession}/leave', 'leave')->name('live-sessions.leave');
                Route::get('/live-sessions/{liveSession}/status', 'status')->name('live-sessions.status');
            });
        });

    });

    // ================================================================
    // OTMLAR UCHUN bo'limi — faqat university_id bor hisoblar kira oladi.
    // ================================================================
    Route::middleware('university')->group(function () {
        Route::controller(UniversityController::class)->group(function () {
            Route::get('/universities', 'index')->name('universities.index');
            Route::get('/university', 'show')->name('university.show');
        });

        Route::controller(GuruhController::class)->group(function () {
            Route::get('/guruhs', 'index')->name('guruhs.index');
            Route::get('/guruhs/{id}/showStudents', 'showStudents')->name('guruhs.showStudents');
            Route::get('/guruhs/{id}/edit', 'edit')->name('guruhs.edit');
            Route::post('/guruhs/store', 'store')->name('guruhs.store');
            Route::put('/guruhs/{guruh}', 'update')->name('guruhs.update');
            Route::post('/guruhs/{id}/students/import', 'importStudents')->name('students.import');
            Route::delete('/guruhs/{id}/destroy', 'destroy')->name('guruhs.destroy');
            Route::delete('/students/{student}/destroy', 'studentsDestroy')->name('students.destroy');
        });

        Route::controller(UniversityStydentsController::class)->group(function () {
            Route::post('/students/{id}/store', 'store')->name('students.store');
            Route::put('/students/update/{id}', 'update')->name('students.update');
        });

        Route::controller(DarsController::class)->group(function () {
            Route::get('/darses', 'index')->name('darses.index');
        });

        Route::controller(FanController::class)->group(function () {
            Route::post('/fans', 'store')->name('fans.store');
            Route::put('/fans/update/{id}', 'update')->name('fans.update');
            Route::delete('/fans/destroy/{id}', 'destroy')->name('fans.destroy');
            Route::get('/fans/{fan}', 'show')->name('fans.show');
            Route::post('/fans/{fan}/darslar', 'darsQoshish')->name('fans.darslar.store');
            Route::delete('/darslar/{dars}', 'darsOchirish')->name('darslar.destroy');
            Route::post('/fans/{fan}/bahos', 'bahoSaqlash')->name('fans.bahos.store');
        });
    });

    // ================================================================
    // QIZIQARLI DARSLAR (anagramma, ha/yo'q) — OTM va o'qituvchilar uchun umumiy.
    // ================================================================
    Route::middleware('interesting')->group(function () {
        Route::controller(InterestingLessonController::class)->group(function () {
            Route::get('/interesting', 'index')->name('interesting.index');
        });

        Route::controller(AnagrammaController::class)->group(function () {

            // Guruhlar
            Route::get('/anagramma/index', 'index')->name('anagramma.index');
            Route::post('/anagramma/groups', 'storeGroup')->name('anagramma.groups.store');
            Route::delete('/anagramma/groups/{group}', 'destroyGroup')->name('anagramma.groups.destroy');

            // Bitta guruh sahifasi
            Route::get('/anagramma/groups/{group}', 'show')->name('anagramma.show');
            Route::post('/anagramma/groups/{group}/token', 'regenerate')->name('anagramma.regenerate');

            // So'zlar
            Route::post('/anagramma/groups/{group}/store', 'store')->name('anagramma.store');
            Route::put('/anagramma/{anagramma}', 'update')->name('anagramma.update');
            Route::delete('/anagramma/{anagramma}', 'destroy')->name('anagramma.destroy');
        });

        // Pullik o'yinlar (App\Enums\GameType) — oylik obuna bilan ochiladi.
        Route::middleware('games.subscribed')->controller(GameSetController::class)->group(function () {
            Route::get('/games/{game}', 'index')->name('games.index');
            Route::post('/games/{game}/sets', 'store')->name('games.sets.store');
            Route::get('/game-sets/{gameSet}', 'show')->name('games.sets.show');
            Route::delete('/game-sets/{gameSet}', 'destroy')->name('games.sets.destroy');
            Route::post('/game-sets/{gameSet}/token', 'regenerate')->name('games.sets.regenerate');
            Route::post('/game-sets/{gameSet}/items', 'storeItem')->name('games.items.store');
            Route::put('/game-items/{gameItem}', 'updateItem')->name('games.items.update');
            Route::delete('/game-items/{gameItem}', 'destroyItem')->name('games.items.destroy');
        });

        // SI bilan o'yin to'plamini to'ldirish (config/features.php: ai_enabled).
        Route::controller(AiGameController::class)->middleware('ai.enabled')->group(function () {
            Route::post('/game-sets/{gameSet}/ai-fill', 'fillGameSet')->middleware('games.subscribed')->name('games.sets.ai-fill');
            Route::post('/anagramma/groups/{group}/ai-fill', 'fillAnagramma')->name('anagramma.ai-fill');
            Route::post('/yesno/groups/{group}/ai-fill', 'fillYesNo')->name('yesno.ai-fill');
        });

        Route::controller(YesNoController::class)->group(function () {

            // Guruhlar
            Route::get('/yesno/index', 'index')->name('yesno.index');
            Route::post('/yesno/groups', 'storeGroup')->name('yesno.groups.store');
            Route::delete('/yesno/groups/{group}', 'destroyGroup')->name('yesno.groups.destroy');

            // Bitta guruh sahifasi
            Route::get('/yesno/groups/{group}', 'show')->name('yesno.show');
            Route::post('/yesno/groups/{group}/token', 'regenerate')->name('yesno.regenerate');

            // Savollar
            Route::post('/yesno/groups/{group}/store', 'store')->name('yesno.store');
            Route::put('/yesno/{question}', 'update')->name('yesno.update');
            Route::delete('/yesno/{question}', 'destroy')->name('yesno.destroy');
        });
    });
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
