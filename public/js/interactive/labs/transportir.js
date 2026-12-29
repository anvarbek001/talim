/** Burchak turlari va transportir: nurni surib burchak o'lchanadi. */
export default ({ params, labels, readout, info, format, set, text, line, circle, colors }) => {
    let [clock, shown] = [0, 60]; const type = () => { const a = params.angle; return a === 0 ? 0 : a < 90 ? 1 : a === 90 ? 2 : a < 180 ? 3 : 4; }; const refresh = () => { readout('angle', `${params.angle}°`); readout('type', labels.types[type()]); readout('rest', `${180 - params.angle}°`); info(labels.types[type()], labels.notes[type()]); }; refresh(); shown = params.angle;
    return {
        change: refresh,
        drag(x, y, w, h) { const a = Math.atan2(h * 0.7 - y, x - w / 2); set('angle', Math.round(Math.min(180, Math.max(0, ((a < -1.6 ? Math.PI : Math.max(0, a)) * 180) / Math.PI)))); refresh(); },
        step(dt) { clock += dt; shown += (params.angle - shown) * Math.min(1, dt * 7); },
        draw(ctx, w, h) {
            const [cx, cy, r] = [w / 2, h * 0.7, Math.min(w * 0.42, h * 0.56)]; const at = (deg, k) => [cx + Math.cos((deg * Math.PI) / 180) * r * k, cy - Math.sin((deg * Math.PI) / 180) * r * k];
            if (params.tool) { ctx.beginPath(); ctx.arc(cx, cy, r * 0.86, Math.PI, 0); ctx.closePath(); ctx.fillStyle = 'rgba(159, 192, 255, .15)'; ctx.fill(); ctx.strokeStyle = '#9FC0FF'; ctx.lineWidth = 2.5; ctx.stroke(); for (let d = 0; d <= 180; d += 5) { const big = d % 10 === 0; line(ctx, [at(d, big ? 0.79 : 0.82), at(d, 0.86)], '#C9D8FF', big ? 2 : 1); if (d % (r > 190 ? 10 : 30) === 0) text(ctx, d, ...at(d, 0.71), { size: Math.max(10, r * 0.045), color: '#C9D8FF' }); } }
            const a = (shown * Math.PI) / 180; ctx.beginPath(); ctx.moveTo(cx, cy); ctx.arc(cx, cy, r * 0.3, 0, -a, true); ctx.closePath(); ctx.fillStyle = 'rgba(255, 209, 92, .4)'; ctx.fill(); if (params.angle === 90) line(ctx, [at(0, 0.13), [cx + r * 0.13, cy - r * 0.13], at(90, 0.13)], colors.yellow, 3); line(ctx, [[cx, cy], at(0, 1.02)], colors.cyan, 6); line(ctx, [[cx, cy], at(shown, 1.02)], colors.orange, 6); circle(ctx, ...at(shown, 1.02), 10, colors.orange, '#FFFFFF', 2); circle(ctx, cx, cy, 8, '#FFFFFF'); const half = shown / 2; text(ctx, `${format(shown, 0)}°`, ...at(shown < 20 ? shown + 14 : half, 0.44), { size: 26, weight: 800, color: colors.yellow }); text(ctx, labels.types[type()], w * 0.42, h - 36, { size: 21, weight: 800 }); text(ctx, 'O', cx, cy + 24, { size: 17, weight: 800 });
        },
    };
};
