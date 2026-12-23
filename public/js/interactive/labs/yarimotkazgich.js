/** Yarimo'tkazgichli diod: p–n o'tish, to'g'ri va teskari ulash. */
export default function diode({ params, labels, readout, format, colors, line, circle, text, rect, axes, swarm }) {
    const holes = swarm(22);
    const electrons = swarm(22);
    let clock = 0;
    const thermal = () => (8.617e-5 * (params.temperature + 273.15)) * 1.7;
    const saturation = () => 2e-9 * 2 ** ((params.temperature - 25) / 10);
    const current = (v) => { const [lim] = [0.12]; if (v <= 0) return saturation() * (Math.exp(Math.max(-30, v / thermal())) - 1); let [low, high] = [0, v]; for (let i = 0; i < 40; i++) { const d = (low + high) / 2; if (saturation() * (Math.exp(d / thermal()) - 1) > (v - d) / 6 + 0) high = d; else low = d; } return Math.min(lim, (v - low) / 6); };
    function describe() { const i = current(params.voltage); readout('connection', params.voltage > 0 ? labels.forward : params.voltage < 0 ? labels.reverse : labels.off); readout('current', Math.abs(i) >= 1e-4 ? `${format(i * 1000, 1)} ${labels.milli}` : `${format(i * 1e9, 1)} ${labels.nano}`); readout('layer', params.voltage > 0.6 ? labels.thin : params.voltage < 0 ? labels.wide : labels.normal); }
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; holes.step(dt, 0.08); electrons.step(dt, 0.08); },
        draw(ctx, width, height) {
            const [x, y, w, h] = [width * 0.14, 50, width * 0.72, height * 0.27];
            const mid = x + w / 2;
            const i = current(params.voltage);
            const barrier = w * Math.max(0.015, 0.075 - params.voltage * 0.06 + (params.voltage < 0 ? -params.voltage * 0.025 : 0));
            rect(ctx, x, y, w / 2, h, 'rgba(255, 107, 107, .22)', { radius: [10, 0, 0, 10] }); rect(ctx, mid, y, w / 2, h, 'rgba(90, 169, 255, .22)', { radius: [0, 10, 10, 0] });
            rect(ctx, mid - barrier, y, barrier * 2, h, 'rgba(16, 20, 42, .75)');
            text(ctx, 'p', x + 14, y + 14, { size: 16, weight: 800, color: colors.red }); text(ctx, 'n', x + w - 14, y + 14, { size: 16, weight: 800, color: colors.blue });
            const flow = i > 1e-4 ? Math.min(1, 0.25 + i * 7) : 0;
            const run = clock * flow * 0.5;
            holes.each([0, y + 12, 1, h - 24], (item, _, py) => { const k = flow ? (item.x + run) % 1 : item.x; const px = x + 10 + k * (w / 2 - barrier - 20); circle(ctx, px, py, 5.5, null, colors.red, 2); });
            electrons.each([0, y + 12, 1, h - 24], (item, _, py) => { const k = flow ? (item.x + run) % 1 : item.x; const px = x + w - 10 - k * (w / 2 - barrier - 20); circle(ctx, px, py, 5, colors.blue); });
            if (flow) for (let n = 0; n < 3; n++) circle(ctx, mid + Math.sin(clock * 7 + n * 2) * 6, y + h * (0.25 + n * 0.25), 7 + Math.sin(clock * 9 + n) * 3, 'rgba(255, 209, 92, .55)');
            line(ctx, [[x, y + h / 2], [x - 26, y + h / 2], [x - 26, y - 26], [x + w + 26, y - 26], [x + w + 26, y + h / 2], [x + w, y + h / 2]], '#D9824A', 2.5);
            const plus = params.voltage > 0;
            if (params.voltage) { text(ctx, plus ? '+' : '−', x - 13, y + h / 2 - 13, { size: 18, color: plus ? colors.red : colors.blue }); text(ctx, plus ? '−' : '+', x + w + 13, y + h / 2 - 13, { size: 18, color: plus ? colors.blue : colors.red }); }
            circle(ctx, width / 2, y - 26, 12, `rgba(255, 220, 120, ${0.1 + Math.min(0.9, i * 9)})`, colors.text, 2);
            const area = [44, height * 0.55, width - 26, height - 66];
            const at = axes(ctx, area, { x: 'U, V', y: `I, ${labels.milli}`, minX: -5, maxX: 1.5, minY: -10, maxY: 120 });
            line(ctx, [at(0, -10), at(0, 120)], colors.axis, 1.2);
            line(ctx, Array.from({ length: 131 }, (_, n) => { const v = -5 + n * 0.05; return at(v, current(v) * 1000); }), colors.cyan, 3);
            circle(ctx, ...at(params.voltage, i * 1000), 6, colors.yellow, '#fff', 1.5);
        },
    };
}
