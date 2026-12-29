/** Radioaloqa: tovush signali yuqori chastotali tashuvchini modulyatsiya qiladi, qabul qilgichda ajratib olinadi. */
export default ({ params, labels, readout, info, optionLabel, format, line, note, colors }) => {
    let clock = 0; const sound = (t) => Math.sin(t * params.sound); const refresh = () => { readout('wave', `${format(300 / params.carrier, 2)} m`); readout('kind', optionLabel('mode')); readout('received', params.tuned ? labels.clear : labels.noise); info(labels.titles[params.tuned ? 0 : 1], params.tuned ? labels.notes[params.mode] : labels.off); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const rows = [0.13, 0.32, 0.51, 0.72].map((k) => k * h); const amp = h * 0.066; const [l, r] = [w * 0.27, w - 20]; const freq = 9 + params.carrier / 8; const f = [(x) => sound(x), (x) => Math.sin(x * freq), (x) => (params.mode === 'am' ? (0.55 + 0.45 * sound(x)) * Math.sin(x * freq) : Math.sin(x * freq + 5 * -Math.cos(x * params.sound))), (x) => (params.tuned ? sound(x) : Math.sin(x * 23) * Math.sin(x * 37 + 1) * 0.45)]; rows.forEach((y, i) => { const wide = Math.round(r - l); line(ctx, Array.from({ length: wide }, (_, n) => { const x = (n / 90) - clock * 1.6; return [l + n, y - f[i](x) * amp]; }), [colors.green, colors.muted, colors.yellow, params.tuned ? colors.cyan : colors.red][i], i === 1 ? 1.6 : 2.6); note(ctx, labels.rows[i], w * 0.13, y - 6, w * 0.22, { size: w > 560 ? 14 : 11, color: '#FFFFFF' }); });
            const y = h * 0.88; [[w * 0.2, 1], [w * 0.78, -1]].forEach(([x, dir], i) => { line(ctx, [[x, y + 22], [x, y - 22]], '#C9D3F5', 4); line(ctx, [[x - 11, y + 22], [x, y - 8], [x + 11, y + 22]], '#C9D3F5', 3); if (!i) for (let n = 0; n < 5; n++) { const k = (clock * 0.45 + n / 5) % 1; ctx.beginPath(); ctx.arc(x, y - 22, 8 + k * w * 0.52, -0.22, 0.22); ctx.strokeStyle = `rgba(255, 209, 92, ${1 - k})`; ctx.lineWidth = 3; ctx.stroke(); } void dir; });
        },
    };
};
