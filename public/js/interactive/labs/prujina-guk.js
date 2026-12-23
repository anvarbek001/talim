/** Guk qonuni: prujina cho'zilishi yukka proporsional; ketma-ket va parallel ulash. */
export default function hooke({ params, labels, readout, format, colors, line, circle, text, rect, axes, arrow }) {
    let shown = 0;
    let speed = 0;
    const G = 9.81;
    const stiffness = () => ({ one: 1, series: 0.5, parallel: 2 }[params.link] * params.stiffness);
    const stretch = () => (params.mass * G) / stiffness();
    const describe = () => { readout('weight', `${format(params.mass * G, 1)} N`); readout('total', `${format(stiffness(), 0)} N/m`); readout('stretch', `${format(stretch() * 100, 1)} cm`); readout('energy', `${format((stiffness() * stretch() ** 2) / 2, 2)} J`); };
    describe();
    const spring = (ctx, x, y1, y2, w) => { const turns = 9; const points = [[x, y1], [x, y1 + 6]]; for (let i = 0; i <= turns * 2; i++) points.push([x + (i % 2 ? w : -w), y1 + 8 + ((y2 - y1 - 16) * i) / (turns * 2)]); points.push([x, y2 - 6], [x, y2]); line(ctx, points, '#C6D0E6', 2.5); };
    return {
        change: describe,
        step(dt) { speed += ((stretch() - shown) * 60 - speed * 5) * dt; shown += speed * dt; },
        draw(ctx, width, height) {
            const x = width * 0.27;
            const unit = height * 0.42 / 1;
            const scale = Math.min(1, 1 / Math.max(1, stretch() * 1.02));
            const pull = Math.max(0, shown) * unit * scale;
            const top = 26;
            rect(ctx, width * 0.06, top - 12, width * 0.42, 12, '#8E99C7', { radius: 3 });
            const rest = height * 0.2;
            const end = top + rest + pull;
            if (params.link === 'parallel') { spring(ctx, x - 24, top, end, 9); spring(ctx, x + 24, top, end, 9); line(ctx, [[x - 30, end], [x + 30, end]], '#C6D0E6', 4); }
            else if (params.link === 'series') { const mid = top + (end - top) / 2; spring(ctx, x, top, mid, 10); circle(ctx, x, mid, 4, colors.yellow); spring(ctx, x, mid, end, 10); } else spring(ctx, x, top, end, 11);
            const side = 26 + Math.cbrt(params.mass) * 14;
            rect(ctx, x - side / 2, end, side, side, colors.orange, { radius: 5 });
            text(ctx, `${format(params.mass)} kg`, x, end + side / 2, { size: 11.5, color: '#10142A', weight: 800 });
            arrow(ctx, x + side / 2 + 10, end + 4, x + side / 2 + 10, end + 34, colors.red); arrow(ctx, x + side / 2 + 10, end - 4, x + side / 2 + 10, end - 34, colors.green);
            text(ctx, 'P', x + side / 2 + 23, end + 22, { size: 12, color: colors.red }); text(ctx, 'F', x + side / 2 + 23, end - 24, { size: 12, color: colors.green });
            line(ctx, [[width * 0.05, top + rest], [width * 0.05, end]], colors.yellow, 2); line(ctx, [[width * 0.03, top + rest], [x - 34, top + rest]], colors.yellow, 1, [4, 4]);
            text(ctx, 'Δx', width * 0.05 + 12, (top + rest + end) / 2, { size: 12, color: colors.yellow });
            const area = [width * 0.62, 50, width - 22, height - 92];
            const maxX = Math.max(0.2, stretch() * 1.25);
            const at = axes(ctx, area, { x: 'Δx, m', y: 'F, N', maxX, maxY: 35 });
            line(ctx, [at(0, 0), at(Math.min(maxX, 35 / stiffness()), Math.min(35, stiffness() * maxX))], colors.cyan, 2.5);
            const now = at(stretch(), params.mass * G);
            line(ctx, [[now[0], area[3]], now, [area[0], now[1]]], 'rgba(255, 209, 92, .6)', 1.5, [4, 4]);
            circle(ctx, ...now, 6, colors.yellow);
            text(ctx, format(stretch(), 2), now[0] - 6, area[3] - 9, { size: 10.5, align: 'right', color: colors.yellow }); text(ctx, format(params.mass * G, 0), area[0] - 5, now[1], { size: 10.5, align: 'right', color: colors.yellow });
        },
    };
}
