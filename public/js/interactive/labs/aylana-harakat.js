/** Aylana bo'ylab harakat: chiziqli va burchak tezlik, markazga intilma tezlanish. */
export default function circular({ params, labels, readout, format, colors, circle, line, text, arrow }) {
    let angle = 0;
    let flown = null;
    const omega = () => (2 * Math.PI) / params.period;
    function describe() { const w = omega(); readout('omega', `${format(w)} ${labels.rad}`); readout('speed', `${format(w * params.radius)} m/s`); readout('acceleration', `${format(w * w * params.radius, 1)} m/s²`); readout('force', `${format(params.mass * w * w * params.radius, 1)} N`); readout('frequency', `${format(1 / params.period)} Hz`); }
    describe();
    return {
        change() { flown = null; describe(); },
        action() { flown = flown ? null : { angle, d: 0 }; },
        step(dt) { if (flown) flown.d += omega() * params.radius * dt; else angle += omega() * dt; },
        draw(ctx, width, height) {
            const [cx, cy] = [width / 2, height * 0.46];
            const unit = (Math.min(width, height * 0.92) * 0.34) / 5;
            const R = params.radius * unit;
            circle(ctx, cx, cy, R, null, 'rgba(142, 153, 199, .4)', 2);
            const a = flown ? flown.angle : angle;
            const [x0, y0] = [cx + Math.cos(a) * R, cy - Math.sin(a) * R];
            const dir = [-Math.sin(a), -Math.cos(a)];
            const [x, y] = flown ? [x0 + dir[0] * flown.d * unit, y0 + dir[1] * flown.d * unit] : [x0, y0];
            if (flown) line(ctx, [[x0, y0], [x, y]], colors.muted, 1.5, [5, 6]); else line(ctx, [[cx, cy], [x, y]], '#C6D0E6', 2.5);
            const v = omega() * params.radius;
            const long = 24 + Math.min(62, v * 7);
            arrow(ctx, x, y, x + dir[0] * long, y + dir[1] * long, colors.green, 3.5);
            text(ctx, 'v', x + dir[0] * (long + 12), y + dir[1] * (long + 12), { color: colors.green });
            if (!flown) { const pull = Math.min(R * 0.85, 16 + omega() ** 2 * params.radius * 2.4); arrow(ctx, x, y, x - Math.cos(a) * pull, y + Math.sin(a) * pull, colors.red, 3.5); text(ctx, 'aₘ', x - Math.cos(a) * pull * 0.6 + Math.sin(a) * 15, y + Math.sin(a) * pull * 0.6 + Math.cos(a) * 15, { color: colors.red }); }
            circle(ctx, cx, cy, 5, colors.yellow);
            circle(ctx, x, y, 9 + Math.cbrt(params.mass) * 4, colors.orange, '#fff', 1.5);
            text(ctx, flown ? labels.cut : `r = ${format(params.radius, 1)} m`, width / 2, height - 30, { size: 13, color: colors.muted });
        },
    };
}
