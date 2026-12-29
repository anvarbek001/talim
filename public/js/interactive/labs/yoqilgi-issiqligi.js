/** Yoqilg'ining solishtirma yonish issiqligi: Q = q · m, shu issiqlik suvni isitadi. */
const FUELS = { wood: [10, '#A8743F'], coal: [30, '#3B3F4E'], petrol: [46, '#E0B23F'], gas: [44, '#7FC4FF'], hydrogen: [120, '#DCE6FF'] };
export default ({ params, labels, readout, info, format, text, circle, rect, beaker, flame, bars, colors }) => {
    let [clock, burnt, rest] = [0, 0, 0]; const heat = (k = 1) => FUELS[params.fuel][0] * 1000 * (params.mass / 1000) * k; const grow = (k = 1) => (heat(k) * params.share) / 100 / (4.2 * params.water);
    const refresh = () => { readout('heat', `${format(heat(), 0)} kJ`); readout('useful', `${format((heat() * params.share) / 100, 0)} kJ`); readout('water', `${format(Math.min(100, 20 + grow()), 0)} °C`); info(`q = ${FUELS[params.fuel][0]} MJ/kg`, 20 + grow() >= 100 ? labels.boils : labels.note); };
    refresh();
    return {
        change() { [burnt, rest] = [0, 0]; refresh(); },
        step(dt) { clock += dt; if (burnt < 1) burnt = Math.min(1, burnt + dt * 0.16); else if ((rest += dt) > 3) [burnt, rest] = [0, 0]; },
        draw(ctx, w, h) {
            const [x, tint, t] = [w * 0.34, FUELS[params.fuel][1], Math.min(100, 20 + grow(burnt))]; const [bw, bh, y] = [Math.min(w * 0.36, 210), h * 0.32, h * 0.12];
            beaker(ctx, x - bw / 2, y, bw, bh, 0.25 + params.water * 0.13, `hsla(${210 - (t - 20) * 0.5}, 75%, 58%, .6)`); if (t > 80) for (let i = 0; i < 10; i++) { const k = (clock * 0.7 + i * 0.37) % 1; circle(ctx, x - bw * 0.4 + ((i * 0.7549) % 1) * bw * 0.8, y + bh - 8 - k * bh * (0.2 + params.water * 0.12), 4 + k * 4, 'rgba(255, 255, 255, .5)'); }
            text(ctx, `${format(t, 0)} °C`, x, y + bh * 0.72, { size: 22, weight: 800 }); const fire = burnt < 1 ? 40 + FUELS[params.fuel][0] * 0.4 : 0; if (fire) [-1, 0, 1].forEach((i) => flame(ctx, x + i * 34, h * 0.72, fire + (i ? 0 : 18), clock + i, params.fuel === 'gas' || params.fuel === 'hydrogen' ? '#5A8CFF' : colors.orange));
            const pile = (1 - burnt) * 12; for (let i = 0; i < pile; i++) rect(ctx, x - 78 + (i % 6) * 26, h * 0.76 + Math.floor(i / 6) * 17, 23, 14, tint, { radius: 4 });
            const all = Object.entries(FUELS); bars(ctx, [w * 0.62, 60, w - 14, h - 96], all.map(([id, [q, c]]) => ({ label: w > 560 || id === params.fuel ? labels.short[id] : '', value: q, shown: String(q), color: id === params.fuel ? colors.yellow : c })), 125); text(ctx, 'q, MJ/kg', w * 0.8, 26, { size: 13, color: colors.muted });
        },
    };
};
