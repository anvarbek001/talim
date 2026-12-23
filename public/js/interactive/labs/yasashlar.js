/** Sirkul va chizg'ich yordamida yasashlar. */
export default function constructions({ params, labels, readout, info, colors, line, circle, text }) {
    let k = 0;
    const COUNT = { bisector: 3, middle: 3, triangle: 3, perpendicular: 3 };
    const describe = () => { const s = Math.min(COUNT[params.task] - 1, Math.floor(k)); readout('task', labels.names[params.task]); readout('step', `${s + 1} / 3`); info(`${s + 1}`, labels.steps[params.task][s]); };
    describe();
    return {
        change() { k = 0; describe(); }, action() { k = 0; describe(); },
        step(dt) { const before = Math.floor(k); k = Math.min(3, k + dt * params.speed * 0.3); if (Math.floor(k) !== before) describe(); },
        draw(ctx, width, height) {
            const part = (n) => Math.min(1, Math.max(0, k - n));
            const [cx, cy] = [width / 2, height * 0.46]; const s = Math.min(width, height) * 0.3;
            const arc = (x, y, r, from, to, t, color = colors.cyan) => { if (t <= 0) return; const end = from + (to - from) * t; ctx.beginPath(); ctx.arc(x, y, r, from, end, to < from); ctx.strokeStyle = color; ctx.lineWidth = 2; ctx.stroke(); if (t < 1) { const [px, py] = [x + Math.cos(end) * r, y + Math.sin(end) * r]; const top = [(x + px) / 2, Math.max(9, Math.min(y, py) - r * 0.8 - 14)]; line(ctx, [[x, y], top, [px, py]], '#C6D0E6', 4); circle(ctx, ...top, 6, colors.yellow); } };
            const dot = (x, y, name, color = colors.yellow) => { circle(ctx, x, y, 4.5, color); if (name) text(ctx, name, x + 11, y - 11, { size: 13 }); };
            const ruler = (a, b, t, color = colors.green) => { if (t > 0) line(ctx, [a, [a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t]], color, 3.5); };
            if (params.task === 'middle') {
                const [a, b] = [[cx - s, cy], [cx + s, cy]]; const r = s * 1.35; const h = Math.sqrt(r * r - s * s);
                line(ctx, [a, b], colors.text, 3); arc(...a, r, 0.95, -0.95, part(0)); arc(...b, r, Math.PI - 0.95, Math.PI + 0.95, part(1));
                ruler([cx, cy - h - 20], [cx, cy + h + 20], part(2)); if (k > 1.9) { dot(cx, cy - h); dot(cx, cy + h); } if (k >= 3) dot(cx, cy, 'M', colors.red); dot(...a, 'A'); dot(...b, 'B');
            } else if (params.task === 'bisector') {
                const o = [cx - s * 1.1, cy + s * 0.8]; const angle = 1.1; const r = s * 1.15; const p = [o[0] + r, o[1]]; const q = [o[0] + Math.cos(angle) * r, o[1] - Math.sin(angle) * r];
                line(ctx, [o, [o[0] + s * 2.3, o[1]]], colors.text, 3); line(ctx, [o, [o[0] + Math.cos(angle) * s * 2.1, o[1] - Math.sin(angle) * s * 2.1]], colors.text, 3);
                arc(...o, r, 0.08, -angle - 0.08, part(0)); if (k > 1) { dot(...p); dot(...q); }
                const R = r * 0.8; const m = angle / 2; const chord = r * Math.sin(m); const far = r * Math.cos(m) + Math.sqrt(R * R - chord * chord); const e = [o[0] + Math.cos(m) * far, o[1] - Math.sin(m) * far];
                [p, q].forEach((c) => { const a = Math.atan2(e[1] - c[1], e[0] - c[0]); arc(...c, R, a - 0.4, a + 0.4, part(1)); });
                if (k > 1.95) dot(...e); ruler(o, [o[0] + Math.cos(m) * far * 1.25, o[1] - Math.sin(m) * far * 1.25], part(2)); dot(...o, 'O');
            } else if (params.task === 'triangle') {
                const [a, b, c] = [params.a, params.b, params.c]; const x = (b * b + c * c - a * a) / (2 * c); const y2 = b * b - x * x; const u = Math.min((width * 0.62) / c, (height * 0.5) / Math.max(a, b));
                const A = [cx - (c * u) / 2, cy + height * 0.18]; const B = [cx + (c * u) / 2, A[1]];
                ruler(A, B, part(0), colors.text); if (y2 <= 0) { arc(...A, b * u, 0, -Math.PI, part(1)); arc(...B, a * u, 0, -Math.PI, part(1)); if (k > 2) text(ctx, labels.impossible, cx, 26, { color: colors.orange, size: 13.5 }); dot(...A, 'A'); dot(...B, 'B'); return; }
                const C = [A[0] + x * u, A[1] - Math.sqrt(y2) * u]; const [t1, t2] = [Math.atan2(C[1] - A[1], C[0] - A[0]), Math.atan2(C[1] - B[1], C[0] - B[0])];
                arc(...A, b * u, t1 + 0.35, t1 - 0.35, part(1)); arc(...B, a * u, t2 + 0.35, t2 - 0.35, part(1)); ruler(A, C, part(2)); ruler(B, C, part(2)); if (k > 1.95) dot(...C, 'C'); dot(...A, 'A'); dot(...B, 'B');
            } else {
                const M = [cx, cy - s * 0.9]; const y = cy + s * 0.45; const r = s * 1.7; const d = y - M[1]; const h = Math.sqrt(r * r - d * d); const [p, q] = [[cx - h, y], [cx + h, y]]; const R = h * 1.15; const low = y + Math.sqrt(R * R - h * h);
                line(ctx, [[12, y], [width - 12, y]], colors.text, 3); const a = Math.atan2(d, h); arc(...M, r, Math.PI - a + 0.12, a - 0.12, part(0)); if (k > 1) { dot(...p); dot(...q); }
                [p, q].forEach((c) => { const t = Math.atan2(low - c[1], cx - c[0]); arc(...c, R, t - 0.35, t + 0.35, part(1)); }); if (k > 1.95) dot(cx, low); ruler(M, [cx, low + 10], part(2)); dot(...M, 'M', colors.red);
            }
        },
    };
}
