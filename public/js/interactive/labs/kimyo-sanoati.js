/** O'zbekiston kimyo sanoati xaritasi: korxonalar va ular ishlab chiqaradigan mahsulot. */
const PLACES = { navoi: [65.4, 40.1, '#FFD15C'], chirchik: [69.6, 41.47, '#5AA9FF'], fergana: [71.8, 40.4, '#5FD38D'], almalyk: [69.6, 40.85, '#FF9F55'], shurtan: [66.0, 38.5, '#B79CFF'], ustyurt: [57.6, 43.8, '#7FE3FF'], kungrad: [58.8, 43.0, '#F4F6FF'], dehkanabad: [66.5, 38.35, '#FF7A8A'], samarkand: [66.95, 39.65, '#C3E06B'] };
export default ({ params, labels, set, readout, info, uzbekistan, circle, line, rect, text, colors }) => {
    let clock = 0;
    let spots = {};
    const refresh = () => { const [name, product, raw, note] = labels.plants[params.plant]; readout('product', product); readout('raw', raw); info(name, note); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        drag(x, y) { const hit = Object.entries(spots).find(([, [a, b]]) => Math.hypot(a - x, b - y) < 24); if (hit) { set('plant', hit[0]); refresh(); } },
        draw(ctx, w, h) {
            const at = uzbekistan(ctx, [14, 14, w - 14, h - 70], '#2F5C50');
            Object.entries(PLACES).forEach(([id, [lon, lat, tint]]) => {
                const [x, y] = at(lon, lat);
                spots[id] = [x, y];
                const on = id === params.plant;
                const s = on ? 1.25 : 0.72;
                rect(ctx, x - 11 * s, y - 9 * s, 22 * s, 11 * s, tint, { radius: 2 });
                rect(ctx, x - 8 * s, y - 22 * s, 5 * s, 14 * s, tint); rect(ctx, x + 2 * s, y - 18 * s, 5 * s, 10 * s, tint);
                for (let i = 0; i < 4; i++) { const life = (clock * 0.4 + i * 0.25) % 1; ctx.globalAlpha = (1 - life) * (on ? 0.6 : 0.25); circle(ctx, x - 5 * s + life * 14, y - 24 * s - life * 26, 3 + life * 7, '#DCE6FF'); }
                ctx.globalAlpha = 1;
                if (on) { circle(ctx, x, y, 22 + Math.sin(clock * 4) * 3, null, colors.yellow, 2.5); line(ctx, [[x, y + 4], [x, y + 26]], colors.yellow, 2); text(ctx, labels.plants[id][0], Math.min(w - 104, Math.max(104, x)), y + 38, { size: w > 560 ? 14 : 12, weight: 800, color: colors.yellow }); }
            });
        },
    };
};
