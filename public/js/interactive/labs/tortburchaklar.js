/** To'rtburchaklar oilasi: xossalari va diagonallari. */
export default function quadrilaterals({ params, labels, readout, format, colors, line, circle, text, shape }) {
    const deg = Math.PI / 180;
    function points() {
        const { a, b } = params; const t = params.angle * deg;
        switch (params.kind) {
            case 'square': return [[0, 0], [a, 0], [a, a], [0, a]];
            case 'rectangle': return [[0, 0], [a, 0], [a, b], [0, b]];
            case 'rhombus': return [[0, 0], [a, 0], [a + a * Math.cos(t), a * Math.sin(t)], [a * Math.cos(t), a * Math.sin(t)]];
            case 'trapezoid': { const top = Math.min(b, a - 0.5); const h = (3 * Math.sin(t)); const off = (a - top) / 2; return [[0, 0], [a, 0], [a - off, h], [off, h]]; }
            default: return [[0, 0], [a, 0], [a + b * Math.cos(t), b * Math.sin(t)], [b * Math.cos(t), b * Math.sin(t)]];
        }
    }
    const len = (p, q) => Math.hypot(p[0] - q[0], p[1] - q[1]);
    function describe() { const p = points(); const area = Math.abs(p.reduce((s, [x, y], i) => { const [nx, ny] = p[(i + 1) % 4]; return s + x * ny - nx * y; }, 0)) / 2; readout('perimeter', format(p.reduce((s, q, i) => s + len(q, p[(i + 1) % 4]), 0))); readout('area', format(area)); readout('diagonals', `${format(len(p[0], p[2]))}; ${format(len(p[1], p[3]))}`); readout('property', labels.properties[params.kind]); }
    describe();
    return {
        change: describe,
        draw(ctx, width, height) {
            const p = points(); const xs = p.map((q) => q[0]); const ys = p.map((q) => q[1]); const [w, h] = [Math.max(...xs) - Math.min(...xs), Math.max(...ys)];
            const u = Math.min((width - 90) / w, (height - 130) / h, 62); const ox = width / 2 - ((Math.max(...xs) + Math.min(...xs)) / 2) * u; const oy = height * 0.46 + (h * u) / 2;
            const q = p.map(([x, y]) => [ox + x * u, oy - y * u]); shape(ctx, q, 'rgba(90, 169, 255, .28)', colors.blue, 3.5);
            const cross = (() => { const [[x1, y1], [x2, y2], [x3, y3], [x4, y4]] = [q[0], q[2], q[1], q[3]]; const d = (x1 - x2) * (y3 - y4) - (y1 - y2) * (x3 - x4); const [m, n] = [x1 * y2 - y1 * x2, x3 * y4 - y3 * x4]; return [(m * (x3 - x4) - (x1 - x2) * n) / d, (m * (y3 - y4) - (y1 - y2) * n) / d]; })();
            if (params.diagonals) { line(ctx, [q[0], q[2]], colors.yellow, 2.5); line(ctx, [q[1], q[3]], colors.orange, 2.5); circle(ctx, ...cross, 5, '#fff'); if (['square', 'rhombus'].includes(params.kind)) { const a = Math.atan2(q[2][1] - q[0][1], q[2][0] - q[0][0]); const [c, s] = [Math.cos(a) * 13, Math.sin(a) * 13]; line(ctx, [[cross[0] + c, cross[1] + s], [cross[0] + c + s, cross[1] + s - c], [cross[0] + s, cross[1] - c]], '#fff', 2); } }
            q.forEach((v, i) => { const before = q[(i + 3) % 4]; const after = q[(i + 1) % 4]; const [s, e] = [Math.atan2(after[1] - v[1], after[0] - v[0]), Math.atan2(before[1] - v[1], before[0] - v[0])]; let turn = s - e; while (turn < 0) turn += Math.PI * 2; ctx.beginPath(); ctx.arc(...v, 17, s, e, true); ctx.strokeStyle = colors.green; ctx.lineWidth = 2; ctx.stroke(); const m = s - turn / 2; text(ctx, `${format(turn / deg, 0)}°`, v[0] + Math.cos(m) * 35, v[1] + Math.sin(m) * 32, { size: 12, color: colors.green }); const [dx, dy] = [v[0] - width / 2, v[1] - height * 0.46]; const l = Math.hypot(dx, dy); text(ctx, 'ABCD'[i], v[0] + (dx / l) * 16, v[1] + (dy / l) * 16, { size: 15 }); });
            [0, 1].forEach((i) => { const [m, n] = [q[i], q[i + 1]]; text(ctx, format(len(p[i], p[i + 1])), (m[0] + n[0]) / 2 + (i ? 18 : 0), (m[1] + n[1]) / 2 + (i ? 0 : 16), { size: 13, color: colors.cyan }); });
        },
    };
}
