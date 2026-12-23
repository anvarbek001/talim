/** O'zaro teskari funksiyalar: ko'rsatkichli va logarifmik, daraja va ildiz. */
export default function inverse({ params, labels, readout, format, colors, line, circle, text }) {
    const base = () => (Math.abs(params.base - 1) < 0.01 ? 1.1 : params.base);
    const sub = (n) => format(n).replace(/\d/g, (d) => '₀₁₂₃₄₅₆₇₈₉'[d]);
    const pair = () => ({ exponent: [(x) => base() ** x, (x) => (x > 0 ? Math.log(x) / Math.log(base()) : NaN), `y = ${format(base())}ˣ`, `y = log${sub(base())} x`], square: [(x) => (x >= 0 ? x * x : NaN), (x) => (x >= 0 ? Math.sqrt(x) : NaN), 'y = x², x ≥ 0', 'y = √x'], cube: [(x) => x ** 3, (x) => Math.cbrt(x), 'y = x³', 'y = ∛x'], linear: [(x) => 2 * x - 3, (x) => (x + 3) / 2, 'y = 2x − 3', 'y = (x + 3) / 2'] }[params.kind]);
    function describe() { const [f, , n1, n2] = pair(); const x = params.kind === 'square' ? Math.abs(params.x) : params.x; const y = f(x); readout('direct', n1); readout('inverse', n2); readout('point', `(${format(x)}; ${format(y)}) → (${format(y)}; ${format(x)})`); readout('growth', params.kind === 'exponent' && base() < 1 ? labels.down : labels.up); readout('domain', { exponent: 'D: x ∈ R;  D⁻¹: x > 0', square: 'D: x ≥ 0;  D⁻¹: x ≥ 0' }[params.kind] ?? 'D: x ∈ R;  D⁻¹: x ∈ R'); }
    describe();
    return {
        change: describe,
        draw(ctx, width, height) {
            const [ox, oy] = [width * 0.46, height * 0.52]; const u = Math.min(width, height) / 13; const at = (x, y) => [ox + x * u, oy - y * u];
            for (let i = -40; i <= 40; i++) { line(ctx, [[ox + i * u, 0], [ox + i * u, height]], colors.grid, 1); line(ctx, [[0, oy + i * u], [width, oy + i * u]], colors.grid, 1); } line(ctx, [[0, oy], [width, oy]], colors.axis, 2); line(ctx, [[ox, 0], [ox, height]], colors.axis, 2); line(ctx, [at(-30, -30), at(30, 30)], colors.muted, 1.5, [7, 6]); text(ctx, 'y = x', ...at(5, 4.4), { size: 12, color: colors.muted });
            const [f, g, n1, n2] = pair(); const half = width / u;
            [[f, colors.cyan], [g, colors.orange]].forEach(([fn, color]) => { let run = []; for (let x = -half; x <= half; x += 0.025) { const y = fn(x); if (Number.isFinite(y) && Math.abs(y) < 40) run.push(at(x, y)); else if (run.length) { line(ctx, run, color, 3); run = []; } } if (run.length) line(ctx, run, color, 3); });
            const x = params.kind === 'square' ? Math.abs(params.x) : params.x; const y = f(x); const [p, q] = [at(x, y), at(y, x)]; line(ctx, [p, q], colors.yellow, 1.5, [4, 4]); circle(ctx, ...p, 6, colors.cyan, '#fff', 2); circle(ctx, ...q, 6, colors.orange, '#fff', 2);
            text(ctx, n1, 14, 18, { align: 'left', size: 14, color: colors.cyan }); text(ctx, n2, 14, 39, { align: 'left', size: 14, color: colors.orange });
        },
    };
}
