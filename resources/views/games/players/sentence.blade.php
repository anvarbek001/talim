{{-- Gap tuzish: aralash so'zlarni to'g'ri tartibda bosib, gapni yig'ing. --}}
<style>
    .st-answer {
        min-height: 64px;
        padding: 10px;
        border-radius: 14px;
        border: 2px dashed var(--line);
        background: var(--bg-soft);
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-content: center;
        gap: 7px;
        margin-bottom: 16px;
    }

    .st-answer.ok {
        border-style: solid;
    }

    .st-pool {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
    }

    .st-chip {
        padding: 10px 14px;
        border-radius: 11px;
        border: 1px solid var(--line);
        background: var(--card);
        color: var(--text);
        font-weight: 700;
        font-size: .95rem;
        cursor: pointer;
        box-shadow: 0 6px 14px -8px rgba(30, 25, 60, .3);
        transition: transform .15s;
    }

    .st-chip:hover {
        transform: translateY(-2px);
    }

    .st-answer .st-chip {
        background: var(--primary-soft);
        border-color: var(--primary);
        color: var(--primary);
        box-shadow: none;
    }

    .st-correct {
        margin-top: 10px;
        color: var(--mint);
        font-weight: 700;
    }
</style>
<script>
    window.GamePlayer = {
        start(items, api) {
            const sentences = api.shuffle(items).slice(0, 20);
            let index = 0;
            api.setTotal(sentences.length);

            function next() {
                if (index >= sentences.length) {
                    return api.finish();
                }

                const item = sentences[index];
                const words = item.sentence.trim().split(/\s+/);
                let order = api.shuffle(words.map((w, k) => k));
                for (let tries = 0; tries < 5 && order.every((v, k) => v === k); tries++) order = api.shuffle(order);
                let picked = [];
                let done = false;

                api.stage.innerHTML = `
                    <div class="round-info"><span>Gap ${index + 1} / ${sentences.length}</span><span>${words.length} ta so'z</span></div>
                    ${item.hint ? `<div class="hint-box"><i class="bi bi-lightbulb-fill"></i> ${api.esc(item.hint)}</div>` : ''}
                    <div class="st-answer" id="stAnswer"></div>
                    <div class="st-pool" id="stPool"></div>
                    <div class="feedback" id="feedback"></div>
                    <div class="actions">
                        <button class="btn-game" id="stClear"><i class="bi bi-eraser"></i> Tozalash</button>
                        <button class="btn-game" id="stSkip"><i class="bi bi-skip-forward"></i> O'tkazish</button>
                    </div>`;

                function render() {
                    api.stage.querySelector('#stAnswer').innerHTML = picked.map((k, pos) =>
                        `<button class="st-chip" data-pos="${pos}">${api.esc(words[k])}</button>`).join('');
                    api.stage.querySelector('#stPool').innerHTML = order.filter(k => !picked.includes(k)).map(k =>
                        `<button class="st-chip" data-k="${k}">${api.esc(words[k])}</button>`).join('');

                    api.stage.querySelectorAll('#stPool .st-chip').forEach(b => b.addEventListener('click', () => {
                        if (done) return;
                        picked.push(Number(b.dataset.k));
                        render();
                        if (picked.length === words.length) check();
                    }));
                    api.stage.querySelectorAll('#stAnswer .st-chip').forEach(b => b.addEventListener('click', () => {
                        if (done) return;
                        picked.splice(Number(b.dataset.pos), 1);
                        render();
                    }));
                }

                function finishSentence(isRight, answerText) {
                    done = true;
                    const box = api.stage.querySelector('#stAnswer');
                    const feedback = api.stage.querySelector('#feedback');
                    if (isRight) {
                        box.classList.add('ok');
                        api.correct(10);
                        feedback.className = 'feedback is-ok';
                        feedback.textContent = "To'g'ri!";
                    } else {
                        box.classList.add('bad', 'shake');
                        api.wrong(item.hint || "Gap tuzish", answerText, item.sentence);
                        feedback.className = 'feedback is-bad';
                        feedback.innerHTML = "Noto'g'ri. <div class=\"st-correct\">" + api.esc(item.sentence) + '</div>';
                    }
                    api.timeout(() => { index++; next(); }, isRight ? 1100 : 2300);
                }

                function check() {
                    const answerText = picked.map(k => words[k]).join(' ');
                    finishSentence(api.normalize(answerText) === api.normalize(words.join(' ')), answerText);
                }

                api.stage.querySelector('#stClear').addEventListener('click', () => {
                    if (done) return;
                    picked = [];
                    render();
                });
                api.stage.querySelector('#stSkip').addEventListener('click', () => {
                    if (!done) finishSentence(false, null);
                });

                render();
            }

            next();
        }
    };
</script>
