/** Kislota, asos va tuzlar eritmasida indikatorlar rangi va pH (0.1 M eritmalar). */
export default function indicators({ params, labels, readout, format, colors, line, text, rect, shape }) {
    const PH = { hcl: 1, lemon: 2.3, vinegar: 2.9, alcl3: 3, water: 7, nacl: 7, soda: 8.3, na2co3: 11.6, ammonia: 11.1, naoh: 13 };
    let shown = 7;
    let clock = 0;
    const blend = (a, b, k) => { const t = Math.min(1, Math.max(0, k)); return `rgb(${a.map((v, i) => Math.round(v + (b[i] - v) * t)).join(', ')})`; };
    const DYES = {
        litmus: (ph) => blend([226, 62, 78], [70, 96, 220], (ph - 5) / 3),
        phenol: (ph) => blend([222, 232, 250], [232, 48, 140], (ph - 8.2) / 1.8),
        orange: (ph) => blend([228, 60, 60], [250, 196, 60], (ph - 3.1) / 1.3),
        universal: (ph) => { const stops = [[214, 40, 40], [240, 110, 40], [250, 200, 60], [110, 200, 80], [40, 150, 150], [50, 90, 200], [100, 50, 160]]; const at = Math.min(5.999, Math.max(0, (ph - 1) / 2)); return blend(stops[Math.floor(at)], stops[Math.floor(at) + 1], at % 1); },
    };
    const kind = (ph) => (ph < 6.5 ? labels.acid : ph > 7.5 ? labels.base : labels.neutral);
    function describe() { const ph = PH[params.solution]; readout('ph', format(ph, 1)); readout('medium', kind(ph)); readout('why', labels.why[params.solution]); }
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; shown += (PH[params.solution] - shown) * Math.min(1, dt * 3); },
        draw(ctx, width, height) {
            const names = Object.keys(DYES);
            const cell = width / names.length;
            const [top, h] = [44, height * 0.42];
            names.forEach((name, i) => {
                const x = cell * (i + 0.5);
                const w = Math.min(cell * 0.6, 74);
                const color = DYES[name](shown);
                ctx.save(); ctx.beginPath(); ctx.roundRect(x - w / 2, top, w, h, [0, 0, w / 2, w / 2]); ctx.clip();
                rect(ctx, x - w / 2, top + h * 0.28 + Math.sin(clock * 2 + i) * 1.5, w, h, color); ctx.restore();
                rect(ctx, x - w / 2, top, w, h, null, { radius: [0, 0, w / 2, w / 2], stroke: 'rgba(214, 224, 255, .8)' });
                line(ctx, [[x - w / 2 - 4, top], [x + w / 2 + 4, top]], colors.text, 3);
                text(ctx, labels.names[i], Math.min(x, width - 42), top - (i % 2 && width < 480 ? 27 : 13), { size: Math.min(12.5, cell * 0.145), color: colors.text });
            });
            const [left, w, y] = [22, width - 44, height * 0.7];
            for (let i = 0; i < 56; i++) rect(ctx, left + (w * i) / 56, y, w / 56 + 1, 20, DYES.universal((i / 56) * 14));
            [0, 7, 14].forEach((v) => text(ctx, `${v}`, left + (w * v) / 14, y + 33, { size: 12, color: colors.muted }));
            const px = left + (w * shown) / 14;
            shape(ctx, [[px, y - 3], [px - 8, y - 16], [px + 8, y - 16]], '#fff');
            text(ctx, `pH ${format(shown, 1)}`, Math.min(width - 40, Math.max(40, px)), y - 28, { weight: 800 });
            text(ctx, labels.acid, left, y + 52, { align: 'left', size: 12, color: colors.red }); text(ctx, labels.neutral, width / 2, y + 33 + 16, { size: 12, color: colors.green });
        },
    };
}
