/** Gess qonuni: boshlang'ich holatdan oxirgi holatga ikki yo'l, yig'indisi bir xil. Darajalar kJ/mol. */
const CASES = { carbon: { top: ['C + O₂', 0], middle: ['CO + ½O₂', -110.5], low: ['CO₂', -393.5] }, sulfur: { top: ['S + 1½O₂', 0], middle: ['SO₂ + ½O₂', -296.8], low: ['SO₃', -395.7] }, water: { top: ['H₂ + ½O₂', 0], middle: ['H₂O (bug‘)', -241.8], low: ['H₂O (l)', -285.8] } };
export default ({ params, labels, readout, info, optionLabel, format, line, arrow, rect, circle, text, colors }) => {
    let [clock, t] = [0, 0];
    const refresh = () => {
        t = 0;
        const { middle, low } = CASES[params.example];
        readout('direct', `${format(low[1], 1)} kJ`);
        readout('steps', `${format(middle[1], 1)} + (${format(low[1] - middle[1], 1)})`);
        readout('sum', `${format(low[1], 1)} kJ`);
        info(optionLabel('example'), params.route === 'direct' ? labels.direct : labels.steps);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; t = (t + dt * 0.28) % 1.35; },
        draw(ctx, w, h) {
            const { top, middle, low } = CASES[params.example];
            const y = (e) => 48 + (e / low[1]) * (h - 150);
            const [l, r] = [w * 0.08, w * 0.92];
            const name = (value) => value.replace('bug‘', labels.steam).replace('(l)', `(${labels.liquid})`);
            [[top, l, r, colors.orange], [low, l, r, colors.green], [middle, w * 0.56, r, colors.yellow]].forEach(([[title, e], a, b, tint], i) => { line(ctx, [[a, y(e)], [b, y(e)]], tint, 5); text(ctx, name(title), i === 2 ? (a + b) / 2 : w / 2, y(e) + (i === 1 ? 20 : -15), { size: 16, weight: 800, color: tint }); });
            const [x1, x2] = [w * 0.27, w * 0.7];
            const direct = params.route === 'direct';
            ctx.globalAlpha = direct ? 1 : 0.35;
            arrow(ctx, x1, y(0) + 6, x1, y(low[1]) - 6, colors.red, 6);
            text(ctx, `ΔH = ${format(low[1], 1)}`, x1 - 12, (y(0) + y(low[1])) / 2, { size: w > 560 ? 16 : 12, align: 'right', weight: 800 });
            ctx.globalAlpha = direct ? 0.35 : 1;
            arrow(ctx, x2, y(0) + 6, x2, y(middle[1]) - 6, colors.blue, 6);
            arrow(ctx, x2, y(middle[1]) + 6, x2, y(low[1]) - 6, colors.purple, 6);
            text(ctx, `ΔH₁ = ${format(middle[1], 1)}`, x2 - 12, (y(0) + y(middle[1])) / 2, { size: w > 560 ? 16 : 11, align: 'right', weight: 800 });
            text(ctx, `ΔH₂ = ${format(low[1] - middle[1], 1)}`, x2 + 14, (y(middle[1]) + y(low[1])) / 2, { size: w > 560 ? 16 : 11, align: 'left', weight: 800 });
            ctx.globalAlpha = 1;
            const by = y(0) + (y(low[1]) - y(0)) * Math.min(1, t);
            circle(ctx, direct ? x1 : x2, by, 12 + Math.sin(clock * 6), '#FFFFFF', direct ? colors.red : colors.blue, 4);
            rect(ctx, 16, h - 38, w * 0.6, 12, 'rgba(255, 255, 255, .1)', { radius: 6 });
            rect(ctx, 16, h - 38, w * 0.6 * Math.min(1, t), 12, colors.red, { radius: 6 });
            text(ctx, `Q = ${format(-low[1] * Math.min(1, t), 0)} kJ`, 16, h - 54, { size: 14, align: 'left', weight: 800, color: colors.red });
        },
    };
};
