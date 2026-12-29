/** Fosfor allotropiyasi: oq (P₄), qizil (zanjir) va qora (qatlamli). */
const FORMS = { white: ['#F3EFD0', 45], red: ['#B5362C', 260], black: ['#4A4E60', 490] };
export default ({ params, labels, readout, info, optionLabel, format, circle, line, rect, text, flame, colors }) => {
    let [clock, burn] = [0, 0];
    const refresh = () => { const [, fire] = FORMS[params.form]; readout('ignite', `${fire} °C`); readout('poison', labels.facts[params.form][0]); readout('glow', labels.facts[params.form][1]); info(optionLabel('form'), params.temperature >= fire ? labels.burns : labels.notes[params.form]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; burn = params.temperature >= FORMS[params.form][1] ? Math.min(1, burn + dt) : 0; },
        draw(ctx, w, h) {
            const [tint] = FORMS[params.form];
            if (params.dark) rect(ctx, 0, 0, w, h, '#03050E');
            const atom = (x, y, r) => circle(ctx, x, y, r, tint, 'rgba(0, 0, 0, .5)', 1.5);
            const s = Math.min(w / 8, (h - 80) / 5);
            ctx.globalAlpha = params.dark ? 0.25 : 1;
            if (params.form === 'white') for (let row = 0; row < 3; row++) for (let c = 0; c < 4; c++) {
                const [x, y] = [w * ((c + 0.5 + (row % 2) * 0.25) / 4.4), 20 + (h - 100) * ((row + 0.5) / 3) + Math.sin(clock * 1.5 + c + row * 2) * 4];
                const a = clock * 0.5 + c + row;
                const p = [[0, -1], [0.92, 0.5], [-0.92, 0.5], [0, 0.05]].map(([dx, dy], i) => { const q = i === 3 ? [dx, dy] : [dx * Math.cos(a) - dy * Math.sin(a), dx * Math.sin(a) + dy * Math.cos(a)]; return [x + q[0] * s * 0.45, y + q[1] * s * 0.45]; });
                [[0, 1], [1, 2], [2, 0], [0, 3], [1, 3], [2, 3]].forEach(([i, j]) => line(ctx, [p[i], p[j]], '#C9B96A', 3));
                p.forEach((q) => atom(...q, s * 0.15));
                if (params.dark) { ctx.globalAlpha = 0.45 + Math.sin(clock * 2 + c + row) * 0.15; circle(ctx, x, y, s * 0.72, 'rgba(120, 255, 170, .55)'); ctx.globalAlpha = 0.25; }
            } else if (params.form === 'red') for (let row = 0; row < 4; row++) for (let c = 0; c < 7; c++) {
                const [x, y] = [w * ((c + 0.4) / 7), 22 + (h - 100) * ((row + 0.5) / 4) + Math.sin(clock * 5 + c + row) * 1.2];
                const p = [[-0.3, 0], [0, -0.42], [0.3, 0], [0, 0.42]].map(([dx, dy]) => [x + dx * s, y + dy * s]);
                [[0, 1], [1, 2], [2, 3], [3, 0], [1, 3]].forEach(([i, j]) => line(ctx, [p[i], p[j]], '#7A2019', 3));
                if (c < 6) line(ctx, [p[2], [p[2][0] + w / 7 - s * 0.6, p[2][1]]], '#7A2019', 3);
                p.forEach((q) => atom(...q, s * 0.13));
            } else for (let row = 0; row < 3; row++) {
                const y = 30 + (h - 110) * ((row + 0.5) / 3) + Math.sin(clock + row) * 2;
                const n = 15;
                const top = Array.from({ length: n }, (_, i) => [w * 0.06 + (w * 0.88 * i) / (n - 1), y + (Math.floor(i / 2) % 2 ? -s * 0.26 : s * 0.26)]);
                line(ctx, top, '#7C839C', 4);
                const back = top.map(([x, py]) => [x + s * 0.2, py - s * 0.2]);
                line(ctx, back, '#5B617A', 3);
                [...back, ...top].forEach((q) => atom(...q, s * 0.13));
            }
            ctx.globalAlpha = 1;
            if (burn) for (let i = 0; i < 7; i++) flame(ctx, w * (0.14 + i * 0.12), h - 70, h * 0.4 * burn * (0.8 + (i % 3) * 0.15), clock + i * 0.7, '#FFE27A');
            text(ctx, `${format(params.temperature, 0)} °C`, 20, h - 34, { size: 18, align: 'left', weight: 800, color: burn ? colors.red : colors.orange });
        },
    };
};
