/** O'nli kasrga bo'lish: ikkala sonda vergul bir xil suriladi va bo'luvchi necha marta sig'ishi sanaladi. */
export default ({ params, labels, readout, info, format, text, circle, rect, colors }) => {
    let clock = 0; const [a, b] = [() => params.a / 10, () => params.b / 10]; const refresh = () => { const natural = params.b % 10 === 0; readout('shift', natural ? `${a()} : ${b()}` : `${params.a} : ${params.b}`); readout('answer', format(a() / b(), 3)); readout('check', `${b()} · ${format(a() / b(), 3)} ${Number.isInteger((a() / b()) * 1000) ? '=' : '≈'} ${format(a())}`); info(`${a()} : ${b()} = ${format(a() / b(), 3)}`, natural ? labels.natural : labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 9) clock = 0; },
        draw(ctx, w, h) {
            const k = Math.max(0, Math.min(1, (clock - 0.8) / 1.2)); const s = Math.min(44, w * 0.09); const show = (v, x, tint) => { const t = v.toFixed(1).replace('.', ''); const cell = s * 0.72; const x0 = x - (t.length * cell) / 2; [...t].forEach((d, i) => text(ctx, d, x0 + (i + 0.5) * cell, h * 0.14, { size: s, weight: 800, color: tint })); const dot = x0 + (t.length - 1 + k) * cell; const hop = Math.sin(k * Math.PI) * 24; circle(ctx, dot, h * 0.14 + s * 0.36 + hop * 0.3, 5, colors.yellow); if (k > 0 && k < 1) ctx.globalAlpha = 1; }; show(a(), w * 0.3, colors.cyan); text(ctx, ':', w * 0.5, h * 0.14, { size: s, weight: 800 }); show(b(), w * 0.68, colors.orange);
            const [x, bw, y, tall] = [w * 0.06, w * 0.88, h * 0.36, h * 0.13]; const u = bw / a(); rect(ctx, x, y, bw, tall, 'rgba(127, 227, 255, .25)', { stroke: colors.cyan }); text(ctx, a(), x + bw / 2, y - 16, { size: 18, weight: 800, color: colors.cyan }); const many = a() / b(); const seen = Math.min(many, Math.max(0, clock - 2.2) * Math.max(1.6, many / 3)); for (let i = 0; i < Math.min(60, Math.ceil(seen)); i++) { const part = Math.min(1, seen - i); rect(ctx, x + i * b() * u + 1, y + tall + 12, b() * u * part - 2, tall, i % 2 ? colors.orange : '#FFBE85', { radius: 4 }); if (b() * u > 30 && part > 0.9) text(ctx, i + 1, x + (i + 0.5) * b() * u, y + tall * 1.5 + 12, { size: 17, weight: 800, color: '#10142A' }); } text(ctx, `${a()} : ${b()} = ${format(many, 3)}`, w * 0.43, h * 0.8, { size: 28, weight: 800, color: colors.yellow });
        },
    };
};
