/** Ekstremum masalasi: karton varaqdan eng katta hajmli quti. */
export default function extremum({ params, labels, readout, format, colors, line, circle, text, rect, shape, axes, set }) {
    const V = (x) => x * (params.sheet - 2 * x) ** 2; const best = () => params.sheet / 6; const x = () => (params.cut / 100) * (params.sheet / 2);
    function describe() { const a = params.sheet; const s = 12 * x() ** 2 - 8 * a * x() + a * a; readout('cut', `${format(x())} cm`); readout('volume', `${format(V(x()), 0)} cm³`); readout('derivative', `V′ = ${format(s, 0)}`); readout('behavior', Math.abs(x() - best()) < a * 0.006 ? labels.max : s > 0 ? labels.up : labels.down); readout('best', `x = a / 6 = ${format(best())} cm, V = ${format(V(best()), 0)} cm³`); }
    describe();
    return {
        change: describe, action() { set('cut', 100 / 3); describe(); },
        draw(ctx, width, height) {
            const wide = width > 560; const s = wide ? Math.min(width * 0.24, height * 0.44) : Math.min(width * 0.38, height * 0.38); const [px, py] = [wide ? width * 0.04 + 10 : 16, 24]; const c = (x() / params.sheet) * s;
            rect(ctx, px, py, s, s, 'rgba(255, 209, 92, .5)', { stroke: colors.yellow }); [[0, 0], [1, 0], [0, 1], [1, 1]].forEach(([i, j]) => rect(ctx, px + i * (s - c), py + j * (s - c), c, c, '#10142A', { stroke: colors.red, lineWidth: 1.5 })); if (s - 2 * c > 1) rect(ctx, px + c, py + c, s - 2 * c, s - 2 * c, null, { stroke: '#fff', lineWidth: 1.2 }); text(ctx, `a = ${params.sheet} cm`, px + s / 2, py + s + 15, { size: 12, color: colors.muted });
            const [bx, by] = [px + s * 1.62, py + s * 0.74]; const w = (s - 2 * c) * 0.72; const h = c * 0.95; const d = w * 0.42; const p = (i, j, k) => [bx - w * 0.6 + i * w + j * d, by + d / 2 - j * d * 0.7 - k * h];
            shape(ctx, [p(0, 0, 0), p(1, 0, 0), p(1, 1, 0), p(0, 1, 0)], 'rgba(255, 209, 92, .35)', colors.yellow, 1.5); shape(ctx, [p(0, 1, 0), p(1, 1, 0), p(1, 1, 1), p(0, 1, 1)], 'rgba(255, 209, 92, .3)', colors.yellow, 1.5); shape(ctx, [p(0, 0, 0), p(0, 1, 0), p(0, 1, 1), p(0, 0, 1)], 'rgba(255, 209, 92, .3)', colors.yellow, 1.5); shape(ctx, [p(1, 0, 0), p(1, 1, 0), p(1, 1, 1), p(1, 0, 1)], 'rgba(255, 159, 85, .55)', colors.yellow, 1.5); shape(ctx, [p(0, 0, 0), p(1, 0, 0), p(1, 0, 1), p(0, 0, 1)], 'rgba(255, 159, 85, .7)', colors.yellow, 1.5);
            const area = wide ? [width * 0.58, 46, width - 24, height - 84] : [46, height * 0.6, width - 20, height - 72]; const top = V(best()) * 1.12; const at = axes(ctx, area, { x: 'x, cm', y: 'V, cm³', maxX: params.sheet / 2, maxY: top }); line(ctx, Array.from({ length: 81 }, (_, i) => { const v = (i / 80) * (params.sheet / 2); return at(v, V(v)); }), colors.cyan, 3);
            const slope = 12 * x() ** 2 - 8 * params.sheet * x() + params.sheet ** 2; const dx = params.sheet * 0.07; line(ctx, [at(x() - dx, V(x()) - slope * dx), at(x() + dx, V(x()) + slope * dx)], colors.green, 2.5); line(ctx, [at(best(), 0), at(best(), V(best()))], colors.muted, 1.2, [4, 5]); circle(ctx, ...at(x(), V(x())), 6, colors.yellow, '#fff', 2);
        },
    };
}
