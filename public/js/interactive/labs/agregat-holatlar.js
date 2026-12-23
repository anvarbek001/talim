/** Moddaning agregat holatlari: zarrachalar va suvni (1 kg) qizdirish grafigi. */
export default function states({ params, labels, readout, format, colors, line, circle, text, rect, axes, flame }) {
    /* 1 kg suv: [issiqlik kJ, harorat] — muz −20 °C dan bug' 120 °C gacha. */
    const POINTS = [[0, -20], [42, 0], [376, 0], [796, 100], [3056, 100], [3096, 120]];
    const COUNT = 48;
    const atoms = Array.from({ length: COUNT }, (_, i) => ({ gx: i % 8, gy: Math.floor(i / 8), t: Math.random() * 6, x: Math.random(), y: Math.random(), dx: Math.random() - 0.5, dy: Math.random() - 0.5 }));
    let heat = 0;
    let clock = 0;
    const temperature = () => { const i = POINTS.findIndex(([q], k) => k && heat <= q); const k = i < 0 ? POINTS.length - 1 : i; const [[q1, t1], [q2, t2]] = [POINTS[k - 1], POINTS[k]]; return t1 + ((t2 - t1) * (heat - q1)) / (q2 - q1); };
    const melted = () => Math.min(1, Math.max(0, (heat - 42) / 334));
    const boiled = () => Math.min(1, Math.max(0, (heat - 796) / 2260));
    function describe() {
        const m = melted(); const b = boiled();
        readout('temperature', `${format(temperature(), 0)} °C`); readout('heat', `${format(heat, 0)} kJ`);
        readout('state', m === 0 ? labels.solid : m < 1 ? labels.melting : b === 0 ? labels.liquid : b < 1 ? labels.boiling : labels.gas);
        readout('share', m < 1 ? `${labels.ice}: ${format((1 - m) * 100, 0)}%` : `${labels.vapor}: ${format(b * 100, 0)}%`);
    }
    describe();
    return {
        action() { heat = 0; describe(); },
        change: describe,
        step(dt) {
            clock += dt;
            heat = Math.min(3096, Math.max(0, heat + dt * params.power * 0.16));
            atoms.forEach((a) => { a.x += a.dx * dt * 1.3; a.y += a.dy * dt * 1.3; if (a.x < 0 || a.x > 1) { a.dx = a.x < 0 ? Math.abs(a.dx) : -Math.abs(a.dx); } if (a.y < 0 || a.y > 1) { a.dy = a.y < 0 ? Math.abs(a.dy) : -Math.abs(a.dy); } });
            describe();
        },
        draw(ctx, width, height) {
            const wide = width > 560;
            const s = wide ? Math.min(width * 0.36, height * 0.62) : Math.min(width * 0.5, height * 0.38);
            const [x, y] = wide ? [width * 0.08, height * 0.14] : [width / 2 - s / 2, 16];
            rect(ctx, x, y, s, s, 'rgba(142, 153, 199, .08)', { radius: 10, stroke: 'rgba(214, 224, 255, .7)' });
            const r = s / 26;
            const [m, b] = [melted(), boiled()];
            const shake = Math.max(0.4, (temperature() + 40) / 60);
            atoms.forEach((a, i) => {
                const order = (i * 7) % COUNT;
                const gas = order < b * COUNT;
                const liquid = order < m * COUNT;
                const px = gas ? x + r + a.x * (s - 2 * r) : liquid ? x + r + ((a.gx + 0.5) / 8) * (s - 2 * r) + Math.sin(clock * 1.3 + a.t) * r * 1.6 : x + s * 0.18 + ((a.gx + 0.5) / 8) * s * 0.64 + Math.sin(clock * 14 + a.t) * shake;
                const py = gas ? y + r + a.y * (s - 2 * r) : liquid ? y + s - r * 1.3 - a.gy * r * 2 - Math.abs(Math.sin(clock * 1.1 + a.t * 2)) * r * 0.9 : y + s - r * 1.2 - a.gy * r * 2.15 + Math.cos(clock * 15 + a.t) * shake;
                circle(ctx, px, py, r, gas ? '#C9D8FF' : liquid ? colors.blue : colors.cyan);
            });
            if (params.power > 0) [-0.25, 0, 0.25].forEach((d) => flame(ctx, x + s * (0.5 + d), y + s + 12 + params.power / 34, 12 + params.power / 32, clock));
            const area = wide ? [width * 0.56, 46, width - 26, height - 90] : [44, height * 0.64, width - 22, height - 72];
            const at = axes(ctx, area, { x: `${labels.heat}, kJ`, y: '°C', maxX: 3100, minY: -20, maxY: 125 });
            [0, 100].forEach((t) => text(ctx, `${t}`, area[0] - 5, at(0, t)[1], { size: 10.5, align: 'right', color: colors.muted }));
            line(ctx, POINTS.map(([q, t]) => at(q, t)), 'rgba(142, 153, 199, .45)', 2);
            line(ctx, [...POINTS.filter(([q]) => q < heat).map(([q, t]) => at(q, t)), at(heat, temperature())], colors.orange, 3);
            circle(ctx, ...at(heat, temperature()), 6, colors.yellow, '#fff', 1.5);
        },
    };
}
