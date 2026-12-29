/** Proporsiya: chetki va o'rta hadlar ko'paytmasi teng; noma'lum had topiladi. */
export default ({ params, labels, readout, info, format, text, arrow, rect, fraction, colors }) => {
    let clock = 0; const x = () => (params.b * params.c) / params.a; const refresh = () => { const { a, b, c } = params; readout('answer', `x = ${b} · ${c} : ${a} = ${format(x())}`); readout('outer', `${a} · ${format(x())} = ${format(a * x())}`); readout('inner', `${b} · ${c} = ${b * c}`); info(`${a} : ${b} = ${c} : x`, labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock = (clock + dt) % 8; },
        draw(ctx, w, h) {
            const { a, b, c } = params; const s = Math.min(52, w * 0.1); const [lx, rx, y] = [w * 0.3, w * 0.7, h * 0.23]; const found = clock > 4.5; fraction(ctx, a, b, lx, y, { size: s }); text(ctx, '=', w / 2, y, { size: s, weight: 800 }); fraction(ctx, c, found ? format(x(), 1) : 'x', rx, y, { size: s, color: colors.yellow }); const go = (from, to, tint, start) => { const k = Math.max(0, Math.min(1, (clock - start) / 0.9)); if (k) arrow(ctx, ...from, from[0] + (to[0] - from[0]) * k, from[1] + (to[1] - from[1]) * k, tint, 5); }; go([lx + s * 0.75, y - s * 0.55], [rx - s * 0.75, y + s * 0.6], colors.cyan, 0.6); go([lx + s * 0.75, y + s * 0.6], [rx - s * 0.75, y - s * 0.55], colors.orange, 1.6); if (clock > 2.6) { text(ctx, `${a} · x`, w * 0.33, h * 0.49, { size: 27, weight: 800, color: colors.cyan }); text(ctx, '=', w * 0.5, h * 0.49, { size: 27, weight: 800 }); text(ctx, `${b} · ${c}`, w * 0.67, h * 0.49, { size: 27, weight: 800, color: colors.orange }); }
            const most = Math.max(a, c) * 1.1; const [l, long] = [w * 0.2, w * 0.72]; [[a, b, h * 0.62], [c, x(), h * 0.75]].forEach(([n, m, by], i) => { const k = i ? Math.min(1, Math.max(0, clock - 4)) : 1; rect(ctx, l, by, (long * n) / most, 24, i ? colors.green : colors.purple, { radius: 5 }); text(ctx, `${n} kg`, l - 34, by + 12, { size: 16, weight: 800 }); if (k) text(ctx, `${format(m, 1)} ${labels.money}`, l + 12, by + 12, { size: 15, weight: 800, align: 'left', color: '#10142A' }); }); if (found) text(ctx, `x = ${format(x())}`, w * 0.43, h * 0.91, { size: 26, weight: 800, color: colors.yellow });
        },
    };
};
