/** Suvning qattiqligi: Ca²⁺ va Mg²⁺ ionlarini qaynatish, soda yoki ionit bilan yo'qotish. */
export default ({ params, labels, readout, info, optionLabel, format, swarm, ball, circle, rect, line, text, flame, colors }) => {
    let [clock, t] = [0, 0];
    const crowd = swarm(40);
    const removed = () => ({ none: 0, boil: 0.6, soda: 0.95, ionite: 1 })[params.method] * Math.min(1, t / 6);
    const left = () => params.hardness * (1 - removed());
    const refresh = () => {
        readout('now', `${format(left(), 1)} mmol/L`);
        readout('level', labels.levels[left() < 2 ? 0 : left() < 6 ? 1 : 2]);
        readout('foam', labels.foam[left() < 2 ? 0 : left() < 6 ? 1 : 2]);
        info(optionLabel('method'), labels.notes[params.method]);
    };
    refresh();
    return {
        change(id) { if (id === 'method') t = 0; refresh(); },
        step(dt) { clock += dt; const before = Math.round(left() * 10); t += dt; if (Math.round(left() * 10) !== before) refresh(); crowd.step(dt, 0.12); },
        draw(ctx, w, h) {
            const [x, y, bw, bh] = [w * 0.07, h * 0.2, w * 0.5, h * 0.54];
            rect(ctx, x, y + bh * 0.1, bw, bh * 0.9, 'rgba(70, 150, 255, .22)', { radius: [0, 0, 14, 14] });
            const total = Math.round(params.hardness * 2.4);
            const gone = Math.round(total * removed());
            crowd.each([x + 18, y + bh * 0.16, bw - 36, bh * 0.72], (item, px, py, i) => {
                if (i >= total) return;
                const mg = i % 4 === 3;
                if (i < gone) {
                    if (params.method === 'ionite') { ball(ctx, x + 14 + (i * 31) % (bw - 28), y + bh - 12, 11, mg ? '#A8E05F' : '#9BE0B0', ''); ball(ctx, px, py, 8, '#C79BFF', ''); text(ctx, 'Na⁺', px, py, { size: 7.5, color: '#10142A', weight: 800 }); } else circle(ctx, x + 10 + ((i * 0.7549) % 1) * (bw - 20), y + bh - 6 - (i % 3) * 5, 7, '#F3F5FF');
                    return;
                }
                ball(ctx, px, py, 14, mg ? '#A8E05F' : '#9BE0B0', '');
                text(ctx, mg ? 'Mg²⁺' : 'Ca²⁺', px, py, { size: 9.5, color: '#10142A', weight: 800 });
            });
            if (params.method === 'ionite') for (let i = 0; i < 14; i++) circle(ctx, x + 14 + (i * (bw - 28)) / 13, y + bh - 11, 13, 'rgba(255, 180, 84, .5)', '#FFB454');
            line(ctx, [[x, y], [x, y + bh], [x + bw, y + bh], [x + bw, y]], '#DCE6FF', 3);
            if (params.method === 'boil') { [-0.25, 0, 0.25].forEach((k) => flame(ctx, x + bw * (0.5 + k), y + bh + 42, 36, clock + k * 9)); for (let i = 0; i < 16; i++) { const life = (clock * 0.7 + i * 0.3) % 1; circle(ctx, x + 14 + ((i * 0.7549) % 1) * (bw - 28), y + bh - life * bh * 0.86, 3 + life * 3, null, 'rgba(255, 255, 255, .7)', 1.3); } }
            const [sx, sw] = [w * 0.68, w * 0.24];
            const foam = Math.max(0.05, 1 - left() / 9);
            rect(ctx, sx, y + bh * 0.62, sw, bh * 0.38, 'rgba(70, 150, 255, .25)', { radius: [0, 0, 12, 12] });
            for (let i = 0; i < 60 * foam; i++) circle(ctx, sx + 9 + ((i * 0.7549) % 1) * (sw - 18), y + bh * 0.62 - ((i * 0.5698) % 1) * bh * 0.52 * foam, 6 + (i % 4) * 2 + Math.sin(clock * 2 + i), 'rgba(255, 255, 255, .35)', 'rgba(255, 255, 255, .75)', 1);
            if (foam < 0.55) for (let i = 0; i < 12; i++) circle(ctx, sx + 10 + ((i * 0.7549) % 1) * (sw - 20), y + bh * (0.7 + ((i * 0.5698) % 1) * 0.24), 4, '#E8E4D2');
            line(ctx, [[sx, y + bh * 0.05], [sx, y + bh], [sx + sw, y + bh], [sx + sw, y + bh * 0.05]], '#DCE6FF', 3);
            text(ctx, labels.soap, sx + sw / 2, y + bh + 20, { size: 13, color: colors.muted });
            text(ctx, `${format(left(), 1)} mmol/L`, x + bw / 2, 28, { size: 18, weight: 800, color: left() < 2 ? colors.green : left() < 6 ? colors.yellow : colors.red });
        },
    };
};
