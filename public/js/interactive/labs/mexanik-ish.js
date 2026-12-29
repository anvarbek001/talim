/** Mexanik ish: kuchning ko'chish yo'nalishidagi qismi ish bajaradi. */
export default ({ params, labels, readout, info, format, text, line, arrow, rect, colors }) => {
    let [clock, way] = [0, 0];
    const work = () => params.force * params.distance * Math.cos((params.angle * Math.PI) / 180);
    const refresh = () => { const a = work(); readout('work', `${format(a, 0)} J`); readout('part', `${format(params.force * Math.cos((params.angle * Math.PI) / 180), 1)} N`); readout('sign', labels.signs[Math.abs(a) < 0.5 ? 1 : a > 0 ? 0 : 2]); info(`A = ${params.force} · ${format(params.distance, 1)} · cos ${params.angle}° = ${format(a, 0)} J`, labels.notes[Math.abs(a) < 0.5 ? 1 : a > 0 ? 0 : 2]); };
    refresh();
    return {
        change() { way = 0; refresh(); },
        step(dt) { clock += dt; way += dt * 0.3; if (way > 1.4) way = 0; },
        draw(ctx, w, h) {
            const base = h * 0.62; const a = (params.angle * Math.PI) / 180; const [from, to] = [w * 0.2, w * 0.2 + (params.distance / 10) * w * 0.55]; const x = from + (to - from) * Math.min(1, way);
            rect(ctx, 0, base, w, 10, '#6B7596'); [from, to].forEach((v) => line(ctx, [[v, base + 12], [v, base + 34]], colors.muted, 2)); arrow(ctx, from, base + 24, to, base + 24, colors.cyan, 3); text(ctx, `s = ${format(params.distance, 1)} m`, (from + to) / 2, base + 46, { size: 15, color: colors.cyan });
            rect(ctx, x - 34, base - 54, 68, 54, '#C98A4B', { radius: 5, stroke: '#7A4E22' }); line(ctx, [[x - 34, base - 54], [x + 34, base]], '#7A4E22', 2);
            const f = 30 + params.force * 0.9; const [ex, ey] = [x + Math.cos(a) * f, base - 27 - Math.sin(a) * f]; if (params.angle % 180) { arrow(ctx, x, base - 27, ex, base - 27, 'rgba(95, 211, 141, .9)', 3); line(ctx, [[ex, base - 27], [ex, ey]], colors.muted, 1.5, [5, 5]); }
            arrow(ctx, x, base - 27, ex, ey, colors.red, 5); text(ctx, 'F', ex + 12, ey - 10, { size: 18, weight: 800, color: colors.red });
            const value = work() * Math.min(1, way); const mid = w * 0.4; const full = w * 0.34; rect(ctx, mid - full, h - 42, full * 2, 14, 'rgba(255, 255, 255, .1)', { radius: 7 }); const long = (Math.abs(value) / 1000) * full; rect(ctx, value < 0 ? mid - long : mid, h - 42, long, 14, value < 0 ? colors.red : colors.green, { radius: 7 }); text(ctx, `A = ${format(value, 0)} J`, mid, h - 58, { size: 18, weight: 800, color: colors.yellow });
        },
    };
};
