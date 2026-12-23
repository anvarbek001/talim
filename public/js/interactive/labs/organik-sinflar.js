/** Kislorodli va azotli organik birikmalar: funksional guruh va zanjir uzunligi. */
export default function organicClasses({ params, labels, readout, info, colors, line, text, ball, circle, atoms: ATOMS }) {
    /* Oxirgi guruh: uglerodga nisbatan atomlar [belgi, dx, dy, bog' tartibi, ulangan atom indeksi (-1 — uglerod)]. */
    const GROUPS = {
        alcohol: { tail: '–OH', atoms: [['O', 1, 0, 1, -1], ['H', 1.7, -0.45, 1, 0]], keep: 2, general: 'CₙH₂ₙ₊₁OH' },
        aldehyde: { tail: '–CHO', atoms: [['O', 0.75, -0.75, 2, -1], ['H', 0.75, 0.7, 1, -1]], keep: 0, general: 'CₙH₂ₙO' },
        acid: { tail: '–COOH', atoms: [['O', 0.7, -0.8, 2, -1], ['O', 0.8, 0.75, 1, -1], ['H', 1.55, 0.6, 1, 1]], keep: 0, general: 'CₙH₂ₙO₂' },
        amine: { tail: '–NH₂', atoms: [['N', 1, 0, 1, -1], ['H', 1.6, -0.6, 1, 0], ['H', 1.6, 0.6, 1, 0]], keep: 2, general: 'CₙH₂ₙ₊₁NH₂' },
        ester: { tail: '–COO–CH₃', atoms: [['O', 0, -1, 2, -1], ['O', 0.95, 0, 1, -1], ['C', 1.9, 0, 1, 1], ['H', 1.9, -0.8, 1, 2], ['H', 1.9, 0.8, 1, 2], ['H', 2.6, 0, 1, 2]], keep: 0, general: 'R–COO–R′' },
    };
    let clock = 0;
    const CH = (n) => (n === 1 ? 'CH₃' : `CH₃–${'CH₂–'.repeat(n - 2)}CH₂`);
    function formula() { const n = params.carbons; const { tail } = GROUPS[params.kind]; if (['alcohol', 'amine'].includes(params.kind)) return CH(n) + tail; return (n === 1 ? 'H' : CH(n - 1)) + tail; }
    const describe = () => { readout('formula', formula()); readout('group', GROUPS[params.kind].tail); readout('name', labels.names[params.kind][params.carbons - 1]); readout('general', GROUPS[params.kind].general); info(labels.kinds[params.kind][0], labels.kinds[params.kind][1]); };
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const n = params.carbons;
            const group = GROUPS[params.kind];
            const reach = Math.max(...group.atoms.map((a) => a[1]));
            const step = Math.min(84, (width - 60) / (n - 1 + reach + 0.9), height * 0.2);
            const r = step * 0.25;
            const total = (n - 1 + reach + 0.6) * step;
            const [x0, y0] = [width / 2 - total / 2 + step * 0.6, height * 0.42];
            const at = (i) => [x0 + i * step, y0 + Math.sin(clock * 1.5 + i) * 2];
            const pulse = 0.12 + 0.08 * Math.sin(clock * 3);
            const last = at(n - 1);
            const spread = params.kind === 'ester' ? 1.6 : 1.15;
            circle(ctx, last[0] + step * reach * 0.52, last[1], step * spread * 0.95, `rgba(255, 209, 92, ${pulse})`);
            for (let i = 0; i < n - 1; i++) line(ctx, [at(i), at(i + 1)], colors.text, 3);
            const places = group.atoms.map(([, dx, dy]) => [last[0] + dx * step, last[1] + dy * step]);
            group.atoms.forEach(([, , , order, to], i) => {
                const [a, b] = [to < 0 ? last : places[to], places[i]];
                const angle = Math.atan2(b[1] - a[1], b[0] - a[0]) + Math.PI / 2;
                for (let k = 0; k < order; k++) { const d = (k - (order - 1) / 2) * 6; line(ctx, [[a[0] + Math.cos(angle) * d, a[1] + Math.sin(angle) * d], [b[0] + Math.cos(angle) * d, b[1] + Math.sin(angle) * d]], colors.yellow, 3); }
            });
            for (let i = 0; i < n; i++) {
                const [x, y] = at(i);
                const spots = [[0, -0.85], [0, 0.85], ...(i === 0 ? [[-0.85, 0]] : [])];
                const isLast = i === n - 1;
                const list = isLast ? (group.keep ? spots : i === 0 ? [[-0.85, 0]] : []) : spots;
                list.forEach(([dx, dy]) => { line(ctx, [[x, y], [x + dx * step, y + dy * step]], colors.axis, 2); ball(ctx, x + dx * step, y + dy * step, r * 0.66, ATOMS.H[0], 'H'); });
                ball(ctx, x, y, r, ATOMS.C[0], 'C');
            }
            group.atoms.forEach(([symbol], i) => ball(ctx, ...places[i], r * (symbol === 'H' ? 0.66 : 0.95), ATOMS[symbol][0], symbol));
            text(ctx, formula(), width / 2, height * 0.8, { size: Math.min(20, width / (formula().length * 0.66)), weight: 800 });
        },
    };
}
