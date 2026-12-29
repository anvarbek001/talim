/** Elektrmanfiylik: ikki atom umumiy elektron juftni o'ziga tortadi. */
const EN = { K: 0.82, Na: 0.93, H: 2.2, C: 2.55, Br: 2.96, N: 3.04, Cl: 3.16, O: 3.44, F: 3.98 };
export default ({ params, labels, readout, info, format, atoms, ball, circle, line, arrow, text, rect, colors }) => {
    let [clock, shift] = [0, 0];
    const gap = () => EN[params.second] - EN[params.first];
    const kind = () => { const d = Math.abs(gap()); return d < 0.4 ? 0 : d < 1.7 ? 1 : 2; };
    const refresh = () => { readout('values', `${format(EN[params.first])} / ${format(EN[params.second])}`); readout('gap', format(Math.abs(gap()))); readout('kind', labels.kinds[kind()]); info(`${params.first} — ${params.second}`, labels.notes[kind()]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; shift += (Math.max(-1, Math.min(1, gap() / 1.9)) - shift) * dt * 2.5; },
        draw(ctx, w, h) {
            const [y, d, r] = [h * 0.42, Math.min(w * 0.24, 190), Math.min(w * 0.1, h * 0.13)];
            const [x1, x2] = [w / 2 - d, w / 2 + d];
            const px = w / 2 + shift * (d - r * 0.9);
            [[x1, params.first, -shift], [x2, params.second, shift]].forEach(([x, symbol, pull]) => {
                ctx.globalAlpha = 0.16 + Math.max(0, pull) * 0.2;
                circle(ctx, x, y, r * (1.55 + pull * 0.45), pull >= 0 ? colors.blue : colors.red);
                ctx.globalAlpha = 1;
                ball(ctx, x, y, r, atoms[symbol][0], symbol);
                text(ctx, format(EN[symbol]), x, y + r * 2.25, { size: 18, weight: 800, color: colors.muted });
                if (Math.abs(pull) > 0.18) text(ctx, kind() === 2 ? (pull > 0 ? '−' : '+') : pull > 0 ? 'δ−' : 'δ+', x, y - r * 1.75, { size: 24, weight: 800, color: pull > 0 ? colors.blue : colors.red });
            });
            line(ctx, [[x1 + r, y], [x2 - r, y]], 'rgba(200, 210, 255, .4)', 3, [5, 6]);
            [0, 1].forEach((i) => { const a = clock * 3 + i * Math.PI; circle(ctx, px + Math.cos(a) * 9, y + Math.sin(a) * 17, 8, i ? colors.cyan : colors.yellow, '#FFFFFF', 1.5); });
            if (Math.abs(shift) > 0.08) arrow(ctx, w / 2, y - 52, w / 2 + shift * d * 0.8, y - 52, colors.yellow, 4);
            const [l, bw] = [w * 0.12, w * 0.62];
            const by = h - 50;
            [['#5FD38D', 0, 0.4], ['#FFD15C', 0.4, 1.7], ['#FF6B6B', 1.7, 3.2]].forEach(([tint, a, b], i) => { rect(ctx, l + (a / 3.2) * bw, by, ((b - a) / 3.2) * bw - 2, 11, tint, { radius: 4 }); if (w > 520 || i) text(ctx, labels.short[i], l + ((a + b) / 6.4) * bw, by + 24, { size: 11, color: colors.muted }); });
            circle(ctx, l + (Math.abs(gap()) / 3.2) * bw, by + 5.5, 9, '#FFFFFF', '#10142A', 3);
        },
    };
};
