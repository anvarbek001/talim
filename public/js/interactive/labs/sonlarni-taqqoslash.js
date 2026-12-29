/** Sonlarni xonama-xona taqqoslash: katta xonadan boshlab birinchi farq qilgan raqam hal qiladi. */
export default ({ params, labels, readout, info, format, text, line, circle, rect, colors }) => {
    let clock = 0; const pair = () => (params.kind === 'decimal' ? [format(params.a / 100), format(params.b / 100)].map((s) => { const [i, f = ''] = s.split('.'); return `${i.padStart(2, ' ')}.${f.padEnd(2, '0')}`; }) : [params.a, params.b].map((n) => String(n).padStart(4, ' ')));
    const sign = () => (params.a < params.b ? '<' : params.a > params.b ? '>' : '='); const differs = () => { const [a, b] = pair(); for (let i = 0; i < a.length; i++) if (a[i] !== b[i]) return i; return a.length; };
    const refresh = () => { const [a, b] = pair().map((s) => s.trim()); readout('answer', `${a} ${sign()} ${b}`); const d = params.a - params.b; readout('gap', format(Math.abs(d) / (params.kind === 'decimal' ? 100 : 1))); info(`${a} ${sign()} ${b}`, d === 0 ? labels.same : labels.notes[params.kind]); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 9) clock = 0; },
        draw(ctx, w, h) {
            const [a, b] = pair(); const cell = Math.min(w * 0.11, 78); const x0 = w / 2 - (a.length * cell) / 2; const diff = differs(); const now = Math.min(diff, Math.floor(clock / 0.8)); [a, b].forEach((s, row) => { const y = h * (0.12 + row * 0.24); [...s].forEach((d, i) => { const dot = d === '.'; const fill = i === now ? (i === diff ? 'rgba(255, 209, 92, .35)' : 'rgba(95, 211, 141, .35)') : i < now ? 'rgba(95, 211, 141, .14)' : 'rgba(142, 153, 199, .1)'; if (!dot) rect(ctx, x0 + i * cell + 3, y, cell - 6, cell, fill, { radius: 8, stroke: i === now ? colors.yellow : null }); text(ctx, d, x0 + (i + 0.5) * cell, y + cell / 2 + (dot ? cell * 0.18 : 0), { size: cell * 0.55, weight: 800, color: row ? colors.orange : colors.cyan }); }); });
            const done = clock > (diff + 1) * 0.8; if (done) text(ctx, sign(), w / 2, h * 0.63, { size: 46, weight: 800, color: colors.yellow });
            const [l, r, y] = [w * 0.08, w * 0.92, h * 0.79]; line(ctx, [[l, y], [r, y]], colors.text, 3); const top = Math.max(params.a, params.b, 10) * 1.15; [[params.a, colors.cyan, a, -1], [params.b, colors.orange, b, 1]].forEach(([v, tint, s, side]) => { const x = l + ((r - l) * v) / top; circle(ctx, x, y, 9, tint); text(ctx, s.trim(), Math.min(r - 16, Math.max(l + 10, x)), y + side * 24, { size: 16, weight: 800, color: tint }); }); text(ctx, 0, l, y + 22, { size: 13, color: colors.muted });
        },
    };
};
