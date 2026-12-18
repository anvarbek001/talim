<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        @php
            $seoTitle = __("DarsQil — Video darslar orqali onlayn ta'lim platformasi | Matematika, Fizika, DTM tayyorgarlik");
            $seoDescription = __("DarsQil'da tajribali o'qituvchilardan video darslarni tomosha qiling: matematika, fizika, dasturlash va boshqa fanlar. Obuna orqali onlayn ta'lim oling, DTM va sertifikat testlariga tayyorgarlik ko'ring. :lessons ta video dars, :teachers ta o'qituvchi.", [
                'lessons' => number_format($overview['lessons_count'], 0, '.', ' '),
                'teachers' => number_format($overview['teachers_count'], 0, '.', ' '),
            ]);
            $seoUrl = \App\Support\Localized::route('welcome');
            $welcomeAlternates = \App\Support\Localized::alternates();
        @endphp
        @include('partials.seo-meta')
        @include('partials.hreflang', ['alternates' => $welcomeAlternates])

        <link
            href="{{ asset('vendor/fonts/fonts.css') }}"
            rel="stylesheet">
        <link href="{{ asset('vendor/bootstrap-5.3.3/bootstrap.min.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">

        {{-- JSON-LD: Google va Yandex uchun structured data (rich snippet imkoniyati) --}}
        <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            'name' => 'DarsQil',
            'alternateName' => __("DarsQil — onlayn ta'lim platformasi"),
            'url' => rtrim(config('seo.url'), '/') . '/',
            'logo' => asset('favicon.ico'),
            'description' => $seoDescription,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Toshkent',
                'addressCountry' => 'UZ',
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
        <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'DarsQil',
            'url' => rtrim(config('seo.url'), '/') . '/',
            'inLanguage' => ['uz', 'ru'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>

        <style>
            :root {
                --navy: #141b33;
                --navy-deep: #0c1024;
                --indigo: #2f3b73;
                --gold: #f2a93b;
                --gold-soft: #fcebc7;
                --teal: #1f8a70;
                --paper: #f7f6f2;
                --ink: #1b1b18;
                --muted: #6b7280;
                --line: #e7e4da;
                --ease: cubic-bezier(.22, 1, .36, 1);
            }

            html { scroll-behavior: smooth; scroll-padding-top: 80px; }

            .upcoming-chip { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 999px; background: #eceaf3; color: #5f5e6b; font-size: .82rem; font-weight: 600; }
            .welcome-lang a { color: var(--muted); font-weight: 700; font-size: .8rem; text-decoration: none; padding: 3px 7px; border-radius: 6px; }
            .welcome-lang a.active { background: var(--navy); color: #fff; }

            body {
                font-family: "Inter", sans-serif;
                color: var(--ink);
                background: var(--paper);
                overflow-x: hidden;
                overflow-x: clip;
            }

            h1, h2, h3, h5, .display-font { font-family: "Sora", sans-serif; }

            /* ---------- Scroll reveal ---------- */
            .reveal {
                opacity: 0;
                transform: translateY(28px);
                transition: opacity .8s var(--ease), transform .8s var(--ease);
                transition-delay: var(--d, 0s);
            }

            .reveal.zoom { transform: scale(.92); }
            .reveal.is-visible { opacity: 1; transform: none; }
            .no-js .reveal { opacity: 1; transform: none; }

            /* ---------- Navbar ---------- */
            .navbar {
                background: rgba(247, 246, 242, .82);
                backdrop-filter: saturate(160%) blur(12px);
                -webkit-backdrop-filter: saturate(160%) blur(12px);
                border-bottom: 1px solid transparent;
                transition: border-color .3s, box-shadow .3s, padding .3s;
            }

            .navbar.is-scrolled {
                border-bottom-color: var(--line);
                box-shadow: 0 10px 30px -18px rgba(20, 27, 51, .35);
                padding-top: .6rem !important;
                padding-bottom: .6rem !important;
            }

            .navbar-brand {
                font-weight: 800;
                font-size: 1.45rem;
                color: var(--navy) !important;
                font-family: "Sora", sans-serif;
            }

            .navbar-brand span { color: var(--gold); }

            .navbar .nav-link { color: var(--navy); font-weight: 500; position: relative; }

            .navbar .nav-link::after {
                content: "";
                position: absolute;
                left: .5rem;
                right: .5rem;
                bottom: .2rem;
                height: 2px;
                background: var(--gold);
                transform: scaleX(0);
                transform-origin: left;
                transition: transform .35s var(--ease);
            }

            .navbar .nav-link:hover::after { transform: scaleX(1); }

            .btn-outline-navy {
                border: 1.5px solid var(--navy);
                color: var(--navy);
                font-weight: 600;
                border-radius: 10px;
            }

            .btn-outline-navy:hover { background: var(--navy); color: #fff; }

            .nav-profile-btn { display: flex; align-items: center; gap: 10px; padding: 5px 12px 5px 5px; border-radius: 999px; border: 1.5px solid var(--line); background: #fff; color: var(--navy); transition: .2s var(--ease); max-width: 100%; }
            .nav-profile-btn:hover, .nav-profile-btn[aria-expanded="true"] { border-color: var(--navy); }
            .nav-profile-avatar { width: 36px; height: 36px; flex-shrink: 0; border-radius: 50%; object-fit: cover; display: inline-flex; align-items: center; justify-content: center; font-family: 'Sora', sans-serif; font-weight: 700; font-size: .85rem; color: var(--navy-deep); background: var(--gold); text-transform: uppercase; }
            .nav-profile-meta { display: flex; flex-direction: column; align-items: flex-start; line-height: 1.15; min-width: 0; }
            .nav-profile-name { font-weight: 600; font-size: .9rem; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .nav-profile-role { font-size: .72rem; color: var(--muted); }
            .nav-profile-caret { font-size: .75rem; color: var(--muted); transition: transform .2s var(--ease); }
            .nav-profile-btn[aria-expanded="true"] .nav-profile-caret { transform: rotate(180deg); }
            .nav-profile-menu { border-radius: 14px; border: 1px solid var(--line); box-shadow: 0 14px 34px rgba(12, 16, 36, .12); padding: 6px; min-width: 210px; }
            .nav-profile-menu .dropdown-item { display: flex; align-items: center; gap: 10px; border-radius: 10px; padding: 9px 12px; font-weight: 500; color: var(--ink); }
            .nav-profile-menu .dropdown-item:hover { background: var(--paper); }
            .nav-profile-menu .nav-profile-logout { color: #c0392b; }

            .btn-gold {
                background: var(--gold);
                color: var(--navy-deep);
                font-weight: 700;
                border-radius: 10px;
                border: none;
                position: relative;
                overflow: hidden;
                transition: transform .25s var(--ease), box-shadow .25s;
            }

            .btn-gold::before {
                content: "";
                position: absolute;
                top: 0;
                left: -120%;
                width: 60%;
                height: 100%;
                background: linear-gradient(110deg, transparent, rgba(255, 255, 255, .55), transparent);
                animation: shimmer 3.2s infinite;
            }

            .btn-gold:hover {
                background: #e0961f;
                color: var(--navy-deep);
                transform: translateY(-2px);
                box-shadow: 0 12px 24px -10px rgba(242, 169, 59, .8);
            }

            @keyframes shimmer {
                0% { left: -120%; }
                60%, 100% { left: 140%; }
            }

            /* ---------- Hero ---------- */
            .hero {
                background: radial-gradient(1200px 500px at 80% -10%, #1c2550 0%, var(--navy) 55%, var(--navy-deep) 100%);
                color: #fff;
                padding: 96px 0 120px;
                position: relative;
                overflow: hidden;
                overflow: clip;
                isolation: isolate;
            }

            .hero::before {
                content: "";
                position: absolute;
                inset: 0;
                background-image: radial-gradient(circle, rgba(242, 169, 59, .12) 1.5px, transparent 1.5px);
                background-size: 26px 26px;
                -webkit-mask-image: linear-gradient(to bottom, #000 40%, transparent);
                mask-image: linear-gradient(to bottom, #000 40%, transparent);
                z-index: -1;
            }

            .orb {
                position: absolute;
                border-radius: 50%;
                filter: blur(60px);
                opacity: .55;
                z-index: -1;
                will-change: transform;
                pointer-events: none;
            }

            .orb-1 { width: 380px; height: 380px; background: #f2a93b55; top: -120px; right: -60px; animation: drift 14s ease-in-out infinite; }
            .orb-2 { width: 320px; height: 320px; background: #1f8a7055; bottom: -140px; left: -80px; animation: drift 18s ease-in-out infinite reverse; }
            .orb-3 { width: 200px; height: 200px; background: #6c7bd655; top: 40%; left: 45%; animation: drift 22s ease-in-out infinite; }

            @keyframes drift {
                0%, 100% { transform: translate(0, 0) scale(1); }
                33% { transform: translate(40px, -30px) scale(1.08); }
                66% { transform: translate(-30px, 25px) scale(.95); }
            }

            .eyebrow-chip {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 6px 14px;
                border-radius: 999px;
                background: rgba(242, 169, 59, .12);
                border: 1px solid rgba(242, 169, 59, .35);
                color: var(--gold);
                font-weight: 600;
                font-size: .8rem;
                letter-spacing: .06em;
                text-transform: uppercase;
            }

            .pulse-dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: var(--gold);
                animation: pulse 2s infinite;
            }

            @keyframes pulse {
                0% { box-shadow: 0 0 0 0 rgba(242, 169, 59, .7); }
                70% { box-shadow: 0 0 0 12px rgba(242, 169, 59, 0); }
                100% { box-shadow: 0 0 0 0 rgba(242, 169, 59, 0); }
            }

            .hero h1 {
                font-weight: 800;
                font-size: clamp(2rem, 4.6vw, 3.2rem);
                line-height: 1.12;
            }

            .text-gradient {
                background: linear-gradient(90deg, #f2a93b, #ffd88a, #f2a93b);
                background-size: 200% auto;
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                animation: gradient-move 5s linear infinite;
            }

            @keyframes gradient-move { to { background-position: 200% center; } }

            .hero p.lead { color: #c7cbe0; font-size: 1.1rem; }

            .hero-chip {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 14px;
                border-radius: 12px;
                background: rgba(255, 255, 255, .06);
                border: 1px solid rgba(255, 255, 255, .1);
                font-size: .88rem;
            }

            .hero-chip i { color: var(--gold); }

            /* Hero visual — bazadagi haqiqiy ma'lumotlar */
            .hero-visual { position: relative; max-width: 420px; margin: 0 auto; }

            .platform-card {
                background: #fff;
                color: var(--ink);
                border-radius: 20px;
                box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .55);
                overflow: hidden;
                animation: float 6s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0) rotate(-1deg); }
                50% { transform: translateY(-14px) rotate(.5deg); }
            }

            .platform-card-top {
                background: linear-gradient(135deg, #233065 0%, #2f3b73 45%, #46579c 100%);
                padding: 22px;
                color: #fff;
                position: relative;
                overflow: hidden;
            }

            .platform-card-top .grid-lines {
                position: absolute;
                inset: 0;
                background-image:
                    linear-gradient(rgba(255, 255, 255, .08) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255, 255, 255, .08) 1px, transparent 1px);
                background-size: 24px 24px;
                animation: grid-pan 20s linear infinite;
            }

            @keyframes grid-pan { to { background-position: 24px 24px; } }

            .play-btn {
                width: 52px;
                height: 52px;
                background: var(--gold);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--navy-deep);
                font-size: 1.4rem;
                animation: pulse 2.4s infinite;
                flex-shrink: 0;
            }

            .bar-row { display: flex; align-items: center; gap: 10px; font-size: .85rem; margin-bottom: 12px; }
            .bar-row:last-child { margin-bottom: 0; }
            .bar-label { width: 110px; flex-shrink: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 600; }
            .bar-track { flex: 1; height: 8px; border-radius: 99px; background: #efede6; overflow: hidden; }

            .bar-fill {
                display: block;
                height: 100%;
                border-radius: 99px;
                width: 0;
                transition: width 1.4s var(--ease);
                transition-delay: var(--d, 0s);
            }

            .is-visible .bar-fill { width: var(--w); }
            .bar-num { width: 34px; text-align: right; color: var(--muted); font-weight: 600; }

            .float-badge {
                position: absolute;
                background: #fff;
                color: var(--navy);
                border-radius: 14px;
                padding: 10px 14px;
                font-weight: 700;
                font-size: .85rem;
                box-shadow: 0 18px 40px -16px rgba(0, 0, 0, .5);
                display: flex;
                align-items: center;
                gap: 8px;
                animation: float 7s ease-in-out infinite;
            }

            .float-badge i {
                width: 30px;
                height: 30px;
                border-radius: 9px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .float-badge.b1 { top: -18px; left: -34px; animation-delay: -2s; }
            .float-badge.b2 { bottom: -20px; right: -26px; animation-delay: -4s; }

            /* ---------- Stats ---------- */
            .stats-strip { background: var(--navy-deep); color: #fff; padding: 30px 0; }

            .stats-strip .num {
                font-family: "Sora", sans-serif;
                font-weight: 800;
                font-size: 1.9rem;
                color: var(--gold);
                font-variant-numeric: tabular-nums;
            }

            .stats-strip .lbl { font-size: .85rem; color: #aeb3c9; }

            /* ---------- Sections ---------- */
            section { padding: 88px 0; }

            .section-eyebrow {
                color: var(--teal);
                font-weight: 700;
                letter-spacing: .08em;
                text-transform: uppercase;
                font-size: .8rem;
            }

            .section-title { font-weight: 800; }

            .feature-card {
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 18px;
                padding: 28px 24px;
                height: 100%;
                position: relative;
                overflow: hidden;
                transition: transform .4s var(--ease), box-shadow .4s, border-color .4s, opacity .8s var(--ease);
            }

            .feature-card::after {
                content: "";
                position: absolute;
                inset: auto 0 0 0;
                height: 3px;
                background: linear-gradient(90deg, var(--gold), var(--teal));
                transform: scaleX(0);
                transform-origin: left;
                transition: transform .5s var(--ease);
            }

            .feature-card.is-visible:hover {
                transform: translateY(-6px);
                box-shadow: 0 24px 48px -24px rgba(20, 27, 51, .35);
                border-color: transparent;
            }

            .feature-card:hover::after { transform: scaleX(1); }

            .feature-icon {
                width: 52px;
                height: 52px;
                border-radius: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.4rem;
                margin-bottom: 16px;
                transition: transform .5s var(--ease);
            }

            .feature-card:hover .feature-icon { transform: rotate(-8deg) scale(1.1); }

            .step-card {
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 18px;
                padding: 32px 26px;
                height: 100%;
            }

            .step-num {
                font-family: "Sora", sans-serif;
                font-weight: 800;
                font-size: 2.4rem;
                color: var(--gold-soft);
                -webkit-text-stroke: 1.5px var(--navy);
                line-height: 1;
                transition: color .4s;
            }

            .step-card:hover .step-num { color: var(--gold); }

            .steps-line {
                position: absolute;
                top: 62px;
                left: 16%;
                right: 16%;
                width: auto; /* Bootstrap .row > * 100% kenglik beradi — chiziq ekrandan chiqib ketardi */
                height: 2px;
                background: repeating-linear-gradient(90deg, var(--gold) 0 10px, transparent 10px 18px);
                opacity: .5;
                z-index: 0;
            }

            .subject-pill {
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 16px;
                padding: 22px 16px;
                text-align: center;
                transition: transform .35s var(--ease), border-color .35s, box-shadow .35s, opacity .8s var(--ease);
                height: 100%;
            }

            .subject-pill.is-visible:hover {
                border-color: var(--gold);
                transform: translateY(-5px);
                box-shadow: 0 18px 32px -20px rgba(20, 27, 51, .4);
            }

            .subject-pill .icon {
                width: 50px;
                height: 50px;
                border-radius: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 12px;
                font-size: 1.35rem;
                transition: transform .5s var(--ease);
            }

            .subject-pill:hover .icon { transform: translateY(-3px) rotate(8deg); }

            .teacher-card {
                background: #fff;
                border-radius: 18px;
                border: 1px solid var(--line);
                overflow: hidden;
                height: 100%;
                transition: transform .4s var(--ease), box-shadow .4s, opacity .8s var(--ease);
            }

            .teacher-card.is-visible:hover { transform: translateY(-6px); box-shadow: 0 24px 48px -26px rgba(20, 27, 51, .45); }

            .teacher-avatar {
                height: 140px;
                background: linear-gradient(135deg, var(--indigo), var(--navy));
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .teacher-avatar span {
                width: 76px;
                height: 76px;
                border-radius: 50%;
                background: rgba(255, 255, 255, .1);
                border: 2px solid rgba(242, 169, 59, .6);
                color: #fff;
                font-size: 1.6rem;
                font-weight: 800;
                font-family: "Sora", sans-serif;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: transform .5s var(--ease);
            }

            .teacher-card:hover .teacher-avatar span { transform: scale(1.1); }

            /* ---------- Fikrlar ---------- */
            .rating-summary {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: #fff;
                border: 1px solid var(--line);
                padding: 8px 16px;
                border-radius: 999px;
                font-weight: 600;
            }

            .stars { color: var(--gold); letter-spacing: 2px; }

            .testimonial-card {
                background: #fff;
                border-radius: 18px;
                padding: 26px;
                border: 1px solid var(--line);
                height: 100%;
                position: relative;
                transition: transform .4s var(--ease), box-shadow .4s, opacity .8s var(--ease);
            }

            .testimonial-card.is-visible:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -24px rgba(20, 27, 51, .4); }

            .testimonial-card .quote-mark {
                position: absolute;
                top: 10px;
                right: 18px;
                font-size: 2.8rem;
                color: var(--gold-soft);
                line-height: 1;
            }

            .testimonial-card p { white-space: pre-line; word-break: break-word; }

            .avatar-circle {
                width: 46px;
                height: 46px;
                border-radius: 50%;
                background: linear-gradient(135deg, var(--gold-soft), #ffe3a8);
                color: var(--navy);
                font-weight: 800;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .empty-feedback {
                background: #fff;
                border: 1.5px dashed var(--line);
                border-radius: 18px;
                padding: 40px 20px;
                text-align: center;
                color: var(--muted);
            }

            .empty-feedback i {
                font-size: 2rem;
                color: var(--gold);
                display: block;
                margin-bottom: 8px;
                animation: float 4s ease-in-out infinite;
            }

            .feedback-form-card {
                background: var(--navy);
                color: #fff;
                border-radius: 22px;
                padding: 34px;
                position: relative;
                overflow: hidden;
                overflow: clip;
                isolation: isolate;
            }

            .feedback-form-card .orb { opacity: .35; }

            .feedback-form-card .form-control {
                background: rgba(255, 255, 255, .06);
                border: 1px solid rgba(255, 255, 255, .15);
                color: #fff;
                border-radius: 12px;
                padding: 12px 14px;
                transition: border-color .25s, box-shadow .25s, background .25s;
            }

            .feedback-form-card .form-control::placeholder { color: #8f95b2; }

            .feedback-form-card .form-control:focus {
                background: rgba(255, 255, 255, .1);
                border-color: var(--gold);
                box-shadow: 0 0 0 4px rgba(242, 169, 59, .2);
                color: #fff;
            }

            .feedback-form-card .form-label-light { display: block; font-size: .85rem; font-weight: 600; color: #c7cbe0; margin-bottom: 6px; }
            .feedback-form-card .invalid-feedback { color: #ffb4a6; }

            .star-input { display: inline-flex; flex-direction: row-reverse; gap: 4px; }
            .star-input input { position: absolute; opacity: 0; pointer-events: none; }

            .star-input label {
                font-size: 1.8rem;
                color: #4a5385;
                cursor: pointer;
                transition: color .2s, transform .25s var(--ease);
            }

            .star-input label:hover,
            .star-input label:hover ~ label,
            .star-input input:checked ~ label { color: var(--gold); }

            .star-input label:hover { transform: scale(1.2) rotate(-8deg); }
            .star-input input:focus-visible + label { outline: 2px solid var(--gold); border-radius: 4px; }

            .honeypot { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }

            .alert-feedback {
                background: rgba(31, 138, 112, .18);
                border: 1px solid rgba(31, 138, 112, .5);
                color: #9fe3cf;
                border-radius: 12px;
                padding: 12px 16px;
                animation: pop .6s var(--ease);
            }

            @keyframes pop {
                0% { transform: scale(.9); opacity: 0; }
                100% { transform: scale(1); opacity: 1; }
            }

            .final-cta {
                background: linear-gradient(135deg, var(--navy) 0%, var(--indigo) 100%);
                color: #fff;
                border-radius: 24px;
                padding: 60px 40px;
                position: relative;
                overflow: hidden;
                overflow: clip;
                isolation: isolate;
            }

            footer {
                background: var(--navy-deep);
                color: #aeb3c9;
                padding: 56px 0 22px;
                font-size: .9rem;
            }

            footer a { color: #d8dae8; text-decoration: none; transition: color .2s; }
            footer a:hover { color: var(--gold); }
            footer h6 { color: #fff; font-family: "Sora", sans-serif; }

            .back-to-top {
                position: fixed;
                right: 20px;
                bottom: 20px;
                width: 46px;
                height: 46px;
                border-radius: 50%;
                background: var(--gold);
                color: var(--navy-deep);
                border: none;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
                box-shadow: 0 12px 24px -10px rgba(0, 0, 0, .5);
                opacity: 0;
                transform: translateY(20px);
                pointer-events: none;
                transition: opacity .3s, transform .3s var(--ease);
                z-index: 1030;
            }

            .back-to-top.show { opacity: 1; transform: none; pointer-events: auto; }

            @media (max-width: 991px) {
                .float-badge.b1 { left: -6px; }
                .float-badge.b2 { right: -6px; }
            }

            .nav-ai-link { display: inline-flex; align-items: center; gap: 5px; font-weight: 600; }
            .nav-ai-link .bi-stars { color: #7c5cff; }
            .nav-ai-badge { font-size: .62rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; padding: 2px 7px; border-radius: 999px; color: #fff; background: linear-gradient(90deg, #7c5cff, #f2a93b); }

            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after {
                    animation: none !important;
                    transition: none !important;
                    scroll-behavior: auto !important;
                }

                .reveal { opacity: 1; transform: none; }
                .bar-fill { width: var(--w); }
            }
        </style>
        <noscript>
            <style>
                .reveal { opacity: 1 !important; transform: none !important; }
                .bar-fill { width: var(--w) !important; }
            </style>
        </noscript>
    </head>

    <body>
        @php
            $formatNumber = fn (int $value): string => number_format($value, 0, '.', ' ');
            $maxScienceLessons = max(1, (int) $sciences->max('lessons_count'));
            $features = [
                ['icon' => 'bi-camera-reels', 'bg' => '#e6e9fb', 'fg' => '#2f3b73', 'title' => __('Video darslar'), 'text' => __("Bo'lim va mavzular bo'yicha tartiblangan darslarni istalgan vaqtda qayta tomosha qiling.")],
                ['icon' => 'bi-ui-checks-grid', 'bg' => '#d9f2ea', 'fg' => '#1f8a70', 'title' => __('DTM va sertifikat testlari'), 'text' => __("Mavzu testlari, DTM, sertifikat va til imtihonlari — natija va xatolar tahlili bilan.")],
                ['icon' => 'bi-journal-bookmark', 'bg' => '#fcebc7', 'fg' => '#8A6100', 'title' => __('Elektron kitoblar'), 'text' => __("O'qituvchilar tayyorlagan qo'llanma va kitoblarni platformaning o'zida o'qing.")],
                ['icon' => 'bi-controller', 'bg' => '#fde4ec', 'fg' => '#b23a63', 'title' => __("Qiziqarli o'yinlar"), 'text' => __("Anagramma, viktorina, xotira o'yini kabi interaktiv mashqlar bilan bilimni mustahkamlang.")],
                config('features.live_lessons_enabled')
                    ? ['icon' => 'bi-broadcast', 'bg' => '#e8f1fd', 'fg' => '#2563eb', 'title' => __('Jonli guruh darslari'), 'text' => __("O'qituvchi guruhiga qo'shilib, jonli video darslarda bevosita ishtirok eting.")]
                    : ['icon' => 'bi-person-check', 'bg' => '#e8f1fd', 'fg' => '#2563eb', 'title' => __("O'qituvchiga obuna"), 'text' => __("Bitta oylik obuna bilan o'qituvchining barcha pullik bo'lim va kitoblarini oching.")],
                ['icon' => 'bi-graph-up-arrow', 'bg' => '#efe7fb', 'fg' => '#6d3fc0', 'title' => __('Shaxsiy statistika'), 'text' => __("Ishlagan testlaringiz, ballaringiz va o'sishingizni bir sahifada kuzating.")],
            ];
            $steps = [
                ['title' => __("Ro'yxatdan o'ting"), 'text' => __('Bir necha daqiqada hisob yarating — Google orqali ham kirish mumkin.')],
                ['title' => __("Fan va o'qituvchi tanlang"), 'text' => __("Kerakli fanlarni toping, bepul darslar bilan tanishing va mos materialni oching.")],
                ['title' => __("O'rganing va sinang"), 'text' => __('Darslarni tomosha qiling, testlar ishlang va natijalaringizni kuzating.')],
            ];
            $stats = [
                ['value' => $overview['lessons_count'], 'label' => __('Video darslar')],
                ['value' => $overview['teachers_count'], 'label' => __("O'qituvchilar")],
                ['value' => $overview['students_count'], 'label' => __("O'quvchilar")],
                ['value' => $overview['tests_count'], 'label' => __('Testlar')],
                ['value' => $sciencesCount, 'label' => __("Fan yo'nalishi")],
            ];
        @endphp

        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-lg py-3 sticky-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="{{ \App\Support\Localized::route('welcome') }}">Dars<span>Qil</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                    aria-label="{{ __('Menyu') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navMenu">
                    <ul class="navbar-nav mx-auto gap-lg-3">
                        <li class="nav-item"><a class="nav-link" href="#imkoniyatlar">{{ __('Imkoniyatlar') }}</a></li>
                        <li class="nav-item">
                            <a class="nav-link nav-ai-link" href="#sun-iy-intellekt">
                                <i class="bi bi-stars"></i> SI <span class="nav-ai-badge">{{ \App\Models\Setting::aiEnabled() ? __('Yangi') : __('Tez orada') }}</span>
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{ \App\Support\Localized::route('catalog.index') }}">{{ __('Fanlar') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ \App\Support\Localized::route('pricing') }}">{{ __('Narxlar') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ \App\Support\Localized::route('dtm-trial') }}">{{ __('DTM sinov testi') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="#fikrlar">{{ __('Fikrlar') }}</a></li>
                        @if ($welcomeAlternates)
                            <li class="nav-item d-flex align-items-center gap-1 welcome-lang">
                                <a href="{{ $welcomeAlternates['uz'] }}" @class(['active' => app()->getLocale() === 'uz']) hreflang="uz">UZ</a>
                                <a href="{{ $welcomeAlternates['ru'] }}" @class(['active' => app()->getLocale() === 'ru']) hreflang="ru">RU</a>
                            </li>
                        @endif
                    </ul>
                    @auth
                        @php
                            $navUser = auth()->user();
                            $navRole = match (true) {
                                $navUser->isUniversityUser() => 'OTM',
                                $navUser->hasRole('admin') => 'Admin',
                                $navUser->hasRole('teacher') => __("O'qituvchi"),
                                default => __("O'quvchi"),
                            };
                        @endphp
                        <div class="dropdown nav-profile mt-3 mt-lg-0">
                            <button class="nav-profile-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('Profil menyusi') }}">
                                @if ($navUser->avatarUrl())
                                    <img src="{{ $navUser->avatarUrl() }}" alt="" class="nav-profile-avatar">
                                @else
                                    <span class="nav-profile-avatar">{{ $navUser->initials() }}</span>
                                @endif
                                <span class="nav-profile-meta">
                                    <span class="nav-profile-name">{{ $navUser->name }}</span>
                                    <span class="nav-profile-role">{{ $navRole }}</span>
                                </span>
                                <i class="bi bi-chevron-down nav-profile-caret"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end nav-profile-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('dashboard') }}">
                                        <i class="bi bi-grid-1x2"></i> {{ __('Kabinetim') }}
                                    </a>
                                </li>
                                @unless ($navUser->isUniversityUser())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                            <i class="bi bi-person-gear"></i> {{ __('Profil sozlamalari') }}
                                        </a>
                                    </li>
                                @endunless
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item nav-profile-logout">
                                            <i class="bi bi-box-arrow-right"></i> {{ __('Chiqish') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="d-flex gap-2 mt-3 mt-lg-0">
                            <a href="{{ route('login') }}" class="btn btn-outline-navy px-4">{{ __('Kirish') }}</a>
                            <a href="{{ route('register') }}" class="btn btn-gold px-4">{{ __("Ro'yxatdan o'tish") }}</a>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- HERO -->
        <header class="hero">
            <span class="orb orb-1"></span>
            <span class="orb orb-2"></span>
            <span class="orb orb-3"></span>
            <div class="container position-relative">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-6">
                        <div class="eyebrow-chip mb-3 reveal"><span class="pulse-dot"></span> {{ __("Onlayn ta'lim platformasi") }}</div>
                        <h1 class="mb-3 reveal" style="--d:.1s;">
                            {!! __("O'qituvchilardan :highlight, testlar va kitoblar — bir joyda", ['highlight' => '<span class="text-gradient">'.e(__('video darslar')).'</span>']) !!}
                        </h1>
                        <p class="lead mb-4 reveal" style="--d:.2s;">
                            {{ __("Tajribali o'qituvchilarning darslarini o'z sur'atingizda tomosha qiling, DTM va sertifikat testlarida o'zingizni sinang, natijalaringizni kuzatib boring.") }}
                        </p>
                        <div class="d-flex flex-wrap gap-3 reveal" style="--d:.3s;">
                            <a href="{{ route('register') }}" class="btn btn-gold btn-lg px-4">
                                {{ __('Boshlash') }} <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="{{ \App\Support\Localized::route('catalog.index') }}" class="btn btn-outline-light btn-lg px-4">{{ __("Fanlarni ko'rish") }}</a>
                        </div>
                        <div class="d-flex gap-2 mt-4 flex-wrap reveal" style="--d:.4s;">
                            <span class="hero-chip"><i class="bi bi-camera-reels"></i> {{ trans_choice(':count video dars', $overview['lessons_count'], ['count' => $formatNumber($overview['lessons_count'])]) }}</span>
                            <span class="hero-chip"><i class="bi bi-people"></i> {{ trans_choice(":count o'qituvchi", $overview['teachers_count'], ['count' => $formatNumber($overview['teachers_count'])]) }}</span>
                            <span class="hero-chip"><i class="bi bi-ui-checks"></i> {{ trans_choice(':count test', $overview['tests_count'], ['count' => $formatNumber($overview['tests_count'])]) }}</span>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-visual reveal zoom" style="--d:.25s;">
                            <div class="platform-card">
                                <div class="platform-card-top">
                                    <div class="grid-lines"></div>
                                    <div class="d-flex align-items-center gap-3 position-relative">
                                        <div class="play-btn"><i class="bi bi-play-fill"></i></div>
                                        <div style="min-width:0;">
                                            @if ($latestLesson)
                                                <div class="small text-uppercase" style="color:var(--gold);letter-spacing:.06em;font-weight:700;">{{ __('Eng yangi dars') }}</div>
                                                <div class="fw-semibold text-truncate">{{ $latestLesson->title }}</div>
                                                <div class="small text-truncate" style="color:#c7cbe0;">
                                                    {{ $latestLesson->science?->title ?? __('Fan') }}@if ($latestLesson->user) · {{ $latestLesson->user->name }}@endif
                                                </div>
                                            @else
                                                <div class="small text-uppercase" style="color:var(--gold);letter-spacing:.06em;font-weight:700;">DarsQil</div>
                                                <div class="fw-semibold">{{ __('Video darslar tez orada') }}</div>
                                                <div class="small" style="color:#c7cbe0;">{{ __("O'qituvchilar darslarini joylashmoqda") }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="fw-bold display-font">{{ __("Fanlar bo'yicha darslar") }}</div>
                                        <span class="badge rounded-pill" style="background:var(--gold-soft);color:var(--navy);">{{ trans_choice(':count fan', $sciencesCount, ['count' => $formatNumber($sciencesCount)]) }}</span>
                                    </div>
                                    @forelse ($sciences->take(4) as $science)
                                        <div class="bar-row">
                                            <span class="bar-label">{{ $science->title }}</span>
                                            <span class="bar-track">
                                                <span class="bar-fill"
                                                    style="--w:{{ max(6, (int) round(((int) $science->lessons_count / $maxScienceLessons) * 100)) }}%;--d:{{ $loop->index * 0.15 + 0.4 }}s;background:{{ $science->color ?: 'var(--gold)' }};"></span>
                                            </span>
                                            <span class="bar-num">{{ (int) $science->lessons_count }}</span>
                                        </div>
                                    @empty
                                        <div class="text-muted small">{{ __("Hozircha fanlar qo'shilmagan.") }}</div>
                                    @endforelse
                                </div>
                            </div>
                            @if ($overview['books_count'] > 0)
                                <div class="float-badge b1">
                                    <i class="bi bi-journal-bookmark-fill" style="background:var(--gold-soft);color:#8A6100;"></i>
                                    {{ trans_choice(':count ta kitob', $overview['books_count'], ['count' => $formatNumber($overview['books_count'])]) }}
                                </div>
                            @endif
                            @if ($overview['students_count'] > 0)
                                <div class="float-badge b2">
                                    <i class="bi bi-mortarboard-fill" style="background:#d9f2ea;color:var(--teal);"></i>
                                    {{ trans_choice(":count o'quvchi", $overview['students_count'], ['count' => $formatNumber($overview['students_count'])]) }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- STATS STRIP -->
        <div class="stats-strip">
            <div class="container">
                <div class="row text-center gy-3">
                    @foreach ($stats as $stat)
                        <div class="col-6 col-md reveal" style="--d:{{ $loop->index * 0.08 }}s;">
                            <div class="num" data-count="{{ (int) $stat['value'] }}">{{ $formatNumber((int) $stat['value']) }}</div>
                            <div class="lbl">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- FEATURES -->
        <section id="imkoniyatlar">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <div class="section-eyebrow">{{ __('Imkoniyatlar') }}</div>
                    <h2 class="mt-2 section-title">{{ __("O'rganish uchun kerakli hamma narsa") }}</h2>
                </div>
                <div class="row g-4">
                    @foreach ($features as $feature)
                        <div class="col-md-6 col-lg-4">
                            <div class="feature-card reveal" style="--d:{{ ($loop->index % 3) * 0.1 }}s;">
                                <div class="feature-icon" style="background:{{ $feature['bg'] }};color:{{ $feature['fg'] }};">
                                    <i class="bi {{ $feature['icon'] }}"></i>
                                </div>
                                <h5 class="mb-2">{{ $feature['title'] }}</h5>
                                <p class="text-muted mb-0">{{ $feature['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SUN'IY INTELLEKT -->
        @include('partials.welcome-ai')

        <!-- HOW IT WORKS -->
        <section class="bg-white border-top border-bottom" style="border-color:var(--line) !important;">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <div class="section-eyebrow">{{ __('Qanday ishlaydi') }}</div>
                    <h2 class="mt-2 section-title">{{ __("Uch qadamda o'rganishni boshlang") }}</h2>
                </div>
                <div class="row g-4 position-relative">
                    <div class="steps-line d-none d-md-block"></div>
                    @foreach ($steps as $step)
                        <div class="col-md-4 position-relative" style="z-index:1;">
                            <div class="step-card reveal" style="--d:{{ $loop->index * 0.15 }}s;">
                                <div class="step-num mb-3">0{{ $loop->iteration }}</div>
                                <h5 class="mb-2">{{ $step['title'] }}</h5>
                                <p class="text-muted mb-0">{{ $step['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SUBJECTS -->
        <section id="fanlar">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <div class="section-eyebrow">{{ __('Fanlar') }}</div>
                    <h2 class="mt-2 section-title">{{ __("Har bir fan bo'yicha darslar") }}</h2>
                </div>
                <div class="row g-3 g-md-4 justify-content-center">
                    @forelse ($sciences as $science)
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="{{ \App\Support\Localized::route('catalog.science', $science->slug()) }}" class="subject-pill d-block text-decoration-none text-reset reveal zoom"
                                style="--d:{{ ($loop->index % 6) * 0.06 }}s;">
                                <div class="icon" style="background:{{ $science->color ?: 'var(--navy)' }};color:#fff;">
                                    <i class="bi {{ $science->icon ?: 'bi-book' }}"></i>
                                </div>
                                <div class="fw-semibold">{{ $science->title }}</div>
                                @if ($science->lessons_count)
                                    <div class="text-muted small">{{ trans_choice(':count ta dars', $science->lessons_count) }}</div>
                                @endif
                            </a>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted">{{ __("Hozircha fanlar qo'shilmagan.") }}</div>
                    @endforelse
                </div>
                @if ($upcomingSciences->isNotEmpty())
                    <div class="text-center mt-4 reveal">
                        <div class="small text-muted mb-2">{{ __('Tez kunda') }}</div>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @foreach ($upcomingSciences as $science)
                                <span class="upcoming-chip"><i class="bi {{ $science->icon ?: 'bi-book' }}"></i> {{ $science->title }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="text-center mt-4">
                    <a href="{{ \App\Support\Localized::route('catalog.index') }}" class="btn btn-outline-navy px-4">{{ __('Barcha fanlar va bepul darslar') }} <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </section>

        <!-- TEACHERS -->
        <section id="oqituvchilar" class="bg-white border-top border-bottom" style="border-color:var(--line) !important;">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <div class="section-eyebrow">{{ __("O'qituvchilar") }}</div>
                    <h2 class="mt-2 section-title">{{ __("Tajribali mutaxassislardan o'rganing") }}</h2>
                </div>
                <div class="row g-4 justify-content-center">
                    @forelse ($teachers as $teacher)
                        <div class="col-md-3 col-6">
                            <a href="{{ \App\Support\Localized::route('catalog.teacher', $teacher->publicSlug()) }}" class="teacher-card d-block text-decoration-none text-reset reveal" style="--d:{{ $loop->index * 0.1 }}s;">
                                <div class="teacher-avatar"><span>{{ $teacher->initials() }}</span></div>
                                <div class="p-3">
                                    <div class="fw-semibold">{{ $teacher->name }}</div>
                                    <div class="text-muted small">
                                        {{ trans_choice(':count ta dars', (int) $teacher->lessons_count) }}
                                        · {{ trans_choice(":count ta bo'lim", (int) $teacher->sections_count) }}
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted">{{ __("Hozircha o'qituvchilar qo'shilmagan.") }}</div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- FEEDBACK -->
        <section id="fikrlar">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <div class="section-eyebrow">{{ __('Fikrlar') }}</div>
                    <h2 class="mt-2 section-title">{{ __('Foydalanuvchilarimiz nima deydi') }}</h2>
                    @if ($averageRating)
                        <div class="rating-summary mt-3">
                            <span class="stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= round($averageRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </span>
                            {{ number_format($averageRating, 1) }} / 5 · {{ trans_choice(':count ta fikr', $feedbackCount) }}
                        </div>
                    @endif
                </div>

                @if ($feedbacks->isNotEmpty())
                    <div class="row g-4 mb-5">
                        @foreach ($feedbacks as $feedback)
                            <div class="col-md-6 col-lg-4">
                                <div class="testimonial-card reveal" style="--d:{{ ($loop->index % 3) * 0.1 }}s;">
                                    <i class="bi bi-quote quote-mark"></i>
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="avatar-circle">{{ $feedback->initial() }}</div>
                                        <div>
                                            <div class="fw-semibold">{{ $feedback->name }}</div>
                                            <div class="stars small">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="bi {{ $i <= $feedback->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mb-2 text-muted">{{ $feedback->message }}</p>
                                    @if ($feedback->role)
                                        <div class="small fw-semibold" style="color:var(--teal);">{{ $feedback->role }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-feedback mb-5 reveal">
                        <i class="bi bi-chat-heart"></i>
                        {{ __("Hozircha fikrlar yo'q — birinchi bo'lib fikringizni qoldiring!") }}
                    </div>
                @endif

                <div class="feedback-form-card reveal" id="fikr-qoldirish">
                    <span class="orb orb-1"></span>
                    <span class="orb orb-2"></span>
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-5">
                            <div class="eyebrow-chip mb-3"><i class="bi bi-chat-quote"></i> {{ __('Fikr qoldiring') }}</div>
                            <h3 class="fw-bold mb-3">{{ __('Platforma haqida fikringiz biz uchun muhim') }}</h3>
                            <p style="color:#c7cbe0;" class="mb-0">
                                {{ __("Taklif, tanqid yoki minnatdorchiligingizni yozing. Fikringiz admin tomonidan tekshirilgach, shu sahifada ko'rinadi.") }}
                            </p>
                        </div>
                        <div class="col-lg-7">
                            @if (session('feedback_success'))
                                <div class="alert-feedback mb-3"><i class="bi bi-check-circle-fill me-1"></i> {{ session('feedback_success') }}</div>
                            @endif
                            <form action="{{ route('feedback.store') }}" method="POST">
                                @csrf
                                <div class="honeypot" aria-hidden="true">
                                    <label for="website">Website</label>
                                    <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                                </div>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="fb-name" class="form-label-light">{{ __('Ismingiz') }}</label>
                                        <input type="text" id="fb-name" name="name" maxlength="100"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', auth()->user()?->name) }}" placeholder="{{ __('Masalan: Madina') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="fb-role" class="form-label-light">{{ __('Kimsiz?') }} <span style="color:#8f95b2;">({{ __('ixtiyoriy') }})</span></label>
                                        <input type="text" id="fb-role" name="role" maxlength="100"
                                            class="form-control @error('role') is-invalid @enderror"
                                            value="{{ old('role') }}" placeholder="{{ __("11-sinf o'quvchisi, o'qituvchi...") }}">
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <span class="form-label-light">{{ __('Bahoingiz') }}</span>
                                        <div class="star-input" role="radiogroup" aria-label="{{ __('Baho') }}">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}"
                                                    {{ (int) old('rating', 5) === $i ? 'checked' : '' }}>
                                                <label for="star{{ $i }}" title="{{ trans_choice(':count yulduz', $i) }}"><i class="bi bi-star-fill"></i></label>
                                            @endfor
                                        </div>
                                        @error('rating')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="fb-message" class="form-label-light">{{ __('Fikringiz') }}</label>
                                        <textarea id="fb-message" name="message" rows="4" maxlength="1000" minlength="10"
                                            class="form-control @error('message') is-invalid @enderror"
                                            placeholder="{{ __('Platforma sizga qanday yordam berdi?') }}" required>{{ old('message') }}</textarea>
                                        <div class="d-flex justify-content-between gap-2">
                                            <div>
                                                @error('message')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <small style="color:#8f95b2;"><span id="fb-count">0</span>/1000</small>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-gold btn-lg px-4">
                                            <i class="bi bi-send me-1"></i> {{ __('Yuborish') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FINAL CTA -->
        <section class="pt-0">
            <div class="container">
                <div class="final-cta text-center reveal zoom">
                    <span class="orb orb-1"></span>
                    <span class="orb orb-2"></span>
                    <h2 class="mb-3">{{ __("Bugundan o'rganishni boshlang") }}</h2>
                    <p class="mb-4" style="color:#c7cbe0;">{{ __("Ro'yxatdan o'ting va o'qituvchilarning bepul darslari bilan tanishing.") }}</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-gold btn-lg px-4">{{ __("Ro'yxatdan o'tish") }}</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">{{ __('Kirish') }}</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer>
            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-4">
                        <h5 class="text-white mb-3">Dars<span style="color:var(--gold);">Qil</span></h5>
                        <p class="small mb-0">{{ __("O'qituvchilar video darslar, testlar va kitoblar joylaydigan, o'quvchilar esa o'z sur'atida o'rganadigan ta'lim platformasi.") }}</p>
                    </div>
                    <div class="col-lg-2 col-6">
                        <h6 class="mb-3">{{ __('Platforma') }}</h6>
                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                            <li><a href="#imkoniyatlar">{{ __('Imkoniyatlar') }}</a></li>
                            <li><a href="{{ \App\Support\Localized::route('catalog.index') }}">{{ __('Fanlar') }}</a></li>
                            <li><a href="{{ \App\Support\Localized::route('pricing') }}">{{ __('Narxlar') }}</a></li>
                            <li><a href="{{ \App\Support\Localized::route('dtm-trial') }}">{{ __('DTM sinov testi') }}</a></li>
                            <li><a href="#fikrlar">{{ __('Fikrlar') }}</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-6">
                        <h6 class="mb-3">{{ __('Aloqa') }}</h6>
                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                            <li><a href="https://t.me/Anvarbek_Ergashev" target="_blank" rel="noopener"><i class="bi bi-telegram me-1"></i> Telegram</a></li>
                            <li><a href="tel:+998938731809"><i class="bi bi-telephone me-1"></i> +998 93 873 18 09</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3">
                        <h6 class="mb-3">{{ __("O'qituvchi bo'lishni xohlaysizmi?") }}</h6>
                        <p class="small mb-3">{{ __("Darslaringizni joylang va o'quvchilarga bilim ulashing.") }}</p>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">{{ __("Ro'yxatdan o'tish") }}</a>
                    </div>
                </div>
                <hr class="my-4" style="border-color:#2A3157;">
                <div class="d-flex justify-content-between flex-wrap gap-2 small">
                    <span>© {{ date('Y') }} DarsQil. {{ __('Barcha huquqlar himoyalangan.') }}</span>
                    <span class="d-flex flex-wrap gap-3">
                        <a href="{{ route('legal.offer') }}">{{ __('Ommaviy oferta') }}</a>
                        <a href="{{ route('legal.privacy') }}">{{ __('Maxfiylik siyosati') }}</a>
                        <a href="{{ route('legal.terms') }}">{{ __('Foydalanish shartlari') }}</a>
                    </span>
                    <span>{{ __('Muallif:') }} <a href="https://t.me/Anvarbek_Ergashev" target="_blank" rel="noopener">Anvarbek Ergashev</a></span>
                </div>
            </div>
        </footer>

        <button type="button" class="back-to-top" id="backToTop" aria-label="Yuqoriga"><i class="bi bi-arrow-up"></i></button>

        <script src="{{ asset('vendor/bootstrap-5.3.3/bootstrap.bundle.min.js') }}" defer></script>
        <script>
            (function () {
                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const supportsObserver = 'IntersectionObserver' in window;

                // Scroll paytida bloklarning paydo bo'lishi.
                const revealItems = document.querySelectorAll('.reveal');
                if (supportsObserver && !reduceMotion) {
                    const revealObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                revealObserver.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
                    revealItems.forEach((el) => revealObserver.observe(el));
                } else {
                    revealItems.forEach((el) => el.classList.add('is-visible'));
                }

                // Statistik raqamlarni 0 dan sanab chiqish.
                const formatNumber = (n) => n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
                const animateCounter = (el) => {
                    const target = parseInt(el.dataset.count, 10) || 0;
                    if (target === 0) { el.textContent = '0'; return; }
                    const duration = 1600;
                    const start = performance.now();
                    const step = (now) => {
                        const progress = Math.min((now - start) / duration, 1);
                        el.textContent = formatNumber(Math.round(target * (1 - Math.pow(1 - progress, 3))));
                        if (progress < 1) { requestAnimationFrame(step); }
                    };
                    requestAnimationFrame(step);
                };
                if (supportsObserver && !reduceMotion) {
                    const counterObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                animateCounter(entry.target);
                                counterObserver.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.5 });
                    document.querySelectorAll('[data-count]').forEach((el) => {
                        el.textContent = '0';
                        counterObserver.observe(el);
                    });
                }

                // Navbar soyasi va "yuqoriga" tugmasi.
                const nav = document.getElementById('mainNav');
                const toTop = document.getElementById('backToTop');
                let ticking = false;
                const onScroll = () => {
                    if (ticking) { return; }
                    ticking = true;
                    requestAnimationFrame(() => {
                        const y = window.scrollY;
                        nav.classList.toggle('is-scrolled', y > 10);
                        toTop.classList.toggle('show', y > 600);
                        ticking = false;
                    });
                };
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
                toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));

                // Fikr matni uzunligi hisoblagichi.
                const message = document.getElementById('fb-message');
                const counter = document.getElementById('fb-count');
                if (message && counter) {
                    const update = () => { counter.textContent = message.value.length; };
                    message.addEventListener('input', update);
                    update();
                }
            })();
        </script>
    </body>

</html>
