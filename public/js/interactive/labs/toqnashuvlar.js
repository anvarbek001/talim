/** Elastik va noelastik to'qnashuvlar: sakrayotgan to'plarda energiyaning saqlanish ulushi. */
export default ({ params, labels, readout, info, format, text, line, rect, note, ball, colors }) => {
    let [t, rest] = [0, 0]; const g = 9.81; const place = (e, time) => { let left = time - Math.sqrt((2 * params.height) / g); if (left < 0) return [params.height - (g * time * time) / 2, 0]; let v = Math.sqrt(2 * g * params.height) * e; let n = 1; while (v > 0.25 && left > (2 * v) / g) { left -= (2 * v) / g; v *= e; n++; } return v <= 0.25 ? [0, n] : [Math.max(0, v * left - (g * left * left) / 2), n]; }; const kinds = [[1, colors.green], [null, colors.yellow], [0, colors.red]];
    const refresh = () => { t = 0; readout('keep', `${format(params.e ** 2 * 100, 0)}%`); readout('rebound', `${format(params.height * params.e ** 2, 2)} m`); readout('heat', `${format((1 - params.e ** 2) * 100, 0)}%`); info(`e = ${format(params.e, 2)}`, params.e > 0.95 ? labels.elastic : params.e < 0.05 ? labels.sticky : labels.partial); }; refresh();
    return {
        change: refresh, action: refresh,
        step(dt) { t += dt * 0.8; if (t > 9) t = 0; },
        draw(ctx, w, h) {
            const base = h - 96; const unit = (base - 60) / 3; rect(ctx, 0, base, w, 8, '#8590B2'); const trail = kinds.map(([e]) => e ?? params.e); trail.forEach((e, i) => { const x = w * (0.2 + i * 0.3); const [y, n] = place(e, t); const r = 17; const flat = e < 0.05 && n ? 0.45 : y < 0.04 && n ? 0.75 : 1; ctx.save(); ctx.translate(x, base - y * unit - r * flat); ctx.scale(2 - flat, flat); ball(ctx, 0, 0, r, kinds[i][1]); ctx.restore(); line(ctx, [[x - 44, base - params.height * unit - r], [x + 44, base - params.height * unit - r]], colors.muted, 1.5, [5, 5]); if (n) line(ctx, [[x - 30, base - params.height * e ** (2 * n) * unit - r], [x + 30, base - params.height * e ** (2 * n) * unit - r]], kinds[i][1], 2, [4, 4]); const keep = n ? e ** (2 * n) : 1; rect(ctx, x + 48, base - 110, 12, 110, colors.red, { radius: 3 }); rect(ctx, x + 48, base - 110 * keep, 12, 110 * keep, colors.green, { radius: 3 }); text(ctx, `e = ${format(e, 2)}`, x, base + 24, { size: 15, weight: 800, color: kinds[i][1] }); note(ctx, labels.kinds[i], x, base + 44, w * 0.27, { size: w > 560 ? 14 : 11 }); });
        },
    };
};
