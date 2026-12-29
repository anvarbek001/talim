/** Vertikal yuqoriga otilgan jism: ko'tarilish, eng yuqori nuqta va qaytib tushish. */
export default ({ params, labels, readout, info, format, text, line, circle, arrow, rect, axes, ball, colors }) => {
    let [clock, rest] = [0, 0]; const g = 9.81; const top = () => params.v0 ** 2 / (2 * g); const time = () => (2 * params.v0) / g;
    const refresh = () => { readout('height', `${format(top(), 1)} m`); readout('up', `${format(params.v0 / g, 2)} s`); readout('time', `${format(time(), 2)} s`); }; const describe = () => { const v = params.v0 - g * clock; const stage = v > 1 ? 0 : v > -1 ? 1 : 2; info(`v = ${format(v, 1)} m/s`, labels.notes[stage]); }; refresh(); describe();
    return {
        change() { clock = 0; refresh(); describe(); }, action() { [clock, rest] = [0, 0]; },
        step(dt) { if (clock < time()) clock = Math.min(time(), clock + dt * 0.8); else if ((rest += dt) > 1.5) [clock, rest] = [0, 0]; describe(); },
        draw(ctx, w, h) {
            const base = h - 74; const unit = (base - 56) / 50; const y = (t) => base - 12 - (params.v0 * t - (g * t * t) / 2) * unit; const x = w * 0.24; rect(ctx, 0, base, w * 0.46, 8, '#5F8A5A'); for (let m = 0; m <= 50; m += 10) { line(ctx, [[x - 62, base - 12 - m * unit], [x - 50, base - 12 - m * unit]], colors.axis, 2); text(ctx, `${m}`, x - 80, base - 12 - m * unit, { size: 12, color: colors.muted }); }
            for (let t = 0; t <= clock; t += 0.25) { ctx.globalAlpha = 0.3; circle(ctx, x + (t > params.v0 / g ? 13 : -13), y(t), 7, colors.orange); } ctx.globalAlpha = 1; const now = y(clock); const v = params.v0 - g * clock; ball(ctx, x, now, 13, colors.orange); arrow(ctx, x + 32, now, x + 32, now - v * 2.4, colors.cyan, 4); arrow(ctx, x + 52, now, x + 52, now + 32, colors.red, 4); text(ctx, 'g', x + 66, now + 24, { size: 16, weight: 800, color: colors.red }); line(ctx, [[x - 46, y(params.v0 / g)], [x + 46, y(params.v0 / g)]], colors.yellow, 1.5, [5, 5]);
            const at = axes(ctx, [w * 0.58, 46, w - 20, h - 92], { x: 't, s', y: 'v, m/s', maxX: 6.5, minY: -32, maxY: 32 }); line(ctx, [at(0, params.v0), at(time(), -params.v0)], colors.muted, 1.5, [5, 5]); line(ctx, [at(0, params.v0), at(clock, v)], colors.cyan, 4); circle(ctx, ...at(clock, v), 6, colors.yellow);
        },
    };
};
