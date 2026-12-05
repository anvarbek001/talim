{{-- Omad g'ildiragi: g'ildirakni aylantiring, tushgan savolga javob yozing. Har bir savol bir marta chiqadi. --}}
<style>
    .wh-wrap {
        position: relative;
        width: min(320px, 82vw);
        aspect-ratio: 1;
        margin: 6px auto 18px;
    }

    .wh-pointer {
        position: absolute;
        top: -6px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2;
        width: 0;
        height: 0;
        border-left: 14px solid transparent;
        border-right: 14px solid transparent;
        border-top: 26px solid var(--text);
        filter: drop-shadow(0 3px 3px rgba(0, 0, 0, .25));
    }

    .wh-wheel {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 6px solid var(--card);
        box-shadow: 0 0 0 2px var(--line), 0 18px 36px -16px rgba(0, 0, 0, .45);
        transition: transform 4.2s cubic-bezier(.17, .67, .16, 1);
    }

    .wh-label {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 50%;
        height: 0;
        transform-origin: 0 0;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 14px;
        font-family: 'Sora', sans-serif;
        font-weight: 800;
        font-size: 1rem;
        color: #fff;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .35);
    }

    .wh-label.used {
        opacity: .35;
    }

    .wh-center {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
        width: 62px;
        height: 62px;
        border-radius: 50%;
        border: 4px solid var(--card);
        background: var(--text);
        color: var(--card);
        font-weight: 800;
        font-size: .78rem;
        cursor: pointer;
    }

    .wh-question {
        background: var(--bg-soft);
        border-radius: 16px;
        padding: 18px 16px;
        margin-top: 6px;
        animation: pop .3s ease;
    }

    @keyframes pop {
        from {
            transform: scale(.9);
            opacity: 0;
        }
    }
</style>
<script>
    window.GamePlayer = {
        start(items, api) {
            const COLORS = ['#F03E3E', '#F08C00', '#2F9E44', '#1C7ED6', '#7048E8', '#D6336C', '#0C8599', '#E8590C'];
            const questions = api.shuffle(items).slice(0, 12);
            const n = questions.length;
            const seg = 360 / n;
            const used = new Set();
            let rotation = 0;
            let spinning = false;
            api.setTotal(n);

            const gradient = questions.map((_, k) => `${COLORS[k % COLORS.length]} ${k * seg}deg ${(k + 1) * seg}deg`).join(', ');

            api.stage.innerHTML = `
                <div class="round-info"><span id="whProgress">0 / ${n} savol</span><span>Markazni bosing</span></div>
                <div class="wh-wrap">
                    <div class="wh-pointer"></div>
                    <div class="wh-wheel" id="whWheel" style="background: conic-gradient(${gradient});">
                        ${questions.map((_, k) => `<div class="wh-label" data-k="${k}" style="transform: rotate(${(k + .5) * seg - 90}deg);"><span style="display:inline-block; transform: rotate(90deg);">${k + 1}</span></div>`).join('')}
                    </div>
                    <button class="wh-center" id="whSpin">AYLANTIR</button>
                </div>
                <div id="whQuestion"></div>`;

            const wheel = api.stage.querySelector('#whWheel');
            const box = api.stage.querySelector('#whQuestion');

            function spin() {
                if (spinning || used.size >= n) return;
                spinning = true;
                box.innerHTML = '';

                const left = questions.map((_, k) => k).filter(k => !used.has(k));
                const target = left[Math.floor(Math.random() * left.length)];
                // Tanlangan bo'lak markazi yuqoridagi ko'rsatkich ostiga to'g'ri kelsin.
                const wanted = 360 - (target + .5) * seg + (Math.random() - .5) * seg * .6;
                const current = ((rotation % 360) + 360) % 360;
                rotation += 360 * 5 + ((wanted - current + 360) % 360);
                wheel.style.transform = `rotate(${rotation}deg)`;

                api.timeout(() => ask(target), 4300);
            }

            function ask(k) {
                const q = questions[k];
                box.innerHTML = `
                    <div class="wh-question">
                        <div class="round-info" style="margin-bottom:8px;"><span>${k + 1}-savol</span><span>40 soniya</span></div>
                        <div id="timerBox"></div>
                        <div class="q-text" style="margin-bottom:16px;">${api.esc(q.question)}</div>
                        <input class="answer-input" id="whInput" placeholder="Javobingiz" autocomplete="off">
                        <div style="display:flex; gap:8px; justify-content:center; flex-wrap:wrap;">
                            <button class="btn-game primary" id="whCheck"><i class="bi bi-check-lg"></i> Javob berish</button>
                            <button class="btn-game" id="whSkip">Bilmayman</button>
                        </div>
                        <div class="feedback" id="feedback"></div>
                    </div>`;

                let answered = false;
                const timer = api.countdown(box.querySelector('#timerBox'), 40, () => answer(null));
                const input = box.querySelector('#whInput');
                input.focus();

                function answer(value) {
                    if (answered) return;
                    answered = true;
                    timer.stop();
                    used.add(k);
                    api.stage.querySelector(`.wh-label[data-k="${k}"]`).classList.add('used');
                    api.stage.querySelector('#whProgress').textContent = used.size + ' / ' + n + ' savol';
                    box.querySelectorAll('button, input').forEach(x => x.disabled = true);

                    const feedback = box.querySelector('#feedback');
                    if (value !== null && api.normalize(value) === api.normalize(q.answer)) {
                        api.correct(10 + Math.floor(timer.left() / 4));
                        feedback.className = 'feedback is-ok';
                        feedback.textContent = "To'g'ri!";
                    } else {
                        api.wrong(q.question, value, q.answer);
                        feedback.className = 'feedback is-bad';
                        feedback.textContent = "To'g'ri javob: " + q.answer;
                    }

                    spinning = false;
                    if (used.size >= n) {
                        api.timeout(() => api.finish(), 1800);
                    }
                }

                box.querySelector('#whCheck').addEventListener('click', () => input.value.trim() && answer(input.value.trim()));
                box.querySelector('#whSkip').addEventListener('click', () => answer(null));
                input.addEventListener('keydown', e => e.key === 'Enter' && input.value.trim() && answer(input.value.trim()));
            }

            api.stage.querySelector('#whSpin').addEventListener('click', spin);
        }
    };
</script>
