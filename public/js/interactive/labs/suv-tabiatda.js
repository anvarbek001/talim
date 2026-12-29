/** Suvning fizik xossalari: muz, suv va bug'da molekulalar joylashuvi hamda zichlik grafigi. */
const density = (t) => (t < 0 ? 916.7 - t * 0.12 : t <= 100 ? 999.84 + 0.0679 * t - 0.0091 * t * t + 1.0e-4 * t ** 3 - 1.12e-6 * t ** 4 + 6.5e-9 * t ** 5 : 0.6);
export default ({ params, labels, readout, info, format, axes, line, curve, circle, molecule, rect, text, colors }) => {
    let clock = 0;
    const N = 42;
    const spots = Array.from({ length: N }, (_, i) => ({ x: Math.random(), y: Math.random(), a: i * 1.3 }));
    const state = () => (params.temperature < 0 ? 0 : params.temperature <= 100 ? 1 : 2);
    const refresh = () => { const s = state(); readout('state', labels.states[s]); readout('density', `${format(density(params.temperature), 1)} kg/m³`); info(labels.states[s], labels.notes[params.temperature >= 0 && params.temperature <= 8 ? 3 : s]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; const s = state(); if (s) spots.forEach((p) => { p.a += (Math.random() - 0.5) * dt * 9; const v = s === 1 ? 0.12 : 0.5; p.x = (p.x + Math.cos(p.a) * v * dt + 1) % 1; p.y = (p.y + Math.sin(p.a) * v * dt + 1) % 1; }); },
        draw(ctx, w, h) {
            const wide = w > 560;
            const box = wide ? [16, 20, w * 0.46, h - 84] : [12, 12, w - 24, h * 0.46];
            const s = state();
            const deep = s === 1 ? box[3] * 0.72 : box[3];
            rect(ctx, ...box, 'rgba(130, 160, 240, .06)', { radius: 14, stroke: '#C9D3F5' });
            if (s < 2) rect(ctx, box[0] + 2, box[1] + box[3] - deep, box[2] - 4, deep - 2, s ? 'rgba(70, 150, 255, .3)' : 'rgba(190, 230, 255, .2)', { radius: 12 });
            const r = Math.min(box[2], box[3]) * 0.036;
            const shape = [['O', 0, 0], ['H', -0.95, 0.75], ['H', 0.95, 0.75]];
            ctx.save();
            ctx.beginPath(); ctx.rect(...box); ctx.clip();
            if (s === 0) {
                const step = r * 3.3;
                for (let row = 0; row * step * 1.5 < box[3]; row++) for (let c = 0; c * step * 1.732 < box[2] + step; c++) {
                    const x = box[0] + c * step * 1.732 + (row % 2) * step * 0.866;
                    const y = box[1] + row * step * 1.5 + step * 0.6;
                    const wag = Math.sin(clock * 7 + row * 2 + c) * 0.8;
                    const pair = [x, y + step];
                    line(ctx, [[x, y], pair], 'rgba(127, 227, 255, .5)', 1.5, [3, 3]);
                    [[-0.866, -0.5], [0.866, -0.5]].forEach(([dx, dy]) => line(ctx, [[x, y], [x + dx * step, y + dy * step]], 'rgba(127, 227, 255, .5)', 1.5, [3, 3]));
                    molecule(ctx, x + wag, y, r * 0.86, shape, { turn: 0, labels: false });
                    molecule(ctx, pair[0], pair[1] + wag, r * 0.86, shape, { turn: 3.14, labels: false });
                }
            } else spots.forEach((p, i) => { if (s === 2 && i % 3) return; molecule(ctx, box[0] + 10 + p.x * (box[2] - 20), box[1] + box[3] - deep + 10 + p.y * (deep - 20), r, shape, { turn: p.a }); });
            ctx.restore();
            const g = wide ? [w * 0.58, 48, w - 22, h - 92] : [52, h * 0.46 + 46, w - 24, h - 72];
            const at = axes(ctx, g, { x: 't, °C', y: 'ρ, kg/m³', minX: -10, maxX: 100, minY: 900, maxY: 1010 });
            curve(ctx, at, density, -10, -0.01, colors.cyan, 3);
            curve(ctx, at, density, 0, 100, colors.blue, 3);
            line(ctx, [at(0, 917), at(0, 999.8)], 'rgba(255, 255, 255, .5)', 1.5, [4, 4]);
            const [mx, my] = at(4, 1000);
            circle(ctx, mx, my, 5, colors.green);
            text(ctx, '4 °C', mx + 24, my - 9, { size: 12, color: colors.green });
            if (params.temperature >= -10 && params.temperature <= 100) circle(ctx, ...at(params.temperature, density(params.temperature)), 7 + Math.sin(clock * 5), colors.yellow, '#FFFFFF', 2);
        },
    };
};
