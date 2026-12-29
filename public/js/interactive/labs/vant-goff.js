/** Vant-Goff qoidasi: har 10 °C da tezlik γ marta ortadi. */
export default ({ params, labels, readout, info, format, bars, rect, circle, text, flame, colors }) => {
    let [clock, a, b] = [0, 0, 0];
    const factor = () => params.gamma ** ((params.after - params.before) / 10);
    const refresh = () => { const f = factor(); readout('factor', `${format(f)} ${labels.times}`); readout('time', f >= 1 ? `60 → ${format(60 / f, f > 60 ? 2 : 1)} ${labels.minute}` : `60 → ${format(60 / f, 0)} ${labels.minute}`); info(`v₂ / v₁ = ${format(params.gamma, 1)}^((${params.after} − ${params.before}) / 10) = ${format(f)}`, f >= 1 ? labels.faster : labels.slower); };
    refresh();
    return {
        change() { [a, b] = [0, 0]; refresh(); },
        step(dt) { clock += dt; const f = factor(); const base = f >= 1 ? 0.35 / f : 0.35; if (Math.max(a, b) < 1) { a = Math.min(1, a + dt * base); b = Math.min(1, b + dt * base * f); } else if ((this.rest = (this.rest ?? 0) + dt) > 2.5) { [a, b, this.rest] = [0, 0, 0]; } },
        draw(ctx, w, h) {
            const cups = [[w * 0.2, params.before, a, colors.cyan], [w * 0.47, params.after, b, colors.orange]];
            const [s, base] = [Math.min(w * 0.19, h * 0.34), h * 0.62];
            cups.forEach(([x, temperature, done, tint], i) => {
                rect(ctx, x - s / 2, base - s, s, s, `hsla(${210 - done * 190}, 75%, 58%, .55)`, { radius: [4, 4, 14, 14], stroke: '#DCE6FF', lineWidth: 2.5 });
                for (let k = 0; k < 14; k++) { const v = 0.8 + temperature * 0.03; circle(ctx, x + Math.sin(clock * v + k * 2.4) * s * 0.4, base - s / 2 + Math.cos(clock * v * 1.2 + k * 1.7) * s * 0.4, 5, k / 14 < done ? colors.green : '#FFFFFF'); }
                if (temperature > 20) flame(ctx, x, base + 14 + temperature * 0.4, 12 + temperature * 0.4, clock + i);
                text(ctx, `${temperature} °C`, x, base - s - 18, { size: 18, weight: 800, color: tint });
                rect(ctx, x - s / 2, h - 62, s, 11, 'rgba(255, 255, 255, .12)', { radius: 5 }); rect(ctx, x - s / 2, h - 62, s * done, 11, colors.green, { radius: 5 });
                text(ctx, `${format(done * 100, 0)}%`, x, h - 38, { size: 13 });
            });
            const points = [0, 10, 20, 30, 40];
            bars(ctx, [w * 0.64, 54, w - 14, h - 92], points.map((t, i) => ({ label: `+${t}°`, value: params.gamma ** i, shown: format(params.gamma ** i, 1), color: ['#5AA9FF', '#5FD38D', '#FFD15C', '#FF9F55', '#FF6B6B'][i] })), params.gamma ** 4 * 1.05);
        },
    };
};
