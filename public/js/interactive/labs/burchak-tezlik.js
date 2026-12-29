/** Chiziqli va burchak tezlik: bitta diskda burchak tezlik bir xil, chetdagi nuqta esa tezroq. */
export default ({ params, labels, readout, info, format, text, line, circle, arrow, shape, ball, colors }) => {
    let angle = 0; const EDGE = 50;
    const omega = () => 2 * Math.PI * params.frequency;
    const refresh = () => { readout('omega', `${format(omega())} rad/s`); readout('period', `${format(1 / params.frequency)} s`); readout('inner', `${format((omega() * params.radius) / 100)} m/s`); readout('edge', `${format((omega() * EDGE) / 100)} m/s`); info(`v = ω · r = ${format(omega())} · ${format(params.radius / 100)} = ${format((omega() * params.radius) / 100)} m/s`, labels.note); };
    refresh();
    return {
        change: refresh,
        step(dt) { angle += omega() * dt; },
        draw(ctx, w, h) {
            const R = Math.min(w * 0.33, h * 0.36); const [x, y] = [w / 2, h * 0.47];
            circle(ctx, x, y, R, '#26325E', '#8FA0D8', 5);
            for (let i = 0; i < 8; i++) { const a = angle + (i * Math.PI) / 4; line(ctx, [[x, y], [x + Math.cos(a) * R, y + Math.sin(a) * R]], 'rgba(159, 192, 255, .22)', 2); }
            shape(ctx, [[x, y], ...Array.from({ length: 13 }, (_, i) => [x + Math.cos(angle - (i / 12) * 0.7) * R, y + Math.sin(angle - (i / 12) * 0.7) * R])], 'rgba(255, 209, 92, .22)');
            [[params.radius / EDGE, colors.green], [1, colors.red]].forEach(([k, tint]) => { const r = R * k; const [px, py] = [x + Math.cos(angle) * r, y + Math.sin(angle) * r]; circle(ctx, x, y, r, null, tint, 1.5); const v = Math.min(omega() * k * 14, R * 0.75); arrow(ctx, px, py, px - Math.sin(angle) * v, py + Math.cos(angle) * v, tint, 4); ball(ctx, px, py, 11, tint); });
            circle(ctx, x, y, 7, '#FFFFFF'); text(ctx, `ω = ${format(omega())} rad/s`, w * 0.42, h - 34, { size: 19, weight: 800, color: colors.yellow });
        },
    };
};
