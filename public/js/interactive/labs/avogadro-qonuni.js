/** Avogadro qonuni: teng sharoitda teng hajmda molekulalar soni teng, massasi esa har xil. */
const GASES = [['H2', 2, [['H', -0.6, 0], ['H', 0.6, 0]], '#E8ECFF'], ['O2', 32, [['O', -0.75, 0], ['O', 0.75, 0]], '#FF5F6B'], ['CO2', 44, [['C', 0, 0], ['O', -1.6, 0], ['O', 1.6, 0]], '#9AA6D0']];
export default ({ params, labels, readout, info, format, formula, swarm, molecule, rect, circle, text, colors }) => {
    let clock = 0;
    const crowds = GASES.map(() => swarm(36));
    const volume = () => (params.moles * 0.08206 * (params.temperature + 273)) / params.pressure;
    const refresh = () => { readout('volume', `${format(volume(), 1)} L`); readout('number', `${format(params.moles * 6.02)} · 10²³`); info(labels.title, params.temperature === 0 && params.pressure === 1 ? labels.normal : labels.note); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; crowds.forEach((crowd) => crowd.step(dt, 0.28 * Math.sqrt((params.temperature + 273) / 273))); },
        draw(ctx, w, h) {
            const step = w / 3;
            const r = Math.min(step * 0.44, h * 0.32) * Math.min(1, Math.cbrt(volume() / 62));
            GASES.forEach(([name, m, shape, tint], i) => {
                const [x, y] = [step * (i + 0.5), h * 0.38 + Math.sin(clock * 1.3 + i) * 3];
                circle(ctx, x, y, r, 'rgba(140, 170, 255, .1)', tint, 3);
                circle(ctx, x - r * 0.4, y - r * 0.45, r * 0.13, 'rgba(255, 255, 255, .3)');
                rect(ctx, x - 6, y + r - 1, 12, 9, tint, { radius: 2 });
                const n = Math.max(2, Math.round(params.moles * 16));
                crowds[i].items.slice(0, n).forEach((item) => { const [dx, dy] = [item.x * 2 - 1, item.y * 2 - 1]; const k = (Math.max(Math.abs(dx), Math.abs(dy)) / Math.max(0.01, Math.hypot(dx, dy))) * r * 0.84; molecule(ctx, x + dx * k, y + dy * k, Math.max(3, Math.min(7, r * 0.055)), shape, { turn: item.turn, labels: false }); });
                text(ctx, formula(name), x, h - 112, { size: 20, weight: 800, color: tint });
                text(ctx, `V = ${format(volume(), 1)} L`, x, h - 87, { size: w > 560 ? 14 : 11 });
                text(ctx, `m = ${format(params.moles * m, 1)} g`, x, h - 66, { size: w > 560 ? 14 : 11, color: colors.yellow });
            });
        },
    };
};
