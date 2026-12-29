/** Kesma va uchburchak: uchlarini surib, tomon uzunligi va perimetr o'lchanadi. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, circle, shape, colors }) => {
    const dots = [[0.2, 0.62], [0.72, 0.62], [0.45, 0.2]]; let [clock, held] = [0, 0]; const size = { w: 900, h: 520 }; const unit = () => Math.min(size.w, size.h * 1.5) / 14; const many = () => (params.figure === 'segment' ? 2 : 3);
    const far = (a, b) => Math.hypot((a[0] - b[0]) * size.w, (a[1] - b[1]) * size.h) / unit(); const sides = () => (many() === 2 ? [far(dots[0], dots[1])] : [far(dots[0], dots[1]), far(dots[1], dots[2]), far(dots[2], dots[0])]);
    const refresh = () => { const list = sides(); const cm = params.unit === 'mm' ? 10 : 1; const digits = params.unit === 'mm' ? 0 : 1; readout('sides', `${list.map((s) => format(s * cm, digits)).join(' · ')} ${params.unit}`); readout('total', `${format(list.reduce((a, b) => a + Number((b * cm).toFixed(digits)), 0), digits)} ${params.unit}`); info(optionLabel('figure'), labels.notes[params.figure]); }; refresh();
    return {
        change: refresh,
        drag(x, y, w, h) { let best = 0; for (let i = 0; i < many(); i++) if (Math.hypot(dots[i][0] * w - x, dots[i][1] * h - y) < Math.hypot(dots[best][0] * w - x, dots[best][1] * h - y)) best = i; dots[best] = [Math.min(0.94, Math.max(0.06, x / w)), Math.min(0.74, Math.max(0.08, y / h))]; held = best; refresh(); },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            if (size.w !== w || size.h !== h) { Object.assign(size, { w, h }); refresh(); } const u = unit(); for (let x = u; x < w; x += u) line(ctx, [[x, 0], [x, h]], colors.grid, 1); for (let y = u; y < h; y += u) line(ctx, [[0, y], [w, y]], colors.grid, 1);
            const p = dots.slice(0, many()).map(([x, y]) => [x * w, y * h]); if (p.length > 2) shape(ctx, p, 'rgba(90, 169, 255, .16)'); const pairs = p.length > 2 ? [[0, 1], [1, 2], [2, 0]] : [[0, 1]]; const list = sides(); const walk = (clock * 0.35) % pairs.length;
            pairs.forEach(([a, b], i) => { line(ctx, [p[a], p[b]], colors.cyan, 5); if (Math.floor(walk) === i) { const k = walk % 1; circle(ctx, p[a][0] + (p[b][0] - p[a][0]) * k, p[a][1] + (p[b][1] - p[a][1]) * k, 7, colors.yellow); } const mm = params.unit === 'mm'; const [mx, my] = [(p[a][0] + p[b][0]) / 2, (p[a][1] + p[b][1]) / 2]; const mid = [p.reduce((s, q) => s + q[0], 0) / p.length, p.length > 2 ? p.reduce((s, q) => s + q[1], 0) / p.length : my - 10]; const [dx, dy] = [mx - mid[0], my - mid[1]]; const len = Math.hypot(dx, dy) || 1; text(ctx, `${format(list[i] * (mm ? 10 : 1), mm ? 0 : 1)} ${params.unit}`, Math.min(w - 36, Math.max(36, mx + (dx / len) * 34)), my + (dy / len) * 26, { size: 17, weight: 800, color: colors.yellow }); });
            p.forEach(([x, y], i) => { circle(ctx, x, y, held === i ? 12 : 10, colors.orange, '#FFFFFF', 2); text(ctx, 'ABC'[i], x, y - 24, { size: 19, weight: 800 }); }); text(ctx, labels.hint, w * 0.42, h - 34, { size: 14, color: colors.muted });
        },
    };
};
