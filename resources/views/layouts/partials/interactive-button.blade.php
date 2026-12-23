{{--
    Navbardagi "Interaktiv mavzular" tugmasi (o'qituvchi va o'quvchi kabinetlari).
    Orqasidagi yorug'lik mayin yonib turadi; foydalanuvchi bo'limga bir marta
    kirgach to'xtaydi va faqat rangli foni qoladi (localStorage: interactiveSeen).
--}}
<a href="{{ route('interactive.index') }}" id="interactiveBtn"
    @class(['interactive-btn', 'is-active' => request()->routeIs('interactive.*')])
    title="{{ __('Interaktiv mavzular') }}" aria-label="{{ __('Interaktiv mavzular') }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
        <ellipse cx="12" cy="12" rx="10" ry="4" />
        <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)" />
        <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)" />
        <circle cx="12" cy="12" r="1.8" fill="currentColor" stroke="none" />
    </svg>
    <span>{{ __('Interaktiv mavzular') }}</span>
</a>

<style>
    .interactive-btn { position: relative; display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 42px; padding: 0 16px 0 12px; border-radius: 12px; background: linear-gradient(120deg, #7C3AED, #2563EB); color: #fff; font-weight: 700; font-size: .84rem; white-space: nowrap; text-decoration: none; transition: transform .2s; }
    .interactive-btn::before { content: ''; position: absolute; inset: -3px; z-index: -1; border-radius: 15px; background: linear-gradient(120deg, #7C3AED, #2563EB); filter: blur(9px); opacity: .3; }
    .interactive-btn:not(.is-seen)::before { animation: interactive-glow 3s ease-in-out infinite; }
    .interactive-btn svg { width: 22px; height: 22px; flex-shrink: 0; transition: transform .8s ease; }
    .interactive-btn:hover { color: #fff; transform: translateY(-2px); }
    .interactive-btn:hover::before { opacity: .8; animation: none; }
    .interactive-btn:hover svg { transform: rotate(180deg); }
    .interactive-btn:focus-visible { outline: 2px solid var(--text); outline-offset: 3px; }
    @keyframes interactive-glow { 0%, 100% { opacity: .2; } 50% { opacity: .85; } }
    @media (max-width: 1180px) {
        .interactive-btn { width: 42px; padding: 0; }
        .interactive-btn span { display: none; }
    }
    @media (max-width: 767px) { .interactive-btn { width: 38px; height: 38px; } }
    @media (prefers-reduced-motion: reduce) {
        .interactive-btn:not(.is-seen)::before { animation: none; opacity: .5; }
        .interactive-btn, .interactive-btn svg { transition: none; }
    }
</style>

<script>
    (function () {
        const button = document.getElementById('interactiveBtn');
        try {
            if (button.classList.contains('is-active')) localStorage.setItem('interactiveSeen', '1');
            if (localStorage.getItem('interactiveSeen')) button.classList.add('is-seen');
        } catch (e) { /* localStorage yopiq bo'lsa, yorug'lik yonib turaveradi. */ }
    })();
</script>
