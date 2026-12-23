/** Radioaktiv yemirilish qonuni: yarim yemirilish davri. */
export default function decay({ params, labels, readout, format, colors, line, circle, axes, text }) {
    const DATA = { c14: [5730, 'β⁻', '¹⁴C → ¹⁴N + e⁻', 'year'], i131: [8.02, 'β⁻', '¹³¹I → ¹³¹Xe + e⁻', 'day'], co60: [5.27, 'β⁻, γ', '⁶⁰Co → ⁶⁰Ni + e⁻', 'year'], ra226: [1600, 'α', '²²⁶Ra → ²²²Rn + ⁴He', 'year'], u238: [4.47e9, 'α', '²³⁸U → ²³⁴Th + ⁴He', 'year'], rn222: [3.82, 'α', '²²²Rn → ²¹⁸Po + ⁴He', 'day'] };
    const N = 400;
    let life = [];
    let halves = 0;
    let flashes = [];
    const reset = () => { life = Array.from({ length: N }, () => -Math.log2(1 - Math.random())); halves = 0; flashes = []; describe(); };
    const left = () => life.filter((t) => t > halves).length;
    const long = (value, unit) => (value >= 1e9 ? `${format(value / 1e9, 2)} ${labels.billion} ${labels[unit]}` : `${format(value, value < 100 ? 1 : 0)} ${labels[unit]}`);
    function describe() { const [half, kind, equation, unit] = DATA[params.isotope]; readout('equation', equation); readout('kind', kind); readout('half', long(half, unit)); readout('time', long(half * halves, unit)); readout('left', `${left()} / ${N} (${labels.theory} ${format(100 / 2 ** halves, 1)}%)`); }
    reset();
    return {
        change(id) { if (id === 'isotope') reset(); },
        action: reset,
        step(dt) { const before = halves; halves = Math.min(6, halves + dt * params.speed * 0.25); life.forEach((t, i) => { if (t > before && t <= halves) flashes.push([i, 1]); }); flashes = flashes.map(([i, k]) => [i, k - dt * 2]).filter(([, k]) => k > 0); describe(); },
        draw(ctx, width, height) {
            const wide = width > 560;
            const box = wide ? [20, 24, width * 0.46, height - 60] : [20, 14, width - 40, height * 0.5];
            const cols = Math.round(Math.sqrt((N * box[2]) / box[3]));
            const rows = Math.ceil(N / cols);
            const [sx, sy] = [box[2] / cols, box[3] / rows];
            const r = Math.min(sx, sy) * 0.4;
            const spot = (i) => [box[0] + ((i % cols) + 0.5) * sx, box[1] + (Math.floor(i / cols) + 0.5) * sy];
            life.forEach((t, i) => circle(ctx, ...spot(i), r, t > halves ? colors.yellow : 'rgba(142, 153, 199, .35)'));
            flashes.forEach(([i, k]) => circle(ctx, ...spot(i), r + (1 - k) * 14, null, `rgba(255, 107, 107, ${k})`, 2));
            const area = wide ? [width * 0.58, 50, width - 26, height - 92] : [44, height * 0.64, width - 22, height - 72];
            const at = axes(ctx, area, { x: `t / T½`, y: '%', maxX: 6, maxY: 100 });
            [50, 100].forEach((v) => text(ctx, `${v}`, area[0] - 5, at(0, v)[1], { size: 10.5, align: 'right', color: colors.muted }));
            line(ctx, Array.from({ length: 61 }, (_, i) => at(i / 10, 100 / 2 ** (i / 10))), 'rgba(142, 153, 199, .5)', 2);
            if (halves > 0.02) line(ctx, Array.from({ length: 61 }, (_, i) => { const h = (halves * i) / 60; return at(h, (life.filter((t) => t > h).length / N) * 100); }), colors.yellow, 3);
            [1, 2, 3].forEach((h) => line(ctx, [at(h, 0), at(h, 100 / 2 ** h)], colors.axis, 1, [3, 4]));
        },
    };
}
