/** Elektr zanjiri elementlari: haqiqiy ko'rinishi va sxemadagi belgisi. */
const SPOTS = { battery: [0.5, 1], key: [0, 0.5], lamp: [0.32, 0], resistor: [0.7, 0], bell: [1, 0.32], fuse: [1, 0.72] };
export default ({ params, labels, readout, info, optionLabel, line, circle, rect, note, colors }) => {
    let [clock, flow] = [0, 0]; const refresh = () => { readout('name', optionLabel('element')); readout('use', labels.uses[params.element]); readout('state', params.closed ? labels.on : labels.off); info(optionLabel('element'), labels.notes[params.element]); };
    const symbol = (ctx, id, x, y, tint, k = 1) => {
        const upright = k === 1 && ['key', 'bell', 'fuse'].includes(id); ctx.save(); ctx.translate(x, y); if (upright) ctx.rotate(Math.PI / 2); rect(ctx, -26 * k, -20 * k, 52 * k, 40 * k, '#10142A'); const wide = 3 * Math.sqrt(k); line(ctx, [[-27 * k, 0], [-17 * k, 0]], tint, wide); line(ctx, [[17 * k, 0], [27 * k, 0]], tint, wide);
        if (id === 'battery') { rect(ctx, -17 * k, -8 * k, 34 * k, 16 * k, '#10142A'); line(ctx, [[-17 * k, 0], [-5 * k, 0]], tint, wide); line(ctx, [[5 * k, 0], [17 * k, 0]], tint, wide); line(ctx, [[-5 * k, -8 * k], [-5 * k, 8 * k]], tint, wide * 1.8); line(ctx, [[5 * k, -17 * k], [5 * k, 17 * k]], tint, wide); } else if (id === 'key') { circle(ctx, -16 * k, 0, 3.5 * k, tint); circle(ctx, 16 * k, 0, 3.5 * k, tint); line(ctx, [[-16 * k, 0], params.closed ? [16 * k, 0] : [13 * k, -16 * k]], tint, wide); } else if (id === 'lamp') { circle(ctx, 0, 0, 17 * k, params.closed ? 'rgba(255, 220, 120, .5)' : null, tint, wide); line(ctx, [[-12 * k, -12 * k], [12 * k, 12 * k]], tint, wide); line(ctx, [[-12 * k, 12 * k], [12 * k, -12 * k]], tint, wide); } else if (id === 'resistor' || id === 'fuse') { rect(ctx, -17 * k, -8 * k, 34 * k, 16 * k, null, { stroke: tint, lineWidth: wide }); if (id === 'fuse') line(ctx, [[-17 * k, 0], [17 * k, 0]], tint, wide * 0.7); } else { ctx.beginPath(); ctx.arc(0, 0, 15 * k, Math.PI, 0); ctx.closePath(); ctx.strokeStyle = tint; ctx.lineWidth = wide; ctx.stroke(); line(ctx, [[-17 * k, 0], [-8 * k, 0], [-8 * k, 9 * k]], tint, wide); line(ctx, [[17 * k, 0], [8 * k, 0], [8 * k, 9 * k]], tint, wide); }
        ctx.restore();
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; if (params.closed) flow = (flow + dt * 0.1) % 1; },
        draw(ctx, w, h) {
            const [l, r, top, low] = [w * 0.1, w * 0.62, h * 0.18, h * 0.76]; const loop = [[l, low], [l, top], [r, top], [r, low], [l, low]]; line(ctx, loop, '#DCE6FF', 3);
            if (params.closed) { const parts = [low - top, r - l, low - top, r - l]; const all = parts.reduce((a, b) => a + b); for (let i = 0; i < 22; i++) { let left = (((i / 22) + flow) % 1) * all; let n = 0; while (left > parts[n]) left -= parts[n++]; const k = left / parts[n]; circle(ctx, loop[n][0] + (loop[n + 1][0] - loop[n][0]) * k, loop[n][1] + (loop[n + 1][1] - loop[n][1]) * k, 4, colors.cyan); } }
            Object.entries(SPOTS).forEach(([id, [a, b]]) => { const [x, y] = [l + a * (r - l), top + b * (low - top)]; const on = id === params.element; symbol(ctx, id, x, y, on ? colors.yellow : '#DCE6FF'); if (on) circle(ctx, x, y, 34 + Math.sin(clock * 5) * 3, null, colors.yellow, 2.5); });
            const [x, s] = [w * 0.82, Math.min(1.7, w / 380)]; rect(ctx, x - w * 0.14, h * 0.24, w * 0.28, h * 0.36, '#10142A', { radius: 14, stroke: colors.yellow }); symbol(ctx, params.element, x, h * 0.42, colors.yellow, s); note(ctx, optionLabel('element'), x, h * 0.65, w * 0.3, { size: 15, color: '#FFFFFF' });
        },
    };
};
