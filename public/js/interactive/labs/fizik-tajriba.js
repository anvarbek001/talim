/** Fizik tajriba bosqichlari: savol, faraz, o'lchash, grafik, xulosa. */
const TESTS = { spring: [(x) => 2.5 * x, 5, 14, 'F, N', 'x, cm'], pendulum: [(x) => 2 * Math.sqrt(x), 1.5, 2.7, 'l, m', 'T, s'], heating: [(x) => 20 + 9 * x, 8, 100, 't, min', 't, °C'] };
export default ({ params, labels, readout, info, format, set, text, line, circle, rect, beaker, flame, axes, curve, ball, colors }) => {
    let [clock, shown] = [0, 0];
    const refresh = () => { readout('stage', `${params.stage} / 5`); readout('points', String(params.stage < 3 ? 0 : 6)); info(labels.stages[params.stage - 1], labels.notes[params.test][params.stage - 1]); };
    refresh();
    return {
        change() { shown = 0; refresh(); },
        action() { set('stage', params.stage % 5 + 1); shown = 0; refresh(); },
        step(dt) { clock += dt; shown = Math.min(6, shown + dt * 2); },
        draw(ctx, w, h) {
            const [f, maxX, maxY, nameX, nameY] = TESTS[params.test];
            const x = w * 0.22; const count = params.stage < 3 ? 0 : params.stage === 3 ? shown : 6; const now = params.stage < 2 ? 0 : (Math.max(1, Math.floor(count || 1 + (clock % 3))) / 6) * maxX;
            if (params.test === 'spring') {
                const y = h * 0.26 + (f(now) / maxY) * h * 0.24; line(ctx, [[x - 40, 26], [x + 40, 26]], '#8FA0C8', 6);
                line(ctx, Array.from({ length: 21 }, (_, i) => [x + (i === 0 || i === 20 ? 0 : i % 2 ? 13 : -13), 26 + ((y - 26) * i) / 20]), '#C9D3F5', 3); rect(ctx, x - 20, y, 40, 22 + now * 6, '#E08A4A', { radius: 5 });
            } else if (params.test === 'pendulum') {
                const l = h * (0.12 + (now / maxX) * 0.4); const a = 0.4 * Math.cos((clock * 5) / Math.sqrt(Math.max(now, 0.2))); line(ctx, [[x - 40, 26], [x + 40, 26]], '#8FA0C8', 6); line(ctx, [[x, 26], [x + Math.sin(a) * l, 26 + Math.cos(a) * l]], '#DCE6FF', 2); ball(ctx, x + Math.sin(a) * l, 26 + Math.cos(a) * l, 14, colors.orange);
            } else {
                beaker(ctx, x - 44, h * 0.18, 88, h * 0.3, 0.8, `hsla(${210 - (now / maxX) * 200}, 75%, 55%, .5)`); flame(ctx, x, h * 0.48 + 46, 40, clock); text(ctx, `${format(f(now), 0)} °C`, x, h * 0.36, { size: 17, weight: 800 });
            }
            const at = axes(ctx, [w * 0.5, 50, w - 26, h * 0.66], { x: nameX, y: nameY, maxX, maxY });
            if (params.stage === 2) curve(ctx, at, f, 0, maxX, 'rgba(142, 153, 199, .5)', 2);
            for (let i = 1; i <= count; i++) { const v = (i / 6) * maxX; const [px, py] = at(v, f(v) * (1 + Math.sin(i * 5) * 0.025)); circle(ctx, px, py, 5.5, colors.yellow); }
            if (params.stage >= 4) curve(ctx, at, f, 0, maxX * Math.min(1, shown / 3), colors.green, 3);
            const step = (w - 130) / 5;
            labels.stages.forEach((_, i) => { const cx = 24 + step * (i + 0.5); circle(ctx, cx, h - 40, 15, i < params.stage ? '#4F6BE8' : '#2A3358', i + 1 === params.stage ? colors.yellow : null, 3); text(ctx, String(i + 1), cx, h - 40, { size: 13, weight: 800 }); });
            text(ctx, labels.stages[params.stage - 1], w * 0.42, h - 76, { size: 17, weight: 800, color: colors.yellow });
        },
    };
};
