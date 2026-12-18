{{--
    Bosh sahifa: sun'iy intellekt e'lon bo'limi. admin SI'ni yoqqan (Setting::aiEnabled)
    bo'lsa "ishga tushdi", aks holda "tez orada" deb e'lon qiladi. O'ngdagi
    chat — qanday ishlashini ko'rsatuvchi namuna.
--}}
@php($aiLive = \App\Models\Setting::aiEnabled())
<section id="sun-iy-intellekt" class="ai-section">
    <span class="ai-aurora a1"></span>
    <span class="ai-aurora a2"></span>
    <span class="ai-aurora a3"></span>

    <div class="container position-relative">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="ai-eyebrow reveal"><span class="ai-spark"><i class="bi bi-stars"></i></span> {{ $aiLive ? __('Yangi · Ishga tushdi') : __('Tez orada · Yangi imkoniyat') }}</div>
                <h2 class="ai-title reveal" style="--d:.08s;">
                    @if ($aiLive)
                        {!! __("DarsQil'da :ai ishga tushdi", ['ai' => '<span class="ai-gradient">'.e(__("sun'iy intellekt")).'</span>']) !!}
                    @else
                        {!! __("DarsQil'ga :ai keladi", ['ai' => '<span class="ai-gradient">'.e(__("sun'iy intellekt")).'</span>']) !!}
                    @endif
                </h2>
                <p class="ai-lead reveal" style="--d:.16s;">
                    {{ __("Shaxsiy SI yordamchi o'qituvchining soatlab vaqtini tejaydi, o'quvchiga esa xatolarini tushunib, imtihonga tezroq tayyorlanishga yordam beradi.") }}
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6 reveal" style="--d:.22s;">
                        <div class="ai-card">
                            <div class="ai-card-head"><i class="bi bi-person-video3"></i> {{ __("O'qituvchilar uchun") }}</div>
                            <ul>
                                <li><i class="bi bi-lightning-charge-fill"></i> {{ __('Mavzudan testlarni soniyalarda tuzish') }}</li>
                                @if ($aiLive)
                                    <li><i class="bi bi-diagram-3-fill"></i> {{ __("Bo'lim va mavzular rejasini tuzish") }}</li>
                                @endif
                                <li><i class="bi bi-controller"></i> {{ __("O'yinlar uchun tayyor kontent") }}</li>
                                <li><i class="bi bi-graph-up-arrow"></i> {{ __("O'quvchilar natijalari tahlili") }}</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-6 reveal" style="--d:.3s;">
                        <div class="ai-card">
                            <div class="ai-card-head"><i class="bi bi-mortarboard-fill"></i> {{ __("O'quvchilar uchun") }}</div>
                            <ul>
                                <li><i class="bi bi-question-circle-fill"></i> {{ __('"Nega xato?" — oddiy tilda izoh') }}</li>
                                <li><i class="bi bi-bullseye"></i> {{ __('Zaif mavzularni aniqlash') }}</li>
                                @unless ($aiLive)
                                    <li><i class="bi bi-calendar2-check-fill"></i> {{ __('Shaxsiy tayyorlanish rejasi') }}</li>
                                @endunless
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3 reveal" style="--d:.38s;">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-gold btn-lg px-4 ai-cta">
                            <i class="bi bi-stars me-1"></i> {{ __("SI'ni sinab ko'rish") }}
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-gold btn-lg px-4 ai-cta">
                            <i class="bi bi-rocket-takeoff-fill me-1"></i> {{ $aiLive ? __("Ro'yxatdan o'tib sinab ko'ring") : __("Hoziroq qo'shiling") }}
                        </a>
                    @endauth
                    @if ($aiLive)
                        <span class="ai-note"><i class="bi bi-check-circle-fill"></i> {{ __('SI test rejimida ishlayapti — Premium obunachilar uchun bonus, har vazifadan kuniga :count marta', ['count' => \App\Services\Ai\AiUsageLimiter::DAILY_LIMIT]) }}</span>
                    @else
                        <span class="ai-note"><i class="bi bi-bell-fill"></i> {{ __("SI ishga tushganda birinchilardan bo'lib foydalanasiz") }}</span>
                    @endif
                </div>

                @guest
                    @if ($aiLive && config('features.guest_ai_trial_enabled'))
                        @include('partials.guest-ai-trial')
                    @endif
                @endguest
            </div>

            <div class="col-lg-6 reveal zoom" style="--d:.2s;">
                <div class="ai-chat-wrap">
                <div class="ai-chat" id="aiChatDemo">
                    <div class="ai-chat-top">
                        <div class="ai-chat-bot">
                            <span class="ai-chat-avatar"><i class="bi bi-stars"></i></span>
                            <div>
                                <div class="ai-chat-name">DarsQil SI</div>
                                <div class="ai-chat-status"><span class="ai-online"></span> <span id="aiChatStatus">{{ __('onlayn') }}</span></div>
                            </div>
                        </div>
                        <div class="ai-tabs" role="tablist">
                            <button type="button" class="ai-tab is-active" data-ai-tab="teacher" role="tab">{{ __("O'qituvchi") }}</button>
                            <button type="button" class="ai-tab" data-ai-tab="student" role="tab">{{ __("O'quvchi") }}</button>
                        </div>
                    </div>
                    <div class="ai-chat-body" id="aiChatBody" aria-live="polite"></div>
                    <div class="ai-chat-input">
                        <span id="aiChatInput">{{ __('Xabar yozing...') }}</span>
                        <span class="ai-send"><i class="bi bi-send-fill"></i></span>
                    </div>
                    <div class="ai-demo-label">{{ $aiLive ? __('Namuna suhbat') : __('Namuna · tez orada') }}</div>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .ai-section { position: relative; overflow: hidden; overflow: clip; isolation: isolate; color: #fff; background: radial-gradient(900px 480px at 15% 0%, #241d5c 0%, var(--navy) 55%, var(--navy-deep) 100%); }
    .ai-section::before { content: ""; position: absolute; inset: 0; z-index: -1; background-image: radial-gradient(circle, rgba(255, 255, 255, .07) 1px, transparent 1px); background-size: 22px 22px; -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%); mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%); }
    .ai-aurora { position: absolute; z-index: -1; border-radius: 50%; filter: blur(70px); opacity: .55; pointer-events: none; animation: drift 16s ease-in-out infinite; }
    .ai-aurora.a1 { width: 420px; height: 420px; background: #7c5cff66; top: -140px; left: -100px; }
    .ai-aurora.a2 { width: 360px; height: 360px; background: #f2a93b55; bottom: -160px; right: -80px; animation-duration: 20s; animation-direction: reverse; }
    .ai-aurora.a3 { width: 240px; height: 240px; background: #12b88644; top: 35%; right: 35%; animation-duration: 24s; }

    .ai-eyebrow { display: inline-flex; align-items: center; gap: 10px; padding: 6px 14px 6px 6px; border-radius: 999px; background: rgba(124, 92, 255, .16); border: 1px solid rgba(124, 92, 255, .45); color: #c9bcff; font-weight: 700; font-size: .78rem; letter-spacing: .06em; text-transform: uppercase; margin-bottom: 18px; }
    .ai-spark { width: 26px; height: 26px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: #fff; background: linear-gradient(135deg, #7c5cff, #f2a93b); animation: ai-spin 6s linear infinite; }
    @keyframes ai-spin { to { transform: rotate(360deg); } }
    .ai-title { font-weight: 800; font-size: clamp(1.9rem, 4vw, 2.9rem); line-height: 1.15; margin-bottom: 16px; }
    .ai-gradient { background: linear-gradient(90deg, #a48bff, #f2a93b, #3ee0ae, #a48bff); background-size: 300% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: ai-shine 6s linear infinite; }
    @keyframes ai-shine { to { background-position: 300% center; } }
    .ai-lead { color: #c7cbe0; font-size: 1.05rem; margin-bottom: 26px; max-width: 540px; }

    .ai-card { height: 100%; padding: 18px; border-radius: 16px; background: rgba(255, 255, 255, .05); border: 1px solid rgba(255, 255, 255, .1); backdrop-filter: blur(6px); transition: transform .3s var(--ease), border-color .3s; }
    .ai-card:hover { transform: translateY(-4px); border-color: rgba(242, 169, 59, .5); }
    .ai-card-head { font-family: "Sora", sans-serif; font-weight: 700; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
    .ai-card-head i { color: var(--gold); }
    .ai-card ul { list-style: none; padding: 0; margin: 0; display: grid; gap: 8px; font-size: .88rem; color: #d5d9ee; }
    .ai-card li i { color: #a48bff; margin-right: 6px; }
    .ai-cta { box-shadow: 0 10px 30px -8px rgba(242, 169, 59, .6); }
    .ai-note { color: #aeb3c9; font-size: .85rem; }
    .ai-note i { color: var(--gold); }

    .ai-chat-wrap { position: relative; max-width: 500px; margin: 0 auto; isolation: isolate; }
    .ai-chat { position: relative; z-index: 1; border-radius: 22px; padding: 16px; background: rgba(13, 17, 40, .96); border: 1px solid rgba(255, 255, 255, .12); box-shadow: 0 30px 80px -20px rgba(0, 0, 0, .6), 0 0 0 1px rgba(124, 92, 255, .25); backdrop-filter: blur(10px); }
    .ai-chat-wrap::before { content: ""; position: absolute; inset: -2px; z-index: 0; border-radius: 24px; background: conic-gradient(from var(--ai-angle, 0deg), #7c5cff, #f2a93b, #12b886, #7c5cff); filter: blur(14px); opacity: .45; animation: ai-rotate 8s linear infinite; }
    @property --ai-angle { syntax: "<angle>"; initial-value: 0deg; inherits: false; }
    @keyframes ai-rotate { to { --ai-angle: 360deg; } }
    .ai-chat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; padding-bottom: 12px; border-bottom: 1px solid rgba(255, 255, 255, .08); }
    .ai-chat-bot { display: flex; align-items: center; gap: 10px; }
    .ai-chat-avatar { width: 38px; height: 38px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #7c5cff, #f2a93b); }
    .ai-chat-name { font-family: "Sora", sans-serif; font-weight: 700; font-size: .92rem; }
    .ai-chat-status { font-size: .72rem; color: #9aa1c4; display: flex; align-items: center; gap: 5px; }
    .ai-online { width: 7px; height: 7px; border-radius: 50%; background: #3ee0ae; box-shadow: 0 0 8px #3ee0ae; }
    .ai-tabs { display: flex; gap: 4px; padding: 3px; border-radius: 999px; background: rgba(255, 255, 255, .06); }
    .ai-tab { border: none; background: transparent; color: #aeb3c9; font-size: .76rem; font-weight: 700; padding: 5px 12px; border-radius: 999px; transition: .25s; }
    .ai-tab.is-active { background: var(--gold); color: var(--navy-deep); }
    .ai-chat-body { height: 300px; overflow: hidden; padding: 14px 2px; display: flex; flex-direction: column; gap: 10px; }
    .ai-msg { max-width: 86%; padding: 10px 14px; border-radius: 16px; font-size: .88rem; line-height: 1.5; animation: ai-pop .4s var(--ease) both; }
    @keyframes ai-pop { from { opacity: 0; transform: translateY(10px) scale(.97); } }
    .ai-msg.user { align-self: flex-end; background: var(--gold); color: var(--navy-deep); border-bottom-right-radius: 4px; font-weight: 600; }
    .ai-msg.bot { align-self: flex-start; background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .08); border-bottom-left-radius: 4px; color: #e8eaf6; }
    .ai-line { animation: ai-pop .35s var(--ease) both; }
    .ai-line + .ai-line { margin-top: 6px; }
    .ai-q { display: block; padding: 7px 10px; border-radius: 10px; background: rgba(255, 255, 255, .05); font-size: .82rem; }
    .ai-q b { color: #3ee0ae; }
    .ai-typing { display: inline-flex; gap: 4px; padding: 12px 14px; }
    .ai-typing span { width: 7px; height: 7px; border-radius: 50%; background: #a48bff; animation: ai-dot 1s infinite; }
    .ai-typing span:nth-child(2) { animation-delay: .15s; }
    .ai-typing span:nth-child(3) { animation-delay: .3s; }
    @keyframes ai-dot { 0%, 60%, 100% { transform: translateY(0); opacity: .5; } 30% { transform: translateY(-5px); opacity: 1; } }
    .ai-chat-input { display: flex; align-items: center; justify-content: space-between; padding: 10px 10px 10px 16px; border-radius: 14px; background: rgba(255, 255, 255, .06); color: #8b92b8; font-size: .86rem; }
    .ai-send { width: 32px; height: 32px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #7c5cff, #f2a93b); color: #fff; }
    .ai-demo-label { position: absolute; top: -12px; right: 18px; padding: 3px 10px; border-radius: 999px; background: #7c5cff; color: #fff; font-size: .68rem; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; }
    @media (max-width: 575px) { .ai-chat-body { height: 330px; } .ai-msg { max-width: 94%; } }
    @media (prefers-reduced-motion: reduce) { .ai-chat-wrap::before, .ai-spark, .ai-gradient, .ai-aurora { animation: none !important; } }
</style>

<script>
    (function () {
        const body = document.getElementById('aiChatBody');
        if (!body) return;

        const statusEl = document.getElementById('aiChatStatus');
        const inputEl = document.getElementById('aiChatInput');
        const tabs = document.querySelectorAll('[data-ai-tab]');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const scripts = {
            teacher: {
                ask: 'Fotosintez mavzusidan 3 ta test tuzib ber',
                intro: 'Tayyor! ✅ 3 ta savol, javoblari bilan:',
                lines: [
                    '1. Fotosintez qaysi organoidda boradi? <b>✓ Xloroplast</b>',
                    '2. Jarayonda qaysi gaz ajraladi? <b>✓ Kislorod</b>',
                    '3. Yorug\'lik energiyasini nima yutadi? <b>✓ Xlorofill</b>',
                ],
                outro: 'Testlarim bo\'limiga qo\'shaymi? 📚',
            },
            student: {
                ask: 'Nega 2x + 3 = 11 da javob 4 bo\'ladi?',
                intro: 'Keling, bosqichma-bosqich ko\'ramiz 👇',
                lines: [
                    '1. 3 ni o\'ng tomonga o\'tkazamiz: <b>2x = 11 − 3 = 8</b>',
                    '2. Ikkala tomonni 2 ga bo\'lamiz: <b>x = 8 ÷ 2</b>',
                    '3. Demak, javob: <b>x = 4 ✓</b>',
                ],
                outro: 'Shu mavzudan yana 3 ta mashq beraymi? 💪',
            },
        };

        let current = 'teacher';
        let timers = [];
        let loopTimer = null;

        const wait = (ms, fn) => timers.push(setTimeout(fn, reduceMotion ? 0 : ms));
        const clearTimers = () => { timers.forEach(clearTimeout); timers = []; clearTimeout(loopTimer); };

        function addMessage(cls, html) {
            const el = document.createElement('div');
            el.className = 'ai-msg ' + cls;
            el.innerHTML = html;
            body.appendChild(el);
            return el;
        }

        function play(name) {
            clearTimers();
            current = name;
            tabs.forEach((t) => t.classList.toggle('is-active', t.dataset.aiTab === name));
            body.innerHTML = '';
            const s = scripts[name];

            // Foydalanuvchi savolini "yozayotgandek" ko'rsatish.
            let i = 0;
            inputEl.textContent = '';
            const typeNext = () => {
                inputEl.textContent = s.ask.slice(0, ++i);
                if (i < s.ask.length) {
                    wait(38, typeNext);
                } else {
                    wait(350, () => {
                        inputEl.textContent = 'Xabar yozing...';
                        addMessage('user', s.ask);
                        statusEl.textContent = 'yozmoqda...';
                        const typing = addMessage('bot ai-typing', '<span></span><span></span><span></span>');
                        wait(1300, () => {
                            typing.remove();
                            statusEl.textContent = 'onlayn';
                            const reply = addMessage('bot', '<div class="ai-line">' + s.intro + '</div>');
                            s.lines.forEach((line, idx) => {
                                wait(500 * (idx + 1), () => {
                                    const l = document.createElement('div');
                                    l.className = 'ai-line';
                                    l.innerHTML = '<span class="ai-q">' + line + '</span>';
                                    reply.appendChild(l);
                                });
                            });
                            wait(500 * (s.lines.length + 1), () => {
                                addMessage('bot', s.outro);
                                if (!reduceMotion) {
                                    loopTimer = setTimeout(() => play(current === 'teacher' ? 'student' : 'teacher'), 4200);
                                }
                            });
                        });
                    });
                }
            };
            reduceMotion ? (i = s.ask.length - 1, typeNext()) : wait(500, typeNext);
        }

        tabs.forEach((tab) => tab.addEventListener('click', () => play(tab.dataset.aiTab)));

        // Bo'lim ko'rinishga kelgandagina animatsiya boshlanadi.
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                if (entries.some((e) => e.isIntersecting)) {
                    observer.disconnect();
                    play('teacher');
                }
            }, { threshold: 0.3 });
            observer.observe(body);
        } else {
            play('teacher');
        }
    })();
</script>
