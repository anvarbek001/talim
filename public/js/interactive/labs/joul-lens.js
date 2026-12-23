/** Joul-Lens qonuni: tok ishi, quvvat va suvning isishi. */
export default function jouleHeat({ params, labels, readout, format, colors, line, circle, text, beaker, axes }) {
    let time = 0;
    let clock = 0;
    const current = () => params.voltage / params.resistance;
    const power = () => params.voltage * current();
    const seconds = () => time * 60;
    const heat = () => power() * seconds();
    const temperature = () => Math.min(100, 20 + heat() / (4200 * params.water));
    function describe() { readout('current', `${format(current(), 2)} A`); readout('power', `${format(power(), 0)} W`); readout('heat', `${format(heat() / 1000, 0)} kJ`); readout('temperature', `${format(temperature(), 0)} °C`); readout('energy', `${format(heat() / 3.6e6, 3)} ${labels.kwh}`); }
    describe();
    return {
        change() { time = 0; describe(); }, action() { time = 0; describe(); },
        step(dt) { clock += dt; time = Math.min(20, time + dt * 0.8); describe(); },
        draw(ctx, width, height) {
            const wide = width > 560;
            const [w, h] = wide ? [width * 0.34, height * 0.56] : [width * 0.46, height * 0.36];
            const [x, y] = wide ? [width * 0.1, height * 0.2] : [width * 0.27, height * 0.12];
            const hot = (temperature() - 20) / 80;
            const surface = beaker(ctx, x, y, w, h, 0.45 + params.water * 0.18, `rgba(${90 + hot * 130}, ${169 - hot * 60}, ${255 - hot * 130}, .45)`);
            const glow = Math.min(1, power() / 1800);
            const coil = Array.from({ length: 40 }, (_, i) => [x + w * (0.2 + (i / 39) * 0.6), y + h * 0.82 + Math.sin((i / 39) * Math.PI * 12) * h * 0.06]);
            const [a, b] = [coil[0], coil[39]];
            line(ctx, [[a[0], y - 22], a], '#D9824A', 3); line(ctx, [b, [b[0], y - 22]], '#D9824A', 3);
            line(ctx, coil, `rgba(255, ${190 - glow * 110}, ${150 - glow * 120}, ${0.55 + glow * 0.45})`, 5);
            for (let i = 0; i < 7; i++) { const k = (clock * (0.1 + current() * 0.05) + i / 7) % 1; const p = coil[Math.floor(k * 39)]; circle(ctx, p[0], p[1], 3, colors.cyan); }
            text(ctx, `${params.voltage} V`, x + w / 2, y - 22, { size: 13, color: colors.yellow });
            if (temperature() > 45) for (let i = 0; i < 12; i++) { const k = (clock * 0.7 + i * 0.29) % 1; circle(ctx, x + w * (0.15 + ((i * 0.5698) % 0.7)), y + h * 0.78 - k * (y + h * 0.78 - surface), 2 + (temperature() / 100) * 3, 'rgba(255, 255, 255, .5)'); }
            text(ctx, `${format(temperature(), 0)} °C`, x + w / 2, surface + 18, { size: 15, weight: 800 });
            const area = wide ? [width * 0.56, 54, width - 26, height - 92] : [44, height * 0.64, width - 22, height - 74];
            const at = axes(ctx, area, { x: `t, ${labels.minutes}`, y: '°C', maxX: 20, minY: 0, maxY: 105 });
            [20, 100].forEach((t) => text(ctx, `${t}`, area[0] - 5, at(0, t)[1], { size: 10.5, align: 'right', color: colors.muted }));
            line(ctx, Array.from({ length: 61 }, (_, i) => { const m = (time * i) / 60; return at(m, Math.min(100, 20 + (power() * m * 60) / (4200 * params.water))); }), colors.orange, 3);
        },
    };
}
