/** Kasrlarni taqqoslash: ikkala tasma umumiy maxrajga bo'linadi va bo'laklar sanaladi. */
export default ({ params, labels, readout, info, text, line, rect, fraction, colors }) => {
    let clock = 0; const gcd = (a, b) => (b ? gcd(b, a % b) : a); const common = () => (params.b * params.d) / gcd(params.b, params.d); const refresh = () => { const { a, b, c, d } = params; const m = common(); const [p, q] = [(a * m) / b, (c * m) / d]; const sign = p < q ? '<' : p > q ? '>' : '='; readout('answer', `${a}/${b} ${sign} ${c}/${d}`); readout('common', m); readout('same', `${p}/${m} ${sign} ${q}/${m}`); info(`${a}/${b} ${sign} ${c}/${d}`, b === d ? labels.sameBottom : a === c ? labels.sameTop : labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 9) clock = 0; },
        draw(ctx, w, h) {
            const { a, b, c, d } = params; const m = common(); const split = Math.max(0, Math.min(1, (clock - 2) / 1.2)); const [x, bw, tall] = [w * 0.22, w * 0.72, Math.min(78, h * 0.15)]; const most = Math.max(1, Math.ceil(a / b), Math.ceil(c / d)); const one = bw / most; [[a, b, colors.cyan, h * 0.14], [c, d, colors.orange, h * 0.42]].forEach(([n, k, tint, y]) => { rect(ctx, x, y, one, tall, 'rgba(142, 153, 199, .14)', { stroke: '#8E99C7' }); if (most > 1) rect(ctx, x + one, y, bw - one, tall, 'rgba(142, 153, 199, .07)'); rect(ctx, x, y, (one * n * Math.min(1, clock)) / k, tall, tint); for (let i = 1; i < k * most; i++) line(ctx, [[x + (one * i) / k, y], [x + (one * i) / k, y + tall]], '#10142A', 3); if (split) for (let i = 1; i < m * most; i++) line(ctx, [[x + (one * i) / m, y], [x + (one * i) / m, y + tall * split]], 'rgba(16, 20, 42, .55)', 1.2); fraction(ctx, split > 0.5 ? (n * m) / k : n, split > 0.5 ? m : k, w * 0.1, y + tall / 2, { size: 25, color: tint }); });
            const [p, q] = [a / b, c / d]; const edge = Math.min(p, q); if (p !== q && clock > 3.4) { line(ctx, [[x + one * edge, h * 0.1], [x + one * edge, h * 0.62]], colors.yellow, 2.5, [6, 5]); } if (clock > 3.4) text(ctx, `${a}/${b} ${p < q ? '<' : p > q ? '>' : '='} ${c}/${d}`, w * 0.45, h * 0.76, { size: 32, weight: 800, color: colors.yellow });
        },
    };
};
