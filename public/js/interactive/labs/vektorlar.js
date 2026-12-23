/** Vektorlarni qo'shish va ayirish: uchlarini surish mumkin. */
export default function vectors({ params, labels, readout, format, set, colors, line, circle, text, arrow }) {
    let held = null;
    let extent = 8;

    const result = () => {
        const sign = params.operation === 'sum' ? 1 : -1;
        return [params.ax + sign * params.bx, params.ay + sign * params.by];
    };
    const pair = ([x, y]) => `(${format(x)}; ${format(y)})`;
    function describe() {
        const { ax, ay, bx, by } = params;
        const [la, lb] = [Math.hypot(ax, ay), Math.hypot(bx, by)];
        const dot = ax * bx + ay * by;
        readout('result', pair(result()));
        readout('length', format(Math.hypot(...result())));
        readout('lengths', `${format(la)}; ${format(lb)}`);
        readout('dot', format(dot));
        readout('angle', la && lb ? `${format((Math.acos(Math.max(-1, Math.min(1, dot / la / lb))) * 180) / Math.PI, 1)}°` : labels.undefined);
    }
    describe();

    const layout = (width, height) => ({ unit: Math.min(width, height) / 2 / extent, cx: width / 2, cy: height / 2 });

    return {
        freeDrag: true,
        change: describe,
        drag(x, y, width, height) {
            const { unit, cx, cy } = layout(width, height);
            const point = [(x - cx) / unit, (cy - y) / unit];
            if (!held) {
                const near = [['a', params.ax, params.ay], ['b', params.bx, params.by]]
                    .map(([name, vx, vy]) => [name, Math.hypot(vx - point[0], vy - point[1])])
                    .sort((p, q) => p[1] - q[1])[0];
                held = near[1] * unit < 44 ? near[0] : 'none';
            }
            if (held === 'none') return;
            ['x', 'y'].forEach((axis, i) => set(held + axis, Math.max(-6, Math.min(6, Math.round(point[i] * 2) / 2))));
            describe();
        },
        drop() { held = null; },
        draw(ctx, width, height) {
            const [rx, ry] = result();
            /* Surish paytida masshtab o'zgarmaydi, aks holda uchi barmoqdan qochadi. */
            if (!held) extent += (Math.max(7, Math.abs(rx) + 1.5, Math.abs(ry) + 1.5) - extent) * 0.15;
            const { unit, cx, cy } = layout(width, height);
            const at = (x, y) => [cx + x * unit, cy - y * unit];
            for (let i = -Math.ceil(cx / unit); i <= cx / unit; i++) line(ctx, [[cx + i * unit, 0], [cx + i * unit, height]], colors.grid, 1);
            for (let i = -Math.ceil(cy / unit); i <= cy / unit; i++) line(ctx, [[0, cy + i * unit], [width, cy + i * unit]], colors.grid, 1);
            line(ctx, [[0, cy], [width, cy]], colors.axis, 1.5);
            line(ctx, [[cx, 0], [cx, height]], colors.axis, 1.5);
            const { ax, ay, bx, by } = params;
            const sign = params.operation === 'sum' ? 1 : -1;
            const [a, b, r, o] = [at(ax, ay), at(bx, by), at(rx, ry), at(0, 0)];
            if (params.parallelogram) {
                line(ctx, [a, r, at(sign * bx, sign * by)], colors.muted, 2, [6, 6]);
                if (sign < 0) { line(ctx, [o, at(-bx, -by)], colors.green, 2, [3, 6]); line(ctx, [b, a], colors.yellow, 2, [3, 6]); }
            }
            const label = (point, name, color) => {
                const [dx, dy] = [point[0] - cx, point[1] - cy];
                const size = Math.hypot(dx, dy) || 1;
                text(ctx, name, point[0] + (dx / size) * 16, point[1] + (dy / size) * 16, { color, size: 16, weight: 800 });
            };
            arrow(ctx, ...o, ...r, colors.yellow, 4);
            arrow(ctx, ...o, ...a, colors.blue, 3.5);
            arrow(ctx, ...o, ...b, colors.green, 3.5);
            circle(ctx, ...a, 9, 'rgba(90, 169, 255, .3)');
            circle(ctx, ...b, 9, 'rgba(95, 211, 141, .3)');
            if (rx || ry) label(r, sign > 0 ? 'a + b' : 'a − b', colors.yellow);
            label(a, 'a', colors.blue);
            label(b, 'b', colors.green);
        },
    };
}
