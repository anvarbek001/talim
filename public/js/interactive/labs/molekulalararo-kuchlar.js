/** Molekulalararo kuchlar: tortishuv qancha kuchli bo'lsa, qaynash harorati shuncha yuqori. [qaynash °C, molyar massa, turi]. */
const LIST = { ch4: ['CH₄', -161, 16, 0, '#7E8AB0'], cl2: ['Cl₂', -34, 71, 0, '#5FD38D'], hcl: ['HCl', -85, 36.5, 1, '#8FE0A8'], nh3: ['NH₃', -33, 17, 2, '#6C8BFF'], hf: ['HF', 20, 20, 2, '#A6E86A'], h2o: ['H₂O', 100, 18, 2, '#FF5F6B'] };
export default ({ params, labels, readout, info, optionLabel, format, ball, circle, line, bars, rect, text, colors }) => {
    let clock = 0;
    const spots = Array.from({ length: 30 }, (_, i) => ({ x: ((i * 0.7549) % 1), y: ((i * 0.5698) % 1), a: i * 2.1 }));
    const gas = () => params.temperature > LIST[params.substance][1];
    const refresh = () => { const [, boil, m, kind] = LIST[params.substance]; readout('force', labels.kinds[kind]); readout('boiling', `${format(boil, 0)} °C`); readout('molar', `${m} g/mol`); readout('state', gas() ? labels.gas : labels.liquid); info(optionLabel('substance'), labels.notes[kind]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; const v = gas() ? 0.4 : 0.08; spots.forEach((p) => { p.a += (Math.random() - 0.5) * dt * 7; p.x += Math.cos(p.a) * v * dt; p.y += Math.sin(p.a) * v * dt; if (p.x < 0 || p.x > 1) { p.a = Math.PI - p.a; p.x = Math.min(1, Math.max(0, p.x)); } if (p.y < 0 || p.y > 1) { p.a = -p.a; p.y = Math.min(1, Math.max(0, p.y)); } }); },
        draw(ctx, w, h) {
            const wide = w > 560;
            const box = wide ? [14, 18, w * 0.5, h - 86] : [12, 12, w - 24, h * 0.46];
            const [name, , , kind, tint] = LIST[params.substance];
            rect(ctx, ...box, 'rgba(130, 160, 240, .07)', { radius: 14, stroke: '#C9D3F5' });
            const at = (p) => { const deep = gas() ? 0 : 0.42; return [box[0] + 18 + p.x * (box[2] - 36), box[1] + 16 + (deep + p.y * (1 - deep)) * (box[3] - 32)]; };
            if (!gas()) spots.forEach((p, i) => spots.slice(i + 1).forEach((q) => { const [a, b] = [at(p), at(q)]; if (Math.hypot(a[0] - b[0], a[1] - b[1]) < 52) line(ctx, [a, b], ['rgba(150, 165, 215, .35)', 'rgba(255, 159, 85, .6)', 'rgba(255, 209, 92, .9)'][kind], [1, 2, 3][kind], [4, 4]); }));
            spots.forEach((p) => { const [x, y] = at(p); ball(ctx, x, y, 13, tint, ''); text(ctx, name, x, y, { size: 8.5, weight: 800, color: '#10142A' }); });
            const g = wide ? [w * 0.57, 46, w - 14, h - 84] : [20, h * 0.46 + 44, w - 14, h - 68];
            text(ctx, labels.chart, (g[0] + g[2]) / 2, g[1] - 22, { size: 12, color: colors.muted });
            bars(ctx, g, Object.entries(LIST).map(([id, [label, boil, , , color]]) => ({ label, value: boil + 200, color: id === params.substance ? colors.yellow : color, shown: `${boil}°`.replace('-', '−') })), 330);
            const level = g[3] - ((params.temperature + 200) / 330) * (g[3] - g[1]);
            line(ctx, [[g[0], level], [g[2], level]], colors.red, 2, [6, 5]);
            circle(ctx, g[0], level, 5 + Math.sin(clock * 4), colors.red);
        },
    };
};
