/** Massaning saqlanishi: ochiq va yopiq idishda reaksiya, ostida tarozi. */
const CASES = { candle: [200, -6, '#FFB454'], soda: [250, -8.8, null], nail: [150, 3.2, null], salt: [180, 0, null] };
export default ({ params, labels, set, readout, info, optionLabel, format, rect, line, circle, flame, text, ball, colors }) => {
    let clock = 0;
    const refresh = () => {
        const [start, change] = CASES[params.experiment];
        const now = start + (params.closed ? 0 : (change * params.progress) / 100);
        readout('before', `${format(start, 1)} g`);
        readout('now', `${format(now, 1)} g`);
        readout('gap', `${format(now - start, 1)} g`);
        info(optionLabel('experiment'), params.closed ? labels.closed : labels.notes[params.experiment]);
        return now;
    };
    refresh();
    return {
        change(id) { if (id === 'experiment' || id === 'closed') set('progress', 0); refresh(); },
        step(dt) { clock += dt; if (params.auto) { set('progress', params.progress >= 100 ? 100 : params.progress + dt * 14); refresh(); } },
        draw(ctx, w, h) {
            const p = params.progress / 100;
            const [x, base, s] = [w / 2, h * 0.68, Math.min(w * 0.42, h * 0.5)];
            const top = base - s * 1.05;
            rect(ctx, x - s * 0.75, base, s * 1.5, 14, '#AEB8D6', { radius: 7 });
            rect(ctx, x - s * 0.62, base + 14, s * 1.24, h * 0.16, '#33406F', { radius: 12 });
            rect(ctx, x - s * 0.36, base + 14 + h * 0.035, s * 0.72, h * 0.09, '#0B1024', { radius: 8 });
            const [start, change] = CASES[params.experiment];
            text(ctx, `${(start + (params.closed ? 0 : change * p)).toFixed(1)} g`, x, base + 15 + h * 0.08, { size: Math.min(30, h * 0.07), weight: 800, color: colors.green });
            const wet = params.experiment === 'soda' || params.experiment === 'salt';
            if (wet) rect(ctx, x - s * 0.5, base - s * 0.42, s, s * 0.42, params.experiment === 'salt' ? 'rgba(200, 215, 255, .35)' : 'rgba(120, 190, 255, .4)', { radius: [0, 0, 14, 14] });
            if (params.experiment === 'candle') { const tall = s * (0.52 - p * 0.2); rect(ctx, x - s * 0.08, base - tall, s * 0.16, tall, '#F3EBD2', { radius: 4 }); if (p < 1 && !(params.closed && p > 0.5)) flame(ctx, x, base - tall - 2, s * 0.24, clock); }
            if (params.experiment === 'nail') { [-0.2, 0, 0.2].forEach((k) => rect(ctx, x + k * s - 5, base - s * 0.4, 10, s * 0.4, `rgb(${158 + p * 22}, ${168 - p * 85}, ${185 - p * 140})`, { radius: 3 })); }
            if (params.experiment === 'salt') for (let i = 0; i < 70 * p; i++) { const fall = Math.min(1, (70 * p - i) / 14); circle(ctx, x + (((i * 0.7549) % 1) - 0.5) * s * 0.9, base - s * 0.38 + fall * (s * 0.34 - (i % 5) * 4), 3.6, '#FFFFFF'); }
            const gasOut = change < 0;
            for (let i = 0; i < 20; i++) {
                if (params.experiment === 'salt' || p <= 0 || p >= 1) continue;
                const life = (clock * 0.3 + i * 0.27) % 1;
                const [from, to] = gasOut ? [base - s * 0.45, params.closed ? top + 24 : top - s * 0.35] : [params.closed ? top + 30 : top - s * 0.3, base - s * 0.42];
                ctx.globalAlpha = 0.85 * Math.sin(life * Math.PI);
                ball(ctx, x + Math.sin(i * 2.2 + clock) * s * (0.12 + life * (gasOut ? 0.24 : 0.1)), from + (to - from) * life, 8, gasOut ? '#9AA6D0' : colors.red, gasOut ? '' : 'O');
            }
            ctx.globalAlpha = 1;
            line(ctx, [[x - s * 0.5, top], [x - s * 0.5, base - 12], [x - s * 0.44, base], [x + s * 0.44, base], [x + s * 0.5, base - 12], [x + s * 0.5, top]], 'rgba(214, 226, 255, .8)', 3);
            if (params.closed) rect(ctx, x - s * 0.55, top - 16, s * 1.1, 20, '#C46A4A', { radius: 6 });
        },
    };
};
