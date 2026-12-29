/** Qarama-qarshi sonlar va modul: noldan bir xil masofada, ammo turli tomonda. */
export default ({ params, labels, readout, info, format, set, text, line, circle, arrow, rect, colors }) => {
    let [clock, shown] = [0, 0]; const refresh = () => { const a = params.value; readout('opposite', format(-a)); readout('modulus', `|${format(a)}| = ${Math.abs(a)}`); readout('sum', `${format(a)} + (${format(-a)}) = 0`); info(`|${format(a)}| = |${format(-a)}| = ${Math.abs(a)}`, a === 0 ? labels.zero : labels.note); }; refresh(); shown = params.value;
    return {
        change() { clock = 0; refresh(); },
        drag(x, y, w) { set('value', Math.round((((x - w / 2) / (w * 0.43)) * 10) * 2) / 2); refresh(); },
        step(dt) { clock += dt; shown += (params.value - shown) * Math.min(1, dt * 6); },
        draw(ctx, w, h) {
            const [cx, y, u] = [w / 2, h * 0.42, (w * 0.43) / 10]; const at = (v) => cx + v * u; rect(ctx, cx - 3, h * 0.1, 6, h * 0.56, 'rgba(183, 156, 255, .35)', { radius: 3 }); arrow(ctx, w * 0.03, y, w * 0.985, y, colors.text, 3); for (let v = -10; v <= 10; v++) { line(ctx, [[at(v), y - 8], [at(v), y + 8]], colors.muted, 2); if (v % 2 === 0) text(ctx, format(v), at(v), y + 26, { size: Math.min(15, w * 0.03) }); } const k = Math.min(1, clock); [[shown, colors.cyan, 'a'], [-shown, colors.orange, '−a']].forEach(([v, tint, name], i) => { const reach = v * k; const lift = 34 + i * 0; if (Math.abs(reach) * u > 6) { arrow(ctx, cx, y - lift, at(reach), y - lift, tint, 5); text(ctx, Math.abs(params.value), at(v / 2), y - lift - 20, { size: 20, weight: 800, color: tint }); } circle(ctx, at(v), y, 11, tint, '#FFFFFF', 2); text(ctx, name, at(v), y - 74, { size: 22, weight: 800, color: tint }); }); text(ctx, `|${format(params.value)}| = |${format(-params.value)}| = ${Math.abs(params.value)}`, w * 0.45, h * 0.78, { size: 26, weight: 800, color: colors.yellow });
        },
    };
};
