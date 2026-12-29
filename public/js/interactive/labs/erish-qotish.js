/** Erish va qotish: modda eriyotganda harorat o'zgarmaydi, issiqlik panjarani buzishga ketadi. */
const LIST = { ice: [0, 334, 2.1, 4.2, '#BFE3FF'], tin: [232, 59, 0.23, 0.25, '#C6D0E6'], lead: [327, 25, 0.13, 0.15, '#8790A8'], iron: [1539, 270, 0.46, 0.8, '#9AA0B4'] };
export default ({ params, labels, readout, info, format, set, text, line, circle, rect, beaker, flame, axes, colors }) => {
    let [clock, rest] = [0, 0];
    const solve = () => { const [melt, fuse] = LIST[params.body]; const start = params.body === 'ice' ? -40 : 20; const p = params.progress / 100; const part = p < 0.3 ? 0 : p < 0.7 ? (p - 0.3) / 0.4 : 1; const span = melt - start; const t = p < 0.3 ? start + (span * p) / 0.3 : p < 0.7 ? melt : melt + span * (p - 0.7); return { melt, fuse, start, part, t, span }; };
    const refresh = () => { const { part, t, fuse } = solve(); readout('temperature', `${format(t, 0)} °C`); readout('liquid', `${format(part * 100, 0)}%`); readout('fusion', `${format(part * fuse * params.mass, 0)} kJ`); info(`λ = ${fuse} kJ/kg`, part <= 0 ? labels.solid : part < 1 ? (params.cooling ? labels.freezing : labels.melting) : labels.liquid); };
    refresh();
    return {
        change(id) { if (id === 'cooling') set('progress', params.cooling ? 100 : 0); refresh(); },
        step(dt) { clock += dt; const goal = params.cooling ? 0 : 100; if (params.progress === goal) { if ((rest += dt) > 2.5) { rest = 0; set('progress', 100 - goal); } } else set('progress', Math.max(0, Math.min(100, params.progress + (params.cooling ? -1 : 1) * dt * 9))); refresh(); },
        draw(ctx, w, h) {
            const { melt, start, part, t, span } = solve(); const tint = LIST[params.body][4]; const [x, y, s] = [w * 0.25, h * 0.3, Math.min(w * 0.36, h * 0.42)]; beaker(ctx, x - s / 2, y, s, s, part * 0.62, params.body === 'ice' ? 'rgba(90, 169, 255, .65)' : '#FF8A3A');
            const size = s * 0.66 * Math.cbrt(1 - part); if (size > 3) { rect(ctx, x - size / 2, y + s - size - 5 - (params.body === 'ice' ? part * s * 0.4 : 0), size, size, tint, { radius: 8, stroke: '#FFFFFF' }); if (params.body !== 'ice') { ctx.globalAlpha = Math.max(0, Math.min(0.6, (t - 100) / 900)); rect(ctx, x - size / 2, y + s - size - 5, size, size, '#FF4A1A', { radius: 8 }); ctx.globalAlpha = 1; } }
            if (params.cooling) for (let i = 0; i < 6; i++) { const k = (clock * 0.5 + i / 6) % 1; text(ctx, '❄', x - s * 0.6 + (i / 5) * s * 1.2, y - 40 + k * 24, { size: 17, color: colors.cyan }); } else flame(ctx, x, y + s + 56, 46, clock);
            const at = axes(ctx, [w * 0.54, 46, w - 20, h - 92], { x: 'Q', y: 't, °C', minY: start - span * 0.08, maxY: melt + span * 0.42 }); const f = (p) => (p < 0.3 ? start + (span * p) / 0.3 : p < 0.7 ? melt : melt + span * (p - 0.7)); line(ctx, [0, 0.3, 0.7, 1].map((p) => at(p, f(p))), colors.muted, 2, [5, 5]); const p = params.progress / 100; line(ctx, params.cooling ? [p, ...[0.3, 0.7].filter((v) => v > p), 1].map((v) => at(v, f(v))) : [0, ...[0.3, 0.7].filter((v) => v < p), p].map((v) => at(v, f(v))), params.cooling ? colors.cyan : colors.red, 4); circle(ctx, ...at(p, f(p)), 8, colors.yellow); text(ctx, `${melt} °C`, at(0.5, melt)[0], at(0.5, melt)[1] - 16, { size: 14, weight: 800, color: colors.yellow });
        },
    };
};
