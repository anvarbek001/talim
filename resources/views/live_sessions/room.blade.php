<!DOCTYPE html>
<html lang="uz" data-theme="dark">

<head>
    <meta charset="UTF-8">
    @include('partials.favicon')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $liveSession->title }} — DarsQil jonli dars</title>

    <link
        href="{{ asset('vendor/fonts/fonts.css') }}"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/livekit-client/dist/livekit-client.umd.min.js"></script>

    <style>
        :root {
            --navy: #141B33;
            --navy-deep: #0C1024;
            --gold: #F2A93B;
            --coral: #FF6B6B;
            --mint: #12B886;
            --panel: #1A2140;
            --line: #2A3157;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            margin: 0;
        }

        #live-room-root {
            height: 100%;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--navy-deep);
            color: #fff;
            overflow: hidden;
        }

        h1, h2, .display-font {
            font-family: 'Sora', sans-serif;
        }

        /* ---------- PRE-JOIN ---------- */
        #prejoin-screen {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 22px;
            padding: 24px;
        }

        .prejoin-card {
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .prejoin-preview {
            width: 100%;
            aspect-ratio: 16/10;
            background: #000;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            margin-bottom: 18px;
            border: 1px solid var(--line);
        }

        .prejoin-preview video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
        }

        .prejoin-preview .cam-off-msg {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 8px;
            color: #7C84AE;
        }

        .device-toggles {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 18px;
        }

        .device-toggle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid var(--line);
            background: var(--panel);
            color: #fff;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .device-toggle.is-off {
            background: var(--coral);
            border-color: var(--coral);
        }

        .btn-gold {
            background: var(--gold);
            color: var(--navy-deep);
            font-weight: 700;
            border-radius: 12px;
            border: none;
            padding: 13px 26px;
            font-size: .95rem;
            width: 100%;
        }

        .btn-gold:disabled {
            opacity: .6;
        }

        .prejoin-sub {
            color: #9AA1C4;
            font-size: .85rem;
            margin-top: 12px;
        }

        /* ---------- CALL SCREEN ---------- */
        #call-screen {
            height: 100%;
            display: none;
            flex-direction: column;
        }

        .call-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 18px;
            background: var(--panel);
            border-bottom: 1px solid var(--line);
            flex-shrink: 0;
        }

        .call-title {
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .95rem;
        }

        .live-badge {
            background: var(--coral);
            font-size: .68rem;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 20px;
            letter-spacing: .04em;
        }

        .rec-badge {
            background: #fff;
            color: var(--coral);
            font-size: .68rem;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 20px;
            display: none;
            align-items: center;
            gap: 5px;
        }

        .rec-badge.is-active {
            display: inline-flex;
        }

        .rec-badge .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--coral);
            animation: rec-blink 1s infinite;
        }

        @keyframes rec-blink {
            50% { opacity: .2; }
        }

        .call-timer {
            font-variant-numeric: tabular-nums;
            color: #9AA1C4;
            font-size: .85rem;
        }

        .call-close {
            color: #9AA1C4;
            font-size: 1.3rem;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .call-close:hover {
            background: var(--line);
            color: #fff;
        }

        .call-body {
            flex: 1;
            min-height: 0;
            display: flex;
        }

        .call-stage {
            flex: 1;
            min-width: 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
        }

        /* YouTube uslubi: asosiy ekran chapda (har doim to'liq sig'adi),
           qolgan ishtirokchilar o'ngda ustun bo'lib turadi. Tor ekranda
           ishtirokchilar asosiy ekran ostiga gorizontal qatorga tushadi. */
        .stage-wrap {
            flex: 1;
            min-height: 0;
            display: flex;
            gap: 12px;
            padding: 12px 12px 0;
        }

        .stage-main {
            flex: 1;
            min-width: 0;
            min-height: 0;
            position: relative;
            container-type: size;
            border-radius: 14px;
        }

        .stage-main:fullscreen {
            background: #000;
            border-radius: 0;
        }

        .stage-main.is-pseudo-fullscreen {
            position: fixed;
            inset: 0;
            z-index: 100;
            background: #000;
            border-radius: 0;
        }

        /* Har bir katak 16:9 nisbatda va konteynerga (eni HAM, bo'yi HAM)
           to'liq sig'adigan qilib o'lchanadi — hech narsa kesilmaydi va
           boshqaruv tugmalari ustiga chiqmaydi. --cols/--rows JS'da. */
        .video-grid {
            --gap: 12px;
            --tile-w: min(calc((100cqw - (var(--cols, 1) - 1) * var(--gap)) / var(--cols, 1)),
                    calc((100cqh - (var(--rows, 1) - 1) * var(--gap)) / var(--rows, 1) * 16 / 9));
            width: 100%;
            height: 100%;
            display: grid;
            gap: var(--gap);
            grid-template-columns: repeat(var(--cols, 1), var(--tile-w));
            place-content: center;
        }

        .video-grid .tile {
            width: var(--tile-w);
            aspect-ratio: 16 / 9;
        }

        .stage-main:fullscreen .video-grid .tile,
        .stage-main.is-pseudo-fullscreen .video-grid .tile {
            border-radius: 0;
            border: none;
        }

        .stage-fs-btn {
            position: absolute;
            right: 12px;
            bottom: 12px;
            z-index: 5;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: none;
            background: rgba(12, 16, 36, .72);
            color: #fff;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity .2s;
            cursor: pointer;
        }

        .stage-main:hover .stage-fs-btn,
        .stage-fs-btn:focus-visible {
            opacity: 1;
        }

        @media (hover: none) {
            .stage-fs-btn {
                opacity: .85;
            }
        }

        .stage-thumbs {
            width: 230px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            overflow-y: auto;
        }

        .stage-thumbs[hidden] {
            display: none;
        }

        .stage-thumbs .tile {
            width: 100%;
            aspect-ratio: 16 / 9;
            flex-shrink: 0;
        }

        .tile {
            position: relative;
            background: #000;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--line);
        }

        .tile video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Asosiy ekranda (va ekran ulashishda) video kesilmaydi — to'liq ko'rinadi. */
        .tile.is-main video,
        .tile.is-screen video {
            object-fit: contain;
        }

        .tile.is-local:not(.is-screen) video {
            transform: scaleX(-1);
        }

        .tile-label {
            position: absolute;
            left: 10px;
            bottom: 8px;
            max-width: calc(100% - 70px);
            background: rgba(12, 16, 36, .72);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .76rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .tile-label .bi-mic-mute-fill {
            color: var(--coral);
        }

        .tile-hand-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--gold);
            color: var(--navy-deep);
            display: none;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
        }

        .tile.hand-raised .tile-hand-badge {
            display: flex;
        }

        .tile-avatar {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #233065, #46579c);
            font-size: 1.6rem;
            font-weight: 800;
            font-family: 'Sora', sans-serif;
        }

        /* Boshqaruv tugmalari — video ostida, alohida qatorda (ustiga chiqmaydi). */
        .call-controls {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 14px;
            padding: 12px;
            flex-shrink: 0;
            overflow-x: auto;
        }

        .ctrl-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            flex-shrink: 0;
        }

        .ctrl-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid var(--line);
            background: #232B52;
            color: #fff;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .ctrl-btn:hover {
            background: #2C3564;
        }

        .ctrl-btn.is-off,
        .ctrl-btn.is-recording {
            background: var(--coral);
            border-color: var(--coral);
        }

        .ctrl-btn.is-active {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--navy-deep);
        }

        .ctrl-btn.is-raised {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--navy-deep);
        }

        .ctrl-btn.leave-btn {
            background: var(--coral);
            border-color: var(--coral);
        }

        .ctrl-btn.end-btn {
            width: auto;
            padding: 0 16px;
            border-radius: 24px;
            background: transparent;
            border: 1px solid var(--coral);
            color: var(--coral);
            font-size: .8rem;
            font-weight: 700;
        }

        .ctrl-divider {
            width: 1px;
            height: 40px;
            background: var(--line);
            margin-top: 4px;
            flex-shrink: 0;
        }

        .ctrl-label {
            font-size: .64rem;
            color: #9AA1C4;
            white-space: nowrap;
            text-align: center;
        }

        /* ---------- PARTICIPANTS PANEL ---------- */
        /* Ochilganda video ustiga yopilmaydi — yon tomonda joy egallaydi,
           sahna esa qolgan joyga moslashib kichrayadi. */
        .participants-panel {
            width: 290px;
            flex-shrink: 0;
            background: var(--panel);
            border-left: 1px solid var(--line);
            padding: 18px;
            overflow-y: auto;
        }

        .participants-panel[hidden] {
            display: none;
        }

        .participants-panel .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .participants-panel h3 {
            font-size: .95rem;
            margin: 0;
        }

        .panel-close {
            background: none;
            border: none;
            color: #9AA1C4;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .participant-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 0;
            font-size: .85rem;
        }

        .participant-row .p-info {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .participant-row .p-info span:last-child {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .participant-row .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--mint);
            flex-shrink: 0;
        }

        .participant-row .mic-icon.is-muted {
            color: var(--coral);
        }

        .participant-row .hand-icon {
            color: var(--gold);
        }

        .participant-row .p-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }

        .participant-row .p-actions button {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: none;
            background: var(--line);
            color: #fff;
            font-size: .75rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .participant-row .p-actions button.grant {
            background: var(--mint);
            color: #08331f;
        }

        .participant-row .p-actions button.mute-btn {
            background: var(--coral);
        }

        /* ---------- ERROR / TOAST ---------- */
        #error-screen {
            display: none;
            height: 100%;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 14px;
            text-align: center;
            padding: 24px;
        }

        #error-screen i {
            font-size: 2.4rem;
            color: var(--coral);
        }

        .toast {
            position: fixed;
            bottom: 96px;
            left: 50%;
            transform: translateX(-50%);
            background: #232B52;
            border: 1px solid var(--line);
            padding: 10px 18px;
            border-radius: 10px;
            font-size: .82rem;
            z-index: 30;
            opacity: 0;
            transition: opacity .3s;
            pointer-events: none;
        }

        .toast.is-visible {
            opacity: 1;
        }

        @media (max-width: 900px) {
            .stage-wrap {
                flex-direction: column;
            }

            .stage-thumbs {
                width: 100%;
                flex-direction: row;
                overflow-x: auto;
                overflow-y: hidden;
            }

            .stage-thumbs .tile {
                width: 150px;
            }

            .participants-panel {
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                width: min(320px, 100%);
                z-index: 20;
            }
        }

        @media (max-width: 640px) {
            .call-topbar {
                padding: 10px 12px;
            }

            .stage-wrap {
                padding: 8px 8px 0;
            }

            .call-controls {
                justify-content: flex-start;
                gap: 8px;
                padding: 10px 8px;
            }

            .ctrl-btn {
                width: 42px;
                height: 42px;
                font-size: 1.05rem;
            }

            .ctrl-label,
            .ctrl-divider {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div id="live-room-root"
        data-join-url="{{ route('live-sessions.join', $liveSession) }}"
        data-leave-url="{{ route('live-sessions.leave', $liveSession) }}"
        data-status-url="{{ route('live-sessions.status', $liveSession) }}"
        data-end-url="{{ $isModerator ? route('live-sessions.end', $liveSession) : '' }}"
        data-group-url="{{ route('groups.show', $group) }}"
        data-is-moderator="{{ $isModerator ? '1' : '0' }}"
        data-title="{{ $liveSession->title }}"
        data-display-name="{{ auth()->user()->name }}">

        {{-- PRE-JOIN --}}
        <div id="prejoin-screen">
            <div class="prejoin-card">
                <div class="prejoin-preview">
                    <video id="prejoin-video" autoplay muted playsinline></video>
                    <div class="cam-off-msg" id="prejoin-cam-off" style="display:none;">
                        <i class="bi bi-camera-video-off fs-2"></i>
                        <span>{{ __("Kamera o'chirilgan") }}</span>
                    </div>
                </div>
                <div class="device-toggles">
                    <button type="button" class="device-toggle" id="prejoin-mic-toggle" title="{{ __('Mikrofon') }}">
                        <i class="bi bi-mic-fill"></i>
                    </button>
                    <button type="button" class="device-toggle" id="prejoin-cam-toggle" title="{{ __('Kamera') }}">
                        <i class="bi bi-camera-video-fill"></i>
                    </button>
                </div>
                <h2 class="h5 mb-2">{{ $liveSession->title }}</h2>
                <button type="button" class="btn-gold" id="prejoin-join-btn">
                    <i class="bi bi-box-arrow-in-right"></i>
                    {{ $isModerator ? 'Darsni boshlash' : "Darsga qo'shilish" }}
                </button>
                <div class="prejoin-sub" id="prejoin-status">{{ __("Kameraga ruxsat so'ralmoqda...") }}</div>
                @unless ($isModerator)
                    <div class="prejoin-sub">{{ __("Darsga jim (mikrofon o'chiq) holda qo'shilasiz. So'z olish uchun qo'lingizni ko'taring — domla ruxsat bersa, mikrofoningiz avtomatik yoqiladi.") }}</div>
                @endunless
            </div>
        </div>

        {{-- CALL SCREEN --}}
        <div id="call-screen">
            <header class="call-topbar">
                <div class="call-title">
                    {{ $liveSession->title }}
                    <span class="live-badge">{{ __('JONLI') }}</span>
                    <span class="rec-badge" id="rec-badge"><span class="dot"></span> {{ __('YOZILMOQDA') }} <span id="rec-timer">00:00</span></span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="call-timer" id="call-timer">00:00</div>
                    <a href="{{ route('groups.show', $group) }}" class="call-close"><i class="bi bi-x-lg"></i></a>
                </div>
            </header>
            <div class="call-body">
                <main class="call-stage">
                    <div class="stage-wrap">
                        <div class="stage-main" id="stage-main">
                            <div class="video-grid" id="video-grid"></div>
                            <button type="button" class="stage-fs-btn" id="stage-fs-btn" title="{{ __("To'liq ekran (F)") }}">
                                <i class="bi bi-fullscreen"></i>
                            </button>
                        </div>
                        <div class="stage-thumbs" id="stage-thumbs" hidden></div>
                    </div>
                    <nav class="call-controls">
                        <div class="ctrl-item">
                            <button type="button" class="ctrl-btn" id="btn-mic"><i class="bi bi-mic-fill"></i></button>
                            <span class="ctrl-label">{{ __('Mikrofon') }}</span>
                        </div>
                        <div class="ctrl-item">
                            <button type="button" class="ctrl-btn" id="btn-cam"><i class="bi bi-camera-video-fill"></i></button>
                            <span class="ctrl-label">{{ __('Kamera') }}</span>
                        </div>
                        <div class="ctrl-item">
                            <button type="button" class="ctrl-btn" id="btn-share"><i class="bi bi-display"></i></button>
                            <span class="ctrl-label">{{ __('Ekran') }}</span>
                        </div>
                        @unless ($isModerator)
                            <div class="ctrl-item">
                                <button type="button" class="ctrl-btn" id="btn-hand"><i class="bi bi-hand-index-thumb"></i></button>
                                <span class="ctrl-label">{{ __("Qo'l ko'tarish") }}</span>
                            </div>
                        @endunless
                        <div class="ctrl-item">
                            <button type="button" class="ctrl-btn" id="btn-record"><i class="bi bi-record-circle"></i></button>
                            <span class="ctrl-label">{{ __('Yozib olish') }}</span>
                        </div>
                        <div class="ctrl-item">
                            <button type="button" class="ctrl-btn" id="btn-participants"><i class="bi bi-people-fill"></i></button>
                            <span class="ctrl-label">{{ __('Ishtirokchilar') }}</span>
                        </div>
                        <div class="ctrl-item">
                            <button type="button" class="ctrl-btn" id="btn-fullscreen"><i class="bi bi-fullscreen"></i></button>
                            <span class="ctrl-label">{{ __("To'liq ekran") }}</span>
                        </div>
                        <span class="ctrl-divider"></span>
                        <div class="ctrl-item">
                            <button type="button" class="ctrl-btn leave-btn" id="btn-leave"><i class="bi bi-telephone-x-fill"></i></button>
                            <span class="ctrl-label">{{ __('Chiqish') }}</span>
                        </div>
                        @if ($isModerator)
                            <div class="ctrl-item">
                                <button type="button" class="ctrl-btn end-btn" id="btn-end">{{ __('Yakunlash') }}</button>
                                <span class="ctrl-label">{{ __('Hamma uchun') }}</span>
                            </div>
                        @endif
                    </nav>
                </main>

                <aside class="participants-panel" id="participants-panel" hidden>
                    <div class="panel-head">
                        <h3><i class="bi bi-people-fill"></i> {{ __('Ishtirokchilar (') }}<span id="participants-count">1</span>)</h3>
                        <button type="button" class="panel-close" id="participants-close"><i class="bi bi-x-lg"></i></button>
                    </div>
                    <div id="participants-list"></div>
                </aside>
            </div>
        </div>

        {{-- ERROR SCREEN --}}
        <div id="error-screen">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div id="error-message" class="h6" style="max-width:420px;"></div>
            <a href="{{ route('groups.show', $group) }}" class="btn-gold" style="width:auto;">{{ __('Guruhga qaytish') }}</a>
        </div>

        <div class="toast" id="toast"></div>
    </div>

    {{-- ?v= — server (Engintron/nginx) statik fayllarni ba'zan eski nusxada
    keshlab qo'yishi mumkin; fayl o'zgarganda mtime ham o'zgaradi, shu bilan
    URL ham o'zgarib brauzer/kesh har doim eng oxirgi versiyani oladi. --}}
    <script src="{{ asset('js/live-room.js') }}?v={{ @filemtime(public_path('js/live-room.js')) }}"></script>
</body>

</html>
