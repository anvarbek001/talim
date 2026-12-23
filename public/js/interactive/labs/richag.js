/** Richag: kuch momentlari tengligi. */
export default function lever({ params, labels, readout, format, colors, line, circle, text, rect, shape, set, arrow }) {
    let tilt = 0;
    const moments = () => [params.mass1 * 9.81 * params.arm1, params.mass2 * 9.81 * params.arm2];
    function describe() { const [m1, m2] = moments(); readout('left', `${format(m1, 1)} ${labels.unit}`); readout('right', `${format(m2, 1)} ${labels.unit}`); readout('state', Math.abs(m1 - m2) < 0.05 ? labels.balance : m1 > m2 ? labels.toLeft : labels.toRight); readout('need', `${format((params.mass1 * params.arm1) / params.arm2, 2)} kg`); }
    describe();
    return {
        change: describe,
        drag(x, y, width) { const half = width * 0.44; const d = (x - width / 2) / half; const arm = Math.round(Math.min(1, Math.max(0.1, Math.abs(d))) * 20) / 10; set(d < 0 ? 'arm1' : 'arm2', arm); describe(); },
        step(dt) { const [m1, m2] = moments(); const goal = Math.max(-0.2, Math.min(0.2, (m2 - m1) * 0.006)); const near = Math.abs(m1 - m2) < 0.05 ? 0 : goal + Math.sign(goal) * 0.03; tilt += (near - tilt) * Math.min(1, dt * 3); },
        draw(ctx, width, height) {
            const [cx, cy] = [width / 2, height * 0.5];
            const half = width * 0.44;
            shape(ctx, [[cx, cy + 4], [cx - 32, cy + height * 0.22], [cx + 32, cy + height * 0.22]], '#5A6385');
            line(ctx, [[20, cy + height * 0.22], [width - 20, cy + height * 0.22]], colors.axis, 3);
            const at = (d) => [cx + Math.cos(tilt) * d * half, cy + Math.sin(tilt) * d * half];
            line(ctx, [at(-1), at(1)], '#C6D0E6', 9);
            for (let i = -10; i <= 10; i++) { const [x, y] = at(i / 10); line(ctx, [[x, y - 4], [x, y + 4]], i % 5 ? 'rgba(16, 20, 42, .4)' : '#10142A', 2); }
            circle(ctx, cx, cy, 8, colors.yellow);
            [[-1, params.arm1, params.mass1, colors.blue], [1, params.arm2, params.mass2, colors.orange]].forEach(([sign, arm, mass, color]) => {
                const [x, y] = at((sign * arm) / 2);
                const side = 24 + Math.sqrt(mass) * 8;
                rect(ctx, x - side / 2, y - 5 - side, side, side, color, { radius: 5 });
                text(ctx, `${mass}`, x, y - 5 - side / 2, { color: '#10142A', weight: 800 });
                arrow(ctx, x, y + 8, x, y + 18 + mass * 3.4, colors.red, 3);
                const ly = cy + height * 0.29;
                line(ctx, [[cx, ly], [x, ly]], color, 2); line(ctx, [[x, ly - 5], [x, ly + 5]], color, 2);
                text(ctx, `${format(arm, 1)} m`, (cx + x) / 2, ly + 14, { size: 12.5, color });
            });
        },
    };
}
