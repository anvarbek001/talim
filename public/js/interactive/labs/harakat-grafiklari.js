/** Harakat grafiklari: uch bosqichli yurish, x(t) va v(t) grafiklari, o'rtacha tezlik. */
const PART = 4;
export default ({ params, labels, readout, info, format, text, line, circle, arrow, rect, axes, colors }) => {
    let [clock, rest] = [0, 0];
    const speeds = () => [params.v1, params.v2, params.v3];
    const place = (t) => speeds().reduce((x, v, i) => x + v * Math.max(0, Math.min(PART, t - i * PART)), 0);
    const speedAt = (t) => speeds()[Math.min(2, Math.floor(t / PART))];
    const refresh = () => {
        const path = speeds().reduce((s, v, i) => s + Math.abs(v) * Math.max(0, Math.min(PART, clock - i * PART)), 0);
        readout('position', `${format(place(clock), 1)} m`); readout('path', `${format(path, 1)} m`); readout('average', clock > 0.1 ? `${format(path / clock, 1)} m/s` : '0 m/s');
        const v = speedAt(clock); info(`${labels.stage} ${Math.min(3, Math.floor(clock / PART) + 1)}: v = ${format(v, 1)} m/s`, v > 0 ? labels.forward : v < 0 ? labels.back : labels.stand);
    };
    refresh();
    return {
        change() { clock = 0; refresh(); },
        action() { clock = 0; refresh(); },
        step(dt) { if (clock < PART * 3) clock = Math.min(PART * 3, clock + dt); else if ((rest += dt) > 3) [clock, rest] = [0, 0]; refresh(); },
        draw(ctx, w, h) {
            const ends = [0, 4, 8, 12].map(place); const [low, high] = [Math.min(0, ...ends) - 2, Math.max(...ends, 4) + 2];
            const road = (x) => 30 + ((x - low) / (high - low)) * (w - 60); const y = h * 0.2; const v = speedAt(clock);
            line(ctx, [[20, y + 20], [w - 20, y + 20]], '#8590B2', 5); text(ctx, '0', road(0), y + 38, { size: 12, color: colors.muted });
            const x = road(place(clock)); rect(ctx, x - 22, y - 8, 44, 18, '#E0554F', { radius: 6 }); rect(ctx, x - 13, y - 20, 26, 14, '#BFD9F5', { radius: 5 }); [-12, 12].forEach((dx) => circle(ctx, x + dx, y + 12, 7, '#20263A', '#9AA6C6', 2)); arrow(ctx, x, y - 32, x + v * 13, y - 32, colors.yellow, 3);
            const wide = w > 560; const top = h * 0.4;
            const boxes = wide ? [[40, top, w * 0.46, h - 66], [w * 0.55, top, w - 24, h - 66]] : [[34, top, w - 20, h * 0.61], [34, h * 0.72, w - 20, h - 62]];
            const ax = axes(ctx, boxes[0], { x: 't, s', y: 'x, m', maxX: 12, minY: low, maxY: high }); const av = axes(ctx, boxes[1], { x: 't, s', y: 'v, m/s', maxX: 12, minY: -4, maxY: 7 });
            const marks = [0, 4, 8, 12].filter((t) => t < clock).concat(clock); line(ctx, marks.map((t) => ax(t, place(t))), colors.cyan, 3.5); circle(ctx, ...ax(clock, place(clock)), 6, colors.yellow);
            speeds().forEach((s, i) => { const to = Math.min(clock, (i + 1) * PART); if (to <= i * PART) return; const [a, b] = [av(i * PART, 0), av(to, s)]; rect(ctx, a[0], Math.min(a[1], b[1]), b[0] - a[0], Math.abs(b[1] - a[1]), 'rgba(95, 211, 141, .28)'); line(ctx, [av(i * PART, s), b], colors.green, 3.5); });
        },
    };
};
