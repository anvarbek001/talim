/** Boshlang'ich funksiya: bitta hosilaga cheksiz ko'p siljigan grafik mos keladi. */
export default ({ params, labels, readout, info, format, text, line, circle, axes, curve, colors }) => {
    let clock = 0; const rules = { linear: [(x) => x, (x) => (x * x) / 2, 'x', 'x²/2'], square: [(x) => x * x, (x) => x ** 3 / 3, 'x²', 'x³/3'], cosine: [Math.cos, Math.sin, 'cos x', 'sin x'], constant: [() => 1, (x) => x, '1', 'x'] }; const it = () => rules[params.kind]; const refresh = () => { const [f, , n, m] = it(); const { x, c } = params; readout('family', `F(x) = ${m} + C`); readout('chosen', `F(x) = ${m}${c ? ` ${c < 0 ? '−' : '+'} ${format(Math.abs(c))}` : ''}`); readout('slope', `F′(${format(x)}) = ${format(f(x))} = f(${format(x)})`); info(`∫ ${n} dx = ${m} + C`, labels.note); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const [f, F, n, m] = it(); const { x, c } = params; const at = axes(ctx, [w * 0.08, h * 0.05, w * 0.95, h * 0.8], { x: 'x', y: 'y', minX: -4, maxX: 4, minY: -6, maxY: 6 }); line(ctx, [at(-4, 0), at(4, 0)], colors.muted, 1.8); line(ctx, [at(0, -6), at(0, 6)], colors.muted, 1.8); const [x0, y0] = at(-4, 6); const [x1, y1] = at(4, -6); ctx.save(); ctx.beginPath(); ctx.rect(x0, y0, x1 - x0, y1 - y0); ctx.clip(); const s = 0.6; for (let k = -10; k <= 10; k += 2) { curve(ctx, at, (v) => F(v) + k, -4, 4, 'rgba(183, 156, 255, .3)', 2, 60); line(ctx, [at(x - s, F(x) + k - f(x) * s), at(x + s, F(x) + k + f(x) * s)], 'rgba(255, 159, 85, .5)', 2.5); } line(ctx, [at(x, -6), at(x, 6)], 'rgba(255, 209, 92, .35)', 1.5, [5, 5]); curve(ctx, at, (v) => F(v) + c, -4, 4, colors.purple, 5, 100); line(ctx, [at(x - s * 1.6, F(x) + c - f(x) * s * 1.6), at(x + s * 1.6, F(x) + c + f(x) * s * 1.6)], colors.orange, 5); circle(ctx, ...at(x, F(x) + c), 9 + Math.sin(clock * 4), colors.yellow, '#FFFFFF', 2); ctx.restore(); text(ctx, `C = ${format(c)}`, w * 0.86, h * 0.09, { size: 18, weight: 800, color: colors.purple }); text(ctx, `∫ ${n} dx = ${m} + C`, w * 0.43, h * 0.91, { size: Math.min(27, w * 0.055), weight: 800, color: colors.yellow });
        },
    };
};
