<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    @include('partials.favicon')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>{{ $game->label() }} — {{ $set->name }}</title>
    <link href="{{ asset('vendor/fonts/fonts.css') }}"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}">
    <style>
        :root {
            --bg: #FAFAFB;
            --bg-soft: #F2F1F7;
            --card: #FFFFFF;
            --line: #ECEBF2;
            --text: #17171D;
            --muted: #83828F;
            --primary: #6C5CE7;
            --primary-soft: #EFEAFE;
            --mint: #12B886;
            --mint-soft: #E3F9F1;
            --coral: #FF6B6B;
            --coral-soft: #FFE9E9;
            --amber: #FFB020;
            --amber-soft: #FFF3DC;
            --game-gradient: {{ $game->gradient() }};
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0E0E13;
                --bg-soft: #17171F;
                --card: #1A1A22;
                --line: #28282F;
                --text: #F1F1F6;
                --muted: #93939F;
                --primary: #9C8CFF;
                --primary-soft: rgba(156, 140, 255, .14);
                --mint: #2FD9A6;
                --mint-soft: rgba(47, 217, 166, .12);
                --coral: #FF8585;
                --coral-soft: rgba(255, 133, 133, .12);
                --amber: #FFC24B;
                --amber-soft: rgba(255, 194, 75, .12);
            }
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding: 18px;
            -webkit-tap-highlight-color: transparent;
        }

        h1,
        h2,
        .display {
            font-family: 'Sora', sans-serif;
        }

        button {
            font-family: inherit;
        }

        .wrap {
            max-width: 680px;
            margin: 0 auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            font-family: 'Sora', sans-serif;
            font-weight: 800;
        }

        .brand .dot {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: var(--game-gradient);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .brand small {
            display: block;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            color: var(--muted);
            font-size: .75rem;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 14px;
        }

        .mini-stat {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 12px 14px;
        }

        .mini-stat .lbl {
            font-size: .66rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--muted);
            font-weight: 700;
        }

        .mini-stat .val {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.3rem;
            margin-top: 2px;
        }

        .val.primary {
            color: var(--primary);
        }

        .val.mint {
            color: var(--mint);
        }

        .play-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 24px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 34px -16px rgba(30, 25, 60, .18);
        }

        .screen-icon {
            width: 76px;
            height: 76px;
            border-radius: 22px;
            margin: 0 auto 16px;
            background: var(--game-gradient);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }

        .screen h2 {
            font-size: 1.35rem;
            margin: 0 0 8px;
        }

        .screen p {
            color: var(--muted);
            font-size: .9rem;
            line-height: 1.55;
            margin: 0 auto 20px;
            max-width: 400px;
        }

        .name-input,
        .answer-input {
            width: 100%;
            max-width: 340px;
            padding: 13px 16px;
            border-radius: 13px;
            border: 1.5px solid var(--line);
            background: var(--bg-soft);
            color: var(--text);
            font-family: inherit;
            font-size: 1rem;
            text-align: center;
            outline: none;
            margin-bottom: 14px;
        }

        .name-input:focus,
        .answer-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-soft);
            background: var(--card);
        }

        .btn-game {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 18px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--text);
            font-weight: 700;
            font-size: .88rem;
            cursor: pointer;
            transition: .2s;
        }

        .btn-game:hover:not(:disabled) {
            transform: translateY(-2px);
            border-color: var(--primary);
        }

        .btn-game:disabled {
            opacity: .5;
            cursor: default;
        }

        .btn-game.primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin-top: 22px;
        }

        /* Umumiy o'yin elementlari */
        .timer-bar {
            height: 8px;
            border-radius: 8px;
            background: var(--bg-soft);
            overflow: hidden;
            margin-bottom: 8px;
        }

        .timer-fill {
            height: 100%;
            width: 100%;
            border-radius: 8px;
            background: linear-gradient(90deg, var(--mint), var(--primary));
            transition: width 1s linear;
        }

        .timer-fill.low {
            background: var(--coral);
        }

        .round-info {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .q-text {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1.2rem;
            line-height: 1.45;
            margin: 6px 0 22px;
            word-break: break-word;
        }

        .hint-box {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 12px;
            background: var(--amber-soft);
            color: #8A6100;
            font-size: .85rem;
            font-weight: 600;
            margin-bottom: 18px;
            text-align: left;
        }

        @media (prefers-color-scheme: dark) {
            .hint-box {
                color: var(--amber);
            }
        }

        .opt-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .opt {
            min-height: 58px;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1.5px solid var(--line);
            background: var(--bg-soft);
            color: var(--text);
            font-weight: 600;
            font-size: .95rem;
            line-height: 1.35;
            cursor: pointer;
            transition: .18s;
            word-break: break-word;
        }

        .opt:hover:not(:disabled) {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .opt:disabled {
            cursor: default;
        }

        .ok {
            border-color: var(--mint) !important;
            background: var(--mint-soft) !important;
            color: var(--mint) !important;
        }

        .bad {
            border-color: var(--coral) !important;
            background: var(--coral-soft) !important;
            color: var(--coral) !important;
        }

        .shake {
            animation: shake .45s;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0)
            }

            20% {
                transform: translateX(-9px)
            }

            40% {
                transform: translateX(9px)
            }

            60% {
                transform: translateX(-6px)
            }

            80% {
                transform: translateX(6px)
            }
        }

        .feedback {
            min-height: 24px;
            margin-top: 14px;
            font-weight: 700;
            font-size: .9rem;
        }

        .feedback.is-ok {
            color: var(--mint);
        }

        .feedback.is-bad {
            color: var(--coral);
        }

        .result-grid {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .result-grid .mini-stat {
            min-width: 120px;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 520px) {
            body {
                padding: 12px;
            }

            .play-card {
                padding: 20px 14px;
            }

            .opt-grid {
                grid-template-columns: 1fr;
            }

            .q-text {
                font-size: 1.05rem;
            }
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="brand">
            <div class="dot"><i class="bi {{ $game->icon() }}"></i></div>
            <div>{{ $game->label() }}
                <small>{{ $set->name }} · {{ $teacher->name }}</small>
            </div>
        </div>

        @if (! $isAvailable)
            <div class="play-card">
                <div class="screen">
                    <div class="screen-icon" style="background: var(--bg-soft); color: var(--muted);"><i class="bi bi-lock"></i></div>
                    <h2>{{ __("O'yin vaqtincha yopiq") }}</h2>
                    <p>{{ __("O'qituvchining obunasi muddati tugagan. O'qituvchingizga xabar bering.") }}</p>
                </div>
            </div>
        @elseif ($items->count() < $game->minItems())
            <div class="play-card">
                <div class="screen">
                    <div class="screen-icon" style="background: var(--bg-soft); color: var(--muted);"><i class="bi bi-hourglass-split"></i></div>
                    <h2>{{ __("O'yin hali tayyor emas") }}</h2>
                    <p>{{ __("O'qituvchi bu o'yinga hali yetarlicha ma'lumot qo'shmagan. Birozdan keyin qayta urinib ko'ring.") }}</p>
                </div>
            </div>
        @else
            <div class="stats-row">
                <div class="mini-stat">
                    <div class="lbl">{{ __('Ball') }}</div>
                    <div class="val primary" id="scoreVal">0</div>
                </div>
                <div class="mini-stat">
                    <div class="lbl">{{ __("To'g'ri") }}</div>
                    <div class="val mint" id="correctVal">0</div>
                </div>
                <div class="mini-stat">
                    <div class="lbl">{{ __('Vaqt') }}</div>
                    <div class="val" id="timeVal">0:00</div>
                </div>
            </div>

            <div class="play-card">
                <div class="screen" id="startScreen">
                    <div class="screen-icon"><i class="bi {{ $game->icon() }}"></i></div>
                    <h2>{{ $game->label() }}</h2>
                    <p>{{ $game->description() }}</p>
                    <input type="text" id="playerName" class="name-input" maxlength="60" placeholder="{{ __('Ism va familiyangiz') }}"
                        autocomplete="name">
                    <div><button class="btn-game primary" id="startBtn"><i class="bi bi-play-fill"></i> {{ __('Boshlash') }}</button></div>
                </div>

                <div class="hidden" id="stage"></div>

                <div class="hidden screen" id="endScreen">
                    <div class="screen-icon" style="background: linear-gradient(135deg, var(--mint), #5eead4);"><i class="bi bi-trophy-fill"></i></div>
                    <h2 id="endTitle">{{ __('Barakalla!') }}</h2>
                    <p id="endText"></p>
                    <div class="result-grid">
                        <div class="mini-stat">
                            <div class="lbl">{{ __('Jami ball') }}</div>
                            <div class="val primary" id="endScore">0</div>
                        </div>
                        <div class="mini-stat">
                            <div class="lbl">{{ __("To'g'ri") }}</div>
                            <div class="val" id="endCorrect">0</div>
                        </div>
                    </div>
                    <button class="btn-game primary" id="restartBtn"><i class="bi bi-arrow-repeat"></i> {{ __("Qayta o'ynash") }}</button>
                </div>
            </div>
        @endif
    </div>

    @if ($isAvailable && $items->count() >= $game->minItems())
        <script>
            /**
             * O'yinlar uchun umumiy "dvigatel": ism, ball, vaqt, xatolar va natijani yuborish.
             * Har bir o'yin (games/players/*.blade.php) window.GamePlayer.start(items, api) ni beradi.
             */
            (function() {
                const ITEMS = @json($items);
                const FINISH_URL = @json(route('games.finish', $token));
                const CSRF = document.querySelector('meta[name="csrf-token"]').content;

                const el = id => document.getElementById(id);
                const startScreen = el('startScreen');
                const stage = el('stage');
                const endScreen = el('endScreen');

                let playerName = '';
                let state = null;
                let timers = [];
                let clock = null;

                function clearTimers() {
                    timers.forEach(t => {
                        clearTimeout(t);
                        clearInterval(t);
                    });
                    timers = [];
                }

                function renderStats() {
                    el('scoreVal').textContent = state.score;
                    el('correctVal').textContent = state.correct + (state.total ? ' / ' + state.total : '');
                }

                function esc(value) {
                    return String(value ?? '').replace(/[&<>"']/g, c => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    } [c]));
                }

                const api = {
                    stage,
                    esc,
                    shuffle(arr) {
                        const a = [...arr];
                        for (let i = a.length - 1; i > 0; i--) {
                            const j = Math.floor(Math.random() * (i + 1));
                            [a[i], a[j]] = [a[j], a[i]];
                        }
                        return a;
                    },
                    /** Javoblarni solishtirish uchun: katta-kichik harf, bo'shliq va tutuq belgilari farqi yo'q. */
                    normalize(value) {
                        return String(value ?? '')
                            .toLocaleLowerCase('uz')
                            .replace(/[‘’ʻʼ`´]/g, "'")
                            .replace(/[.,!?;:"«»()]/g, '')
                            .replace(/\s+/g, ' ')
                            .trim();
                    },
                    timeout(fn, ms) {
                        const t = setTimeout(fn, ms);
                        timers.push(t);
                        return t;
                    },
                    interval(fn, ms) {
                        const t = setInterval(fn, ms);
                        timers.push(t);
                        return t;
                    },
                    /**
                     * Savol uchun teskari sanoq: container ichiga chiziq chizadi.
                     * Qaytaradi: { stop(), left() }.
                     */
                    countdown(container, seconds, onEnd) {
                        container.innerHTML = '<div class="timer-bar"><div class="timer-fill"></div></div>';
                        const fill = container.querySelector('.timer-fill');
                        let left = seconds;
                        const t = api.interval(() => {
                            left--;
                            fill.style.width = Math.max(0, left / seconds * 100) + '%';
                            fill.classList.toggle('low', left <= Math.ceil(seconds / 4));
                            if (left <= 0) {
                                clearInterval(t);
                                onEnd();
                            }
                        }, 1000);
                        return {
                            stop: () => clearInterval(t),
                            left: () => Math.max(0, left)
                        };
                    },
                    setTotal(total) {
                        state.total = total;
                        renderStats();
                    },
                    addScore(points) {
                        state.score = Math.max(0, state.score + points);
                        renderStats();
                    },
                    correct(points = 10) {
                        state.correct++;
                        api.addScore(points);
                    },
                    wrong(prompt, answer, correct) {
                        state.wrong.push({
                            prompt: String(prompt ?? '').slice(0, 300),
                            answer: answer === null || answer === undefined || answer === '' ? null : String(answer).slice(0, 200),
                            correct: String(correct ?? '').slice(0, 200)
                        });
                    },
                    finish
                };

                function begin() {
                    clearTimers();
                    state = {
                        score: 0,
                        correct: 0,
                        total: 0,
                        wrong: [],
                        startedAt: Date.now(),
                        finished: false
                    };
                    renderStats();
                    startScreen.classList.add('hidden');
                    endScreen.classList.add('hidden');
                    stage.classList.remove('hidden');
                    stage.innerHTML = '';

                    clearInterval(clock);
                    clock = setInterval(() => {
                        const s = Math.floor((Date.now() - state.startedAt) / 1000);
                        el('timeVal').textContent = Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0');
                    }, 1000);

                    window.GamePlayer.start(JSON.parse(JSON.stringify(ITEMS)), api);
                }

                function finish() {
                    if (state.finished) {
                        return;
                    }
                    state.finished = true;
                    clearTimers();
                    clearInterval(clock);

                    stage.classList.add('hidden');
                    endScreen.classList.remove('hidden');
                    el('endScore').textContent = state.score;
                    el('endCorrect').textContent = state.correct + ' / ' + state.total;

                    const ratio = state.total ? state.correct / state.total : 0;
                    el('endTitle').textContent = ratio >= .8 ? 'Ajoyib natija!' : (ratio >= .5 ? 'Yaxshi!' : 'Yana urinib ko\'ring!');
                    el('endText').textContent = playerName + ', natijangiz o\'qituvchingizga yuborildi.';

                    fetch(FINISH_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF
                        },
                        body: JSON.stringify({
                            player_name: playerName,
                            score: state.score,
                            total: Math.max(1, state.total),
                            correct: Math.min(state.correct, Math.max(1, state.total)),
                            wrong_answers: state.wrong.slice(0, 200)
                        })
                    }).catch(() => {
                        el('endText').textContent = 'Natijani yuborib bo\'lmadi — internetni tekshiring.';
                    });
                }

                el('startBtn').addEventListener('click', () => {
                    const input = el('playerName');
                    playerName = input.value.trim();
                    if (playerName.length < 2) {
                        input.classList.add('shake');
                        input.focus();
                        setTimeout(() => input.classList.remove('shake'), 500);
                        return;
                    }
                    begin();
                });

                el('playerName').addEventListener('keydown', e => {
                    if (e.key === 'Enter') {
                        el('startBtn').click();
                    }
                });

                el('restartBtn').addEventListener('click', begin);
            })();
        </script>

        @include('games.players.'.$game->value)
    @endif
</body>

</html>
