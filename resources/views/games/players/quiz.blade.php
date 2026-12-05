{{-- Viktorina: har bir savolga 20 soniya, 2–4 variant. --}}
<script>
    window.GamePlayer = {
        start(items, api) {
            const LIMIT = 20;
            const questions = api.shuffle(items).slice(0, 40);
            let index = 0;
            api.setTotal(questions.length);

            function next() {
                if (index >= questions.length) {
                    return api.finish();
                }

                const q = questions[index];
                const options = api.shuffle([q.correct, q.wrong1, q.wrong2, q.wrong3].filter(Boolean));

                api.stage.innerHTML = `
                    <div class="round-info"><span>Savol ${index + 1} / ${questions.length}</span><span id="secLeft">${LIMIT} s</span></div>
                    <div id="timerBox"></div>
                    <div class="q-text">${api.esc(q.question)}</div>
                    <div class="opt-grid">${options.map((o, k) => `<button class="opt" data-k="${k}">${api.esc(o)}</button>`).join('')}</div>
                    <div class="feedback" id="feedback"></div>`;

                let answered = false;
                const timer = api.countdown(api.stage.querySelector('#timerBox'), LIMIT, () => answer(null, null));
                const secTicker = api.interval(() => {
                    const s = api.stage.querySelector('#secLeft');
                    if (s) s.textContent = timer.left() + ' s';
                }, 1000);

                function answer(choice, button) {
                    if (answered) return;
                    answered = true;
                    timer.stop();
                    clearInterval(secTicker);

                    const buttons = api.stage.querySelectorAll('.opt');
                    buttons.forEach(b => {
                        b.disabled = true;
                        if (options[b.dataset.k] === q.correct) b.classList.add('ok');
                    });

                    const feedback = api.stage.querySelector('#feedback');
                    if (choice === q.correct) {
                        api.correct(10 + timer.left());
                        feedback.className = 'feedback is-ok';
                        feedback.textContent = "To'g'ri! +" + (10 + timer.left());
                    } else {
                        if (button) button.classList.add('bad');
                        api.wrong(q.question, choice ?? 'Vaqt tugadi', q.correct);
                        feedback.className = 'feedback is-bad';
                        feedback.textContent = choice === null ? 'Vaqt tugadi!' : "Noto'g'ri";
                    }

                    api.timeout(() => {
                        index++;
                        next();
                    }, 1300);
                }

                api.stage.querySelectorAll('.opt').forEach(b => b.addEventListener('click', () => answer(options[b.dataset.k], b)));
            }

            next();
        }
    };
</script>
