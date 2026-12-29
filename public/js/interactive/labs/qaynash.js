/** Qaynash: bug' bosimi tashqi bosimga tenglashganda pufakchalar butun hajmda hosil bo'ladi. */
export default ({ params, labels, readout, info, format, text, line, circle, beaker, flame, axes, curve, colors }) => {
    let [clock, temperature, steam] = [0, 20, 0]; const boiling = () => 1730.63 / (8.07131 - Math.log10(params.pressure * 7.50062)) - 233.426;
    const refresh = () => { const b = boiling(); readout('boiling', `${format(b, 1)} °C`); readout('temperature', `${format(temperature, 0)} °C`); readout('steam', `${format(steam, 0)} g`); };
    const describe = () => info(`p = ${params.pressure} kPa`, params.pressure < 85 ? labels.mountain : params.pressure > 120 ? labels.cooker : labels.normal); refresh(); describe();
    return {
        change(id) { if (id === 'pressure') temperature = Math.min(temperature, boiling()); describe(); refresh(); },
        action() { [temperature, steam] = [20, 0]; },
        step(dt) { clock += dt; const b = boiling(); if (temperature < b) temperature = Math.min(b, temperature + dt * params.power * 0.009); else steam += (dt * params.power) / 2260 * 6; refresh(); },
        draw(ctx, w, h) {
            const [x, y, bw, bh] = [w * 0.1, h * 0.2, w * 0.4, h * 0.48]; const b = boiling(); const on = temperature >= b - 0.01; const level = 0.74 - Math.min(0.4, steam / 2000); const top = beaker(ctx, x, y, bw, bh, level, `hsla(${212 - temperature * 0.3}, 75%, 58%, .55)`);
            const count = on ? 8 + params.power / 90 : Math.max(0, (temperature - b + 30) / 6); for (let i = 0; i < count; i++) { const k = (clock * (0.5 + (i % 4) * 0.12) + i * 0.5698) % 1; const r = on ? 4 + k * 12 : 5 * (1 - k); circle(ctx, x + 16 + ((i * 0.7549) % 1) * (bw - 32) + Math.sin(clock * 5 + i) * 4, y + bh - 8 - k * (y + bh - top - 12) * (on ? 1 : 0.5), r, 'rgba(255, 255, 255, .28)', '#FFFFFF', 1.5); }
            if (on) for (let i = 0; i < 9; i++) { const k = (clock * 0.4 + i / 9) % 1; ctx.globalAlpha = (1 - k) * 0.4; circle(ctx, x + bw * (0.2 + ((i * 0.37) % 0.6)) + Math.sin(clock + i) * 10, top - k * h * 0.3, 10 + k * 16, '#EAF2FF'); } ctx.globalAlpha = 1;
            [-1, 0, 1].forEach((i) => flame(ctx, x + bw / 2 + i * 38, y + bh + 62, 24 + params.power * 0.03, clock + i)); text(ctx, `${format(temperature, 0)} °C`, x + bw / 2, y + bh * 0.72, { size: 24, weight: 800 });
            const at = axes(ctx, [w * 0.62, 46, w - 22, h - 96], { x: 'p, kPa', y: 't, °C', minX: 20, maxX: 300, minY: 50, maxY: 140 }); curve(ctx, at, (p) => 1730.63 / (8.07131 - Math.log10(p * 7.50062)) - 233.426, 20, 300, colors.cyan, 3); const [px, py] = at(params.pressure, b); line(ctx, [[px, h - 96], [px, py], [w * 0.62, py]], colors.muted, 1.5, [4, 4]); circle(ctx, px, py, 7, colors.yellow);
        },
    };
};
