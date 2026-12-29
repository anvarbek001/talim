/** Suyuqlikli manometr bosimlar farqini ko'rsatadi, porshenli nasos suvni klapanlar yordamida ko'taradi. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, circle, arrow, rect, colors }) => {
    let [clock, gap, lifted] = [0, 0, 0];
    const refresh = () => { const h = (params.pressure * 1000) / (1000 * 9.81); if (params.device === 'manometer') { readout('main', `${format(101.3 + params.pressure, 1)} kPa`); readout('second', `${format(h * 100, 1)} cm`); info(optionLabel('device'), params.pressure > 0 ? labels.over : params.pressure < 0 ? labels.under : labels.equal); } else { readout('main', '101.3 kPa'); readout('second', `${format(lifted, 1)} l`); info(optionLabel('device'), Math.cos(clock * 2) > 0 ? labels.up : labels.down); } };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt * (params.device === 'pump' ? params.pace : 1); gap += (params.pressure - gap) * Math.min(1, dt * 4); if (params.device === 'pump') { if (Math.cos(clock * 2) > 0) lifted += dt * params.pace * 0.8; refresh(); } },
        draw(ctx, w, h) {
            if (params.device === 'manometer') {
                const [x, d, base, mid] = [w * 0.58, Math.min(w * 0.13, 70), h - 90, h * 0.48]; const shift = (gap / 5) * h * 0.22; const tube = (from, to, tint, width) => { line(ctx, [[x - d, from], [x - d, base - d]], tint, width); line(ctx, [[x + d, to], [x + d, base - d]], tint, width); ctx.beginPath(); ctx.arc(x, base - d, d, 0, Math.PI); ctx.strokeStyle = tint; ctx.lineWidth = width; ctx.stroke(); };
                tube(40, 30, '#DCE6FF', 28); tube(40, 30, '#141A33', 22); tube(mid + shift, mid - shift, '#5AA9FF', 22);
                circle(ctx, w * 0.17, h * 0.3, 44 + gap * 3 + Math.sin(clock * 2), '#C94F5B', '#FFB0A8', 3); line(ctx, [[w * 0.17 + 40, h * 0.3], [w * 0.3, 40], [x - d, 40]], '#DCE6FF', 8); text(ctx, 'p', w * 0.17, h * 0.3, { size: 24, weight: 800 });
                line(ctx, [[x - d - 20, mid + shift], [x + d + 46, mid + shift]], colors.yellow, 1.5, [5, 4]); line(ctx, [[x + d + 14, mid - shift], [x + d + 46, mid - shift]], colors.yellow, 1.5, [5, 4]); arrow(ctx, x + d + 34, mid + shift, x + d + 34, mid - shift, colors.yellow, 3); text(ctx, 'h', x + d + 54, mid, { size: 18, weight: 800, color: colors.yellow });
                text(ctx, 'p₀', x + d, 16, { size: 15, color: colors.muted }); text(ctx, `Δp = ρgh = ${format(params.pressure, 1)} kPa`, w * 0.42, h - 32, { size: 17, weight: 800, color: colors.yellow }); return;
            }
            const [x, cw, top, base] = [w * 0.45, 84, h * 0.16, h * 0.62]; const phase = Math.sin(clock * 2); const rising = Math.cos(clock * 2) > 0; const y = top + (base - top) * (0.52 - phase * 0.3);
            rect(ctx, x - 150, h - 92, 300, 92, '#2F62A8'); rect(ctx, x - 15, base, 30, h - base - 30, 'rgba(90, 169, 255, .7)', { stroke: '#DCE6FF' }); rect(ctx, x - cw / 2, top, cw, base - top, null, { stroke: '#DCE6FF', lineWidth: 4 }); rect(ctx, x - cw / 2 + 3, y, cw - 6, base - y - 2, 'rgba(90, 169, 255, .6)'); rect(ctx, x - cw / 2 + 3, top + 34, cw - 6, Math.max(0, y - top - 34), 'rgba(90, 169, 255, .6)');
            rect(ctx, x - cw / 2 + 4, y - 8, cw - 8, 16, '#8FA0C8'); line(ctx, [[x, y - 8], [x, 8]], '#8FA0C8', 8);
            const valve = (vy, open) => line(ctx, [[x - 13, vy], [x + 11 * (open ? 0.5 : 1), vy - (open ? 15 : 0)]], open ? colors.green : colors.red, 5); valve(base - 3, rising); valve(y - 10, !rising);
            line(ctx, [[x + cw / 2, top + 40], [x + cw / 2 + 50, top + 40], [x + cw / 2 + 58, top + 56]], '#DCE6FF', 12); if (rising) for (let i = 0; i < 9; i++) { const k = (clock * 0.9 + i / 9) % 1; circle(ctx, x + cw / 2 + 60 + k * 12, top + 60 + k * k * h * 0.4, 5, '#7FC4FF'); }
            arrow(ctx, x - cw, y, x - cw, y + (rising ? -44 : 44), colors.yellow, 4);
        },
    };
};
