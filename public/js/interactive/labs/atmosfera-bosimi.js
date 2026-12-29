/** Torrichelli tajribasi: havo bosimi naychadagi suyuqlik ustunini ushlab turadi. */
export default ({ params, labels, readout, info, format, text, line, circle, arrow, rect, shape, colors }) => {
    let [clock, level] = [0, 1];
    const pressure = () => 101.3 * Math.exp(-params.altitude / 8.2);
    const refresh = () => { const p = pressure(); const rho = params.liquid === 'mercury' ? 13600 : 1000; const column = (p * 1000) / (rho * 9.81); readout('pressure', `${format(p, 1)} kPa`); readout('mercury', `${format(p * 7.5, 0)} mm`); readout('column', column < 1.5 ? `${format(column * 100, 1)} cm` : `${format(column, 2)} m`); info(`${labels.altitude}: ${format(params.altitude, 1)} km`, params.liquid === 'water' ? labels.water : params.altitude > 2.5 ? labels.high : labels.sea); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; level += (pressure() / 101.3 - level) * Math.min(1, dt * 3); },
        draw(ctx, w, h) {
            const base = h - 70; const mx = w * 0.74; shape(ctx, [[w * 0.5, base], [mx, h * 0.16], [w - 6, base]], '#4B5B86'); shape(ctx, [[mx - w * 0.05, h * 0.16 + (base - h * 0.16) * 0.21], [mx, h * 0.16], [mx + w * 0.05, h * 0.16 + (base - h * 0.16) * 0.21]], '#EEF3FF');
            const k = params.altitude / 9; const [hx, hy] = [w * 0.5 + (mx - w * 0.5) * k, base + (h * 0.16 - base) * k]; circle(ctx, hx - 8, hy - 26, 7, '#FFD6B0'); line(ctx, [[hx - 8, hy - 19], [hx - 8, hy - 3]], colors.orange, 7); text(ctx, `${format(params.altitude, 1)} km`, hx - 20, hy - 22, { size: 13, align: 'right' });
            const tint = params.liquid === 'mercury' ? '#C3C9DB' : '#5AA9FF'; const [x, top, bottom] = [w * 0.2, 34, base - 40]; const y = bottom - level * (bottom - top) * 0.8;
            rect(ctx, x - 62, base - 40, 124, 40, tint, { radius: [2, 2, 10, 10] }); line(ctx, [[x - 62, base - 58], [x - 62, base], [x + 62, base], [x + 62, base - 58]], '#DCE6FF', 3);
            rect(ctx, x - 11, y, 22, base - 14 - y, tint); line(ctx, [[x - 12, base - 14], [x - 12, top + 8], [x - 6, top], [x + 6, top], [x + 12, top + 8], [x + 12, base - 14]], '#DCE6FF', 3);
            for (let i = 0; i < 4; i++) { const dx = [-50, -30, 30, 50][i]; const push = Math.sin(clock * 3) * 4; arrow(ctx, x + dx, base - 66 - level * 40 + push, x + dx, base - 45 + push, colors.yellow, 3); }
            line(ctx, [[x + 24, bottom], [x + 24, y]], colors.green, 2); text(ctx, `h`, x + 38, (y + bottom) / 2, { size: 18, weight: 800, color: colors.green });
            text(ctx, `p = ${format(pressure(), 1)} kPa`, w * 0.36, h - 32, { size: 18, weight: 800, color: colors.yellow });
        },
    };
};
