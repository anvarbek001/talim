/** Metall bog'lanish (erkin elektronlar) va suv molekulalari orasidagi vodorod bog'lanish. */
export default ({ params, labels, readout, info, optionLabel, format, ball, circle, line, molecule, text, arrow, rect, colors }) => {
    let clock = 0;
    const electrons = Array.from({ length: 34 }, () => ({ x: Math.random(), y: Math.random(), a: Math.random() * 6.28 }));
    const waters = Array.from({ length: 16 }, (_, i) => ({ x: (i % 4) + 0.5, y: Math.floor(i / 4) + 0.5, a: i * 1.9 }));
    const links = () => Math.max(0, Math.round(100 - (params.temperature + 20) * 0.72));
    const refresh = () => {
        const metal = params.kind === 'metal';
        readout('between', metal ? labels.metalParts : labels.waterParts);
        readout('strength', metal ? '100–800 kJ/mol' : '10–40 kJ/mol');
        readout('state', metal ? (params.current ? labels.flow : labels.free) : `${links()}%`);
        info(optionLabel('kind'), labels.notes[params.kind]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) {
            clock += dt;
            electrons.forEach((e) => { e.a += (Math.random() - 0.5) * dt * 14; e.x = (e.x + (Math.cos(e.a) * 0.16 + (params.current ? 0.24 : 0)) * dt + 1) % 1; e.y = Math.min(0.98, Math.max(0.02, e.y + Math.sin(e.a) * 0.16 * dt)); });
            waters.forEach((p) => { p.a += Math.sin(clock * 0.7 + p.x * 3 + p.y) * dt * (0.2 + (params.temperature + 20) * 0.018); });
        },
        draw(ctx, w, h) {
            const [l, t, bw, bh] = [w * 0.08, 34, w * 0.84, h - 118];
            if (params.kind === 'metal') {
                rect(ctx, l, t, bw, bh, 'rgba(90, 169, 255, .1)', { radius: 14 });
                const [cols, rows] = [w > 560 ? 9 : 6, 5];
                const r = Math.min(bw / cols, bh / rows) * 0.3;
                for (let row = 0; row < rows; row++) for (let c = 0; c < cols; c++) ball(ctx, l + (bw * (c + 0.5)) / cols + Math.sin(clock * 9 + c * 3 + row) * 1.2, t + (bh * (row + 0.5)) / rows + Math.cos(clock * 8 + row * 4 + c) * 1.2, r, '#D88A54', 'Cu²⁺');
                electrons.forEach((e) => circle(ctx, l + e.x * bw, t + e.y * bh, 5, colors.cyan, '#FFFFFF', 1));
                if (params.current) { text(ctx, '−', l - 16, h * 0.42, { size: 30, weight: 800, color: colors.blue }); text(ctx, '+', l + bw + 16, h * 0.42, { size: 30, weight: 800, color: colors.red }); arrow(ctx, w * 0.36, h - 58, w * 0.6, h - 58, colors.cyan, 4); }
                return;
            }
            const cell = Math.min(bw / 4, bh / 4);
            const r = cell * 0.18;
            const shake = (params.temperature + 20) * 0.05;
            const at = (p, i) => [w / 2 + (p.x - 2) * cell * 1.2 + (Math.floor(p.y) % 2 ? cell * 0.3 : -cell * 0.3) + Math.sin(clock * 3 + i * 2) * shake, t + bh / 2 + (p.y - 2) * cell + Math.cos(clock * 2.6 + i * 3) * shake];
            waters.forEach((p, i) => waters.forEach((q, j) => { if (j <= i) return; const [a, b] = [at(p, i), at(q, j)]; if (Math.hypot(a[0] - b[0], a[1] - b[1]) < cell * 1.36 && ((i * 37 + j * 13 + Math.floor(clock * 0.8 + i)) % 100) < links()) line(ctx, [a, b], colors.yellow, 2.5, [4, 5]); }));
            waters.forEach((p, i) => molecule(ctx, ...at(p, i), r, [['O', 0, 0], ['H', -0.95, 0.75], ['H', 0.95, 0.75]], { turn: p.a }));
            text(ctx, `${format(params.temperature, 0)} °C`, w * 0.1, h - 60, { size: 18, align: 'left', weight: 800, color: colors.orange });
        },
    };
};
