/** Sonning kasrini topish va kasriga ko'ra sonni topish. */
export default ({ params, labels, readout, info, optionLabel, text, line, rect, fraction, colors }) => {
    let clock = 0; const n = () => Math.min(params.top, params.bottom); const one = () => params.unit; const whole = () => one() * params.bottom; const part = () => one() * n(); const refresh = () => { const f = `${n()}/${params.bottom}`; if (params.task === 'part') { readout('given', `${f} · ${whole()}`); readout('steps', `${whole()} : ${params.bottom} · ${n()}`); readout('answer', part()); } else { readout('given', `x · ${f} = ${part()}`); readout('steps', `${part()} : ${n()} · ${params.bottom}`); readout('answer', whole()); } info(optionLabel('task'), labels.notes[params.task]); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 9) clock = 0; },
        draw(ctx, w, h) {
            const d = params.bottom; const [x, bw, y, tall] = [w * 0.06, w * 0.88, h * 0.3, h * 0.2]; const direct = params.task === 'part'; const cut = clock > 1.4; const u = bw / d; for (let i = 0; i < d; i++) { const lit = i < n(); const seen = direct || lit || clock > 4; rect(ctx, x + i * u + (cut ? 2 : 0), y, u - (cut ? 4 : 0), tall, lit ? colors.yellow : seen ? '#5B6CB0' : 'rgba(142, 153, 199, .12)', { radius: cut ? 5 : 0 }); if (cut && clock > 2.6 && seen) text(ctx, one(), x + (i + 0.5) * u, y + tall / 2, { size: Math.min(26, u * 0.42), weight: 800, color: '#10142A' }); }
            const span = (n1, py, value, tint, up) => { line(ctx, [[x, py + (up ? 10 : -10)], [x, py], [x + n1 * u, py], [x + n1 * u, py + (up ? 10 : -10)]], tint, 3); text(ctx, value, x + (n1 * u) / 2, py + (up ? -18 : 20), { size: 25, weight: 800, color: tint }); }; span(d, y - 26, direct || clock > 5 ? whole() : '?', colors.cyan, true); span(n(), y + tall + 24, !direct || clock > 5 ? part() : '?', colors.yellow, false); fraction(ctx, n(), d, w * 0.2, h * 0.8, { size: 26, color: colors.yellow }); if (clock > 5) text(ctx, direct ? `${whole()} : ${d} · ${n()} = ${part()}` : `${part()} : ${n()} · ${d} = ${whole()}`, w * 0.52, h * 0.8, { size: Math.min(24, w * 0.05), weight: 800 });
        },
    };
};
