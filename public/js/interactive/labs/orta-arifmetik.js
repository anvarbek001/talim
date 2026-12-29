/** O'rta arifmetik: baland ustunlardan olib past ustunlarga berilsa, hammasi tenglashadi. */
export default ({ params, labels, readout, info, format, text, line, rect, colors }) => {
    let [clock, level] = [0, 0]; const list = () => [params.a, params.b, params.c, params.d]; const mean = () => list().reduce((s, v) => s + v, 0) / 4; const refresh = () => { readout('sum', `${list().join(' + ')} = ${mean() * 4}`); readout('mean', `${mean() * 4} : 4 = ${format(mean())}`); readout('range', Math.max(...list()) - Math.min(...list())); info(format(mean()), labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; level += ((clock % 7 > 2 ? 1 : 0) - level) * Math.min(1, dt * 2.4); },
        draw(ctx, w, h) {
            const [low, top] = [h * 0.72, h * 0.1]; const u = (low - top) / 20; const step = (w * 0.84) / 4; const m = mean(); list().forEach((v, i) => { const x = w * 0.08 + step * (i + 0.5); const now = v + (m - v) * level; const bw = step * 0.56; rect(ctx, x - bw / 2, low - now * u, bw, now * u, [colors.blue, colors.orange, colors.green, colors.purple][i], { radius: [8, 8, 0, 0] }); if (v > m) rect(ctx, x - bw / 2, low - v * u, bw, (v - m) * u, null, { stroke: 'rgba(255, 107, 107, .7)' }); text(ctx, level > 0.9 ? format(m) : v, x, low + 24, { size: 23, weight: 800 }); }); const y = low - m * u; line(ctx, [[w * 0.04, y], [w * 0.96, y]], colors.yellow, 3, [9, 7]); text(ctx, format(m), w - 34, y - 18, { size: 20, weight: 800, color: colors.yellow }); line(ctx, [[w * 0.05, low], [w * 0.95, low]], colors.text, 3);
        },
    };
};
