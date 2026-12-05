{{-- Bo'sh joyni to'ldiring: ___ o'rniga to'g'ri so'zni tanlang (variantlar boshqa gaplarning javoblaridan olinadi). --}}
<style>
    .fb-sentence {
        font-size: 1.15rem;
        line-height: 1.7;
        font-weight: 600;
        margin: 8px 0 22px;
        word-break: break-word;
    }

    .fb-blank {
        display: inline-block;
        min-width: 90px;
        padding: 0 10px;
        border-bottom: 3px dashed var(--primary);
        color: var(--primary);
        font-weight: 800;
    }

    .fb-blank.is-ok {
        border-bottom-style: solid;
        border-color: var(--mint);
        color: var(--mint);
    }

    .fb-blank.is-bad {
        border-bottom-style: solid;
        border-color: var(--coral);
        color: var(--coral);
    }
</style>
<script>
    window.GamePlayer = {
        start(items, api) {
            const LIMIT = 25;
            const questions = api.shuffle(items).slice(0, 30);
            const pool = [...new Set(items.map(i => String(i.answer).trim()))];
            let index = 0;
            api.setTotal(questions.length);

            function next() {
                if (index >= questions.length) {
                    return api.finish();
                }

                const q = questions[index];
                const others = api.shuffle(pool.filter(a => api.normalize(a) !== api.normalize(q.answer))).slice(0, 3);
                const useOptions = others.length >= 1;
                const options = api.shuffle([q.answer, ...others]);
                const sentenceHtml = api.esc(q.sentence).replace(/_{3,}/, '<span class="fb-blank" id="fbBlank">?</span>');

                api.stage.innerHTML = `
                    <div class="round-info"><span>Gap ${index + 1} / ${questions.length}</span><span>Tushib qolgan so'zni toping</span></div>
                    <div id="timerBox"></div>
                    <div class="fb-sentence">${sentenceHtml}</div>
                    ${useOptions
                        ? `<div class="opt-grid">${options.map((o, k) => `<button class="opt" data-k="${k}">${api.esc(o)}</button>`).join('')}</div>`
                        : `<input class="answer-input" id="fbInput" placeholder="Javobni yozing" autocomplete="off"><div><button class="btn-game primary" id="fbCheck">Tekshirish</button></div>`}
                    <div class="feedback" id="feedback"></div>`;

                let answered = false;
                const timer = api.countdown(api.stage.querySelector('#timerBox'), LIMIT, () => answer(null, null));

                function answer(choice, button) {
                    if (answered) return;
                    answered = true;
                    timer.stop();

                    const blank = api.stage.querySelector('#fbBlank');
                    const feedback = api.stage.querySelector('#feedback');
                    const isRight = choice !== null && api.normalize(choice) === api.normalize(q.answer);
                    api.stage.querySelectorAll('.opt').forEach(b => {
                        b.disabled = true;
                        if (options[b.dataset.k] === q.answer) b.classList.add('ok');
                    });

                    if (blank) {
                        blank.textContent = q.answer;
                        blank.classList.add(isRight ? 'is-ok' : 'is-bad');
                    }

                    if (isRight) {
                        api.correct(10 + Math.floor(timer.left() / 2));
                        feedback.className = 'feedback is-ok';
                        feedback.textContent = "To'g'ri!";
                    } else {
                        if (button) button.classList.add('bad');
                        api.wrong(q.sentence, choice ?? 'Vaqt tugadi', q.answer);
                        feedback.className = 'feedback is-bad';
                        feedback.textContent = choice === null ? 'Vaqt tugadi!' : "Noto'g'ri";
                    }

                    api.timeout(() => { index++; next(); }, 1500);
                }

                if (useOptions) {
                    api.stage.querySelectorAll('.opt').forEach(b => b.addEventListener('click', () => answer(options[b.dataset.k], b)));
                } else {
                    const input = api.stage.querySelector('#fbInput');
                    const submit = () => input.value.trim() && answer(input.value.trim(), null);
                    api.stage.querySelector('#fbCheck').addEventListener('click', submit);
                    input.addEventListener('keydown', e => e.key === 'Enter' && submit());
                    input.focus();
                }
            }

            next();
        }
    };
</script>
