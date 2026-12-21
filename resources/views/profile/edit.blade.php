@php
    $isTeacher = auth()->user()->hasRole('teacher');
    $roleLabel = match (true) {
        $user->hasRole('admin') => 'Admin',
        $isTeacher => __("O'qituvchi"),
        default => __("O'quvchi"),
    };
@endphp

@extends($isTeacher ? 'layouts.teacher' : 'layouts.student')

@section('title', __('Sozlamalar'))

@section('content')
    <div class="page settings-page">
        <div class="page-head fade-up">
            <div>
                <h1>{{ __('Sozlamalar') }}</h1>
                <p class="page-sub">{{ __("Hisobingiz, xavfsizlik va ko'rinish sozlamalari shu yerda.") }}</p>
            </div>
        </div>

        <div class="set-hero fade-up" style="animation-delay:.03s;">
            @if ($user->avatarUrl())
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="set-hero-avatar">
            @else
                <span class="set-hero-avatar">{{ $user->initials() }}</span>
            @endif
            <div class="set-hero-body">
                <div class="set-hero-name">{{ $user->name }}</div>
                <div class="set-hero-email"><i class="bi bi-envelope"></i> {{ $user->email }}</div>
                <div class="set-hero-tags">
                    <span class="set-tag is-primary"><i class="bi bi-person-badge"></i> {{ $roleLabel }}</span>
                    @if ($user->hasVerifiedEmail())
                        <span class="set-tag is-mint"><i class="bi bi-patch-check"></i> {{ __('Email tasdiqlangan') }}</span>
                    @else
                        <span class="set-tag is-amber"><i class="bi bi-exclamation-circle"></i> {{ __('Email tasdiqlanmagan') }}</span>
                    @endif
                    <span class="set-tag"><i class="bi bi-calendar3"></i> {{ __(':date dan beri', ['date' => $user->created_at?->format('d.m.Y')]) }}</span>
                </div>
            </div>
        </div>

        <div class="set-grid">
            @if ($isTeacher)
                <div class="set-card fade-up" style="animation-delay:.06s;">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="set-card fade-up" style="animation-delay:.09s;">
                    @include('profile.partials.update-subscription-price-form')
                </div>
            @endif

            <div class="set-card fade-up" style="animation-delay:.12s;">
                @include('profile.partials.update-password-form')
            </div>

            @unless ($isTeacher)
                <div class="set-card fade-up" style="animation-delay:.15s;">
                    @include('profile.partials.theme-toggle')
                </div>
            @endunless

            @if ($isTeacher)
                <div class="set-card is-danger fade-up" style="animation-delay:.18s;">
                    @include('profile.partials.delete-user-form')
                </div>
            @endif
        </div>
    </div>

    <style>
        .settings-page { max-width: 880px; }
        .settings-page .page-head h1 { font-size: 1.4rem; margin: 4px 0; }
        .settings-page .page-sub { color: var(--muted); font-size: .86rem; margin: 0; }

        /* Profil kartochkasi */
        .set-hero { display: flex; align-items: center; gap: 18px; padding: 22px; margin: 18px 0; border-radius: 18px; background: linear-gradient(135deg, var(--primary-soft), var(--card) 70%); border: 1px solid var(--line); }
        .set-hero-avatar { width: 72px; height: 72px; flex-shrink: 0; border-radius: 50%; object-fit: cover; display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; color: #fff; background: var(--primary); text-transform: uppercase; box-shadow: 0 0 0 4px var(--card); }
        .set-hero-body { min-width: 0; }
        .set-hero-name { font-size: 1.2rem; font-weight: 800; color: var(--text); overflow-wrap: anywhere; }
        .set-hero-email { color: var(--muted); font-size: .88rem; margin-top: 2px; overflow-wrap: anywhere; }
        .set-hero-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
        .set-tag { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px; font-size: .74rem; font-weight: 600; color: var(--muted); background: var(--bg-soft, var(--line)); }
        .set-tag.is-primary { color: var(--primary); background: var(--primary-soft); }
        .set-tag.is-mint { color: var(--mint); background: var(--mint-soft); }
        .set-tag.is-amber { color: var(--amber); background: var(--amber-soft); }

        /* Bo'lim kartalari */
        .set-grid { display: grid; gap: 16px; }
        .set-card { padding: 22px; border-radius: 18px; background: var(--card); border: 1px solid var(--line); box-shadow: var(--shadow-sm); }
        .set-head { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 18px; }
        .set-head-icon { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; color: var(--primary); background: var(--primary-soft); }
        .set-head-icon.is-mint { color: var(--mint); background: var(--mint-soft); }
        .set-head-icon.is-amber { color: var(--amber); background: var(--amber-soft); }
        .set-head-icon.is-coral { color: var(--coral); background: var(--coral-soft); }
        .set-head h2 { font-size: 1.02rem; font-weight: 700; color: var(--text); margin: 0 0 3px; }
        .set-head p { color: var(--muted); font-size: .84rem; margin: 0; line-height: 1.5; }
        .set-card.is-danger { border-color: color-mix(in srgb, var(--coral) 35%, var(--line)); }
        .set-card.is-danger .set-head h2 { color: var(--coral); }

        /* Maydonlar */
        .set-fields { display: grid; gap: 14px; }
        .set-fields.is-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .set-fields.is-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .set-textarea { height: auto; min-height: 110px; padding: 12px 14px; line-height: 1.5; resize: vertical; }
        .set-public { margin-top: 18px; padding-top: 18px; border-top: 1px dashed var(--line); }
        .set-public-head { display: flex; gap: 10px; align-items: flex-start; margin-bottom: 14px; }
        .set-public-head > i { color: var(--primary); font-size: 1.1rem; margin-top: 1px; }
        .set-public-head strong { display: block; font-size: .9rem; color: var(--text); }
        .set-public-head span { font-size: .8rem; color: var(--muted); }
        .set-field label { display: block; font-size: .82rem; font-weight: 600; color: var(--text); margin-bottom: 6px; }
        .set-input-wrap { position: relative; }
        .set-input-wrap > i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
        .set-input { width: 100%; height: 44px; padding: 0 14px 0 38px; border-radius: 12px; border: 1.5px solid var(--line); background: var(--bg-soft, var(--card)); color: var(--text); font-size: .92rem; transition: border-color .15s, box-shadow .15s; }
        .set-input:focus { outline: 0; border-color: var(--primary); box-shadow: 0 0 0 4px var(--primary-soft); background: var(--card); }
        .set-input.is-invalid { border-color: var(--coral); }
        .set-input-wrap.has-toggle .set-input { padding-right: 44px; }
        .set-eye { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 34px; height: 34px; border: 0; border-radius: 9px; background: transparent; color: var(--muted); cursor: pointer; }
        .set-eye:hover { color: var(--text); background: var(--line); }
        .set-hint { font-size: .78rem; color: var(--muted); margin-top: 6px; }
        .set-error { font-size: .78rem; color: var(--coral); margin-top: 6px; font-weight: 500; }
        .set-error::before { content: "\F33A"; font-family: "bootstrap-icons"; margin-right: 5px; }

        /* Rasm yuklash */
        .set-avatar { display: flex; align-items: center; gap: 16px; padding: 14px; border-radius: 14px; border: 1.5px dashed var(--line); }
        .set-avatar-img { width: 60px; height: 60px; flex-shrink: 0; border-radius: 50%; object-fit: cover; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; color: var(--primary); background: var(--primary-soft); text-transform: uppercase; }
        .set-avatar-body { min-width: 0; }
        .set-avatar-title { font-size: .86rem; font-weight: 600; color: var(--text); }
        .set-avatar-name { font-size: .78rem; color: var(--muted); margin-top: 2px; overflow-wrap: anywhere; }
        .set-file { display: none; }

        /* Tugmalar */
        .set-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 18px; }
        .set-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 42px; padding: 0 18px; border-radius: 12px; border: 0; font-weight: 600; font-size: .9rem; cursor: pointer; transition: transform .15s, filter .15s; }
        .set-btn:hover { filter: brightness(1.06); transform: translateY(-1px); }
        .set-btn.is-primary { color: #fff; background: var(--primary); }
        .set-btn.is-ghost { color: var(--text); background: var(--bg-soft, var(--line)); border: 1.5px solid var(--line); }
        .set-btn.is-danger { color: #fff; background: var(--coral); }
        .set-btn.is-sm { height: 36px; padding: 0 14px; font-size: .84rem; }
        .set-saved { display: inline-flex; align-items: center; gap: 6px; font-size: .84rem; font-weight: 600; color: var(--mint); animation: set-fade 4s ease forwards; }
        @keyframes set-fade { 0%, 75% { opacity: 1; } 100% { opacity: 0; } }

        .set-note { display: flex; gap: 10px; align-items: flex-start; padding: 12px 14px; border-radius: 12px; font-size: .84rem; background: var(--amber-soft); color: var(--text); margin-top: 10px; }
        .set-note i { color: var(--amber); margin-top: 1px; }
        .set-link-btn { border: 0; background: none; padding: 0; color: var(--primary); font-weight: 600; text-decoration: underline; cursor: pointer; }

        /* O'chirish tasdig'i */
        .set-confirm { margin-top: 16px; padding: 16px; border-radius: 14px; background: var(--coral-soft); }
        .set-confirm[hidden] { display: none; }
        .set-confirm p { font-size: .84rem; color: var(--text); margin: 0 0 12px; }

        @media (max-width: 640px) {
            .set-hero { flex-direction: column; text-align: center; }
            .set-hero-tags { justify-content: center; }
            .set-fields.is-2, .set-fields.is-3 { grid-template-columns: 1fr; }
            .set-card { padding: 18px; }
            .set-actions .set-btn { flex: 1; }
        }
    </style>

    <script>
        (function () {
            document.querySelectorAll('[data-toggle-password]').forEach((button) => {
                button.addEventListener('click', () => {
                    const input = document.getElementById(button.dataset.togglePassword);
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    button.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
                    button.setAttribute('aria-label', show ? 'Parolni yashirish' : "Parolni ko'rsatish");
                });
            });
        })();
    </script>
@endsection
