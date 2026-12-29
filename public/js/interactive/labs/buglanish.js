/** Bug'lanish: tez molekulalar suyuqlikdan uchib chiqadi, yopiq idishda bug' to'yinadi. */
export default ({ params, labels, readout, info, format, text, line, circle, rect, beaker, flame, colors }) => {
    let [clock, level, wait] = [0, 1, 0]; let vapor = []; const liquid = Array.from({ length: 60 }, (_, i) => [(i * 0.7549) % 1, (i * 0.5698) % 1, i]);
    const rate = () => 0.6 * Math.exp((params.temperature - 20) / 24) * (params.closed ? 1 : 1 + params.wind * 0.5); const limit = () => 6 + params.temperature * 0.55;
    const refresh = () => { const share = Math.min(1, vapor.length / limit()); readout('rate', params.closed && share > 0.95 ? labels.balance : `${format(rate() / 0.6, 1)}×`); readout('vapor', params.closed ? (share > 0.95 ? labels.saturated : labels.unsaturated) : labels.unsaturated); readout('left', `${format(level * 100, 0)}%`); info(params.closed ? labels.closedTitle : labels.openTitle, params.closed ? labels.closed : labels.open); };
    refresh();
    return {
        change(id) { if (id === 'closed') { vapor = []; level = 1; } refresh(); },
        step(dt) {
            clock += dt; wait += dt * rate() * 3; while (wait > 1) { wait -= 1; if (!params.closed || vapor.length < limit()) vapor.push({ x: 0.08 + Math.random() * 0.84, y: 0, vx: (Math.random() - 0.5) * 0.3, vy: 0.25 + Math.random() * 0.2 }); }
            if (!params.closed) level = level < 0.15 ? 1 : level - dt * rate() * 0.012; const wind = params.closed ? 0 : params.wind * 0.22;
            vapor.forEach((p) => { p.x += (p.vx + wind * p.y) * dt; p.y += p.vy * dt; if (params.closed) { if (p.x < 0.04 || p.x > 0.96) { p.vx *= -1; p.x = Math.min(0.96, Math.max(0.04, p.x)); } if (p.y > 0.96) p.vy = -Math.abs(p.vy); } }); vapor = vapor.filter((p) => p.y > -0.01 && p.y < 1.5 && p.x < 2).slice(-120); refresh();
        },
        draw(ctx, w, h) {
            const [x, y, bw, bh] = [w * 0.2, h * 0.2, w * 0.52, h * 0.58]; const top = beaker(ctx, x, y, bw, bh, 0.5 * level + 0.02, 'rgba(90, 169, 255, .45)'); const s = Math.min(8, w * 0.011);
            liquid.filter((p) => p[1] < level).forEach(([a, b, i]) => circle(ctx, x + 12 + a * (bw - 24) + Math.sin(clock * (2 + params.temperature * 0.06) + i) * 5, y + bh - 10 - (b / level) * (y + bh - top - 20) + Math.cos(clock * 3 + i * 2) * 4, s, '#9FD0FF'));
            vapor.forEach((p) => circle(ctx, x + p.x * bw, top - 8 - p.y * (top - y - 6) * (params.closed ? 1 : 1.3), s, '#FFFFFF')); if (params.closed) rect(ctx, x - 8, y - 14, bw + 16, 14, '#8FA0C8', { radius: 5 }); else if (params.wind) for (let i = 0; i < 4; i++) { const k = (clock * 0.4 * params.wind + i / 4) % 1; line(ctx, [[k * w - 40, y - 34 + i * 13], [k * w + 26, y - 34 + i * 13]], 'rgba(159, 208, 255, .5)', 3); }
            flame(ctx, x + bw / 2, y + bh + 18 + params.temperature * 0.45, params.temperature * 0.5, clock); text(ctx, `${params.temperature} °C`, w - 60, h * 0.4, { size: 20, weight: 800, color: colors.orange });
        },
    };
};
