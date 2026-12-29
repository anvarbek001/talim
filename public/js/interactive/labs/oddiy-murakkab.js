/** Oddiy va murakkab moddalar: zarrachada necha xil element atomi bor? */
const RING = Array.from({ length: 8 }, (_, i) => ['S', Math.cos(i * 0.785) * 2.3, Math.sin(i * 0.785) * 2.3]);
const FORMS = {
    o2: [[['O', -0.75, 0], ['O', 0.75, 0]], 22, 1], s8: [RING, 8, 1], fe: [[['Fe', 0, 0]], 60, 1], h2o: [[['O', 0, 0], ['H', -0.95, 0.75], ['H', 0.95, 0.75]], 22, 2],
    co2: [[['C', 0, 0], ['O', -1.6, 0], ['O', 1.6, 0]], 16, 2], h2so4: [[['S', 0, 0], ['O', 1.6, 0], ['O', -1.6, 0], ['O', 0, 1.7], ['O', 0, -1.7], ['H', 1.2, 2.1], ['H', -1.2, -2.1]], 9, 3],
};
export default ({ params, labels, readout, info, optionLabel, swarm, molecule, rect, text, ball, atoms, colors }) => {
    let [clock, crowd] = [0, null];
    const build = () => {
        const [shape, n, kinds] = FORMS[params.substance];
        crowd = swarm(n);
        readout('kind', kinds > 1 ? labels.complex : labels.simple);
        readout('elements', String(kinds));
        readout('atoms', params.substance === 'fe' ? '1' : String(shape.length));
        info(optionLabel('substance'), labels.notes[params.substance]);
    };
    build();
    return {
        change: build,
        step(dt) { clock += dt; crowd.step(dt, 0.12); },
        draw(ctx, w, h) {
            const [shape, , kinds] = FORMS[params.substance];
            rect(ctx, 14, 14, w - 28, h - 112, kinds > 1 ? 'rgba(95, 211, 141, .09)' : 'rgba(90, 169, 255, .1)', { radius: 16, stroke: kinds > 1 ? colors.green : colors.blue });
            const r = Math.min(w, h) * 0.04;
            if (params.substance === 'fe') { for (let i = 0; i < 60; i++) ball(ctx, w * 0.5 + ((i % 12) - 5.5) * r * 1.9 + (Math.floor(i / 12) % 2) * r + Math.sin(clock * 11 + i) * 0.9, h * 0.42 + (Math.floor(i / 12) - 2) * r * 1.8, r, atoms.Fe[0], 'Fe'); } else crowd.each([14 + r * 3, 14 + r * 3, w - 28 - r * 6, h - 112 - r * 6], (item, x, y) => molecule(ctx, x, y, r * 0.86, shape, { turn: item.turn }));
            const found = [...new Set(shape.map(([symbol]) => symbol))];
            found.forEach((symbol, i) => { const x = w / 2 + (i - (found.length - 1) / 2) * 62 - 30; ball(ctx, x, h - 64 + Math.sin(clock * 3 + i) * 3, 19, atoms[symbol][0], symbol); });
            text(ctx, kinds > 1 ? labels.complex : labels.simple, w / 2 - 30, h - 28, { size: 15, weight: 800, color: kinds > 1 ? colors.green : colors.blue });
        },
    };
};
