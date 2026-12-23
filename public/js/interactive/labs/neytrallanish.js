/** Kuchli kislotani kuchli ishqor bilan titrlash: 50 ml 0.1 M HCl + 0.1 M NaOH. */
export default function neutralization({ params, labels, readout, format, set, colors, line, circle, text }) {
    const ACID = 50;
    const KW = 1e-14;
    let clock = 0;
    let stored = 0;

    function chemistry(volume) {
        const excess = (0.1 * (ACID - volume)) / (ACID + volume);
        const root = Math.sqrt(excess * excess + 4 * KW);
        const hydrogen = excess >= 0 ? (excess + root) / 2 : (2 * KW) / (root - excess);
        return { hydrogen, ph: -Math.log10(hydrogen) };
    }

    /* Har bir indikator: [pH, [r, g, b, shaffoflik]] tayanch nuqtalari. */
    const INDICATORS = {
        litmus: [[4.5, [232, 60, 80, 0.75]], [7, [150, 80, 200, 0.75]], [8.3, [60, 90, 235, 0.8]]],
        phenolphthalein: [[8.2, [200, 215, 255, 0.14]], [10, [235, 40, 150, 0.8]]],
        methyl: [[3.1, [235, 60, 60, 0.78]], [3.8, [250, 140, 50, 0.78]], [4.4, [250, 210, 60, 0.75]]],
    };
    function tint(ph) {
        const stops = INDICATORS[params.indicator];
        if (ph <= stops[0][0]) return stops[0][1];
        for (let i = 1; i < stops.length; i++) {
            if (ph > stops[i][0]) continue;
            const t = (ph - stops[i - 1][0]) / (stops[i][0] - stops[i - 1][0]);
            return stops[i][1].map((value, k) => stops[i - 1][1][k] + (value - stops[i - 1][1][k]) * t);
        }
        return stops.at(-1)[1];
    }

    const power = (value) => {
        const exponent = Math.floor(Math.log10(value));
        const digits = String(exponent).replace(/[-\d]/g, (c) => ({ '-': '⁻', 0: '⁰', 1: '¹', 2: '²', 3: '³', 4: '⁴', 5: '⁵', 6: '⁶', 7: '⁷', 8: '⁸', 9: '⁹' })[c]);
        return `${format(value / 10 ** exponent)} · 10${digits} M`;
    };
    function describe() {
        const { hydrogen, ph } = chemistry(params.volume);
        readout('ph', format(ph));
        readout('medium', Math.abs(ph - 7) < 0.05 ? labels.neutral : ph < 7 ? labels.acid : labels.base);
        readout('hydrogen', power(hydrogen));
        readout('hydroxide', power(KW / hydrogen));
    }
    describe();

    return {
        change(id) { if (id === 'volume') set('drip', false); if (id === 'drip' && params.volume >= 100) set('volume', 0); describe(); },
        step(dt) {
            clock += dt;
            if (!params.drip) return;
            stored += dt * 5;
            if (stored < 0.5) return;
            stored -= 0.5;
            if (params.volume >= 100) { set('drip', false); return; }
            set('volume', params.volume + 0.5);
            describe();
        },
        draw(ctx, width, height) {
            const wide = width > 560;
            const area = wide ? [0, 0, width * 0.42, height - 20] : [0, 0, width, height * 0.5];
            const cx = area[2] / 2;
            const { ph } = chemistry(params.volume);
            const color = tint(ph);
            const [flaskTop, flaskBottom] = [area[3] * 0.48, area[3] - 14];
            const half = Math.min(area[2] * 0.32, (flaskBottom - flaskTop) * 0.62, 105);
            const neck = 15;
            const level = 0.36 + (params.volume / 100) * 0.34;
            const y = flaskBottom - (flaskBottom - flaskTop) * level;
            const widthAt = (py) => neck + (half - neck) * Math.min(1, Math.max(0, (py - flaskTop - 18) / (flaskBottom - flaskTop - 18)));
            ctx.beginPath();
            ctx.moveTo(cx - widthAt(y), y);
            ctx.lineTo(cx + widthAt(y), y);
            ctx.lineTo(cx + half, flaskBottom);
            ctx.lineTo(cx - half, flaskBottom);
            ctx.closePath();
            ctx.fillStyle = `rgba(${color[0]}, ${color[1]}, ${color[2]}, ${color[3]})`;
            ctx.fill();
            line(ctx, [[cx - neck, flaskTop], [cx - neck, flaskTop + 18], [cx - half, flaskBottom], [cx + half, flaskBottom], [cx + neck, flaskTop + 18], [cx + neck, flaskTop]], colors.text, 3);

            const tubeTop = 12;
            const tubeBottom = flaskTop - 34;
            const liquid = tubeTop + (tubeBottom - tubeTop) * (params.volume / 100);
            ctx.fillStyle = 'rgba(127, 227, 255, .55)';
            ctx.fillRect(cx - 9, liquid, 18, tubeBottom - liquid);
            ctx.strokeStyle = colors.text;
            ctx.lineWidth = 2;
            ctx.strokeRect(cx - 9, tubeTop, 18, tubeBottom - tubeTop);
            line(ctx, [[cx, tubeBottom], [cx, tubeBottom + 12]], colors.text, 4);
            text(ctx, 'NaOH', cx + 18, tubeTop + 14, { align: 'left', size: 12, color: colors.cyan });
            if (params.drip && params.volume < 100) {
                const fall = (clock * 2.4) % 1;
                circle(ctx, cx, tubeBottom + 14 + fall * (y - tubeBottom - 18), 3.5, colors.cyan);
            }
            text(ctx, `pH ${format(ph, 1)}`, cx, flaskBottom - Math.min(22, half * 0.4), { size: Math.min(19, half * 0.42), color: '#fff', weight: 800 });
            if (wide) text(ctx, labels.start, cx, height - 12, { size: 12, color: colors.muted });

            const plot = wide ? [width * 0.48, 26, width - 22, height - 88] : [42, height * 0.56, width - 18, height - 84];
            const px = (volume, value) => [plot[0] + (volume / 100) * (plot[2] - plot[0]), plot[3] - (value / 14) * (plot[3] - plot[1])];
            [0, 7, 14].forEach((value) => {
                line(ctx, [px(0, value), px(100, value)], value === 7 ? 'rgba(95, 211, 141, .5)' : colors.grid, 1.2, value === 7 ? [6, 5] : []);
                text(ctx, String(value), plot[0] - 8, px(0, value)[1], { align: 'right', size: 11, color: colors.muted });
            });
            [0, 25, 50, 75, 100].forEach((volume) => text(ctx, String(volume), px(volume, 0)[0], plot[3] + 14, { size: 11, color: colors.muted }));
            text(ctx, labels.volume, plot[0], plot[3] + 31, { align: 'left', size: 11, color: colors.muted });
            text(ctx, 'pH', plot[0] + 8, plot[1] - 2, { align: 'left', size: 12, color: colors.muted });
            const curve = (until) => Array.from({ length: 201 }, (_, i) => px((until * i) / 200, chemistry((until * i) / 200).ph));
            line(ctx, curve(100), 'rgba(127, 227, 255, .28)', 2);
            line(ctx, curve(params.volume), colors.cyan, 3);
            circle(ctx, ...px(50, 7), 4, colors.green);
            text(ctx, labels.point, px(50, 7)[0] - 10, px(50, 7)[1] - 12, { align: 'right', size: 11, color: colors.green });
            circle(ctx, ...px(params.volume, ph), 6, colors.yellow, '#fff', 2);
        },
    };
}
