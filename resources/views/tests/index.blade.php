@extends('layouts.teacher')

@section('content')
    <div class="page">

        <div class="page-head fade-up">
            <div>
                <h1>{{ __('Testlarim') }}</h1>
                <p class="page-sub">{{ __('Mavzu, DTM, sertifikat va til imtihoni testlarini shu yerdan yarating hamda boshqaring.') }}</p>
            </div>
        </div>

        @include('layouts.partials.ai-coming-soon', [
            'aiTitle' => __("SI bilan test tuzish"),
            'aiText' => __("Mavzu matni, PDF yoki kitobni yuklang — sun'iy intellekt bir necha soniyada test savollari va javob variantlarini tayyorlaydi. Siz faqat tekshirib, tasdiqlaysiz."),
            'aiFeatures' => [__("Mavzudan avtomatik savollar"), __("DTM va sertifikat formatida"), __("Har bir javobga izoh")],
            'aiActionUrl' => (auth()->user()?->canUseAi() ?? false) ? route('teacher-ai.tests.create') : null,
            'aiLiveText' => __("Mavzu matni yoki mavzu nomini yozing — SI savollar, javob variantlari va izohlarni tuzadi. Tekshirib, \"Testlarim\"ga saqlaysiz."),
        ])

        {{-- ========================================================= --}}
        {{-- TAB TUGMALARI --}}
        {{-- ========================================================= --}}
        <div class="test-tabs fade-up" style="animation-delay:.04s;">
            <button type="button" class="test-tab active" data-tab="topic"><i class="bi bi-bookmark"></i> {{ __('Mavzu testi') }}</button>
            <button type="button" class="test-tab" data-tab="dtm"><i class="bi bi-mortarboard"></i> {{ __('DTM testi') }}</button>
            <button type="button" class="test-tab" data-tab="sertifikat"><i class="bi bi-patch-check"></i> {{ __('Sertifikat testi') }}</button>
            <button type="button" class="test-tab" data-tab="language_exam"><i class="bi bi-translate"></i> {{ __('Til imtihoni') }}</button>
        </div>

        {{-- ========================================================= --}}
        {{-- MAVZU TESTI FORMASI --}}
        {{-- ========================================================= --}}
        <form action="{{ route('topic-tests.store') }}" method="POST" enctype="multipart/form-data" class="card fade-up qb-form" id="topicTestForm"
            data-tab-panel="topic" data-qb-auto style="animation-delay:.08s;">
            @csrf
            <div class="card-head">
                <div class="step-badge"><i class="bi bi-bookmark"></i></div>
                <div>
                    <div class="card-title">{{ __('Mavzu testi yaratish') }}</div>
                    <div class="card-sub-text">{{ __("Tanlangan mavzu bo'yicha savol-javoblardan iborat test tuzing") }}</div>
                </div>
            </div>

            <div class="mb-16 form-grid form-grid-2">
                <div class="field">
                    <label class="field-label">{{ __('Mavzu') }}</label>
                    @if ($topics->count())
                        @include('layouts.partials.topic-picker', ['selectId' => 'topic_test_topic_id', 'withMeta' => true])
                        <input type="hidden" name="science_id" id="topic_test_science_id">
                        <input type="hidden" name="grade_id" id="topic_test_grade_id">
                        <input type="hidden" name="section_id" id="topic_test_section_id">
                        <div class="field-hint">
                            <i class="bi bi-info-circle"></i>
                            {{ __("Mavzular fan · sinf · bo'lim bo'yicha guruhlangan. Narx bo'limga bog'liq —") }}
                            <a href="{{ route('topics.index') }}">{{ __('"Bo\'lim va mavzular"') }}</a> {{ __('sahifasidan boshqariladi.') }}
                        </div>
                    @else
                        <div class="empty-hint">
                            <i class="bi bi-info-circle"></i>
                            {{ __("Hali mavzu yo'q —") }} <a href="{{ route('topics.index') }}">{{ __('avval mavzu yarating') }}</a>
                        </div>
                    @endif
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                    <input type="number" name="duration_minutes" class="text-control" min="1" max="180" value="20"
                        required>
                </div>
            </div>

            <div class="mb-16 form-grid">
                <div class="mb-12 field">
                    <label class="field-label">{{ __('Test nomi') }}</label>
                    <input type="text" name="title" class="text-control" placeholder="{{ __('Masalan: Kvadrat tenglamalar — 1-nazorat') }}"
                        required>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                    <textarea name="description" class="text-control" rows="2" placeholder="{{ __('Test haqida qisqacha...') }}"></textarea>
                </div>
            </div>

            @include('tests.partials.questions-mode', ['prefix' => 'topic'])

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i> {{ __('Mavzu testini saqlash') }}
                </button>
            </div>
        </form>

        {{-- ========================================================= --}}
        {{-- DTM TESTI FORMASI --}}
        {{-- ========================================================= --}}
        <form action="{{ route('dtm-tests.store') }}" method="POST" enctype="multipart/form-data" class="card fade-up qb-form" id="dtmTestForm"
            data-tab-panel="dtm" data-qb-auto data-qb-with-blocks="1" style="display:none;animation-delay:.08s;">
            @csrf
            <div class="card-head">
                <div class="step-badge step-badge-alt"><i class="bi bi-mortarboard"></i></div>
                <div>
                    <div class="card-title">{{ __('DTM testi yaratish') }}</div>
                    <div class="card-sub-text">{{ __('3 blokdan iborat DTM uslubidagi test tuzing — 11-sinf uchun avtomatik') }}</div>
                </div>
            </div>

            <div class="mb-16 form-grid form-grid-3">
                <div class="field">
                    <label class="field-label">{{ __('1-blok fani') }} <span class="optional-tag">{{ __('3.1 ball, 30 savol') }}</span></label>
                    <select name="block1_science_id" class="select-control" required>
                        <option value="" disabled selected>{{ __('Fan tanlang') }}</option>
                        @foreach ($sciences as $science)
                            <option value="{{ $science->id }}">{{ $science->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('2-blok fani') }} <span class="optional-tag">{{ __('2.1 ball, 30 savol') }}</span></label>
                    <select name="block2_science_id" class="select-control" required>
                        <option value="" disabled selected>{{ __('Fan tanlang') }}</option>
                        @foreach ($sciences as $science)
                            <option value="{{ $science->id }}">{{ $science->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                    <input type="number" name="duration_minutes" class="text-control" min="1" max="180" value="30"
                        required>
                </div>
            </div>

            <div class="mb-16 form-grid form-grid-2">
                @include('tests.partials.pricing-toggle', ['prefix' => 'dtm_test'])
            </div>

            <div class="mb-16 empty-hint">
                <i class="bi bi-info-circle"></i>
                {{ __("3-blok majburiy fanlar (Ona tili, Matematika, Tarix) avtomatik qo'shiladi — har biridan 10 tadan savol, 1.1 balldan.") }}
            </div>

            <div class="mb-16 form-grid">
                <div class="mb-12 field">
                    <label class="field-label">{{ __('Test nomi') }}</label>
                    <input type="text" name="title" class="text-control" placeholder="{{ __('Masalan: DTM — 2026-yil, 1-variant') }}"
                        required>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                    <textarea name="description" class="text-control" rows="2" placeholder="{{ __('Test haqida qisqacha...') }}"></textarea>
                </div>
            </div>

            @include('tests.partials.questions-mode', ['prefix' => 'dtm', 'withBlocks' => true])

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i> {{ __('DTM testini saqlash') }}
                </button>
            </div>
        </form>

        {{-- ========================================================= --}}
        {{-- SERTIFIKAT TESTI FORMASI --}}
        {{-- ========================================================= --}}
        <form action="{{ route('sertifikat-tests.store') }}" method="POST" enctype="multipart/form-data" class="card fade-up qb-form"
            id="sertifikatTestForm" data-tab-panel="sertifikat" data-qb-auto data-wq-auto style="display:none;animation-delay:.08s;">
            @csrf
            <div class="card-head">
                <div class="step-badge step-badge-alt"><i class="bi bi-patch-check"></i></div>
                <div>
                    <div class="card-title">{{ __('Sertifikat testi yaratish') }}</div>
                    <div class="card-sub-text">{{ __("Fan va daraja bo'yicha sertifikat testi tuzing") }}</div>
                </div>
            </div>

            <div class="mb-16 form-grid form-grid-3">
                <div class="field">
                    <label class="field-label">{{ __('Fan') }}</label>
                    <select name="science_id" class="select-control" required>
                        <option value="" disabled selected>{{ __('Fan tanlang') }}</option>
                        @foreach ($sciences as $science)
                            <option value="{{ $science->id }}">{{ $science->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Daraja') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                    <input type="text" name="level" class="text-control" placeholder="{{ __('Masalan: B1, B2') }}">
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                    <input type="number" name="duration_minutes" class="text-control" min="1" max="180" value="40"
                        required>
                </div>
            </div>

            <div class="mb-16 form-grid form-grid-2">
                @include('tests.partials.pricing-toggle', ['prefix' => 'sertifikat_test'])
            </div>

            <div class="mb-16 form-grid">
                <div class="mb-12 field">
                    <label class="field-label">{{ __('Test nomi') }}</label>
                    <input type="text" name="title" class="text-control" placeholder="{{ __('Masalan: Ingliz tili sertifikati — B1') }}"
                        required>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                    <textarea name="description" class="text-control" rows="2" placeholder="{{ __('Test haqida qisqacha...') }}"></textarea>
                </div>
            </div>

            @include('tests.partials.questions-mode', ['prefix' => 'sertifikat'])

            <div class="wq-section">
                <div class="wq-section-head">
                    <div>
                        <div class="wq-section-title"><i class="bi bi-pencil-square"></i> {{ __('Yozma qism') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></div>
                        <div class="card-sub-text">{{ __("Erkin javob talab qiladigan savollar — o'quvchi javobini o'qituvchi qo'lda baholaydi") }}</div>
                    </div>
                </div>
                <div class="wq-list"></div>
                <button type="button" class="mb-16 btn-ghost wq-add-question">
                    <i class="bi bi-plus-lg"></i> {{ __("Yozma savol qo'shish") }}
                </button>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i> {{ __('Sertifikat testini saqlash') }}
                </button>
            </div>
        </form>

        {{-- ========================================================= --}}
        {{-- TIL IMTIHONI FORMASI --}}
        {{-- ========================================================= --}}
        <form action="{{ route('language-exam-tests.store') }}" method="POST" enctype="multipart/form-data" class="card fade-up qb-form"
            id="languageExamTestForm" data-tab-panel="language_exam" data-qb-auto data-wq-auto style="display:none;animation-delay:.08s;">
            @csrf
            <div class="card-head">
                <div class="step-badge step-badge-alt"><i class="bi bi-translate"></i></div>
                <div>
                    <div class="card-title">{{ __('Til imtihoni yaratish') }}</div>
                    <div class="card-sub-text">{{ __('IELTS, CEFR va boshqa til imtihonlariga mos test tuzing') }}</div>
                </div>
            </div>

            <div class="mb-16 form-grid form-grid-3">
                <div class="field">
                    <label class="field-label">{{ __('Til') }}</label>
                    <select name="science_id" class="select-control" required>
                        <option value="" disabled selected>{{ __('Til tanlang') }}</option>
                        @foreach ($sciences as $science)
                            <option value="{{ $science->id }}">{{ $science->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Imtihon turi') }}</label>
                    <select name="exam_type" class="select-control" required>
                        <option value="" disabled selected>{{ __('Imtihon turini tanlang') }}</option>
                        @foreach (\App\Models\LanguageExamTest::EXAM_TYPES as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Daraja') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                    <input type="text" name="level" class="text-control" placeholder="{{ __('Masalan: B2, Band 6.5') }}">
                </div>
            </div>

            <div class="mb-16 form-grid form-grid-2">
                <div class="field">
                    <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                    <input type="number" name="duration_minutes" class="text-control" min="1" max="240" value="60"
                        required>
                </div>
            </div>

            <div class="mb-16 form-grid form-grid-2">
                @include('tests.partials.pricing-toggle', ['prefix' => 'language_exam_test'])
            </div>

            <div class="mb-16 form-grid">
                <div class="mb-12 field">
                    <label class="field-label">{{ __('Test nomi') }}</label>
                    <input type="text" name="title" class="text-control" placeholder="{{ __('Masalan: IELTS Academic — Reading') }}"
                        required>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                    <textarea name="description" class="text-control" rows="2" placeholder="{{ __('Test haqida qisqacha...') }}"></textarea>
                </div>
            </div>

            @include('tests.partials.questions-mode', ['prefix' => 'language_exam'])

            <div class="wq-section">
                <div class="wq-section-head">
                    <div>
                        <div class="wq-section-title"><i class="bi bi-pencil-square"></i> {{ __('Yozma qism') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></div>
                        <div class="card-sub-text">{{ __("Erkin javob talab qiladigan savollar — o'quvchi javobini o'qituvchi qo'lda baholaydi") }}</div>
                    </div>
                </div>
                <div class="wq-list"></div>
                <button type="button" class="mb-16 btn-ghost wq-add-question">
                    <i class="bi bi-plus-lg"></i> {{ __("Yozma savol qo'shish") }}
                </button>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i> {{ __('Til imtihonini saqlash') }}
                </button>
            </div>
        </form>
    </div>

    {{-- ========================================================= --}}
    {{-- MENING TESTLARIM RO'YXATI --}}
    {{-- ========================================================= --}}
    <div class="page">
        <div class="card fade-up" style="animation-delay:.15s;">
            <div class="card-head">
                <div class="step-badge step-badge-alt"><i class="bi bi-list-check"></i></div>
                <div>
                    <div class="card-title">{{ __('Mening testlarim') }}</div>
                    <div class="card-sub-text">{{ __("Yaratilgan barcha testlaringiz shu yerda to'planadi") }}</div>
                </div>
            </div>

            @php
                $hasTestFilters = request('q') || $testFilters['science_id'] || $testFilters['section_id'] || $testFilters['type'];
            @endphp
            <form method="GET" action="{{ route('tests.index') }}" class="my-tests-filter-bar" data-tests-filter>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __("Test nomi bo'yicha qidirish...") }}" class="my-tests-filter-input">
                <select name="science_id" class="my-tests-filter-select" aria-label="{{ __('Fan') }}">
                    <option value="">{{ __('Barcha fanlar') }}</option>
                    @foreach ($sciences as $science)
                        <option value="{{ $science->id }}" @selected($testFilters['science_id'] === $science->id)>{{ $science->title }}</option>
                    @endforeach
                </select>
                <select name="section_id" class="my-tests-filter-select" aria-label="{{ __("Bo'lim") }}">
                    <option value="">{{ __("Barcha bo'limlar") }}</option>
                    @foreach ($sections as $section)
                        @continue($testFilters['science_id'] && $section->science_id !== $testFilters['science_id'])
                        <option value="{{ $section->id }}" @selected($testFilters['section_id'] === $section->id)>{{ $section->title }}{{ $section->grade ? ' · '.$section->grade->title : '' }}</option>
                    @endforeach
                </select>
                <select name="type" class="my-tests-filter-select" aria-label="{{ __('Test turi') }}">
                    <option value="">{{ __('Barcha turlar') }}</option>
                    @foreach (['topic' => 'Mavzu testi', 'dtm' => 'DTM testi', 'sertifikat' => 'Sertifikat testi', 'language_exam' => 'Til imtihoni'] as $typeValue => $typeLabel)
                        <option value="{{ $typeValue }}" @selected($testFilters['type'] === $typeValue)>{{ $typeLabel }}</option>
                    @endforeach
                </select>
                <button type="submit" class="my-tests-filter-btn"><i class="bi bi-search"></i> {{ __('Qidirish') }}</button>
                @if ($hasTestFilters)
                    <a href="{{ route('tests.index') }}" class="my-tests-filter-reset">{{ __('Tozalash') }}</a>
                @endif
            </form>

            @php
                $mandatorySlugByScienceId = collect(\App\Models\DtmTest::MANDATORY_SUBJECTS)
                    ->mapWithKeys(fn ($title, $slug) => [(string) $sciences->firstWhere('title', $title)?->id => $slug])
                    ->filter(fn ($slug, $id) => $id !== '');

                $questionsPayload = fn ($test) => $test->questions->map(function ($q) use ($mandatorySlugByScienceId) {
                    $item = [
                        'text' => $q->question,
                        'image' => $q->image,
                        'image_url' => $q->imageUrl(),
                        'options' => $q->options->map(fn ($o) => ['text' => $o->option_text])->values()->all(),
                        'correct' => (int) ($q->options->search(fn ($o) => $o->is_correct) ?: 0),
                    ];

                    if ($q instanceof \App\Models\DtmTestQuestion) {
                        $item['block'] = $q->block;
                        $item['subject'] = $q->block === 3 ? ($mandatorySlugByScienceId[(string) $q->science_id] ?? null) : null;
                    }

                    return $item;
                })->values()->all();

                $allTests = collect()
                    ->concat($topicTests->map(fn ($t) => [
                        'type' => 'Mavzu', 'kind' => 'topic', 'route' => 'topic-tests.destroy', 'updateRoute' => 'topic-tests.update',
                        'model' => $t, 'science' => $t->science, 'scienceIds' => [$t->science_id], 'section' => $t->section, 'topicId' => $t->topic_id,
                        'extra' => $t->section->title.' | '.$t->topic->title,
                        'edit' => [
                            'title' => $t->title, 'description' => $t->description, 'duration_minutes' => $t->duration_minutes,
                            'topic_id' => $t->topic_id, 'science_id' => $t->science_id, 'grade_id' => $t->grade_id, 'section_id' => $t->section_id,
                            'questions' => $questionsPayload($t),
                        ],
                    ]))
                    ->concat($dtmTests->map(fn ($t) => [
                        'type' => 'DTM', 'kind' => 'dtm', 'route' => 'dtm-tests.destroy', 'updateRoute' => 'dtm-tests.update',
                        'model' => $t, 'science' => $t->block1Science, 'scienceIds' => [$t->block1_science_id, $t->block2_science_id], 'section' => null, 'topicId' => null,
                        'extra' => '2-blok: '.$t->block2Science->title,
                        'edit' => [
                            'title' => $t->title, 'description' => $t->description, 'duration_minutes' => $t->duration_minutes, 'price' => $t->price,
                            'block1_science_id' => $t->block1_science_id, 'block2_science_id' => $t->block2_science_id,
                            'questions' => $questionsPayload($t),
                        ],
                    ]))
                    ->concat($sertifikatTests->map(fn ($t) => [
                        'type' => 'Sertifikat', 'kind' => 'sertifikat', 'route' => 'sertifikat-tests.destroy', 'updateRoute' => 'sertifikat-tests.update',
                        'model' => $t, 'science' => $t->science, 'scienceIds' => [$t->science_id], 'section' => null, 'topicId' => null,
                        'extra' => $t->level ?? '—',
                        'edit' => [
                            'title' => $t->title, 'description' => $t->description, 'duration_minutes' => $t->duration_minutes, 'price' => $t->price,
                            'science_id' => $t->science_id, 'level' => $t->level,
                            'questions' => $questionsPayload($t),
                            'written_questions' => $t->writtenQuestions->map(fn ($w) => ['text' => $w->question, 'max_score' => $w->max_score])->values()->all(),
                        ],
                    ]))
                    ->concat($languageExamTests->map(fn ($t) => [
                        'type' => 'Til imtihoni', 'kind' => 'language_exam', 'route' => 'language-exam-tests.destroy', 'updateRoute' => 'language-exam-tests.update',
                        'model' => $t, 'science' => $t->science, 'scienceIds' => [$t->science_id], 'section' => null, 'topicId' => null,
                        'extra' => $t->examTypeLabel().($t->level ? ' | '.$t->level : ''),
                        'edit' => [
                            'title' => $t->title, 'description' => $t->description, 'duration_minutes' => $t->duration_minutes, 'price' => $t->price,
                            'science_id' => $t->science_id, 'exam_type' => $t->exam_type, 'level' => $t->level,
                            'questions' => $questionsPayload($t),
                            'written_questions' => $t->writtenQuestions->map(fn ($w) => ['text' => $w->question, 'max_score' => $w->max_score])->values()->all(),
                        ],
                    ]))
                    ->when($testFilters['type'], fn ($rows, $type) => $rows->where('kind', $type))
                    ->when($testFilters['science_id'], fn ($rows, $scienceId) => $rows->filter(fn ($row) => in_array($scienceId, $row['scienceIds'], true)))
                    ->when($testFilters['section_id'], fn ($rows, $sectionId) => $rows->filter(fn ($row) => $row['section']?->id === $sectionId))
                    // Fan → (avval mavzu testlari) bo'lim → mavzu, ya'ni o'quv rejasi tartibida → yaratilgan tartib.
                    ->sortBy([
                        fn ($a, $b) => strcmp((string) ($a['science']->title ?? "\u{FFFF}"), (string) ($b['science']->title ?? "\u{FFFF}")),
                        fn ($a, $b) => ($a['section'] ? 0 : 1) <=> ($b['section'] ? 0 : 1),
                        fn ($a, $b) => ($a['section']?->grade_id ?? 0) <=> ($b['section']?->grade_id ?? 0),
                        fn ($a, $b) => ($a['section']?->id ?? 0) <=> ($b['section']?->id ?? 0),
                        fn ($a, $b) => ($a['topicId'] ?? 0) <=> ($b['topicId'] ?? 0),
                        fn ($a, $b) => $a['model']->id <=> $b['model']->id,
                    ])
                    ->values();
                $testGroups = $allTests->groupBy(fn ($row) => $row['science']->title ?? 'Fansiz');
            @endphp

            @if ($allTests->isEmpty())
                <div class="empty-hint">
                    <i class="bi bi-info-circle"></i>
                    @if ($hasTestFilters)
                        {{ __("Tanlangan filtr bo'yicha test topilmadi") }}
                    @else
                        {{ __("Hali test yaratilmagan — yuqoridagi formalardan birini to'ldiring") }}
                    @endif
                </div>
            @else
                <div class="table-wrap">
                    <table class="topics-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('Turi') }}</th>
                                <th>{{ __('Nomi') }}</th>
                                <th>{{ __('Fan') }}</th>
                                <th>{{ __('Tafsilot') }}</th>
                                <th>{{ __('Savollar') }}</th>
                                <th>{{ __('Davomiylik') }}</th>
                                <th class="text-end">{{ __('Amallar') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($testGroups as $scienceTitle => $groupRows)
                                <tr class="tests-group-row">
                                    <td colspan="8"><i class="bi bi-journal-bookmark"></i> {{ $scienceTitle }} <span>{{ $groupRows->count() }} ta test</span></td>
                                </tr>
                                @foreach ($groupRows->groupBy(fn ($row) => $row['section']?->id ?? 0) as $sectionId => $sectionRows)
                                    @if ($sectionId)
                                        <tr class="tests-section-row">
                                            <td colspan="8"><i class="bi bi-folder2"></i> {{ $sectionRows->first()['section']->title }} <span>{{ $sectionRows->count() }} ta</span></td>
                                        </tr>
                                    @endif
                                @foreach ($sectionRows as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="topic-chip topic-chip-{{ $row['kind'] }}">{{ $row['type'] }}</span></td>
                                    <td class="topic-title-cell">{{ $row['model']->title }}</td>
                                    <td>{{ $row['science']->title ?? '—' }}</td>
                                    <td class="topic-extra-cell">{{ $row['extra'] }}</td>
                                    <td>{{ $row['model']->questions->count() }} ta</td>
                                    <td>{{ \App\Models\TestAttempt::formatDuration((int) $row['model']->duration_minutes) }}</td>
                                    <td class="text-end">
                                        <div class="row-actions">
                                            <button type="button" class="icon-btn-edit" title="{{ __('Tahrirlash') }}"
                                                data-action="edit-test" data-kind="{{ $row['kind'] }}"
                                                data-update-url="{{ route($row['updateRoute'], $row['model']) }}"
                                                data-payload="{{ json_encode($row['edit']) }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <form action="{{ route($row['route'], $row['model']) }}" method="POST"
                                                onsubmit="return confirm(@js(__("Test o'chirilsinmi?")))">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-btn icon-btn-delete" title="{{ __("O'chirish") }}">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- TESTNI TAHRIRLASH MODALLARI --}}
    {{-- ========================================================= --}}
    <div class="modal-overlay" id="editTopicTestModal">
        <div class="modal-box">
            <form action="" method="POST" enctype="multipart/form-data" class="qb-form" id="editTopicTestForm">
                @csrf
                @method('PUT')
                <div class="modal-head">
                    <div class="modal-title"><i class="bi bi-bookmark"></i> {{ __('Mavzu testini tahrirlash') }}</div>
                    <button type="button" class="modal-close" data-modal-close="editTopicTestModal"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-16 form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label">{{ __('Mavzu') }}</label>
                            @include('layouts.partials.topic-picker', ['selectId' => 'edit_topic_test_topic_id', 'withMeta' => true, 'selected' => 0])
                            <input type="hidden" name="science_id" id="edit_topic_test_science_id">
                            <input type="hidden" name="grade_id" id="edit_topic_test_grade_id">
                            <input type="hidden" name="section_id" id="edit_topic_test_section_id">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                            <input type="number" name="duration_minutes" class="text-control" min="1" max="180" required
                                id="edit_topic_test_duration">
                        </div>
                    </div>
                    <div class="mb-16 form-grid">
                        <div class="mb-12 field">
                            <label class="field-label">{{ __('Test nomi') }}</label>
                            <input type="text" name="title" class="text-control" required id="edit_topic_test_title">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <textarea name="description" class="text-control" rows="2" id="edit_topic_test_description"></textarea>
                        </div>
                    </div>
                    <div class="qb-list"></div>
                    <button type="button" class="btn-ghost qb-add-question">
                        <i class="bi bi-plus-lg"></i> {{ __("Savol qo'shish") }}
                    </button>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost" data-modal-close="editTopicTestModal">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-circle"></i> {{ __('Saqlash') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="editDtmTestModal">
        <div class="modal-box">
            <form action="" method="POST" enctype="multipart/form-data" class="qb-form" id="editDtmTestForm">
                @csrf
                @method('PUT')
                <div class="modal-head">
                    <div class="modal-title"><i class="bi bi-mortarboard"></i> {{ __('DTM testini tahrirlash') }}</div>
                    <button type="button" class="modal-close" data-modal-close="editDtmTestModal"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-16 form-grid form-grid-3">
                        <div class="field">
                            <label class="field-label">{{ __('1-blok fani') }} <span class="optional-tag">{{ __('3.1 ball') }}</span></label>
                            <select name="block1_science_id" class="select-control" required id="edit_dtm_test_block1_science_id">
                                @foreach ($sciences as $science)
                                    <option value="{{ $science->id }}">{{ $science->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('2-blok fani') }} <span class="optional-tag">{{ __('2.1 ball') }}</span></label>
                            <select name="block2_science_id" class="select-control" required id="edit_dtm_test_block2_science_id">
                                @foreach ($sciences as $science)
                                    <option value="{{ $science->id }}">{{ $science->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                            <input type="number" name="duration_minutes" class="text-control" min="1" max="180" required
                                id="edit_dtm_test_duration">
                        </div>
                    </div>

                    <div class="mb-16 form-grid form-grid-2">
                        @include('tests.partials.pricing-toggle', ['prefix' => 'edit_dtm_test'])
                    </div>
                    <div class="mb-16 form-grid">
                        <div class="mb-12 field">
                            <label class="field-label">{{ __('Test nomi') }}</label>
                            <input type="text" name="title" class="text-control" required id="edit_dtm_test_title">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <textarea name="description" class="text-control" rows="2" id="edit_dtm_test_description"></textarea>
                        </div>
                    </div>
                    <div class="qb-block-counts" data-qb-block-counts>
                        <span data-count="block1">{{ __('1-blok: 0/30') }}</span>
                        <span data-count="block2">{{ __('2-blok: 0/30') }}</span>
                        <span data-count="ona_tili">{{ __('Ona tili: 0/10') }}</span>
                        <span data-count="matematika">{{ __('Matematika: 0/10') }}</span>
                        <span data-count="tarix">{{ __('Tarix: 0/10') }}</span>
                    </div>
                    <div class="qb-list"></div>
                    <button type="button" class="btn-ghost qb-add-question">
                        <i class="bi bi-plus-lg"></i> {{ __("Savol qo'shish") }}
                    </button>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost" data-modal-close="editDtmTestModal">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-circle"></i> {{ __('Saqlash') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="editSertifikatTestModal">
        <div class="modal-box">
            <form action="" method="POST" enctype="multipart/form-data" class="qb-form" id="editSertifikatTestForm">
                @csrf
                @method('PUT')
                <div class="modal-head">
                    <div class="modal-title"><i class="bi bi-patch-check"></i> {{ __('Sertifikat testini tahrirlash') }}</div>
                    <button type="button" class="modal-close" data-modal-close="editSertifikatTestModal"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-16 form-grid form-grid-3">
                        <div class="field">
                            <label class="field-label">{{ __('Fan') }}</label>
                            <select name="science_id" class="select-control" required id="edit_sertifikat_test_science_id">
                                @foreach ($sciences as $science)
                                    <option value="{{ $science->id }}">{{ $science->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Daraja') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <input type="text" name="level" class="text-control" id="edit_sertifikat_test_level">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                            <input type="number" name="duration_minutes" class="text-control" min="1" max="180" required
                                id="edit_sertifikat_test_duration">
                        </div>
                    </div>

                    <div class="mb-16 form-grid form-grid-2">
                        @include('tests.partials.pricing-toggle', ['prefix' => 'edit_sertifikat_test'])
                    </div>
                    <div class="mb-16 form-grid">
                        <div class="mb-12 field">
                            <label class="field-label">{{ __('Test nomi') }}</label>
                            <input type="text" name="title" class="text-control" required id="edit_sertifikat_test_title">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <textarea name="description" class="text-control" rows="2" id="edit_sertifikat_test_description"></textarea>
                        </div>
                    </div>
                    <div class="qb-list"></div>
                    <button type="button" class="mb-16 btn-ghost qb-add-question">
                        <i class="bi bi-plus-lg"></i> {{ __("Savol qo'shish") }}
                    </button>
                    <div class="wq-section">
                        <div class="wq-section-head">
                            <div class="wq-section-title"><i class="bi bi-pencil-square"></i> {{ __('Yozma qism') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></div>
                        </div>
                        <div class="wq-list"></div>
                        <button type="button" class="btn-ghost wq-add-question">
                            <i class="bi bi-plus-lg"></i> {{ __("Yozma savol qo'shish") }}
                        </button>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost" data-modal-close="editSertifikatTestModal">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-circle"></i> {{ __('Saqlash') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="editLanguageExamTestModal">
        <div class="modal-box">
            <form action="" method="POST" enctype="multipart/form-data" class="qb-form" id="editLanguageExamTestForm">
                @csrf
                @method('PUT')
                <div class="modal-head">
                    <div class="modal-title"><i class="bi bi-translate"></i> {{ __('Til imtihonini tahrirlash') }}</div>
                    <button type="button" class="modal-close" data-modal-close="editLanguageExamTestModal"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-16 form-grid form-grid-3">
                        <div class="field">
                            <label class="field-label">{{ __('Til') }}</label>
                            <select name="science_id" class="select-control" required id="edit_language_exam_test_science_id">
                                @foreach ($sciences as $science)
                                    <option value="{{ $science->id }}">{{ $science->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Imtihon turi') }}</label>
                            <select name="exam_type" class="select-control" required id="edit_language_exam_test_exam_type">
                                @foreach (\App\Models\LanguageExamTest::EXAM_TYPES as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Daraja') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <input type="text" name="level" class="text-control" id="edit_language_exam_test_level">
                        </div>
                    </div>
                    <div class="mb-16 form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                            <input type="number" name="duration_minutes" class="text-control" min="1" max="240" required
                                id="edit_language_exam_test_duration">
                        </div>
                    </div>

                    <div class="mb-16 form-grid form-grid-2">
                        @include('tests.partials.pricing-toggle', ['prefix' => 'edit_language_exam_test'])
                    </div>
                    <div class="mb-16 form-grid">
                        <div class="mb-12 field">
                            <label class="field-label">{{ __('Test nomi') }}</label>
                            <input type="text" name="title" class="text-control" required id="edit_language_exam_test_title">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <textarea name="description" class="text-control" rows="2" id="edit_language_exam_test_description"></textarea>
                        </div>
                    </div>
                    <div class="qb-list"></div>
                    <button type="button" class="mb-16 btn-ghost qb-add-question">
                        <i class="bi bi-plus-lg"></i> {{ __("Savol qo'shish") }}
                    </button>
                    <div class="wq-section">
                        <div class="wq-section-head">
                            <div class="wq-section-title"><i class="bi bi-pencil-square"></i> {{ __('Yozma qism') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></div>
                        </div>
                        <div class="wq-list"></div>
                        <button type="button" class="btn-ghost wq-add-question">
                            <i class="bi bi-plus-lg"></i> {{ __("Yozma savol qo'shish") }}
                        </button>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost" data-modal-close="editLanguageExamTestModal">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-circle"></i> {{ __('Saqlash') }}</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- SAVOL/VARIANT SHABLONLARI (question/option builder) --}}
    {{-- ========================================================= --}}
    <template id="qbQuestionTemplate">
        <div class="qb-question">
            <div class="qb-question-head">
                <span class="qb-question-num">{{ __('Savol') }}</span>
                <button type="button" class="qb-remove-question" title="{{ __("Savolni o'chirish") }}"><i class="bi bi-trash3"></i></button>
            </div>
            <div class="mb-12 field">
                <textarea class="text-control qb-question-text" rows="2" placeholder="{{ __('Savol matnini kiriting') }}" required></textarea>
            </div>
            <div class="mb-12 qb-image">
                <div class="qb-image-preview" hidden>
                    <img src="" alt="{{ __('Savol rasmi') }}">
                    <button type="button" class="qb-image-remove" title="{{ __('Rasmni olib tashlash') }}"><i class="bi bi-x-lg"></i></button>
                </div>
                <label class="qb-image-pick">
                    <i class="bi bi-image"></i> <span>{{ __("Rasm qo'shish") }}</span>
                    <input type="file" class="qb-image-input" accept="image/jpeg,image/png,image/gif,image/webp" hidden>
                </label>
                <span class="qb-image-hint">{{ __("JPG, PNG, GIF yoki WEBP — ko'pi bilan 2 MB") }}</span>
                <input type="hidden" class="qb-image-existing">
            </div>
            <div class="qb-options"></div>
            <button type="button" class="qb-add-option"><i class="bi bi-plus-lg"></i> {{ __("Variant qo'shish") }}</button>
        </div>
    </template>

    <template id="qbOptionTemplate">
        <div class="qb-option">
            <input type="radio" class="qb-option-radio" required>
            <input type="text" class="text-control qb-option-text" placeholder="{{ __('Variant matni') }}" required>
            <button type="button" class="qb-remove-option" title="{{ __("Variantni o'chirish") }}"><i class="bi bi-x-lg"></i></button>
        </div>
    </template>

    <template id="wqQuestionTemplate">
        <div class="wq-question">
            <div class="wq-question-head">
                <span class="wq-question-num">{{ __('Yozma savol') }}</span>
                <button type="button" class="wq-remove-question" title="{{ __("Savolni o'chirish") }}"><i class="bi bi-trash3"></i></button>
            </div>
            <div class="form-grid form-grid-wq">
                <div class="mb-12 field">
                    <textarea class="text-control wq-question-text" rows="2" placeholder="{{ __('Yozma savol matnini kiriting') }}" required></textarea>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Maksimal ball') }}</label>
                    <input type="number" class="text-control wq-question-score" min="1" max="100" value="10">
                </div>
            </div>
        </div>
    </template>

    <style>
        .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .page-head h1 {
            font-size: 1.5rem;
            margin: 4px 0 6px;
        }

        .page-sub {
            color: var(--muted);
            font-size: .88rem;
            margin: 0;
            max-width: 620px;
        }

        .card-sub-text {
            font-size: .82rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .step-badge {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            flex-shrink: 0;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: .95rem;
        }

        .step-badge-alt {
            background: var(--amber-soft);
            color: #8A6100;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-label {
            font-size: .8rem;
            font-weight: 600;
            color: var(--muted);
        }

        .optional-tag {
            font-size: .7rem;
            font-weight: 600;
            color: var(--muted);
            margin-left: 4px;
        }

        .mb-12 {
            margin-bottom: 12px;
        }

        .mb-16 {
            margin-bottom: 16px;
        }

        .select-control,
        .text-control {
            background: var(--bg-soft);
            border: 1.5px solid var(--line);
            border-radius: 10px;
            padding: 10px 12px;
            font-family: 'Inter', sans-serif;
            font-size: .88rem;
            color: var(--text);
            width: 100%;
        }

        .select-control:focus,
        .text-control:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--card);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        textarea.text-control {
            resize: vertical;
            font-family: inherit;
        }

        .form-grid {
            display: grid;
            gap: 14px;
        }

        .form-grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .form-grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .empty-hint {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px 13px;
            border-radius: 10px;
            background: var(--amber-soft);
            color: #8A6100;
            font-size: .84rem;
            border: 1px dashed #E0B24C;
        }

        .empty-hint a {
            color: #8A6100;
            font-weight: 700;
            text-decoration: underline;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 10px;
            border: 1.5px solid var(--line);
            background: var(--card);
            color: var(--muted);
            font-weight: 600;
            font-size: .88rem;
        }

        .btn-ghost:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 10px;
            border: none;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
        }

        .btn-primary:hover {
            background: #5A4BD6;
        }

        /* ===== TABS ===== */
        .test-tabs {
            display: inline-flex;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 4px;
            gap: 2px;
            margin-bottom: 18px;
        }

        .test-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            background: none;
            padding: 9px 16px;
            border-radius: 9px;
            font-size: .85rem;
            font-weight: 600;
            color: var(--muted);
        }

        .test-tab.active {
            background: var(--primary-soft);
            color: var(--primary);
        }

        /* ===== SAVOLLAR REJIMI TOGGLE (qo'lda / excel) ===== */
        .qmode-toggle {
            display: inline-flex;
            background: var(--bg-soft);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 3px;
            gap: 2px;
            margin-bottom: 16px;
        }

        .mode-btn {
            border: none;
            background: none;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--muted);
        }

        .mode-btn.active {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .field-hint {
            font-size: .78rem;
            color: var(--muted);
            margin-top: 8px;
        }

        .field-hint a {
            color: var(--primary);
            font-weight: 600;
        }

        /* ===== EXCEL DROPZONE ===== */
        .template-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .82rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .template-link:hover {
            text-decoration: underline;
        }

        .dropzone {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            border: 1.5px dashed var(--line);
            border-radius: 14px;
            padding: 26px 16px;
            cursor: pointer;
            background: var(--bg-soft);
            transition: .2s;
        }

        .dropzone:hover,
        .dropzone.drag-over {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .dropzone-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 12px;
        }

        .dropzone-text {
            font-weight: 600;
            font-size: .87rem;
        }

        .dropzone-text span {
            color: var(--primary);
        }

        .dropzone-hint {
            font-size: .74rem;
            color: var(--muted);
            margin-top: 4px;
        }

        .file-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 12px;
        }

        .file-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 10px;
            background: var(--card);
            border: 1px solid var(--line);
            font-size: .82rem;
        }

        .file-chip .file-icon {
            color: var(--mint);
            font-size: 1rem;
        }

        .file-chip .file-name {
            flex: 1;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 600;
        }

        .file-chip .file-size {
            color: var(--muted);
            font-size: .74rem;
            white-space: nowrap;
        }

        .file-chip .remove-file {
            color: var(--muted);
            font-size: 1rem;
            cursor: pointer;
            flex-shrink: 0;
        }

        .file-chip .remove-file:hover {
            color: var(--coral);
        }

        /* ===== QUESTION BUILDER ===== */
        .qb-question {
            background: var(--bg-soft);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 14px;
        }

        .qb-question-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .qb-question-num {
            font-weight: 700;
            font-size: .86rem;
            color: var(--primary);
        }

        .qb-remove-question {
            border: none;
            background: none;
            color: var(--muted);
            font-size: .95rem;
        }

        .qb-remove-question:hover {
            color: var(--coral);
        }

        .qb-options {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 10px;
        }

        .qb-block-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 12px;
        }

        .qb-block-hint {
            display: flex;
            flex-direction: column;
            gap: 4px;
            background: var(--primary-soft);
            border-radius: 12px;
            padding: 12px 14px;
            font-size: .8rem;
            color: var(--text);
            margin-bottom: 12px;
        }

        .qb-block-counts {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .qb-block-counts span {
            padding: 4px 10px;
            border-radius: 20px;
            background: var(--bg-soft);
            border: 1px solid var(--line);
            font-size: .76rem;
            font-weight: 700;
            color: var(--muted);
        }

        .qb-block-counts span.qb-count-ok {
            color: #1f7a4d;
            border-color: #1f7a4d;
            background: #eafaf1;
        }

        .qb-option {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qb-option-radio {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            accent-color: var(--mint);
        }

        .qb-remove-option {
            flex-shrink: 0;
            border: none;
            background: none;
            color: var(--muted);
            font-size: .9rem;
        }

        .qb-remove-option:hover {
            color: var(--coral);
        }

        .qb-add-option {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px dashed var(--line);
            background: none;
            color: var(--muted);
            font-size: .78rem;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 8px;
        }

        .qb-add-option:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* ===== SAVOL RASMI (rasmli testlar) ===== */
        .qb-image-pick {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px dashed var(--line);
            color: var(--muted);
            font-size: .78rem;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 8px;
            cursor: pointer;
        }

        .qb-image-pick:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .qb-image-hint {
            margin-left: 8px;
            font-size: .72rem;
            color: var(--muted);
        }

        .qb-image-preview {
            position: relative;
            display: inline-block;
            margin-bottom: 8px;
        }

        .qb-image-preview[hidden] {
            display: none;
        }

        .qb-image-preview img {
            display: block;
            max-width: 100%;
            max-height: 220px;
            border-radius: 10px;
            border: 1px solid var(--line);
        }

        .qb-image-remove {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 50%;
            background: rgba(0, 0, 0, .55);
            color: #fff;
            font-size: .8rem;
        }

        /* ===== YOZMA QISM (written questions) ===== */
        .wq-section {
            border-top: 1px dashed var(--line);
            padding-top: 16px;
            margin-bottom: 4px;
        }

        .wq-section-head {
            margin-bottom: 12px;
        }

        .wq-section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: .92rem;
            color: var(--text);
        }

        .wq-section-title i {
            color: var(--amber);
        }

        .wq-question {
            background: var(--bg-soft);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 14px;
        }

        .wq-question-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .wq-question-num {
            font-weight: 700;
            font-size: .86rem;
            color: #8A6100;
        }

        .wq-remove-question {
            border: none;
            background: none;
            color: var(--muted);
            font-size: .95rem;
        }

        .wq-remove-question:hover {
            color: var(--coral);
        }

        .form-grid-wq {
            grid-template-columns: 1fr 140px;
            align-items: start;
        }

        /* ===== TABLE ===== */
        .my-tests-filter-select { min-width: 150px; padding: 9px 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); color: var(--text); font-size: .85rem; }
        .tests-group-row td { background: var(--bg-soft); font-family: 'Sora', sans-serif; font-weight: 800; color: var(--text); }
        .tests-group-row td i { color: var(--primary); margin-right: 4px; }
        .tests-section-row td { font-weight: 700; color: var(--text); padding-left: 22px !important; }
        .tests-section-row td i { color: #F2A93B; margin-right: 4px; }
        .tests-group-row span, .tests-section-row span { margin-left: 6px; font-size: .75rem; font-weight: 600; color: var(--muted); }

        .table-wrap {
            overflow-x: auto;
        }

        .topics-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .86rem;
        }

        .topics-table th,
        .topics-table td {
            padding: 12px 14px;
            text-align: left;
            white-space: nowrap;
        }

        /* Uzun nom va tafsilot qatorga o'raladi — "Amallar" ustuni ekrandan chiqib ketmaydi. */
        .topics-table td.topic-title-cell,
        .topics-table td.topic-extra-cell {
            white-space: normal;
            min-width: 180px;
            line-height: 1.4;
        }

        .topics-table td.topic-extra-cell {
            color: var(--muted);
            font-size: .82rem;
        }

        .topics-table th {
            color: var(--muted);
            font-size: .74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
            border-bottom: 1.5px solid var(--line);
        }

        .topics-table tbody tr {
            border-bottom: 1px solid var(--line);
        }

        .topics-table tbody tr:last-child {
            border-bottom: none;
        }

        .topics-table tbody tr:hover {
            background: var(--bg-soft);
        }

        .topic-title-cell {
            font-weight: 700;
        }

        .topic-chip {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: .74rem;
            font-weight: 700;
        }

        /* Test turlari o'quvchi katalogidagi ranglar bilan bir xil. */
        .topic-chip {
            white-space: nowrap;
        }

        .topic-chip-dtm {
            background: var(--amber-soft);
            color: #8A6100;
        }

        .topic-chip-sertifikat {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .topic-chip-language_exam {
            background: var(--coral-soft);
            color: var(--coral);
        }

        .text-end {
            text-align: right;
        }

        .row-actions {
            display: inline-flex;
            gap: 6px;
            justify-content: flex-end;
        }

        .icon-btn-edit,
        .icon-btn-delete {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1.5px solid var(--line);
            background: var(--card);
            color: var(--muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
        }

        .icon-btn-delete:hover {
            border-color: var(--coral);
            color: var(--coral);
            background: var(--coral-soft);
        }

        .icon-btn-edit:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-soft);
        }

        /* ===== TAHRIRLASH MODALLARI ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(20, 18, 35, .5);
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 1000;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: var(--card);
            border-radius: 18px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 680px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            background: var(--card);
            z-index: 2;
        }

        .modal-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 1.02rem;
        }

        .modal-title i {
            color: var(--primary);
        }

        .modal-close {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            border: none;
            background: var(--bg-soft);
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .modal-close:hover {
            background: var(--coral-soft);
            color: var(--coral);
        }

        .modal-body {
            padding: 22px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 18px 22px;
            border-top: 1px solid var(--line);
            position: sticky;
            bottom: 0;
            background: var(--card);
        }

        @media (max-width:640px) {
            .modal-actions {
                flex-direction: column-reverse;
            }

            .modal-actions .btn-ghost,
            .modal-actions .btn-primary {
                width: 100%;
                justify-content: center;
            }
        }

        /* Toast */
        .toast-msg {
            position: fixed;
            left: 50%;
            bottom: 24px;
            transform: translate(-50%, 20px);
            background: var(--text);
            color: var(--bg);
            padding: 12px 20px;
            border-radius: 10px;
            font-size: .86rem;
            font-weight: 600;
            box-shadow: var(--shadow);
            opacity: 0;
            transition: opacity .25s ease, transform .25s ease;
            z-index: 999;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toast-msg.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        .toast-msg.toast-success {
            background: var(--mint);
            color: #fff;
        }

        .toast-msg.toast-error {
            background: var(--coral);
            color: #fff;
        }

        @media (max-width:900px) {
            .form-grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width:640px) {
            .form-grid-2,
            .form-grid-3,
            .form-grid-wq {
                grid-template-columns: 1fr;
            }

            .test-tabs {
                width: 100%;
                overflow-x: auto;
            }
        }

        .my-tests-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .my-tests-filter-input {
            flex: 1 1 260px;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: .86rem;
            background: var(--card);
            color: var(--text);
        }

        .my-tests-filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .84rem;
        }

        .my-tests-filter-reset {
            display: inline-flex;
            align-items: center;
            font-size: .84rem;
            font-weight: 600;
            color: var(--muted);
        }

        .my-tests-filter-reset:hover {
            color: var(--coral);
        }
    </style>

    <script>
        // ============================================================
        // BEPUL/PULLIK — narx ko'rsatish/yashirish (yaratish va
        // tahrirlash formalarining barchasi uchun umumiy)
        // ============================================================
        function setPricingMode(prefix, mode) {
            const toggle = document.querySelector('[data-pricing-toggle="' + prefix + '"]');
            const panel = document.querySelector('[data-pricing-panel="' + prefix + '"]');
            const input = document.getElementById(prefix + '_price');
            if (!toggle || !panel || !input) return;

            toggle.querySelectorAll('.mode-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.pricingMode === mode);
            });
            panel.style.display = mode === 'paid' ? '' : 'none';
            if (mode === 'free') input.value = 0;
        }

        document.querySelectorAll('[data-pricing-toggle]').forEach(toggle => {
            const prefix = toggle.dataset.pricingToggle;

            toggle.addEventListener('click', (e) => {
                const btn = e.target.closest('.mode-btn');
                if (btn) setPricingMode(prefix, btn.dataset.pricingMode);
            });

            const input = document.getElementById(prefix + '_price');
            setPricingMode(prefix, Number(input?.value) > 0 ? 'paid' : 'free');
        });
    </script>

    <script>
        // ============================================================
        // MAVZU SELECT — tanlangan mavzudan fan/sinf/bo'limni avtomatik
        // to'ldiradi (bo'lim/sinf alohida tanlanmaydi).
        // ============================================================
        (function() {
            const select = document.getElementById('topic_test_topic_id');
            if (!select) return;
            const scienceInput = document.getElementById('topic_test_science_id');
            const gradeInput = document.getElementById('topic_test_grade_id');
            const sectionInput = document.getElementById('topic_test_section_id');

            function sync() {
                const opt = select.options[select.selectedIndex];
                scienceInput.value = opt?.dataset.science || '';
                gradeInput.value = opt?.dataset.grade || '';
                sectionInput.value = opt?.dataset.section || '';
            }
            select.addEventListener('change', sync);
            sync();
        })();
    </script>

    <script>
        // ============================================================
        // TAB ALMASHTIRISH
        // ============================================================
        (function() {
            const tabs = document.querySelectorAll('.test-tab');
            const panels = document.querySelectorAll('[data-tab-panel]');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.toggle('active', t === tab));
                    panels.forEach(p => {
                        p.style.display = p.dataset.tabPanel === tab.dataset.tab ? '' : 'none';
                    });
                });
            });
        })();
    </script>

    <script>
        // ============================================================
        // SAVOLLAR REJIMI — "Qo'lda kiritish" / "Excel yuklash" toggle.
        // Faol bo'lmagan panel ichidagi maydonlar "disabled" qilinadi —
        // aks holda ular yashirin holda ham forma bilan birga yuboriladi
        // va serverdagi validatsiyani buzadi (masalan bo'sh "savol" matni).
        // ============================================================
        (function() {
            function setPanelState(panel, isActive) {
                panel.style.display = isActive ? '' : 'none';
                panel.querySelectorAll('input, textarea, select').forEach(el => {
                    el.disabled = !isActive;
                });
            }

            document.querySelectorAll('[data-qmode-toggle]').forEach(toggle => {
                const form = toggle.closest('form');
                const panels = form.querySelectorAll('[data-qmode-panel]');

                // Boshlang'ich holat — faqat aktiv (odatda "qo'lda kiritish")
                // panel yoqilgan, qolganlari o'chirilgan bo'lishi kerak.
                panels.forEach(p => setPanelState(p, p.dataset.qmodePanel === 'manual'));

                toggle.querySelectorAll('.mode-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        toggle.querySelectorAll('.mode-btn').forEach(b => b.classList.toggle('active', b === btn));
                        panels.forEach(p => setPanelState(p, p.dataset.qmodePanel === btn.dataset.mode));
                    });
                });
            });
        })();
    </script>

    <script>
        // ============================================================
        // EXCEL DROPZONE — savollar faylini sudrab tashlash / tanlash
        // orqali yuklash, tanlangan faylni chiroyli ko'rinishda ko'rsatish.
        // ============================================================
        window.initQuestionsDropzone = function(prefix) {
            const dropzone = document.getElementById(prefix + '_dropzone');
            const input = document.getElementById(prefix + '_questions_file');
            const list = document.getElementById(prefix + '_file_list');
            if (!dropzone || !input || !list) return;

            function humanSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
            }

            function render() {
                list.innerHTML = '';
                const file = input.files[0];
                if (!file) return;
                list.insertAdjacentHTML('beforeend', `
                    <div class="file-chip">
                        <i class="bi bi-file-earmark-spreadsheet file-icon"></i>
                        <span class="file-name">${file.name}</span>
                        <span class="file-size">${humanSize(file.size)}</span>
                        <i class="bi bi-x-lg remove-file" role="button"></i>
                    </div>
                `);
                list.querySelector('.remove-file').addEventListener('click', () => {
                    input.value = '';
                    render();
                });
            }

            input.addEventListener('change', render);

            ['dragover', 'dragenter'].forEach(evt => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.add('drag-over');
                });
            });
            ['dragleave', 'drop'].forEach(evt => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('drag-over');
                });
            });
            dropzone.addEventListener('drop', (e) => {
                if (e.dataTransfer.files.length) {
                    input.files = e.dataTransfer.files;
                    render();
                }
            });
        };
    </script>

    <script>
        // ============================================================
        // SAVOL/VARIANT QURUVCHISI — har bir "qb-form" ichida mustaqil
        // ishlaydi, name atributlarini questions[N][...] shaklida yozadi.
        // window.TestQuestionBuilder.initForm(form, initialQuestions) — tahrirlash
        // modallarini mavjud savollar bilan oldindan to'ldirish uchun ham ishlatiladi.
        // ============================================================
        (function() {
            const questionTpl = document.getElementById('qbQuestionTemplate');
            const optionTpl = document.getElementById('qbOptionTemplate');

            function buildOption(questionEl, qIndex, initialOption, isCorrect) {
                const oIndex = questionEl.dataset.optCounter ? parseInt(questionEl.dataset.optCounter, 10) : 0;
                questionEl.dataset.optCounter = oIndex + 1;

                const optEl = optionTpl.content.firstElementChild.cloneNode(true);
                const radio = optEl.querySelector('.qb-option-radio');
                const text = optEl.querySelector('.qb-option-text');
                radio.name = `questions[${qIndex}][correct]`;
                radio.value = oIndex;
                if (initialOption) {
                    text.value = initialOption.text;
                    radio.checked = !!isCorrect;
                } else if (oIndex === 0) {
                    radio.checked = true;
                }
                text.name = `questions[${qIndex}][options][${oIndex}][text]`;

                optEl.querySelector('.qb-remove-option').addEventListener('click', () => {
                    const options = questionEl.querySelectorAll('.qb-option');
                    if (options.length <= 2) {
                        showToast("Kamida 2 ta variant bo'lishi kerak", 'error');
                        return;
                    }
                    const wasChecked = radio.checked;
                    optEl.remove();
                    if (wasChecked) {
                        const first = questionEl.querySelector('.qb-option-radio');
                        if (first) first.checked = true;
                    }
                });

                questionEl.querySelector('.qb-options').appendChild(optEl);
            }

            // Savol rasmi: yangi fayl questions[N][image] sifatida yuboriladi,
            // tahrirlashda o'zgarmagan eski rasm esa questions[N][existing_image].
            function initQuestionImage(qEl, qIndex, initial) {
                const fileInput = qEl.querySelector('.qb-image-input');
                const existingInput = qEl.querySelector('.qb-image-existing');
                const preview = qEl.querySelector('.qb-image-preview');
                const img = preview.querySelector('img');
                const pickLabel = qEl.querySelector('.qb-image-pick span');

                fileInput.name = `questions[${qIndex}][image]`;
                existingInput.name = `questions[${qIndex}][existing_image]`;

                function show(url) {
                    img.src = url || '';
                    preview.hidden = !url;
                    pickLabel.textContent = url ? "Rasmni almashtirish" : "Rasm qo'shish";
                }

                if (initial && initial.image && initial.image_url) {
                    existingInput.value = initial.image;
                    show(initial.image_url);
                }

                fileInput.addEventListener('change', () => {
                    const file = fileInput.files[0];
                    if (!file) return;
                    if (file.size > 2 * 1024 * 1024) {
                        showToast("Rasm hajmi 2 MB dan oshmasligi kerak", 'error');
                        fileInput.value = '';
                        return;
                    }
                    existingInput.value = '';
                    show(URL.createObjectURL(file));
                });

                qEl.querySelector('.qb-image-remove').addEventListener('click', () => {
                    fileInput.value = '';
                    existingInput.value = '';
                    show(null);
                });
            }

            function renumber(list) {
                list.querySelectorAll('.qb-question').forEach((q, i) => {
                    q.querySelector('.qb-question-num').textContent = (i + 1) + '-savol';
                });
            }

            function initForm(form, initialQuestions, opts) {
                opts = opts || {};
                const list = form.querySelector('.qb-list');
                const addQuestionBtn = form.querySelector('.qb-add-question');
                const countsEl = form.querySelector('[data-qb-block-counts]');
                list.innerHTML = '';
                let qCounter = 0;

                const blockTotals = { block1: 30, block2: 30, ona_tili: 10, matematika: 10, tarix: 10 };
                const blockLabels = { block1: '1-blok', block2: '2-blok', ona_tili: 'Ona tili', matematika: 'Matematika', tarix: 'Tarix' };

                function updateCounts() {
                    if (!countsEl) return;
                    const counts = { block1: 0, block2: 0, ona_tili: 0, matematika: 0, tarix: 0 };
                    list.querySelectorAll('.qb-question').forEach(q => {
                        const blockSelect = q.querySelector('.qb-question-block');
                        if (!blockSelect) return;
                        if (blockSelect.value === '1') counts.block1++;
                        else if (blockSelect.value === '2') counts.block2++;
                        else if (blockSelect.value === '3') {
                            const subject = q.querySelector('.qb-question-subject')?.value;
                            if (subject && counts[subject] !== undefined) counts[subject]++;
                        }
                    });
                    Object.keys(blockTotals).forEach(key => {
                        const el = countsEl.querySelector(`[data-count="${key}"]`);
                        if (!el) return;
                        el.textContent = `${blockLabels[key]}: ${counts[key]}/${blockTotals[key]}`;
                        el.classList.toggle('qb-count-ok', counts[key] === blockTotals[key]);
                    });
                }

                function buildQuestion(initial) {
                    const qIndex = qCounter++;
                    const qEl = questionTpl.content.firstElementChild.cloneNode(true);
                    const textarea = qEl.querySelector('.qb-question-text');
                    textarea.name = `questions[${qIndex}][text]`;
                    if (initial) textarea.value = initial.text;
                    initQuestionImage(qEl, qIndex, initial);

                    if (opts.withBlocks) {
                        const meta = document.createElement('div');
                        meta.className = 'qb-block-meta';
                        meta.innerHTML = `
                            <div class="field">
                                <label class="field-label">Blok</label>
                                <select class="select-control qb-question-block">
                                    <option value="1">1-blok — asosiy fan (3.1 ball)</option>
                                    <option value="2">2-blok — qo'shimcha fan (2.1 ball)</option>
                                    <option value="3">3-blok — majburiy fan (1.1 ball)</option>
                                </select>
                            </div>
                            <div class="field qb-subject-field" style="display:none;">
                                <label class="field-label">Majburiy fan</label>
                                <select class="select-control qb-question-subject">
                                    <option value="ona_tili">Ona tili</option>
                                    <option value="matematika">Matematika</option>
                                    <option value="tarix">Tarix</option>
                                </select>
                            </div>
                        `;
                        const blockSelect = meta.querySelector('.qb-question-block');
                        const subjectField = meta.querySelector('.qb-subject-field');
                        const subjectSelect = meta.querySelector('.qb-question-subject');
                        blockSelect.name = `questions[${qIndex}][block]`;
                        subjectSelect.name = `questions[${qIndex}][subject]`;

                        function syncSubject() {
                            const isBlock3 = blockSelect.value === '3';
                            subjectField.style.display = isBlock3 ? '' : 'none';
                            subjectSelect.disabled = !isBlock3;
                        }

                        blockSelect.addEventListener('change', () => {
                            syncSubject();
                            updateCounts();
                        });
                        subjectSelect.addEventListener('change', updateCounts);

                        if (initial) {
                            blockSelect.value = initial.block || 1;
                            if (initial.subject) subjectSelect.value = initial.subject;
                        }
                        syncSubject();

                        qEl.querySelector('.qb-question-head').insertAdjacentElement('afterend', meta);
                    }

                    qEl.querySelector('.qb-remove-question').addEventListener('click', () => {
                        if (list.querySelectorAll('.qb-question').length <= 1) {
                            showToast('Kamida 1 ta savol bo\'lishi kerak', 'error');
                            return;
                        }
                        qEl.remove();
                        renumber(list);
                        updateCounts();
                    });

                    qEl.querySelector('.qb-add-option').addEventListener('click', () => buildOption(qEl, qIndex));

                    list.appendChild(qEl);

                    if (initial && Array.isArray(initial.options) && initial.options.length) {
                        initial.options.forEach((opt, i) => buildOption(qEl, qIndex, opt, i === initial.correct));
                    } else {
                        buildOption(qEl, qIndex);
                        buildOption(qEl, qIndex);
                    }
                    renumber(list);
                    updateCounts();
                }

                addQuestionBtn.onclick = () => buildQuestion();

                if (Array.isArray(initialQuestions) && initialQuestions.length) {
                    initialQuestions.forEach(q => buildQuestion(q));
                } else {
                    buildQuestion();
                }
            }

            window.TestQuestionBuilder = {
                initForm
            };

            document.querySelectorAll('.qb-form[data-qb-auto]').forEach(form => {
                initForm(form, [], { withBlocks: form.dataset.qbWithBlocks === '1' });
            });
        })();
    </script>

    <script>
        // ============================================================
        // YOZMA SAVOLLAR QURUVCHISI (Sertifikat testi) — written_questions[N][...]
        // window.WrittenQuestionBuilder.initForm(form, initialWritten) — tahrirlash
        // modalini mavjud yozma savollar bilan oldindan to'ldirish uchun ham ishlatiladi.
        // ============================================================
        (function() {
            const questionTpl = document.getElementById('wqQuestionTemplate');
            if (!questionTpl) return;

            function renumber(list) {
                list.querySelectorAll('.wq-question').forEach((q, i) => {
                    q.querySelector('.wq-question-num').textContent = (i + 1) + '-yozma savol';
                });
            }

            function initForm(form, initialWritten) {
                const list = form.querySelector('.wq-list');
                const addBtn = form.querySelector('.wq-add-question');
                if (!list || !addBtn) return;
                list.innerHTML = '';
                let wIndex = 0;

                function buildQuestion(initial) {
                    const index = wIndex++;
                    const qEl = questionTpl.content.firstElementChild.cloneNode(true);
                    const textarea = qEl.querySelector('.wq-question-text');
                    const scoreInput = qEl.querySelector('.wq-question-score');
                    textarea.name = `written_questions[${index}][text]`;
                    scoreInput.name = `written_questions[${index}][max_score]`;
                    if (initial) {
                        textarea.value = initial.text;
                        scoreInput.value = initial.max_score || 10;
                    }

                    qEl.querySelector('.wq-remove-question').addEventListener('click', () => {
                        qEl.remove();
                        renumber(list);
                    });

                    list.appendChild(qEl);
                    renumber(list);
                }

                addBtn.onclick = () => buildQuestion();

                if (Array.isArray(initialWritten)) {
                    initialWritten.forEach(w => buildQuestion(w));
                }
            }

            window.WrittenQuestionBuilder = {
                initForm
            };

            document.querySelectorAll('.qb-form[data-wq-auto]').forEach(form => initForm(form, []));
        })();
    </script>

    <script>
        // ============================================================
        // TESTNI TAHRIRLASH MODALLARI — "Tahrirlash" tugmasi bosilganda
        // mos modalni ochib, mavjud ma'lumotlar bilan to'ldiradi.
        // ============================================================
        (function() {
            const modals = {
                topic: document.getElementById('editTopicTestModal'),
                dtm: document.getElementById('editDtmTestModal'),
                sertifikat: document.getElementById('editSertifikatTestModal'),
                language_exam: document.getElementById('editLanguageExamTestModal'),
            };

            function openModal(el) {
                el.classList.add('show');
            }

            function closeModal(el) {
                el.classList.remove('show');
            }

            document.querySelectorAll('[data-modal-close]').forEach(btn => {
                btn.addEventListener('click', () => closeModal(document.getElementById(btn.dataset.modalClose)));
            });

            Object.values(modals).forEach(modal => {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal(modal);
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                Object.values(modals).forEach(modal => {
                    if (modal.classList.contains('show')) closeModal(modal);
                });
            });

            function fillTopicModal(payload) {
                const form = document.getElementById('editTopicTestForm');
                window.TopicPicker?.reset('edit_topic_test_topic_id');
                document.getElementById('edit_topic_test_topic_id').value = payload.topic_id;
                document.getElementById('edit_topic_test_science_id').value = payload.science_id;
                document.getElementById('edit_topic_test_grade_id').value = payload.grade_id;
                document.getElementById('edit_topic_test_section_id').value = payload.section_id;
                document.getElementById('edit_topic_test_duration').value = payload.duration_minutes;
                document.getElementById('edit_topic_test_title').value = payload.title;
                document.getElementById('edit_topic_test_description').value = payload.description || '';
                window.TestQuestionBuilder.initForm(form, payload.questions);
            }

            function fillDtmModal(payload) {
                const form = document.getElementById('editDtmTestForm');
                document.getElementById('edit_dtm_test_block1_science_id').value = payload.block1_science_id;
                document.getElementById('edit_dtm_test_block2_science_id').value = payload.block2_science_id;
                document.getElementById('edit_dtm_test_duration').value = payload.duration_minutes;
                document.getElementById('edit_dtm_test_price').value = payload.price;
                setPricingMode('edit_dtm_test', payload.price > 0 ? 'paid' : 'free');
                document.getElementById('edit_dtm_test_title').value = payload.title;
                document.getElementById('edit_dtm_test_description').value = payload.description || '';
                window.TestQuestionBuilder.initForm(form, payload.questions, {
                    withBlocks: true
                });
            }

            function fillSertifikatModal(payload) {
                const form = document.getElementById('editSertifikatTestForm');
                document.getElementById('edit_sertifikat_test_science_id').value = payload.science_id;
                document.getElementById('edit_sertifikat_test_level').value = payload.level || '';
                document.getElementById('edit_sertifikat_test_duration').value = payload.duration_minutes;
                document.getElementById('edit_sertifikat_test_price').value = payload.price;
                setPricingMode('edit_sertifikat_test', payload.price > 0 ? 'paid' : 'free');
                document.getElementById('edit_sertifikat_test_title').value = payload.title;
                document.getElementById('edit_sertifikat_test_description').value = payload.description || '';
                window.TestQuestionBuilder.initForm(form, payload.questions);
                window.WrittenQuestionBuilder.initForm(form, payload.written_questions || []);
            }

            function fillLanguageExamModal(payload) {
                const form = document.getElementById('editLanguageExamTestForm');
                document.getElementById('edit_language_exam_test_science_id').value = payload.science_id;
                document.getElementById('edit_language_exam_test_exam_type').value = payload.exam_type;
                document.getElementById('edit_language_exam_test_level').value = payload.level || '';
                document.getElementById('edit_language_exam_test_duration').value = payload.duration_minutes;
                document.getElementById('edit_language_exam_test_price').value = payload.price;
                setPricingMode('edit_language_exam_test', payload.price > 0 ? 'paid' : 'free');
                document.getElementById('edit_language_exam_test_title').value = payload.title;
                document.getElementById('edit_language_exam_test_description').value = payload.description || '';
                window.TestQuestionBuilder.initForm(form, payload.questions);
                window.WrittenQuestionBuilder.initForm(form, payload.written_questions || []);
            }

            const editTopicSelect = document.getElementById('edit_topic_test_topic_id');
            editTopicSelect?.addEventListener('change', () => {
                const opt = editTopicSelect.options[editTopicSelect.selectedIndex];
                document.getElementById('edit_topic_test_science_id').value = opt?.dataset.science || '';
                document.getElementById('edit_topic_test_grade_id').value = opt?.dataset.grade || '';
                document.getElementById('edit_topic_test_section_id').value = opt?.dataset.section || '';
            });

            document.querySelectorAll('[data-action="edit-test"]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const kind = btn.dataset.kind;
                    const payload = JSON.parse(btn.dataset.payload);
                    const modal = modals[kind];
                    if (!modal) return;

                    const form = modal.querySelector('form');
                    form.action = btn.dataset.updateUrl;

                    if (kind === 'topic') fillTopicModal(payload);
                    else if (kind === 'dtm') fillDtmModal(payload);
                    else if (kind === 'sertifikat') fillSertifikatModal(payload);
                    else if (kind === 'language_exam') fillLanguageExamModal(payload);

                    openModal(modal);
                });
            });
        })();
    </script>

    <script>
        // ============================================================
        // FLASH XABARLAR
        // ============================================================
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast-msg toast-${type}`;
            toast.innerHTML =
                `<i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'}"></i> <span>${message}</span>`;
            document.body.appendChild(toast);
            requestAnimationFrame(() => toast.classList.add('show'));
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // Server bir so'rovda cheklangan sondagi faylni qabul qiladi (php.ini: max_file_uploads)
        // va umumiy hajmni ham cheklaydi (post_max_size). Oshib ketsa, ortiqcha rasmlar jimgina
        // yo'qolardi — shuning uchun saqlashdan oldin tekshiramiz.
        (() => {
            const maxFiles = {{ (int) ini_get('max_file_uploads') ?: 20 }};
            const maxPostBytes = {{ (function () {
                $value = trim((string) ini_get('post_max_size'));
                $number = (int) $value;

                return match (strtoupper(substr($value, -1))) {
                    'G' => $number * 1024 ** 3,
                    'M' => $number * 1024 ** 2,
                    'K' => $number * 1024,
                    default => $number ?: 8 * 1024 ** 2,
                };
            })() }};

            document.querySelectorAll('form.qb-form').forEach(form => {
                form.addEventListener('submit', (event) => {
                    const files = [...form.querySelectorAll('.qb-image-input')]
                        .map(input => input.files[0])
                        .filter(Boolean);
                    const totalBytes = files.reduce((sum, file) => sum + file.size, 0);

                    if (files.length > maxFiles) {
                        event.preventDefault();
                        event.stopImmediatePropagation();
                        showToast(`Bir saqlashda ko'pi bilan ${maxFiles} ta yangi rasm yuklash mumkin (hozir ${files.length} ta). Avval saqlab, qolganlarini tahrirlashda qo'shing.`, 'error');
                    } else if (totalBytes > maxPostBytes - 1024 * 1024) {
                        event.preventDefault();
                        event.stopImmediatePropagation();
                        showToast("Rasmlarning umumiy hajmi juda katta. Bir qismini saqlab, qolganlarini tahrirlashda qo'shing.", 'error');
                    }
                }, true);
            });
        })();

        document.addEventListener('DOMContentLoaded', () => {
            let delay = 0;

            @if (session('success'))
                setTimeout(() => showToast(@json(session('success')), 'success'), delay);
                delay += 400;
            @endif

            @if (session('error'))
                setTimeout(() => showToast(@json(session('error')), 'error'), delay);
                delay += 400;
            @endif

            @if ($errors->any())
                setTimeout(() => showToast(@json($errors->first()), 'error'), delay);
            @endif
        });
    </script>
    <script>
        // Fan / bo'lim / tur tanlanishi bilan ro'yxat darhol filtrlanadi; fan
        // almashsa boshqa fanning bo'limi tanlangan bo'lib qolmasin.
        document.querySelectorAll('[data-tests-filter] select').forEach(function(select) {
            select.addEventListener('change', function() {
                if (select.name === 'science_id') {
                    select.form.querySelector('[name="section_id"]').value = '';
                }
                select.form.submit();
            });
        });
    </script>
@endsection
