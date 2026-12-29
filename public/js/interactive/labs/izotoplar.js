/** Izotoplar va izobarlar: yadrolar yonma-yon turadi. [belgi, Z, A, tabiatdagi ulushi]. */
const SETS = { h: [['H', 1, 1, '99.98%'], ['D', 1, 2, '0.02%'], ['T', 1, 3, '~0%']], c: [['C', 6, 12, '98.9%'], ['C', 6, 13, '1.1%'], ['C', 6, 14, '~0%']], cl: [['Cl', 17, 35, '75.8%'], ['Cl', 17, 37, '24.2%']], iso: [['Ar', 18, 40, '99.6%'], ['K', 19, 40, '0.01%'], ['Ca', 20, 40, '96.9%']] };
const up = (n) => String(n).replace(/\d/g, (digit) => '⁰¹²³⁴⁵⁶⁷⁸⁹'[digit]);
const low = (n) => String(n).replace(/\d/g, (digit) => '₀₁₂₃₄₅₆₇₈₉'[digit]);
export default ({ params, labels, readout, info, optionLabel, circle, ball, text, colors }) => {
    let clock = 0;
    const refresh = () => {
        const list = SETS[params.set];
        readout('protons', list.map((x) => x[1]).join(', '));
        readout('neutrons', list.map((x) => x[2] - x[1]).join(', '));
        readout('mass', list.map((x) => x[2]).join(', '));
        info(optionLabel('set'), labels.notes[params.set]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const list = SETS[params.set];
            const step = w / list.length;
            list.forEach(([symbol, z, a, share], i) => {
                const [x, y] = [step * (i + 0.5), h * 0.4];
                const r = Math.min(step * 0.075, h * 0.05, 17) * (a > 20 ? 0.72 : 1);
                for (let k = a - 1; k >= 0; k--) {
                    const proton = Math.floor(((k + 1) * z) / a) > Math.floor((k * z) / a);
                    const angle = k * 2.39996 + Math.sin(clock * 0.6) * 0.2;
                    const far = Math.sqrt(k + 0.4) * r * 0.98;
                    ball(ctx, x + Math.cos(angle) * far + Math.sin(clock * 11 + k * 3) * 0.8, y + Math.sin(angle) * far + Math.cos(clock * 10 + k * 5) * 0.8, r, proton ? '#FF6B6B' : '#9AA6C8', r > 9 ? (proton ? '+' : '') : '');
                }
                const orbit = Math.min(step * 0.44, h * 0.32);
                circle(ctx, x, y, orbit, null, 'rgba(127, 227, 255, .35)', 1.5);
                for (let e = 0; e < z; e++) { const turn = (e / z) * 6.283 + clock * 0.8; circle(ctx, x + Math.cos(turn) * orbit, y + Math.sin(turn) * orbit, 3.6, colors.cyan); }
                text(ctx, `${up(a)}${low(z)}${symbol}`, x, h * 0.8, { size: 27, weight: 800, color: colors.yellow });
                text(ctx, `${z} p, ${a - z} n`, x, h * 0.87, { size: 14 });
                text(ctx, share, x, h * 0.93, { size: 13, color: colors.muted });
            });
        },
    };
};
