/** Ichki energiyani ikki usulda oshirish: issiqlik berish yoki ish bajarish. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, circle, arrow, rect, flame, swarm, colors }) => {
    let [clock, temperature, work] = [0, 20, 0]; const crowd = swarm(26);
    const refresh = () => { const u = params.mass * 460 * (temperature - 20); readout('temperature', `${format(temperature, 1)} °C`); readout('growth', `${format(u / 1000, 2)} kJ`); readout('way', params.way === 'heat' ? 'ΔU = Q' : 'ΔU = A'); };
    const describe = () => info(optionLabel('way'), labels.notes[params.way]); refresh(); describe();
    return {
        change() { [temperature, work] = [20, 0]; refresh(); describe(); },
        action() { work = 2.4; },
        step(dt) { clock += dt; if (work > 0) { work -= dt; temperature = Math.min(400, temperature + (dt * 14) / params.mass); } else temperature = Math.max(20, temperature - dt * (temperature - 20) * 0.03); crowd.step(dt, 0.08 + (temperature + 60) * 0.0035); refresh(); },
        draw(ctx, w, h) {
            const [x, y, r] = [w * 0.32, h * 0.44, Math.min(w * 0.17, h * 0.2)]; const on = work > 0; const beat = on ? Math.sin(clock * 14) : 0;
            if (params.way === 'rub') { rect(ctx, x - r * 1.7, y + r, r * 3.4, 22, '#9C6B3F', { radius: 4 }); }
            const bx = params.way === 'rub' ? x + beat * r * 0.5 : x; const squeeze = params.way === 'bend' ? 1 - Math.abs(beat) * 0.12 : 1;
            rect(ctx, bx - r, y - r * squeeze, r * 2, r * 2 * squeeze, `hsl(${220 - Math.min(210, (temperature - 20) * 1.4)}, 45%, 48%)`, { radius: 12, stroke: '#DCE6FF' });
            crowd.each([bx - r + 12, y - r * squeeze + 12, r * 2 - 24, r * 2 * squeeze - 24], (_, px, py) => circle(ctx, px, py, 5, '#FFFFFF'));
            if (params.way === 'heat' && on) [-1, 0, 1].forEach((i) => flame(ctx, x + i * r * 0.7, y + r + 58, 48, clock + i)); if (params.way === 'hammer') { const lift = on ? Math.abs(Math.sin(clock * 6)) * 60 : 60; rect(ctx, x - 34, y - r - lift - 34, 68, 32, '#8FA0C8', { radius: 5 }); line(ctx, [[x + 34, y - r - lift - 18], [x + 120, y - r - lift - 34]], '#9C6B3F', 9); } if (params.way === 'rub' || params.way === 'bend') arrow(ctx, bx, y - r - 22, bx + (beat || 1) * r, y - r - 22, colors.yellow, 4);
            const [gx, top, bottom] = [w * 0.74, 44, h - 96]; const k = Math.min(1, (temperature - 20) / 380); rect(ctx, gx - 24, top, 48, bottom - top, 'rgba(255, 255, 255, .1)', { radius: 8 }); rect(ctx, gx - 24, bottom - k * (bottom - top), 48, k * (bottom - top), colors.orange, { radius: 8 }); text(ctx, 'ΔU', gx, bottom + 20, { size: 18, weight: 800, color: colors.orange }); text(ctx, `${format(temperature, 0)} °C`, x, h - 38, { size: 20, weight: 800, color: colors.yellow });
        },
    };
};
