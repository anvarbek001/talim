/** Aylanadagi burchaklar: ichki chizilgan va markaziy burchak, urinma. */
export default function circleAngles({ params, labels, readout, format, colors, line, circle, text, set, shape }) {
    const deg = Math.PI / 180;
    const small = () => (params.arc > 180 ? 360 - params.arc : params.arc);
    const free = () => params.arc + (params.point / 100) * (360 - params.arc);
    function describe() { readout('arc', `${params.arc}°`); readout('central', `${params.mode === 'inscribed' ? params.arc : small()}°`); readout('inscribed', params.mode === 'inscribed' ? `${format(params.arc / 2)}°` : '—'); readout('rule', params.mode === 'inscribed' ? (params.arc === 180 ? labels.right : labels.half) : labels.tangent); }
    describe();
    return {
        change: describe,
        drag(x, y, width, height) { if (params.mode !== 'inscribed') return; let a = Math.atan2(height * 0.46 - y, x - width / 2) / deg + 90 + params.arc / 2; a = ((a % 360) + 360) % 360; if (a > params.arc) { set('point', Math.min(97, Math.max(3, ((a - params.arc) / (360 - params.arc)) * 100))); describe(); } },
        draw(ctx, width, height) {
            const [cx, cy] = [width / 2, height * 0.46]; const R = Math.min(width * 0.37, height * 0.36);
            // Yoy pastda simmetrik turadi
            const at = (a, r = R) => { const t = (a - 90 - params.arc / 2) * deg; return [cx + Math.cos(t) * r, cy - Math.sin(t) * r]; };
            circle(ctx, cx, cy, R, 'rgba(90, 169, 255, .12)', colors.blue, 3); const [A, B] = [at(0), at(params.arc)];
            if (params.mode === 'inscribed') {
                line(ctx, Array.from({ length: 61 }, (_, i) => at((params.arc * i) / 60)), colors.yellow, 6); const C = at(free()); shape(ctx, [A, [cx, cy], B], null, colors.orange, 2.5); line(ctx, [A, C, B], colors.green, 3.5); circle(ctx, cx, cy, 5, colors.orange); circle(ctx, ...C, 8, colors.green, '#fff', 2);
                text(ctx, `${params.arc}°`, cx, cy + (params.arc > 250 ? -18 : 22), { size: 16, color: colors.orange }); const l = Math.hypot(cx - C[0], cy - C[1]); text(ctx, `${format(params.arc / 2)}°`, C[0] - ((cx - C[0]) / l) * 24, C[1] - ((cy - C[1]) / l) * 18, { size: 15, color: colors.green });
            } else {
                const half = Math.min(small(), 140) * deg / 2; const out = R / Math.cos(half); const k = Math.min(1, (width / 2 - 20) / out, (height * 0.62) / (R + out) * 1.4); const r = R * k; const ox = cx - (out * k - r) / 2; const P = [ox + out * k, cy]; const [T1, T2] = [-half, half].map((a) => [ox + Math.cos(a) * r, cy + Math.sin(a) * r]);
                ctx.clearRect(0, 0, width, height); circle(ctx, ox, cy, r, 'rgba(90, 169, 255, .15)', colors.blue, 3); [T1, T2].forEach((t) => { line(ctx, [P, t], colors.green, 3.5); line(ctx, [[ox, cy], t], colors.orange, 2.5); circle(ctx, ...t, 5, colors.yellow); const [ux, uy] = [(ox - t[0]) / r * 11, (cy - t[1]) / r * 11]; const l = Math.hypot(P[0] - t[0], P[1] - t[1]); const [vx, vy] = [(P[0] - t[0]) / l * 11, (P[1] - t[1]) / l * 11]; line(ctx, [[t[0] + ux, t[1] + uy], [t[0] + ux + vx, t[1] + uy + vy], [t[0] + vx, t[1] + vy]], '#fff', 2); }); circle(ctx, ox, cy, 5, colors.orange); circle(ctx, ...P, 6, colors.green); text(ctx, 'O', ox - 13, cy, { size: 14 }); text(ctx, 'P', P[0] + 2, P[1] + 18, { size: 14 });
            }
            text(ctx, 'A', A[0] - 12, params.mode === 'inscribed' ? A[1] + 14 : -20, { size: 14 }); text(ctx, 'B', B[0] + 12, params.mode === 'inscribed' ? B[1] + 14 : -20, { size: 14 });
        },
    };
}
