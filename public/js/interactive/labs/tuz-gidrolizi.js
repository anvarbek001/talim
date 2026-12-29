/** Tuzlar gidrolizi: kuchsiz qism suv bilan birikadi, eritma muhiti o'zgaradi. */
const SALTS = { nacl: [0, 0, 'Na⁺', 'Cl⁻', ''], ch3coona: [-1, 5.6e-10, 'Na⁺', 'CH₃COO⁻', 'CH₃COO⁻ + H₂O ⇄ CH₃COOH + OH⁻'], na2co3: [-1, 2.1e-4, 'Na⁺', 'CO₃²⁻', 'CO₃²⁻ + H₂O ⇄ HCO₃⁻ + OH⁻'], nh4cl: [1, 5.6e-10, 'NH₄⁺', 'Cl⁻', 'NH₄⁺ + H₂O ⇄ NH₄OH + H⁺'], alcl3: [1, 1e-5, 'Al³⁺', 'Cl⁻', 'Al³⁺ + H₂O ⇄ AlOH²⁺ + H⁺'] };
export default ({ params, labels, readout, info, optionLabel, format, swarm, ball, rect, text, beaker, circle, colors }) => {
    let clock = 0;
    const crowd = swarm(34);
    const solve = () => {
        const [side, k25] = SALTS[params.salt];
        const pw = 14 - (params.temperature - 25) * 0.028;
        const c = 10 ** params.concentration;
        const k = k25 * 10 ** ((params.temperature - 25) * 0.028);
        const h = side ? (-k + Math.sqrt(k * k + 4 * k * c)) / (2 * c) : 0;
        const x = -Math.log10(Math.max(h * c, 10 ** (-pw / 2)));
        return { side, h, pH: side > 0 ? x : side < 0 ? pw - x : pw / 2 };
    };
    const refresh = () => {
        const { side, h, pH } = solve();
        readout('ph', format(pH, 1));
        readout('medium', labels.mediums[side + 1]);
        readout('degree', side ? `${format(h * 100, h < 0.001 ? 4 : 2)}%` : labels.none);
        info(optionLabel('salt'), labels.notes[params.salt]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; crowd.step(dt, 0.08 + params.temperature * 0.0012); },
        draw(ctx, w, h) {
            const { side, h: degree, pH } = solve();
            const [bw, bh] = [w * 0.6, h * 0.6];
            const [x, y] = [w * 0.06, 28];
            const hue = Math.max(0, Math.min(280, (pH - 1) * 22));
            const top = beaker(ctx, x, y, bw, bh, 0.86, `hsla(${hue}, 70%, 55%, .34)`);
            const [, , plus, minus, equation] = SALTS[params.salt];
            const made = side ? Math.min(12, Math.max(2, Math.round(3 + Math.log10(degree) * 1.6 + 8))) : 0;
            crowd.each([x + 22, top + 20, bw - 44, y + bh - top - 40], (item, px, py, i) => {
                const special = i < made;
                const positive = i % 2 === 0;
                const label = special ? (positive ? (side > 0 ? 'H⁺' : 'OH⁻') : side > 0 ? 'OH' : 'H') : positive ? plus : minus;
                if (special && !positive) { ball(ctx, px, py, 15, '#FFD15C', ''); text(ctx, side > 0 ? plus.replace(/[⁺²³]/g, '') + 'OH' : 'H…', px, py, { size: 8.5, color: '#10142A', weight: 800 }); return; }
                ball(ctx, px, py, 15, special ? (side > 0 ? '#FF6B6B' : '#5A8CFF') : positive ? '#C79BFF' : '#8FE0A8', '');
                text(ctx, label, px, py, { size: label.length > 4 ? 7.5 : 11, color: '#10142A', weight: 800 });
            });
            const [sx, sy, sh] = [w * 0.76, 34, h - 130];
            for (let i = 0; i < 28; i++) rect(ctx, sx, sy + (sh * i) / 28, 30, sh / 28 + 1, `hsl(${Math.max(0, Math.min(280, (i / 2 - 1) * 22))}, 78%, 56%)`);
            [0, 7, 14].forEach((v) => text(ctx, String(v), sx - 14, sy + (sh * v) / 14, { size: 12, color: colors.muted }));
            const my = sy + (sh * pH) / 14;
            circle(ctx, sx + 15, my, 11 + Math.sin(clock * 4), '#FFFFFF', '#10142A', 3);
            text(ctx, `pH ${format(pH, 1)}`, Math.min(sx + 38, w - 56), my, { size: w > 560 ? 18 : 13, align: 'left', weight: 800 });
            text(ctx, equation || labels.none, w * 0.44, h - 40, { size: w > 560 ? 17 : 12, weight: 800, color: colors.yellow });
        },
    };
};
