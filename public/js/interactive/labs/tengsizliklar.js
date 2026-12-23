/** Kvadrat tengsizlik va tengsizliklar sistemasi son o'qida (intervallar usuli). */
export default function inequalities({ params, labels, readout, format, colors, line, circle, text, rect }) {
    const f = (x) => (x - params.p) * (x - params.q) * (params.down ? -1 : 1);
    const bounds = () => [Math.min(params.p, params.q), Math.max(params.p, params.q)];
    const strict = () => params.sign === 'more' || params.sign === 'less';
    const up = () => params.sign === 'more' || params.sign === 'atleast';
    function answer() {
        const [a, b] = bounds(); const [l, r] = strict() ? ['(', ')'] : ['[', ']'];
        if (params.mode === 'system') { const [low, high] = [params.p, params.q]; return low < high ? { text: `${l}${format(low)}; ${format(high)}${r}`, parts: [[low, high]] } : low === high && !strict() ? { text: `{${format(low)}}`, parts: [[low, low]] } : { text: '∅', parts: [] }; }
        const outer = up() !== params.down;
        if (a === b) { if (outer) return strict() ? { text: `(−∞; ${format(a)}) ∪ (${format(a)}; +∞)`, parts: [[-99, a], [a, 99]] } : { text: '(−∞; +∞)', parts: [[-99, 99]] }; return strict() ? { text: '∅', parts: [] } : { text: `{${format(a)}}`, parts: [[a, a]] }; }
        return outer ? { text: `(−∞; ${format(a)}${r} ∪ ${l}${format(b)}; +∞)`, parts: [[-99, a], [b, 99]] } : { text: `${l}${format(a)}; ${format(b)}${r}`, parts: [[a, b]] };
    }
    const SIGN = { more: '>', less: '<', atleast: '≥', atmost: '≤' };
    const minus = (n) => (n === 0 ? 'x' : n > 0 ? `(x − ${format(n)})` : `(x + ${format(-n)})`);
    function describe() { readout('inequality', params.mode === 'system' ? `x ${strict() ? '>' : '≥'} ${format(params.p)},  x ${strict() ? '<' : '≤'} ${format(params.q)}` : `${params.down ? '−' : ''}${minus(params.p)}${minus(params.q)} ${SIGN[params.sign]} 0`); readout('answer', answer().text); readout('dots', strict() ? labels.open : labels.closed); }
    describe();
    return {
        change: describe,
        draw(ctx, width, height) {
            const u = (width - 40) / 16; const at = (x) => width / 2 + x * u; const y = params.mode === 'system' ? height * 0.55 : height * 0.5; const clip = (v) => Math.max(-8.4, Math.min(8.4, v));
            answer().parts.forEach(([a, b]) => { rect(ctx, at(clip(a)), y - 7, Math.max(4, at(clip(b)) - at(clip(a))), 14, 'rgba(95, 211, 141, .75)'); });
            line(ctx, [[8, y], [width - 8, y]], colors.text, 2.5); line(ctx, [[width - 16, y - 6], [width - 8, y], [width - 16, y + 6]], colors.text, 2.5);
            for (let i = -8; i <= 8; i++) { line(ctx, [[at(i), y - 4], [at(i), y + 4]], colors.muted, 1.5); if (i % 2 === 0) text(ctx, `${i}`, at(i), y + 22, { size: 11, color: colors.muted }); }
            if (params.mode === 'system') { [[params.p, 1, colors.cyan, 0], [params.q, -1, colors.orange, 1]].forEach(([from, dir, color, i]) => { const h = y - 44 - i * 40; line(ctx, [[at(from), y], [at(from), h], [dir > 0 ? width - 10 : 10, h]], color, 3); for (let x = at(from); x > 10 && x < width - 10; x += dir * 14) line(ctx, [[x, h], [x + dir * 6, h + 10]], color, 1.5); }); } else {
                const scale = (height * 0.32) / Math.max(4, Math.abs(f((params.p + params.q) / 2)), 14); const points = []; for (let x = -8.4; x <= 8.4; x += 0.1) points.push([at(x), Math.max(-40, Math.min(height + 40, y - f(x) * scale))]); line(ctx, points, colors.cyan, 3);
                const [a, b] = bounds(); [[(-8.4 + a) / 2, f(a - 1)], [(a + b) / 2, f((a + b) / 2)], [(b + 8.4) / 2, f(b + 1)]].forEach(([x, v]) => { if (v) text(ctx, v > 0 ? '+' : '−', at(x), y - 24, { size: 24, weight: 800, color: v > 0 ? colors.green : colors.red }); });
            }
            [params.p, params.q].forEach((x) => { circle(ctx, at(x), y, 7, strict() ? '#10142A' : colors.yellow, colors.yellow, 3); text(ctx, format(x), at(x), y + 38, { size: 14, color: colors.yellow }); });
        },
    };
}
