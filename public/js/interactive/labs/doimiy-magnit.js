/** Doimiy magnitlar: bir xil qutblar itarishadi, har xil qutblar tortishadi, kesilgan magnitda yana ikki qutb bo'ladi. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, circle, arrow, rect, colors }) => {
    let [clock, slide] = [0, 0]; const refresh = () => { slide = 0; readout('action', labels.actions[params.mode]); readout('force', params.mode === 'cut' ? '—' : `${format(100 / (params.gap / 2) ** 2, 1)}%`); info(optionLabel('mode'), labels.notes[params.mode]); }; refresh();
    const magnet = (ctx, x, y, w, t, flip) => { const [a, b] = flip ? [['N', '#E0554F'], ['S', '#4F6BE8']] : [['S', '#4F6BE8'], ['N', '#E0554F']]; rect(ctx, x, y - t / 2, w / 2, t, a[1]); rect(ctx, x + w / 2, y - t / 2, w / 2, t, b[1]); text(ctx, a[0], x + w / 4, y, { size: t * 0.5, weight: 800 }); text(ctx, b[0], x + (w * 3) / 4, y, { size: t * 0.5, weight: 800 }); };
    return {
        change: refresh,
        step(dt) { clock += dt; slide = Math.min(1, slide + dt * 0.7); },
        draw(ctx, w, h) {
            const [y, long, t] = [h * 0.44, w * 0.27, Math.min(54, h * 0.13)]; const gap = params.mode === 'cut' ? 8 + slide * 46 : 14 + params.gap * w * 0.026; const wobble = Math.sin(clock * 3) * 2; const flip = params.mode === 'repel'; const xs = [w / 2 - gap / 2 - long - (params.mode === 'cut' ? 0 : wobble), w / 2 + gap / 2 + (params.mode === 'cut' ? 0 : wobble)];
            const poles = [[xs[0], -1], [xs[0] + long, 1], [xs[1], flip ? 1 : -1], [xs[1] + long, flip ? -1 : 1]]; const field = (px, py) => poles.reduce(([fx, fy], [qx, q]) => { const [dx, dy] = [px - qx, py - y]; const d = Math.hypot(dx, dy) ** 3 + 40; return [fx + (q * dx) / d, fy + (q * dy) / d]; }, [0, 0]);
            poles.filter(([, q]) => q > 0).forEach(([qx]) => { for (let i = 0; i < 14; i++) { const a = ((i + 0.5) / 14) * Math.PI * 2; let [px, py] = [qx + Math.cos(a) * 9, y + Math.sin(a) * 9]; const trail = [[px, py]]; for (let n = 0; n < 130; n++) { const [fx, fy] = field(px, py); const f = Math.hypot(fx, fy) || 1; px += (fx / f) * 7; py += (fy / f) * 7; trail.push([px, py]); if (px < -60 || px > w + 60 || py < -60 || py > h + 60 || poles.some(([ox, q]) => q < 0 && Math.hypot(px - ox, py - y) < 9)) break; } line(ctx, trail, 'rgba(127, 227, 255, .38)', 1.6); const dot = trail[Math.floor(((clock * 0.16 + i * 0.07) % 1) * trail.length)]; if (dot) circle(ctx, ...dot, 3, colors.cyan); } });
            magnet(ctx, xs[0], y, long, t, false); magnet(ctx, xs[1], y, long, t, flip); if (params.mode !== 'cut') { const f = 24 + 70 / params.gap; const s = flip ? -1 : 1; arrow(ctx, xs[0] + long / 2, y - t, xs[0] + long / 2 + s * f, y - t, colors.yellow, 5); arrow(ctx, xs[1] + long / 2, y - t, xs[1] + long / 2 - s * f, y - t, colors.yellow, 5); } text(ctx, labels.actions[params.mode], w * 0.42, h - 34, { size: 18, weight: 800, color: colors.yellow });
        },
    };
};
