/** Metallarning standart elektrod potensiallari: ikki metall tanlanadi, elektron kichik potensialdan kattasiga oqadi. */
const E0 = { K: -2.93, Ca: -2.87, Na: -2.71, Mg: -2.37, Al: -1.66, Zn: -0.76, Fe: -0.44, Ni: -0.26, Pb: -0.13, H: 0, Cu: 0.34, Ag: 0.8, Au: 1.5 };
const TINT = { K: '#B08CFF', Ca: '#9BE0B0', Na: '#C79BFF', Mg: '#A8E05F', Al: '#C6D0E6', Zn: '#A9B4D0', Fe: '#E08A4A', Ni: '#7CC6A4', Pb: '#8C93A8', H: '#F4F6FF', Cu: '#E39A62', Ag: '#DDE4F2', Au: '#F2C230' };
export default ({ params, labels, readout, info, format, line, circle, rect, ball, text, arrow, colors }) => {
    let clock = 0;
    const refresh = () => {
        const [a, b] = [params.first, params.second];
        const [anode, cathode] = E0[a] <= E0[b] ? [a, b] : [b, a];
        const sign = (v) => `${v > 0 ? '+' : ''}${format(v)} V`;
        readout('first', `${a}: ${sign(E0[a])}`); readout('second', `${b}: ${sign(E0[b])}`); readout('emf', `${format(E0[cathode] - E0[anode])} V`);
        info(a === b ? labels.same : `${anode} → ${cathode}`, a === b ? labels.sameNote : `${anode} — ${labels.anode}; ${cathode} — ${labels.cathode}. ${labels.note}`);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const y = h * 0.66;
            const at = (v) => 26 + ((v + 3.1) / 4.8) * (w - 52);
            line(ctx, [[20, y], [w - 20, y]], colors.axis, 3);
            Object.entries(E0).forEach(([symbol, v], i) => {
                const on = symbol === params.first || symbol === params.second;
                const drop = i % 3;
                line(ctx, [[at(v), y], [at(v), y + 16 + drop * 22]], on ? colors.yellow : 'rgba(160, 180, 240, .4)', on ? 3 : 1.2);
                ball(ctx, at(v), y + 24 + drop * 22, on ? 13 : 9.5, TINT[symbol], ''); text(ctx, symbol, at(v), y + 24 + drop * 22, { size: on ? 12 : 9.5, weight: 800, color: '#10142A' });
            });
            [-3, -2, -1, 0, 1].forEach((v) => { line(ctx, [[at(v), y - 6], [at(v), y + 6]], '#FFFFFF', 2); text(ctx, format(v), at(v), y - 17, { size: 12, color: colors.muted }); });
            const [a, b] = E0[params.first] <= E0[params.second] ? [params.first, params.second] : [params.second, params.first];
            const [x1, x2, top] = [w * 0.27, w * 0.73, 40];
            const tall = h * 0.3;
            line(ctx, [[x1, top + 14], [x1, top - 14], [x2, top - 14], [x2, top + 14]], '#7F8AB0', 4);
            [[x1, a, '−'], [x2, b, '+']].forEach(([x, symbol, pole]) => { rect(ctx, x - 62, top + tall * 0.42, 124, tall * 0.64, 'rgba(90, 169, 255, .25)', { radius: 10, stroke: '#C9D3F5' }); rect(ctx, x - 15, top + 10, 30, tall * 0.84, TINT[symbol], { radius: 4 }); text(ctx, symbol, x, top + tall * 0.34, { size: 15, weight: 800, color: '#10142A' }); text(ctx, pole, x - 40, top + 14, { size: 24, weight: 800, color: pole === '+' ? colors.red : colors.blue }); });
            circle(ctx, w / 2, top - 6, 30, '#10142A', colors.yellow, 3);
            const emf = E0[b] - E0[a];
            text(ctx, `${format(emf)} V`, w / 2, top - 5, { size: 14, weight: 800, color: colors.yellow });
            if (emf > 0) { for (let i = 0; i < 9; i++) { const t = (clock * (0.08 + emf * 0.06) + i / 9) % 1; const x = x1 + (x2 - x1) * t; if (Math.abs(x - w / 2) > 32) circle(ctx, x, top - 14, 5, colors.cyan, '#FFFFFF', 1); } arrow(ctx, at(E0[a]), y - 34, at(E0[b]), y - 34, colors.cyan, 3); }
        },
    };
};
