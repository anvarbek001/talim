/** Kasrning asosiy xossasi: surat va maxraj bir songa ko'paytirilsa yoki bo'linsa, qiymat o'zgarmaydi. */
export default ({ params, labels, readout, info, text, line, rect, fraction, colors }) => {
    let [clock, k] = [0, 0]; const gcd = (a, b) => (b ? gcd(b, a % b) : a); const top = () => Math.min(params.top, params.bottom); const refresh = () => { const [n, d, m] = [top(), params.bottom, params.factor]; const g = gcd(n, d); readout('expanded', `${n * m}/${d * m}`); readout('reduced', `${n / g}/${d / g}`); readout('gcd', g); info(`${n}/${d} = ${n * m}/${d * m}`, g > 1 ? labels.reducible : labels.simple); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; k += ((clock % 6 > 1.6 ? 1 : 0) - k) * Math.min(1, dt * 3); },
        draw(ctx, w, h) {
            const [n, d, m] = [top(), params.bottom, params.factor]; const s = Math.min(w * 0.42, h * 0.54); const draw = (cx, cut, tint) => { const [x, y] = [cx - s / 2, h * 0.08]; for (let i = 0; i < d; i++) rect(ctx, x + (i * s) / d, y, s / d, s, i < n ? tint : 'rgba(142, 153, 199, .13)'); for (let i = 0; i <= d; i++) line(ctx, [[x + (i * s) / d, y], [x + (i * s) / d, y + s]], '#10142A', 2.5); for (let i = 1; i < m && cut > 0; i++) line(ctx, [[x, y + (i * s) / m], [x + s * cut, y + (i * s) / m]], '#10142A', 2.5); rect(ctx, x, y, s, s, null, { stroke: '#DCE6FF' }); }; draw(w * 0.26, 0, colors.cyan); draw(w * 0.75, k, colors.orange); const y = h * 0.77; const f = Math.min(32, w * 0.06); fraction(ctx, n, d, w * 0.26, y, { size: f, color: colors.cyan }); text(ctx, '=', w * 0.38, y, { size: f, weight: 800 }); fraction(ctx, `${n} · ${m}`, `${d} · ${m}`, w * 0.52, y, { size: f * 0.85 }); text(ctx, '=', w * 0.66, y, { size: f, weight: 800 }); fraction(ctx, n * m, d * m, w * 0.76, y, { size: f, color: colors.orange });
        },
    };
};
