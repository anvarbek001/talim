/** Transformator va elektr energiyasini uzatishdagi isrof. */
export default function transformer({ params, labels, readout, format, colors, line, circle, text, rect }) {
    let clock = 0;
    const solve = () => { const u2 = (params.voltage * params.second) / params.first; const power = params.power * 1000; const i2 = power / u2; const loss = Math.min(1, (i2 * i2 * params.line) / power); return { u2, i1: power / params.voltage, i2, loss }; };
    const describe = () => { const { u2, i1, i2, loss } = solve(); readout('secondary', u2 >= 1000 ? `${format(u2 / 1000, 1)} ${labels.kilovolt}` : `${format(u2, 0)} V`); readout('currents', `${format(i1, 1)} → ${format(i2, 1)} A`); readout('kind', params.second > params.first ? labels.up : params.second < params.first ? labels.down : labels.same); readout('loss', loss >= 1 ? labels.allLost : `${format(loss * 100, 1)}%`); };
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const { u2, loss } = solve();
            const u = Math.min(width / 340, height / 360);
            const [cx, cy] = [width / 2, height * 0.36];
            const [w, h, t] = [150 * u, 170 * u, 28 * u];
            const flux = Math.sin(clock * 5);
            [[cx - w / 2, cy - h / 2, w, t], [cx - w / 2, cy + h / 2 - t, w, t], [cx - w / 2, cy - h / 2, t, h], [cx + w / 2 - t, cy - h / 2, t, h]].forEach((r) => rect(ctx, ...r, '#6B7494'));
            rect(ctx, cx - w / 2 + t / 2 - 2, cy - h / 2 + t / 2 - 2, w - t + 4, h - t + 4, null, { stroke: `rgba(95, 211, 141, ${0.25 + Math.abs(flux) * 0.75})`, lineWidth: 4 });
            const coil = (x, turns, color, side) => { const n = Math.max(3, Math.min(16, Math.round(turns / 60))); const span = h - 2 * t - 8; for (let i = 0; i < n; i++) { const y = cy - span / 2 + (span * (i + 0.5)) / n; ctx.beginPath(); ctx.ellipse(x, y, t * 0.78, Math.min(5, (span / n) * 0.42), 0, 0, Math.PI * 2); ctx.strokeStyle = color; ctx.lineWidth = 3; ctx.stroke(); } [-1, 1].forEach((d) => line(ctx, [[x + side * t * 0.7, cy + (d * span) / 2], [x + side * 66 * u, cy + (d * span) / 2]], color, 3)); };
            coil(cx - w / 2 + t / 2, params.first, colors.orange, -1); coil(cx + w / 2 - t / 2, params.second, colors.cyan, 1);
            text(ctx, `${params.voltage} V`, Math.max(34, cx - w / 2 - 62 * u), cy, { size: 14, color: colors.orange }); text(ctx, u2 >= 1000 ? `${format(u2 / 1000, 1)} ${labels.kilovolt}` : `${format(u2, 0)} V`, Math.min(width - 38, cx + w / 2 + 64 * u), cy, { size: 14, color: colors.cyan });
            text(ctx, `N₁ = ${params.first}`, cx - w / 2, cy - h / 2 - 14, { size: 12, color: colors.muted }); text(ctx, `N₂ = ${params.second}`, cx + w / 2, cy - h / 2 - 14, { size: 12, color: colors.muted });
            const y = height * 0.76;
            const heat = Math.min(1, loss * 3);
            line(ctx, [[34, y], [width - 60, y]], `rgb(${120 + heat * 135}, ${140 - heat * 60}, ${190 - heat * 150})`, 5);
            for (let i = 0; i < 8; i++) { const k = (clock * 0.25 + i / 8) % 1; circle(ctx, 34 + k * (width - 94), y, 4, colors.yellow); if (heat > 0.1) { const r = (clock * 0.7 + i * 0.37) % 1; circle(ctx, 50 + ((i * 0.13) % 1) * (width - 110), y - 6 - r * 22, 3, `rgba(255, 120, 60, ${(1 - r) * heat})`); } }
            rect(ctx, 14, y - 14, 24, 28, colors.purple, { radius: 5 });
            rect(ctx, width - 58, y - 14, 34, 28, '#5A6385', { radius: 4 }); [0, 1].forEach((i) => rect(ctx, width - 52 + i * 14, y - 6, 8, 10, `rgba(255, 220, 120, ${Math.max(0.1, 1 - loss)})`));
            text(ctx, labels.wire, 20, y + 28, { align: 'left', size: 12, color: heat > 0.3 ? colors.red : colors.muted });
        },
    };
}
