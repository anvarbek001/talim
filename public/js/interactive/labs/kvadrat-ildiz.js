/** Kvadrat ildiz: yuzasi a bo'lgan kvadratning tomoni; irratsional sonlar spirali. */
export default function root({ params, labels, readout, colors, line, circle, text, rect, shape }) {
    const describe = () => { const a = params.value; const r = Math.sqrt(a); const low = Math.floor(r); const whole = Number.isInteger(r); readout('root', whole ? `√${a} = ${r}` : `√${a} ≈ ${r.toFixed(5)}…`); readout('between', whole ? labels.exact : `${low} < √${a} < ${low + 1}`); readout('kind', whole ? labels.rational : labels.irrational); let k = 1; for (let i = 2; i * i <= a; i++) if (a % (i * i) === 0) k = i; readout('simplified', whole ? `${r}` : k > 1 ? `√${a} = ${k}√${a / (k * k)}` : labels.cannot); };
    describe();
    return {
        change: describe,
        draw(ctx, width, height) {
            const r = Math.sqrt(params.value);
            if (params.mode === 'square') {
                const cells = Math.ceil(r); const u = Math.min(width - 90, height - 140) / Math.max(cells, 1); const x = (width - cells * u) / 2; const y = 22;
                rect(ctx, x, y + (cells - r) * u, r * u, r * u, 'rgba(255, 209, 92, .6)', { stroke: colors.yellow, lineWidth: 3 }); for (let i = 0; i <= cells; i++) { line(ctx, [[x + i * u, y], [x + i * u, y + cells * u]], colors.axis, 1); line(ctx, [[x, y + i * u], [x + cells * u, y + i * u]], colors.axis, 1); }
                text(ctx, `S = ${params.value}`, x + (r * u) / 2, y + (cells - r / 2) * u, { size: 19, weight: 800, color: '#10142A' }); text(ctx, `√${params.value}`, x - 24, y + (cells - r / 2) * u, { size: 15, color: colors.yellow });
                const line0 = height - 82; const at = (v) => 24 + (v / 10.4) * (width - 48); line(ctx, [[18, line0], [width - 18, line0]], colors.text, 2); for (let i = 0; i <= 10; i++) { line(ctx, [[at(i), line0 - 5], [at(i), line0 + 5]], colors.text, 1.5); text(ctx, `${i}`, at(i), line0 + 17, { size: 11, color: colors.muted }); } circle(ctx, at(r), line0, 6, colors.yellow, '#fff', 1.5);
            } else {
                const n = Math.min(17, params.value); let angle = 0; const points = [[1, 0]]; for (let i = 1; i < n; i++) { angle += Math.atan(1 / Math.sqrt(i)); points.push([Math.cos(angle) * Math.sqrt(i + 1), Math.sin(angle) * Math.sqrt(i + 1)]); }
                const all = [[0, 0], ...points]; const xs = all.map((p) => p[0]); const ys = all.map((p) => p[1]); const [w, h] = [Math.max(...xs) - Math.min(...xs), Math.max(...ys) - Math.min(...ys)]; const u = Math.min((width - 70) / w, (height - 120) / Math.max(h, 1)); const at = ([x, y]) => [width / 2 + (x - (Math.max(...xs) + Math.min(...xs)) / 2) * u, height * 0.44 - (y - (Math.max(...ys) + Math.min(...ys)) / 2) * u];
                points.forEach((p, i) => { if (!i) return; shape(ctx, [at([0, 0]), at(points[i - 1]), at(p)], `hsla(${i * 21}, 80%, 65%, .4)`, '#C6D0E6', 1.5); }); points.forEach((p, i) => { const [x, y] = at(p); const [ox, oy] = at([0, 0]); const d = Math.hypot(x - ox, y - oy); text(ctx, `√${i + 1}`, x + ((x - ox) / d) * 14, y + ((y - oy) / d) * 12, { size: 12.5, color: Number.isInteger(Math.sqrt(i + 1)) ? colors.green : colors.yellow }); });
                if (params.value > 17) text(ctx, labels.limit, 16, height - 28, { align: 'left', size: 12, color: colors.muted });
            }
        },
    };
}
