/** Butun olam tortishish qonuni: kuch massalar ko'paytmasiga to'g'ri, masofa kvadratiga teskari proporsional. */
export default ({ params, labels, readout, info, format, text, line, circle, arrow, axes, curve, ball, colors }) => {
    let clock = 0; const force = () => (6.674e-11 * params.m1 * 1e24 * params.m2 * 1e24) / (params.r * 1e8) ** 2; const power = (v) => { const n = Math.floor(Math.log10(v)); return `${format(v / 10 ** n, 2)} · 10${String(n).replace(/\d/g, (c) => '⁰¹²³⁴⁵⁶⁷⁸⁹'[c])}`; };
    const refresh = () => { readout('force', `${power(force())} N`); readout('change', `${format((4 / params.r) ** 2, 2)}×`); readout('g', '6.67 · 10⁻¹¹ N·m²/kg²'); info('F = G · m₁ · m₂ / r²', labels.note); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const y = h * 0.29; const gap = (params.r / 10) * w * 0.66; const [x1, x2] = [w / 2 - gap / 2, w / 2 + gap / 2]; const [r1, r2] = [14 + Math.cbrt(params.m1) * 9, 14 + Math.cbrt(params.m2) * 9]; for (let i = 0; i < 40; i++) circle(ctx, ((i * 0.7549) % 1) * w, ((i * 0.5698) % 1) * h * 0.55, 1 + (i % 3) * 0.5, `rgba(255, 255, 255, ${0.25 + 0.2 * Math.sin(clock * 2 + i)})`);
            ball(ctx, x1, y, r1, '#4F8BE8'); ball(ctx, x2, y, r2, '#D98A4B'); const long = Math.min(gap / 2 - 8, 12 + Math.sqrt(force() / 1e20) * 16) ; const pulse = Math.sin(clock * 4) * 3; arrow(ctx, x1, y, x1 + Math.max(r1 + 14, long) + pulse, y, colors.yellow, 5); arrow(ctx, x2, y, x2 - Math.max(r2 + 14, long) - pulse, y, colors.yellow, 5); text(ctx, 'm₁', x1, y - r1 - 16, { size: 17, weight: 800 }); text(ctx, 'm₂', x2, y - r2 - 16, { size: 17, weight: 800 }); line(ctx, [[x1, y + 66], [x2, y + 66]], colors.cyan, 2); [x1, x2].forEach((x) => line(ctx, [[x, y + 58], [x, y + 74]], colors.cyan, 2)); text(ctx, `r = ${format(params.r, 1)} · 10⁸ m`, w / 2, y + 86, { size: 15, color: colors.cyan });
            const at = axes(ctx, [54, h * 0.56, w - 26, h - 86], { x: 'r', y: 'F', maxX: 10.5, maxY: 1.05 }); curve(ctx, at, (r) => Math.min(1.05, (1.5 / r) ** 2), 1.5, 10, colors.green, 3.5); circle(ctx, ...at(params.r, (1.5 / params.r) ** 2), 7, colors.yellow);
        },
    };
};
