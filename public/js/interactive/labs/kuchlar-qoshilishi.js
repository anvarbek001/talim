/** Kuchlarni qo'shish: parallelogramm qoidasi bo'yicha teng ta'sir etuvchi kuch. */
export default ({ params, labels, readout, info, format, text, line, arrow, ball, colors }) => {
    let [clock, grown] = [0, 0];
    const solve = () => { const a = (params.angle * Math.PI) / 180; const [x, y] = [params.f1 + params.f2 * Math.cos(a), params.f2 * Math.sin(a)]; return { a, x, y, r: Math.hypot(x, y) }; };
    const refresh = () => { const { x, y, r } = solve(); readout('result', `${format(r, 1)} N`); readout('direction', r > 0.05 ? `${format((Math.atan2(y, x) * 180) / Math.PI, 0)}°` : '—'); info(params.angle === 0 ? `${params.f1} + ${params.f2} = ${format(r, 1)} N` : params.angle === 180 ? `|${params.f1} − ${params.f2}| = ${format(r, 1)} N` : `R = ${format(r, 1)} N`, params.angle === 0 ? labels.same : params.angle === 180 ? labels.opposite : labels.angled); };
    refresh();
    return {
        change() { grown = 0.6; refresh(); },
        step(dt) { clock += dt; grown = Math.min(1, grown + dt); },
        draw(ctx, w, h) {
            const { a, x, y, r } = solve(); const unit = Math.min((w * 0.62) / 20, (h * 0.6) / 10) * grown; const back = params.angle > 90 ? 0.5 : 0.22; const [ox, oy] = [w * back, h * 0.72];
            for (let i = 0; i < 40; i++) { line(ctx, [[i * 32, 0], [i * 32, h]], colors.grid, 1); line(ctx, [[0, i * 32], [w, i * 32]], colors.grid, 1); }
            const p1 = [ox + params.f1 * unit, oy]; const p2 = [ox + params.f2 * unit * Math.cos(a), oy - params.f2 * unit * Math.sin(a)]; const p = [ox + x * unit, oy - y * unit];
            if (params.angle % 180) { line(ctx, [p1, p], colors.muted, 2, [7, 6]); line(ctx, [p2, p], colors.muted, 2, [7, 6]); }
            const lift = params.angle === 0 || params.angle === 180 ? 13 : 0; arrow(ctx, ox, oy, ...p1, colors.cyan, 5); arrow(ctx, ox, oy - lift, p2[0], p2[1] - lift, colors.green, 5); arrow(ctx, ox, oy + lift, p[0], p[1] + lift, colors.red, 6);
            const move = Math.sin(clock * 2) * 2; ball(ctx, ox + move, oy, 14, colors.orange);
            text(ctx, `F₁ = ${params.f1} N`, 18, 26, { align: 'left', size: 15, color: colors.cyan }); text(ctx, `F₂ = ${params.f2} N`, 18, 48, { align: 'left', size: 15, color: colors.green }); text(ctx, `R = ${format(r, 1)} N`, 18, 74, { align: 'left', size: 19, weight: 800, color: colors.red });
        },
    };
};
