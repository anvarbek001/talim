{{--
    "SI bilan to'ldirish" — o'yin to'plamiga mavzu bo'yicha elementlarni SI qo'shadi.

    @param string $aiFillUrl    Forma yuboriladigan manzil
    @param string $aiFillItems  Elementlar nomi (ko'plikda): "savollar", "so'zlar"...
--}}
<div class="card ai-fill">
    <div class="ai-fill-head">
        <span class="ai-fill-icon"><i class="bi bi-stars"></i></span>
        <div>
            <div class="card-title">{{ __("SI bilan to'ldirish") }} <span class="ai-fill-beta">{{ __('Beta') }}</span></div>
            <div class="card-sub-text">{{ __("Mavzuni yozing — sun'iy intellekt :v1ni tayyorlab, shu to'plamga qo'shadi. Keyin tahrirlashingiz mumkin.", ['v1' => $aiFillItems]) }}</div>
        </div>
    </div>

    @include('layouts.partials.ai-test-mode-note')

    @if (session('ai_success'))
        <div class="ai-fill-alert"><i class="bi bi-check-circle-fill"></i> {{ session('ai_success') }}</div>
    @endif
    @if (session('ai_error'))
        <div class="ai-fill-alert is-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('ai_error') }}</div>
    @endif

    <form action="{{ $aiFillUrl }}" method="POST" class="ai-fill-form" data-ai-fill-form>
        @csrf
        <div class="ai-fill-topic">
            <input type="text" name="ai_topic" class="ai-fill-input" maxlength="2000" required value="{{ old('ai_topic') }}"
                placeholder="{{ __('Masalan: 7-sinf biologiya, Fotosintez') }}">
            @error('ai_topic', 'ai')
                <div class="ai-fill-error">{{ $message }}</div>
            @enderror
        </div>
        <div class="ai-fill-count">
            <input type="number" name="ai_count" class="ai-fill-input" min="3" max="20" required value="{{ old('ai_count', 8) }}" title="{{ __('Nechta') }}">
            @error('ai_count', 'ai')
                <div class="ai-fill-error">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="ai-fill-btn"><i class="bi bi-stars"></i> <span>{{ __('Tuzish') }}</span></button>
    </form>
</div>

@once
    <style>
        .ai-fill { border: 1.5px solid rgba(124, 92, 255, .35); margin-bottom: 18px; }
        .ai-fill-head { display: flex; gap: 12px; align-items: center; margin-bottom: 12px; }
        .ai-fill-icon { width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; color: #fff; background: linear-gradient(135deg, #7C5CFF, #F2A93B); }
        .ai-fill-beta { font-size: .6rem; font-weight: 800; text-transform: uppercase; letter-spacing: .05em; padding: 2px 8px; border-radius: 999px; background: rgba(124, 92, 255, .14); color: #7C5CFF; vertical-align: middle; }
        .ai-fill-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-start; }
        .ai-fill-topic { flex: 1 1 260px; }
        .ai-fill-count { width: 90px; }
        .ai-fill-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--bg-soft, var(--bg)); color: var(--text); font: inherit; font-size: .88rem; }
        .ai-fill-input:focus { outline: none; border-color: #7C5CFF; }
        .ai-fill-btn { padding: 10px 18px; border: none; border-radius: 10px; font-weight: 800; color: #fff; background: linear-gradient(90deg, #7C5CFF, #F2A93B); display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
        .ai-fill-btn:disabled { opacity: .65; cursor: default; }
        .ai-fill-btn.is-loading i { animation: ai-fill-spin 1s linear infinite; }
        @keyframes ai-fill-spin { to { transform: rotate(360deg); } }
        .ai-fill-alert { display: flex; gap: 8px; align-items: center; padding: 10px 14px; border-radius: 10px; margin-bottom: 12px; font-weight: 600; font-size: .85rem; background: var(--mint-soft); color: var(--mint); }
        .ai-fill-alert.is-error { background: var(--coral-soft); color: var(--coral); }
        .ai-fill-error { color: var(--coral); font-size: .76rem; margin-top: 4px; }
    </style>
    <script>
        document.addEventListener('submit', function (event) {
            const form = event.target.closest('[data-ai-fill-form]');
            if (!form) return;
            const btn = form.querySelector('.ai-fill-btn');
            btn.disabled = true;
            btn.classList.add('is-loading');
            btn.querySelector('span').textContent = 'SI tuzmoqda...';
        });
    </script>
@endonce
