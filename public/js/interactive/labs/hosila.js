/** Hosila: kesuvchi h → 0 da urinmaga aylanadi. */
export default function derivative({ params, labels, readout, format, set, colors, line, circle, text }) {
    const functions = {
        square: { f: (x) => x * x, d: (x) => 2 * x, rule: '2x' },
        cubic: { f: (x) => x ** 3 - 3 * x, d: (x) => 3 * x * x - 3, rule: '3x² − 3' },
        sine: { f: Math.sin, d: Math.cos, rule: 'cos x' },
        root: { f: (x) => (x < 0 ? NaN : Math.sqrt(x)), d: (x) => (x <= 0 ? NaN : 0.5 / Math.sqrt(x)), rule: '1 / (2√x)' },
    };
    const known = (value) => (Number.isFinite(value) ? format(value, 3) : labels.undefined);
    let center = 1;

    function describe() {
        const { f, d, rule } = functions[params.function];
        const { x, h } = params;
        const slope = d(x);
        readout('value', known(f(x)));
        readout('secant', h > 0 ? known((f(x + h) - f(x)) / h) : '—');
        readout('derivative', known(slope));
        readout('rule', rule);
        readout('behaviour', !Number.isFinite(slope) ? labels.undefined : Math.abs(slope) < 0.05 ? labels.still : slope > 0 ? labels.up : labels.down);
    }
    describe();
    const unitOf = (width, height) => Math.min(width / 8, height / 6);

    return {
        change: describe,
        drag(x, y, width, height) { set('x', Math.round(((x - width / 2) / unitOf(width, height)) * 10) / 10); describe(); },
        draw(ctx, width, height) {
            const { f, d } = functions[params.function];
            const { x: x0, h } = params;
            const y0 = f(x0);
            const goal = Number.isFinite(y0) ? y0 * 0.85 + 0.4 : 0.6;
            center += (goal - center) * 0.14;
            const unit = unitOf(width, height);
            const at = (x, y) => [width / 2 + x * unit, height / 2 - 14 - (y - center) * unit];
            const reach = width / 2 / unit;
            const [low, high] = [center - height / unit / 2 - 1, center + height / unit / 2 + 1];
            for (let i = -Math.ceil(reach); i <= reach; i++) line(ctx, [[at(i, 0)[0], 0], [at(i, 0)[0], height]], colors.grid, 1);
            for (let i = Math.ceil(low); i <= high; i++) line(ctx, [[0, at(0, i)[1]], [width, at(0, i)[1]]], colors.grid, 1);
            line(ctx, [at(-reach, 0), at(reach, 0)], colors.axis, 1.5);
            line(ctx, [[width / 2, 0], [width / 2, height]], colors.axis, 1.5);
            const curve = (g, color, size) => {
                let part = [];
                for (let i = 0; i <= 320; i++) {
                    const x = -reach + (i / 320) * 2 * reach;
                    const y = g(x);
                    if (Number.isFinite(y) && y > low - 6 && y < high + 6) part.push(at(x, y));
                    else { if (part.length > 1) line(ctx, part, color, size); part = []; }
                }
                if (part.length > 1) line(ctx, part, color, size);
            };
            curve(f, colors.cyan, 3.5);
            if (params.curve) curve(d, colors.purple, 2.5);
            if (!Number.isFinite(y0)) return;
            const straight = (slope, color, dash) => line(ctx, [at(x0 - 20, y0 - 20 * slope), at(x0 + 20, y0 + 20 * slope)], color, 2.5, dash);
            const slope = d(x0);
            if (Number.isFinite(slope)) straight(slope, colors.yellow, []);
            if (h > 0) {
                const y1 = f(x0 + h);
                straight((y1 - y0) / h, colors.red, [9, 6]);
                line(ctx, [at(x0, y0), at(x0 + h, y0), at(x0 + h, y1)], colors.muted, 1.5, [4, 4]);
                text(ctx, 'Δx', at(x0 + h / 2, y0)[0], at(0, y0)[1] + (y1 >= y0 ? 14 : -14), { size: 12, color: colors.muted });
                text(ctx, 'Δy', at(x0 + h, 0)[0] + 16, (at(0, y0)[1] + at(0, y1)[1]) / 2, { size: 12, color: colors.muted });
                circle(ctx, ...at(x0 + h, y1), 6, colors.red, '#fff', 2);
            }
            circle(ctx, ...at(x0, y0), 7, colors.yellow, '#fff', 2);
            text(ctx, labels.tangent, 14, height - 22, { align: 'left', color: colors.yellow });
            text(ctx, labels.secantLine, 14, height - 42, { align: 'left', color: colors.red });
            if (params.curve) text(ctx, 'f′(x)', 14, height - 62, { align: 'left', color: colors.purple });
        },
    };
}
