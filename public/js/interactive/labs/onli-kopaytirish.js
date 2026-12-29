/** O'nli kasrlarni ko'paytirish: birlik kvadratda yuzdan bo'laklar sanaladi. */
export default ({ params, labels, readout, info, format, text, line, rect, colors }) => {
    let clock = 0; const refresh = () => { const { a, b } = params; readout('answer', `${a / 10} · ${b / 10} = ${format((a * b) / 100)}`); readout('whole', `${a} · ${b} = ${a * b}`); readout('places', '1 + 1 = 2'); info(`${a / 10} · ${b / 10} = ${format((a * b) / 100)}`, a < 10 && b < 10 ? labels.small : labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 8) clock = 0; },
        draw(ctx, w, h) {
            const { a, b } = params; const s = Math.min(w * 0.72, h * 0.64); const u = s / 20; const [x, y] = [w / 2 - s / 2, h * 0.08]; for (let i = 0; i < 4; i++) rect(ctx, x + (i % 2) * s / 2, y + Math.floor(i / 2) * s / 2, s / 2, s / 2, 'rgba(142, 153, 199, .06)', { stroke: '#8E99C7' }); for (let i = 1; i < 20; i++) { line(ctx, [[x + i * u, y], [x + i * u, y + s]], colors.grid, 1); line(ctx, [[x, y + i * u], [x + s, y + i * u]], colors.grid, 1); } const [p, q] = [Math.min(1, clock / 1.2), Math.max(0, Math.min(1, (clock - 1.2) / 1.2))]; rect(ctx, x, y, a * u * p, s, 'rgba(90, 169, 255, .3)'); rect(ctx, x, y, s, b * u * q, 'rgba(255, 159, 85, .3)'); if (q === 1) rect(ctx, x, y, a * u, b * u, `rgba(95, 211, 141, ${0.6 + Math.sin(clock * 4) * 0.12})`, { stroke: colors.green, lineWidth: 3 }); text(ctx, a / 10, x + (a * u) / 2, y - 16, { size: 20, weight: 800, color: colors.blue }); text(ctx, b / 10, x - 24, y + (b * u) / 2, { size: 20, weight: 800, color: colors.orange }); if (q === 1) text(ctx, `${a * b}/100 = ${format((a * b) / 100)}`, w * 0.42, h * 0.84, { size: 27, weight: 800, color: colors.green });
        },
    };
};
