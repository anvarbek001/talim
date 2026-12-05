{{-- Guruhlarga ajrating: har bir so'zni to'g'ri guruh tugmasiga joylang (2–4 guruh). --}}
<style>
    .so-item {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 200px;
        max-width: 100%;
        min-height: 74px;
        padding: 16px 24px;
        border-radius: 18px;
        background: var(--game-gradient);
        color: #fff;
        font-family: 'Sora', sans-serif;
        font-weight: 800;
        font-size: 1.25rem;
        box-shadow: 0 14px 28px -14px rgba(0, 0, 0, .45);
        margin: 4px 0 24px;
        word-break: break-word;
        animation: pop .3s ease;
    }

    @keyframes pop {
        from {
            transform: scale(.85);
            opacity: 0;
        }
    }

    .so-buckets {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .so-bucket {
        min-height: 84px;
        padding: 12px;
        border-radius: 16px;
        border: 2px solid var(--line);
        background: var(--bg-soft);
        color: var(--text);
        font-weight: 800;
        font-size: .95rem;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: .18s;
    }

    .so-bucket:hover:not(:disabled) {
        border-color: var(--primary);
    }

    .so-count {
        font-size: .72rem;
        font-weight: 700;
        color: var(--muted);
    }
</style>
<script>
    window.GamePlayer = {
        start(items, api) {
            const categories = [];
            items.forEach(i => {
                if (!categories.some(c => api.normalize(c) === api.normalize(i.category))) categories.push(String(i.category).trim());
            });

            if (categories.length < 2) {
                api.stage.innerHTML = `<div class="screen"><h2>O'yin hali tayyor emas</h2><p>Kamida 2 ta turli guruh kerak.</p></div>`;
                return;
            }

            const queue = api.shuffle(items).slice(0, 40);
            const counts = categories.map(() => 0);
            let index = 0;
            let busy = false;
            api.setTotal(queue.length);

            api.stage.innerHTML = `
                <div class="round-info"><span id="soProgress"></span><span>Qaysi guruhga tegishli?</span></div>
                <div id="soItemBox"></div>
                <div class="so-buckets">${categories.map((c, k) => `
                    <button class="so-bucket" data-k="${k}">${api.esc(c)}<span class="so-count" id="soCount${k}">0 ta</span></button>`).join('')}
                </div>
                <div class="feedback" id="feedback"></div>`;

            function show() {
                if (index >= queue.length) {
                    return api.finish();
                }
                api.stage.querySelector('#soProgress').textContent = (index + 1) + ' / ' + queue.length;
                api.stage.querySelector('#soItemBox').innerHTML = `<div class="so-item">${api.esc(queue[index].item)}</div>`;
                busy = false;
            }

            api.stage.querySelectorAll('.so-bucket').forEach(b => b.addEventListener('click', () => {
                if (busy) return;
                busy = true;

                const item = queue[index];
                const chosen = categories[b.dataset.k];
                const rightIndex = categories.findIndex(c => api.normalize(c) === api.normalize(item.category));
                const right = api.stage.querySelector(`.so-bucket[data-k="${rightIndex}"]`);
                const feedback = api.stage.querySelector('#feedback');

                if (Number(b.dataset.k) === rightIndex) {
                    api.correct(10);
                    feedback.className = 'feedback is-ok';
                    feedback.textContent = "To'g'ri!";
                } else {
                    b.classList.add('bad', 'shake');
                    api.wrong(item.item, chosen, categories[rightIndex]);
                    feedback.className = 'feedback is-bad';
                    feedback.textContent = "Noto'g'ri — bu «" + categories[rightIndex] + "» guruhiga tegishli";
                }

                counts[rightIndex]++;
                api.stage.querySelector('#soCount' + rightIndex).textContent = counts[rightIndex] + ' ta';
                right.classList.add('ok');

                api.timeout(() => {
                    api.stage.querySelectorAll('.so-bucket').forEach(x => x.classList.remove('ok', 'bad', 'shake'));
                    feedback.textContent = '';
                    index++;
                    show();
                }, 1000);
            }));

            show();
        }
    };
</script>
