/** Atom-molekulyar ta'limot: zarrachalar harakati, agregat holatlar va diffuziya. */
export default ({ params, labels, readout, info, rect, circle, text, molecule, format, flame, colors }) => {
    const N = 48;
    let clock = 0;
    const cells = Array.from({ length: N }, (_, i) => ({ x: Math.random(), y: Math.random(), a: Math.random() * 6.28, dyed: false, home: [(i % 8) / 8 + 0.06, 1 - Math.floor(i / 8) / 11 - 0.05] }));
    const state = () => (params.temperature < 0 ? 0 : params.temperature < 100 ? 1 : 2);
    const refresh = () => {
        const s = state();
        readout('state', labels.states[s]);
        readout('speed', `${format(Math.sqrt((3 * 8.314 * (params.temperature + 273)) / 0.018), 0)} m/s`);
        info(labels.states[s], labels.notes[s]);
    };
    refresh();
    cells.forEach((cell) => { [cell.x, cell.y] = cell.home; });
    return {
        change: refresh,
        action() { cells.forEach((cell) => { cell.dyed = cell.x < 0.24; }); },
        step(dt) {
            clock += dt;
            const s = state();
            const hot = Math.sqrt((params.temperature + 273) / 293);
            cells.forEach((cell, i) => {
                if (s === 0) { cell.x += (cell.home[0] - cell.x) * dt * 3; cell.y += (cell.home[1] - cell.y) * dt * 3; return; }
                cell.a += (Math.random() - 0.5) * dt * (s === 1 ? 14 : 2);
                const v = (s === 1 ? 0.17 : 0.55) * hot;
                cell.x += Math.cos(cell.a) * v * dt;
                cell.y += Math.sin(cell.a) * v * dt;
                const top = s === 1 ? 0.42 : 0.02;
                if (cell.x < 0.03 || cell.x > 0.97) { cell.a = Math.PI - cell.a; cell.x = Math.min(0.97, Math.max(0.03, cell.x)); }
                if (cell.y > 0.96) { cell.a = -cell.a; cell.y = 0.96; }
                if (cell.y < top) { cell.a = Math.abs(cell.a % Math.PI); cell.y += dt * 0.8; if (s === 2) cell.y = Math.max(cell.y, 0.02); }
                if (s === 1) cells.forEach((other, j) => { if (j <= i) return; const [dx, dy] = [cell.x - other.x, (cell.y - other.y) * 0.7]; const d = Math.hypot(dx, dy); if (d < 0.085 && d > 0) { const push = ((0.085 - d) / d) * 0.25; cell.x += dx * push; cell.y += dy * push; other.x -= dx * push; other.y -= dy * push; } });
            });
        },
        draw(ctx, w, h) {
            const [x, y, bw, bh] = [w * 0.14, 22, w * 0.72, h - 112];
            rect(ctx, x, y, bw, bh, 'rgba(130, 160, 240, .07)', { radius: 14, stroke: '#C9D3F5', lineWidth: 3 });
            const r = Math.min(bw / 32, bh / 22);
            const shake = Math.sqrt(Math.max(5, params.temperature + 60)) * 0.12;
            cells.forEach((cell, i) => {
                const [px, py] = [x + 8 + cell.x * (bw - 16) + Math.sin(clock * 17 + i * 3) * shake, y + 8 + cell.y * (bh - 16) + Math.cos(clock * 15 + i * 5) * shake];
                if (cell.dyed) circle(ctx, px, py, r * 1.9, 'rgba(255, 95, 180, .5)');
                molecule(ctx, px, py, r, [['O', 0, 0], ['H', -0.95, 0.75], ['H', 0.95, 0.75]], { turn: state() ? cell.a : (i % 2) * 3.14, labels: r > 9 });
            });
            if (params.temperature > 20) [-1, 0, 1].forEach((k) => flame(ctx, w / 2 + k * 40, h - 40, 14 + params.temperature * 0.22, clock + k));
            text(ctx, `${format(params.temperature, 0)} °C`, w * 0.14, h - 58, { size: 18, align: 'left', weight: 800, color: params.temperature < 0 ? colors.cyan : colors.orange });
        },
    };
};
