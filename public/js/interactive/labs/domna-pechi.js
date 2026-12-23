/** Domna pechi: temir rudasidan cho'yan olish; bosqichlar harorat bo'yicha. */
export default function furnace({ params, labels, readout, info, format, colors, line, circle, text, shape, rect, flame, note }) {
    const ZONES = [[0.1, 0.3], [0.3, 0.55], [0.55, 0.78], [0.78, 0.9], [0.9, 1]];
    const lumps = Array.from({ length: 60 }, (_, i) => ({ x: Math.random(), y: Math.random(), type: i % 3 }));
    const gas = Array.from({ length: 36 }, () => ({ x: Math.random(), y: Math.random() }));
    let clock = 0;
    let level = 0;
    const describe = () => { const [title, equation, heat, explain] = labels.zones[Number(params.zone)]; readout('equation', equation); readout('heat', heat); info(title, explain); };
    const totals = () => { readout('iron', `${format(params.ore * 0.6 * params.purity / 100 * 0.7 / 0.6 / 0.95, 2)} t`); };
    describe(); totals();
    return {
        change(id) { if (id === 'zone') describe(); else totals(); },
        step(dt) { clock += dt; level = (level + dt * 0.05) % 1; lumps.forEach((l) => { l.y += dt * 0.05; if (l.y > 1) { l.y = 0; l.x = Math.random(); } }); gas.forEach((g) => { g.y -= dt * 0.35; if (g.y < 0) { g.y = 1; g.x = Math.random(); } }); },
        draw(ctx, width, height) {
            const [top, bottom] = [30, height - 26];
            const h = bottom - top;
            const x = width * 0.4;
            const s = Math.min(width * 0.34, h * 0.36);
            const half = (k) => (k < 0.1 ? s * 0.55 : k < 0.65 ? s * (0.55 + ((k - 0.1) / 0.55) * 0.45) : k < 0.78 ? s * (1 - ((k - 0.65) / 0.13) * 0.24) : s * 0.76);
            const outline = Array.from({ length: 41 }, (_, i) => i / 40);
            const wall = [...outline.map((k) => [x - half(k), top + h * k]), ...outline.slice().reverse().map((k) => [x + half(k), top + h * k])];
            const heat = ctx.createLinearGradient(0, top, 0, bottom);
            heat.addColorStop(0, '#3B3350'); heat.addColorStop(0.45, '#8A3B34'); heat.addColorStop(0.75, '#F08A35'); heat.addColorStop(1, '#FFD766');
            shape(ctx, wall, heat, '#8E99C7', 5);
            ctx.save(); ctx.beginPath(); wall.forEach(([px, py], i) => (i ? ctx.lineTo(px, py) : ctx.moveTo(px, py))); ctx.clip();
            const [z1, z2] = ZONES[Number(params.zone)];
            rect(ctx, x - s, top + h * z1, s * 2, h * (z2 - z1), 'rgba(255, 255, 255, .2)');
            lumps.forEach(({ x: a, y: b, type }) => { const k = b * 0.8; circle(ctx, x + (a - 0.5) * 1.8 * half(k), top + h * k, 5.5 * (1 - Math.max(0, k - 0.5)), ['#A0483A', '#2B2D3C', '#E3E0D2'][type]); });
            gas.forEach(({ x: a, y: b }) => circle(ctx, x + (a - 0.5) * 1.7 * half(b * 0.85), top + h * b * 0.85, 2, 'rgba(255, 255, 255, .5)'));
            rect(ctx, x - s, top + h * 0.95, s * 2, h * 0.06, '#FF7A2E'); rect(ctx, x - s, top + h * 0.905, s * 2, h * 0.045, '#C9BFA5');
            ctx.restore();
            [-1, 1].forEach((side) => { const px = x + side * half(0.82); line(ctx, [[px + side * s * 0.4, top + h * 0.82], [px, top + h * 0.82]], colors.cyan, 7); });
            flame(ctx, x - s * 0.3, top + h * 0.88, 26, clock); flame(ctx, x + s * 0.3, top + h * 0.88, 26, clock);
            line(ctx, [[x - s * 0.76, top + h * 0.98], [x - s * 1.12, bottom + 8]], '#FF7A2E', 6); line(ctx, [[x + s * 0.76, top + h * 0.93], [x + s * 1.06, top + h * 0.97]], '#C9BFA5', 5);
            const at = x + s + 12;
            const room = width - at - 6;
            const tag = (value, k, color) => note(ctx, value, at, top + h * k, room, { align: 'left', size: 11.5, color });
            tag(labels.charge, 0.02, colors.muted); tag('400–700 °C', 0.22, colors.yellow); tag('700–1000 °C', 0.42, colors.yellow); tag('1200–1500 °C', 0.62, colors.orange);
            text(ctx, labels.blast, x + s * 1.2, top + h * 0.77, { align: 'left', size: 11.5, color: colors.cyan });
            text(ctx, labels.castIron, 6, bottom - 30, { align: 'left', size: 11.5, color: colors.orange });
        },
    };
}
