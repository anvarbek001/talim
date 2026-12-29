/** Ideal gazning ichki energiyasi U = i/2 · νRT: temperaturaga va atomlar soniga bog'liq. */
export default ({ params, labels, readout, info, format, line, circle, rect, axes, ball, swarm, colors }) => {
    let clock = 0; const crowd = swarm(24); const energy = () => (Number(params.kind) / 2) * params.amount * 8.314 * params.temperature; const refresh = () => { readout('energy', `${format(energy() / 1000, 2)} kJ`); readout('one', `${format((Number(params.kind) / 2) * 1.38 * params.temperature * 0.01, 2)} · 10⁻²¹ J`); readout('degrees', params.kind); info(`U = ${params.kind}/2 · ν · R · T`, labels.notes[params.kind]); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; crowd.step(dt, 0.08 + params.temperature * 0.0008); },
        draw(ctx, w, h) {
            const [x, y, bw, bh] = [26, 44, w * 0.52, h - 140]; const hot = params.temperature / 1000; rect(ctx, x, y, bw, bh, `rgba(${90 + hot * 165}, ${130 - hot * 30}, ${230 - hot * 170}, .16)`, { radius: 14, stroke: '#9FC0FF', lineWidth: 3 }); const seen = Math.round(4 + params.amount * 6.6); let i = 0; crowd.each([x + 24, y + 24, bw - 48, bh - 48], (_, px, py) => { const n = i++; if (n >= seen) return; if (params.kind === '3') { ball(ctx, px, py, 10, colors.yellow); return; } const a = clock * (1 + params.temperature / 180) * (n % 2 ? 1 : -1) + n; const [dx, dy] = [Math.cos(a) * 9, Math.sin(a) * 9]; if (params.kind === '6') { ball(ctx, px + dx * 1.3 - dy * 0.7, py + dy * 1.3 + dx * 0.7, 6, '#DCE6FF'); ball(ctx, px - dx * 1.3 - dy * 0.7, py - dy * 1.3 + dx * 0.7, 6, '#DCE6FF'); ball(ctx, px, py, 9, colors.red); } else { line(ctx, [[px - dx, py - dy], [px + dx, py + dy]], '#DCE6FF', 4); ball(ctx, px - dx, py - dy, 8, colors.cyan); ball(ctx, px + dx, py + dy, 8, colors.cyan); } });
            const at = axes(ctx, [w * 0.66, 50, w - 18, h - 96], { x: 'T, K', y: 'U, kJ', maxX: 1000, maxY: 80 }); ['3', '5', '6'].forEach((k) => { const f = (T) => ((Number(k) / 2) * params.amount * 8.314 * T) / 1000; line(ctx, [at(0, 0), at(1000, f(1000))], k === params.kind ? colors.yellow : 'rgba(142, 153, 199, .35)', k === params.kind ? 4 : 2); }); circle(ctx, ...at(params.temperature, energy() / 1000), 7, colors.red);
        },
    };
};
