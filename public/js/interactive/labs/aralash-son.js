/** To'g'ri, noto'g'ri kasrlar va aralash sonlar: bo'laklar butun doiralarga yig'iladi. */
export default ({ params, labels, readout, info, text, line, circle, fraction, colors }) => {
    let clock = 0; const refresh = () => { const { top, bottom } = params; const whole = Math.floor(top / bottom); const rest = top % bottom; readout('kind', top < bottom ? labels.proper : labels.improper); readout('mixed', whole ? `${whole}${rest ? ` ${rest}/${bottom}` : ''}` : `${top}/${bottom}`); readout('division', `${top} : ${bottom} = ${whole}${rest ? ` (${rest})` : ''}`); info(`${top}/${bottom}`, top < bottom ? labels.notes[0] : rest ? labels.notes[1] : labels.notes[2]); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 9) clock = 0; },
        draw(ctx, w, h) {
            const { top, bottom } = params; const whole = Math.floor(top / bottom); const rest = top % bottom; const discs = Math.max(1, Math.ceil(top / bottom)); const cols = Math.min(discs, w > 560 ? 6 : 4); const rows = Math.ceil(discs / cols); const r = Math.min((w * 0.86) / cols / 2.25, (h * 0.52) / rows / 2.2, h * 0.21); const fly = Math.min(top, clock * Math.max(3, top / 3)); for (let k = 0; k < discs; k++) { const row = Math.floor(k / cols); const inRow = row === rows - 1 ? discs - row * cols : cols; const [cx, cy] = [w / 2 + ((k % cols) - (inRow - 1) / 2) * r * 2.25, h * 0.32 + (row - (rows - 1) / 2) * r * 2.2]; circle(ctx, cx, cy, r, 'rgba(142, 153, 199, .14)', '#8E99C7', 2); for (let i = 0; i < bottom; i++) { const [a, b] = [(i / bottom) * Math.PI * 2 - Math.PI / 2, ((i + 1) / bottom) * Math.PI * 2 - Math.PI / 2]; if (k * bottom + i < fly) { ctx.beginPath(); ctx.moveTo(cx, cy); ctx.arc(cx, cy, r * 0.96, a, b); ctx.closePath(); ctx.fillStyle = k < whole ? colors.green : colors.orange; ctx.fill(); } if (bottom > 1) line(ctx, [[cx, cy], [cx + Math.cos(a) * r, cy + Math.sin(a) * r]], '#10142A', 2); } }
            const y = h * 0.78; const s = 28; fraction(ctx, top, bottom, w * 0.28, y, { size: s }); text(ctx, '=', w * 0.4, y, { size: s, weight: 800 }); if (whole) text(ctx, whole, w * 0.49, y, { size: s * 1.4, weight: 800, color: colors.green }); if (rest || !whole) fraction(ctx, rest, bottom, w * (whole ? 0.58 : 0.5), y, { size: s, color: colors.orange });
        },
    };
};
