/** Molyar massa: massadan mollar soniga va zarrachalar soniga o'tish. */
const M = { h2o: 18, nacl: 58.5, fe: 56, co2: 44, h2so4: 98, sugar: 342 };
export default ({ params, labels, readout, info, optionLabel, format, rect, line, circle, text, colors }) => {
    let [clock, shown] = [0, 0];
    const refresh = () => {
        const m = M[params.substance];
        const n = params.mass / m;
        readout('molar', `${m} g/mol`);
        readout('moles', `${format(n)} mol`);
        readout('number', `${format(n * 6.02)} · 10²³`);
        info(optionLabel('substance'), `n = m / M = ${format(params.mass, 0)} / ${m} = ${format(n)} mol. ${labels.note}`);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; shown += (params.mass / M[params.substance] - shown) * Math.min(1, dt * 3); },
        draw(ctx, w, h) {
            const m = M[params.substance];
            const [x, base] = [w * 0.24, h * 0.7];
            const pile = Math.sqrt(params.mass / 500);
            const spread = Math.min(w * 0.17, h * 0.3);
            for (let i = 0; i < 40 + pile * 160; i++) { const a = ((i * 0.7549) % 1) * 2 - 1; circle(ctx, x + a * spread * (0.35 + pile * 0.65), base - 4 - ((i * 0.5698) % 1) * (1 - Math.abs(a)) * spread * 1.1 * pile, 4, { h2o: '#5AA9FF', nacl: '#F1F4FF', fe: '#8E97AB', co2: '#C9D9F2', h2so4: '#E9E3B8', sugar: '#FFF6E5' }[params.substance]); }
            rect(ctx, x - spread * 1.2, base, spread * 2.4, 10, '#AEB8D6', { radius: 5 });
            rect(ctx, x - spread, base + 10, spread * 2, h * 0.14, '#33406F', { radius: 10 });
            text(ctx, `${format(params.mass, 0)} g`, x, base + 10 + h * 0.07, { size: Math.min(26, h * 0.06), weight: 800, color: colors.green });
            const [left, right] = [w * 0.5, w - 20];
            const cols = 5;
            const cell = Math.min((right - left) / cols, (h - 130) / 4);
            const total = Math.max(1, Math.min(20, Math.ceil(shown)));
            text(ctx, `1 mol = ${m} g`, (left + right) / 2, 28, { size: 16, weight: 800, color: colors.yellow });
            for (let i = 0; i < total; i++) {
                const [cx, cy] = [left + (i % cols) * cell, 50 + Math.floor(i / cols) * cell];
                const full = Math.min(1, Math.max(0, shown - i));
                rect(ctx, cx + 4, cy + 4, cell - 8, cell - 8, 'rgba(255, 255, 255, .06)', { radius: 9, stroke: '#7F8AB0' });
                rect(ctx, cx + 6, cy + 6 + (cell - 12) * (1 - full), cell - 12, (cell - 12) * full, colors.blue, { radius: 7 });
                if (full > 0.99) text(ctx, '1', cx + cell / 2, cy + cell / 2 + Math.sin(clock * 2 + i) * 1.5, { size: cell * 0.36, weight: 800 });
            }
            if (shown > 20) text(ctx, `+ ${format(shown - 20, 1)}`, (left + right) / 2, 66 + cell * 4, { size: 15 });
            text(ctx, `n = ${format(shown)} mol`, (left + right) / 2 - 30, h - 34, { size: 19, weight: 800 });
            line(ctx, [[x + spread * 1.3, h * 0.4], [left - 12, h * 0.4]], 'rgba(255, 209, 92, .6)', 3, [6, 6]);
        },
    };
};
