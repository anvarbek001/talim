/** Temirning zanglashi: to'rt xil sharoitda vaqt o'tishi. */
export default function corrosion({ params, labels, readout, set, format, colors, line, text, rect, circle, note }) {
    /* Nisbiy tezliklar: sifatiy tajriba natijasiga mos tartib. */
    const RATE = { dry: 0, boiled: 0.03, water: 0.45, salt: 1, zinc: 0.02 };
    const keys = Object.keys(RATE);
    const spots = Array.from({ length: 36 }, () => [Math.random(), Math.random(), Math.random()]);
    let clock = 0;
    const amount = (key) => 1 - Math.exp(-RATE[key] * params.days / 14);
    const describe = () => { readout('fastest', labels.salt); keys.slice(1).forEach((key) => readout(key, `${format(amount(key) * 100, 0)}%`)); };
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; if (params.auto) { set('days', params.days >= 30 ? 0 : params.days + dt * 3); describe(); } },
        draw(ctx, width, height) {
            const cell = width / keys.length;
            const [top, h] = [height * 0.14, height * 0.5];
            text(ctx, `${format(params.days, 0)}${labels.day}`, width / 2, 20, { size: 16 });
            keys.forEach((key, i) => {
                const x = cell * (i + 0.5);
                const w = Math.min(cell * 0.68, 78);
                const wet = key !== 'dry';
                if (wet) rect(ctx, x - w / 2, top + h * 0.3, w, h * 0.7, key === 'salt' ? 'rgba(95, 211, 190, .4)' : 'rgba(90, 169, 255, .38)', { radius: [0, 0, w / 2, w / 2] });
                if (key === 'boiled') rect(ctx, x - w / 2, top + h * 0.24, w, h * 0.07, 'rgba(255, 209, 92, .75)');
                if (key === 'dry') rect(ctx, x - w * 0.36, top + h * 0.8, w * 0.72, h * 0.12, '#E8ECFF', { radius: 6 });
                line(ctx, [[x - w / 2, top], [x - w / 2, top + h - w / 2]], colors.text, 2); line(ctx, [[x + w / 2, top], [x + w / 2, top + h - w / 2]], colors.text, 2);
                ctx.beginPath(); ctx.arc(x, top + h - w / 2, w / 2, 0, Math.PI); ctx.strokeStyle = colors.text; ctx.lineWidth = 2; ctx.stroke();
                if (key === 'dry' || key === 'boiled') rect(ctx, x - w / 2 - 3, top - 8, w + 6, 14, '#B98A5A', { radius: 4 });
                const rust = amount(key);
                const [nw, nt, nh] = [Math.max(7, w * 0.17), top + h * 0.22, h * 0.6];
                const mix = (a, b) => Math.round(a + (b - a) * rust);
                const color = `rgb(${mix(178, 166)}, ${mix(190, 84)}, ${mix(214, 40)})`;
                rect(ctx, x - nw / 2, nt, nw, nh, color, { radius: [0, 0, nw / 2, nw / 2] }); rect(ctx, x - nw * 1.2, nt - 5, nw * 2.4, 6, color, { radius: 2 });
                if (key === 'zinc') rect(ctx, x - nw / 2 - 3, nt + nh * 0.35, nw + 6, nh * 0.3, '#DDE4F2', { radius: 3 });
                spots.forEach(([a, b, c]) => { if (rust > c * 1.05) circle(ctx, x + (a - 0.5) * nw * 1.25, nt + b * nh, 2 + rust * 3, '#8C4320'); });
                if (wet && rust > 0.4) rect(ctx, x - w * 0.24, top + h - 10 - rust * 5, w * 0.48, 5 + rust * 3, 'rgba(166, 84, 40, .8)', { radius: 4 });
                note(ctx, labels.short[i], x, top + h + 18, cell - 6, { size: Math.min(12, cell * 0.17) });
            });
        },
    };
}
