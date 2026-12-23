/** Prujinali mayatnik: davr, so'nish va majburiy tebranish rezonansi. */
export default function oscillator({ params, labels, readout, format, colors, line, text, rect, axes }) {
    let [x, v, t] = [params.amplitude / 100, 0, 0];
    let trace = [];
    const omega = () => Math.sqrt(params.stiffness / params.mass);
    const reset = () => { x = params.drive ? 0 : params.amplitude / 100; v = 0; t = 0; trace = []; describe(); };
    function describe() { readout('period', `${format((2 * Math.PI) / omega())} s`); readout('frequency', `${format(omega() / (2 * Math.PI))} Hz`); readout('displacement', `${format(x * 100, 1)} cm`); readout('energy', `${format((params.stiffness * x * x + params.mass * v * v) / 2, 3)} J`); }
    describe();
    return {
        change(id) { if (id === 'amplitude' || id === 'drive') reset(); else describe(); },
        action: reset,
        step(dt) {
            for (let i = 0; i < 10; i++) { const h = dt / 10; const push = params.drive ? 0.02 * params.stiffness * Math.sin(2 * Math.PI * params.driveFrequency * t) : 0; v += ((push - params.stiffness * x - params.damping * v) / params.mass) * h; x += v * h; t += h; }
            trace.push(x); if (trace.length > 360) trace.shift();
            describe();
        },
        draw(ctx, width, height) {
            const y = height * 0.26;
            const unit = width * 0.9;
            const limit = Math.max(0.12, ...trace.map(Math.abs));
            const scale = Math.min(1, 0.2 / limit);
            const center = width * 0.52;
            const bx = center + x * unit * scale;
            rect(ctx, 14, y - 44, 12, 74, '#8E99C7'); rect(ctx, 14, y + 28, width - 28, 8, '#5A6385');
            const side = 34 + Math.cbrt(params.mass) * 14;
            const points = [[26, y]]; const end = bx - side / 2;
            for (let i = 0; i <= 24; i++) points.push([36 + ((end - 46) * i) / 24, y + (i % 2 ? 11 : -11)]);
            points.push([end, y]);
            line(ctx, points, '#C6D0E6', 2.5);
            rect(ctx, end, y + 28 - side, side, side, colors.orange, { radius: 5 });
            text(ctx, `${format(params.mass)} kg`, bx, y + 28 - side / 2, { size: 11.5, color: '#10142A', weight: 800 });
            line(ctx, [[center, y - 50], [center, y + 44]], colors.muted, 1, [4, 5]);
            const area = [44, height * 0.5, width - 22, height - 72];
            const top = Math.max(limit * 1.1, 0.05);
            const at = axes(ctx, area, { x: labels.time, y: 'x, cm', maxX: 360, minY: -top, maxY: top });
            [top, -top].forEach((value) => text(ctx, format(value * 100, 0), area[0] - 5, at(0, value)[1], { size: 10.5, align: 'right', color: colors.muted }));
            if (trace.length > 1) line(ctx, trace.map((value, i) => at(i, value)), colors.cyan, 2.5);
        },
    };
}
