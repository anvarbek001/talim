{{-- Shar portlatish: javoblar sharlarda pastdan yuqoriga uchadi, to'g'risini bosish kerak. --}}
<style>
    .sky {
        position: relative;
        height: 380px;
        border-radius: 18px;
        overflow: hidden;
        background: linear-gradient(180deg, #D0EBFF 0%, #E7F5FF 60%, #F8F9FA 100%);
        margin-top: 4px;
    }

    @media (prefers-color-scheme: dark) {
        .sky {
            background: linear-gradient(180deg, #1B2A41 0%, #16202F 100%);
        }
    }

    .balloon {
        position: absolute;
        bottom: -150px;
        width: 116px;
        height: 132px;
        border: none;
        background: none;
        padding: 0;
        cursor: pointer;
        animation: rise linear infinite;
    }

    .balloon .body {
        width: 116px;
        height: 116px;
        border-radius: 50% 50% 48% 48%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        color: #fff;
        font-weight: 700;
        font-size: .82rem;
        line-height: 1.25;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .25);
        box-shadow: inset -10px -12px 0 rgba(0, 0, 0, .12);
        word-break: break-word;
        overflow: hidden;
    }

    .balloon .string {
        width: 2px;
        height: 16px;
        margin: 0 auto;
        background: rgba(0, 0, 0, .25);
    }

    .balloon.popped {
        animation: none !important;
        pointer-events: none;
    }

    .balloon.popped .body {
        transform: scale(1.4);
        opacity: 0;
        transition: .3s;
    }

    .balloon.popped.is-bad .body {
        background: var(--coral) !important;
    }

    @keyframes rise {
        from {
            transform: translateY(0) rotate(-3deg);
        }

        50% {
            transform: translateY(-260px) rotate(3deg);
        }

        to {
            transform: translateY(-560px) rotate(-3deg);
        }
    }

    @media (max-width: 520px) {
        .balloon,
        .balloon .body {
            width: 96px;
        }

        .balloon .body {
            height: 96px;
            font-size: .74rem;
        }
    }
</style>
<script>
    window.GamePlayer = {
        start(items, api) {
            const LIMIT = 15;
            const COLORS = ['#F06595', '#845EF7', '#339AF0', '#20C997', '#FCC419', '#FF922B'];
            const questions = api.shuffle(items).slice(0, 30);
            let index = 0;
            api.setTotal(questions.length);

            function next() {
                if (index >= questions.length) {
                    return api.finish();
                }

                const q = questions[index];
                const options = api.shuffle([q.correct, q.wrong1, q.wrong2, q.wrong3].filter(Boolean));
                const lanes = api.shuffle([4, 28, 52, 76].slice(0, Math.max(options.length, 2)));

                api.stage.innerHTML = `
                    <div class="round-info"><span>Savol ${index + 1} / ${questions.length}</span><span>To'g'ri javobli sharni bosing</span></div>
                    <div id="timerBox"></div>
                    <div class="q-text" style="margin-bottom:12px;">${api.esc(q.question)}</div>
                    <div class="sky">${options.map((o, k) => `
                        <button class="balloon" data-k="${k}" style="left:${lanes[k % lanes.length]}%; animation-duration:${6 + Math.random() * 3}s; animation-delay:-${Math.random() * 4}s;">
                            <div class="body" style="background:${COLORS[(index + k) % COLORS.length]};">${api.esc(o)}</div>
                            <div class="string"></div>
                        </button>`).join('')}
                    </div>
                    <div class="feedback" id="feedback"></div>`;

                let answered = false;
                const timer = api.countdown(api.stage.querySelector('#timerBox'), LIMIT, () => answer(null, null));

                function answer(choice, balloon) {
                    if (answered) return;
                    answered = true;
                    timer.stop();

                    const feedback = api.stage.querySelector('#feedback');
                    if (choice === q.correct) {
                        balloon.classList.add('popped');
                        api.correct(10 + timer.left());
                        feedback.className = 'feedback is-ok';
                        feedback.textContent = "To'g'ri! +" + (10 + timer.left());
                    } else {
                        if (balloon) balloon.classList.add('popped', 'is-bad');
                        api.wrong(q.question, choice ?? 'Vaqt tugadi', q.correct);
                        feedback.className = 'feedback is-bad';
                        feedback.textContent = (choice === null ? 'Vaqt tugadi! ' : "Noto'g'ri. ") + "To'g'ri javob: " + q.correct;
                    }

                    api.stage.querySelectorAll('.balloon').forEach(b => b.style.pointerEvents = 'none');
                    api.timeout(() => {
                        index++;
                        next();
                    }, 1600);
                }

                api.stage.querySelectorAll('.balloon').forEach(b => b.addEventListener('click', () => answer(options[b.dataset.k], b)));
            }

            next();
        }
    };
</script>
