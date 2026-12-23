/** Ikki noma'lumli chiziqli tenglamalar sistemasi: ikki to'g'ri chiziqning kesishishi. */
export default function system({ params, labels, readout, format, colors, line, circle, text }) {
    const solve = () => { const { a1, b1, c1, a2, b2, c2 } = params; const d = a1 * b2 - a2 * b1; return { d, x: (c1 * b2 - c2 * b1) / d, y: (a1 * c2 - a2 * c1) / d, same: d === 0 && c1 * b2 === c2 * b1 && a1 * c2 === a2 * c1 }; };
    const write = (a, b, c) => `${a ? `${a === 1 ? '' : a === -1 ? '−' : format(a)}x` : ''}${b ? `${b < 0 ? (a ? ' − ' : '−') : a ? ' + ' : ''}${Math.abs(b) === 1 ? '' : Math.abs(b)}y` : ''}${a || b ? '' : '0'} = ${format(c)}`;
    function describe() { const { d, x, y, same } = solve(); readout('first', write(params.a1, params.b1, params.c1)); readout('second', write(params.a2, params.b2, params.c2)); readout('solution', d ? `x = ${format(x)}, y = ${format(y)}` : same ? labels.many : labels.none); readout('lines', d ? labels.cross : same ? labels.same : labels.parallel); }
    describe();
    return {
        change: describe,
        draw(ctx, width, height) {
            const [ox, oy] = [width / 2, height * 0.48]; const u = Math.min(width, height) / 16;
            for (let i = -40; i <= 40; i++) { line(ctx, [[ox + i * u, 0], [ox + i * u, height]], colors.grid, 1); line(ctx, [[0, oy + i * u], [width, oy + i * u]], colors.grid, 1); }
            line(ctx, [[0, oy], [width, oy]], colors.axis, 2); line(ctx, [[ox, 0], [ox, height]], colors.axis, 2); text(ctx, 'x', width - 12, oy - 12, { size: 13, color: colors.muted }); text(ctx, 'y', ox + 12, 12, { size: 13, color: colors.muted });
            [2, 4, 6, -2, -4, -6].forEach((n) => { text(ctx, `${n}`, ox + n * u, oy + 12, { size: 10.5, color: colors.muted }); text(ctx, `${n}`, ox - 12, oy - n * u, { size: 10.5, color: colors.muted }); });
            const X = width / u; const { d, x, y } = solve();
            [[params.a1, params.b1, params.c1, colors.cyan], [params.a2, params.b2, params.c2, colors.orange]].forEach(([a, b, c, color], i) => { if (!a && !b) return; const points = b ? [-X, X].map((v) => [ox + v * u, oy - ((c - a * v) / b) * u]) : [-X, X].map((v) => [ox + (c / a) * u, oy - v * u]); line(ctx, points, color, 3); text(ctx, write(a, b, c), 14, 20 + i * 22, { align: 'left', size: 14, color }); });
            if (d) { const [px, py] = [ox + x * u, oy - y * u]; line(ctx, [[px, oy], [px, py], [ox, py]], colors.yellow, 1.5, [5, 5]); circle(ctx, px, py, 7, colors.yellow, '#fff', 2); text(ctx, `(${format(x)}; ${format(y)})`, px + 12, py - 16, { align: 'left', size: 13, color: colors.yellow }); }
        },
    };
}
