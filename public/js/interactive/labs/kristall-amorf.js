/** Kristallda tartibli panjara va aniq erish harorati bor, amorf jism esa asta yumshaydi. */
const BODIES = { salt: [801, true], ice: [0, true], glass: [600, false], resin: [80, false] };
export default ({ params, labels, readout, info, optionLabel, set, text, line, circle, rect, axes, curve, ball, colors }) => {
    let clock = 0; const seeds = Array.from({ length: 70 }, (_, i) => [((i * 0.7549) % 1) - 0.5, ((i * 0.5698) % 1) - 0.5]);
    const loose = () => { const [melt, crystal] = BODIES[params.body]; return crystal ? (params.temperature >= melt ? 1 : 0) : Math.max(0, Math.min(1, (params.temperature - melt * 0.5) / Math.max(60, melt * 0.8))); };
    const refresh = () => { const [melt, crystal] = BODIES[params.body]; const k = loose(); readout('order', crystal && !k ? labels.ordered : labels.chaotic); readout('melting', crystal ? `${melt} °C` : labels.absent); readout('state', k >= 1 ? labels.liquid : k > 0 ? labels.soft : labels.solid); info(optionLabel('body'), crystal ? labels.crystal : labels.amorphous); };
    refresh();
    return {
        change(id) { if (id === 'body') set('temperature', params.body === 'ice' ? -20 : 20); refresh(); },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const [melt, crystal] = BODIES[params.body]; const k = loose(); const [x, y, s] = [w * 0.3, h * 0.42, Math.min(w * 0.44, h * 0.6)]; rect(ctx, x - s / 2, y - s / 2, s, s, 'rgba(130, 160, 240, .07)', { radius: 14, stroke: '#5F6FA8' });
            const spots = seeds.map(([a, b], i) => { const [gx, gy] = [((i % 8) - 3.5) / 8.6, (Math.floor(i / 8) - 4) / 9.4]; const m = crystal && !k ? 0 : 1; const shake = (0.004 + (params.temperature + 40) * 0.000012) * s; const flow = k * 0.05; return [x + (gx * (1 - m) + (a + Math.sin(clock * 1.4 + i * 3) * flow) * 0.86 * m) * s + Math.sin(clock * 15 + i) * shake, y + (gy * (1 - m) + (b * (1 - k * 0.3) + k * 0.13 + Math.cos(clock * 1.2 + i * 2) * flow) * 0.86 * m) * s + Math.cos(clock * 13 + i * 2) * shake]; });
            spots.forEach((p, i) => spots.slice(i + 1).forEach((q) => { const d = Math.hypot(p[0] - q[0], p[1] - q[1]); if (d < s * 0.135) line(ctx, [p, q], 'rgba(159, 192, 255, .4)', 2); })); spots.forEach((p, i) => ball(ctx, ...p, s * 0.03, crystal && i % 2 ? colors.green : colors.cyan));
            const at = axes(ctx, [w * 0.6, 54, w - 18, h - 96], { x: 'Q', y: 't, °C', minY: -50, maxY: 1000 }); const f = (q) => (crystal ? (q < 0.35 ? -40 + ((melt + 40) * q) / 0.35 : q < 0.65 ? melt : melt + (q - 0.65) * 500) : -40 + (melt * 1.6 + 60) * q); curve(ctx, at, f, 0, 1, colors.yellow, 3.5); const q = crystal ? (params.temperature < melt ? Math.max(0, ((params.temperature + 40) / (melt + 40)) * 0.35) : Math.min(1, 0.65 + (params.temperature - melt) / 500)) : Math.min(1, (params.temperature + 40) / (melt * 1.6 + 60)); circle(ctx, ...at(q, f(q)), 7, colors.red);
            text(ctx, `${params.temperature} °C`, x, h - 40, { size: 19, weight: 800, color: colors.orange });
        },
    };
};
