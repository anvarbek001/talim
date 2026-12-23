/** Muntazam ko'pburchaklar: burchaklar, ichki va tashqi aylana, doiraga yaqinlashish. */
export default function regular({ params, labels, readout, format, colors, line, circle, text, shape }) {
    let turn = 0;
    const describe = () => { const n = params.sides; const a = params.side; readout('inner', `${format(180 - 360 / n)}°`); readout('central', `${format(360 / n)}°`); readout('radius', `R = ${format(a / (2 * Math.sin(Math.PI / n)))}, r = ${format(a / (2 * Math.tan(Math.PI / n)))}`); readout('area', format((n * a * a) / (4 * Math.tan(Math.PI / n)))); readout('pi', format(n * Math.sin(Math.PI / n), 4)); readout('tiles', [3, 4, 6].includes(n) ? labels.yes : labels.no); };
    describe();
    return {
        change: describe, step(dt) { if (params.turn) turn += dt * 0.3; },
        draw(ctx, width, height) {
            const n = params.sides; const [cx, cy] = [width / 2, height * 0.46]; const R = Math.min(width * 0.4, height * 0.38); const start = Math.PI / 2 - Math.PI / n + turn; const p = Array.from({ length: n }, (_, i) => { const a = start + (i * 2 * Math.PI) / n; return [cx + Math.cos(a) * R, cy + Math.sin(a) * R]; });
            if (params.circles) { circle(ctx, cx, cy, R, null, colors.cyan, 2); circle(ctx, cx, cy, R * Math.cos(Math.PI / n), null, colors.green, 2); }
            shape(ctx, p, 'rgba(183, 156, 255, .3)', colors.purple, 3.5); if (n <= 16) p.forEach((q) => line(ctx, [[cx, cy], q], 'rgba(214, 224, 255, .25)', 1.2)); const m = [(p[0][0] + p[1][0]) / 2, (p[0][1] + p[1][1]) / 2]; line(ctx, [[cx, cy], p[0]], colors.cyan, 3); line(ctx, [[cx, cy], m], colors.green, 3); circle(ctx, cx, cy, 5, colors.yellow); text(ctx, 'R', (cx + p[0][0]) / 2 + 10, (cy + p[0][1]) / 2 - 8, { size: 14, color: colors.cyan }); text(ctx, 'r', (cx + m[0]) / 2 - 11, (cy + m[1]) / 2, { size: 14, color: colors.green }); if (n <= 24) p.forEach((q) => circle(ctx, ...q, 4, '#fff'));
        },
    };
}
