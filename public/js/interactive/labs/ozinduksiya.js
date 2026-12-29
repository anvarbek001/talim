/** O'zinduksiya: g'altakli zanjirda tok birdan emas, asta ortadi va asta kamayadi. */
export default ({ params, labels, readout, info, format, text, line, circle, rect, axes, colors }) => {
    let [clock, current, flow] = [0, 0, 0]; let trace = []; const top = () => 12 / params.resistance; const refresh = () => { readout('current', `${format(current)} A`); readout('tau', `${format(params.inductance / params.resistance, 2)} s`); readout('energy', `${format((params.inductance * current ** 2) / 2, 1)} J`); };
    const describe = () => info(params.closed ? labels.onTitle : labels.offTitle, params.closed ? labels.on : labels.off); refresh(); describe();
    return {
        change(id) { if (id !== 'closed') { trace = []; current = params.closed ? 0 : current; } describe(); },
        step(dt) { clock += dt; const goal = params.closed ? top() : 0; current += (goal - current) * (1 - Math.exp((-dt * params.resistance) / params.inductance)); flow += dt * current * 0.12; trace.push([clock, current, params.closed ? top() : 0]); while (trace.length && clock - trace[0][0] > 6) trace.shift(); refresh(); },
        draw(ctx, w, h) {
            const [l, r, y1, y2, base] = [w * 0.06, w * 0.48, h * 0.24, h * 0.48, h * 0.74]; line(ctx, [[l, y1], [r, y1], [r, base], [l, base], [l, y1]], '#DCE6FF', 3); line(ctx, [[l, y2], [r, y2]], '#DCE6FF', 3);
            const lamp = (x, y, k) => { circle(ctx, x, y, 19 + k * 28, `rgba(255, 220, 120, ${k * 0.35})`); circle(ctx, x, y, 17, `hsl(45, ${15 + k * 80}%, ${26 + k * 48}%)`, '#DCE6FF', 3); }; rect(ctx, l + 26, y1 - 9, 52, 18, '#10142A', { stroke: '#DCE6FF', lineWidth: 3 }); text(ctx, 'R', l + 52, y1 - 24, { size: 14 }); rect(ctx, l + 26, y2 - 4, 54, 8, '#10142A'); for (let i = 0; i < 4; i++) { ctx.beginPath(); ctx.arc(l + 33 + i * 13.5, y2, 7, Math.PI, 0); ctx.strokeStyle = '#E39A62'; ctx.lineWidth = 4; ctx.stroke(); } const field = current / Math.max(0.1, top()); circle(ctx, l + 53, y2, 28 + field * 12, null, `rgba(127, 227, 255, ${field * 0.6})`, 3); text(ctx, 'L', l + 53, y2 + 24, { size: 14 }); lamp(r - 44, y1, params.closed ? 1 : 0); lamp(r - 44, y2, field);
            const kx = (l + r) / 2 - 30; rect(ctx, kx - 2, base - 5, 46, 10, '#10142A'); line(ctx, [[kx, base], params.closed ? [kx + 44, base] : [kx + 40, base - 26]], colors.green, 5); const bx = kx + 80; rect(ctx, bx - 6, base - 8, 12, 16, '#10142A'); line(ctx, [[bx - 6, base - 9], [bx - 6, base + 9]], '#DCE6FF', 6); line(ctx, [[bx + 6, base - 18], [bx + 6, base + 18]], '#DCE6FF', 3); text(ctx, '12 V', bx, base + 34, { size: 13, color: colors.yellow });
            const at = axes(ctx, [w * 0.58, 50, w - 20, h - 92], { x: 't, s', y: 'I, A', maxX: 6, maxY: Math.max(1, top() * 1.15) }); const from = trace[0]?.[0] ?? 0; line(ctx, trace.map(([t, , v]) => at(t - from, v)), colors.muted, 2, [6, 5]); line(ctx, trace.map(([t, v]) => at(t - from, v)), colors.yellow, 4);
        },
    };
};
