/** Bog' uzunligi va energiyasi: Morze egri chizig'i. [A, B, uzunlik pm, energiya kJ/mol, karra]. */
const BONDS = { h2: ['H', 'H', 74, 436, 1], cl2: ['Cl', 'Cl', 199, 243, 1], hcl: ['H', 'Cl', 127, 432, 1], o2: ['O', 'O', 121, 498, 2], n2: ['N', 'N', 110, 945, 3] };
export default ({ params, labels, set, readout, info, optionLabel, format, atoms, axes, curve, ball, line, circle, text, colors }) => {
    let clock = 0;
    const energy = (r) => { const [, , r0, d] = BONDS[params.bond]; const k = 1 - Math.exp(-2.2 * (r / r0 - 1)); return d * (k * k - 1); };
    const refresh = () => {
        const [, , r0, d, n] = BONDS[params.bond];
        readout('length', `${r0} pm`); readout('energy', `${d} kJ/mol`); readout('order', String(n)); readout('now', `${format(energy(params.distance), 0)} kJ/mol`);
        const gap = params.distance / r0;
        info(optionLabel('bond'), gap < 0.93 ? labels.near : gap > 1.9 ? labels.apart : gap > 1.12 ? labels.pull : labels.best);
    };
    refresh();
    return {
        change(id) { if (id === 'distance') set('auto', false); refresh(); },
        step(dt) { clock += dt; if (params.auto) { const r0 = BONDS[params.bond][2]; set('distance', r0 * (1.75 + Math.cos(clock * 0.8) * 1.02)); refresh(); } },
        draw(ctx, w, h) {
            const [a, b, r0, d, n] = BONDS[params.bond];
            const px = Math.min(1.1, (w * 0.7) / 560);
            const gap = params.distance * px;
            const y = h * 0.2;
            const near = Math.max(0, 1 - Math.abs(params.distance / r0 - 1) * 0.9);
            for (let k = 0; k < n; k++) line(ctx, [[w / 2 - gap / 2, y + (k - (n - 1) / 2) * 11], [w / 2 + gap / 2, y + (k - (n - 1) / 2) * 11]], `rgba(255, 209, 92, ${near})`, 5);
            [[a, -1], [b, 1]].forEach(([symbol, side]) => { const r = 23 * atoms[symbol][1]; ctx.globalAlpha = 0.22; circle(ctx, w / 2 + (side * gap) / 2, y, r * 1.8, atoms[symbol][0]); ctx.globalAlpha = 1; ball(ctx, w / 2 + (side * gap) / 2, y, r, atoms[symbol][0], symbol); });
            const at = axes(ctx, [56, h * 0.42, w - 30, h - 64], { x: `${labels.distance}, pm`, y: 'E, kJ/mol', minX: r0 * 0.6, maxX: r0 * 3, minY: -d * 1.15, maxY: d * 0.6 });
            const from = r0 * (1 - Math.log(1 + Math.sqrt(1.6)) / 2.2);
            curve(ctx, at, energy, from, r0 * 3, colors.cyan, 3.5);
            const [mx, my] = at(r0, -d);
            line(ctx, [at(r0, 0), [mx, my]], 'rgba(95, 211, 141, .8)', 2, [5, 5]);
            text(ctx, `${r0} pm`, mx, my + 14, { size: 13, weight: 800, color: colors.green });
            const spot = Math.max(from, Math.min(r0 * 3, params.distance));
            circle(ctx, ...at(spot, energy(spot)), 9, colors.yellow, '#FFFFFF', 2);
        },
    };
};
