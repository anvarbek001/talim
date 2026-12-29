/** Absolyut temperatura molekulalarning o'rtacha kinetik energiyasi o'lchovi: tezliklar taqsimoti siljiydi. */
const GAS = { hydrogen: [2, 'H₂', '#DCE6FF'], helium: [4, 'He', '#FFD86B'], nitrogen: [28, 'N₂', '#5AA9FF'], oxygen: [32, 'O₂', '#FF6B6B'] };
export default ({ params, labels, readout, info, format, text, line, rect, axes, curve, ball, swarm, colors }) => {
    let clock = 0; const crowd = swarm(34); const speed = () => Math.sqrt((3 * 8.314 * Math.max(params.temperature, 0.001)) / (GAS[params.gas][0] / 1000)); const energy = () => 1.5 * 1.38 * params.temperature * 0.01; const refresh = () => { readout('kelvin', `${params.temperature} K = ${params.temperature - 273} °C`); readout('energy', `${format(energy(), 2)} · 10⁻²¹ J`); readout('speed', `${format(params.temperature ? speed() : 0, 0)} m/s`); info('Ē = 3/2 · k · T', params.temperature < 5 ? labels.zero : labels.note); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; crowd.step(dt, params.temperature ? Math.min(1.6, speed() * 0.0007) : 0); },
        draw(ctx, w, h) {
            const [mass, name, tint] = GAS[params.gas]; const wide = w > 560; const box = wide ? [28, 40, w * 0.4, h - 130] : [24, 26, w - 48, h * 0.34]; rect(ctx, ...box, 'rgba(130, 160, 240, .08)', { radius: 12, stroke: '#9FC0FF' }); const r = 5 + Math.sqrt(mass) * 0.7; crowd.each([box[0] + 12, box[1] + 12, box[2] - 24, box[3] - 24], (_, x, y) => ball(ctx, x, y, r, tint)); text(ctx, name, box[0] + box[2] - 24, box[1] + 22, { size: 18, weight: 800, color: tint });
            const at = axes(ctx, wide ? [w * 0.52, 50, w - 24, h - 92] : [40, h * 0.5, w - 20, h - 82], { x: 'v, m/s', y: labels.share, maxX: 3000, maxY: 1.05 }); const f = (v, T) => { const p = Math.sqrt((2 * 8.314 * T) / (mass / 1000)); const ref = Math.sqrt((2 * 8.314 * 150) / (mass / 1000)); return ((v / p) ** 2 * Math.exp(1 - (v / p) ** 2) * ref) / Math.max(ref, p); }; if (params.temperature > 4) { curve(ctx, at, (v) => f(v, 300), 0, 3000, 'rgba(142, 153, 199, .5)', 2); curve(ctx, at, (v) => f(v, params.temperature), 0, 3000, colors.yellow, 4); const s = Math.min(3000, speed()); line(ctx, [at(s, 0), at(s, 0.95)], colors.green, 2, [5, 5]); text(ctx, 'v̄', Math.min(at(s, 0)[0] + 14, w - 16), at(s, 0.9)[1], { size: 17, weight: 800, color: colors.green }); } else { line(ctx, [at(0, 0), at(0, 1)], colors.yellow, 5); }
        },
    };
};
