/** Atmosfera qatlamlari: harorat va bosim (standart atmosfera asosida), 0–120 km. */
export default function atmosphere({ params, labels, readout, format, set, info, colors, line, circle, text }) {
    const TOP = 120;
    const BORDERS = [0, 11, 50, 85, TOP];
    const PROFILE = [[0, 15], [11, -56.5], [20, -56.5], [32, -44.5], [47, -2.5], [51, -2.5], [71, -58.5], [86, -86.3], [91, -86], [100, -78], [110, -33], [120, 87]];
    /* Bosim, Pa: 86 km gacha gidrostatik formula, undan yuqorida logarifmik interpolyatsiya. */
    const HIGH = [[86, 0.3734], [100, 0.032], [120, 0.0025]];
    let clock = 0;

    const between = (table, h) => { const i = Math.max(1, table.findIndex(([x]) => x >= h)); const [[x0, y0], [x1, y1]] = [table[i - 1], table[i]]; return y0 + ((y1 - y0) * (h - x0)) / (x1 - x0); };
    const temperature = (h) => between(PROFILE, h);
    function pressure(h) {
        if (h >= 86) return Math.exp(between(HIGH.map(([x, p]) => [x, Math.log(p)]), h));
        const geopotential = (6356.766 * h) / (6356.766 + h);
        const layers = [[0, 288.15, -6.5], [11, 216.65, 0], [20, 216.65, 1], [32, 228.65, 2.8], [47, 270.65, 0], [51, 270.65, -2.8], [71, 214.65, -2]];
        let p = 101325;
        for (let i = 0; i < layers.length; i++) {
            const [base, t0, lapse] = layers[i];
            const end = Math.min(geopotential, layers[i + 1]?.[0] ?? 85);
            if (end <= base) break;
            const dh = end - base;
            p *= lapse ? (t0 / (t0 + lapse * dh)) ** (34.1632 / lapse) : Math.exp((-34.1632 * dh) / t0);
        }
        return p;
    }
    const layerOf = (h) => (h < 11 ? 0 : h < 50 ? 1 : h < 85 ? 2 : 3);
    const digits = (value) => Number(value.toPrecision(3));
    function describe() {
        const h = params.height;
        const p = pressure(h);
        const share = (p / 101325) * 100;
        const [name, explanation] = labels.layers[layerOf(h)];
        readout('layer', name);
        readout('temperature', `${format(temperature(h), 0)} °C`);
        readout('pressure', p >= 1000 ? `${format(p / 1000, 1)} kPa` : p >= 1 ? `${format(digits(p), 1)} Pa` : `${format(digits(p), 4)} Pa`);
        readout('share', share >= 0.1 ? `${format(share, 1)}%` : share >= 0.0001 ? `${format(share, 4)}%` : '< 0.0001%');
        info(name, explanation);
    }
    describe();
    let stored = 0;
    const span = (height) => [14, height - 58];

    return {
        change(id) { if (id === 'height') set('move', false); if (id === 'move' && params.move && params.height >= TOP) set('height', 0); describe(); },
        step(dt) {
            clock += dt;
            if (!params.move) return;
            stored += dt * 7;
            if (stored < 0.5) return;
            stored -= 0.5;
            if (params.height >= TOP) { set('move', false); return; }
            set('height', params.height + 0.5);
            describe();
        },
        drag(x, y, width, height) {
            const [top, bottom] = span(height);
            set('move', false);
            set('height', Math.round(((bottom - y) / (bottom - top)) * TOP * 2) / 2);
            describe();
        },
        draw(ctx, width, height) {
            const [top, bottom] = span(height);
            const at = (h) => bottom - (h / TOP) * (bottom - top);
            const sky = ctx.createLinearGradient(0, bottom, 0, 0);
            [[0, '#5BA8E8'], [0.1, '#3B7FC9'], [0.42, '#1E3F86'], [0.7, '#141F52'], [1, '#0B0F2A']].forEach(([stop, color]) => sky.addColorStop(stop, color));
            ctx.fillStyle = sky;
            ctx.fillRect(0, 0, width, bottom);
            ctx.fillStyle = '#3E6B45';
            ctx.fillRect(0, bottom, width, height - bottom);
            for (let i = 0; i < 40; i++) circle(ctx, ((i * 0.618) % 1) * width, ((i * 0.377) % 1) * at(58), 1, `rgba(255, 255, 255, ${0.35 + 0.3 * Math.sin(clock * 2 + i)})`);

            const plotLeft = width * 0.66;
            const size = width < 520 ? 11 : 13;
            BORDERS.slice(1, 4).forEach((h) => line(ctx, [[34, at(h)], [width, at(h)]], 'rgba(255, 255, 255, .35)', 1, [6, 5]));
            [0, 20, 40, 60, 80, 100, 120].forEach((h) => text(ctx, String(h), 28, at(h), { align: 'right', size: 11, color: colors.muted }));
            labels.layers.forEach(([name], i) => {
                const active = layerOf(params.height) === i;
                text(ctx, name, 40, at(BORDERS[i + 1]) + 11, { align: 'left', size, weight: active ? 800 : 600, color: active ? colors.yellow : colors.text });
            });

            ctx.fillStyle = 'rgba(170, 120, 255, .16)';
            ctx.fillRect(34, at(30), plotLeft - 44, at(20) - at(30));
            text(ctx, labels.ozone, 40, at(25), { align: 'left', size: size - 1, color: colors.purple });
            for (let i = 0; i < 5; i++) {
                const x = width * (0.28 + i * 0.06);
                line(ctx, [[x, at(113)], [x + Math.sin(clock + i) * 9, at(101)]], `rgba(95, 230, 160, ${0.25 + 0.15 * Math.sin(clock * 1.5 + i)})`, 9);
            }
            text(ctx, labels.aurora, width * 0.4, at(105), { size: size - 1, color: colors.green });
            const fall = (clock * 0.55) % 1.6;
            if (fall < 1) line(ctx, [[width * (0.32 + fall * 0.14), at(82 - fall * 20)], [width * (0.28 + fall * 0.14), at(88 - fall * 20)]], `rgba(255, 200, 110, ${1 - fall})`, 3);
            text(ctx, labels.meteor, width * 0.4, at(70), { size: size - 1, color: colors.orange });
            line(ctx, [[34, at(100)], [plotLeft - 8, at(100)]], colors.red, 1.2, [3, 4]);
            text(ctx, labels.karman, 40, at(100) + 11, { align: 'left', size: size - 2, color: colors.red });

            /* Tog'lar haqiqiy balandlikda: butun atmosferaga nisbatan juda past. */
            [[0.45, 4.643], [0.58, 8.849]].forEach(([x, h]) => { ctx.beginPath(); ctx.moveTo(width * x - 13, bottom); ctx.lineTo(width * x, at(h)); ctx.lineTo(width * x + 13, bottom); ctx.fillStyle = '#C9D2E8'; ctx.fill(); });
            text(ctx, labels.peak, 10, bottom + 14, { align: 'left', size: size - 1 });
            text(ctx, labels.everest, 10, bottom + 32, { align: 'left', size: size - 1 });
            const plane = width * (0.2 + 0.1 * Math.sin(clock * 0.3));
            line(ctx, [[plane - 8, at(10)], [plane + 8, at(10)]], '#fff', 3);
            line(ctx, [[plane - 3, at(10) - 5], [plane + 2, at(10)], [plane - 3, at(10) + 5]], '#fff', 2);

            const px = (t) => plotLeft + ((t + 100) / 200) * (width - 18 - plotLeft);
            line(ctx, [[px(0), top], [px(0), bottom]], colors.grid, 1.5);
            [-80, 0, 80].forEach((t) => text(ctx, format(t), px(t), bottom + 12, { size: 10, color: colors.muted }));
            line(ctx, PROFILE.map(([h, t]) => [px(t), at(h)]), colors.red, 3);
            text(ctx, `${labels.temperature}, °C`, width - 8, at(77), { align: 'right', size: size - 1, color: colors.red });
            const y = at(params.height);
            line(ctx, [[34, y], [width, y]], 'rgba(255, 209, 92, .7)', 1.2);
            circle(ctx, px(temperature(params.height)), y, 6, colors.yellow, '#fff', 2);
            const x = plotLeft - 22;
            circle(ctx, x, y - 8, 9, colors.yellow, '#fff', 1.5);
            ctx.fillStyle = '#fff';
            ctx.fillRect(x - 4, y + 2, 8, 6);
            text(ctx, `${format(params.height, 1)} km`, x, Math.max(10, y - 25), { size: 12, weight: 800, color: colors.yellow });
        },
    };
}
