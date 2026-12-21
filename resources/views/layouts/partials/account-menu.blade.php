{{--
    Headerdagi avatar menyusi: ism, sozlamalar va aniq belgilangan "Chiqish".
    Chiqish alohida ikonka emas — tasodifan bosib yuborilmasin.
    Logout formasi (#logout-form) layoutning o'zida joylashgan.
--}}
@php($accountUser = auth()->user())
<details class="account-menu">
    <summary class="avatar-lg account-menu-trigger" title="{{ __('Hisob menyusi') }}" aria-label="{{ __('Hisob menyusi') }}">
        @if ($accountUser->avatarUrl())
            <img src="{{ $accountUser->avatarUrl() }}" alt="{{ $accountUser->name }}">
        @else
            {{ $accountUser->initials() }}
        @endif
    </summary>
    <div class="account-menu-panel" role="menu">
        <div class="account-menu-head">
            <b>{{ $accountUser->name }}</b>
            <span>{{ $accountUser->email }}</span>
        </div>
        <a href="{{ route('profile.edit') }}" class="account-menu-item" role="menuitem"><i class="bi bi-gear"></i> {{ __('Sozlamalar') }}</a>
        @if ($accountUser->hasRole('teacher'))
            <a href="{{ route('teacher-wallet.index') }}" class="account-menu-item" role="menuitem"><i class="bi bi-wallet2"></i> {{ __('Hisobim') }}</a>
        @endif
        <button type="submit" form="logout-form" class="account-menu-item account-menu-logout" role="menuitem">
            <i class="bi bi-door-open"></i> {{ __('Chiqish') }}
        </button>
    </div>
</details>

@once
    <style>
        .account-menu { position: relative; }
        .account-menu > summary { list-style: none; cursor: pointer; }
        .account-menu > summary::-webkit-details-marker { display: none; }
        .account-menu[open] > summary { box-shadow: 0 0 0 3px var(--primary-soft); }
        .account-menu-panel { position: absolute; right: 0; top: calc(100% + 8px); z-index: 1050; min-width: 230px; max-width: calc(100vw - 24px); padding: 6px; border-radius: 14px; background: var(--card); border: 1px solid var(--line); box-shadow: 0 12px 32px rgba(0, 0, 0, .18); }
        .account-menu-head { padding: 8px 10px 10px; border-bottom: 1px solid var(--line); margin-bottom: 4px; display: grid; gap: 2px; }
        .account-menu-head b { font-size: .88rem; color: var(--text); }
        .account-menu-head span { font-size: .74rem; color: var(--muted); overflow-wrap: anywhere; }
        .account-menu-item { display: flex; align-items: center; gap: 10px; width: 100%; padding: 9px 10px; border: 0; border-radius: 10px; background: transparent; color: var(--text); font-size: .86rem; font-weight: 600; text-align: left; text-decoration: none; cursor: pointer; }
        .account-menu-item:hover { background: var(--bg-soft, rgba(0, 0, 0, .04)); color: var(--text); }
        .account-menu-logout { color: var(--coral); }
        .account-menu-logout:hover { color: var(--coral); background: var(--coral-soft, rgba(255, 107, 107, .12)); }
    </style>
    <script>
        document.addEventListener('click', function (event) {
            document.querySelectorAll('.account-menu[open]').forEach(function (menu) {
                if (!menu.contains(event.target)) { menu.removeAttribute('open'); }
            });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { document.querySelectorAll('.account-menu[open]').forEach(function (menu) { menu.removeAttribute('open'); }); }
        });
    </script>
@endonce
