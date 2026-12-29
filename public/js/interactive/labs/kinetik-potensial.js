/** Potensial va kinetik energiya: uchayotgan dronning balandligi va tezligi. */
export default ({ params, labels, readout, info, format, text, line, arrow, rect, colors }) => {
    let [clock, way, y] = [0, 0, 0.5];
    const energies = () => [params.mass * 9.81 * params.height, (params.mass * params.speed ** 2) / 2];
    const refresh = () => { const [p, k] = energies(); readout('potential', `${format(p, 0)} J`); readout('kinetic', `${format(k, 0)} J`); readout('total', `${format(p + k, 0)} J`); info(p > k ? labels.titles[0] : labels.titles[1], params.speed === 0 ? labels.still : labels.note); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; way += params.speed * dt * 14; y += (params.height / 50 - y) * Math.min(1, dt * 3); },
        draw(ctx, w, h) {
            const base = h - 60; rect(ctx, 0, 0, w, base, '#1E3A6B'); rect(ctx, 0, base, w, 60, '#3F6B4A');
            for (let i = 0; i < 7; i++) { const x = (((i * 170 - way) % 1190) + 1190) % 1190 - 80; const tall = 30 + ((i * 37) % 50); rect(ctx, x, base - tall, 44, tall, '#34497E'); rect(ctx, x + 60, base - tall * 0.6, 30, tall * 0.6, '#2C3F6E'); }
            const [x, dy] = [w * 0.3, base - 26 - y * (base - 100) + Math.sin(clock * 3) * 3]; const s = 0.7 + params.mass / 14;
            line(ctx, [[x, dy + 16 * s], [x, base]], colors.green, 2, [6, 5]); text(ctx, `h = ${params.height} m`, x + 12, (dy + base) / 2 + 10, { size: 14, align: 'left', color: colors.green });
            line(ctx, [[x - 40 * s, dy - 8 * s], [x + 40 * s, dy - 8 * s]], '#C9D3F5', 5); rect(ctx, x - 20 * s, dy - 10 * s, 40 * s, 24 * s, '#5A6BE8', { radius: 8 }); [-40, 40].forEach((dx) => { const spin = Math.abs(Math.cos(clock * 24)) * 20 * s; line(ctx, [[x + dx * s - spin, dy - 14 * s], [x + dx * s + spin, dy - 14 * s]], '#FFFFFF', 3); });
            if (params.speed) arrow(ctx, x + 44 * s, dy, x + 44 * s + params.speed * 4, dy, colors.yellow, 4);
            const [p, k] = energies(); const most = 5000; const bx = w * 0.72; [[p, colors.green, 'Eₚ'], [k, colors.yellow, 'Eₖ'], [p + k, colors.cyan, 'E']].forEach(([value, tint, name], i) => { const tall = Math.min(1, value / most) * (base - 90); const cx = bx + i * Math.min(56, w * 0.09); rect(ctx, cx - 14, base - tall, 28, tall, tint, { radius: [5, 5, 0, 0] }); text(ctx, name, cx, base + 16, { size: 15, weight: 800, color: tint }); });
        },
    };
};
