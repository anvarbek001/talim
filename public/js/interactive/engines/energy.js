/** Reaksiyaning energiya yo'li: molekulalar to'siqdan oshib, mahsulotga aylanadi. data.reactions[kalit] = { heat, barrier, eased } (kJ/mol). */
export default ({ params, labels, data, readout, info, optionLabel, format, axes, line, circle, text, arrow, rect, colors }) => {
    let clock = 0;
    let walkers = Array.from({ length: 9 }, (_, i) => ({ t: -i * 0.35, power: 0.4 + ((i * 0.7549) % 1) * 0.9, back: false }));
    let passed = 0;
    const now = () => data.reactions[params.reaction];
    const barrier = () => (params.catalyst ? now().eased : now().barrier);
    const profile = (x) => { const { heat } = now(); const s = Math.min(1, Math.max(0, (x - 0.2) / 0.6)); const slope = heat * s * s * (3 - 2 * s); return slope + (barrier() - heat / 2) * Math.exp(-(((x - 0.5) / 0.13) ** 2)); };
    const refresh = () => {
        const { heat } = now();
        readout('heat', `${heat > 0 ? '+' : ''}${format(heat, 0)} kJ`);
        readout('kind', heat < 0 ? labels.exo : labels.endo);
        readout('barrier', `${format(barrier(), 0)} kJ/mol`);
        info(optionLabel('reaction'), labels.notes[params.reaction]);
    };
    refresh();
    return {
        change() { passed = 0; walkers.forEach((walker, i) => Object.assign(walker, { t: -i * 0.35, back: false })); refresh(); },
        step(dt) {
            clock += dt;
            walkers.forEach((walker) => {
                walker.t += dt * 0.3 * (walker.back ? -1 : 1);
                const limit = barrier() / Math.max(now().barrier, 1);
                if (!walker.back && walker.t > 0.4 && walker.t < 0.5 && walker.power < limit) walker.back = true;
                if (walker.t > 1) { passed++; Object.assign(walker, { t: 0, power: 0.4 + Math.random() * 0.9 }); }
                if (walker.back && walker.t < 0) Object.assign(walker, { t: 0, back: false, power: 0.4 + Math.random() * 0.9 });
            });
        },
        draw(ctx, w, h) {
            const { heat } = now();
            const top = Math.max(now().barrier, heat) * 1.25;
            const low = Math.min(0, heat) * 1.2 - top * 0.08;
            const at = axes(ctx, [40, 40, w - (w > 560 ? 120 : 60), h - 58], { x: labels.path, y: 'E, kJ/mol', minX: 0, maxX: 1, minY: low, maxY: top });
            const curve = Array.from({ length: 90 }, (_, i) => at(i / 89, profile(i / 89)));
            if (params.catalyst) { const [c, s] = [params.catalyst, now()]; const old = (x) => { const k = Math.min(1, Math.max(0, (x - 0.2) / 0.6)); return heat * k * k * (3 - 2 * k) + (s.barrier - heat / 2) * Math.exp(-(((x - 0.5) / 0.13) ** 2)); }; if (c) line(ctx, Array.from({ length: 90 }, (_, i) => at(i / 89, old(i / 89))), 'rgba(255, 107, 107, .55)', 2, [6, 6]); }
            line(ctx, curve, colors.cyan, 4);
            const [, y0] = at(0, 0);
            const [xe, y1] = at(0.97, heat);
            line(ctx, [at(0, 0), at(1, 0)], 'rgba(200, 210, 255, .3)', 1, [4, 5]);
            arrow(ctx, xe + 14, y0, xe + 14, y1, heat < 0 ? colors.red : colors.blue, 3.5);
            text(ctx, `ΔH = ${format(heat, 0)}`, w > 560 ? xe + 14 : xe - 8, (y0 + y1) / 2, { size: 13, align: w > 560 ? 'center' : 'right', weight: 800, color: heat < 0 ? colors.red : colors.blue });
            const [xb, yb] = at(0.5, profile(0.5));
            text(ctx, `Ea = ${format(barrier(), 0)}`, xb, yb - 16, { size: 13, weight: 800, color: colors.yellow });
            walkers.forEach((walker) => {
                if (walker.t < 0) return;
                const [x, y] = at(walker.t, profile(walker.t));
                const done = walker.t > 0.5;
                circle(ctx, x - 5, y - 10, 7, done ? colors.green : colors.orange);
                circle(ctx, x + 5, y - 10 - Math.abs(Math.sin(clock * 6 + walker.power * 9)) * 3, 7, done ? colors.green : colors.purple);
            });
            const warm = Math.min(1, passed / 14) * Math.sign(-heat);
            const [tx, ty, th] = [w - 26, 60, h * 0.42];
            rect(ctx, tx - 7, ty, 14, th, 'rgba(255, 255, 255, .1)', { radius: 7, stroke: '#C9D3F5' });
            const level = th * (0.5 + warm * 0.38);
            rect(ctx, tx - 3.5, ty + th - level, 7, level, warm >= 0 ? colors.red : colors.blue, { radius: 4 });
            circle(ctx, tx, ty + th + 6, 11, warm >= 0 ? colors.red : colors.blue);
            text(ctx, 't°', tx, ty - 12, { size: 13 });
        },
    };
};
