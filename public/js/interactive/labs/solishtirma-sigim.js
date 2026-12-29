/** Solishtirma issiqlik sig'imi: bir xil issiqlik ikki moddani turlicha qizdiradi. */
const HEAT = { water: [4200, '#5AA9FF'], oil: [1800, '#E0B23F'], aluminium: [920, '#C6D0E6'], iron: [460, '#9AA0B4'], lead: [130, '#717A94'] };
export default ({ params, labels, readout, info, optionLabel, format, text, rect, beaker, flame, colors }) => {
    let [clock, energy, rest] = [0, 0, 0];
    const temperatures = () => ['first', 'second'].map((id) => 20 + energy / (HEAT[params[id]][0] * params.mass));
    const refresh = () => { const [a, b] = temperatures(); readout('energy', `${format(energy / 1000, 1)} kJ`); readout('one', `${format(a, 1)} °C`); readout('two', `${format(b, 1)} °C`); };
    const describe = () => { const [a, b] = [HEAT[params.first][0], HEAT[params.second][0]]; info(`${a} J/(kg·°C) — ${b} J/(kg·°C)`, a === b ? labels.same : labels.note); }; refresh(); describe();
    return {
        change() { [energy, rest] = [0, 0]; refresh(); describe(); },
        step(dt) { clock += dt; if (Math.max(...temperatures()) < 100) energy += dt * 260 * Math.min(HEAT[params.first][0], HEAT[params.second][0]) ** 0.35 * params.mass * 2; else if ((rest += dt) > 3) [energy, rest] = [0, 0]; refresh(); },
        draw(ctx, w, h) {
            const t = temperatures(); const [bw, bh, y] = [Math.min(w * 0.26, 170), h * 0.36, h * 0.24];
            [['first', w * 0.27], ['second', w * 0.7]].forEach(([id, x], i) => {
                const [, tint] = HEAT[params[id]]; const liquid = params[id] === 'water' || params[id] === 'oil';
                if (liquid) { ctx.globalAlpha = 0.7; beaker(ctx, x - bw / 2, y, bw, bh, 0.75, tint); ctx.globalAlpha = 1; } else rect(ctx, x - bw * 0.38, y + bh * 0.25, bw * 0.76, bh * 0.75, tint, { radius: 8 });
                ctx.globalAlpha = Math.min(0.55, (t[i] - 20) / 150); rect(ctx, x - bw * 0.38, y + bh * 0.25, bw * 0.76, bh * 0.75, '#FF5A2A', { radius: 8 }); ctx.globalAlpha = 1;
                flame(ctx, x, y + bh + 64, 52, clock + i); const k = (Math.min(110, t[i]) / 110) * bh; rect(ctx, x + bw * 0.6, y, 12, bh, 'rgba(255, 255, 255, .15)', { radius: 6 }); rect(ctx, x + bw * 0.6, y + bh - k, 12, k, colors.red, { radius: 6 });
                text(ctx, `${format(t[i], 0)} °C`, x, y - 22, { size: 22, weight: 800, color: colors.yellow }); text(ctx, optionLabel(id), x, y - 48, { size: 14 });
            });
            text(ctx, `Q = ${format(energy / 1000, 1)} kJ`, w * 0.42, h - 28, { size: 17, weight: 800, color: colors.orange });
        },
    };
};
