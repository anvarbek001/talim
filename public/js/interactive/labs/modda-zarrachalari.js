/** Modda zarrachalardan iborat: qizdirilgan sharcha kengayib, halqadan o'tmay qoladi. */
const METALS = { steel: [12, '#A9B4D0'], copper: [17, '#E39A62'], aluminium: [23, '#D3DBEC'] };
export default ({ params, labels, readout, info, format, text, line, circle, flame, ball, colors }) => {
    let [clock, heat, drop] = [0, 20, 0];
    const growth = (t) => (METALS[params.metal][0] * (t - 20) * 25) / 1e6;
    const passes = () => 25 + growth(params.temperature) <= 25.08;
    const refresh = () => { readout('diameter', `${format(25 + growth(params.temperature), 3)} mm`); readout('ring', '25.08 mm'); readout('passes', passes() ? labels.yes : labels.no); info(passes() ? labels.cold : labels.hot, labels.note); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; heat += (params.temperature - heat) * Math.min(1, dt * 2); drop += ((25 + growth(heat) <= 25.08 ? 1 : 0) - drop) * Math.min(1, dt * 2); },
        draw(ctx, w, h) {
            const [x, ring, r] = [w * 0.26, h * 0.42, Math.min(w * 0.1, h * 0.12)]; const size = r * (1 + growth(heat) / 1.3); const hot = Math.min(1, heat / 600);
            const y = ring - size - 2 + drop * (h * 0.2 + size); line(ctx, [[x, 0], [x, y - size]], '#C9D3F5', 3);
            const band = r * 1.13; line(ctx, [[x - band - 26, ring], [x - band, ring]], '#8FA0C8', 10); line(ctx, [[x + band, ring], [x + band + 40, ring]], '#8FA0C8', 10);
            ball(ctx, x, y, size, METALS[params.metal][1]); ctx.globalAlpha = hot * 0.75; circle(ctx, x, y, size, '#FF5A2A'); ctx.globalAlpha = 1;
            if (params.temperature > 25) flame(ctx, x, h * 0.86, 24 + params.temperature * 0.05, clock);
            const [cx, cy, R] = [w * 0.7, h * 0.4, Math.min(w * 0.23, h * 0.33)]; circle(ctx, cx, cy, R, '#1C2547', '#7FE3FF', 3); ctx.save(); ctx.beginPath(); ctx.arc(cx, cy, R, 0, 7); ctx.clip();
            const gap = R * 0.34 * (1 + growth(heat) * 1.1); const shake = 1 + heat / 90;
            for (let i = -4; i <= 4; i++) for (let j = -4; j <= 4; j++) ball(ctx, cx + i * gap + Math.sin(clock * 13 + i * 5 + j * 3) * shake, cy + j * gap + Math.cos(clock * 11 + i * 2 + j * 7) * shake, R * 0.12, METALS[params.metal][1]);
            ctx.restore(); text(ctx, `${format(heat, 0)} °C`, cx, cy + R + 26, { size: 19, weight: 800, color: colors.orange });
        },
    };
};
