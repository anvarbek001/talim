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
