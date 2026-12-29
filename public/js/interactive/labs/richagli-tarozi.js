/** Jism massasini tarozi toshlari bilan muvozanatlab topish. */
const BODIES = { apple: [170, '#E0554F'], book: [420, '#5A7BFF'], phone: [190, '#8FA0C8'], stone: [730, '#9A8F86'] }; const WEIGHTS = [500, 200, 200, 100, 50, 20, 20, 10];
export default ({ params, labels, readout, info, optionLabel, text, line, circle, rect, shape, ball, colors }) => {
    let [clock, tilt] = [0, 0.25];
    const refresh = () => { const gap = BODIES[params.body][0] - params.weights; readout('weights', `${params.weights} g`); readout('state', gap ? labels.states[gap > 0 ? 0 : 1] : labels.states[2]); readout('mass', gap ? '?' : `${params.weights / 1000} kg`); info(optionLabel('body'), gap ? labels.hint : labels.done); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; const goal = Math.max(-0.26, Math.min(0.26, (BODIES[params.body][0] - params.weights) / 700)); tilt += (goal - tilt) * Math.min(1, dt * 3); },
        draw(ctx, w, h) {
            const [x, y, arm] = [w / 2, h * 0.24, Math.min(w * 0.32, 230)]; const sway = tilt + Math.sin(clock * 3) * 0.006;
            shape(ctx, [[x - 9, y], [x + 9, y], [x + 16, h * 0.8], [x - 16, h * 0.8]], '#8E7443'); rect(ctx, x - 80, h * 0.8, 160, 16, '#A98B52', { radius: 6 });
            const ends = [-1, 1].map((s) => [x + s * Math.cos(sway) * arm, y - s * Math.sin(sway) * arm]); line(ctx, ends, '#D9B565', 9); circle(ctx, x, y, 10, '#F2DA9A');
            line(ctx, [[x, y], [x + Math.sin(sway) * 60, y + Math.cos(sway) * 60]], colors.red, 3); line(ctx, [[x, y + 64], [x, y + 74]], '#FFFFFF', 3);
            ends.forEach(([ex, ey]) => { const py = ey + h * 0.36; line(ctx, [[ex - 58, py], [ex, ey], [ex + 58, py]], '#C9B27A', 2); shape(ctx, [[ex - 64, py], [ex + 64, py], [ex + 42, py + 14], [ex - 42, py + 14]], '#D9B565'); });
            const [lx, ly] = [ends[0][0], ends[0][1] + h * 0.36]; const tint = BODIES[params.body][1];
            if (params.body === 'apple' || params.body === 'stone') ball(ctx, lx, ly - 26, 26, tint); else rect(ctx, lx - (params.body === 'book' ? 34 : 18), ly - (params.body === 'book' ? 22 : 42), params.body === 'book' ? 68 : 36, params.body === 'book' ? 22 : 42, tint, { radius: 5, stroke: '#1B2342' });
            let left = params.weights; let dx = -50; let row = 0; const [rx, ry] = [ends[1][0], ends[1][1] + h * 0.36];
            WEIGHTS.forEach((g) => { if (left < g) return; left -= g; const s = 13 + Math.cbrt(g) * 2.2; if (dx + s > 56) { dx = -40; row += 32; } rect(ctx, rx + dx, ry - row - s, s, s, '#C9CFDC', { radius: 3, stroke: '#6B7596' }); text(ctx, String(g), rx + dx + s / 2, ry - row - s / 2, { size: 8.5, color: '#1B2342', weight: 800 }); dx += s + 3; });
            text(ctx, tiltText(), w * 0.42, h - 30, { size: 17, weight: 800, color: params.weights === BODIES[params.body][0] ? colors.green : colors.yellow });
        },
    };
    function tiltText() { const gap = BODIES[params.body][0] - params.weights; return gap ? labels.states[gap > 0 ? 0 : 1] : `m = ${params.weights} g`; }
};
