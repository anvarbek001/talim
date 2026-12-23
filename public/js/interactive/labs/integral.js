/** Aniq integral: chap nuqtali to'rtburchaklar yig'indisi va Nyuton–Leybnis formulasi. */
export default function integral({ params, readout, format, colors, line, text }) {
    const functions = {
        square: { f: (x) => x * x, F: (x) => x ** 3 / 3, name: 'x³ / 3', low: 0 },
        linear: { f: (x) => x + 1, F: (x) => (x * x) / 2 + x, name: 'x² / 2 + x', low: 0 },
        sine: { f: Math.sin, F: (x) => -Math.cos(x), name: '−cos x', low: -1.15 },
        root: { f: Math.sqrt, F: (x) => (2 / 3) * x ** 1.5, name: '⅔ · x√x', low: 0 },
    };
    let peak = 10;

    function describe() {
        const { f, F, name } = functions[params.function];
        const { from, to, parts } = params;
        const wide = (to - from) / parts;
        let sum = 0;
        for (let i = 0; i < parts; i++) sum += f(from + i * wide) * wide;
        const exact = F(to) - F(from);
        readout('sum', format(sum, 3));
        readout('exact', format(exact, 3));
        readout('error', format(Math.abs(exact - sum), 3));
        readout('antiderivative', name);
    }
    describe();

    return {
        change: describe,
        draw(ctx, width, height) {
            const { f, low } = functions[params.function];
            const { from, to, parts } = params;
            const goal = params.function === 'sine' ? 1.25 : Math.max(2.2, f(Math.max(from, to)) * 1.15);
            peak += (goal - peak) * 0.15;
            const [left, right, top, bottom] = [40, width - 20, 24, height - 74];
            const px = (x) => left + (x / 6.4) * (right - left);
            const py = (y) => bottom - ((y - low) / (peak - low)) * (bottom - top);
            const tick = [0.5, 1, 2, 5, 10].find((value) => (peak - low) / value <= 8) ?? 10;
            for (let y = Math.ceil(low / tick) * tick; y <= peak; y += tick) {
                line(ctx, [[left, py(y)], [right, py(y)]], colors.grid, 1);
                text(ctx, format(y, 1), left - 7, py(y), { align: 'right', size: 11, color: colors.muted });
            }
            const wide = (to - from) / parts;
            for (let i = 0; i < parts; i++) {
                const x = from + i * wide;
                const y = f(x);
                const box = [px(x), py(Math.max(y, 0)), px(x + wide) - px(x), Math.abs(py(y) - py(0))];
                ctx.fillStyle = y >= 0 ? 'rgba(90, 169, 255, .38)' : 'rgba(255, 107, 107, .38)';
                ctx.fillRect(...box);
                if (parts <= 60) { ctx.strokeStyle = y >= 0 ? colors.blue : colors.red; ctx.lineWidth = 1; ctx.strokeRect(...box); }
            }
            line(ctx, [[left, py(0)], [right, py(0)]], colors.axis, 1.5);
            line(ctx, [[left, top - 8], [left, bottom]], colors.axis, 1.5);
            for (let x = 1; x <= 6; x++) text(ctx, String(x), px(x), bottom + 14, { size: 11, color: colors.muted });
            const curve = [];
            for (let i = 0; i <= 200; i++) { const x = (i / 200) * 6.4; if (f(x) <= peak * 1.05) curve.push([px(x), py(f(x))]); }
            line(ctx, curve, colors.cyan, 3.5);
            [[from, 'a'], [to, 'b']].forEach(([x, name], i) => {
                line(ctx, [[px(x), py(0)], [px(x), py(f(x))]], colors.yellow, 2.5);
                text(ctx, name, px(x) + (from === to ? (i ? 8 : -8) : 0), bottom + 30, { color: colors.yellow, size: 15, weight: 800 });
            });
        },
    };
}
