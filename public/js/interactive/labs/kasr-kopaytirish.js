/** Kasrlarni ko'paytirish: birlik kvadratda ikki bo'yalgan qism kesishmasi. */
export default ({ params, labels, readout, info, text, line, rect, fraction, colors }) => {
    let clock = 0; const gcd = (a, b) => (b ? gcd(b, a % b) : a); const tops = () => [Math.min(params.a, params.b), Math.min(params.c, params.d)]; const refresh = () => { const [a, c] = tops(); const [n, d] = [a * c, params.b * params.d]; const g = gcd(n, d); readout('rule', `(${a} · ${c})/(${params.b} · ${params.d})`); readout('answer', `${n}/${d}`); readout('short', `${n / g}/${d / g}`); info(`${a}/${params.b} · ${c}/${params.d} = ${n}/${d}`, labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 8) clock = 0; },
        draw(ctx, w, h) {
            const [a, c] = tops(); const { b, d } = params; const s = Math.min(w * 0.56, h * 0.64); const [x, y] = [w * 0.36 - s / 2, h * 0.1]; const [p, q] = [Math.min(1, clock / 1.2), Math.max(0, Math.min(1, (clock - 1.4) / 1.2))]; rect(ctx, x, y, s, s, 'rgba(142, 153, 199, .1)', { stroke: '#DCE6FF' }); rect(ctx, x, y, ((s * a) / b) * p, s, 'rgba(90, 169, 255, .45)'); rect(ctx, x, y, s * q, (s * c) / d, 'rgba(255, 159, 85, .45)'); if (q === 1) rect(ctx, x, y, (s * a) / b, (s * c) / d, 'rgba(95, 211, 141, .85)', { stroke: colors.green, lineWidth: 3 }); for (let i = 1; i < b; i++) line(ctx, [[x + (i * s) / b, y], [x + (i * s) / b, y + s]], 'rgba(220, 230, 255, .5)', 1.5); if (q) for (let i = 1; i < d; i++) line(ctx, [[x, y + (i * s) / d], [x + s * q, y + (i * s) / d]], 'rgba(220, 230, 255, .5)', 1.5); const [fx, f] = [w * 0.82, Math.min(28, w * 0.055, h * 0.062)]; fraction(ctx, a, b, fx, h * 0.17, { size: f, color: colors.blue }); text(ctx, '·', fx, h * 0.285, { size: f, weight: 800 }); fraction(ctx, c, d, fx, h * 0.39, { size: f, color: colors.orange }); if (q === 1) { text(ctx, '=', fx, h * 0.5, { size: f, weight: 800 }); fraction(ctx, a * c, b * d, fx, h * 0.63, { size: f * 1.1, color: colors.green }); } text(ctx, q === 1 ? `${a * c} / ${b * d}` : '', x + s / 2, y + s + 26, { size: 22, weight: 800, color: colors.green });
        },
    };
};
