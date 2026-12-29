/** Element massa ulushi: moddaning massasi elementlar orasida qanday bo'linadi. */
const MIX = { h2o: [['H', 1, 2], ['O', 16, 1]], co2: [['C', 12, 1], ['O', 16, 2]], caco3: [['Ca', 40, 1], ['C', 12, 1], ['O', 16, 3]], fe2o3: [['Fe', 56, 2], ['O', 16, 3]], fe3o4: [['Fe', 56, 3], ['O', 16, 4]], nh4no3: [['N', 14, 2], ['H', 1, 4], ['O', 16, 3]], h2so4: [['H', 1, 2], ['S', 32, 1], ['O', 16, 4]] };
export default ({ params, labels, readout, info, optionLabel, format, atoms, ball, rect, text, colors }) => {
    let [clock, grown] = [0, 0];
    const total = () => MIX[params.substance].reduce((sum, [, m, n]) => sum + m * n, 0);
    const refresh = () => {
        const list = [...MIX[params.substance]].sort((a, b) => b[1] * b[2] - a[1] * a[2]);
        const [symbol, m, n] = list[0];
        readout('molar', String(total()));
        readout('most', `${symbol}: ${format((m * n * 100) / total(), 1)}%`);
        readout('mass', `${format((params.mass * m * n) / total(), 1)} g ${symbol}`);
        info(optionLabel('substance'), `${labels.count}: ${MIX[params.substance].map(([s, a, k]) => `w(${s}) = ${a} · ${k} / ${total()} = ${format((a * k * 100) / total(), 1)}%`).join('; ')}.`);
    };
    refresh();
    return {
        change(id) { if (id === 'substance') grown = 0; refresh(); },
        step(dt) { clock += dt; grown = Math.min(1, grown + dt * 0.7); },
        draw(ctx, w, h) {
            const list = MIX[params.substance];
            const [x, y, bw, bh] = [w * 0.12, 26, w * 0.26, h - 100];
            rect(ctx, x, y, bw, bh, 'rgba(255, 255, 255, .06)', { radius: 14, stroke: '#C9D3F5' });
            let floor = y + bh;
            list.forEach(([symbol, m, n], i) => {
                const share = (m * n) / total();
                const tall = bh * share * grown;
                floor -= tall;
                rect(ctx, x + 3, floor, bw - 6, Math.max(2, tall - 2), atoms[symbol][0], { radius: 7 });
                if (tall > 20) text(ctx, `${symbol} ${format(share * 100, 1)}%`, x + bw / 2, floor + tall / 2, { size: 14, weight: 800, color: '#10142A' });
                const ty = y + (bh * (i + 0.5)) / list.length;
                for (let k = 0; k < n; k++) ball(ctx, w * 0.48 + k * Math.min(40, w * 0.075), ty - 12 + Math.sin(clock * 2.4 + k + i) * 3, Math.min(18, w * 0.034) * (symbol === 'H' ? 0.75 : 1), atoms[symbol][0], symbol);
                text(ctx, `${n} · ${m} = ${n * m}   →   ${format(params.mass * share * grown, 1)} g`, w * 0.46, ty + 20, { size: w > 560 ? 14 : 11.5, align: 'left' });
            });
            text(ctx, `${format(params.mass, 0)} g`, x + bw / 2, h - 52, { size: 17, weight: 800, color: colors.yellow });
        },
    };
};
