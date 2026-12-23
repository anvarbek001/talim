/** Uchburchaklar tengligining uch alomati: ustma-ust qo'yish. */
export default function congruence({ params, labels, readout, format, colors, line, circle, text, shape }) {
    let k = 0;
    const deg = Math.PI / 180;
    function solve() {
        if (params.sign === 'sas') { const { b, c, A } = params; return { b, c, A }; }
        if (params.sign === 'asa') { const C = 180 - params.A - params.B; if (C <= 0) return null; return { A: params.A, c: params.c, b: (params.c * Math.sin(params.B * deg)) / Math.sin(C * deg) }; }
        const { a, b, c } = params; if (a + b <= c || a + c <= b || b + c <= a) return null; return { b, c, A: Math.acos((b * b + c * c - a * a) / (2 * b * c)) / deg };
    }
    function describe() { const t = solve(); readout('sign', labels[params.sign]); if (!t) { readout('sides', labels.impossible); readout('angles', '—'); readout('area', '—'); return; } const a = Math.sqrt(t.b ** 2 + t.c ** 2 - 2 * t.b * t.c * Math.cos(t.A * deg)); const B = Math.acos(Math.max(-1, Math.min(1, (a * a + t.c ** 2 - t.b ** 2) / (2 * a * t.c)))) / deg; readout('sides', `${format(a, 1)}; ${format(t.b, 1)}; ${format(t.c, 1)}`); readout('angles', `${format(t.A, 0)}°; ${format(B, 0)}°; ${format(180 - t.A - B, 0)}°`); readout('area', format((t.b * t.c * Math.sin(t.A * deg)) / 2, 1)); }
    describe();
    return {
        change() { k = 0; describe(); }, action() { k = 0; },
        step(dt) { k = Math.min(1, k + dt * 0.35); },
        draw(ctx, width, height) {
            const t = solve();
            if (!t) { text(ctx, labels.impossible, width / 2, height / 2, { size: 15, color: colors.orange }); return; }
            const points = [[0, 0], [t.c, 0], [t.b * Math.cos(t.A * deg), t.b * Math.sin(t.A * deg)]];
            const xs = points.map((p) => p[0]); const w = Math.max(...xs) - Math.min(...xs); const h = points[2][1];
            const u = Math.min((width * 0.42) / w, (height * 0.4) / h);
            const mid = [(Math.max(...xs) + Math.min(...xs)) / 2, h / 2];
            const place = (cx, cy, turn) => points.map(([x, y]) => { const [dx, dy] = [(x - mid[0]) * u, -(y - mid[1]) * u]; return [cx + dx * Math.cos(turn) - dy * Math.sin(turn), cy + dx * Math.sin(turn) + dy * Math.cos(turn)]; });
            const e = k * k * (3 - 2 * k);
            const one = place(width * 0.27, height * 0.32, 0); const goal = [width * 0.27, height * 0.32]; const from = [width * 0.72, height * 0.62];
            const two = place(from[0] + (goal[0] - from[0]) * e, from[1] + (goal[1] - from[1]) * e, 2.4 * (1 - e));
            shape(ctx, one, 'rgba(90, 169, 255, .4)', colors.blue, 3); shape(ctx, two, 'rgba(255, 209, 92, .35)', colors.yellow, 3);
            [one, two].forEach((p, i) => {
                const known = { sas: [[0, 1], [0, 2]], asa: [[0, 1]], sss: [[0, 1], [0, 2], [1, 2]] }[params.sign];
                known.forEach(([a, b], n) => { const [x, y] = [(p[a][0] + p[b][0]) / 2, (p[a][1] + p[b][1]) / 2]; const l = Math.hypot(p[b][0] - p[a][0], p[b][1] - p[a][1]); const [nx, ny] = [-(p[b][1] - p[a][1]) / l, (p[b][0] - p[a][0]) / l]; const [tx, ty] = [(p[b][0] - p[a][0]) / l, (p[b][1] - p[a][1]) / l]; for (let j = 0; j <= n; j++) { const o = (j - n / 2) * 5; line(ctx, [[x + tx * o + nx * 7, y + ty * o + ny * 7], [x + tx * o - nx * 7, y + ty * o - ny * 7]], '#fff', 2); } });
                ({ sas: [0], asa: [0, 1], sss: [] })[params.sign].forEach((v) => { const [a, b] = [p[(v + 1) % 3], p[(v + 2) % 3]]; const [s, f] = [Math.atan2(a[1] - p[v][1], a[0] - p[v][0]), Math.atan2(b[1] - p[v][1], b[0] - p[v][0])]; ctx.beginPath(); ctx.arc(p[v][0], p[v][1], 20 + v * 5, s, f, ((f - s + Math.PI * 4) % (Math.PI * 2)) > Math.PI); ctx.strokeStyle = colors.red; ctx.lineWidth = 3; ctx.stroke(); });
                if (i === 0) ['A', 'B', 'C'].forEach((name, v) => { const [x, y] = p[v]; const d = Math.hypot(x - width * 0.27, y - height * 0.32); text(ctx, name, x + ((x - width * 0.27) / d) * 15, y + ((y - height * 0.32) / d) * 15, { size: 14 }); }); else p.forEach(([x, y]) => circle(ctx, x, y, 4, colors.yellow));
            });
            text(ctx, k === 1 ? labels.match : labels.moving, 16, height - 26, { align: 'left', size: 13, color: k === 1 ? colors.green : colors.muted });
        },
    };
}
