{{-- Xotira o'yini: kartalarni ochib, juftliklarni toping (ko'pi bilan 8 juftlik). --}}
<style>
    .mem-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        perspective: 900px;
    }

    .mem-card {
        position: relative;
        aspect-ratio: 3 / 4;
        border: none;
        padding: 0;
        background: none;
        cursor: pointer;
        transform-style: preserve-3d;
        transition: transform .45s;
    }

    .mem-card.open,
    .mem-card.done {
        transform: rotateY(180deg);
    }

    .mem-face {
        position: absolute;
        inset: 0;
        border-radius: 14px;
        backface-visibility: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        font-weight: 700;
        font-size: .82rem;
        line-height: 1.25;
        word-break: break-word;
        overflow: hidden;
    }

    .mem-front {
        background: var(--game-gradient);
        color: rgba(255, 255, 255, .9);
        font-size: 1.6rem;
        box-shadow: 0 8px 18px -10px rgba(0, 0, 0, .4);
    }

    .mem-back {
        transform: rotateY(180deg);
        background: var(--card);
        border: 1.5px solid var(--primary);
        color: var(--text);
    }

    .mem-card.done .mem-back {
        border-color: var(--mint);
        background: var(--mint-soft);
        color: var(--mint);
    }

    @media (max-width: 420px) {
        .mem-grid {
            gap: 7px;
        }

        .mem-face {
            font-size: .72rem;
            padding: 5px;
        }
    }
</style>
<script>
    window.GamePlayer = {
        start(items, api) {
            const pairs = api.shuffle(items).slice(0, 8);
            const cards = api.shuffle(pairs.flatMap((p, id) => [{ id, text: p.term }, { id, text: p.pair }]));
            let open = [];
            let moves = 0;
            let found = 0;
            let busy = false;
            api.setTotal(pairs.length);

            api.stage.innerHTML = `
                <div class="round-info"><span id="movesInfo">Urinishlar: 0</span><span id="foundInfo">Topildi: 0 / ${pairs.length}</span></div>
                <div class="mem-grid">${cards.map((c, k) => `
                    <button class="mem-card" data-k="${k}">
                        <div class="mem-face mem-front"><i class="bi bi-question-lg"></i></div>
                        <div class="mem-face mem-back">${api.esc(c.text)}</div>
                    </button>`).join('')}
                </div>`;

            const update = () => {
                api.stage.querySelector('#movesInfo').textContent = 'Urinishlar: ' + moves;
                api.stage.querySelector('#foundInfo').textContent = 'Topildi: ' + found + ' / ' + pairs.length;
            };

            api.stage.querySelectorAll('.mem-card').forEach(el => el.addEventListener('click', () => {
                if (busy || el.classList.contains('open') || el.classList.contains('done')) return;
                el.classList.add('open');
                open.push(el);
                if (open.length < 2) return;

                moves++;
                const [a, b] = open;
                open = [];

                if (cards[a.dataset.k].id === cards[b.dataset.k].id) {
                    a.classList.add('done');
                    b.classList.add('done');
                    found++;
                    // Kam urinishda topilsa, ko'proq ball.
                    api.correct(Math.max(5, 20 - Math.max(0, moves - found) * 2));
                    update();
                    if (found === pairs.length) api.timeout(() => api.finish(), 900);
                } else {
                    busy = true;
                    update();
                    api.timeout(() => {
                        a.classList.remove('open');
                        b.classList.remove('open');
                        busy = false;
                    }, 900);
                }
            }));
        }
    };
</script>
