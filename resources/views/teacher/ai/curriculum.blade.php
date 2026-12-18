@extends('layouts.teacher')

@section('title', __("SI bilan bo'lim va mavzular"))

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1><i class="bi bi-stars" style="color:#7C5CFF;"></i> {{ __("SI bilan bo'lim va mavzular") }} <span class="ai-beta">{{ __('Sinov') }}</span></h1>
                <p class="page-sub">{{ __("Fan va sinfni tanlang — sun'iy intellekt bo'limlar va mavzular rejasini tuzadi.") }}
                    {{ __("Mavjud bo'limga yangi mavzular ham taklif qila oladi. Tahrirlab, bir bosishda saqlaysiz.") }}</p>
            </div>
            <a href="{{ route('topics.index') }}" class="ai-back"><i class="bi bi-arrow-left"></i> {{ __("Bo'lim va mavzular") }}</a>
        </div>

        @if (session('error'))
            <div class="ai-alert ai-alert-error fade-up"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="ai-alert fade-up"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif

        @php
            $mode = old('mode', $mySections->isEmpty() ? 'new' : (old('section_id') ? 'existing' : 'new'));
        @endphp

        <div class="fade-up" style="margin-bottom:14px;">@include('layouts.partials.ai-test-mode-note')</div>

        <div class="ai-layout">
            <form method="POST" action="{{ route('teacher-ai.curriculum.generate') }}" class="card ai-form fade-up" id="aiForm">
                @csrf
                <div class="ai-mode">
                    <label class="ai-mode-opt"><input type="radio" name="mode" value="new" @checked($mode === 'new')> {{ __("Yangi bo'limlar") }}</label>
                    <label class="ai-mode-opt {{ $mySections->isEmpty() ? 'is-disabled' : '' }}"><input type="radio" name="mode" value="existing" @checked($mode === 'existing') @disabled($mySections->isEmpty())> {{ __("Mavjud bo'limga mavzular") }}</label>
                </div>

                <div data-mode-panel="new">
                    <div class="ai-row">
                        <div>
                            <label class="ai-label" for="science_id">{{ __('Fan') }}</label>
                            <select name="science_id" id="science_id" class="ai-input">
                                <option value="" disabled @selected(! old('science_id'))>{{ __('Tanlang') }}</option>
                                @foreach ($sciences as $science)
                                    <option value="{{ $science->id }}" @selected((int) old('science_id') === $science->id)>{{ $science->title }}</option>
                                @endforeach
                            </select>
                            @error('science_id')
                                <div class="ai-field-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="ai-label" for="grade_id">{{ __('Sinf') }}</label>
                            <select name="grade_id" id="grade_id" class="ai-input">
                                <option value="" disabled @selected(! old('grade_id'))>{{ __('Tanlang') }}</option>
                                @foreach ($grades as $grade)
                                    <option value="{{ $grade->id }}" @selected((int) old('grade_id') === $grade->id)>{{ $grade->title }}</option>
                                @endforeach
                            </select>
                            @error('grade_id')
                                <div class="ai-field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <label class="ai-label" for="sections_count">{{ __("Bo'limlar soni") }}</label>
                    <input type="number" name="sections_count" id="sections_count" class="ai-input" min="1" max="8" value="{{ old('sections_count', 3) }}" required>
                    @error('sections_count')
                        <div class="ai-field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div data-mode-panel="existing">
                    <label class="ai-label" for="section_id">{{ __("Bo'lim") }}</label>
                    <select name="section_id" id="section_id" class="ai-input">
                        <option value="" disabled @selected(! old('section_id'))>{{ __("Bo'limni tanlang") }}</option>
                        @foreach ($mySections as $section)
                            <option value="{{ $section->id }}" @selected((int) old('section_id') === $section->id)>
                                {{ $section->science?->title }} | {{ $section->grade?->title }} | {{ $section->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('section_id')
                        <div class="ai-field-error">{{ $message }}</div>
                    @enderror
                </div>

                <label class="ai-label" for="topics_count">{{ __("Har bir bo'limda mavzular soni") }}</label>
                <input type="number" name="topics_count" id="topics_count" class="ai-input" min="2" max="12" value="{{ old('topics_count', 5) }}" required>
                @error('topics_count')
                    <div class="ai-field-error">{{ $message }}</div>
                @enderror

                <label class="ai-label" for="note">{{ __("Qo'shimcha talab (ixtiyoriy)") }}</label>
                <textarea name="note" id="note" class="ai-input" rows="3" maxlength="1000"
                    placeholder="{{ __("Masalan: 1-chorak uchun; DTMga tayyorlov; amaliy mashg'ulotlar ko'proq bo'lsin") }}">{{ old('note') }}</textarea>

                <button type="submit" class="ai-submit" id="aiSubmit">
                    <i class="bi bi-stars"></i> <span>{{ __('Reja tuzish') }}</span>
                </button>
                <div class="ai-hint">{{ __('Odatda 10–40 soniya davom etadi.') }}</div>
            </form>

            <div class="ai-results fade-up">
                @if ($plan)
                    <form method="POST" action="{{ route('teacher-ai.curriculum.save') }}" id="aiSaveForm" class="ai-results">
                        @csrf
                        <div class="ai-review-note"><i class="bi bi-pencil-square"></i>
                            <div>
                                <b>{{ $plan['science'] }} · {{ $plan['grade'] }}</b> {{ __("— nomlarni tahrirlang, keraksizini o'chiring yoki o'zingiz mavzu qo'shing.") }}
                                @if ($plan['section_id'])
                                    {{ __("Mavzular tanlangan bo'limga qo'shiladi.") }}
                                @else
                                    {{ __("Bo'limlar bepul (narx 0) saqlanadi — narxni keyin belgilaysiz.") }}
                                @endif
                            </div>
                        </div>

                        @foreach ($plan['sections'] as $sIndex => $section)
                            <div class="card ai-section" data-section data-index="{{ $sIndex }}">
                                <div class="ai-section-head">
                                    <i class="bi bi-folder2-open"></i>
                                    @if ($plan['section_id'])
                                        <div class="ai-section-fixed">{{ $section['title'] }}</div>
                                    @else
                                        <input type="text" name="sections[{{ $sIndex }}][title]" class="ai-input ai-section-title" value="{{ $section['title'] }}" required minlength="3" maxlength="255">
                                        <button type="button" class="ai-icon-btn" data-remove-section title="{{ __("Bo'limni o'chirish") }}"><i class="bi bi-trash3"></i></button>
                                    @endif
                                </div>
                                @unless ($plan['section_id'])
                                    <textarea name="sections[{{ $sIndex }}][description]" class="ai-input ai-desc" rows="2" maxlength="2000" placeholder="{{ __("Bo'lim tavsifi") }}">{{ $section['description'] }}</textarea>
                                @endunless

                                <div class="ai-topics" data-topics>
                                    @foreach ($section['topics'] as $tIndex => $topic)
                                        <div class="ai-topic" data-topic>
                                            <span class="ai-topic-num"></span>
                                            <div class="ai-topic-fields">
                                                <input type="text" name="sections[{{ $sIndex }}][topics][{{ $tIndex }}][title]" class="ai-input ai-topic-title" value="{{ $topic['title'] }}" required minlength="3" maxlength="255">
                                                <input type="text" name="sections[{{ $sIndex }}][topics][{{ $tIndex }}][description]" class="ai-input ai-topic-desc" value="{{ $topic['description'] }}" maxlength="2000" placeholder="{{ __('Qisqa tavsif') }}">
                                            </div>
                                            <button type="button" class="ai-icon-btn" data-remove-topic title="{{ __("Mavzuni o'chirish") }}"><i class="bi bi-x-lg"></i></button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="ai-add-topic" data-add-topic><i class="bi bi-plus-lg"></i> {{ __("Mavzu qo'shish") }}</button>
                            </div>
                        @endforeach

                        <div class="card ai-save">
                            @if ($errors->has('sections') || $errors->has('sections.*'))
                                <div class="ai-field-error" style="margin-bottom:8px;">{{ $errors->first() }}</div>
                            @endif
                            <button type="submit" class="ai-submit ai-save-btn"><i class="bi bi-check2-circle"></i> <span>{{ __('Hammasini saqlash') }}</span></button>
                            <div class="ai-hint">{{ __("Saqlangach, mavzular video dars, test va kitob yuklashda tanlanadigan bo'ladi.") }}</div>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('teacher-ai.curriculum.discard') }}" style="text-align:center;">
                        @csrf
                        <button type="submit" class="ai-discard"><i class="bi bi-x-circle"></i> {{ __('Rejani bekor qilish') }}</button>
                    </form>
                @else
                    <div class="card ai-empty">
                        <i class="bi bi-diagram-3"></i>
                        <div>{{ __("Bo'limlar va mavzular rejasi shu yerda paydo bo'ladi.") }}</div>
                        <small>{{ __('Chapdagi formada fan va sinfni tanlab, "Reja tuzish" tugmasini bosing.') }}</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
        .ai-back { display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; border-radius: 10px; border: 1px solid var(--line); color: var(--text); font-weight: 700; font-size: .82rem; text-decoration: none; }
        .ai-beta { font-size: .62rem; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; padding: 3px 9px; border-radius: 999px; background: linear-gradient(90deg, #7C5CFF, #F2A93B); color: #fff; vertical-align: middle; }
        .ai-alert { display: flex; align-items: center; gap: 10px; background: var(--mint-soft); color: var(--mint); border-radius: 12px; padding: 13px 16px; font-weight: 600; font-size: .88rem; margin-bottom: 14px; }
        .ai-alert-error { background: var(--coral-soft); color: var(--coral); }
        .ai-layout { display: grid; grid-template-columns: minmax(280px, 400px) 1fr; gap: 20px; align-items: start; }
        .ai-form { position: sticky; top: 90px; }
        .ai-mode { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; padding: 4px; border-radius: 12px; background: var(--bg-soft, var(--bg)); border: 1px solid var(--line); margin-bottom: 6px; }
        .ai-mode-opt { display: flex; align-items: center; justify-content: center; gap: 6px; padding: 8px; border-radius: 9px; font-size: .8rem; font-weight: 700; cursor: pointer; text-align: center; }
        .ai-mode-opt:has(input:checked) { background: #7C5CFF; color: #fff; }
        .ai-mode-opt input { display: none; }
        .ai-mode-opt.is-disabled { opacity: .45; cursor: default; }
        .ai-label { display: block; font-weight: 700; font-size: .82rem; margin: 12px 0 6px; }
        .ai-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--bg-soft, var(--bg)); color: var(--text); font: inherit; font-size: .88rem; }
        .ai-input:focus { outline: none; border-color: #7C5CFF; }
        textarea.ai-input { resize: vertical; }
        .ai-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .ai-field-error { color: var(--coral); font-size: .78rem; margin-top: 4px; }
        .ai-submit { width: 100%; margin-top: 18px; padding: 12px; border: none; border-radius: 12px; font-weight: 800; color: #fff; background: linear-gradient(90deg, #7C5CFF, #F2A93B); display: inline-flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; }
        .ai-submit:disabled { opacity: .6; cursor: default; }
        .ai-submit.is-loading i { animation: ai-spin 1s linear infinite; }
        @keyframes ai-spin { to { transform: rotate(360deg); } }
        .ai-hint { text-align: center; font-size: .75rem; color: var(--muted); margin-top: 8px; }
        .ai-results { display: flex; flex-direction: column; gap: 14px; }
        .ai-review-note { display: flex; gap: 10px; font-size: .82rem; color: var(--muted); padding: 10px 14px; border-radius: 12px; background: var(--primary-soft); }
        .ai-review-note i { color: var(--primary); }
        .ai-review-note b { color: var(--text); }
        .ai-section-head { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
        .ai-section-head > i { font-size: 1.2rem; color: #7C5CFF; }
        .ai-section-title { font-weight: 800; }
        .ai-section-fixed { font-weight: 800; font-size: 1rem; }
        .ai-desc { font-size: .82rem; margin-bottom: 10px; }
        .ai-topics { display: grid; gap: 8px; counter-reset: topic; }
        .ai-topic { display: flex; gap: 8px; align-items: flex-start; padding: 8px; border-radius: 12px; border: 1px solid var(--line); }
        .ai-topic-num { counter-increment: topic; flex-shrink: 0; width: 26px; height: 26px; margin-top: 6px; border-radius: 8px; background: var(--primary-soft); color: var(--primary); display: inline-flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 700; }
        .ai-topic-num::before { content: counter(topic); }
        .ai-topic-fields { flex: 1; display: grid; gap: 6px; }
        .ai-topic-title { font-weight: 700; padding: 8px 10px; }
        .ai-topic-desc { font-size: .8rem; padding: 6px 10px; color: var(--muted); }
        .ai-icon-btn { flex-shrink: 0; width: 34px; height: 34px; border-radius: 10px; border: 1px solid var(--line); background: transparent; color: var(--coral); cursor: pointer; }
        .ai-icon-btn:hover { background: var(--coral-soft); }
        .ai-add-topic { margin-top: 10px; padding: 7px 12px; border-radius: 10px; border: 1px dashed var(--line); background: transparent; color: var(--text); font-weight: 700; font-size: .8rem; cursor: pointer; }
        .ai-add-topic:hover { border-color: #7C5CFF; color: #7C5CFF; }
        .ai-save { border: 1px solid #7C5CFF55; }
        .ai-save-btn { margin-top: 0; background: linear-gradient(90deg, var(--mint), #3BB8A0); }
        .ai-discard { border: none; background: transparent; color: var(--muted); font-size: .8rem; cursor: pointer; }
        .ai-empty { text-align: center; padding: 50px 20px; color: var(--muted); }
        .ai-empty i { font-size: 2rem; color: #7C5CFF; display: block; margin-bottom: 8px; }
        @media (max-width: 900px) { .ai-layout { grid-template-columns: 1fr; } .ai-form { position: static; } .page-head { flex-direction: column; } }
    </style>
@endsection

@section('scripts')
    <script>
        (function () {
            const form = document.getElementById('aiForm');

            function syncMode() {
                const mode = form.querySelector('input[name="mode"]:checked')?.value || 'new';
                form.querySelectorAll('[data-mode-panel]').forEach(function (panel) {
                    const active = panel.dataset.modePanel === mode;
                    panel.hidden = !active;
                    panel.querySelectorAll('select, input').forEach(function (field) { field.disabled = !active; });
                });
            }
            form.addEventListener('change', function (event) {
                if (event.target.name === 'mode') syncMode();
            });
            syncMode();

            form.addEventListener('submit', function () {
                const btn = document.getElementById('aiSubmit');
                btn.disabled = true;
                btn.classList.add('is-loading');
                btn.querySelector('span').textContent = 'SI reja tuzmoqda...';
            });

            let nextTopicIndex = 1000;
            document.addEventListener('click', function (event) {
                const removeTopic = event.target.closest('[data-remove-topic]');
                if (removeTopic) {
                    const list = removeTopic.closest('[data-topics]');
                    if (list.querySelectorAll('[data-topic]').length <= 1) {
                        alert("Bo'limda kamida bitta mavzu qolishi kerak.");
                        return;
                    }
                    removeTopic.closest('[data-topic]').remove();
                    return;
                }

                const removeSection = event.target.closest('[data-remove-section]');
                if (removeSection) {
                    if (document.querySelectorAll('[data-section]').length <= 1) {
                        alert("Kamida bitta bo'lim qolishi kerak.");
                        return;
                    }
                    removeSection.closest('[data-section]').remove();
                    return;
                }

                const addTopic = event.target.closest('[data-add-topic]');
                if (addTopic) {
                    const section = addTopic.closest('[data-section]');
                    const prefix = 'sections[' + section.dataset.index + '][topics][' + (nextTopicIndex++) + ']';
                    const row = document.createElement('div');
                    row.className = 'ai-topic';
                    row.setAttribute('data-topic', '');
                    row.innerHTML = '<span class="ai-topic-num"></span>'
                        + '<div class="ai-topic-fields">'
                        + '<input type="text" class="ai-input ai-topic-title" required minlength="3" maxlength="255" placeholder="Mavzu nomi">'
                        + '<input type="text" class="ai-input ai-topic-desc" maxlength="2000" placeholder="Qisqa tavsif">'
                        + '</div>'
                        + '<button type="button" class="ai-icon-btn" data-remove-topic title="Mavzuni o\'chirish"><i class="bi bi-x-lg"></i></button>';
                    row.querySelector('.ai-topic-title').name = prefix + '[title]';
                    row.querySelector('.ai-topic-desc').name = prefix + '[description]';
                    section.querySelector('[data-topics]').appendChild(row);
                    row.querySelector('.ai-topic-title').focus();
                }
            });

            document.getElementById('aiSaveForm')?.addEventListener('submit', function () {
                const btn = this.querySelector('.ai-save-btn');
                btn.disabled = true;
                btn.querySelector('span').textContent = 'Saqlanmoqda...';
            });
        })();
    </script>
@endsection
