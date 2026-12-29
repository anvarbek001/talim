/** Kimyoviy element belgisi: lotincha nomining harflaridan qanday olingan. */
export default ({ params, labels, data, readout, info, rect, text, circle, atoms, ball, line, colors }) => {
    let clock = 0;
    const refresh = () => {
        clock = 0;
        const [latin, z, mass] = data.elements[params.element];
        readout('latin', latin);
        readout('number', String(z));
        readout('mass', String(mass));
        info(`${labels.names[params.element]} — ${params.element}`, labels.notes[params.element]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const [latin, z, mass] = data.elements[params.element];
            const picked = [...params.element].reduce((list, letter) => [...list, latin.toLowerCase().indexOf(letter.toLowerCase(), (list.at(-1) ?? -1) + 1)], []);
            const size = Math.min(46, (w - 60) / latin.length / 0.78);
            const [tile, tx, ty] = [Math.min(h * 0.44, w * 0.4), w / 2, h * 0.6];
            const color = atoms[params.element]?.[0] ?? '#FFD15C';
            const go = Math.min(1, Math.max(0, (clock - 1.1) * 0.9));
            const ease = go * go * (3 - 2 * go);
            rect(ctx, tx - tile / 2, ty - tile / 2, tile, tile, 'rgba(255, 255, 255, .06)', { radius: 18, stroke: color, lineWidth: 4 });
            text(ctx, String(z), tx - tile / 2 + 14, ty - tile / 2 + 22, { size: 19, align: 'left', color: colors.muted });
            text(ctx, labels.names[params.element], tx, ty + tile * 0.31, { size: Math.min(17, tile / 9) });
            text(ctx, String(mass), tx, ty + tile * 0.42, { size: 14, color: colors.muted });
            [...latin].forEach((letter, i) => {
                const x = w / 2 + (i - (latin.length - 1) / 2) * size * 0.8;
                const k = picked.indexOf(i);
                text(ctx, letter, x, 46, { size, weight: 800, color: k >= 0 ? colors.yellow : 'rgba(142, 153, 199, .75)' });
                if (k >= 0) { const goal = tx + (k - (picked.length - 1) / 2) * tile * 0.34; text(ctx, k ? letter : letter.toUpperCase(), x + (goal - x) * ease, 46 + (ty - 46) * ease, { size: size + (tile * 0.46 - size) * ease, weight: 800, color: colors.yellow }); }
            });
            for (let i = 0; i < Math.min(z, 20); i++) { const a = (i / Math.min(z, 20)) * 6.283 + clock * 0.6; circle(ctx, tx + Math.cos(a) * tile * 0.82, ty + Math.sin(a) * tile * 0.6, 4, colors.cyan); }
            line(ctx, [[tx - tile * 0.8, ty], [tx - tile * 0.62, ty]], 'rgba(127, 227, 255, 0)', 1);
            if (w > 620) ball(ctx, w * 0.12, h * 0.6, 34 + Math.sin(clock * 2) * 2, color, params.element);
        },
    };
};
