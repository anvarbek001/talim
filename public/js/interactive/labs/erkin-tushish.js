/** Erkin tushish: havoda va vakuumda, turli jismlar. */
export default function freeFall({ params, labels, readout, format, colors, line, circle, text, rect, axes }) {
    /* [massa kg, Cd·S m²] */
    const BODY = { ball: [7, 0.0177, '#A9B4D0'], apple: [0.15, 0.0021, '#FF6B6B'], feather: [0.003, 0.0024, '#F4F6FF'], parachute: [80, 42, '#FFD15C'] };
    let a = null;
    let b = null;
    const g = () => Number(params.gravity);
    const terminal = (id) => { const [m, area] = BODY[id]; const rho = { 9.81: 1.225, 1.62: 0, 3.71: 0.02 }[params.gravity]; return params.air && rho ? Math.sqrt((2 * m * g()) / (rho * area)) : Infinity; };
    const start = () => { [a, b] = [params.first, params.second].map((id) => ({ id, y: 0, v: 0, t: 0, trace: [[0, 0]] })); describe(); };
    function describe() { [['firstTime', a], ['secondTime', b]].forEach(([key, one]) => readout(key, `${format(one.t)} s, ${format(one.v, 1)} m/s`)); readout('ideal', `${format(Math.sqrt((2 * params.height) / g()))} s, ${format(Math.sqrt(2 * g() * params.height), 1)} m/s`); readout('limit', Number.isFinite(terminal(b.id)) ? `${format(terminal(b.id), 1)} m/s` : labels.noLimit); }
    start();
    return {
        change: start, action: start,
        step(dt) { [a, b].forEach((one) => { if (one.y >= params.height) return; const vt = terminal(one.id); for (let i = 0; i < 20; i++) { const h = dt / 20; one.v += g() * (1 - (one.v / vt) ** 2) * h; if (one.v > vt) one.v = vt; one.y += one.v * h; one.t += h; if (one.y >= params.height) { one.y = params.height; break; } } one.trace.push([one.t, one.v]); }); describe(); },
        draw(ctx, width, height) {
            const [top, ground] = [30, height - 58];
            rect(ctx, 0, ground, width, height - ground, '#233528');
            const w = width * 0.42;
            if (!params.air) rect(ctx, 10, 8, w - 4, ground - 8, 'rgba(127, 227, 255, .06)', { radius: 10, stroke: 'rgba(127, 227, 255, .4)' });
            text(ctx, params.air ? labels.air : labels.vacuum, w / 2 + 8, 20, { size: 12, color: colors.cyan });
            [[a, w * 0.32], [b, w * 0.76]].forEach(([one, x]) => {
                const y = top + 18 + (one.y / params.height) * (ground - top - 34);
                const color = BODY[one.id][2];
                if (one.id === 'feather') { ctx.save(); ctx.translate(x + (params.air ? Math.sin(one.t * 4) * 9 : 0), y); ctx.rotate(params.air ? Math.sin(one.t * 4) * 0.5 : 0.2); ctx.beginPath(); ctx.ellipse(0, 0, 17, 5, 0, 0, Math.PI * 2); ctx.fillStyle = color; ctx.fill(); line(ctx, [[-23, 0], [15, 0]], '#8E99C7', 1.5); ctx.restore(); }
                else if (one.id === 'parachute') { ctx.beginPath(); ctx.arc(x, y - 14, 21, Math.PI, 0); ctx.fillStyle = color; ctx.fill(); line(ctx, [[x - 20, y - 14], [x, y + 9], [x + 20, y - 14]], '#C6D0E6', 1.2); circle(ctx, x, y + 9, 5, colors.orange); } else circle(ctx, x, y, one.id === 'ball' ? 13 : 10, color);
                if (one.v > 0.3 && one.y < params.height) line(ctx, [[x + 26, y], [x + 26, y + Math.min(58, one.v * 2.2)]], colors.green, 3);
                text(ctx, labels.names[one.id], x, ground + 14, { size: 11 });
            });
            text(ctx, `h = ${params.height} m`, w / 2 + 8, ground + 34, { size: 12, color: colors.muted });
            const area = [w + 46, 44, width - 20, ground - 28];
            const tMax = Math.max(Math.sqrt((2 * params.height) / g()) * 1.5, a.t, b.t);
            const vMax = Math.sqrt(2 * g() * params.height) * 1.08;
            const at = axes(ctx, area, { x: 't, s', y: 'v, m/s', maxX: tMax, maxY: vMax });
            line(ctx, [at(0, 0), at(vMax / g(), vMax)], colors.muted, 1.4, [5, 5]);
            [[a, colors.red], [b, colors.yellow]].forEach(([one, color]) => { const gap = Math.ceil(one.trace.length / 200); if (one.trace.length > 1) line(ctx, one.trace.filter((_, i) => i % gap === 0 || i === one.trace.length - 1).map(([t, v]) => at(t, v)), color, 3); circle(ctx, ...at(one.t, one.v), 4.5, color); });
            text(ctx, format(vMax, 0), area[0] - 5, area[1], { size: 10.5, align: 'right', color: colors.muted });
        },
    };
}
