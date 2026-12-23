/** Eritma: eruvchanlik, to'yingan eritma va massa ulushi. */
export default function solutions({ params, labels, readout, format, colors, line, circle, text, rect, beaker, axes, curve, swarm }) {
    /* 100 g suvdagi eruvchanlik, g: jadval qiymatlarini silliqlaydigan sodda formulalar. */
    const SOLUBLE = { nacl: (t) => 35.6 + 0.012 * t + 0.00025 * t * t, kno3: (t) => 13.3 + 0.62 * t + 0.0172 * t * t, sugar: (t) => 179 + 0.35 * t + 0.0272 * t * t };
    const MAX = { nacl: 60, kno3: 250, sugar: 500 };
    const ions = swarm(70);
    const pile = Array.from({ length: 70 }, () => [Math.random(), Math.random()]);
    let shown = 0;
    function solve() {
        const limit = (SOLUBLE[params.solute](params.temperature) * params.water) / 100;
        const dissolved = Math.min(params.mass, limit);
        return { limit, dissolved, rest: params.mass - dissolved, share: dissolved / (dissolved + params.water) };
    }
    function describe() {
        const { limit, dissolved, rest, share } = solve();
        readout('share', `${format(share * 100, 1)}%`);
        readout('solution', `${format(dissolved + params.water, 0)} g`);
        readout('solubility', `${format(limit, 0)} g`);
        readout('state', rest > 0.5 ? `${labels.saturated}, ${labels.rest} ${format(rest, 0)} g` : labels.unsaturated);
    }
    describe();
    return {
        change: describe,
        step(dt) { ions.step(dt, 0.08 + params.temperature * 0.002); const goal = solve(); shown += (goal.share - shown) * Math.min(1, dt * 2); },
        draw(ctx, width, height) {
            const { rest, limit } = solve();
            const wide = width > 560;
            const [w, h] = wide ? [width * 0.36, height * 0.66] : [width * 0.5, height * 0.4];
            const [x, y] = wide ? [width * 0.06, height * 0.12] : [width * 0.25, 14];
            const level = 0.2 + (params.water / 300) * 0.65;
            const surface = beaker(ctx, x, y, w, h, level, `rgba(90, 169, 255, ${0.3 + shown * 0.35})`);
            const bottom = y + h;
            const count = Math.round(70 * Math.min(1, shown * 1.45));
            const color = { nacl: '#FFFFFF', kno3: colors.purple, sugar: colors.yellow }[params.solute];
            ions.each([x + 8, surface + 8, w - 16, bottom - surface - 20], (item, px, py, i) => { if (i < count) circle(ctx, px, py, 3.6, color); });
            const grains = Math.min(70, Math.ceil(rest / 2));
            pile.slice(0, grains).forEach(([a, b]) => rect(ctx, x + w * 0.5 + (a - 0.5) * w * 0.8 * (1 - b * 0.55), bottom - 7 - b * Math.min(34, 6 + grains * 0.45), 5.5, 5.5, color));
            const area = wide ? [width * 0.55, 46, width - 26, height - 96] : [48, height * 0.55, width - 24, height - 78];
            const top = MAX[params.solute];
            const at = axes(ctx, area, { x: `${labels.temperature}, °C`, y: `${labels.per100}, g`, maxX: 100, maxY: top });
            [0.5, 1].forEach((k) => text(ctx, `${top * k}`, area[0] - 5, at(0, top * k)[1], { align: 'right', size: 10.5, color: colors.muted }));
            text(ctx, '50', at(50, 0)[0], area[3] + 12, { size: 10.5, color: colors.muted });
            curve(ctx, at, SOLUBLE[params.solute], 0, 100, colors.cyan, 3);
            const now = (params.mass * 100) / params.water;
            const point = at(params.temperature, Math.min(top, now));
            line(ctx, [at(params.temperature, 0), at(params.temperature, Math.min(top, (limit * 100) / params.water))], 'rgba(255, 209, 92, .5)', 1.5, [4, 5]);
            circle(ctx, ...point, 7, rest > 0.5 ? colors.red : colors.green, '#fff', 2);
        },
    };
}
