/** Fizik va kimyoviy hodisalar: tepada ko'rinishi, pastda molekulalar bilan nima bo'layotgani. */
export default function changes({ params, labels, readout, set, colors, line, circle, text, rect, beaker, flame, molecule, ball }) {
    let clock = 0;
    const spots = Array.from({ length: 12 }, (_, i) => [(i % 4) / 3, Math.floor(i / 4) / 2, Math.random() * 6]);
    const WATER = [['O', 0, 0], ['H', -0.85, 0.7], ['H', 0.85, 0.7]];
    const describe = () => { const [kind, before, after, sign] = labels[params.event]; readout('kind', kind); readout('before', before); readout('after', after); readout('sign', sign); };
    describe();
    const mix = (a, b, k) => a + (b - a) * k;

    const views = {
        ice: {
            top(ctx, x, y, s, p) {
                beaker(ctx, x - s * 0.4, y - s * 0.3, s * 0.8, s * 0.7, 0.08 + p * 0.4, 'rgba(90, 169, 255, .55)');
                const side = s * 0.34 * (1 - p);
                rect(ctx, x - side / 2, y + s * (0.32 - p * 0.3) - side, side, side, 'rgba(214, 240, 255, .8)', { radius: 6, stroke: '#fff' });
            },
            bottom(ctx, box, p) { spots.forEach(([a, b, t]) => molecule(ctx, box.x + box.w * mix(0.2 + a * 0.6, 0.06 + ((a * 0.9 + Math.sin(clock * 0.7 + t) * 0.12 + 1) % 1) * 0.9, p), box.y + box.h * mix(0.2 + b * 0.6, 0.15 + ((b * 0.8 + Math.cos(clock * 0.6 + t) * 0.12 + 1) % 1) * 0.75, p), box.r, WATER, { turn: p * (t + clock) })); },
        },
        sugar: {
            top(ctx, x, y, s, p) {
                beaker(ctx, x - s * 0.4, y - s * 0.3, s * 0.8, s * 0.7, 0.75, `rgba(120, 185, 255, ${0.4 + p * 0.08})`);
                const side = s * 0.2 * (1 - p);
                rect(ctx, x - side / 2, y + s * 0.38 - side, side, side, '#fff', { radius: 3 });
                spots.forEach(([a, b, t]) => { if (p > 0 && p < 1) circle(ctx, x + (a - 0.5) * s * 0.6 * p, y + s * 0.36 - b * s * 0.4 * p + Math.sin(clock + t) * 3, 2, 'rgba(255, 255, 255, .7)'); });
            },
            bottom(ctx, box, p) { spots.forEach(([a, b, t], i) => { const sugar = i % 4 === 1; const [cx, cy] = sugar ? [0.44 + b * 0.14, 0.5 + (b - 0.5) * 0.4] : [0.08 + a * 0.84, 0.18 + b * 0.64]; const [ex, ey] = [0.08 + a * 0.84, 0.18 + b * 0.64]; const [px, py] = [box.x + box.w * mix(cx, ex, p) + Math.sin(clock + t) * 4, box.y + box.h * mix(cy, ey, p)]; if (sugar) ball(ctx, px, py, box.r * 1.6, '#FFFFFF', labels.sugarShort); else molecule(ctx, px, py, box.r * 0.8, WATER, { turn: t }); }); },
        },
        paper: {
            top(ctx, x, y, s, p) {
                const high = s * 0.62 * (1 - p * 0.92);
                rect(ctx, x - s * 0.22, y + s * 0.36 - high, s * 0.44, high, '#F4F6FF', { radius: 2 });
                for (let i = 1; i < 6; i++) if (high > i * s * 0.1) line(ctx, [[x - s * 0.16, y + s * 0.36 - i * s * 0.1], [x + s * 0.16, y + s * 0.36 - i * s * 0.1]], '#9AA5CE', 1.5);
                if (p > 0 && p < 1) [-0.14, 0, 0.14].forEach((d) => flame(ctx, x + s * d, y + s * 0.4 - high, s * 0.3, clock));
                spots.forEach(([a, , t]) => { if (p > 0.1) rect(ctx, x + (a - 0.5) * s * 0.5 * p + Math.sin(t) * 6, y + s * 0.37, 9, 4, '#4A5170'); });
            },
            bottom: null,
        },
        rust: {
            top(ctx, x, y, s, p) {
                const shade = (a, b) => Math.round(mix(a, b, p));
                const color = `rgb(${shade(178, 176)}, ${shade(190, 92)}, ${shade(214, 42)})`;
                rect(ctx, x - s * 0.05, y - s * 0.26, s * 0.1, s * 0.6, color);
                rect(ctx, x - s * 0.14, y - s * 0.33, s * 0.28, s * 0.09, color, { radius: 3 });
                spots.forEach(([a, b, t]) => { if (p * 6 > t) circle(ctx, x + (a - 0.5) * s * 0.1, y + (b - 0.45) * s * 0.55, 4 + p * 3, '#8C4320'); });
            },
            bottom: null,
        },
        candle: {
            top(ctx, x, y, s, p) {
                const high = s * (0.5 - p * 0.36);
                rect(ctx, x - s * 0.09, y + s * 0.38 - high, s * 0.18, high, '#F1E6CF', { radius: 4 });
                line(ctx, [[x, y + s * 0.38 - high], [x, y + s * 0.33 - high]], '#4A5170', 3);
                flame(ctx, x, y + s * 0.36 - high, s * 0.3, clock);
            },
            bottom: null,
        },
    };
    /* Kimyoviy hodisalarda: oldingi molekulalar parchalanib, yangilari yig'iladi. */
    const MOLECULES = {
        O2: [['O', -0.7, 0], ['O', 0.7, 0]], CO2: [['O', -1.5, 0], ['C', 0, 0], ['O', 1.5, 0]], H2O: WATER,
        CHO: [['C', -1.6, 0], ['C', 0, 0.5], ['C', 1.6, 0], ['O', -0.8, -1.2], ['O', 0.9, -1.2], ['H', -2.6, 0.7], ['H', 2.6, 0.7]],
        CH: [['C', -1.6, 0], ['C', 0, 0], ['C', 1.6, 0], ['H', -1.6, 1.3], ['H', 0, 1.3], ['H', 1.6, 1.3], ['H', -1.6, -1.3], ['H', 0, -1.3], ['H', 1.6, -1.3]],
        Fe: [['Fe', -1.2, -0.6], ['Fe', 1.2, -0.6], ['Fe', 0, 1.2]], RUST: [['Fe', -1.1, 0], ['Fe', 1.1, 0], ['O', 0, 0.9], ['O', -2.1, 0.8], ['O', 2.1, 0.8]],
    };
    const reaction = { paper: [['CHO', 'O2', 'O2'], ['CO2', 'H2O', 'CO2']], candle: [['CH', 'O2', 'O2'], ['CO2', 'H2O', 'CO2']], rust: [['Fe', 'O2', 'O2'], ['RUST', 'H2O', 'RUST']] };

    return {
        change(id) { if (id === 'event') { set('progress', 0); describe(); } },
        step(dt) { clock += dt; if (params.auto) set('progress', params.progress >= 100 ? 0 : params.progress + dt * 16); },
        draw(ctx, width, height) {
            const p = params.progress / 100;
            const wide = width > 560;
            const half = wide ? width / 2 : width;
            const high = wide ? height - 40 : height * 0.5;
            views[params.event].top(ctx, half / 2, high * 0.5, Math.min(half, high) * 0.95, p);
            const box = wide ? { x: width * 0.52, y: 44, w: width * 0.44, h: height - 118 } : { x: 14, y: high + 24, w: width - 28, h: height * 0.5 - 82 };
            box.r = Math.min(box.w / 26, box.h / 11);
            rect(ctx, box.x, box.y, box.w, box.h, 'rgba(142, 153, 199, .1)', { radius: 12 });
            text(ctx, labels.molecules, box.x + 4, box.y - 11, { align: 'left', size: 12, color: colors.muted });
            const view = views[params.event];
            if (view.bottom) { view.bottom(ctx, box, p); return; }
            const [before, after] = reaction[params.event];
            [[before, 1 - p * 2], [after, p * 2 - 1]].forEach(([set3, alpha]) => {
                if (alpha <= 0) return;
                ctx.globalAlpha = Math.min(1, alpha * 1.6);
                set3.forEach((name, i) => { if (params.event === 'rust' && name === 'H2O') return; molecule(ctx, box.x + box.w * (0.18 + i * 0.32), box.y + box.h * (0.5 + Math.sin(clock * 1.5 + i * 2) * 0.1), box.r * 1.15, MOLECULES[name], { turn: Math.sin(clock * 0.6 + i) * 0.4 }); });
                ctx.globalAlpha = 1;
            });
        },
    };
}
