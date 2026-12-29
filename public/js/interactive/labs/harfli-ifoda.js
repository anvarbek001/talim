/** Harfli ifoda — mashina: harf o'rniga son qo'yilsa, ifodaning qiymati chiqadi. */
export default ({ params, labels, readout, info, format, text, line, circle, rect, colors }) => {
    let clock = 0; const value = (x) => params.a * x + params.b; const rule = (x) => `${params.a} · ${x} ${params.b < 0 ? '−' : '+'} ${Math.abs(params.b)}`; const refresh = () => { readout('expression', rule('x')); readout('step', `${params.a} · ${params.x} = ${params.a * params.x}`); readout('value', format(value(params.x))); info(`x = ${params.x}`, labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock = (clock + dt) % 7; },
        draw(ctx, w, h) {
            const y = h * 0.32; const stops = [0.09, 0.36, 0.64, 0.91].map((k) => k * w); const bw = Math.min(w * 0.2, 170); line(ctx, [[0, y + 38], [w, y + 38]], '#4B5686', 10); for (let i = 0; i < 14; i++) circle(ctx, ((i + (clock * 0.8) % 1) * w) / 13, y + 38, 4, '#8E99C7'); const t = Math.min(3, clock * 0.62); const seg = Math.min(2, Math.floor(t)); const x = stops[seg] + (stops[seg + 1] - stops[seg]) * Math.min(1, t - seg); const shown = t < 1 ? params.x : t < 2 ? params.a * params.x : value(params.x); circle(ctx, x, y, 27, t < 1 ? colors.cyan : t < 2 ? colors.orange : colors.green); text(ctx, format(shown), x, y, { size: 22, weight: 800, color: '#10142A' });
            [[stops[1], `× ${params.a}`, colors.orange], [stops[2], `${params.b < 0 ? '−' : '+'} ${Math.abs(params.b)}`, colors.green]].forEach(([bx, name, tint]) => { rect(ctx, bx - bw / 2, y - 78, bw, 108, 'rgba(38, 48, 96, .94)', { radius: 16, stroke: tint, lineWidth: 4 }); text(ctx, name, bx, y - 24, { size: 28, weight: 800, color: tint }); }); text(ctx, 'x', stops[0], y - 48, { size: 26, weight: 800, color: colors.cyan });
            const list = [0, 1, 2, 3, 4, 5]; const [l, cw, ty] = [w * 0.08, (w * 0.84) / 7, h * 0.62]; const ch = Math.min(44, h * 0.09); ['x', rule('x').replaceAll(' ', '')].forEach((name, r) => { rect(ctx, l, ty + r * ch, cw * 7, ch - 3, 'rgba(142, 153, 199, .12)', { radius: 6 }); text(ctx, name, l + cw / 2, ty + (r + 0.45) * ch, { size: Math.min(15, cw * 0.27), weight: 800, color: colors.muted }); list.forEach((n) => { const hot = n === params.x; text(ctx, r ? format(value(n)) : n, l + (n + 1.5) * cw, ty + (r + 0.45) * ch, { size: hot ? 21 : 16, weight: 800, color: hot ? colors.yellow : colors.text }); }); });
        },
    };
};
