{{-- So'z qidiruv: harflar to'rida yashiringan so'zlar. So'zning birinchi va oxirgi harfini bosish kerak. --}}
<style>
    .ws-grid {
        display: grid;
        gap: 3px;
        margin: 0 auto;
        max-width: 520px;
        user-select: none;
    }

    .ws-cell {
        aspect-ratio: 1;
        border: none;
        border-radius: 7px;
        background: var(--bg-soft);
        color: var(--text);
        font-family: 'Sora', sans-serif;
        font-weight: 700;
        font-size: clamp(.7rem, 2.6vw, 1rem);
        padding: 0;
        cursor: pointer;
        transition: background .15s;
    }

    .ws-cell.start {
        background: var(--primary);
        color: #fff;
    }

    .ws-cell.found {
        background: var(--mint-soft);
        color: var(--mint);
    }

    .ws-cell.flash {
        background: var(--coral-soft);
        color: var(--coral);
    }

    .ws-words {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin: 16px 0 0;
    }

    .ws-word {
        padding: 5px 11px;
        border-radius: 20px;
        background: var(--bg-soft);
        font-weight: 700;
        font-size: .78rem;
        letter-spacing: .04em;
    }

    .ws-word.found {
        background: var(--mint-soft);
        color: var(--mint);
        text-decoration: line-through;
    }
</style>
<script>
    window.GamePlayer = {
        start(items, api) {
            const words = api.shuffle(items).slice(0, 8).map(i => ({ word: String(i.word).toUpperCase(), hint: i.hint || '' }));
            const longest = Math.max(...words.map(w => [...w.word].length));
            const size = Math.min(14, Math.max(10, longest + 2));
            const grid = Array.from({ length: size }, () => Array(size).fill(null));
            const dirs = [[0, 1], [1, 0], [1, 1], [-1, 1]];
            const placed = [];

            for (const w of words) {
                const letters = [...w.word];
                for (let attempt = 0; attempt < 300; attempt++) {
                    const [dr, dc] = dirs[Math.floor(Math.random() * dirs.length)];
                    const r = Math.floor(Math.random() * size);
                    const c = Math.floor(Math.random() * size);
                    const endR = r + dr * (letters.length - 1);
                    const endC = c + dc * (letters.length - 1);
                    if (endR < 0 || endR >= size || endC >= size) continue;
                    const fits = letters.every((ch, k) => [null, ch].includes(grid[r + dr * k][c + dc * k]));
                    if (!fits) continue;
                    letters.forEach((ch, k) => grid[r + dr * k][c + dc * k] = ch);
                    placed.push({ ...w, found: false });
                    break;
                }
            }

            const isLatin = placed.every(w => /^[A-Z]+$/.test(w.word));
            const filler = isLatin ? [...'ABDEFGHIJKLMNOPQRSTUVXYZ'] : [...new Set(placed.flatMap(w => [...w.word]))];
            for (let r = 0; r < size; r++)
                for (let c = 0; c < size; c++)
                    if (!grid[r][c]) grid[r][c] = filler[Math.floor(Math.random() * filler.length)];

            api.setTotal(placed.length);

            api.stage.innerHTML = `
                <div class="round-info"><span>Birinchi va oxirgi harfni bosing</span><span id="wsFound">0 / ${placed.length}</span></div>
                <div class="ws-grid" style="grid-template-columns: repeat(${size}, 1fr);">
                    ${grid.flatMap((row, r) => row.map((ch, c) => `<button class="ws-cell" data-r="${r}" data-c="${c}">${api.esc(ch)}</button>`)).join('')}
                </div>
                <div class="ws-words">${placed.map((w, k) => `<span class="ws-word" data-k="${k}" title="${api.esc(w.hint)}">${api.esc(w.word)}</span>`).join('')}</div>
                <div class="actions"><button class="btn-game" id="wsGiveUp"><i class="bi bi-flag"></i> Tugatish</button></div>`;

            const cell = (r, c) => api.stage.querySelector(`.ws-cell[data-r="${r}"][data-c="${c}"]`);
            let start = null;
            let found = 0;

            function lineBetween(a, b) {
                const dr = Math.sign(b.r - a.r);
                const dc = Math.sign(b.c - a.c);
                const len = Math.max(Math.abs(b.r - a.r), Math.abs(b.c - a.c));
                const straight = a.r === b.r || a.c === b.c || Math.abs(b.r - a.r) === Math.abs(b.c - a.c);
                if (!straight) return null;
                return Array.from({ length: len + 1 }, (_, k) => ({ r: a.r + dr * k, c: a.c + dc * k }));
            }

            function end() {
                placed.filter(w => !w.found).forEach(w => api.wrong(w.hint || "So'z qidiruv", null, w.word));
                api.finish();
            }

            api.stage.querySelectorAll('.ws-cell').forEach(btn => btn.addEventListener('click', () => {
                const pos = { r: Number(btn.dataset.r), c: Number(btn.dataset.c) };
                if (!start) {
                    start = pos;
                    btn.classList.add('start');
                    return;
                }

                cell(start.r, start.c).classList.remove('start');
                const line = lineBetween(start, pos);
                start = null;
                if (!line || line.length < 2) return;

                const text = line.map(p => grid[p.r][p.c]).join('');
                const reversed = [...text].reverse().join('');
                const match = placed.find(w => !w.found && (w.word === text || w.word === reversed));

                if (match) {
                    match.found = true;
                    found++;
                    line.forEach(p => cell(p.r, p.c).classList.add('found'));
                    api.stage.querySelector(`.ws-word[data-k="${placed.indexOf(match)}"]`).classList.add('found');
                    api.stage.querySelector('#wsFound').textContent = found + ' / ' + placed.length;
                    api.correct(10);
                    if (found === placed.length) api.timeout(() => api.finish(), 800);
                } else {
                    line.forEach(p => cell(p.r, p.c).classList.add('flash'));
                    api.timeout(() => line.forEach(p => cell(p.r, p.c).classList.remove('flash')), 450);
                }
            }));

            api.stage.querySelector('#wsGiveUp').addEventListener('click', end);
        }
    };
</script>
