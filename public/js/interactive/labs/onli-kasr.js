/** O'nli kasrlar: butun kvadratning o'ndan va yuzdan bo'laklari. */
export default ({ params, labels, readout, info, text, line, rect, note, colors }) => {
    let clock = 0; const refresh = () => { const v = params.value; const [whole, tenth, cent] = [Math.floor(v / 100), Math.floor(v / 10) % 10, v % 10]; readout('number', (v / 100).toFixed(2)); readout('fraction', `${whole ? `${whole} ` : ''}${v % 100}/100`); readout('sum', `${whole} + ${tenth}/10 + ${cent}/100`); info((v / 100).toFixed(2), labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const v = params.value; const whole = Math.floor(v / 100); const s = Math.min(w * 0.27, h * 0.44); for (let k = 0; k < 3; k++) { const [x, y] = [w * 0.5 + (k - 1) * s * 1.14 - s / 2, h * 0.08]; const inside = Math.max(0, Math.min(100, v - k * 100)); const shown = Math.min(inside, clock * 90); const u = s / 10; rect(ctx, x, y, s, s, 'rgba(142, 153, 199, .1)', { stroke: '#8E99C7' }); if (k < whole) rect(ctx, x, y, s, s * Math.min(1, clock), colors.purple); else { const tens = Math.floor(shown / 10); rect(ctx, x, y, tens * u, s, colors.blue); for (let i = 0; i < shown % 10 - 0.01 && tens * 10 + i < inside; i++) rect(ctx, x + tens * u, y + i * u, u, u, colors.yellow); } for (let i = 1; i < 10; i++) { line(ctx, [[x + i * u, y], [x + i * u, y + s]], 'rgba(255, 255, 255, .22)', 1); line(ctx, [[x, y + i * u], [x + s, y + i * u]], 'rgba(255, 255, 255, .22)', 1); } }
            const digits = [[whole, colors.purple, 0], ['.', colors.text, null], [Math.floor(v / 10) % 10, colors.blue, 1], [v % 10, colors.yellow, 2]]; const cell = Math.min(w * 0.15, 110); digits.forEach(([d, tint, i], k) => { const x = w * 0.45 + (k - 1.5) * cell; text(ctx, d, x, h * 0.69, { size: Math.min(62, h * 0.12), weight: 800, color: tint }); if (i !== null) note(ctx, labels.places[i], x, h * 0.8, cell * 1.05, { size: Math.min(14, cell * 0.17), color: tint }); });
        },
    };
};
