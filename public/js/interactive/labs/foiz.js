/** Foiz: butunning yuzdan bir bo'lagi; chegirma va ustama hisobi. */
export default ({ params, labels, readout, info, format, text, rect, colors }) => {
    let clock = 0; const part = () => (params.price * params.percent) / 100; const refresh = () => { const { price, percent } = params; readout('one', `${format(price / 100)}`); readout('part', `${format(part())}`); readout('result', params.task === 'off' ? `${price} − ${format(part())} = ${format(price - part())}` : `${price} + ${format(part())} = ${format(price + part())}`); info(`${percent}% = ${percent}/100 = ${format(percent / 100)}`, labels.notes[params.task]); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const { price, percent } = params; const s = Math.min(w * 0.44, h * 0.62); const [x, y, u] = [w * 0.05, h * 0.09, s / 10]; const seen = Math.min(percent, clock * 60); for (let i = 0; i < 100; i++) rect(ctx, x + (i % 10) * u + 1.5, y + Math.floor(i / 10) * u + 1.5, u - 3, u - 3, i < seen ? colors.yellow : 'rgba(142, 153, 199, .18)', { radius: 3 }); text(ctx, `${percent}%`, x + s / 2, y + s + 26, { size: 27, weight: 800, color: colors.yellow });
            const off = params.task === 'off'; const [bx, bw, low, top] = [w * 0.6, w * 0.13, h * 0.7, h * 0.14]; const most = off ? price : price * 2; const tall = (v) => ((low - top) * v) / most; const k = Math.min(1, clock / 1.6); rect(ctx, bx, low - tall(price), bw, tall(price), colors.blue, { radius: 6 }); const end = off ? price - part() * k : price + part() * k; rect(ctx, bx + w * 0.19, low - tall(end), bw, tall(end), off ? colors.green : colors.orange, { radius: 6 }); if (off) rect(ctx, bx + w * 0.19, low - tall(price), bw, tall(price - end), 'rgba(255, 107, 107, .3)', { stroke: colors.red }); else rect(ctx, bx + w * 0.19, low - tall(end), bw, tall(end - price), 'rgba(255, 209, 92, .8)'); text(ctx, price, bx + bw / 2, low + 20, { size: 18, weight: 800, color: colors.blue }); text(ctx, format(end, 1), bx + w * 0.19 + bw / 2, low + 20, { size: 18, weight: 800, color: off ? colors.green : colors.orange });
        },
    };
};
