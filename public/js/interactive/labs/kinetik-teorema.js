/** Kinetik energiya teoremasi: tormozlash kuchining ishi kinetik energiya kamayishiga teng. */
const ROAD = { dry: 0.7, wet: 0.4, ice: 0.1 };
export default ({ params, labels, readout, info, format, text, line, circle, arrow, rect, shape, colors }) => {
    let [clock, t] = [0, 0]; const g = 9.81; const v0 = () => params.speed / 3.6; const mu = () => ROAD[params.road]; const path = () => v0() ** 2 / (2 * mu() * g); const energy = () => (params.mass * 1000 * v0() ** 2) / 2;
    const refresh = () => { t = 0; readout('energy', `${format(energy() / 1000, 0)} kJ`); readout('force', `${format(mu() * params.mass * g, 1)} kN`); readout('path', `${format(path(), 1)} m`); info(`s = mv² / 2F = ${format(path(), 1)} m`, params.road === 'ice' ? labels.ice : labels.note); }; refresh();
    return {
        change: refresh, action: refresh,
        step(dt) { clock += dt; t += dt * Math.max(1, path() / 30); if (t > v0() / (mu() * g) + 2.5) t = 0; },
        draw(ctx, w, h) {
            const stop = v0() / (mu() * g); const now = Math.min(t, stop); const s = v0() * now - (mu() * g * now * now) / 2; const v = v0() - mu() * g * now; const full = Math.max(40, Math.ceil(path() / 40) * 40); const road = (m) => 56 + (m / full) * (w - 130); const y = h * 0.4; rect(ctx, 0, y, w, 52, params.road === 'ice' ? '#9CC8E8' : params.road === 'wet' ? '#33507A' : '#4B4F63'); for (let i = 0; i < 9; i++) rect(ctx, i * (w / 8), y + 24, w / 18, 4, 'rgba(255, 255, 255, .5)'); [0, 1, 2, 3, 4].forEach((i) => { const m = (full * i) / 4; line(ctx, [[road(m), y + 52], [road(m), y + 62]], colors.axis, 2); text(ctx, `${m} m`, road(m), y + 76, { size: 12, color: colors.muted }); }); line(ctx, [[road(0), y + 8], [road(s), y + 8]], 'rgba(10, 10, 20, .7)', 5); line(ctx, [[road(path()), y - 60], [road(path()), y + 50]], colors.red, 2, [5, 5]);
            const x = road(s); rect(ctx, x - 46, y - 22, 60, 24, '#E0554F', { radius: 7 }); shape(ctx, [[x - 34, y - 22], [x - 26, y - 40], [x - 2, y - 40], [x + 6, y - 22]], '#BFD9F5'); [-32, 0].forEach((d) => circle(ctx, x + d, y + 4, 9, '#20263A', '#9AA6C6', 3)); if (v > 0.1) { arrow(ctx, x - 16, y - 54, x - 16 + v * 2.2, y - 54, colors.cyan, 4); arrow(ctx, x - 46, y - 6, x - 46 - 12 - mu() * 40, y - 6, colors.yellow, 4); }
            const k = (v / v0()) ** 2; const bw = w - 80; const by = h * 0.7; rect(ctx, 40, by, bw, 30, 'rgba(255, 255, 255, .08)', { radius: 8 }); rect(ctx, 40, by, bw * k, 30, colors.green, { radius: 8 }); rect(ctx, 40 + bw * k, by, bw * (1 - k), 30, colors.orange, { radius: 8 }); text(ctx, `Eₖ = ${format((energy() * k) / 1000, 0)} kJ`, 40, by - 14, { size: 15, align: 'left', weight: 800, color: colors.green }); text(ctx, `|A| = ${format((energy() * (1 - k)) / 1000, 0)} kJ`, w - 40, by - 14, { size: 15, align: 'right', weight: 800, color: colors.orange });
        },
    };
};
