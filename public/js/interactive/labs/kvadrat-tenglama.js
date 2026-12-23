/** Kvadrat tenglama: diskriminant, ildizlar, Viyet teoremasi va parabola. */
export default function quadratic({ params, labels, readout, format, colors, line, circle, text }) {
    const lead = () => params.a || 1;
    const solve = () => { const a = lead(); const d = params.b ** 2 - 4 * a * params.c; return { a, d, roots: d < 0 ? [] : [(-params.b - Math.sqrt(d)) / (2 * a), (-params.b + Math.sqrt(d)) / (2 * a)].sort((p, q) => p - q) }; };
    const term = (k, name, first) => { if (!k) return ''; const size = Math.abs(k) === 1 && name ? '' : format(Math.abs(k)); return first ? `${k < 0 ? '−' : ''}${size}${name}` : ` ${k < 0 ? '−' : '+'} ${size}${name}`; };
    function describe() { const { a, d, roots } = solve(); readout('equation', `${term(a, 'x²', true)}${term(params.b, 'x')}${term(params.c, '')} = 0`); readout('discriminant', `D = ${format(d)}`); readout('roots', d < 0 ? labels.none : d === 0 ? `x = ${format(roots[0])}` : `x₁ = ${format(roots[0])}, x₂ = ${format(roots[1])}`); readout('vieta', d < 0 ? '—' : `x₁ + x₂ = ${format(-params.b / a)}, x₁ · x₂ = ${format(params.c / a)}`); }
    describe();
    return {
        change: describe,
        draw(ctx, width, height) {
            const { a, d, roots } = solve(); const [ox, oy] = [width / 2, height * 0.5]; const u = Math.min(width / 14, height / 14);
            const at = (x, y) => [ox + x * u, oy - y * u];
            for (let i = -30; i <= 30; i++) { line(ctx, [[ox + i * u, 0], [ox + i * u, height]], colors.grid, 1); line(ctx, [[0, oy + i * u], [width, oy + i * u]], colors.grid, 1); }
            line(ctx, [[0, oy], [width, oy]], colors.axis, 2); line(ctx, [[ox, 0], [ox, height]], colors.axis, 2);
            text(ctx, 'x', width - 12, oy - 12, { size: 13, color: colors.muted }); text(ctx, 'y', ox + 12, 12, { size: 13, color: colors.muted });
            const f = (x) => a * x * x + params.b * x + params.c; const span = width / 2 / u;
            const points = Array.from({ length: 241 }, (_, i) => { const x = -span + (i / 240) * span * 2; return at(x, f(x)); }).map(([x, y]) => [x, Math.max(-60, Math.min(height + 60, y))]);
            line(ctx, points, d < 0 ? colors.red : colors.cyan, 3);
            const v = -params.b / (2 * a); line(ctx, [[at(v, 0)[0], 0], [at(v, 0)[0], height]], 'rgba(183, 156, 255, .6)', 1.5, [6, 6]); circle(ctx, ...at(v, f(v)), 5, colors.purple);
            roots.forEach((x, i) => { circle(ctx, ...at(x, 0), 7, colors.yellow, '#fff', 2); if (i === 0 || d > 0) text(ctx, format(x), at(x, 0)[0] + (i ? 16 : d ? -16 : 16), oy + 17, { color: colors.yellow, size: 14 }); });
            circle(ctx, ...at(0, params.c), 5, colors.green);
        },
    };
}
