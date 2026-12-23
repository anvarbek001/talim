/** Ideal gaz (0.2 mol): izotermik, izobarik va izoxorik jarayonlar. */
export default function gasLaws({ params, labels, readout, format, colors, line, circle, text }) {
    const NR = 0.2 * 8.314;
    let gas = null;
    let clock = 0;
    let shown = 5;
    const molecules = Array.from({ length: 46 }, () => {
        const angle = Math.random() * Math.PI * 2;
        return { x: Math.random(), y: Math.random(), dx: Math.cos(angle), dy: Math.sin(angle) };
    });

    /** Hajm litrda, harorat kelvinda, bosim kilopaskalda. */
    function solve() {
        const { process } = params;
        if (process === 'isothermal') gas = { v: params.volume, t: 300, p: (NR * 300) / params.volume };
        else if (process === 'isobaric') gas = { t: params.temperature, p: 100, v: (NR * params.temperature) / 100 };
        else gas = { t: params.temperature, v: 5, p: (NR * params.temperature) / 5 };
        readout('pressure', `${format(gas.p, 1)} kPa`);
        readout('volumeNow', `${format(gas.v)} l`);
        readout('temperatureNow', `${format(gas.t, 0)} K (${format(gas.t - 273.15, 0)} °C)`);
        readout('law', { isothermal: `pV = ${format(gas.p * gas.v, 0)} J`, isobaric: `V / T = ${format((gas.v / gas.t) * 1000, 1)} ml/K`, isochoric: `p / T = ${format(gas.p / gas.t, 3)} kPa/K` }[process]);
    }
    solve();

    return {
        change: solve,
        step(dt) {
            clock += dt;
            shown += (gas.v - shown) * Math.min(1, dt * 8);
            const speed = 0.55 * Math.sqrt(gas.t / 300) * dt;
            molecules.forEach((m) => {
                m.x += m.dx * speed;
                m.y += (m.dy * speed * 5) / shown;
                if (m.x < 0 || m.x > 1) { m.dx = Math.abs(m.dx) * (m.x < 0 ? 1 : -1); }
                if (m.y < 0 || m.y > 1) { m.dy = Math.abs(m.dy) * (m.y < 0 ? 1 : -1); }
            });
        },
        draw(ctx, width, height) {
            const wide = width > 560;
            const area = wide ? [width * 0.05, 20, width * 0.4, height - 66] : [width * 0.24, 10, width * 0.52, height * 0.5];
            const [left, top, w, h] = area;
            const bottom = top + h;
            const piston = bottom - (shown / 10.4) * h;
            const heat = Math.min(1, Math.max(0, (gas.t - 150) / 450));
            ctx.fillStyle = `rgba(${90 + heat * 165}, ${140 - heat * 40}, ${255 - heat * 175}, .2)`;
            ctx.fillRect(left, piston, w, bottom - piston);
            molecules.forEach((m) => circle(ctx, left + 7 + Math.min(1, Math.max(0, m.x)) * (w - 14), piston + 7 + Math.min(1, Math.max(0, m.y)) * (bottom - piston - 14), 4.5, `rgb(${100 + heat * 155}, ${190 - heat * 60}, ${255 - heat * 160})`));
            line(ctx, [[left, top], [left, bottom], [left + w, bottom], [left + w, top]], colors.text, 4);
            ctx.fillStyle = '#8E99C7';
            ctx.fillRect(left + 3, piston - 14, w - 6, 14);
            ctx.fillRect(left + w / 2 - 6, Math.max(0, piston - 60), 12, 50);
            if (params.process !== 'isothermal') {
                for (let i = 0; i < 5; i++) {
                    const x = left + w * (0.2 + i * 0.15);
                    const flame = (6 + heat * 16) * (0.85 + Math.sin(clock * 9 + i * 2) * 0.15);
                    line(ctx, [[x, bottom + 8 + flame], [x, bottom + 8]], colors.orange, 7);
                }
            }

            const plot = wide ? [width * 0.56, 34, width - 26, height - 92] : [50, height * 0.62, width - 22, height - 74];
            const axes = {
                isothermal: { x: labels.volume, y: labels.pressure, maxX: 11, maxY: 270, from: 2, to: 10, f: (v) => (NR * 300) / v, now: [gas.v, gas.p] },
                isobaric: { x: labels.temperature, y: labels.volume, maxX: 660, maxY: 11, from: 0, to: 600, f: (t) => (NR * t) / 100, now: [gas.t, gas.v] },
                isochoric: { x: labels.temperature, y: labels.pressure, maxX: 660, maxY: 220, from: 0, to: 600, f: (t) => (NR * t) / 5, now: [gas.t, gas.p] },
            }[params.process];
            const px = (x, y) => [plot[0] + (x / axes.maxX) * (plot[2] - plot[0]), plot[3] - (y / axes.maxY) * (plot[3] - plot[1])];
            line(ctx, [[plot[0], plot[1] - 8], [plot[0], plot[3]], [plot[2], plot[3]]], colors.axis, 1.5);
            text(ctx, axes.y, plot[0] + 8, plot[1] - 6, { align: 'left', size: 12, color: colors.muted });
            text(ctx, axes.x, plot[2], plot[3] + 16, { align: 'right', size: 12, color: colors.muted });
            const start = params.process === 'isothermal' ? axes.from : 150;
            if (start === 150) line(ctx, [px(0, 0), px(150, axes.f(150))], colors.muted, 1.5, [5, 6]);
            line(ctx, Array.from({ length: 61 }, (_, i) => { const x = start + ((axes.to - start) * i) / 60; return px(x, axes.f(x)); }), colors.cyan, 3);
            const point = px(...axes.now);
            line(ctx, [[plot[0], point[1]], point, [point[0], plot[3]]], 'rgba(255, 209, 92, .55)', 1.5, [4, 5]);
            circle(ctx, ...point, 7, colors.yellow, '#fff', 2);
            text(ctx, format(axes.now[1], 1), plot[0] - 6, point[1], { align: 'right', size: 11, color: colors.yellow });
            text(ctx, format(axes.now[0], 1), point[0], plot[3] + 14, { size: 11, color: colors.yellow });
        },
    };
}
