/** Uglevodorodlar: alkan, alken va alkin gomologik qatorlari, tuzilish formulasi. */
export default function hydrocarbons({ params, labels, readout, colors, line, text, rect, ball, atoms: ATOMS }) {
    /* Normal qaynash haroratlari, °C. */
    const BOIL = {
        alkane: [-161.5, -88.6, -42.1, -0.5, 36.1, 68.7, 98.4, 125.7, 150.8, 174.1], alkene: [null, -103.7, -47.6, -6.3, 30, 63.5, 93.6, 121.3, 146.9, 170.5], alkyne: [null, -84, -23.2, 8.1, 40.2, 71.3, 99.7, 126.3, 150.8, 174],
    };
    let clock = 0;
    const sub = (n) => (n === 1 ? '' : String(n).split('').map((d) => '₀₁₂₃₄₅₆₇₈₉'[d]).join(''));
    const size = () => (params.series === 'alkane' ? params.carbons : Math.max(2, params.carbons));
    const hydrogens = (n) => ({ alkane: 2 * n + 2, alkene: 2 * n, alkyne: 2 * n - 2 }[params.series]);
    const formula = () => `C${sub(size())}H${sub(hydrogens(size()))}`;
    function describe() {
        const n = size();
        const boil = BOIL[params.series][n - 1];
        readout('formula', formula()); readout('name', labels.names[params.series][n - 1]);
        readout('general', { alkane: 'CₙH₂ₙ₊₂', alkene: 'CₙH₂ₙ', alkyne: 'CₙH₂ₙ₋₂' }[params.series]);
        readout('boils', `${String(boil).replace('-', '−')} °C`); readout('state', boil < 20 ? labels.gas : labels.liquid);
    }
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const n = size();
            const perRow = width < 480 ? 5 : 10;
            const rows = Math.ceil(n / perRow);
            const step = Math.min(66, (width - 50) / Math.min(n + 0.6, perRow + 0.6));
            const r = Math.min(15, step * 0.27);
            const order = { alkane: 1, alkene: 2, alkyne: 3 }[params.series];
            const place = (i) => { const row = Math.floor(i / perRow); const inRow = Math.min(n - row * perRow, perRow); const column = row % 2 ? perRow - 1 - (i % perRow) : i % perRow; const shift = rows > 1 ? (perRow - 1) / 2 : (inRow - 1) / 2; return [width / 2 + (column - shift) * step, height * (rows > 1 ? 0.27 + row * 0.33 : 0.38) + Math.sin(clock * 1.6 + i * 0.7) * 2]; };
            for (let i = 0; i < n - 1; i++) {
                const [a, b] = [place(i), place(i + 1)];
                const many = i === 0 ? order : 1;
                const side = Math.abs(a[0] - b[0]) < 5;
                for (let k = 0; k < many; k++) { const d = (k - (many - 1) / 2) * 7; line(ctx, [[a[0] + (side ? d : 0), a[1] + (side ? 0 : d)], [b[0] + (side ? d : 0), b[1] + (side ? 0 : d)]], many > 1 ? colors.yellow : colors.text, 3); }
            }
            for (let i = 0; i < n; i++) {
                const [x, y] = place(i);
                const used = (i > 0 ? (i === 1 ? order : 1) : 0) + (i < n - 1 ? (i === 0 ? order : 1) : 0);
                const free = 4 - used;
                const turns = [i, i + 1].some((k) => k > 0 && k < n && Math.floor(k / perRow) !== Math.floor((k - 1) / perRow));
                const right = Math.floor(i / perRow) % 2 ? -1 : 1;
                const down = i < n - 1 && Math.floor((i + 1) / perRow) !== Math.floor(i / perRow);
                const spots = [[0, -1], [0, 1], [-right, 0], [right, 0]].filter(([dx, dy]) => !((dx === -right && i > 0 && !(turns && !down)) || (dx === right && i < n - 1 && !down) || (dy === 1 && down) || (dy === -1 && turns && !down)));
                spots.slice(0, free).forEach(([dx, dy]) => { const [hx, hy] = [x + dx * step * 0.56, y + dy * step * 0.62]; line(ctx, [[x, y], [hx, hy]], colors.axis, 2); ball(ctx, hx, hy, r * 0.68, ATOMS.H[0], 'H'); });
                ball(ctx, x, y, r, ATOMS.C[0], 'C');
            }
            const [left, w, y] = [24, width - 48, height - 78];
            const px = (t) => left + ((t + 170) / 350) * w;
            rect(ctx, left, y, px(20) - left, 7, colors.cyan, { radius: 3 }); rect(ctx, px(20), y, left + w - px(20), 7, colors.blue, { radius: 3 });
            const boil = BOIL[params.series][n - 1];
            BOIL[params.series].forEach((t) => { if (t !== null) line(ctx, [[px(t), y - 3], [px(t), y + 10]], colors.axis, 1.5); });
            ball(ctx, px(boil), y + 3, 8, colors.yellow);
            text(ctx, labels.boilScale, left, y - 16, { align: 'left', size: 11.5, color: colors.muted });
            text(ctx, labels.room, px(20), y + 22, { size: 11, color: colors.muted });
        },
    };
}
