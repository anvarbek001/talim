/** Elektr stansiyalari: energiya zanjiri birlamchi manbadan iste'molchigacha. */
export default function powerPlants({ params, labels, readout, format, colors, line, circle, text, rect, shape, flame, note }) {
    const DATA = { hydro: [90, 24], thermal: [40, 820], nuclear: [35, 12], solar: [20, 45], wind: [40, 11] };
    let clock = 0;
    function describe() { const [eff, co2] = DATA[params.plant]; readout('chain', labels[params.plant][0]); readout('output', `${format(params.load * 1, 0)} ${labels.mw}`); readout('efficiency', `≈ ${eff}%`); readout('carbon', `≈ ${co2} ${labels.gram}`); readout('homes', `≈ ${format((params.load * 1000) / 0.5 / 1000, 0)} ${labels.thousand}`); readout('example', labels[params.plant][1]); }
    describe();
    const turbine = (ctx, x, y, r, speed) => { circle(ctx, x, y, r, '#2B3258', '#C6D0E6', 3); for (let i = 0; i < 6; i++) { const a = clock * speed + (i * Math.PI) / 3; line(ctx, [[x, y], [x + Math.cos(a) * r * 0.85, y + Math.sin(a) * r * 0.85]], '#C6D0E6', 4); } circle(ctx, x, y, 4, colors.yellow); };
    const views = {
        hydro(ctx, w, h, speed) { shape(ctx, [[0, h * 0.2], [w * 0.3, h * 0.2], [w * 0.3, h * 0.78], [0, h * 0.78]], 'rgba(90, 169, 255, .55)'); shape(ctx, [[w * 0.3, h * 0.13], [w * 0.36, h * 0.13], [w * 0.46, h * 0.78], [w * 0.3, h * 0.78]], '#8E99C7'); line(ctx, [[w * 0.29, h * 0.45], [w * 0.52, h * 0.66]], '#5AA9FF', 13); for (let i = 0; i < 9; i++) { const k = (clock * 0.12 * speed + i / 9) % 1; circle(ctx, w * (0.29 + k * 0.23), h * (0.45 + k * 0.21), 3, '#fff'); } rect(ctx, w * 0.46, h * 0.72, w * 0.54, h * 0.06, 'rgba(90, 169, 255, .55)'); return [w * 0.55, h * 0.62]; },
        thermal(ctx, w, h) { rect(ctx, w * 0.08, h * 0.38, w * 0.24, h * 0.36, '#3B3F55', { radius: 8 }); rect(ctx, w * 0.1, h * 0.4, w * 0.2, h * 0.14, 'rgba(90, 169, 255, .6)', { radius: 5 }); [0.14, 0.2, 0.26].forEach((x) => flame(ctx, w * x, h * 0.73, h * 0.15, clock)); rect(ctx, w * 0.02, h * 0.16, w * 0.05, h * 0.58, '#8E99C7'); for (let i = 0; i < 5; i++) { const k = (clock * 0.25 + i / 5) % 1; circle(ctx, w * (0.045 + k * 0.12), h * (0.15 - k * 0.1), 5 + k * 11, `rgba(160, 165, 185, ${0.6 * (1 - k)})`); } line(ctx, [[w * 0.26, h * 0.4], [w * 0.26, h * 0.27], [w * 0.52, h * 0.27], [w * 0.52, h * 0.5]], '#E8ECFF', 6); for (let i = 0; i < 6; i++) { const k = (clock * 0.4 + i / 6) % 1; circle(ctx, w * (0.26 + k * 0.26), h * 0.27, 4, colors.orange); } return [w * 0.54, h * 0.56]; },
        nuclear(ctx, w, h) { ctx.beginPath(); ctx.arc(w * 0.2, h * 0.36, w * 0.15, Math.PI, 0); ctx.lineTo(w * 0.35, h * 0.76); ctx.lineTo(w * 0.05, h * 0.76); ctx.closePath(); ctx.fillStyle = '#4A5170'; ctx.fill(); rect(ctx, w * 0.12, h * 0.38, w * 0.16, h * 0.32, 'rgba(90, 169, 255, .5)', { radius: 8 }); [0.15, 0.2, 0.25].forEach((x, i) => { rect(ctx, w * x - 4, h * 0.44, 8, h * 0.22, colors.green); circle(ctx, w * x, h * (0.5 + 0.05 * i), 9 + Math.sin(clock * 5 + i) * 2, 'rgba(160, 255, 190, .35)'); }); line(ctx, [[w * 0.28, h * 0.42], [w * 0.52, h * 0.42], [w * 0.52, h * 0.5]], '#E8ECFF', 6); for (let i = 0; i < 6; i++) { const k = (clock * 0.4 + i / 6) % 1; circle(ctx, w * (0.28 + k * 0.24), h * 0.42, 4, colors.orange); } return [w * 0.54, h * 0.56]; },
        solar(ctx, w, h) { circle(ctx, w * 0.16, h * 0.17, h * 0.075, '#FFD766'); for (let i = 0; i < 12; i++) { const k = (clock * 0.35 + i / 12) % 1; const x = w * (0.1 + ((i * 0.5698) % 0.4)); circle(ctx, w * 0.18 + (x + w * 0.1 - w * 0.18) * k, h * 0.2 + h * 0.36 * k, 3, colors.yellow); } [0, 1, 2].forEach((i) => { const x = w * (0.06 + i * 0.17); shape(ctx, [[x, h * 0.72], [x + w * 0.05, h * 0.55], [x + w * 0.17, h * 0.55], [x + w * 0.12, h * 0.72]], '#2D55B8', '#C6D0E6'); line(ctx, [[x + w * 0.025, h * 0.635], [x + w * 0.145, h * 0.635]], '#C6D0E6', 1); }); return null; },
        wind(ctx, w, h, speed) { [[0.16, 0.34, 1], [0.4, 0.42, 0.78]].forEach(([x, y, z]) => { line(ctx, [[w * x, h * y], [w * x, h * 0.78]], '#DDE4F2', 7 * z); for (let i = 0; i < 3; i++) { const a = clock * speed * 0.6 + (i * Math.PI * 2) / 3; line(ctx, [[w * x, h * y], [w * x + Math.cos(a) * h * 0.2 * z, h * y + Math.sin(a) * h * 0.2 * z]], '#F4F6FF', 6 * z); } circle(ctx, w * x, h * y, 7 * z, colors.red); }); for (let i = 0; i < 6; i++) { const k = (clock * 0.3 + i / 6) % 1; line(ctx, [[w * k * 0.55, h * (0.1 + i * 0.09)], [w * k * 0.55 + 26, h * (0.1 + i * 0.09)]], 'rgba(127, 227, 255, .4)', 2); } return null; },
    };
    return {
        change: describe,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const speed = 1 + params.load / 90;
            rect(ctx, 0, height * 0.78, width, height * 0.22, '#1E2A3A');
            const spot = views[params.plant](ctx, width, height, speed);
            const gx = width * 0.67; const gy = height * 0.6;
            if (spot) { turbine(ctx, ...spot, height * 0.07, speed * 2); line(ctx, [[spot[0] + height * 0.07, spot[1]], [gx, gy]], '#8E99C7', 6); }
            rect(ctx, gx, gy - 16, width * 0.09, 34, colors.purple, { radius: 6 }); text(ctx, spot || params.plant === 'wind' ? 'G' : '=~', gx + width * 0.045, gy + 1, { weight: 800, color: '#10142A' });
            const px = width * 0.85;
            line(ctx, [[px, height * 0.78], [px, height * 0.36]], '#8E99C7', 4); line(ctx, [[px - 18, height * 0.42], [px + 18, height * 0.42]], '#8E99C7', 4);
            const wire = [[gx + width * 0.09, gy], [px - 16, height * 0.43], [px + 16, height * 0.43], [width - 6, height * 0.52]];
            line(ctx, wire, colors.yellow, 2);
            for (let i = 0; i < 4; i++) { const k = (clock * 0.5 + i / 4) % 1; const j = Math.min(2, Math.floor(k * 3)); const q = k * 3 - j; circle(ctx, wire[j][0] + (wire[j + 1][0] - wire[j][0]) * q, wire[j][1] + (wire[j + 1][1] - wire[j][1]) * q, 4, '#FFF1B8'); }
            const lit = Math.ceil(params.load / 25);
            for (let i = 0; i < 4; i++) rect(ctx, width * 0.93 - 4 + (i % 2) * 12, height * 0.64 + Math.floor(i / 2) * 14, 9, 10, i < lit ? colors.yellow : '#3B3F55');
            note(ctx, labels[params.plant][0], width * 0.38, height * 0.845, width * 0.7, { size: 12, color: colors.text });
        },
    };
}
