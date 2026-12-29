/** Sonlar nuri va shkalalar: birlik kesma, bo'linma qiymati va nuqtaning koordinatasi. */
export default ({ params, labels, readout, info, format, set, text, line, circle, arrow, colors }) => {
    let [clock, shown] = [0, 0]; const top = () => params.step * 10; const refresh = () => { readout('point', `A(${format(params.point * params.step / 5, 1)})`); readout('mark', format(params.step / 5, 1)); readout('left', format(top() - (params.point * params.step) / 5, 1)); info(`A(${format((params.point * params.step) / 5, 1)})`, labels.note); }; refresh();
    return {
        change: refresh,
        drag(x, y, w) { const [l, r] = [w * 0.08, w * 0.92]; set('point', Math.round(((x - l) / (r - l)) * 50)); refresh(); },
        step(dt) { clock += dt; shown += (params.point - shown) * Math.min(1, dt * 7); },
        draw(ctx, w, h) {
            const [l, r, y] = [w * 0.08, w * 0.92, h * 0.34]; const at = (n) => l + ((r - l) * n) / 50; arrow(ctx, l, y, w - 8, y, colors.text, 3.5); for (let i = 0; i <= 50; i++) { const big = i % 5 === 0; line(ctx, [[at(i), y - (big ? 14 : 7)], [at(i), y + (big ? 14 : 7)]], big ? colors.text : colors.muted, big ? 3 : 1.5); if (big) text(ctx, (i / 5) * params.step, at(i), y + 32, { size: Math.min(16, w * 0.032), weight: 700 }); }
            const x = at(shown); line(ctx, [[l, y], [x, y]], colors.yellow, 7); circle(ctx, x, y, 11, colors.red, '#FFFFFF', 2); text(ctx, 'A', x, y - 32, { size: 21, weight: 800, color: colors.red }); circle(ctx, l, y, 7, colors.green); text(ctx, 'O', l, y - 30, { size: 17, weight: 800, color: colors.green });
            const [cx, cy, radius] = [w * 0.5, h * 0.79, Math.min(w * 0.2, h * 0.24)]; const angle = (n) => Math.PI * (1 + n / 50); ctx.beginPath(); ctx.arc(cx, cy, radius, Math.PI, 0); ctx.closePath(); ctx.fillStyle = '#F1F4FF'; ctx.fill(); for (let i = 0; i <= 50; i++) { const a = angle(i); const big = i % 5 === 0; const k = big ? 0.86 : 0.92; line(ctx, [[cx + Math.cos(a) * radius * k, cy + Math.sin(a) * radius * k], [cx + Math.cos(a) * radius * 0.98, cy + Math.sin(a) * radius * 0.98]], '#1D2448', big ? 2.5 : 1); if (i % 10 === 0) text(ctx, (i / 5) * params.step, cx + Math.cos(a) * radius * 0.68, cy + Math.sin(a) * radius * 0.68 - 4, { size: Math.max(10, radius * 0.13), color: '#1D2448', weight: 700 }); } const a = angle(shown); line(ctx, [[cx, cy], [cx + Math.cos(a) * radius * 0.82, cy + Math.sin(a) * radius * 0.82]], '#E0453F', 4); circle(ctx, cx, cy, 7, '#1D2448');
        },
    };
};
