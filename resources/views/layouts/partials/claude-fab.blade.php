{{--
    O'ng pastdagi yumaloq tugma: Claude konnektori qo'llanmasiga olib boradi
    (kim ulay oladi va qanday ulanadi). Qo'llanma sahifasining o'zida ko'rsatilmaydi.
--}}
@unless (request()->routeIs('claude-guide'))
    <a href="{{ route('claude-guide') }}" class="claude-fab" title="{{ __("Claude'ni ulash qo'llanmasi") }}" aria-label="{{ __("Claude'ni ulash qo'llanmasi") }}">
        <i class="bi bi-stars"></i>
        <span class="claude-fab-label">{{ __('Claude ulash') }}</span>
    </a>

    <style>
        .claude-fab { position: fixed; right: 22px; bottom: 22px; z-index: 45; width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; gap: 8px; overflow: hidden; white-space: nowrap; color: #fff; text-decoration: none; background: linear-gradient(135deg, #D97757, #7C5CFF); box-shadow: 0 10px 24px rgba(124, 92, 255, .35); transition: width .25s ease, border-radius .25s ease, transform .2s ease; }
        .claude-fab i { font-size: 1.35rem; flex-shrink: 0; }
        .claude-fab-label { display: none; font-weight: 800; font-size: .85rem; }
        .claude-fab:hover { color: #fff; width: 168px; border-radius: 28px; transform: translateY(-2px); }
        .claude-fab:hover .claude-fab-label { display: inline; }
        @media (max-width: 767px) {
            .claude-fab { right: 14px; bottom: calc(84px + env(safe-area-inset-bottom)); width: 50px; height: 50px; }
            .claude-fab:hover { width: 50px; border-radius: 50%; }
            .claude-fab:hover .claude-fab-label { display: none; }
        }
    </style>
@endunless
