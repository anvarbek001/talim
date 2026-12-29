/** Molyar konsentratsiya: o'lchov kolbasida bir litrga nechta mol modda to'g'ri keladi. */
const SALTS = { nacl: [58.5, '#CFE0FF', 0.15], cuso4: [160, '#2F7BFF', 0.85], kmno4: [158, '#8E1FB8', 0.95], naoh: [40, '#D9E6FF', 0.15] };
export default ({ params, labels, readout, info, optionLabel, format, rect, line, circle, text, note, colors }) => {
    let clock = 0;
    const c = () => params.moles / params.volume;
    const refresh = () => { readout('molarity', `${format(c())} mol/L`); readout('mass', `${format(params.moles * SALTS[params.substance][0], 1)} g`); info(optionLabel('substance'), `C = n / V = ${format(params.moles)} / ${format(params.volume)} = ${format(c())} mol/L. ${labels.note}`); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const [x, base, r] = [w * 0.36, h - 74, Math.min(w * 0.26, h * 0.29)];
            const [, tint, deep] = SALTS[params.substance];
            const path = () => { ctx.beginPath(); ctx.moveTo(x - r * 0.17, 26); ctx.lineTo(x - r * 0.17, base - r * 1.75); ctx.bezierCurveTo(x - r * 1.25, base - r * 1.35, x - r * 1.2, base, x - r * 0.55, base); ctx.lineTo(x + r * 0.55, base); ctx.bezierCurveTo(x + r * 1.2, base, x + r * 1.25, base - r * 1.35, x + r * 0.17, base - r * 1.75); ctx.lineTo(x + r * 0.17, 26); };
            const level = base - r * 0.35 - (r * 1.3 * params.volume) / 2;
            ctx.save();
            path(); ctx.clip();
            ctx.fillStyle = 'rgba(120, 170, 255, .28)'; ctx.fillRect(0, level, w, h);
            ctx.globalAlpha = Math.min(0.92, (c() / 2) * deep); ctx.fillStyle = tint; ctx.fillRect(0, level, w, h); ctx.globalAlpha = 1;
            const n = Math.round(params.moles * 60);
            for (let i = 0; i < n; i++) circle(ctx, x + (((i * 0.7549 + clock * 0.012 * (i % 3)) % 1) - 0.5) * r * 1.9, level + 8 + ((i * 0.5698 + clock * 0.01 * (i % 4)) % 1) * (base - level - 14), 3.4, '#FFFFFF');
            ctx.restore();
            path(); ctx.strokeStyle = '#DCE6FF'; ctx.lineWidth = 3; ctx.stroke();
            line(ctx, [[x - r * 0.17, base - r * 1.9], [x + r * 0.17, base - r * 1.9]], colors.red, 2);
            text(ctx, `V = ${format(params.volume)} L`, x, h - 48, { size: 16, weight: 800, color: colors.cyan });
            const [bx, by, s] = [w * 0.78, h * 0.4, Math.min(w * 0.16, h * 0.2)];
            rect(ctx, bx - s, by - s, s * 2, s * 2, 'rgba(120, 170, 255, .16)', { radius: 10, stroke: colors.yellow });
            for (let i = 0; i < Math.round(c() * 24); i++) circle(ctx, bx - s + 8 + ((i * 0.7549) % 1) * (s * 2 - 16), by - s + 8 + ((i * 0.5698 + 0.1) % 1) * (s * 2 - 16) + Math.sin(clock * 2 + i) * 2, 3.8, tint);
            note(ctx, labels.portion, bx, by - s - 30, 2 * (w - bx) - 14, { size: 13, color: colors.muted });
            text(ctx, `C = ${format(c())} M`, bx, by + s + 24, { size: 19, weight: 800, color: colors.yellow });
        },
    };
};
