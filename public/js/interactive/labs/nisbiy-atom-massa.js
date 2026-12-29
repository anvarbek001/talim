/** Nisbiy atom massa: atom tarozida uglerod atomining 1/12 bo'laklari bilan o'lchanadi. */
const MASS = { H: 1, C: 12, N: 14, O: 16, Na: 23, S: 32, Fe: 56 };
export default ({ params, labels, readout, info, format, atoms, ball, line, rect, text, circle, colors }) => {
    let [tilt, clock] = [0, 0];
    const refresh = () => {
        const gap = MASS[params.element] - params.units;
        readout('units', String(params.units));
        readout('real', `${format(params.units * 1.66)} · 10⁻²⁴ g`);
        readout('state', gap > 0 ? labels.light : gap < 0 ? labels.heavy : labels.even);
        info(gap ? labels.title : `Ar(${params.element}) = ${MASS[params.element]}`, gap ? labels.hint : labels.found);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; tilt += (Math.max(-1, Math.min(1, (MASS[params.element] - params.units) / 10)) - tilt) * dt * 3; },
        draw(ctx, w, h) {
            const [x, y, arm] = [w / 2, h * 0.24, Math.min(w * 0.33, 250)];
            const a = tilt * 0.26 + Math.sin(clock * 1.6) * 0.012;
            line(ctx, [[x, y], [x, h * 0.86]], '#7F8AB0', 7);
            line(ctx, [[x - 80, h * 0.86], [x + 80, h * 0.86]], '#7F8AB0', 8);
            const [lx, ly, rx, ry] = [x - Math.cos(a) * arm, y + Math.sin(a) * arm, x + Math.cos(a) * arm, y - Math.sin(a) * arm];
            line(ctx, [[lx, ly], [rx, ry]], '#C9D3F5', 6);
            circle(ctx, x, y, 9, colors.yellow);
            [[lx, ly], [rx, ry]].forEach(([px, py]) => { const d = h * 0.3; line(ctx, [[px - 62, py + d], [px, py], [px + 62, py + d]], 'rgba(201, 211, 245, .6)', 1.5); rect(ctx, px - 76, py + d, 152, 9, '#AEB8D6', { radius: 5 }); });
            ball(ctx, lx, ly + h * 0.3 - 34, 17 + Math.sqrt(MASS[params.element]) * 2.3, atoms[params.element][0], params.element);
            for (let i = 0; i < params.units; i++) { const [row, c] = [Math.floor(i / 9), i % 9]; rect(ctx, rx - 65 + c * 14.5, ry + h * 0.3 - 14 - row * 14, 12.5, 12, '#7E8AB0', { radius: 3 }); }
            text(ctx, labels.unit, rx, ry + h * 0.3 + 25, { size: 12, color: colors.muted });
            if (MASS[params.element] === params.units) text(ctx, `Ar(${params.element}) = ${params.units}`, x, 28, { size: 22, weight: 800, color: colors.green });
        },
    };
};
