/** Trayektoriya, yo'l va ko'chish: ko'chish boshlang'ich nuqtadan oxirgisiga yo'nalgan kesma. */
const ROUTES = { line: [[0, 0], [8, 0]], corner: [[0, 0], [6, 0], [6, 8]], zigzag: [[0, 0], [3, 4], [6, 0], [9, 4]], circle: Array.from({ length: 49 }, (_, i) => [4 - 4 * Math.cos((i * Math.PI) / 24), 4 * Math.sin((i * Math.PI) / 24)]) };
export default ({ params, labels, readout, info, optionLabel, format, set, text, line, circle, arrow, ball, colors }) => {
    let wait = 0;
    const walk = () => {
        const points = ROUTES[params.route]; const parts = points.slice(1).map((p, i) => Math.hypot(p[0] - points[i][0], p[1] - points[i][1]));
        let left = (parts.reduce((a, b) => a + b, 0) * params.progress) / 100; const path = left; const trail = [points[0]];
        for (let i = 0; i < parts.length && left > 0; i++) { const k = Math.min(1, left / parts[i]); trail.push([points[i][0] + (points[i + 1][0] - points[i][0]) * k, points[i][1] + (points[i + 1][1] - points[i][1]) * k]); left -= parts[i]; }
        return { path, trail, end: trail[trail.length - 1] };
    };
    const refresh = () => { const { path, end } = walk(); readout('path', `${format(path * 10, 0)} m`); readout('shift', `${format(Math.hypot(end[0], end[1]) * 10, 0)} m`); info(optionLabel('route'), labels.notes[params.route]); };
    refresh();
    return {
        change: refresh,
        step(dt) { if (!params.auto) return; if (params.progress >= 100) { wait += dt; if (wait > 2) { wait = 0; set('progress', 0); } } else set('progress', Math.min(100, params.progress + dt * 16)); refresh(); },
        draw(ctx, w, h) {
            const cell = Math.min((w - 70) / 11, (h - 110) / 10); const [ox, oy] = [w / 2 - cell * 4.5, params.route === 'circle' ? h / 2 : h - 80]; const at = ([x, y]) => [ox + x * cell, oy - y * cell];
            for (let i = -20; i < 24; i++) { line(ctx, [[ox + i * cell, 0], [ox + i * cell, h]], colors.grid, 1); line(ctx, [[0, oy - i * cell], [w, oy - i * cell]], colors.grid, 1); }
            const { trail, end } = walk();
            line(ctx, ROUTES[params.route].map(at), 'rgba(200, 210, 255, .3)', 3, [6, 6]); line(ctx, trail.map(at), colors.cyan, 5);
            const [a, b] = [at([0, 0]), at(end)]; arrow(ctx, ...a, ...b, colors.red, 4);
            circle(ctx, ...a, 7, colors.green); ball(ctx, ...b, 13, colors.orange);
            text(ctx, labels.path, 20, 26, { align: 'left', size: 15, color: colors.cyan }); text(ctx, labels.shift, 20, 48, { align: 'left', size: 15, color: colors.red }); text(ctx, '1 = 10 m', w - 18, 26, { align: 'right', size: 12, color: colors.muted });
        },
    };
};
