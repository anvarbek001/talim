/** Oksidlanish darajasi: birikmadagi zaryadlar yig'indisi nolga teng. [belgi, soni, darajasi]. */
const LIST = { h2o: [['H', 2, 1], ['O', 1, -2]], h2so4: [['H', 2, 1], ['S', 1, 6], ['O', 4, -2]], kmno4: [['K', 1, 1], ['Mn', 1, 7], ['O', 4, -2]], nh3: [['N', 1, -3], ['H', 3, 1]], hno3: [['H', 1, 1], ['N', 1, 5], ['O', 3, -2]], fe2o3: [['Fe', 2, 3], ['O', 3, -2]], o2: [['O', 2, 0]], h2o2: [['H', 2, 1], ['O', 2, -1]] };
const sign = (n) => (n > 0 ? `+${n}` : n < 0 ? `−${-n}` : '0');
export default ({ params, labels, readout, info, optionLabel, atoms, ball, rect, line, text, colors }) => {
    let [clock, t] = [0, 0];
    const refresh = () => {
        t = 0;
        const list = LIST[params.substance];
        readout('states', list.map(([s, , d]) => `${s}: ${sign(d)}`).join(', '));
        readout('sum', `${list.map(([, n, d]) => `${n}·(${sign(d)})`).join(' + ')} = 0`);
        info(optionLabel('substance'), labels.notes[params.substance]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; t += dt; },
        draw(ctx, w, h) {
            const list = LIST[params.substance];
            const total = list.reduce((sum, [, n]) => sum + n, 0);
            const r = Math.min(34, (w - 40) / total / 2.5);
            let i = 0;
            let level = 0;
            list.forEach(([symbol, n, d], k) => {
                for (let e = 0; e < n; e++, i++) {
                    const x = w / 2 + (i - (total - 1) / 2) * r * 2.4;
                    const y = h * 0.27 + Math.sin(clock * 2 + i) * 3;
                    ball(ctx, x, y, r, atoms[symbol][0], symbol);
                    ctx.globalAlpha = Math.min(1, Math.max(0, t - k * 0.8));
                    text(ctx, sign(d), x, y - r - 17, { size: 19, weight: 800, color: d > 0 ? colors.red : d < 0 ? colors.blue : colors.muted });
                    ctx.globalAlpha = 1;
                }
            });
            const unit = Math.min(22, (h * 0.2) / 7);
            const base = h * 0.66;
            line(ctx, [[w * 0.12, base], [w * 0.88, base]], colors.axis, 2);
            text(ctx, '0', w * 0.09, base, { size: 14, color: colors.muted });
            let step = 0;
            const all = list.reduce((sum, [, n]) => sum + n, 0);
            list.filter(([, , d]) => d > 0).concat(list.filter(([, , d]) => d < 0)).forEach(([symbol, n, d]) => {
                for (let e = 0; e < n; e++, step++) {
                    const shown = Math.min(1, Math.max(0, t * 1.5 - 1 - step * 0.35));
                    const bw = (w * 0.74) / all;
                    const x = w * 0.13 + bw * step;
                    const next = level + d * shown;
                    const [y1, y2] = [base - level * unit * 0.8, base - next * unit * 0.8];
                    rect(ctx, x + 3, Math.min(y1, y2), bw - 6, Math.abs(y1 - y2), d > 0 ? colors.red : colors.blue, { radius: 4 });
                    if (shown > 0.5) text(ctx, `${symbol} ${sign(d)}`, x + bw / 2, (y1 + y2) / 2, { size: Math.min(13, bw * 0.28), weight: 800, color: '#10142A' });
                    level = next;
                }
            });
            if (t * 1.5 > 2 + all * 0.35) text(ctx, labels.zero, w / 2, h - 34, { size: 16, weight: 800, color: colors.green });
        },
    };
};
