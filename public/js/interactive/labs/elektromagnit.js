/** Elektromagnit kran: tok va o'ramlar soni ko'paysa, tortish kuchi ortadi. */
export default ({ params, labels, readout, info, format, text, line, circle, rect, colors }) => {
    let [clock, lift, held] = [0, 0, 0]; const field = () => params.current * params.turns * (params.core ? 1 : 0.02); const force = () => (field() / 1000) ** 2 * 60; const count = () => Math.min(24, Math.round(force() / 10));
    const refresh = () => { readout('field', `${format(params.current * params.turns, 0)} A`); readout('force', `${format(force(), force() < 1 ? 3 : 0)} N`); readout('lifted', String(count())); info(params.core ? labels.coreTitle : labels.airTitle, params.current ? (params.core ? labels.core : labels.air) : labels.off); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; lift = (lift + dt * 0.16) % 1; if (lift < 0.32) held = count(); if (!params.current) held = 0; },
        draw(ctx, w, h) {
            const base = h - 70; const phase = lift < 0.3 ? 1 : lift < 0.5 ? 1 - (lift - 0.3) / 0.2 : lift < 0.8 ? 0 : (lift - 0.8) / 0.2; const [x, y] = [w * 0.38, h * 0.2 + phase * (base - h * 0.2 - 118)]; rect(ctx, 0, base, w, 70, '#3A415F'); line(ctx, [[w * 0.12, 18], [w * 0.75, 18]], '#E0B23F', 12); line(ctx, [[x, 18], [x, y]], '#DCE6FF', 3); line(ctx, [[x + 34, 18], [x + 44, y + 10]], colors.red, 2); line(ctx, [[x - 34, 18], [x - 44, y + 10]], colors.blue, 2);
            rect(ctx, x - 24, y, 48, 82, params.core ? '#8590B2' : 'rgba(133, 144, 178, .2)', { stroke: '#C9D3F5' }); const rows = Math.round(3 + params.turns / 90); for (let i = 0; i < rows; i++) line(ctx, [[x - 32, y + 10 + (i * 62) / rows], [x + 32, y + 10 + ((i + 0.6) * 62) / rows]], '#E39A62', Math.min(5, 46 / rows)); if (params.current) for (let i = 0; i < 8; i++) { const k = (clock * params.current * 0.25 + i / 8) % 1; circle(ctx, x - 32 + 64 * k, y + 14 + ((i * 3) % 8) * 7, 3, colors.cyan); }
            if (params.current) [1, 1.7, 2.4].forEach((s) => { [-1, 1].forEach((side) => { ctx.beginPath(); ctx.ellipse(x + side * 38 * s, y + 41, 28 * s, 48 * Math.sqrt(s), 0, 0, 7); ctx.strokeStyle = `rgba(127, 227, 255, ${Math.min(0.5, 0.08 + field() / 3000) / s})`; ctx.lineWidth = 2; ctx.stroke(); }); });
            const nail = (px, py, a) => line(ctx, [[px - Math.cos(a) * 15, py - Math.sin(a) * 15], [px + Math.cos(a) * 15, py + Math.sin(a) * 15]], '#C9CFDC', 4); for (let i = 0; i < 24; i++) { if (i < held) nail(x - 34 + (i % 6) * 13, y + 92 + Math.floor(i / 6) * 9, 1.2 + (i % 3) * 0.3); else nail(x - 80 + ((i * 0.7549) % 1) * 160, base - 6 - ((i * 0.5698) % 1) * 16, i); }
            text(ctx, 'N · I', w * 0.8, h * 0.32, { size: 14, color: colors.muted }); text(ctx, `${format(params.current * params.turns, 0)} A`, w * 0.8, h * 0.38, { size: 20, weight: 800, color: colors.yellow }); text(ctx, `F = ${format(force(), force() < 1 ? 2 : 0)} N`, w * 0.8, h * 0.47, { size: 18, weight: 800, color: colors.green });
        },
    };
};
