/** Soya va yarim soya: yorug'lik to'g'ri chiziq bo'ylab tarqaladi. */
export default ({ params, labels, readout, info, format, text, line, circle, rect, shape, ball }) => {
    let clock = 0; const sizes = () => { const [d, D] = [params.object, 100]; const k = D / d; const R = 10; const r = params.source / 2; return { full: 2 * (R * k - r * (k - 1)), outer: 2 * (R * k + r * (k - 1)) }; };
    const refresh = () => { const { full, outer } = sizes(); readout('shadow', `${format(Math.max(0, full), 1)} cm`); readout('penumbra', `${format((outer - Math.max(0, full)) / 2, 1)} cm`); readout('source', params.source < 2 ? labels.point : labels.wide); info(params.source < 2 ? labels.sharpTitle : labels.softTitle, params.source < 2 ? labels.sharp : full <= 0 ? labels.ring : labels.soft); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const [sx, ex, y] = [w * 0.1, w * 0.84, h * 0.45]; const unit = (h * 0.8) / 130; const ox = sx + (params.object / 100) * (ex - sx); const { full, outer } = sizes(); const r = Math.max(2, (params.source / 2) * unit); const R = 10 * unit;
            shape(ctx, [[sx, y - r], [ex, y - h * 0.44], [ex, y + h * 0.44], [sx, y + r]], 'rgba(255, 224, 120, .13)'); shape(ctx, [[ox, y - R], [ex, y - (outer / 2) * unit], [ex, y + (outer / 2) * unit], [ox, y + R]], 'rgba(16, 20, 42, .5)'); if (full > 0) shape(ctx, [[ox, y - R], [ex, y - (full / 2) * unit], [ex, y + (full / 2) * unit], [ox, y + R]], 'rgba(5, 7, 16, .9)'); else shape(ctx, [[ox, y - R], [ox + (R / Math.max(1, r - R)) * (ox - sx), y], [ox, y + R]], 'rgba(5, 7, 16, .9)');
            [[-1, -1], [1, 1], [-1, 1], [1, -1]].forEach(([a, b]) => { const slope = (b * R - a * r) / (ox - sx); line(ctx, [[sx, y + a * r], [ex, y + a * r + slope * (ex - sx)]], 'rgba(255, 224, 120, .6)', 1.5); const k = (clock * 0.45) % 1; const px = sx + k * (ox - sx); circle(ctx, px, y + a * r + slope * (px - sx), 3.5, '#FFE89A'); });
            circle(ctx, sx, y, r + 13 + Math.sin(clock * 3) * 2, 'rgba(255, 224, 120, .25)'); circle(ctx, sx, y, r + 3, '#FFE066'); ball(ctx, ox, y, R, '#5F7FD8'); const half = h * 0.44; const g = ctx.createLinearGradient(0, y - half, 0, y + half); const stop = (v) => Math.max(0, Math.min(1, 0.5 + (v * unit) / (2 * half))); const inner = Math.max(0, full / 2); g.addColorStop(0, '#FFF3C0'); g.addColorStop(stop(-outer / 2), '#FFF3C0'); g.addColorStop(stop(-inner), full > 0 ? '#14182C' : '#6B6650'); g.addColorStop(stop(inner), full > 0 ? '#14182C' : '#6B6650'); g.addColorStop(stop(outer / 2), '#FFF3C0'); g.addColorStop(1, '#FFF3C0'); rect(ctx, ex, y - half, 22, half * 2, g);
            text(ctx, labels.shadow, ex - 8, y, { size: 13, align: 'right', weight: 800 });
        },
    };
};
