/** Tezlik va ko'chish tenglamalari: v(t) grafigi ostidagi yuza ko'chishga teng. */
export default ({ params, labels, readout, info, format, text, line, circle, arrow, rect, shape, axes, colors }) => {
    let [clock, rest] = [0, 0]; const v = (t) => params.v0 + params.a * t; const s = (t) => params.v0 * t + (params.a * t * t) / 2;
    const refresh = () => { readout('speed', `${format(v(params.time), 1)} m/s`); readout('shift', `${format(s(params.time), 1)} m`); readout('check', `${format((v(params.time) ** 2 - params.v0 ** 2) / 2, 1)} = ${format(params.a * s(params.time), 1)}`); info(`s = ${params.v0} · ${format(params.time, 1)} + ${format(params.a, 1)} · ${format(params.time, 1)}² / 2 = ${format(s(params.time), 1)} m`, params.a > 0 ? labels.faster : params.a < 0 ? labels.slower : labels.even); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { if (clock < params.time) clock = Math.min(params.time, clock + dt * 1.2); else if ((rest += dt) > 2) [clock, rest] = [0, 0]; },
        draw(ctx, w, h) {
            const T = params.time; const marks = Array.from({ length: 41 }, (_, i) => (i / 40) * T); const all = marks.map(s); const [lo, hi] = [Math.min(0, ...all), Math.max(10, ...all)]; const road = (x) => 40 + ((x - lo) / (hi - lo)) * (w - 80); const y = h * 0.17;
            line(ctx, [[20, y + 18], [w - 20, y + 18]], '#8590B2', 5); for (let i = 0; i <= Math.floor(clock); i++) circle(ctx, road(s(i)), y + 30, 4, colors.green); const x = road(s(clock)); rect(ctx, x - 24, y - 10, 48, 19, '#4F6BE8', { radius: 6 }); rect(ctx, x - 13, y - 23, 27, 15, '#BFD9F5', { radius: 5 }); [-13, 13].forEach((d) => circle(ctx, x + d, y + 11, 7, '#20263A', '#9AA6C6', 2)); arrow(ctx, x, y - 36, x + v(clock) * 2.4, y - 36, colors.yellow, 4);
            const vs = [params.v0, v(T)]; const at = axes(ctx, [50, h * 0.34, w - 28, h - 92], { x: 't, s', y: 'v, m/s', maxX: 8, minY: Math.min(0, ...vs) - 2, maxY: Math.max(10, ...vs) + 3 }); const [o, end] = [at(0, 0), at(clock, 0)]; shape(ctx, [o, at(0, params.v0), at(clock, v(clock)), end], 'rgba(95, 211, 141, .3)'); line(ctx, [at(0, params.v0), at(clock, params.v0)], colors.muted, 1.5, [5, 5]); line(ctx, [at(0, params.v0), at(T, v(T))], colors.cyan, 3.5); circle(ctx, ...at(clock, v(clock)), 7, colors.yellow); if (clock > 1) text(ctx, `S = ${format(s(clock), 1)} m`, (o[0] + end[0]) / 2, (o[1] + at(0, v(clock / 2))[1]) / 2, { size: 16, weight: 800, color: colors.green });
        },
    };
};
