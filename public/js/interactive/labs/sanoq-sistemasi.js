/** Sanoq sistemasi: bir odamning tezligi poyezdga va yerga nisbatan turlicha. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, circle, arrow, rect, colors }) => {
    let [clock, way, walk] = [0, 0, 0];
    const refresh = () => { readout('train', `${format(params.person, 1)} m/s`); readout('ground', `${params.train} + ${format(params.person, 1)} = ${format(params.train + params.person, 1)} m/s`.replace('+ −', '− ')); info(optionLabel('frame'), labels.notes[params.frame]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; way += params.train * dt * 9; walk += params.person * dt * 9; },
        draw(ctx, w, h) {
            const wrap = (value, size) => ((value % size) + size) % size;
            const onGround = params.frame === 'ground';
            const [cw, ch, base] = [w * 0.62, h * 0.32, h * 0.7];
            rect(ctx, 0, 0, w, base + 14, '#24406F'); rect(ctx, 0, base + 14, w, h - base, '#3F6B4A');
            const shift = onGround ? 0 : -way;
            for (let i = 0; i < 5; i++) { const x = wrap(i * w * 0.28 + shift, w * 1.4) - w * 0.2; rect(ctx, x - 5, base - ch * 1.15, 10, ch * 1.15 + 14, '#6B4A32'); circle(ctx, x, base - ch * 1.25, w * 0.055, '#4C9A5B'); }
            const carX = onGround ? wrap(way + w * 0.2 + cw, w + cw) - cw : w * 0.19;
            line(ctx, [[0, base + 12], [w, base + 12]], '#9AA6C6', 4);
            rect(ctx, carX, base - ch, cw, ch - 12, '#C94F5B', { radius: 12 }); rect(ctx, carX + 12, base - ch + 14, cw - 24, ch * 0.6, '#BFD9F5', { radius: 8 });
            [0.15, 0.3, 0.7, 0.85].forEach((k) => { circle(ctx, carX + cw * k, base - 2, 12, '#2A3044', '#8590B2', 3); const a = (onGround ? way : way) / 12; line(ctx, [[carX + cw * k, base - 2], [carX + cw * k + Math.cos(a) * 11, base - 2 + Math.sin(a) * 11]], '#C9D3F5', 2); });
            const span = cw - 70; const loop = wrap(walk + span / 2, span * 2); const px = carX + 35 + (loop < span ? loop : span * 2 - loop); const py = base - ch * 0.36;
            const swing = Math.sin(walk * 0.25) * 8; circle(ctx, px, py - ch * 0.3, ch * 0.09, '#FFD6B0'); line(ctx, [[px, py - ch * 0.21], [px, py]], '#3551B5', 8); line(ctx, [[px - swing, py + ch * 0.17], [px, py], [px + swing, py + ch * 0.17]], '#1E2B55', 4);
            const v = onGround ? params.train + params.person : params.person; arrow(ctx, px, py - ch * 0.5, px + v * 5, py - ch * 0.5, colors.yellow, 4);
            circle(ctx, w * 0.08, base - 8, 9, '#FFD6B0'); line(ctx, [[w * 0.08, base], [w * 0.08, base + 34]], '#E0A040', 8);
            text(ctx, `v = ${format(v, 1)} m/s`, w / 2, 28, { size: 20, weight: 800, color: colors.yellow }); text(ctx, optionLabel('frame'), w / 2, 54, { size: 14 });
        },
    };
};
