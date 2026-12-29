/** Tinch va sirpanish ishqalanishi: tortish kuchi maksimal tinch ishqalanishdan oshganda jism siljiydi. */
const PAIRS = { wood: [0.5, 0.3], steel: [0.2, 0.12], rubber: [0.9, 0.7], ice: [0.06, 0.03] };
export default ({ params, labels, readout, info, format, line, circle, arrow, rect, axes, colors }) => {
    let [clock, way, speed] = [0, 0, 0]; const normal = () => params.mass * 9.81; const limits = () => PAIRS[params.pair].map((k) => k * normal()); const friction = () => { const [rest, slide] = limits(); return params.force <= rest ? params.force : slide; };
    const refresh = () => { const [rest] = limits(); const moving = params.force > rest; readout('friction', `${format(friction(), 1)} N`); readout('limit', `${format(rest, 1)} N`); readout('a', `${format((params.force - friction()) / params.mass, 2)} m/s²`); info(moving ? labels.movingTitle : labels.restTitle, moving ? labels.moving : labels.rest); if (!moving) speed = 0; }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; speed = Math.min(12, speed + ((params.force - friction()) / params.mass) * dt); way = (way + speed * dt * 0.06) % 1; },
        draw(ctx, w, h) {
            const base = h * 0.36; const x = w * 0.12 + way * w * 0.62; rect(ctx, 0, base, w, 12, '#6B7596'); for (let i = 0; i < w / 14; i++) line(ctx, [[i * 14, base + 12], [i * 14 - 8, base + 22]], '#4B557C', 2); const s = 40 + params.mass * 2; rect(ctx, x - s / 2, base - s * 0.8, s, s * 0.8, '#C98A4B', { radius: 5 }); arrow(ctx, x + s / 2, base - s * 0.45, x + s / 2 + 16 + params.force * 0.7, base - s * 0.45, colors.cyan, 5); if (friction() > 0.1) arrow(ctx, x - s / 2, base - 8, x - s / 2 - 16 - friction() * 0.7, base - 8, colors.red, 5);
            const [zx, zy, r] = [w * 0.84, h * 0.15, Math.min(56, w * 0.11)]; circle(ctx, zx, zy, r, '#1C2547', '#7FE3FF', 2.5); ctx.save(); ctx.beginPath(); ctx.arc(zx, zy, r, 0, 7); ctx.clip(); const rough = 3 + PAIRS[params.pair][0] * 13; const teeth = (dy, dir, shift) => line(ctx, Array.from({ length: 21 }, (_, i) => [zx - r - 14 + i * 9 + shift, zy + dy + (i % 2 ? dir * rough : 0)]), dir < 0 ? '#C98A4B' : '#8590B2', 6); teeth(-3, -1, (way * 1400) % 18); teeth(5, -1, 0); ctx.restore();
            const [rest, slide] = limits(); const max = Math.max(60, rest * 1.8); const at = axes(ctx, [52, h * 0.5, w - 26, h - 88], { x: 'F, N', y: labels.axis, maxX: max, maxY: rest * 1.25 }); line(ctx, [at(0, 0), at(rest, rest), at(rest, slide), at(max, slide)], colors.orange, 3.5); circle(ctx, ...at(Math.min(max, params.force), friction()), 7 + Math.sin(clock * 5), colors.yellow); line(ctx, [at(0, rest), at(rest, rest)], colors.muted, 1.5, [5, 5]);
        },
    };
};
