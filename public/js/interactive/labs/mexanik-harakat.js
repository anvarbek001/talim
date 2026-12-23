/** To'g'ri chiziqli harakat: x = v₀t + at²/2, yo'l va tezlik grafiklari. */
export default function motion({ params, labels, readout, format, colors, line, circle, text, rect, axes, curve }) {
    let t = 0;
    const END = 10;
    const accel = () => (params.kind === 'even' ? 0 : params.acceleration);
    const x = (time) => params.velocity * time + (accel() * time * time) / 2;
    const v = (time) => params.velocity + accel() * time;
    const path = (time) => { const turn = accel() ? -params.velocity / accel() : -1; return turn > 0 && turn < time ? Math.abs(x(turn)) + Math.abs(x(time) - x(turn)) : Math.abs(x(time)); };
    function describe() { readout('time', `${format(t, 1)} s`); readout('position', `${format(x(t), 1)} m`); readout('speed', `${format(v(t), 1)} m/s = ${format(v(t) * 3.6, 0)} ${labels.kmh}`); readout('path', `${format(path(t), 1)} m`); readout('average', t > 0.05 ? `${format(path(t) / t, 1)} m/s` : '—'); }
    describe();
    return {
        change() { t = 0; describe(); },
        action() { t = 0; describe(); },
        step(dt) { t = Math.min(END, t + dt); describe(); },
        draw(ctx, width, height) {
            const samples = Array.from({ length: 51 }, (_, i) => (i / 50) * END);
            const low = Math.min(0, ...samples.map(x)); const high = Math.max(1, ...samples.map(x));
            const [left, right, road] = [34, width - 40, height * 0.24];
            const px = (value) => left + ((value - low) / (high - low)) * (right - left);
            rect(ctx, 0, road, width, 12, '#2B3258');
            for (let i = 0; i <= 5; i++) { const value = low + ((high - low) * i) / 5; line(ctx, [[px(value), road + 12], [px(value), road + 18]], colors.axis, 1.5); text(ctx, `${format(value, 0)} m`, px(value), road + 28, { size: 11, color: colors.muted }); }
            const cx = px(x(t));
            for (let i = 0; i <= Math.floor(t); i++) circle(ctx, px(x(i)), road + 6, 3, colors.yellow);
            rect(ctx, cx - 20, road - 19, 40, 13, colors.red, { radius: 5 }); rect(ctx, cx - 11, road - 29, 22, 12, '#FF9C9C', { radius: [6, 6, 0, 0] });
            [-11, 11].forEach((d) => circle(ctx, cx + d, road - 5, 5.5, '#10142A', '#C6D0E6', 2));
            const speed = v(t);
            if (Math.abs(speed) > 0.2) { const to = cx + Math.sign(speed) * (22 + Math.min(60, Math.abs(speed) * 2.6)); line(ctx, [[cx, road - 40], [to, road - 40]], colors.green, 3); text(ctx, 'v', to + Math.sign(speed) * 9, road - 40, { color: colors.green, size: 13 }); }
            const wide = width > 560;
            const areas = wide ? [[48, height * 0.46, width * 0.47, height - 74], [width * 0.57, height * 0.46, width - 26, height - 74]] : [[40, height * 0.48, width * 0.46, height - 80], [width * 0.6, height * 0.48, width - 20, height - 80]];
            const speeds = [v(0), v(END), 0];
            [[x, low, high, `${labels.position}, m`, colors.cyan], [v, Math.min(...speeds), Math.max(1, ...speeds), `${labels.speed}, m/s`, colors.green]].forEach(([f, minY, maxY, name, color], i) => {
                const at = axes(ctx, areas[i], { x: 't, s', y: name, maxX: END, minY, maxY: maxY * 1.05 });
                curve(ctx, at, f, 0, END, 'rgba(142, 153, 199, .35)', 2);
                curve(ctx, at, f, 0, t, color, 3);
                circle(ctx, ...at(t, f(t)), 5, colors.yellow);
                text(ctx, format(maxY, 0), areas[i][0] - 5, at(0, maxY)[1], { size: 10.5, align: 'right', color: colors.muted });
            });
        },
    };
}
