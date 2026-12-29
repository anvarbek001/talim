/** Metallar va nometallar: bolg'a zarbasi, tok va issiqlik o'tkazish. */
const STUFF = { cu: ['#D88A54', 1, 1], fe: ['#9AA3B5', 0.55, 1], al: ['#C6D0E6', 0.8, 1], s: ['#F2D544', 0, 0], p: ['#C2453B', 0, 0], graphite: ['#4C5468', 0.4, 0] };
export default ({ params, labels, readout, info, optionLabel, rect, line, circle, flame, text, shape, colors }) => {
    let [clock, t] = [0, 0];
    const refresh = () => {
        const [, conduct, metal] = STUFF[params.material];
        t = 0;
        readout('kind', metal ? labels.metal : labels.nonmetal);
        readout('result', labels.results[params.test][params.test === 'hammer' ? (metal ? 0 : 1) : conduct ? 0 : 1]);
        info(optionLabel('material'), labels.notes[params.material]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; t += dt; },
        draw(ctx, w, h) {
            const [tint, conduct, metal] = STUFF[params.material];
            const [x, base, s] = [w / 2, h * 0.72, Math.min(w, h) * 0.17];
            if (params.test === 'hammer') {
                const blows = Math.min(3, t / 1.3);
                const swing = t < 3.9 ? Math.abs(Math.cos((t / 1.3) * Math.PI)) : 1;
                shape(ctx, [[x - s * 1.7, base], [x + s * 1.7, base], [x + s * 1.2, base + s * 0.5], [x + s * 0.7, base + s * 0.8], [x - s * 0.7, base + s * 0.8], [x - s * 1.2, base + s * 0.5]], '#5A6482');
                if (metal) { const f = 1 + blows * 0.55; rect(ctx, x - (s * f) / 2, base - (s * 0.9) / f, s * f, (s * 0.9) / f, tint, { radius: 6 }); rect(ctx, x - (s * f) / 2 + 5, base - (s * 0.9) / f + 4, s * f - 10, 4, 'rgba(255, 255, 255, .55)', { radius: 2 }); } else if (t < 0.65) rect(ctx, x - s / 2, base - s * 0.9, s, s * 0.9, tint, { radius: 6 });
                else for (let i = 0; i < 22; i++) { const k = Math.min(1, (t - 0.65) * 1.7); const dir = ((i * 0.7549) % 1) * 2 - 1; rect(ctx, x + dir * s * (0.4 + k * 1.2) - 6, base - 11 - Math.sin(k * Math.PI) * s * (0.3 + (i % 5) * 0.16), 8 + (i % 4) * 4, 10, tint, { radius: 2 }); }
                const hy = base - s * 0.95 - swing * s * 1.5;
                rect(ctx, x - s * 0.42, hy - s * 0.5, s * 0.84, s * 0.5, '#8892AE', { radius: 6 });
                rect(ctx, x + s * 0.42, hy - s * 0.34, s * 1.7, s * 0.17, '#A8703F', { radius: 5 });
            } else if (params.test === 'current') {
                const y = h * 0.42;
                line(ctx, [[w * 0.14, y], [w * 0.14, base], [x - 24, base]], '#7F8AB0', 4);
                line(ctx, [[x + 24, base], [w * 0.86, base], [w * 0.86, y]], '#7F8AB0', 4);
                rect(ctx, w * 0.14, y - s * 0.24, w * 0.72, s * 0.48, tint, { radius: 8 });
                if (conduct) { ctx.globalAlpha = 0.28 * conduct + 0.08; circle(ctx, x, base, s * 0.75, colors.yellow); ctx.globalAlpha = 1; }
                circle(ctx, x, base, s * 0.3, conduct ? '#FFE79A' : 'rgba(200, 210, 240, .12)', '#C9D3F5', 3);
                for (let i = 0; i < 20; i++) circle(ctx, w * 0.17 + ((((i * 0.7549) % 1) + (conduct ? clock * 0.16 * conduct : 0)) % 1) * w * 0.66 + Math.sin(clock * 6 + i) * 1.5, y + Math.sin(i * 2.6) * s * 0.15, 5, conduct ? colors.cyan : 'rgba(127, 227, 255, .3)');
            } else {
                const [y, l, r] = [h * 0.4, w * 0.16, w * 0.84];
                const heat = Math.min(1, t * 0.16) * conduct;
                const paint = ctx.createLinearGradient(l, 0, r, 0);
                paint.addColorStop(0, '#FF5A2B');
                paint.addColorStop(Math.max(0.06, heat * 0.98), conduct ? '#FF9F55' : tint);
                paint.addColorStop(Math.min(1, Math.max(0.12, heat * 1.05 + 0.03)), tint);
                rect(ctx, l, y - s * 0.17, r - l, s * 0.34, paint, { radius: 8 });
                flame(ctx, l + 20, y + s * 1.05, s * 0.8, clock);
                [0.3, 0.5, 0.7, 0.9].forEach((k) => { const drop = Math.max(0, heat - k) * 9; const px = l + (r - l) * k; circle(ctx, px, y + s * 0.26 + Math.min(base - y - 12, drop * s * 1.3), 9, '#F3EBD2'); });
                line(ctx, [[l, base], [r, base]], '#56618C', 3);
                text(ctx, labels.wax, x, base + 22, { size: 12.5, color: colors.muted });
            }
        },
    };
};
