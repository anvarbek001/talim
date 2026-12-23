/** Issiqlik uzatish: o'tkazuvchanlik, konveksiya va nurlanish. */
export default function heatTransfer({ params, labels, readout, format, colors, line, circle, text, rect, beaker, flame }) {
    const RODS = [['copper', 400, 1.17e-4], ['iron', 80, 2.3e-5], ['glass', 1, 5e-7], ['wood', 0.15, 1.5e-7]];
    let clock = 0;
    let t = 0;
    const erfc = (x) => { const k = 1 / (1 + 0.3275911 * x); return k * (0.254829592 + k * (-0.284496736 + k * (1.421413741 + k * (-1.453152027 + k * 1.061405429)))) * Math.exp(-x * x); };
    const rod = (alpha, x) => (t ? erfc(x / (2 * Math.sqrt(alpha * t))) : 0);
    const shade = (k) => { const c = Math.min(1, Math.max(0, k)); return `rgb(${Math.round(90 + c * 165)}, ${Math.round(140 - c * 60)}, ${Math.round(220 - c * 170)})`; };
    const black = () => 20 + 45 * (1 - Math.exp(-t / 220));
    const silver = () => 20 + 9 * (1 - Math.exp(-t / 220));
    function describe() {
        readout('way', labels.ways[params.way]); readout('time', `${format(t, 0)} s`);
        readout('result', params.way === 'conduction' ? `${labels.copper}: ${format(20 + 180 * rod(RODS[0][2], 0.15), 0)} °C, ${labels.wood}: ${format(20 + 180 * rod(RODS[3][2], 0.15), 0)} °C` : params.way === 'convection' ? labels.up : `${labels.black}: ${format(black(), 0)} °C, ${labels.silver}: ${format(silver(), 0)} °C`);
    }
    describe();
    const views = {
        conduction(ctx, width, height) {
            const [left, long] = [width * 0.2, width * 0.72];
            RODS.forEach(([name, , alpha], i) => {
                const y = height * (0.13 + i * 0.185);
                flame(ctx, left - 12, y + 26, 34, clock);
                for (let k = 0; k < 30; k++) rect(ctx, left + (long * k) / 30, y, long / 30 + 1, 17, shade(rod(alpha, (k / 30) * 0.3)));
                text(ctx, labels[name], left + long, y - 10, { align: 'right', size: 12.5 });
                [0.35, 0.65, 0.95].forEach((k) => { const melted = rod(alpha, k * 0.3) > 0.2; if (!melted) circle(ctx, left + long * k, y + 23, 5, '#F1E6CF'); else circle(ctx, left + long * k, y + 29 + Math.min(12, t * 0.2), 3, 'rgba(241, 230, 207, .6)'); });
            });
            text(ctx, labels.wax, 14, height - 62, { align: 'left', size: 12, color: colors.muted });
        },
        convection(ctx, width, height) {
            const [w, h] = [Math.min(width * 0.66, 330), height * 0.6];
            const [x, y] = [width / 2 - w / 2, 20];
            const surface = beaker(ctx, x, y, w, h, 0.86, 'rgba(90, 169, 255, .3)');
            const [cx, cy, rx, ry] = [x + w / 2, (surface + y + h) / 2, w * 0.23, (y + h - surface) * 0.38];
            const speed = Math.min(1, t / 20);
            [-1, 1].forEach((side) => { for (let i = 0; i < 26; i++) { const a = (i / 26) * Math.PI * 2 + clock * 0.9 * speed; const ring = 0.45 + ((i * 7) % 10) / 16; const px = cx + side * (rx - Math.cos(a) * rx * ring); const py = cy + Math.sin(a) * -ry * ring; const warm = Math.max(0, Math.cos(a)) * 0.7 + 0.15 + Math.sin(a) * 0.2; circle(ctx, px, py, 4.5, shade(warm * speed)); } });
            flame(ctx, cx, y + h + 50, 42, clock);
            text(ctx, labels.hot, cx, surface + 16, { size: 12, color: colors.orange }); text(ctx, labels.cold, x + 10, cy, { size: 12, align: 'left', color: colors.cyan });
        },
        radiation(ctx, width, height) {
            const y = height * 0.42;
            circle(ctx, width / 2, y, 24, '#FFD766'); circle(ctx, width / 2, y, 36, 'rgba(255, 215, 102, .25)');
            [[-1, '#1B1E2E', black(), 'black'], [1, '#DDE4F2', silver(), 'silver']].forEach(([side, color, temp, name]) => {
                const x = width / 2 + side * width * 0.32;
                for (let i = 0; i < 5; i++) { const ry = y + (i - 2) * 22; const from = width / 2 + side * 40; const to = x - side * 36; line(ctx, Array.from({ length: 25 }, (_, k) => [from + ((to - from) * k) / 24, ry + Math.sin(k * 1.1 - clock * 8 * side) * 4]), 'rgba(255, 159, 85, .7)', 2); if (name === 'silver') line(ctx, [[to, ry], [to - side * 34, ry - 24]], 'rgba(255, 209, 92, .6)', 1.5, [4, 4]); }
                rect(ctx, x - 32, y - 62, 64, 124, color, { radius: 8, stroke: '#8E99C7' });
                text(ctx, `${format(temp, 0)} °C`, x, y + 84, { size: 16, weight: 800, color: name === 'black' ? colors.orange : colors.cyan }); text(ctx, labels[name], x, y - 78, { size: 12.5 });
            });
        },
    };
    return { change() { t = 0; describe(); }, action() { t = 0; describe(); }, step(dt) { clock += dt; t = Math.min(900, t + dt * 12); describe(); }, draw(ctx, width, height) { views[params.way](ctx, width, height); } };
}
