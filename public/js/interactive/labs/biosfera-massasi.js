/** Biosfera biomassasi: quruqlik va okean, o'simlik va hayvonlar massasi solishtiriladi. */
export default ({ params, labels, data, readout, info, optionLabel, format, text, line, circle, note, colors }) => {
    let [clock, shown] = [0, []]; const rows = () => data.sets[params.view]; const refresh = () => { const list = rows(); const top = list.indexOf(Math.max(...list)); const sum = list.reduce((a, b) => a + b, 0); readout('most', labels.names[params.view][top]); readout('share', `${format((list[top] / sum) * 100, 1)} %`); readout('sum', `${format(sum, sum < 10 ? 1 : 0)} ${labels.unit}`); info(optionLabel('view'), labels.notes[params.view]); }; refresh();
    return {
        change() { shown = []; refresh(); },
        step(dt) { clock += dt; shown = rows().map((v, i) => (shown[i] ?? 0) + (v - (shown[i] ?? 0)) * Math.min(1, dt * 3)); },
        draw(ctx, w, h) {
            const list = rows(); const n = list.length; const names = labels.names[params.view]; const icons = data.icons[params.view]; const big = Math.max(...list); const [base, tall] = [h * 0.66, h * 0.47]; const gap = (w * 0.92) / n; list.forEach((v, i) => { const x = w * 0.04 + (i + 0.5) * gap; const now = shown[i] ?? 0; const R = Math.max(4, Math.sqrt(now / big) * Math.min(gap * 0.47, tall * 0.5)); circle(ctx, x, base - R, R + Math.sin(clock * 2 + i) * 1.4, `${data.tints[i]}55`, data.tints[i], 4); const s = Math.max(16, R * 1.05); text(ctx, icons[i], x, R < 13 ? base - R * 2 - 17 : base - R, { size: Math.min(s, 95) }); text(ctx, `${format(v, v < 0.01 ? 3 : v < 10 ? 2 : 0)}`, x, base + 17, { size: 17, weight: 800, color: data.tints[i] }); note(ctx, names[i], x, base + 38 + (i % 2) * 20, gap * (i === n - 1 ? 0.95 : 1.7), { size: Math.min(13, w * 0.029), weight: 700, color: colors.muted }); }); line(ctx, [[w * 0.04, base], [w * 0.96, base]], colors.muted, 2); text(ctx, optionLabel('view'), w * 0.43, h * 0.92, { size: Math.min(21, w * 0.045), weight: 800, color: colors.yellow });
        },
    };
};
