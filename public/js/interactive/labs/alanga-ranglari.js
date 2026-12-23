/** Metall ionlari alangani bo'yaydi: rang va eng yorqin spektr chiziqlari. */
export default function flameTest({ params, labels, readout, colors, line, circle, text, rect, flame }) {
    /* Eng yorqin ko'rinadigan chiziqlar yoki polosalar, nm. */
    const DATA = { Li: ['#FF3B4E', [610, 671]], Na: ['#FFC02E', [589]], K: ['#B98CFF', [404, 767]], Ca: ['#FF7A3D', [554, 622]], Sr: ['#FF2E3F', [461, 606, 650]], Ba: ['#A8E05F', [514, 524, 553]], Cu: ['#35D6A0', [510, 515, 522]], none: ['#5AA9FF', []] };
    let clock = 0;
    let dip = 1;
    const shade = (nm) => { const t = nm; const c = t < 440 ? [(440 - t) / 60, 0, 1] : t < 490 ? [0, (t - 440) / 50, 1] : t < 510 ? [0, 1, (510 - t) / 20] : t < 580 ? [(t - 510) / 70, 1, 0] : t < 645 ? [1, (645 - t) / 65, 0] : [1, 0, 0]; const fade = t > 700 ? 0.3 + (0.7 * Math.max(0, 780 - t)) / 80 : t < 420 ? 0.4 + (0.6 * (t - 380)) / 40 : 1; return `rgb(${c.map((v) => Math.round(255 * v * fade)).join(', ')})`; };
    const describe = () => { readout('colour', labels.colours[params.metal]); readout('lines', DATA[params.metal][1].length ? `${DATA[params.metal][1].join(', ')} nm` : '—'); readout('use', labels.uses[params.metal]); };
    describe();
    return {
        change() { dip = 0; describe(); },
        step(dt) { clock += dt; dip = Math.min(1, dip + dt * 1.4); },
        draw(ctx, width, height) {
            const [color, lines] = DATA[params.metal];
            const [x, y] = [width / 2, height * 0.56];
            const size = height * 0.42;
            const glow = ctx.createRadialGradient(x, y - size * 0.4, 5, x, y - size * 0.4, size * 0.95);
            glow.addColorStop(0, `${color}66`); glow.addColorStop(1, `${color}00`);
            circle(ctx, x, y - size * 0.4, size * 0.95, glow);
            rect(ctx, x - 13, y, 26, height * 0.12, '#8E99C7', { radius: 3 }); rect(ctx, x - 42, y + height * 0.12, 84, 9, '#5A6385', { radius: 4 });
            flame(ctx, x, y, size, clock, dip > 0.5 ? color : '#5AA9FF');
            const tip = [x + 4 + (1 - dip) * width * 0.3, y - size * 0.34];
            line(ctx, [[width - 14, tip[1] + 26], tip], '#DDE4F2', 3);
            circle(ctx, ...tip, 6, null, '#DDE4F2', 3);
            const [left, w, top] = [22, width - 44, height - 82];
            text(ctx, labels.spectrum, left, top - 12, { align: 'left', size: 11.5, color: colors.muted });
            rect(ctx, left, top, w, 22, '#05070F', { radius: 3 });
            const at = (nm) => left + ((nm - 380) / 400) * w;
            lines.forEach((nm) => rect(ctx, at(nm) - 1.5, top, 3.5, 22, shade(nm)));
            [400, 500, 600].forEach((nm) => text(ctx, `${nm}`, at(nm), top + 33, { size: 10.5, color: colors.muted }));
        },
    };
}
