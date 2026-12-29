/** Tiriklikning tuzilish darajalari: molekuladan biosferagacha masshtab kattalashadi. */
export default ({ params, labels, data, readout, info, set, text, line, circle }) => {
    let [clock, zoom] = [0, params.level]; const refresh = () => { const [, name, size, about] = labels.levels[params.level]; readout('level', name); readout('size', size); readout('science', labels.sciences[params.level]); info(name, about); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; if (params.auto && clock > 3) { clock = 0; set('level', (params.level + 1) % labels.levels.length); refresh(); } zoom += (params.level - zoom) * Math.min(1, dt * 3.5); },
        draw(ctx, w, h) {
            const [cx, cy, R] = [w * 0.5, h * 0.36, Math.min(w * 0.3, h * 0.3)]; const time = performance.now() / 1000; labels.levels.forEach(([icon], i) => { const d = i - zoom; if (Math.abs(d) > 1.4) return; const k = 3.2 ** d; ctx.globalAlpha = Math.max(0, 1 - Math.abs(d) * 0.95); circle(ctx, cx, cy, R * k, 'rgba(45, 56, 100, .5)', data.tints[i], 4); const n = data.counts[i]; for (let j = 0; j < n; j++) { const r = n === 1 ? 0 : Math.sqrt((j + 0.5) / n) * R * 0.8; const t = j * 2.4 + time * 0.12; text(ctx, icon, cx + Math.cos(t) * r * k, cy + Math.sin(t) * r * k, { size: Math.min(240, (n === 1 ? R * 1.25 : R * 1.15 / Math.sqrt(n)) * k) }); } ctx.globalAlpha = 1; }); const [l, r, y] = [w * 0.08, w * 0.92, h * 0.775]; line(ctx, [[l, y], [r, y]], 'rgba(142, 153, 199, .5)', 4); labels.levels.forEach(([icon], i) => { const x = l + (i / (labels.levels.length - 1)) * (r - l); const on = i === params.level; const s = Math.min(w * 0.047, 23); circle(ctx, x, y, s * (on ? 1.25 : 0.95), on ? '#4A5FC4' : '#2D3864', data.tints[i], on ? 4 : 2); text(ctx, icon, x, y + 1, { size: s * 1.1 }); }); text(ctx, `${params.level + 1}. ${labels.levels[params.level][1]}`, w * 0.43, h * 0.92, { size: Math.min(23, w * 0.05), weight: 800, color: data.tints[params.level] });
        },
    };
};
