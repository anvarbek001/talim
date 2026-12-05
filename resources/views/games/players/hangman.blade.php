{{-- So'zni toping: maslahat bo'yicha so'zni harfma-harf toping, har so'zga 6 ta jon. --}}
<style>
    .hm-lives {
        display: flex;
        justify-content: center;
        gap: 4px;
        color: var(--coral);
        font-size: 1.15rem;
        margin-bottom: 14px;
    }

    .hm-lives .lost {
        color: var(--line);
    }

    .hm-word {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 7px;
        margin-bottom: 22px;
    }

    .hm-slot {
        width: 40px;
        height: 48px;
        border-bottom: 3px solid var(--primary);
        font-family: 'Sora', sans-serif;
        font-weight: 800;
        font-size: 1.4rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hm-slot.revealed-miss {
        color: var(--coral);
        border-color: var(--coral);
    }

    .hm-keys {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
    }

    .hm-key {
        width: 40px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid var(--line);
        background: var(--bg-soft);
        color: var(--text);
        font-family: 'Sora', sans-serif;
        font-weight: 700;
        cursor: pointer;
    }

    .hm-key:disabled {
        cursor: default;
    }

    @media (max-width: 420px) {
        .hm-slot {
            width: 30px;
            height: 40px;
            font-size: 1.1rem;
        }

        .hm-key {
            width: 34px;
            height: 40px;
        }
    }
</style>
<script>
    window.GamePlayer = {
        start(items, api) {
            const LIVES = 6;
            const words = api.shuffle(items).slice(0, 15).map(i => ({ word: String(i.word).toUpperCase(), hint: i.hint || '' }));
            const all = words.map(w => w.word).join('');
            let keys = [];
            if (/[A-Z]/.test(all)) keys.push(...'ABCDEFGHIJKLMNOPQRSTUVWXYZ');
            if (/[А-ЯЁЎҚҒҲ]/.test(all)) keys.push(...'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЪЬЭЮЯЎҚҒҲ');
            keys = [...new Set([...keys, ...all])];

            let index = 0;
            api.setTotal(words.length);

            function next() {
                if (index >= words.length) {
                    return api.finish();
                }

                const { word, hint } = words[index];
                const letters = [...word];
                const guessed = new Set();
                let lives = LIVES;
                let over = false;

                api.stage.innerHTML = `
                    <div class="round-info"><span>So'z ${index + 1} / ${words.length}</span><span>${letters.length} ta harf</span></div>
                    ${hint ? `<div class="hint-box"><i class="bi bi-lightbulb-fill"></i> ${api.esc(hint)}</div>` : ''}
                    <div class="hm-lives" id="hmLives"></div>
                    <div class="hm-word" id="hmWord"></div>
                    <div class="hm-keys">${keys.map(k => `<button class="hm-key" data-key="${api.esc(k)}">${api.esc(k)}</button>`).join('')}</div>
                    <div class="feedback" id="feedback"></div>`;

                function render(revealAll = false) {
                    api.stage.querySelector('#hmLives').innerHTML = Array.from({ length: LIVES }, (_, k) =>
                        `<i class="bi bi-heart-fill ${k < lives ? '' : 'lost'}"></i>`).join('');
                    api.stage.querySelector('#hmWord').innerHTML = letters.map(ch => {
                        const shown = guessed.has(ch);
                        return `<div class="hm-slot ${!shown && revealAll ? 'revealed-miss' : ''}">${shown || revealAll ? api.esc(ch) : ''}</div>`;
                    }).join('');
                }

                function guess(ch) {
                    if (over || guessed.has(ch)) return;
                    const btn = api.stage.querySelector(`.hm-key[data-key="${CSS.escape(ch)}"]`);
                    guessed.add(ch);
                    if (btn) btn.disabled = true;

                    if (letters.includes(ch)) {
                        btn?.classList.add('ok');
                    } else {
                        btn?.classList.add('bad');
                        lives--;
                    }
                    render();

                    const feedback = api.stage.querySelector('#feedback');
                    if (letters.every(l => guessed.has(l))) {
                        over = true;
                        api.correct(10 + lives * 2);
                        feedback.className = 'feedback is-ok';
                        feedback.textContent = 'Topdingiz! +' + (10 + lives * 2);
                        api.timeout(() => { index++; next(); }, 1300);
                    } else if (lives <= 0) {
                        over = true;
                        render(true);
                        api.wrong(hint || "So'zni toping", letters.map(l => guessed.has(l) ? l : '_').join(''), word);
                        feedback.className = 'feedback is-bad';
                        feedback.textContent = "Jonlar tugadi. So'z: " + word;
                        api.timeout(() => { index++; next(); }, 1900);
                    }
                }

                api.stage.querySelectorAll('.hm-key').forEach(b => b.addEventListener('click', () => guess(b.dataset.key)));
                render();
                window.onkeydown = e => {
                    const ch = (e.key || '').toUpperCase();
                    if (ch.length === 1 && keys.includes(ch)) guess(ch);
                };
            }

            next();
        }
    };
</script>
