/** To'g'ri va teskari proporsional miqdorlar. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, circle, rect, axes, curve, colors }) => {
    let clock = 0; const direct = () => params.kind === 'direct'; const f = (v) => (direct() ? params.k * v : (params.k * 12) / v); const refresh = () => { readout('formula', direct() ? `y = ${params.k} · x` : `y = ${params.k * 12} / x`); readout('value', format(f(params.x))); readout('double', `${params.x} → ${params.x * 2}: ${format(f(params.x))} → ${format(f(params.x * 2))}`); info(optionLabel('kind'), labels.notes[params.kind]); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const x = params.x; const top = direct() ? params.k * 12 : params.k * 12; const y = h * 0.16; if (direct()) { const n = x; for (let i = 0; i < n; i++) { const px = w * 0.1 + i * Math.min(48, (w * 0.84) / 12); rect(ctx, px, y - 26, 28, 36, '#F1F4FF', { radius: 3 }); [0, 1, 2].forEach((j) => line(ctx, [[px + 6, y - 17 + j * 9], [px + 22, y - 17 + j * 9]], '#5AA9FF', 2)); } text(ctx, `${x} → ${format(f(x))} ${labels.money}`, w * 0.45, h * 0.28, { size: 21, weight: 800, color: colors.yellow }); } else { const done = (clock / Math.max(0.6, f(x) / 7)) % 1.2; rect(ctx, w * 0.08, y + 8, w * 0.84, 18, 'rgba(142, 153, 199, .2)', { radius: 9 }); rect(ctx, w * 0.08, y + 8, w * 0.84 * Math.min(1, done), 18, '#C98B4A', { radius: 9 }); for (let i = 0; i < x; i++) { const px = w * 0.1 + i * Math.min(46, (w * 0.8) / 12); const bob = Math.sin(clock * 9 + i) * 3; circle(ctx, px, y - 34 + bob, 7, '#FFD3A8'); rect(ctx, px - 6, y - 27 + bob, 12, 20, colors.orange, { radius: 4 }); line(ctx, [[px + 5, y - 20 + bob], [px + 16, y - 6 - bob]], '#DCE6FF', 3); } text(ctx, `${x} → ${format(f(x))} ${labels.days}`, w * 0.45, h * 0.28, { size: 21, weight: 800, color: colors.yellow }); }
            const at = axes(ctx, [w * 0.12, h * 0.41, w * 0.92, h * 0.83], { x: 'x', y: 'y', maxX: 12, maxY: top }); curve(ctx, at, f, direct() ? 0 : 1, 12, colors.cyan, 4); for (let i = 1; i <= 12; i++) circle(ctx, ...at(i, f(i)), 4, colors.muted); const [px, py] = at(x, f(x)); line(ctx, [at(x, 0), [px, py], at(0, f(x))], colors.yellow, 2, [5, 5]); circle(ctx, px, py, 9, colors.yellow);
        },
    };
};
