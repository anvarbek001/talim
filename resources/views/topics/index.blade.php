@extends('layouts.teacher')

@section('title', __("Bo'lim va mavzular"))

@section('content')
    @php
        $scienceCount = $topics->pluck('science_id')->unique()->count();
        $sectionCount = $topics->pluck('section_id')->unique()->count();
    @endphp
    <div class="page topics-page">
        <div class="page-head fade-up">
            <div>
                <div class="page-eyebrow"><i class="bi bi-diagram-3"></i> {{ __("O'quv rejasi") }}</div>
                <h1>{{ __("Bo'lim va mavzular") }}</h1>
                <p class="page-sub">{{ __("Fanlaringiz bo'yicha bo'lim va mavzularni yarating. Mavzular video dars, mavzu testi va kitob joylashda tanlanadi.") }}</p>
            </div>
            @if (config('features.lessons_enabled'))
                <a href="{{ route('lesson') }}" class="head-link"><i class="bi bi-camera-video"></i> {{ __('Video dars joylash') }} <i class="bi bi-arrow-right"></i></a>
            @endif
        </div>

        <div class="stat-strip fade-up">
            <div class="stat-tile"><i class="bi bi-journal-bookmark"></i><div><b>{{ $scienceCount }}</b><span>{{ __('fan') }}</span></div></div>
            <div class="stat-tile"><i class="bi bi-folder2-open"></i><div><b>{{ $sectionCount }}</b><span>{{ __("bo'lim") }}</span></div></div>
            <div class="stat-tile"><i class="bi bi-bookmark-check"></i><div><b>{{ $topics->count() }}</b><span>{{ __('mavzu') }}</span></div></div>
        </div>

        @if ((auth()->user()?->canUseAi() ?? false))
            <a href="{{ route('teacher-ai.curriculum.create') }}" class="ai-curriculum-link fade-up">
                <span class="ai-curriculum-icon"><i class="bi bi-stars"></i></span>
                <span class="ai-curriculum-body">
                    <span class="ai-curriculum-title">{{ __("SI bilan bo'lim va mavzular tuzish") }} <span class="ai-curriculum-beta">{{ __('Beta') }}</span></span>
                    <span class="ai-curriculum-text">{{ __("Fan va sinfni tanlang — SI butun reja tuzadi yoki mavjud bo'limga yangi mavzular taklif qiladi.") }}</span>
                </span>
                <i class="bi bi-arrow-right ai-curriculum-arrow"></i>
            </a>
        @else
            @include('layouts.partials.ai-coming-soon', [
                'aiTitle' => __("SI bilan bo'lim va mavzular tuzish"),
                'aiText' => __("Fan va sinfni tanlang — sun'iy intellekt butun o'quv rejani bo'lim va mavzular bilan tuzib beradi yoki mavjud bo'limga yangi mavzular taklif qiladi."),
                'aiFeature' => 'curriculum',
                'aiFeatures' => [__("Butun reja bir bosishda"), __("Mavjud bo'limga mavzu qo'shish"), __("Tahrirlash imkoni")],
            ])
        @endif

        <div class="topics-layout">
            <div class="topics-layout-form">
        {{-- ========================================================= --}}
        {{-- FORM 1 — BO'LIM VA MAVZU YARATISH --}}
        {{-- ========================================================= --}}
        <form action="{{ route('sections.store') }}" method="POST" class="card fade-up topics-create" id="sectionTopicForm"
            style="animation-delay:.05s;">
            @csrf
            <div class="card-head">
                <div class="step-badge"><i class="bi bi-plus-lg"></i></div>
                <div>
                    <div class="card-title">{{ __("Bo'lim va mavzu yaratish") }}</div>
                    <div class="card-sub-text">{{ __("Yangi bo'lim oching yoki mavjud bo'limga mavzu qo'shing") }}</div>
                </div>
            </div>

            <div class="form-grid form-grid-2 mb-16">
                <div class="field">
                    <label class="field-label">{{ __('Fan') }}</label>
                    <select name="science_id" id="science" class="select-control" required>
                        <option value="" disabled selected>{{ __('Fan tanlang') }}</option>
                        @foreach ($sciences as $science)
                            <option value="{{ $science->id }}" {{ old('science_id') == $science->id ? 'selected' : '' }}>
                                {{ $science->title }}</option>
                        @endforeach
                    </select>
                    @error('science_id')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label">{{ __('Sinf') }}</label>
                    <select name="grade_id" id="grade" class="select-control" required>
                        <option value="" disabled selected>{{ __('Sinf tanlang') }}</option>
                        @foreach ($grades as $grade)
                            <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }}>
                                {{ $grade->title }}</option>
                        @endforeach
                    </select>
                    @error('grade_id')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="split-row">
                <div class="split-col">
                    <div class="split-col-head">
                        <i class="bi bi-folder2"></i> {{ __("Bo'lim") }}
                        <div class="mode-toggle" id="sectionModeToggle">
                            <button type="button" class="mode-btn active" data-mode="new">{{ __('Yangi yaratish') }}</button>
                            <button type="button" class="mode-btn" data-mode="existing">{{ __("Mavjudga qo'shish") }}</button>
                        </div>
                    </div>

                    {{-- YANGI BO'LIM --}}
                    <div id="sectionNewPanel" class="mode-panel">
                        <div class="field mb-12">
                            <label class="field-label">{{ __("Bo'lim nomi") }}</label>
                            <input type="text" name="section_title" id="section_title" class="text-control"
                                placeholder="{{ __('Masalan: Algebra') }}" value="{{ old('section_title') }}">
                            @error('section_title')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="field mb-12">
                            <label class="field-label">{{ __("Bo'lim tavsifi") }}</label>
                            <textarea name="section_description" id="section_description" class="text-control" rows="3"
                                placeholder="{{ __("Bo'lim haqida qisqacha...") }}">{{ old('section_description') }}</textarea>
                            @error('section_description')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="field mb-12">
                            <label class="field-label">{{ __('Narx turi') }}</label>
                            <div class="mode-toggle" id="pricingModeToggle">
                                <button type="button" class="mode-btn active" data-pricing-mode="free">{{ __('Bepul') }}</button>
                                <button type="button" class="mode-btn" data-pricing-mode="paid">{{ __('Pullik') }}</button>
                            </div>
                            <div class="field-hint">{{ __("Bu bo'lim ostidagi barcha video darslar va mavzu testlari shu narx bilan sotiladi — narx 1 oy uchun amal qiladi, muddat tugagach o'quvchi qayta sotib olishi kerak bo'ladi.") }}</div>
                        </div>
                        <div class="field" id="sectionPricePanel" style="display:none;">
                            <label class="field-label">{{ __("Narx (so'm) — 1 oylik") }}</label>
                            <input type="number" name="price" id="section_price" class="text-control" min="0"
                                value="{{ old('price', 0) }}">
                            @error('price')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- MAVJUD BO'LIM --}}
                    <div id="sectionExistingPanel" class="mode-panel" style="display:none;">
                        <div class="field">
                            <label class="field-label">{{ __("Mavjud bo'limni tanlang") }}</label>
                            <select name="section_id" id="section_id_select" class="select-control">
                                <option value="" disabled selected>{{ __("Bo'lim tanlang") }}</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}" data-science="{{ $section->science_id }}"
                                        data-grade="{{ $section->grade_id }}"
                                        {{ old('section_id') == $section->id ? 'selected' : '' }}>
                                        {{ $section->science->title }} |
                                        {{ $section->grade->title }} | {{ $section->title }}</option>
                                @endforeach
                            </select>
                            @error('section_id')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                            <div class="field-hint" id="sectionExistingHint">{{ __("Fan/sinf bilan mos bo'lmagan bo'limlar ham ko'rinadi — to'g'ri bo'limni o'zingiz tanlang.") }}</div>
                        </div>
                    </div>
                </div>

                <div class="split-divider"><i class="bi bi-arrow-right"></i></div>

                <div class="split-col">
                    <div class="split-col-head">
                        <i class="bi bi-bookmark"></i> {{ __('Mavzu') }}
                    </div>
                    <div class="field mb-12">
                        <label class="field-label">{{ __('Mavzu nomi') }}</label>
                        <input type="text" name="topic_title" class="text-control"
                            placeholder="Masalan: Kvadrat tenglamalar" id="topic_title" value="{{ old('topic_title') }}"
                            required>
                        @error('topic_title')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label">{{ __('Mavzu tavsifi') }}</label>
                        <textarea name="topic_description" class="text-control" id="topic_description" rows="3"
                            placeholder="{{ __('Mavzu haqida qisqacha...') }}">{{ old('topic_description') }}</textarea>
                        @error('topic_description')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" id="submit_data" class="btn-primary">
                    <i class="bi bi-check-circle"></i> {{ __("Bo'lim va mavzuni saqlash") }}
                </button>
            </div>
        </form>
            </div>

            <div class="topics-layout-list">
        <div class="card fade-up topics-list-card" style="animation-delay:.1s;">
            <div class="card-head">
                <div class="step-badge step-badge-alt"><i class="bi bi-list-check"></i></div>
                <div>
                    <div class="card-title">{{ __("Mavzular ro'yxati") }}</div>
                    <div class="card-sub-text">{{ __("Yaratilgan barcha bo'lim va mavzularni shu yerdan boshqaring") }}</div>
                </div>
            </div>

            @if ($topics->count())
                @php
                    $topicsByScience = $topics->sortBy(fn ($topic) => $topic->science?->title)->groupBy('science_id');
                    $topicGrades = $topics->pluck('grade')->filter()->unique('id')->sortBy('id');
                @endphp

                {{-- FILTRLAR --}}
                <div class="topics-filter">
                    <div class="topics-filter-chips" role="tablist">
                        <button type="button" class="tf-chip is-active" data-filter-science="all">
                            {{ __('Barchasi') }} <span>{{ $topics->count() }}</span>
                        </button>
                        @foreach ($topicsByScience as $scienceTopics)
                            <button type="button" class="tf-chip" data-filter-science="{{ $scienceTopics->first()->science_id }}">
                                {{ $scienceTopics->first()->science?->title }} <span>{{ $scienceTopics->count() }}</span>
                            </button>
                        @endforeach
                    </div>
                    <div class="topics-filter-row">
                        <select class="select-control tf-grade" data-filter-grade>
                            <option value="all">{{ __('Barcha sinflar') }}</option>
                            @foreach ($topicGrades as $grade)
                                <option value="{{ $grade->id }}">{{ $grade->title }}</option>
                            @endforeach
                        </select>
                        <div class="tf-search">
                            <i class="bi bi-search"></i>
                            <input type="search" class="text-control" placeholder="{{ __("Bo'lim yoki mavzu nomi bo'yicha qidirish") }}" data-filter-search>
                        </div>
                        <button type="button" class="tf-toggle-all" data-toggle-all-sections>
                            <i class="bi bi-arrows-expand"></i> <span>{{ __('Hammasini ochish') }}</span>
                        </button>
                    </div>
                </div>

                {{-- FANLAR → BO'LIMLAR → MAVZULAR --}}
                <div class="topics-groups">
                    @foreach ($topicsByScience as $scienceId => $scienceTopics)
                        @php
                            $science = $scienceTopics->first()->science;
                            $sectionsOfScience = $scienceTopics->sortBy([fn ($a, $b) => $a->grade_id <=> $b->grade_id, fn ($a, $b) => $a->section_id <=> $b->section_id, fn ($a, $b) => $a->id <=> $b->id])->groupBy('section_id');
                        @endphp
                        <div class="science-group" data-science-group="{{ $scienceId }}">
                            <div class="science-group-head">
                                <span class="science-group-icon"><i class="bi {{ $science?->icon ?: 'bi-journal-bookmark' }}"></i></span>
                                <span class="science-group-title">{{ $science?->title }}</span>
                                <span class="science-group-count">{{ $sectionsOfScience->count() }} bo'lim · {{ $scienceTopics->count() }} mavzu</span>
                            </div>

                            @foreach ($sectionsOfScience as $sectionTopics)
                                @php
                                    $section = $sectionTopics->first()->section;
                                @endphp
                                <div class="section-block" data-section-block data-section-id="{{ $section?->id }}" data-grade="{{ $section?->grade_id }}">
                                    <div class="section-block-head" data-section-toggle role="button" tabindex="0" aria-expanded="false"
                                        title="{{ __("Mavzularni ko'rsatish / yashirish") }}">
                                        <i class="bi bi-chevron-right section-chevron"></i>
                                        <div class="section-block-info">
                                            <span class="section-block-title"><i class="bi bi-folder2"></i> {{ $section?->title }}</span>
                                            <span class="section-block-meta">
                                                @if ($sectionTopics->first()->grade?->badgeTitle())
                                                    <span class="topic-chip">{{ $sectionTopics->first()->grade->badgeTitle() }}</span>
                                                @endif
                                                <span class="price-chip {{ ($section?->price ?? 0) > 0 ? 'is-paid' : '' }}">
                                                    {{ ($section?->price ?? 0) > 0 ? number_format($section->price, 0, '.', ' ')." so'm" : 'Bepul' }}
                                                </span>
                                                <span class="section-block-count">{{ trans_choice(':count ta mavzu', $sectionTopics->count()) }}</span>
                                            </span>
                                        </div>
                                        <button type="button" class="icon-btn icon-btn-edit" title="{{ __("Bo'lim narxini tahrirlash") }}"
                                            data-action="edit-section-price" data-section-id="{{ $section?->id }}"
                                            data-section-title="{{ $section?->title }}"
                                            data-section-price="{{ $section?->price }}">
                                            <i class="bi bi-cash-coin"></i>
                                        </button>
                                    </div>

                                    <div class="section-topics">
                                        @foreach ($sectionTopics as $topic)
                                            <div class="topic-row" data-topic-id="{{ $topic->id }}"
                                                data-search="{{ mb_strtolower($section?->title.' '.$topic->title.' '.$topic->description) }}">
                                                <span class="topic-row-num">{{ $loop->iteration }}</span>
                                                <div class="topic-row-body">
                                                    <div class="topic-title-cell">{{ $topic->title }}</div>
                                                    @if ($topic->description)
                                                        <div class="topic-desc-cell">{{ \Illuminate\Support\Str::limit($topic->description, 110) }}</div>
                                                    @endif
                                                </div>
                                                <div class="row-actions">
                                                    <button type="button" class="icon-btn icon-btn-edit" title="{{ __('Tahrirlash') }}"
                                                        data-action="edit-topic" data-topic-id="{{ $topic->id }}"
                                                        data-update-url="{{ route('topic.update', $topic->id) }}"
                                                        data-topic-title="{{ $topic->title }}"
                                                        data-topic-description="{{ $topic->description }}"
                                                        data-science-id="{{ $topic->science_id }}"
                                                        data-grade-id="{{ $topic->grade_id }}"
                                                        data-section-id="{{ $topic->section_id }}">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <form action="{{ route('topic.delete', $topic) }}"
                                                        onsubmit="return confirm(@js(__("Mavzu o'chirilsinmi?")))" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="icon-btn icon-btn-delete" title="{{ __("O'chirish") }}"
                                                            data-action="delete-topic" data-topic-id="{{ $topic->id }}">
                                                            <i class="bi bi-trash3"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div class="empty-hint topics-no-match" data-topics-empty hidden>
                    <i class="bi bi-search"></i> {{ __("Tanlangan filtr bo'yicha mavzu topilmadi.") }}
                </div>

                {{-- MAVZUNI TAHRIRLASH MODALI — bitta, action tugmadan olinadi --}}
                <div class="modal-overlay" id="editTopicModal">
                    <div class="modal-box">
                        <form action="" method="POST" id="editTopicForm">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="topic_id" id="edit_topic_id">

                            <div class="modal-head">
                                <div class="modal-title"><i class="bi bi-pencil-square"></i> {{ __('Mavzuni tahrirlash') }}</div>
                                <button type="button" class="modal-close" id="editTopicClose">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>

                            <div class="modal-body">
                                <div class="form-grid form-grid-2 mb-16">
                                    <div class="field">
                                        <label class="field-label">{{ __('Fan') }}</label>
                                        <select name="science_id" id="edit_science_id" class="select-control" required>
                                            @foreach ($sciences as $science)
                                                <option value="{{ $science->id }}">{{ $science->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="field">
                                        <label class="field-label">{{ __('Sinf') }}</label>
                                        <select name="grade_id" id="edit_grade_id" class="select-control" required>
                                            @foreach ($grades as $grade)
                                                <option value="{{ $grade->id }}">{{ $grade->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="field mb-16">
                                    <label class="field-label">{{ __("Bo'lim") }}</label>
                                    <select name="section_id" id="edit_section_id" class="select-control" required>
                                        @foreach ($sections as $section)
                                            <option value="{{ $section->id }}">{{ $section->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="field mb-16">
                                    <label class="field-label">{{ __('Mavzu nomi') }}</label>
                                    <input type="text" name="topic_title" id="edit_topic_title" class="text-control" required>
                                </div>

                                <div class="field">
                                    <label class="field-label">{{ __('Mavzu tavsifi') }}</label>
                                    <textarea name="topic_description" id="edit_topic_description" class="text-control" rows="3"></textarea>
                                </div>
                            </div>

                            <div class="modal-actions">
                                <button type="button" class="btn-ghost" id="editTopicCancel">{{ __('Bekor qilish') }}</button>
                                <button type="submit" class="btn-primary">
                                    <i class="bi bi-check-circle"></i> {{ __('Saqlash') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="empty-hint">
                    <i class="bi bi-info-circle"></i>
                    {{ __('Hali mavzu yaratilmagan —') }} <a href="#sectionTopicForm">{{ __("forma orqali qo'shing") }}</a>
                </div>
            @endif
        </div>

        {{-- ========================================================= --}}
        {{-- BO'LIM NARXINI TAHRIRLASH MODALI --}}
        {{-- ========================================================= --}}
        <div class="modal-overlay" id="editSectionPriceModal">
            <div class="modal-box">
                <form action="" method="POST" id="editSectionPriceForm">
                    @csrf
                    @method('PUT')

                    <div class="modal-head">
                        <div class="modal-title"><i class="bi bi-cash-coin"></i> {{ __("Bo'lim narxini tahrirlash") }}</div>
                        <button type="button" class="modal-close" id="editSectionPriceClose">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="field mb-16">
                            <label class="field-label" id="editSectionPriceLabel">{{ __("Bo'lim") }}</label>
                        </div>
                        <div class="field mb-16">
                            <label class="field-label">{{ __('Narx turi') }}</label>
                            <div class="mode-toggle" id="editPricingModeToggle">
                                <button type="button" class="mode-btn" data-pricing-mode="free">{{ __('Bepul') }}</button>
                                <button type="button" class="mode-btn" data-pricing-mode="paid">{{ __('Pullik') }}</button>
                            </div>
                        </div>
                        <div class="field" id="editSectionPricePanel">
                            <label class="field-label">{{ __("Narx (so'm) — 1 oylik") }}</label>
                            <input type="number" name="price" id="edit_section_price" class="text-control" min="0">
                            <div class="field-hint">{{ __('Narx 1 oy uchun amal qiladi.') }}</div>
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn-ghost" id="editSectionPriceCancel">{{ __('Bekor qilish') }}</button>
                        <button type="submit" class="btn-primary"><i class="bi bi-check-circle"></i> {{ __('Saqlash') }}</button>
                    </div>
                </form>
            </div>
        </div>
            </div>
        </div>
    </div>

    @include('lessons.partials.styles')

    <link rel="stylesheet" href="{{ asset('css/pages/topics-index.css') }}?v={{ @filemtime(public_path('css/pages/topics-index.css')) }}">

    {{-- ============================================================ --}}
    {{-- BO'LIM REJIMI — "Yangi yaratish" / "Mavjudga qo'shish"         --}}
    {{-- ============================================================ --}}
    <script src="{{ asset('js/pages/topics-index.js') }}?v={{ @filemtime(public_path('js/pages/topics-index.js')) }}"></script>

    {{-- ============================================================ --}}
    {{-- BEPUL/PULLIK — yangi bo'lim narxini belgilash                  --}}
    {{-- ============================================================ --}}
    <script>
        (function() {
            const toggle = document.getElementById('pricingModeToggle');
            const pricePanel = document.getElementById('sectionPricePanel');
            const priceInput = document.getElementById('section_price');
            if (!toggle || !pricePanel || !priceInput) return;

            function setPricingMode(mode) {
                toggle.querySelectorAll('.mode-btn').forEach(btn => {
                    btn.classList.toggle('active', btn.dataset.pricingMode === mode);
                });

                if (mode === 'free') {
                    pricePanel.style.display = 'none';
                    priceInput.value = 0;
                } else {
                    pricePanel.style.display = '';
                    if (!Number(priceInput.value)) priceInput.value = '';
                }
            }

            toggle.addEventListener('click', (e) => {
                const btn = e.target.closest('.mode-btn');
                if (btn) setPricingMode(btn.dataset.pricingMode);
            });

            setPricingMode(Number('{{ old('price', 0) }}') > 0 ? 'paid' : 'free');
        })();
    </script>

    {{-- Mavjud bo'lim tanlanganda fan va sinf avtomatik to'ldiriladi. --}}
    <script>
        (function() {
            const sectionSelect = document.getElementById('section_id_select');
            const science = document.getElementById('science');
            const grade = document.getElementById('grade');
            if (!sectionSelect) return;
            sectionSelect.addEventListener('change', function() {
                const option = sectionSelect.options[sectionSelect.selectedIndex];
                if (option?.dataset.science) science.value = option.dataset.science;
                if (option?.dataset.grade) grade.value = option.dataset.grade;
            });
        })();
    </script>

    {{-- ============================================================ --}}
    {{-- BO'LIM NARXINI TAHRIRLASH MODALI                               --}}
    {{-- ============================================================ --}}
    <script>
        (function() {
            const modal = document.getElementById('editSectionPriceModal');
            const form = document.getElementById('editSectionPriceForm');
            const label = document.getElementById('editSectionPriceLabel');
            const toggle = document.getElementById('editPricingModeToggle');
            const pricePanel = document.getElementById('editSectionPricePanel');
            const priceInput = document.getElementById('edit_section_price');
            const closeBtn = document.getElementById('editSectionPriceClose');
            const cancelBtn = document.getElementById('editSectionPriceCancel');
            if (!modal || !form) return;

            function setPricingMode(mode) {
                toggle.querySelectorAll('.mode-btn').forEach(btn => {
                    btn.classList.toggle('active', btn.dataset.pricingMode === mode);
                });
                pricePanel.style.display = mode === 'paid' ? '' : 'none';
                if (mode === 'free') priceInput.value = 0;
            }

            toggle.addEventListener('click', (e) => {
                const btn = e.target.closest('.mode-btn');
                if (btn) setPricingMode(btn.dataset.pricingMode);
            });

            function openModal(btn) {
                form.action = '{{ url('/section') }}/' + btn.dataset.sectionId;
                label.textContent = "Bo'lim: " + btn.dataset.sectionTitle;
                const price = Number(btn.dataset.sectionPrice || 0);
                priceInput.value = price > 0 ? price : '';
                setPricingMode(price > 0 ? 'paid' : 'free');
                modal.classList.add('show');
            }

            function closeModal() {
                modal.classList.remove('show');
            }

            document.querySelectorAll('[data-action="edit-section-price"]').forEach(btn => {
                btn.addEventListener('click', () => openModal(btn));
            });

            closeBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
            });
        })();
    </script>

    @include('lessons.partials.toast')

    <script src="{{ asset('js/pages/topics-index-2.js') }}?v={{ @filemtime(public_path('js/pages/topics-index-2.js')) }}"></script>
@endsection
