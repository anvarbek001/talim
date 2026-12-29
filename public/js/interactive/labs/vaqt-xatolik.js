/** Vaqtni o'lchash: bir nechta tebranishni sanash va takrorlash tasodifiy xatolikni kamaytiradi. */
const TRUE_PERIOD = 2;
export default ({ params, labels, readout, info, format, text, line, circle, rect, axes, ball, colors }) => {
    let clock = 0;
    let results = [];
    const measure = () => { results.push(TRUE_PERIOD + ((Math.random() + Math.random() - 1) * 0.4) / params.swings); if (results.length > 20) results.shift(); refresh(); };
    const refresh = () => {
        const mean = results.reduce((a, b) => a + b, 0) / results.length;
        const spread = results.reduce((a, b) => a + Math.abs(b - mean), 0) / results.length;
        readout('last', `${format(results[results.length - 1], 3)} s`); readout('mean', `${format(mean, 3)} s`); readout('error', `±${format(spread, 3)} s (${format((spread / mean) * 100, 1)}%)`);
        info(`T = t / ${params.swings}`, params.swings >= 10 ? labels.good : labels.poor);
    };
    const restart = () => { results = []; measure(); measure(); measure(); };
    restart();
    return {
        change: restart,
        action: measure,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const [px, py, length] = [w * 0.24, 24, h * 0.46];
            const a = 0.38 * Math.cos((clock * Math.PI * 2) / TRUE_PERIOD);
            line(ctx, [[px - 40, py], [px + 40, py]], '#8FA0C8', 6); line(ctx, [[px, py], [px + Math.sin(a) * length, py + Math.cos(a) * length]], '#DCE6FF', 2); ball(ctx, px + Math.sin(a) * length, py + Math.cos(a) * length, 17, colors.orange);
            const [cx, cy, r] = [w * 0.68, h * 0.3, Math.min(w * 0.2, h * 0.24)];
            circle(ctx, cx, cy, r, '#F2F5FF', '#7C8AB8', 7); rect(ctx, cx - 7, cy - r - 17, 14, 14, '#7C8AB8');
            for (let i = 0; i < 12; i++) { const k = (i * Math.PI) / 6; line(ctx, [[cx + Math.cos(k) * r * 0.78, cy + Math.sin(k) * r * 0.78], [cx + Math.cos(k) * r * 0.9, cy + Math.sin(k) * r * 0.9]], '#3A4570', 2); }
            const hand = ((clock % 60) / 60) * Math.PI * 2 * 5 - Math.PI / 2; line(ctx, [[cx, cy], [cx + Math.cos(hand) * r * 0.74, cy + Math.sin(hand) * r * 0.74]], '#E04848', 3); circle(ctx, cx, cy, 5, '#3A4570');
            const at = axes(ctx, [34, h * 0.68, w - 24, h - 66], { x: 'T, s', minX: 1.6, maxX: 2.4 });
            [1.6, 1.8, 2, 2.2, 2.4].forEach((v) => text(ctx, format(v, 1), at(v, 0)[0], h - 52, { size: 11, color: colors.muted }));
            line(ctx, [at(TRUE_PERIOD, 0), at(TRUE_PERIOD, 1)], colors.green, 2, [5, 4]);
            results.forEach((value, i) => { const [x, y] = at(value, 0.15 + (i % 5) * 0.17); circle(ctx, x, y, i === results.length - 1 ? 7 : 5, i === results.length - 1 ? colors.yellow : colors.cyan); });
        },
    };
};
