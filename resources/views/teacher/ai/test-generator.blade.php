@extends('layouts.teacher')

@section('title', __('SI bilan test tuzish'))

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1><i class="bi bi-stars" style="color:#7C5CFF;"></i> {{ __('SI bilan test tuzish') }} <span class="ai-beta">{{ __('Sinov') }}</span></h1>
                <p class="page-sub">{{ __("Mavzu matnini kiriting — sun'iy intellekt shu matn asosida test savollarini tuzadi.") }}
                    Natijani tahrirlab, "Testlarim"ga saqlashingiz mumkin.</p>
            </div>
        </div>

        @unless ($isConfigured)
            <div class="ai-alert ai-alert-error fade-up"><i class="bi bi-key-fill"></i>
                {{ __('SI sozlanmagan:') }} <code>{{ __('.env') }}</code> {{ __('faylida') }} <code>{{ __('GEMINI_API_KEY') }}</code> {{ __('ni kiriting (kalit: aistudio.google.com).') }}</div>
        @endunless
        @if (session('error'))
            <div class="ai-alert ai-alert-error fade-up"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="ai-alert fade-up"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif

        <div class="ai-privacy fade-up"><i class="bi bi-shield-exclamation"></i>
            {{ __('Bepul SI tarifida yuborilgan matn provayder tomonidan modelni yaxshilashga ishlatilishi mumkin.') }}
            {{ __("O'quvchilarning ism-familiyasi yoki boshqa shaxsiy ma'lumotlarni kiritmang.") }}</div>

        <div class="fade-up" style="margin-bottom:14px;">@include('layouts.partials.ai-test-mode-note')</div>

        <div class="ai-layout">
            <form method="POST" action="{{ route('teacher-ai.tests.generate') }}" class="card ai-form fade-up" id="aiForm">
                @csrf
                <label class="ai-label" for="subject">{{ __('Fan (ixtiyoriy)') }}</label>
                <input type="text" name="subject" id="subject" class="ai-input" maxlength="100" value="{{ old('subject') }}" placeholder="{{ __('Masalan: Biologiya') }}">

                <label class="ai-label" for="topic_text">{{ __('Mavzu matni yoki mavzu nomi') }}</label>
                <textarea name="topic_text" id="topic_text" class="ai-input" rows="12" maxlength="15000" required
                    placeholder="{{ __("Darslik matnini joylang yoki mavzuni yozing. Masalan: 5-sinf uchun Ildizpoyali o'simliklar mavzusida savollar") }}">{{ old('topic_text') }}</textarea>
                @error('topic_text')
                    <div class="ai-field-error">{{ $message }}</div>
                @enderror

                <div class="ai-row">
                    <div>
                        <label class="ai-label" for="count">{{ __('Savollar soni') }}</label>
                        <input type="number" name="count" id="count" class="ai-input" min="3" max="15" value="{{ old('count', 5) }}" required>
                        @error('count')
                            <div class="ai-field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label class="ai-label" for="difficulty">{{ __('Qiyinlik') }}</label>
                        <select name="difficulty" id="difficulty" class="ai-input">
                            @foreach ($difficulties as $value => $label)
                                <option value="{{ $value }}" @selected(old('difficulty', 'medium') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="ai-submit" id="aiSubmit" @disabled(! $isConfigured)>
                    <i class="bi bi-stars"></i> <span>{{ __('Savollarni tuzish') }}</span>
                </button>
                <div class="ai-hint">{{ __('Odatda 10–40 soniya davom etadi.') }}</div>
            </form>

            <div class="ai-results fade-up">
                @if ($questions !== [])
                    <form method="POST" action="{{ route('teacher-ai.tests.save') }}" id="aiSaveForm" class="ai-results">
                        @csrf
                        <div class="ai-review-note"><i class="bi bi-pencil-square"></i>
                            {{ __("Savollarni tekshiring: matnni tahrirlash, to'g'ri javobni almashtirish yoki keraksiz savolni o'chirish mumkin.") }}
                            {{ __("SI xato qilishi mumkin — saqlashdan oldin albatta ko'rib chiqing.") }}</div>

                        @foreach ($questions as $index => $q)
                            <div class="card ai-q" data-ai-question>
                                <div class="ai-q-head">
                                    <span class="ai-q-num">{{ $index + 1 }}</span>
                                    <textarea name="questions[{{ $index }}][text]" class="ai-input ai-q-text" rows="2" required maxlength="2000">{{ $q['question'] }}</textarea>
                                    <button type="button" class="ai-q-remove" data-ai-remove title="{{ __("Savolni o'chirish") }}"><i class="bi bi-trash3"></i></button>
                                </div>
                                <div class="ai-options">
                                    @foreach ($q['options'] as $optionIndex => $option)
                                        <label class="ai-option">
                                            <input type="radio" name="questions[{{ $index }}][correct]" value="{{ $optionIndex }}" @checked($optionIndex === $q['correct_index']) required>
                                            <b>{{ chr(65 + $optionIndex) }})</b>
                                            <input type="text" name="questions[{{ $index }}][options][{{ $optionIndex }}][text]" class="ai-option-input" value="{{ $option }}" required maxlength="255">
                                        </label>
                                    @endforeach
                                </div>
                                @if ($q['explanation'] !== '')
                                    <div class="ai-expl"><i class="bi bi-lightbulb"></i> {{ $q['explanation'] }}</div>
                                @endif
                            </div>
                        @endforeach

                        <div class="card ai-save">
                            <div class="ai-save-title"><i class="bi bi-floppy"></i> {{ __('Testlarimga saqlash') }}</div>
                            @if ($errors->hasAny(['topic_id', 'title', 'duration_minutes', 'questions']) || $errors->has('questions.*'))
                                <div class="ai-field-error" style="margin-bottom:8px;">{{ $errors->first() }}</div>
                            @endif
                            @if ($topics->isEmpty())
                                <div class="ai-hint" style="text-align:left;">
                                    <i class="bi bi-info-circle"></i> {{ __('Testni saqlash uchun avval mavzu yarating —') }}
                                    <a href="{{ route('topics.index') }}">{{ __("Bo'lim va mavzular") }}</a>.
                                </div>
                            @else
                                <label class="ai-label" for="save_topic_id">{{ __('Mavzu') }}</label>
                                @include('layouts.partials.topic-picker', ['selectId' => 'save_topic_id', 'selectClass' => 'ai-input', 'placeholder' => __('Mavzuni tanlang')])
                                <div class="ai-row">
                                    <div>
                                        <label class="ai-label" for="save_title">{{ __('Test nomi') }}</label>
                                        <input type="text" name="title" id="save_title" class="ai-input" required minlength="3" maxlength="255"
                                            value="{{ old('title', trim((old('subject') ? old('subject').': ' : '').\Illuminate\Support\Str::limit((string) old('topic_text'), 60, ''))) }}">
                                    </div>
                                    <div>
                                        <label class="ai-label" for="save_duration">{{ __('Davomiylik (daqiqa)') }}</label>
                                        <input type="number" name="duration_minutes" id="save_duration" class="ai-input" min="1" max="180" required
                                            value="{{ old('duration_minutes', max(5, count($questions) * 2)) }}">
                                    </div>
                                </div>
                                <button type="submit" class="ai-submit ai-save-btn"><i class="bi bi-check2-circle"></i> <span>{{ __('Testni saqlash') }}</span></button>
                                <div class="ai-hint">{{ __('Saqlangan test "Testlarim" bo\'limida oddiy mavzu testi sifatida chiqadi.') }}</div>
                            @endif
                        </div>
                    </form>
                @else
                    <div class="card ai-empty">
                        <i class="bi bi-magic"></i>
                        <div>{{ __("Savollar shu yerda paydo bo'ladi.") }}</div>
                        <small>{{ __('Chapdagi formaga mavzu matnini kiriting va "Savollarni tuzish" tugmasini bosing.') }}</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .ai-beta { font-size: .62rem; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; padding: 3px 9px; border-radius: 999px; background: linear-gradient(90deg, #7C5CFF, #F2A93B); color: #fff; vertical-align: middle; }
        .ai-alert { display: flex; align-items: center; gap: 10px; background: var(--mint-soft); color: var(--mint); border-radius: 12px; padding: 13px 16px; font-weight: 600; font-size: .88rem; margin-bottom: 14px; }
        .ai-alert-error { background: var(--coral-soft); color: var(--coral); }
        .ai-privacy { display: flex; gap: 10px; align-items: flex-start; font-size: .8rem; color: var(--muted); padding: 10px 14px; border: 1px dashed var(--line); border-radius: 12px; margin-bottom: 18px; }
        .ai-privacy i { color: #B87400; }
        .ai-layout { display: grid; grid-template-columns: minmax(280px, 400px) 1fr; gap: 20px; align-items: start; }
        .ai-form { position: sticky; top: 90px; }
        .ai-label { display: block; font-weight: 700; font-size: .82rem; margin: 12px 0 6px; }
        .ai-label:first-of-type { margin-top: 0; }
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
        .ai-q-title { font-weight: 700; display: flex; gap: 10px; margin-bottom: 10px; line-height: 1.45; }
        .ai-q-title span { flex-shrink: 0; width: 26px; height: 26px; border-radius: 8px; background: var(--primary-soft); color: var(--primary); display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; }
        .ai-review-note { display: flex; gap: 10px; font-size: .82rem; color: var(--muted); padding: 10px 14px; border-radius: 12px; background: var(--primary-soft); }
        .ai-review-note i { color: var(--primary); }
        .ai-q-head { display: flex; gap: 10px; align-items: flex-start; margin-bottom: 10px; }
        .ai-q-num { flex-shrink: 0; width: 26px; height: 26px; margin-top: 8px; border-radius: 8px; background: var(--primary-soft); color: var(--primary); display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; font-weight: 700; }
        .ai-q-text { font-weight: 700; }
        .ai-q-remove { flex-shrink: 0; margin-top: 4px; width: 34px; height: 34px; border-radius: 10px; border: 1px solid var(--line); background: transparent; color: var(--coral); cursor: pointer; }
        .ai-q-remove:hover { background: var(--coral-soft); }
        .ai-options { display: grid; gap: 6px; margin: 0 0 10px; }
        .ai-option { padding: 4px 12px; border-radius: 10px; border: 1px solid var(--line); font-size: .88rem; display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .ai-option:has(input[type=radio]:checked) { border-color: var(--mint); background: var(--mint-soft); color: var(--mint); font-weight: 600; }
        .ai-option input[type=radio] { accent-color: var(--mint); }
        .ai-option-input { flex: 1; border: none; background: transparent; color: inherit; font: inherit; padding: 6px 0; }
        .ai-option-input:focus { outline: none; }
        .ai-save { border: 1px solid #7C5CFF55; }
        .ai-save-title { font-weight: 800; margin-bottom: 4px; }
        .ai-save-title i { color: #7C5CFF; }
        .ai-save-btn { background: linear-gradient(90deg, var(--mint), #3BB8A0); }
        .ai-expl { font-size: .82rem; color: var(--muted); padding-top: 8px; border-top: 1px dashed var(--line); }
        .ai-expl i { color: #F2A93B; }
        .ai-empty { text-align: center; padding: 50px 20px; color: var(--muted); }
        .ai-empty i { font-size: 2rem; color: #7C5CFF; display: block; margin-bottom: 8px; }
        @media (max-width: 900px) { .ai-layout { grid-template-columns: 1fr; } .ai-form { position: static; } }
    </style>
@endsection

@section('scripts')
    <script>
        document.getElementById('aiForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('aiSubmit');
            btn.disabled = true;
            btn.classList.add('is-loading');
            btn.querySelector('span').textContent = 'SI savollarni tuzmoqda...';
        });

        // Savolni o'chirish va qolganlarini qayta raqamlash (indekslar serverda array_values bilan tiklanadi).
        document.addEventListener('click', function (event) {
            const removeBtn = event.target.closest('[data-ai-remove]');
            if (!removeBtn) return;
            const cards = document.querySelectorAll('[data-ai-question]');
            if (cards.length <= 1) {
                alert("Kamida bitta savol qolishi kerak.");
                return;
            }
            removeBtn.closest('[data-ai-question]').remove();
            document.querySelectorAll('[data-ai-question] .ai-q-num').forEach((el, i) => el.textContent = i + 1);
        });

        document.getElementById('aiSaveForm')?.addEventListener('submit', function (event) {
            const btn = this.querySelector('.ai-save-btn');
            if (!btn) return;
            btn.disabled = true;
            btn.querySelector('span').textContent = 'Saqlanmoqda...';
        });
    </script>
@endsection
