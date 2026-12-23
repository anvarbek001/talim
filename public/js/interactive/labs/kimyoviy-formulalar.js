/** Kimyoviy formula: indeks, nisbiy molekulyar massa va massa ulushlari. */
export default function formulas({ params, labels, readout, format, colors, text, rect, molecule, ball, atoms: ATOMS }) {
    const MASS = { H: 1, C: 12, N: 14, O: 16, Na: 23, S: 32, Cl: 35.5, Ca: 40, Fe: 56, Cu: 64 };
    const SETS = {
        h2o: ['H₂O', { H: 2, O: 1 }], co2: ['CO₂', { C: 1, O: 2 }], nacl: ['NaCl', { Na: 1, Cl: 1 }], h2so4: ['H₂SO₄', { H: 2, S: 1, O: 4 }],
        caco3: ['CaCO₃', { Ca: 1, C: 1, O: 3 }], fe2o3: ['Fe₂O₃', { Fe: 2, O: 3 }], c6h12o6: ['C₆H₁₂O₆', { C: 6, H: 12, O: 6 }], nh4no3: ['NH₄NO₃', { N: 2, H: 4, O: 3 }],
    };
    let clock = 0;
    const current = () => SETS[params.substance];
    const total = () => Object.entries(current()[1]).reduce((sum, [s, n]) => sum + MASS[s] * n, 0);
    function describe() {
        const parts = Object.entries(current()[1]);
        readout('kind', labels.complex);
        readout('atoms', `${parts.reduce((sum, [, n]) => sum + n, 0) * params.count}`);
        readout('sum', parts.map(([s, n]) => `${format(MASS[s])}${n > 1 ? `·${n}` : ''}`).join(' + '));
        readout('mass', format(total(), 1));
    }
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const [formula, parts] = current();
            const list = Object.entries(parts);
            text(ctx, `${params.count > 1 ? params.count : ''}${formula}`, width / 2, 34, { size: Math.min(38, width * 0.1), weight: 800 });
            const flat = list.flatMap(([s, n]) => Array(n).fill(s));
            const area = { top: 62, bottom: height * 0.6 };
            const perRow = params.count > 3 ? 3 : params.count;
            const rows = Math.ceil(params.count / perRow);
            const cell = [width / perRow, (area.bottom - area.top) / rows];
            const cols = Math.ceil(Math.sqrt(flat.length * 1.4));
            const lines = Math.ceil(flat.length / cols);
            const r = Math.min(cell[0] / (cols * 2.5 + 0.6), cell[1] / (lines * 2.4 + 0.4), 26);
            for (let m = 0; m < params.count; m++) {
                const [cx, cy] = [cell[0] * ((m % perRow) + 0.5), area.top + cell[1] * (Math.floor(m / perRow) + 0.5)];
                if (params.substance === 'h2o') { molecule(ctx, cx, cy, Math.min(r * 1.5, 34), [['O', 0, -0.2], ['H', -1.05, 0.65], ['H', 1.05, 0.65]], { turn: Math.sin(clock + m) * 0.15 }); continue; }
                if (params.substance === 'co2') { molecule(ctx, cx, cy, Math.min(r * 1.2, 32), [['O', -1.75, 0], ['O', 1.75, 0], ['C', 0, 0]], { turn: Math.sin(clock + m) * 0.15 }); continue; }
                flat.forEach((s, i) => ball(ctx, cx + ((i % cols) - (cols - 1) / 2) * r * 2.3, cy + (Math.floor(i / cols) - (lines - 1) / 2) * r * 2.3, r * Math.min(1.1, ATOMS[s][1]), ATOMS[s][0], s));
            }
            const [left, w, y] = [24, width - 48, height * 0.7];
            text(ctx, labels.share, left, y - 14, { align: 'left', size: 12, color: colors.muted });
            let x = left;
            list.forEach(([s, n], i) => {
                const share = (MASS[s] * n) / total();
                rect(ctx, x, y, w * share - 2, 30, ATOMS[s][0], { radius: 5 });
                if (w * share > 24) text(ctx, s, x + (w * share) / 2, y + 16, { color: '#10142A', weight: 800 });
                text(ctx, `${s}: ${format(share * 100, 1)}%`, left + (w / list.length) * (i + 0.5), y + 48, { size: 12.5 });
                x += w * share;
            });
        },
    };
}
