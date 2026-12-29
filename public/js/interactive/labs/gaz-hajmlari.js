/** Gazlar hajmiy nisbati: kichik butun sonlar qonuni bo'yicha qancha gaz qoladi. */
const RUNS = { water: ['H2', 'O2', 'H2O', 2, 1, 2], hcl: ['H2', 'Cl2', 'HCl', 1, 1, 2], co: ['CO', 'O2', 'CO2', 2, 1, 2], ammonia: ['H2', 'N2', 'NH3', 3, 1, 2] };
export default ({ params, labels, readout, info, format, formula, rect, line, text, circle, colors }) => {
    let [clock, t] = [0, 0];
    const solve = () => { const [a, b, c, x, y, z] = RUNS[params.reaction]; const n = Math.min(params.first / x, params.second / y); return { a, b, c, x, y, z, n, left: [params.first - n * x, params.second - n * y], made: n * z }; };
    const refresh = () => {
        const { a, b, c, x, y, z, left, made } = solve();
        const one = (k) => (k > 1 ? k : '');
        readout('product', `${format(made, 1)} L ${formula(c)}`);
        readout('rest', left[0] > 0.01 ? `${format(left[0], 1)} L ${formula(a)}` : left[1] > 0.01 ? `${format(left[1], 1)} L ${formula(b)}` : labels.none);
        info(formula(`${one(x)}${a} + ${one(y)}${b} → ${one(z)}${c}`), `${labels.ratio} ${x} : ${y} : ${z}. ${labels.note}`);
    };
    refresh();
    return {
        change() { t = 0; refresh(); },
        action() { t = 0; },
        step(dt) { clock += dt; t += dt; },
        draw(ctx, w, h) {
            const { a, b, c, left, made } = solve();
            const p = Math.min(1, Math.max(0, (t - 0.8) / 2.6));
            const [top, floor] = [54, h - 86];
            const step = w / 3;
            const cw = Math.min(step * 0.5, 110);
            [[a, params.first + (left[0] - params.first) * p, colors.cyan], [b, params.second + (left[1] - params.second) * p, colors.red], [c, made * p, colors.green]].forEach(([name, volume, tint], i) => {
                const x = step * (i + 0.5) - cw / 2;
                const tall = (volume / 24) * (floor - top);
                rect(ctx, x, top, cw, floor - top, 'rgba(255, 255, 255, .05)', { radius: 8, stroke: '#9FB0E0' });
                ctx.globalAlpha = 0.35; rect(ctx, x + 2, floor - tall, cw - 4, tall, tint, { radius: 6 }); ctx.globalAlpha = 1;
                rect(ctx, x - 3, floor - tall - 7, cw + 6, 8, '#AEB8D6', { radius: 3 });
                for (let k = 0; k < volume * 3; k++) circle(ctx, x + 9 + ((k * 0.7549 + Math.sin(clock * 1.2 + k) * 0.03 + 1) % 1) * (cw - 18), floor - 7 - ((k * 0.5698) % 1) * Math.max(0, tall - 14) + Math.sin(clock * 2 + k * 2) * 2, 4, tint);
                for (let v = 0; v <= 24; v += 4) line(ctx, [[x, floor - (v / 24) * (floor - top)], [x + 9, floor - (v / 24) * (floor - top)]], 'rgba(220, 230, 255, .5)', 1);
                text(ctx, formula(name), x + cw / 2, floor + 20, { size: 18, weight: 800, color: tint });
                text(ctx, `${format(volume, 1)} L`, x + cw / 2, top - 18, { size: 15, weight: 800 });
            });
            text(ctx, '+', step, (top + floor) / 2, { size: 30, weight: 800 });
            text(ctx, '→', step * 2, (top + floor) / 2, { size: 30, weight: 800, color: colors.yellow });
        },
    };
};
