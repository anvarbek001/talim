/** Element tabiatda: tanlangan joyning tarkibi (massa ulushi, %) va unda element qancha. data.shares[joy] = { belgi: foiz }. */
const TINT = { O: '#FF5F6B', H: '#E8ECFF', Si: '#D9B98A', Al: '#C6D0E6', Fe: '#E08A4A', Ca: '#9BE0B0', N: '#6C8BFF', C: '#7E8AB0', He: '#FFD15C', Ar: '#B79CFF', Cl: '#5FD38D', Na: '#C79BFF', '…': '#59648F' };
export default ({ params, labels, data, readout, info, optionLabel, format, atoms, ball, circle, line, text, rect, molecule, colors }) => {
    let clock = 0;
    let grown = 0;
    const refresh = () => {
        grown = 0;
        readout('share', `${format(data.shares[params.place][data.element] ?? 0)}%`);
        info(optionLabel('place'), labels.notes[params.place]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; grown = Math.min(1, grown + dt * 0.8); },
        draw(ctx, w, h) {
            const wide = w > 560;
            const [x, y, r] = [wide ? w * 0.3 : w * 0.34, h * 0.47, Math.min(h * 0.33, w * (wide ? 0.22 : 0.27))];
            const list = Object.entries(data.shares[params.place]);
            let from = -Math.PI / 2;
            list.forEach(([symbol, share]) => {
                const to = from + (share / 100) * Math.PI * 2 * grown;
                const own = symbol === data.element;
                ctx.beginPath();
                ctx.arc(x, y, r * (own ? 1.07 : 1), from, to);
                ctx.arc(x, y, r * 0.56, to, from, true);
                ctx.closePath();
                ctx.fillStyle = TINT[symbol] ?? '#8E99C7';
                ctx.globalAlpha = own ? 1 : 0.62;
                ctx.fill();
                ctx.globalAlpha = 1;
                from = to;
            });
            const pair = [[data.element, -0.55, 0], [data.element, 0.55, 0]];
            molecule(ctx, x, y + Math.sin(clock * 2) * 4, r * 0.24, pair, { turn: Math.sin(clock) * 0.5 });
            const left = wide ? w * 0.6 : w * 0.68;
            const step = Math.min(40, (h - 90) / list.length);
            list.forEach(([symbol, share], i) => {
                const ty = h * 0.47 + (i - (list.length - 1) / 2) * step;
                circle(ctx, left, ty, 8, TINT[symbol] ?? '#8E99C7');
                text(ctx, `${symbol === '…' ? labels.other : symbol} — ${format(share * grown, share < 1 ? 2 : 1)}%`, left + 16, ty, { align: 'left', size: wide ? 16 : 10, weight: symbol === data.element ? 800 : 500, color: symbol === data.element ? colors.yellow : colors.text });
            });
        },
    };
};
