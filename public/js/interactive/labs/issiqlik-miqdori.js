/** Issiqlik balansi: issiq jism sovuq suvga solinganda umumiy harorat. */
export default function calorimetry({ params, labels, readout, format, colors, line, circle, text, rect, beaker, axes }) {
    const BODY = { water: [4200, '#FF8B6B'], aluminium: [920, '#C6D0E6'], iron: [460, '#8C95AD'], copper: [380, '#D9824A'], lead: [130, '#6B7494'] };
    let t = 0;
    let clock = 0;
    const solve = () => { const [c] = BODY[params.body]; const a = c * params.mass1; const b = 4200 * params.mass2; const final = (a * params.temp1 + b * params.temp2) / (a + b); return { final, q: a * (params.temp1 - final) }; };
    const now = () => { const { final } = solve(); const k = Math.exp(-t / 2.4); return [final + (params.temp1 - final) * k, final + (params.temp2 - final) * k]; };
    const describe = () => { const { final, q } = solve(); readout('capacity', `${BODY[params.body][0]} ${labels.unit}`); readout('final', `${format(final, 1)} °C`); readout('given', `${format(q / 1000, 1)} kJ`); readout('taken', `${format(q / 1000, 1)} kJ`); };
    describe();
    const shade = (temp, alpha = 0.55) => { const k = temp / 100; return `rgba(${Math.round(80 + k * 175)}, ${Math.round(160 - k * 70)}, ${Math.round(255 - k * 190)}, ${alpha})`; };
    return {
        change() { t = 0; describe(); }, action() { t = 0; },
        step(dt) { clock += dt; t += dt; },
        draw(ctx, width, height) {
            const [hot, cold] = now();
            const wide = width > 560;
            const [w, h] = wide ? [width * 0.32, height * 0.54] : [width * 0.46, height * 0.36];
            const [x, y] = wide ? [width * 0.1, height * 0.2] : [width * 0.27, height * 0.12];
            const surface = beaker(ctx, x, y, w, h, 0.35 + params.mass2 * 0.25, shade(cold));
            const side = Math.min(w * 0.5, 26 + Math.cbrt((params.mass1 * 1000) / { water: 1, aluminium: 2.7, iron: 7.8, copper: 8.9, lead: 11.3 }[params.body]) * 3.4);
            const drop = Math.min(1, t * 1.6);
            const by = y - side - 6 + (y + h - side - 6 - (y - side - 6)) * drop * drop;
            if (params.body === 'water') { ctx.globalAlpha = Math.max(0.12, 1 - t * 0.35); circle(ctx, x + w / 2, by + side / 2, Math.min(side / 2 + t * 9, w * 0.42, h * 0.24), shade(hot, 0.8)); ctx.globalAlpha = 1; } else { rect(ctx, x + w / 2 - side / 2, by, side, side, BODY[params.body][1], { radius: 5 }); rect(ctx, x + w / 2 - side / 2, by, side, side, `rgba(255, 70, 40, ${(hot / 100) * 0.6})`, { radius: 5 }); }
            if (hot - cold > 3 && drop === 1) for (let i = 0; i < 8; i++) { const a = (i / 8) * Math.PI * 2; const k = (clock * 0.8 + i * 0.13) % 1; circle(ctx, x + w / 2 + Math.cos(a) * (side * 0.6 + k * 30), by + side / 2 + Math.sin(a) * (side * 0.5 + k * 16), 2.6, `rgba(255, 180, 90, ${1 - k})`); }
            text(ctx, `${format(cold, 0)} °C`, x + w * 0.5, surface + 14, { size: 13, weight: 800 });
            const area = wide ? [width * 0.54, 54, width - 26, height - 92] : [44, height * 0.64, width - 22, height - 74];
            const at = axes(ctx, area, { x: labels.time, y: '°C', maxX: 12, maxY: 105 });
            const { final } = solve();
            line(ctx, [at(0, final), at(12, final)], colors.axis, 1.2, [4, 5]);
            [[params.temp1, colors.red], [params.temp2, colors.blue]].forEach(([start, color]) => { const f = (s) => final + (start - final) * Math.exp(-s / 2.4); const end = Math.min(12, t); if (end > 0) line(ctx, Array.from({ length: 51 }, (_, i) => at((end * i) / 50, f((end * i) / 50))), color, 3); text(ctx, `${start}`, area[0] - 5, at(0, start)[1], { size: 10.5, align: 'right', color }); });
            text(ctx, `${format(final, 1)} °C`, area[2], at(0, final)[1] - 11, { size: 12, align: 'right', color: colors.yellow });
        },
    };
}
