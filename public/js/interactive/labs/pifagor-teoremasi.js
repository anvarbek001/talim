/** Pifagor teoremasi: tomonlardagi kvadratlar va uchburchaklarni surib isbotlash. */
export default function pythagoras({ params, readout, format, colors, line, text }) {
    function describe() {
        const { a, b } = params;
        readout('a2', `${format(a * a)} cm²`);
        readout('b2', `${format(b * b)} cm²`);
        readout('c2', `${format(a * a + b * b)} cm²`);
        readout('c', `${format(Math.hypot(a, b))} cm`);
        readout('area', `${format((a * b) / 2)} cm²`);
    }
    describe();

    function polygon(ctx, points, fill, stroke, width = 2) {
        ctx.beginPath();
        points.forEach((point) => ctx.lineTo(...point));
        ctx.closePath();
        ctx.fillStyle = fill;
        ctx.fill();
        ctx.strokeStyle = stroke;
        ctx.lineWidth = width;
        ctx.stroke();
    }
    const middle = (points) => [0, 1].map((axis) => points.reduce((sum, point) => sum + point[axis], 0) / points.length);

    function squares(ctx, width, height) {
        const { a, b } = params;
        const unit = Math.min((width - 40) / (a + 2 * b), (height - 76) / (2 * a + b));
        const origin = [width / 2 - ((a + 2 * b) * unit) / 2 + b * unit, 14 + (a + b) * unit];
        const at = (x, y) => [origin[0] + x * unit, origin[1] - y * unit];
        const shapes = [
            { points: [at(0, 0), at(a, 0), at(a, -a), at(0, -a)], color: colors.blue, tint: 'rgba(90, 169, 255, .3)', name: 'a²', value: a },
            { points: [at(0, 0), at(0, b), at(-b, b), at(-b, 0)], color: colors.green, tint: 'rgba(95, 211, 141, .3)', name: 'b²', value: b },
            { points: [at(a, 0), at(0, b), at(b, a + b), at(a + b, a)], color: colors.yellow, tint: 'rgba(255, 209, 92, .26)', name: 'c²', value: Math.hypot(a, b) },
        ];
        shapes.forEach(({ points, color, tint, name, value }) => {
            polygon(ctx, points, tint, color);
            if (Math.abs(value - Math.round(value)) < 1e-6) {
                for (let i = 1; i < value - 0.01; i++) {
                    const mix = (p, q) => [p[0] + ((q[0] - p[0]) * i) / value, p[1] + ((q[1] - p[1]) * i) / value];
                    line(ctx, [mix(points[0], points[1]), mix(points[3], points[2])], 'rgba(232, 236, 255, .16)', 1);
                    line(ctx, [mix(points[1], points[2]), mix(points[0], points[3])], 'rgba(232, 236, 255, .16)', 1);
                }
            }
            const center = middle(points);
            const size = Math.min(22, Math.max(10, value * unit * 0.24));
            text(ctx, value * unit > 58 ? `${name} = ${format(value * value)}` : name, ...center, { size: Math.min(size, 17), weight: 800 });
        });
        polygon(ctx, [at(0, 0), at(a, 0), at(0, b)], 'rgba(183, 156, 255, .75)', '#fff');
        const mark = Math.min(12, a * unit * 0.3, b * unit * 0.3) / unit;
        line(ctx, [at(mark, 0), at(mark, mark), at(0, mark)], '#fff', 1.5);
    }

    function proof(ctx, width, height) {
        const { a, b } = params;
        const side = a + b;
        const unit = Math.min(width - 44, height - 84) / side;
        const [left, top] = [width / 2 - (side * unit) / 2, 14];
        const at = ([x, y]) => [left + x * unit, top + (side - y) * unit];
        const raw = params.move / 100;
        const t = raw * raw * (3 - 2 * raw);
        polygon(ctx, [[0, 0], [side, 0], [side, side], [0, side]].map(at), 'rgba(255, 209, 92, .22)', colors.text);
        [
            [[[0, 0], [a, 0], [0, b]], [0, 0]],
            [[[side, 0], [side, a], [a, 0]], [0, b]],
            [[[side, side], [b, side], [side, a]], [-b, -a]],
            [[[0, side], [0, b], [b, side]], [a, 0]],
        ].forEach(([points, shift], i) => polygon(ctx, points.map(([x, y]) => at([x + shift[0] * t, y + shift[1] * t])), ['#7C6BE8', '#5A7BE0', '#8F6BD8', '#4F8FD0'][i], '#fff', 1.5));
        const style = { size: 20, weight: 800, color: colors.yellow };
        if (raw < 0.02) text(ctx, 'c²', ...at([side / 2, side / 2]), style);
        if (raw > 0.98) {
            text(ctx, 'a²', ...at([a / 2, b + a / 2]), style);
            text(ctx, 'b²', ...at([a + b / 2, b / 2]), style);
        }
        text(ctx, 'a', ...at([a / 2, 0]).map((v, i) => v + (i ? 13 : 0)), { color: colors.muted });
        text(ctx, 'b', ...at([a + b / 2, 0]).map((v, i) => v + (i ? 13 : 0)), { color: colors.muted });
    }

    return {
        change: describe,
        draw(ctx, width, height) { (params.view === 'proof' ? proof : squares)(ctx, width, height); },
    };
}
