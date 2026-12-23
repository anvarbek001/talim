/** O'zgaruvchan tok: magnit maydonda aylanayotgan ramka va sinusoidal EYK. */
export default function alternating({ params, labels, readout, format, colors, line, circle, text, rect, axes, shape }) {
    let phase = 0;
    let trace = [];
    const peak = () => params.turns * params.field * 0.02 * 2 * Math.PI * params.frequency;
    function describe() { readout('peak', `${format(peak(), 1)} V`); readout('effective', `${format(peak() / Math.SQRT2, 1)} V`); readout('period', `${format(1 / params.frequency, 3)} s`); readout('now', `${format(peak() * Math.sin(phase), 1)} V`); }
    describe();
    return {
        change: describe,
        step(dt) { phase += dt * (0.6 + params.frequency * 0.05); trace.push(Math.sin(phase)); if (trace.length > 300) trace.shift(); describe(); },
        draw(ctx, width, height) {
            const [cx, cy] = [width / 2, height * 0.26];
            const u = Math.min(width / 340, height / 380);
            rect(ctx, cx - 150 * u, cy - 58 * u, 62 * u, 116 * u, colors.red, { radius: 8 }); rect(ctx, cx + 88 * u, cy - 58 * u, 62 * u, 116 * u, colors.blue, { radius: 8 });
            text(ctx, 'N', cx - 119 * u, cy, { size: 24, weight: 800 }); text(ctx, 'S', cx + 119 * u, cy, { size: 24, weight: 800 });
            for (let i = -2; i <= 2; i++) line(ctx, [[cx - 84 * u, cy + i * 22 * u], [cx + 84 * u, cy + i * 22 * u]], `rgba(95, 211, 141, ${0.12 + params.field * 0.5})`, 1.6);
            const c = Math.sin(phase);
            const w = 58 * u; const h = 46 * u;
            const [dx, dy] = [Math.sin(phase) * w, Math.cos(phase) * 12 * u];
            shape(ctx, [[cx - dx, cy - h - dy], [cx + dx, cy - h + dy], [cx + dx, cy + h + dy], [cx - dx, cy + h - dy]], 'rgba(255, 209, 92, .14)', colors.yellow, 5);
            line(ctx, [[cx, cy + h], [cx, cy + h + 34 * u]], '#C6D0E6', 4);
            const glow = Math.abs(c) * Math.min(1, peak() / 60);
            circle(ctx, cx + 40 * u, cy + h + 30 * u, 26 * u, `rgba(255, 220, 120, ${glow * 0.4})`); circle(ctx, cx + 40 * u, cy + h + 30 * u, 12 * u, `rgba(255, 225, 140, ${0.12 + glow * 0.88})`, colors.text, 2); line(ctx, [[cx, cy + h + 30 * u], [cx + 28 * u, cy + h + 30 * u]], '#D9824A', 2.5);
            const area = [48, height * 0.6, width - 22, height - 66];
            const top = Math.max(10, peak() * 1.1);
            const at = axes(ctx, area, { x: labels.time, y: 'e, V', maxX: 300, minY: -top, maxY: top });
            line(ctx, [at(0, peak() / Math.SQRT2), at(300, peak() / Math.SQRT2)], colors.green, 1.3, [5, 5]);
            text(ctx, format(top, 0), area[0] - 5, area[1], { size: 10.5, align: 'right', color: colors.muted });
            if (trace.length > 1) line(ctx, trace.map((v, i) => at(i, v * peak())), colors.yellow, 2.5);
        },
    };
}
