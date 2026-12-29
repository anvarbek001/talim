/** Nisbiylik prinsipi: bir tekis suzayotgan kemada sharcha machtaning tagiga tushadi, qirg'oqdan esa parabola ko'rinadi. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, arrow, rect, shape, ball, colors }) => {
    let [clock, fall, way] = [0, 0, 0]; const height = () => params.height; const time = () => Math.sqrt((2 * height()) / 9.81);
    const refresh = () => { fall = 0; readout('time', `${format(time(), 2)} s`); readout('ship', '0 m'); readout('shore', `${format(params.speed * time(), 1)} m`); info(optionLabel('frame'), labels.notes[params.frame]); }; refresh();
    return {
        change: refresh, action: refresh,
        step(dt) { clock += dt; fall += dt * 0.7; if (fall > time() + 1.4) fall = 0; way += dt * params.speed * 14; },
        draw(ctx, w, h) {
            const shore = params.frame === 'shore'; const sea = h * 0.72; const unit = (h * 0.5) / 20; const t = Math.min(fall, time()); const total = (time() + 1.4) * params.speed * unit; const shift = shore ? fall * params.speed * unit : 0; const x = shore ? w * 0.42 - total / 2 + shift : w * 0.42;
            rect(ctx, 0, 0, w, sea, '#25457A'); const hill = shore ? 0 : -(way % (w * 0.6)); for (let i = 0; i < 4; i++) shape(ctx, [[hill + i * w * 0.6 - 60, sea], [hill + i * w * 0.6 + w * 0.12, sea - h * 0.2], [hill + i * w * 0.6 + w * 0.34, sea]], '#35588F'); rect(ctx, 0, sea, w, h - sea, '#1F5F9E'); for (let i = 0; i < 9; i++) { const lx = ((i * w * 0.14 - (shore ? 0 : way)) % (w * 1.2) + w * 1.2) % (w * 1.2) - 40; line(ctx, [[lx, sea + 26 + (i % 3) * 18], [lx + 36, sea + 26 + (i % 3) * 18]], 'rgba(255, 255, 255, .3)', 3); }
            const s = Math.min(1, w / 620); const deck = sea - 22; const top = deck - height() * unit; shape(ctx, [[x - 130 * s, deck], [x + 150 * s, deck], [x + 110 * s, sea + 22], [x - 105 * s, sea + 22]], '#9C5B33', '#6E3E20'); line(ctx, [[x, deck], [x, top - 16]], '#D9B98A', 8); shape(ctx, [[x - 8, top + 8], [x - 8, deck - 16], [x - 96 * s, deck - 16]], '#F2F5FF'); line(ctx, [[x, top], [x + 22, top]], '#D9B98A', 6);
            const by = (q) => top + 10 + 0.5 * 9.81 * q * q * unit - (q / time()) * 10; const bx = (q) => (shore ? x - shift + 22 + q * params.speed * unit : x + 22); line(ctx, Array.from({ length: 30 }, (_, i) => [bx((i / 29) * t), by((i / 29) * t)]), colors.yellow, 3, [7, 6]); ball(ctx, shore && fall > t ? x + 22 : bx(t), by(t) - 6, 10, colors.red); if (shore && params.speed) arrow(ctx, x + 60 * s, deck + 22, x + 60 * s + params.speed * 7, deck + 22, colors.cyan, 4);
            text(ctx, shore ? labels.parabola : labels.line, w * 0.42, h - 30, { size: 17, weight: 800, color: colors.yellow });
        },
    };
};
