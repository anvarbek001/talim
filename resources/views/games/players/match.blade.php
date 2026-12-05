{{-- Juftlikni top: chapdan atamani, o'ngdan uning ta'rifini tanlang. 5 tadan juftlik bir raundda. --}}
<style>
    .match-board {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        text-align: left;
    }

    .match-col {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .match-card {
        min-height: 56px;
        padding: 11px 13px;
        border-radius: 13px;
        border: 1.5px solid var(--line);
        background: var(--bg-soft);
        color: var(--text);
        font-size: .88rem;
        font-weight: 600;
        line-height: 1.35;
        text-align: left;
        cursor: pointer;
        transition: .18s;
        word-break: break-word;
    }

    .match-card.is-term {
        font-family: 'Sora', sans-serif;
        font-weight: 700;
    }

    .match-card.selected {
        border-color: var(--primary);
        background: var(--primary-soft);
        color: var(--primary);
    }

    .match-card.done {
        opacity: .55;
        cursor: default;
    }
</style>
<script>
    window.GamePlayer = {
        start(items, api) {
            const ROUND = 5;
            const pairs = api.shuffle(items).slice(0, 30).map((p, id) => ({ ...p, id }));
            const rounds = [];
            for (let i = 0; i < pairs.length; i += ROUND) rounds.push(pairs.slice(i, i + ROUND));
            // Oxirgi raundda bitta juftlik qolib ketmasin.
            if (rounds.length > 1 && rounds[rounds.length - 1].length < 2) rounds[rounds.length - 2].push(...rounds.pop());

            let roundIndex = 0;
            api.setTotal(pairs.length);

            function playRound() {
                if (roundIndex >= rounds.length) {
                    return api.finish();
                }

                const round = rounds[roundIndex];
                const terms = api.shuffle(round);
                const defs = api.shuffle(round);
                const missed = new Set();
                let selected = null;
                let matched = 0;

                api.stage.innerHTML = `
                    <div class="round-info"><span>Raund ${roundIndex + 1} / ${rounds.length}</span><span>Atamani, keyin ta'rifini bosing</span></div>
                    <div class="match-board">
                        <div class="match-col">${terms.map(p => `<button class="match-card is-term" data-id="${p.id}">${api.esc(p.term)}</button>`).join('')}</div>
                        <div class="match-col">${defs.map(p => `<button class="match-card is-def" data-id="${p.id}">${api.esc(p.definition)}</button>`).join('')}</div>
                    </div>
                    <div class="feedback" id="feedback"></div>`;

                const feedback = api.stage.querySelector('#feedback');

                api.stage.querySelectorAll('.is-term').forEach(card => card.addEventListener('click', () => {
                    if (card.classList.contains('done')) return;
                    api.stage.querySelectorAll('.is-term').forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');
                    selected = card;
                }));

                api.stage.querySelectorAll('.is-def').forEach(card => card.addEventListener('click', () => {
                    if (card.classList.contains('done')) return;
                    if (!selected) {
                        feedback.className = 'feedback is-bad';
                        feedback.textContent = 'Avval chap tomondan atamani tanlang';
                        return;
                    }

                    const termId = Number(selected.dataset.id);
                    const pair = round.find(p => p.id === termId);

                    if (termId === Number(card.dataset.id)) {
                        [selected, card].forEach(c => {
                            c.classList.remove('selected');
                            c.classList.add('ok', 'done');
                            c.disabled = true;
                        });
                        if (!missed.has(termId)) api.correct(10);
                        feedback.className = 'feedback is-ok';
                        feedback.textContent = "To'g'ri!";
                        selected = null;
                        matched++;

                        if (matched === round.length) {
                            api.timeout(() => {
                                roundIndex++;
                                playRound();
                            }, 900);
                        }
                    } else {
                        if (!missed.has(termId)) {
                            missed.add(termId);
                            api.wrong(pair.term, card.textContent, pair.definition);
                        }
                        api.addScore(-2);
                        const wrongCard = card;
                        const termCard = selected;
                        [termCard, wrongCard].forEach(c => c.classList.add('bad', 'shake'));
                        feedback.className = 'feedback is-bad';
                        feedback.textContent = "Mos emas, qayta urinib ko'ring";
                        api.timeout(() => [termCard, wrongCard].forEach(c => c.classList.remove('bad', 'shake')), 600);
                    }
                }));
            }

            playRound();
        }
    };
</script>
