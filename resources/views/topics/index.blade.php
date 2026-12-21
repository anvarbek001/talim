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

    <style>
        .page-eyebrow { display: inline-flex; align-items: center; gap: 6px; font-size: .72rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: var(--primary); margin-bottom: 4px; }
        .topics-page .page-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 14px; flex-wrap: wrap; }
        .head-link { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 12px; border: 1px solid var(--line); background: var(--card); color: var(--text); font-weight: 700; font-size: .84rem; text-decoration: none; transition: .2s; white-space: nowrap; }
        .head-link:hover { border-color: var(--primary); color: var(--primary); }
        .stat-strip { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
        .stat-tile { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-radius: 14px; background: var(--card); border: 1px solid var(--line); }
        .stat-tile > i { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; background: var(--primary-soft); color: var(--primary); font-size: 1.05rem; }
        .stat-tile b { display: block; font-size: 1.25rem; line-height: 1.1; }
        .stat-tile span { font-size: .76rem; color: var(--muted); }

        .ai-curriculum-link { display: flex; align-items: center; gap: 14px; padding: 16px 18px; margin-bottom: 18px; border-radius: 16px; text-decoration: none; color: var(--text); background: linear-gradient(var(--card), var(--card)) padding-box, linear-gradient(120deg, #7C5CFF, #F2A93B, #12B886) border-box; border: 1.5px solid transparent; box-shadow: var(--shadow-sm); transition: .2s; }
        .ai-curriculum-link:hover { transform: translateY(-1px); color: var(--text); }
        .ai-curriculum-icon { width: 44px; height: 44px; flex-shrink: 0; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 1.2rem; background: linear-gradient(135deg, #7C5CFF, #F2A93B); }
        .ai-curriculum-body { flex: 1; display: grid; gap: 2px; min-width: 0; }
        .ai-curriculum-title { font-weight: 800; }
        .ai-curriculum-text { font-size: .84rem; color: var(--muted); }
        .ai-curriculum-beta { font-size: .6rem; font-weight: 800; text-transform: uppercase; padding: 2px 8px; border-radius: 999px; background: var(--mint-soft); color: var(--mint); vertical-align: middle; }
        .ai-curriculum-arrow { color: #7C5CFF; font-size: 1.2rem; }

        /* Keng ekranda: chapda yaratish formasi, o'ngda ro'yxat; torroq ekranda ustma-ust. */
        .topics-layout { display: grid; grid-template-columns: minmax(320px, 420px) minmax(0, 1fr); gap: 20px; align-items: start; }
        .topics-layout .card { margin-bottom: 0; }
        .topics-create .split-row { grid-template-columns: 1fr; gap: 14px; }
        .topics-create .split-divider { display: none; }
        .topics-create .split-col-head { flex-wrap: wrap; }
        .topics-create .form-actions .btn-primary { width: 100%; justify-content: center; }
        .topics-list-card { min-height: 100%; }

        /* Bo'limlar yig'iladigan (akkordeon): odatda faqat sarlavha ko'rinadi. */
        .topics-filter-row { grid-template-columns: 180px minmax(0, 1fr) auto; }
        .tf-toggle-all { display: inline-flex; align-items: center; gap: 6px; padding: 0 14px; border-radius: 12px; border: 1px solid var(--line); background: transparent; color: var(--text); font-weight: 700; font-size: .8rem; cursor: pointer; white-space: nowrap; }
        .tf-toggle-all:hover { border-color: var(--primary); color: var(--primary); }
        .section-block { margin-bottom: 8px; transition: border-color .2s; }
        .section-block-head { cursor: pointer; user-select: none; }
        .section-block-head:hover { background: var(--primary-soft); }
        .section-block-head:focus-visible { outline: 2px solid var(--primary); outline-offset: -2px; }
        .section-chevron { color: var(--muted); transition: transform .2s; flex-shrink: 0; }
        .section-block.is-open { border-color: rgba(124, 92, 255, .45); }
        .section-block.is-open .section-chevron { transform: rotate(90deg); color: var(--primary); }
        .section-block .section-topics { display: none; }
        .section-block.is-open .section-topics { display: block; }

        @media (max-width: 1180px) {
            .topics-layout { grid-template-columns: 1fr; }
            .topics-create .split-row { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 760px) {
            .topics-create .split-row { grid-template-columns: 1fr; }
            .stat-strip { gap: 8px; }
            .topics-filter-row { grid-template-columns: 1fr; }
            .tf-toggle-all { padding: 10px 14px; justify-content: center; }
            .stat-tile { padding: 10px; gap: 8px; }
            .stat-tile > i { width: 32px; height: 32px; }
            .head-link { width: 100%; justify-content: center; }
            .section-block-head { align-items: flex-start; }
            .topic-row { padding: 9px 10px; }
            .topic-row-num { display: none; }
            .ai-curriculum-text { display: none; }
        }
    </style>

    {{-- ============================================================ --}}
    {{-- BO'LIM REJIMI — "Yangi yaratish" / "Mavjudga qo'shish"         --}}
    {{-- ============================================================ --}}
    <script>
        (function() {
            const toggle = document.getElementById('sectionModeToggle');
            const newPanel = document.getElementById('sectionNewPanel');
            const existingPanel = document.getElementById('sectionExistingPanel');
            let science = document.getElementById('science');
            let grade = document.getElementById('grade');

            const sectionTitleInput = document.getElementById('section_title');
            const sectionIdSelect = document.getElementById('section_id_select');

            function setMode(mode) {
                toggle.querySelectorAll('.mode-btn').forEach(btn => {
                    btn.classList.toggle('active', btn.dataset.mode === mode);
                });

                if (mode === 'new') {
                    newPanel.style.display = '';
                    existingPanel.style.display = 'none';
                    sectionTitleInput.required = true;
                    sectionIdSelect.required = false;
                    science.value = '';
                    grade.value = '';
                    sectionIdSelect.value = '';
                } else {
                    newPanel.style.display = 'none';
                    existingPanel.style.display = '';
                    sectionTitleInput.required = false;
                    sectionIdSelect.required = true;
                    science.value = '';
                    grade.value = '';
                    sectionIdSelect.value = '';
                }
            }

            toggle.addEventListener('click', (e) => {
                const btn = e.target.closest('.mode-btn');
                if (btn) setMode(btn.dataset.mode);
            });

            // Boshlang'ich holat: agar oldingi validatsiyadan qaytgan
            // "section_id" tanlangan bo'lsa, "mavjud" rejimida ochiladi.
            setMode(sectionIdSelect.value ? 'existing' : 'new');
        })();
    </script>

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

    <script>
        // MAVZUNI TAHRIRLASH — bitta modal; forma manzili bosilgan tugmadan olinadi.
        (function() {
            const modal = document.getElementById('editTopicModal');
            const form = document.getElementById('editTopicForm');
            if (!modal || !form) return;

            function openModal(btn) {
                form.action = btn.dataset.updateUrl;
                document.getElementById('edit_topic_id').value = btn.dataset.topicId;
                document.getElementById('edit_topic_title').value = btn.dataset.topicTitle;
                document.getElementById('edit_topic_description').value = btn.dataset.topicDescription || '';
                document.getElementById('edit_science_id').value = btn.dataset.scienceId;
                document.getElementById('edit_grade_id').value = btn.dataset.gradeId;
                document.getElementById('edit_section_id').value = btn.dataset.sectionId;
                modal.classList.add('show');
            }

            function closeModal() {
                modal.classList.remove('show');
            }

            document.querySelectorAll('[data-action="edit-topic"]').forEach(btn => {
                btn.addEventListener('click', () => openModal(btn));
            });
            document.getElementById('editTopicClose').addEventListener('click', closeModal);
            document.getElementById('editTopicCancel').addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
            });
        })();

        // MAVZULAR FILTRI — fan, sinf va qidiruv; tanlov brauzerda eslab qolinadi.
        (function() {
            const chips = document.querySelectorAll('[data-filter-science]');
            if (!chips.length) return;
            const gradeSelect = document.querySelector('[data-filter-grade]');
            const searchInput = document.querySelector('[data-filter-search]');
            const emptyHint = document.querySelector('[data-topics-empty]');
            const storageKey = 'lessons.topicsFilter';
            let science = 'all';

            try {
                const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
                if (saved.science && document.querySelector('[data-filter-science="' + saved.science + '"]')) science = saved.science;
                if (saved.grade && gradeSelect.querySelector('option[value="' + saved.grade + '"]')) gradeSelect.value = saved.grade;
            } catch (e) {}

            function apply() {
                const grade = gradeSelect.value;
                const query = searchInput.value.trim().toLowerCase();
                let visibleTopics = 0;

                chips.forEach(chip => chip.classList.toggle('is-active', chip.dataset.filterScience === science));

                document.querySelectorAll('[data-science-group]').forEach(group => {
                    let groupVisible = 0;
                    const scienceMatch = science === 'all' || group.dataset.scienceGroup === science;

                    group.querySelectorAll('[data-section-block]').forEach(block => {
                        let blockVisible = 0;
                        const gradeMatch = grade === 'all' || block.dataset.grade === grade;

                        block.querySelectorAll('.topic-row').forEach(row => {
                            const show = scienceMatch && gradeMatch && (!query || row.dataset.search.includes(query));
                            row.hidden = !show;
                            if (show) blockVisible++;
                        });

                        block.hidden = blockVisible === 0;
                        // Qidiruvda mos mavzusi bor bo'limlar o'zi ochiladi.
                        if (query) setOpen(block, blockVisible > 0);
                        groupVisible += blockVisible;
                    });

                    group.hidden = groupVisible === 0;
                    visibleTopics += groupVisible;
                });

                emptyHint.hidden = visibleTopics > 0;
                if (typeof toggleAllBtn !== 'undefined') syncToggleAll();
                try {
                    localStorage.setItem(storageKey, JSON.stringify({ science: science, grade: gradeSelect.value }));
                } catch (e) {}
            }

            // ── Bo'limlarni ochish/yopish ─────────────────────────────
            const openKey = 'lessons.openSections';
            const toggleAllBtn = document.querySelector('[data-toggle-all-sections]');
            let openIds = [];
            try { openIds = JSON.parse(localStorage.getItem(openKey) || '[]'); } catch (e) {}

            function setOpen(block, open) {
                block.classList.toggle('is-open', open);
                block.querySelector('[data-section-toggle]').setAttribute('aria-expanded', open ? 'true' : 'false');
                const folder = block.querySelector('.section-block-title i');
                if (folder) folder.className = open ? 'bi bi-folder2-open' : 'bi bi-folder2';
            }

            function rememberOpen() {
                const ids = Array.from(document.querySelectorAll('[data-section-block].is-open')).map(b => b.dataset.sectionId);
                try { localStorage.setItem(openKey, JSON.stringify(ids)); } catch (e) {}
                syncToggleAll();
            }

            function syncToggleAll() {
                const visible = Array.from(document.querySelectorAll('[data-section-block]')).filter(b => !b.hidden);
                const allOpen = visible.length > 0 && visible.every(b => b.classList.contains('is-open'));
                toggleAllBtn.dataset.state = allOpen ? 'open' : 'closed';
                toggleAllBtn.querySelector('span').textContent = allOpen ? 'Hammasini yopish' : 'Hammasini ochish';
                toggleAllBtn.querySelector('i').className = allOpen ? 'bi bi-arrows-collapse' : 'bi bi-arrows-expand';
            }

            document.querySelectorAll('[data-section-block]').forEach(block => {
                setOpen(block, openIds.includes(block.dataset.sectionId));
                const head = block.querySelector('[data-section-toggle]');
                const toggle = (e) => {
                    if (e.target.closest('[data-action]')) return; // narx tugmasi bo'limni ochib-yopmasin
                    setOpen(block, !block.classList.contains('is-open'));
                    rememberOpen();
                };
                head.addEventListener('click', toggle);
                head.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggle(e);
                    }
                });
            });

            toggleAllBtn.addEventListener('click', () => {
                const open = toggleAllBtn.dataset.state !== 'open';
                document.querySelectorAll('[data-section-block]').forEach(block => {
                    if (!block.hidden) setOpen(block, open);
                });
                rememberOpen();
            });

            chips.forEach(chip => chip.addEventListener('click', () => {
                science = chip.dataset.filterScience;
                apply();
            }));
            gradeSelect.addEventListener('change', apply);
            searchInput.addEventListener('input', () => {
                apply();
                // Qidiruv tozalansa — avval o'zingiz ochgan bo'limlar holatiga qaytadi.
                if (!searchInput.value.trim()) {
                    let saved = [];
                    try { saved = JSON.parse(localStorage.getItem(openKey) || '[]'); } catch (e) {}
                    document.querySelectorAll('[data-section-block]').forEach(b => setOpen(b, saved.includes(b.dataset.sectionId)));
                }
                syncToggleAll();
            });
            apply();
            syncToggleAll();
        })();
    </script>
@endsection
