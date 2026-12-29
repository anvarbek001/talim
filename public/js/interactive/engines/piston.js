/** Porshenli silindrdagi gaz: jarayonning pV grafigi, bajarilgan ish, ichki energiya va issiqlik. Boshlang'ich holat: 100 kPa, 10 l, 300 K. */
export default ({ params, labels, data, readout, info, optionLabel, format, text, line, circle, arrow, rect, shape, flame, axes, swarm, colors }) => {
    const [P, V, G] = [100, 10, 5 / 3];
    let [clock, shown] = [0, 0]; const crowd = swarm(30);
    const grow = (k) => (k >= 0 ? 1 + 2 * k : 1 + k * 0.6);
    const state = (progress) => {
        const x = grow(progress / 100);
        const volume = params.process === 'isochor' ? V : V * x;
        const pressure = { isobar: P, isochor: P * x, isotherm: P / x, adiabat: P / x ** G }[params.process];
        const work = { isobar: P * (volume - V), isochor: 0, isotherm: P * V * Math.log(x), adiabat: 1.5 * (P * V - pressure * volume) }[params.process];
        const inner = 1.5 * (pressure * volume - P * V);
        return { volume, pressure, work, inner, heat: params.process === 'adiabat' ? 0 : inner + work, temperature: (300 * pressure * volume) / (P * V) };
    };
    const signed = (value) => `${value > 0.5 ? '+' : ''}${format(value, 0)} J`;
    const refresh = () => {
        const now = state(params.progress);
        readout('work', signed(now.work)); readout('inner', signed(now.inner)); readout('heat', signed(now.heat)); readout('temperature', `${format(now.temperature, 0)} K`);
        info(optionLabel('process'), labels.notes[params.process]);
    };
    refresh();
    return {
        change() { refresh(); },
        step(dt) {
            clock += dt; shown += (params.progress - shown) * Math.min(1, dt * 4);
            crowd.step(dt, 0.06 + state(shown).temperature * 0.0007);
        },
        draw(ctx, w, h) {
            const now = state(shown);
            const [x, bw, base] = [w * 0.07, w * 0.25, h * 0.62];
            const top = base - (h * 0.5 * now.volume) / 30;
            line(ctx, [[x, h * 0.07], [x, base], [x + bw, base], [x + bw, h * 0.07]], '#DCE6FF', 5);
            const hot = Math.max(0, Math.min(1, (now.temperature - 100) / 700));
            rect(ctx, x + 3, top, bw - 6, base - top - 3, `rgba(${90 + hot * 165}, 125, ${240 - hot * 200}, .32)`);
            crowd.each([x + 10, top + 6, bw - 20, Math.max(4, base - top - 16)], (_, px, py) => circle(ctx, px, py, 4.5, '#DCF0FF'));
            rect(ctx, x + 3, top - 14, bw - 6, 14, '#8FA0C8'); line(ctx, [[x + bw / 2, top - 14], [x + bw / 2, 8]], '#8FA0C8', 8);
            if (Math.abs(now.work) > 20) arrow(ctx, x + bw + 20, top - 7, x + bw + 20, top - 7 + (now.work > 0 ? -40 : 40), colors.green, 5);
            if (params.process === 'adiabat') { rect(ctx, x - 11, base + 4, bw + 22, 15, '#B8A27A', { radius: 4 }); line(ctx, [[x - 8, h * 0.07], [x - 8, base + 10]], '#B8A27A', 9); line(ctx, [[x + bw + 8, h * 0.07], [x + bw + 8, base + 10]], '#B8A27A', 9); } else if (now.heat > 20) flame(ctx, x + bw / 2, base + 50, 38, clock); else if (now.heat < -20) text(ctx, '❄', x + bw / 2, base + 28, { size: 30, color: colors.cyan });
            const at = axes(ctx, [w * 0.47, 46, w - 20, h * 0.6], { x: 'V, l', y: 'p, kPa', maxX: 32, maxY: 320 });
            const points = Array.from({ length: 40 }, (_, i) => { const s = state((shown * i) / 39); return at(s.volume, s.pressure); });
            if (params.process !== 'isochor') shape(ctx, [at(V, 0), ...points, at(now.volume, 0)], now.work >= 0 ? 'rgba(95, 211, 141, .3)' : 'rgba(255, 107, 107, .3)');
            line(ctx, Array.from({ length: 60 }, (_, i) => { const s = state(-100 + (200 * i) / 59); return at(s.volume, Math.min(320, s.pressure)); }), 'rgba(142, 153, 199, .45)', 2);
            if (data?.compare) line(ctx, Array.from({ length: 40 }, (_, i) => { const v = 4 + (26 * i) / 39; return at(v, Math.min(320, (P * V) / v)); }), colors.blue, 2, [6, 5]);
            line(ctx, points, colors.yellow, 4); circle(ctx, ...at(V, P), 5, '#FFFFFF'); circle(ctx, ...at(now.volume, now.pressure), 8, colors.red);
            const [mid, unit] = [w * 0.66, (w * 0.24) / 5000];
            [['Q', now.heat, colors.red], ['ΔU', now.inner, colors.orange], ['A', now.work, colors.green]].forEach(([name, value, tint], i) => {
                const y = h * 0.7 + i * 26; const long = value * unit;
                text(ctx, name, w * 0.37, y, { size: 16, weight: 800, color: tint });
                line(ctx, [[mid, y - 10], [mid, y + 10]], colors.axis, 2); rect(ctx, Math.min(mid, mid + long), y - 8, Math.abs(long), 16, tint, { radius: 4 });
            });
        },
    };
};
