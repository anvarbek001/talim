/** Lens qoidasi: induksion tok o'z magnit maydoni bilan sababga qarshilik qiladi. */
export default ({ params, labels, readout, info, text, line, circle, arrow, rect, curve, colors }) => {
    let [clock, tilt] = [0, 0]; const speed = () => Math.cos(clock * params.pace); const coming = () => speed() > 0; const refresh = () => { const move = params.pace && !params.cut; readout('flux', coming() ? labels.grows : labels.falls); readout('current', move ? ((params.pole === 'N') === coming() ? labels.against : labels.along) : labels.none); readout('action', move ? (coming() ? labels.repels : labels.attracts) : labels.none); info(params.cut ? labels.cutTitle : coming() ? labels.inTitle : labels.outTitle, params.cut ? labels.cut : coming() ? labels.in : labels.out); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; const goal = params.cut ? 0 : speed() * params.pace * 0.13; tilt += (goal - tilt) * Math.min(1, dt * 6); refresh(); },
        draw(ctx, w, h) {
            const y = h * 0.46; const rx = w * 0.66 + tilt * 90; const near = Math.sin(clock * params.pace); const mx = w * 0.24 + near * w * 0.12; const [mw, t] = [w * 0.26, Math.min(54, h * 0.13)]; const north = params.pole === 'N';
            line(ctx, [[w * 0.66, 12], [rx, y - 82]], '#C9D3F5', 2); rect(ctx, w * 0.6, 6, w * 0.12, 9, '#8FA0C8'); for (let i = -2; i <= 2; i++) curve(ctx, (a, b) => [a, b], (v) => y + i * (10 + ((v - mx - mw / 2) / w) * 90), mx + mw / 2 + 6, w - 20, 'rgba(127, 227, 255, .3)', 2);
            const ring = (from, to, tint, width) => { ctx.beginPath(); ctx.ellipse(rx, y, 26, 82, 0, from, to); ctx.strokeStyle = tint; ctx.lineWidth = width; ctx.stroke(); }; ring(Math.PI * 0.5, Math.PI * 1.5, '#9C6B3F', 13);
            rect(ctx, mx - mw / 2, y - t / 2, mw / 2, t, north ? '#4F6BE8' : '#E0554F'); rect(ctx, mx, y - t / 2, mw / 2, t, north ? '#E0554F' : '#4F6BE8'); text(ctx, north ? 'S' : 'N', mx - mw / 4, y, { size: 22, weight: 800 }); text(ctx, params.pole, mx + mw / 4, y, { size: 22, weight: 800 }); arrow(ctx, mx, y - t, mx + (coming() ? 1 : -1) * (20 + Math.abs(speed()) * 44), y - t, colors.yellow, 5);
            ring(params.cut ? -Math.PI * 0.42 : -Math.PI / 2, Math.PI / 2, '#E39A62', 13); if (!params.cut) { const way = (north === coming() ? -1 : 1) * Math.abs(speed()); for (let i = 0; i < 10; i++) { const a = (i / 10) * Math.PI * 2 + clock * way * 2.4; circle(ctx, rx + Math.cos(a) * 26, y + Math.sin(a) * 82, 5, colors.cyan); } const own = coming() === north ? 'N' : 'S'; text(ctx, own, rx - 48, y + 100, { size: 22, weight: 800, color: own === 'N' ? colors.red : colors.blue }); text(ctx, own === 'N' ? 'S' : 'N', rx + 48, y + 100, { size: 22, weight: 800, color: own === 'N' ? colors.blue : colors.red }); arrow(ctx, rx, y + 120, rx + (coming() ? 1 : -1) * 50 * Math.abs(speed()), y + 120, colors.green, 4); }
        },
    };
};
