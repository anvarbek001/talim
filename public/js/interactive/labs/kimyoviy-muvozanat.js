/** Kimyoviy muvozanat: 2NO₂ ⇄ N₂O₄ va N₂ + 3H₂ ⇄ 2NH₃, Le Shatelye tamoyili. */
export default function equilibrium({ params, labels, readout, format, colors, line, text, rect, swarm, molecule, axes }) {
    const DATA = {
        no2: { left: 'NO₂', right: 'N₂O₄', equation: '2NO₂ ⇄ N₂O₄ + Q', dH: -57.2e3, dS: -175.8, use: [2, 1] },
        nh3: { left: 'N₂ + 3H₂', right: 'NH₃', equation: 'N₂ + 3H₂ ⇄ 2NH₃ + Q', dH: -92.2e3, dS: -198.7, use: [4, 2] },
    };
    const gas = swarm(44);
    let history = [];
    let extent = 0;
    let clock = 0;
    /* Muvozanatdagi mahsulot mol ulushi: Kp dan bisektsiya bilan. */
    function target() {
        const { dH, dS } = DATA[params.reaction];
        const t = params.temperature + 273.15;
        const k = Math.exp(-(dH - t * dS) / (8.314 * t));
        const p = params.pressure;
        let [low, high] = [0, 1];
        for (let i = 0; i < 50; i++) {
            const x = (low + high) / 2;
            let q;
            if (params.reaction === 'no2') { const total = 2 * (1 - x) + x; q = ((x / total) * p) / (((2 * (1 - x)) / total) * p) ** 2; } else { const total = 4 - 2 * x; const part = (n) => (n / total) * p; q = part(2 * x) ** 2 / (part(1 - x) * part(3 * (1 - x)) ** 3); }
            if (q < k) low = x; else high = x;
        }
        return low;
    }
    const share = (x) => (params.reaction === 'no2' ? x / (2 - x) : (2 * x) / (4 - 2 * x));
    function describe() { const x = target(); readout('equation', DATA[params.reaction].equation); readout('product', `${format(share(x) * 100, 1)}%`); readout('state', Math.abs(x - extent) < 0.01 ? labels.balanced : x > extent ? labels.right : labels.left); readout('rates', params.catalyst ? labels.catalyzed : labels.normal); }
    describe();
    return {
        change(id) { if (id === 'reaction') { extent = 0; history = []; } describe(); },
        step(dt) { clock += dt; const speed = 0.5 * (params.catalyst ? 4 : 1); extent += (target() - extent) * Math.min(1, dt * speed); gas.step(dt, 0.12 + params.temperature * 0.0006); history.push(share(extent)); if (history.length > 420) history.shift(); describe(); },
        draw(ctx, width, height) {
            const wide = width > 560;
            const zone = wide ? [24, 24, width * 0.42, height - 90] : [20, 12, width - 40, height * 0.44];
            const squeeze = (Math.log10(params.pressure) / 2.7) * 0.5;
            const top = zone[1] + zone[3] * squeeze;
            const p = share(extent);
            const brown = params.reaction === 'no2' ? `rgba(190, 90, 40, ${0.08 + (1 - p) * 0.35 * (1 + squeeze)})` : 'rgba(142, 153, 199, .1)';
            rect(ctx, zone[0], top, zone[2], zone[1] + zone[3] - top, brown);
            line(ctx, [[zone[0], zone[1]], [zone[0], zone[1] + zone[3]], [zone[0] + zone[2], zone[1] + zone[3]], [zone[0] + zone[2], zone[1]]], colors.text, 3);
            rect(ctx, zone[0] + 2, top - 10, zone[2] - 4, 10, '#8E99C7');
            const NO2 = [['O', -0.9, 0.5], ['O', 0.9, 0.5], ['N', 0, 0]];
            const N2O4 = [['O', -1.7, -0.8], ['O', -1.7, 0.8], ['O', 1.7, -0.8], ['O', 1.7, 0.8], ['N', -0.75, 0], ['N', 0.75, 0]];
            const products = Math.round(p * 44);
            gas.each([zone[0] + 14, top + 14, zone[2] - 28, zone[1] + zone[3] - top - 28], (item, x, y, i) => {
                const made = i < products;
                const shape = params.reaction === 'no2' ? (made ? N2O4 : NO2) : made ? [['H', -0.9, 0.5], ['H', 0.9, 0.5], ['H', 0, -1], ['N', 0, 0]] : i % 4 === 3 ? [['N', -0.7, 0], ['N', 0.7, 0]] : [['H', -0.55, 0], ['H', 0.55, 0]];
                molecule(ctx, x, y, 5.5, shape, { turn: item.turn, labels: false });
            });
            const area = wide ? [width * 0.56, 52, width - 26, height - 100] : [44, height * 0.6, width - 22, height - 76];
            const at = axes(ctx, area, { x: labels.time, y: `${labels.share}, %`, maxX: 420, maxY: 1 });
            [0.5, 1].forEach((v) => text(ctx, `${v * 100}`, area[0] - 5, at(0, v)[1], { align: 'right', size: 10.5, color: colors.muted }));
            const goal = share(target());
            line(ctx, [at(0, goal), at(420, goal)], colors.axis, 1.2, [4, 5]);
            if (history.length > 1) line(ctx, history.map((v, i) => at(i, v)), colors.green, 3);
            text(ctx, DATA[params.reaction].right, area[2], at(0, goal)[1] + (goal > 0.5 ? 14 : -12), { align: 'right', size: 12, color: colors.green });
        },
    };
}
