/** Elektr maydoni: ikki zaryadning kuch chiziqlari va Kulon kuchi. */
export default function electricField({ params, labels, readout, format, colors, line, circle, text, arrow, set }) {
    const K = 8.99e9;
    const force = () => (K * Math.abs(params.q1 * params.q2) * 1e-12) / params.distance ** 2;
    function describe() { const f = force(); readout('force', f === 0 ? '0' : f >= 1 ? `${format(f, 1)} N` : `${format(f * 1000, 1)} ${labels.milli}`); readout('kind', params.q1 * params.q2 === 0 ? '—' : params.q1 * params.q2 > 0 ? labels.repel : labels.attract); const e = (K * (params.q1 - params.q2) * 1e-6) / (params.distance / 2) ** 2; readout('middle', `${format(Math.abs(e) / 1e6, 2)} · 10⁶ V/m`); }
    describe();
    return {
        change: describe,
        drag(x, y, width) { const d = Math.abs(x - width / 2) * 2 / (width * 0.72); set('distance', d); describe(); },

        draw(ctx, width, height) {
            const y0 = height * 0.46;
            const gap = params.distance * width * 0.72;
            const charges = [[width / 2 - gap / 2, y0, params.q1], [width / 2 + gap / 2, y0, params.q2]];
            const field = (x, y) => charges.reduce(([ex, ey], [cx, cy, q]) => { const [dx, dy] = [x - cx, y - cy]; const d = Math.max(40, dx * dx + dy * dy) ** 1.5; return [ex + (q * dx) / d, ey + (q * dy) / d]; }, [0, 0]);
            const trace = (x, y, sign) => {
                const points = [[x, y]];
                for (let i = 0; i < 260; i++) {
                    const [ex, ey] = field(x, y); const e = Math.hypot(ex, ey);
                    if (!e) break;
                    x += (ex / e) * 5 * sign; y += (ey / e) * 5 * sign; points.push([x, y]);
                    if (x < -60 || x > width + 60 || y < -60 || y > height + 60 || charges.some(([cx, cy, q]) => q * sign < 0 && Math.hypot(x - cx, y - cy) < 14)) break;
                }
                return points;
            };
            const drawLines = (cx, cy, q, sign) => { const n = Math.abs(q) * 4; for (let i = 0; i < n; i++) { const a = ((i + 0.5) / n) * Math.PI * 2; const points = trace(cx + Math.cos(a) * 16, cy + Math.sin(a) * 16, sign); line(ctx, points, 'rgba(127, 227, 255, .5)', 1.6); const k = Math.min(points.length - 2, 14); if (k > 1) { const [p, r] = sign > 0 ? [points[k], points[k + 1]] : [points[k + 1], points[k]]; const t = Math.atan2(r[1] - p[1], r[0] - p[0]); arrow(ctx, p[0], p[1], p[0] + Math.cos(t) * 9, p[1] + Math.sin(t) * 9, colors.cyan, 1.6); } } };
            const positive = charges.filter(([, , q]) => q > 0);
            const negative = charges.filter(([, , q]) => q < 0);
            const plus = positive.reduce((s, c) => s + c[2], 0); const minus = -negative.reduce((s, c) => s + c[2], 0);
            (plus >= minus ? positive : negative).forEach(([cx, cy, q]) => drawLines(cx, cy, q, plus >= minus ? 1 : -1));
            const f = params.q1 * params.q2;
            charges.forEach(([cx, cy, q], i) => {
                const outward = i ? 1 : -1;
                if (f) { const long = 22 + Math.min(46, Math.log10(1 + force() * 40) * 16); const dir = f > 0 ? outward : -outward; arrow(ctx, cx + dir * 18, cy, cx + dir * (18 + long), cy, colors.yellow, 4); }
                circle(ctx, cx, cy, 16, q > 0 ? colors.red : q < 0 ? colors.blue : '#5A6385', '#fff', 2);
                text(ctx, q > 0 ? '+' : q < 0 ? '−' : '0', cx, cy, { size: 18, weight: 800 });
                text(ctx, `${format(q)} μC`, cx, cy + 30, { size: 12 });
            });
            text(ctx, `r = ${format(params.distance)} m`, width / 2, height - 28, { size: 13, color: colors.muted });
        },
    };
}
