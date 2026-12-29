/** Og'irlik kuchi: bir xil massali jismni turli osmon jismlarida dinamometr turlicha ko'rsatadi. */
const PLACES = { earth: [9.81, '#4C9A5B', '#24406F'], moon: [1.62, '#9A9DA8', '#0B0E1E'], mars: [3.71, '#B8623C', '#6E4438'], jupiter: [24.79, '#C99A6B', '#4A3A55'] };
export default ({ params, labels, readout, info, format, text, line, arrow, rect, ball, colors }) => {
    let [clock, pull, fall] = [0, 0, 0];
    const force = () => params.mass * PLACES[params.place][0];
    const refresh = () => { const g = PLACES[params.place][0]; readout('g', `${g} m/s²`); readout('force', `${format(force(), 1)} N`); readout('mass', `${format(params.mass, 1)} kg`); info(`F = m · g = ${format(params.mass, 1)} · ${g} = ${format(force(), 1)} N`, labels.notes[params.place]); };
    refresh();
    return {
        change() { fall = 0; refresh(); },
        step(dt) { clock += dt; pull += (force() - pull) * Math.min(1, dt * 4); fall += dt; },
        draw(ctx, w, h) {
            const [g, ground, sky] = PLACES[params.place]; const floor = h * 0.86; rect(ctx, 0, 0, w, floor, sky); rect(ctx, 0, floor, w, h - floor, ground);
            const x = w * 0.3; const stretch = (pull / 250) * h * 0.3; const top = 16; rect(ctx, x - 24, top, 48, h * 0.4, '#E6EAF7', { radius: 8, stroke: '#7C8AB8' });
            for (let i = 0; i <= 5; i++) { const y = top + 24 + (i / 5) * h * 0.3; line(ctx, [[x - 20, y], [x - 8, y]], '#1B2342', 1.5); text(ctx, String(i * 50), x + 11, y, { size: 10.5, color: '#1B2342' }); }
            const y = top + 24 + stretch; line(ctx, [[x - 22, y], [x + 22, y]], colors.red, 3); line(ctx, [[x, y], [x, h * 0.46 + stretch]], '#C9D3F5', 3);
            const s = 24 + Math.cbrt(params.mass) * 12; const by = h * 0.46 + stretch; rect(ctx, x - s / 2, by, s, s, '#E08A4A', { radius: 5 }); arrow(ctx, x, by + s / 2, x, Math.min(by + s / 2 + 20 + force() * 0.35, h - 8), colors.yellow, 4);
            const time = fall % (Math.sqrt((2 * 12) / g) + 1); const k = Math.min(1, (0.5 * g * time * time) / 12); const fx = w * 0.7; line(ctx, [[fx, 34], [fx, floor]], colors.grid, 2, [5, 6]); ball(ctx, fx, 34 + k * (floor - 50), 15, colors.cyan);
            text(ctx, `g = ${g} m/s²`, fx, floor + 22, { size: 16, weight: 800 }); text(ctx, `${format(force(), 1)} N`, x + 62, y, { size: 16, weight: 800, color: colors.yellow, align: 'left' });
        },
    };
};
