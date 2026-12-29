/** Sof modda va aralashma: zarrachalar tarkibi hamda qaynash paytidagi harorat grafigi. */
const WATER = ['h2o', [['O', 0, 0], ['H', -0.95, 0.75], ['H', 0.95, 0.75]]];
const MIXES = {
    water: { parts: [[...WATER, 34]], boil: [100, 0], bg: 'rgba(90, 169, 255, .22)' },
    sea: { parts: [[...WATER, 26], ['na', [['Na', 0, 0]], 6], ['cl', [['Cl', 0, 0]], 6]], boil: [100.5, 5], bg: 'rgba(90, 169, 255, .3)' },
    oxygen: { parts: [['o2', [['O', -0.7, 0], ['O', 0.7, 0]], 24]], boil: [-183, 0], bg: 'rgba(160, 190, 255, .06)' },
    air: { parts: [['n2', [['N', -0.7, 0], ['N', 0.7, 0]], 22], ['o2', [['O', -0.7, 0], ['O', 0.7, 0]], 6], ['ar', [['Ar', 0, 0]], 1]], boil: [-194, 9], bg: 'rgba(160, 190, 255, .06)' },
    sand: { parts: [['sand', null, 26, '#D9B36A'], ['iron', null, 16, '#7E8798']], boil: null, bg: 'rgba(200, 170, 110, .08)' },
};
export default ({ params, labels, readout, info, optionLabel, swarm, molecule, ball, rect, line, text, axes, circle, colors }) => {
    let [clock, crowd] = [0, null];
    const build = () => {
        const { parts, boil } = MIXES[params.sample];
        clock = 0;
        const list = parts.flatMap(([id, shape, n, tint]) => Array.from({ length: n }, () => ({ id, shape, tint })));
        crowd = swarm(list.length, (i) => list[i]);
        readout('kind', labels.kinds[params.sample === 'sand' ? 2 : parts.length > 1 ? 1 : 0]);
        readout('parts', String(parts.length));
        readout('boiling', boil ? (boil[1] ? labels.range : `${boil[0]} °C`.replace('-', '−')) : '—');
        info(optionLabel('sample'), labels.notes[params.sample]);
    };
    build();
    return {
        change: build,
        step(dt) { clock += dt; crowd.step(dt, params.sample === 'sand' ? 0 : params.sample === 'air' || params.sample === 'oxygen' ? 0.35 : 0.1); },
        draw(ctx, w, h) {
            const { boil, bg } = MIXES[params.sample];
            const wide = w > 560;
            const box = wide ? [16, 20, w * 0.52, h - 84] : [12, 14, w - 24, h * 0.5];
            rect(ctx, ...box, bg, { radius: 14, stroke: 'rgba(201, 211, 245, .5)' });
            const r = Math.min(box[2], box[3]) * 0.042;
            crowd.each([box[0] + r * 2, box[1] + r * 2, box[2] - r * 4, box[3] - r * 4], (item, x, y, i) => { if (!item.shape) circle(ctx, x, y, r * (0.8 + (i % 4) * 0.2), item.tint); else if (item.id === 'ar') ball(ctx, x, y, r * 1.2, colors.purple, 'Ar'); else molecule(ctx, x, y, r, item.shape, { turn: item.turn }); });
            const g = wide ? [w * 0.62, 46, w - 24, h - 92] : [46, h * 0.5 + 44, w - 24, h - 74];
            if (!boil) { text(ctx, labels.separate, (g[0] + g[2]) / 2, (g[1] + g[3]) / 2, { size: wide ? 13 : 12, color: colors.muted }); return; }
            const at = axes(ctx, g, { x: labels.time, y: 't, °C', minX: 0, maxX: 10, minY: 0, maxY: 10 });
            const f = (x) => (x < 4 ? 1 + x * 1.5 : 7 + (boil[1] ? (x - 4) * 0.35 : 0));
            const end = Math.min(10, clock * 1.6);
            line(ctx, Array.from({ length: 50 }, (_, i) => at((end * i) / 49, f((end * i) / 49))), boil[1] ? colors.orange : colors.green, 3.5);
            const [x, y] = at(end, f(end));
            circle(ctx, x, y, 6, '#FFFFFF');
            if (end > 5) text(ctx, boil[1] ? labels.rises : labels.flat, (g[0] + g[2]) / 2 + 8, at(0, 9.3)[1], { size: wide ? 13 : 11, color: boil[1] ? colors.orange : colors.green });
        },
    };
};
