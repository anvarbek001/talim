/** Massalar ta'siri qonuni: tezlik konsentratsiyalar ko'paytmasiga bog'liq. */
export default ({ params, labels, readout, info, format, formula, swarm, circle, rect, axes, curve, text, colors }) => {
    let [clock, sparks] = [0, []];
    const [a, b] = [swarm(40), swarm(40)];
    const order = () => ({ ab: [1, 1], a2b: [2, 1], a2: [2, 0] })[params.kind];
    const v = (x = params.first) => { const [m, n] = order(); return x ** m * params.second ** n; };
    const refresh = () => {
        const [m, n] = order();
        readout('law', `v = k · [A]${m > 1 ? '²' : ''}${n ? ' · [B]' : ''}`);
        readout('rate', `${format(v())} · k`);
        readout('double', `${2 ** m} ${labels.times}`);
        info(labels.title, labels.notes[params.kind]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) {
            clock += dt; a.step(dt, 0.22); b.step(dt, 0.22);
            const [na, nb] = [Math.round(params.first * 9), order()[1] ? Math.round(params.second * 9) : 0];
            if (Math.random() < dt * Math.min(9, v() * 0.4)) { const p = a.items[Math.floor(Math.random() * na)] ?? b.items[nb]; if (p) sparks.push({ x: p.x, y: p.y, age: 0 }); }
            sparks.forEach((s) => { s.age += dt; }); sparks = sparks.filter((s) => s.age < 0.7);
        },
        draw(ctx, w, h) {
            const wide = w > 560;
            const box = wide ? [14, 20, w * 0.44, h - 88] : [12, 12, w - 24, h * 0.44];
            rect(ctx, ...box, 'rgba(130, 160, 240, .08)', { radius: 14, stroke: '#C9D3F5' });
            const area = [box[0] + 12, box[1] + 12, box[2] - 24, box[3] - 24];
            a.each(area, (_, x, y, i) => { if (i < params.first * 9) circle(ctx, x, y, 8, colors.orange); });
            if (order()[1]) b.each(area, (_, x, y, i) => { if (i < params.second * 9) circle(ctx, x, y, 8, colors.blue); });
            sparks.forEach((s) => circle(ctx, area[0] + s.x * area[2], area[1] + s.y * area[3], 10 + s.age * 40, null, `rgba(255, 209, 92, ${1 - s.age / 0.7})`, 3));
            const at = axes(ctx, wide ? [w * 0.54, 48, w - 22, h - 92] : [46, h * 0.44 + 46, w - 22, h - 72], { x: '[A], mol/L', y: 'v', minX: 0, maxX: 4, minY: 0, maxY: Math.max(4, v(4) * 1.05) });
            curve(ctx, at, v, 0, 4, colors.green, 3.5);
            const [x, y] = at(params.first, v());
            circle(ctx, x, y, 8 + Math.sin(clock * 5), colors.yellow, '#FFFFFF', 2);
            text(ctx, formula(params.kind === 'ab' ? 'A + B → C' : params.kind === 'a2b' ? '2A + B → C' : '2A → C'), box[0] + box[2] / 2, wide ? h - 44 : box[1] + box[3] + 17, { size: wide ? 19 : 14, weight: 800, color: colors.yellow });
        },
    };
};
