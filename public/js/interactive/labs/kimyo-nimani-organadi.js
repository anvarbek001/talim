/** Kimyo nimani o'rganadi: jismdan moddaga, moddadan zarrachaga va atomga yaqinlashish. */
export default ({ params, labels, set, readout, info, atoms, ball, circle, line, rect, text, molecule, beaker, shape, colors }) => {
    let clock = 0;
    const GRAIN = {
        water: (ctx, x, y, r, i) => molecule(ctx, x, y, r * 0.55, [['O', 0, 0], ['H', -0.95, 0.75], ['H', 0.95, 0.75]], { turn: i * 1.7 + Math.sin(clock + i) * 0.3 }),
        nail: (ctx, x, y, r) => ball(ctx, x, y, r * 0.95, atoms.Fe[0], 'Fe'),
        salt: (ctx, x, y, r, i, odd) => ball(ctx, x, y, r * (odd ? 0.98 : 0.72), odd ? atoms.Cl[0] : atoms.Na[0], odd ? 'Cl⁻' : 'Na⁺'),
    };
    const NUCLEUS = { water: ['O', 8, [2, 6]], nail: ['Fe', 26, [2, 8, 14, 2]], salt: ['Na', 11, [2, 8, 1]] };
    const body = {
        water(ctx, x, y, s) { const top = beaker(ctx, x - s * 0.42, y - s * 0.6, s * 0.84, s * 1.2, 0.72, 'rgba(90, 169, 255, .55)'); line(ctx, [[x - s * 0.3, top + 3 + Math.sin(clock * 2) * 2], [x + s * 0.25, top + 3]], 'rgba(255, 255, 255, .6)', 2); },
        nail(ctx, x, y, s) { ctx.save(); ctx.translate(x, y); ctx.rotate(0.5); rect(ctx, -s * 0.06, -s * 0.6, s * 0.12, s * 1.15, '#AEB6C8'); rect(ctx, -s * 0.2, -s * 0.68, s * 0.4, s * 0.09, '#C9D0DF', { radius: 4 }); shape(ctx, [[-s * 0.06, s * 0.55], [s * 0.06, s * 0.55], [0, s * 0.75]], '#AEB6C8'); rect(ctx, -s * 0.04, -s * 0.55, s * 0.025, s * 1.05, 'rgba(255, 255, 255, .6)'); ctx.restore(); },
        salt(ctx, x, y, s) { for (let i = 0; i < 140; i++) { const a = ((i * 0.7549) % 1) * 2 - 1; const b = ((i * 0.5698) % 1) * (1 - Math.abs(a)); rect(ctx, x + a * s * 0.8, y + s * 0.4 - b * s * 0.8, 9, 9, i % 3 ? '#E9EEFB' : '#FFFFFF', { radius: 2 }); } },
    };
    const refresh = () => {
        const level = Math.min(2, Math.floor(params.zoom / 34));
        readout('level', labels.levels[level]);
        readout('scale', ['10 cm', '0.000000001 m', '0.0000000001 m'][level]);
        info(labels.levels[level], labels.notes[params.object][level]);
    };
    refresh();
    let way = 1;
    return {
        change(id) { if (id === 'zoom') set('auto', false); refresh(); },
        step(dt) {
            clock += dt;
            if (!params.auto) return;
            const slow = Math.abs((params.zoom % 34) - 17) < 6 ? 5 : 16;
            set('zoom', params.zoom + dt * slow * way);
            if (params.zoom >= 100) way = -1;
            if (params.zoom <= 0) way = 1;
            refresh();
        },
        draw(ctx, w, h) {
            const [x, y, z] = [w / 2, h * 0.46, params.zoom / 34];
            const show = (level) => Math.max(0, Math.min(1, 1.5 - Math.abs(z - level - 0.45) * 2.4));
            const lens = Math.min(w, h) * 0.38;
            if (show(0)) { ctx.globalAlpha = show(0); body[params.object](ctx, x, y, lens * (0.8 + z * 0.9)); }
            if (show(1)) {
                ctx.save();
                ctx.globalAlpha = show(1);
                circle(ctx, x, y, lens, 'rgba(127, 227, 255, .08)', '#C9D3F5', 5);
                ctx.beginPath(); ctx.arc(x, y, lens - 3, 0, 7); ctx.clip();
                const r = lens * (0.11 + (z - 1) * 0.06);
                for (let row = -6; row <= 6; row++) for (let c = -6; c <= 6; c++) { const wet = params.object === 'water'; GRAIN[params.object](ctx, x + c * r * 2 + (wet ? Math.sin(clock * 1.4 + row * 3 + c) * r * 0.4 : Math.sin(clock * 9 + c + row) * r * 0.05), y + row * r * 2 + (wet ? Math.cos(clock * 1.2 + c * 2) * r * 0.4 : 0), r, row * 7 + c, (row + c) % 2 !== 0); }
                ctx.restore();
            }
            if (show(2)) {
                ctx.globalAlpha = show(2);
                const [symbol, charge, shells] = NUCLEUS[params.object];
                ball(ctx, x, y, lens * 0.17, colors.red, `+${charge}`);
                shells.forEach((n, s) => { const orbit = lens * (0.34 + (s * 0.66) / Math.max(2, shells.length - 1) * 0.95); circle(ctx, x, y, orbit, null, 'rgba(160, 180, 240, .4)', 1.3); for (let i = 0; i < n; i++) { const a = (i / n) * 6.283 + clock * (1 - s * 0.2); circle(ctx, x + Math.cos(a) * orbit, y + Math.sin(a) * orbit, 4.5, colors.cyan); } });
                text(ctx, symbol, x - lens, y - lens * 0.85, { size: 30, weight: 800, color: colors.yellow });
            }
            ctx.globalAlpha = 1;
            text(ctx, labels.levels.map((name, i) => (i === Math.min(2, Math.floor(z)) ? `● ${name}` : name)).join('  →  '), w / 2, h - 24, { size: w > 560 ? 14 : 10.5, color: colors.muted });
        },
    };
};
