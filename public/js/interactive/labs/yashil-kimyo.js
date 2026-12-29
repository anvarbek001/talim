/** Yashil kimyo: zavod chiqindisi, filtr va yomg'ir suvining kislotaliligi. */
export default ({ params, labels, readout, info, format, rect, circle, line, text, shape, colors }) => {
    let [clock, air] = [0, 0];
    const waste = () => params.production * (1 - params.filter / 100) * (params.clean ? 0.4 : 1);
    const pH = () => 5.6 - (waste() / 100) * 2.1;
    const refresh = () => { readout('waste', `${format(waste(), 0)} t`); readout('rain', format(pH(), 1)); const s = waste() < 15 ? 0 : waste() < 50 ? 1 : 2; readout('nature', labels.states[s][0]); info(labels.states[s][0], labels.states[s][1]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; air += (waste() / 100 - air) * dt * 0.8; },
        draw(ctx, w, h) {
            const ground = h * 0.74;
            const sky = ctx.createLinearGradient(0, 0, 0, ground);
            sky.addColorStop(0, `rgb(${60 + air * 50}, ${125 - air * 45}, ${200 - air * 120})`); sky.addColorStop(1, `rgb(${150 + air * 10}, ${200 - air * 70}, ${235 - air * 135})`);
            ctx.fillStyle = sky; ctx.fillRect(0, 0, w, ground);
            circle(ctx, w * 0.9, 44, 24, `rgba(255, 224, 120, ${1 - air * 0.6})`);
            rect(ctx, 0, ground, w, h - ground, `rgb(${70 + air * 60}, ${125 - air * 30}, ${64})`);
            const s = Math.min(w * 0.22, h * 0.32);
            const x = w * 0.06;
            rect(ctx, x, ground - s * 0.6, s, s * 0.6, '#8C6A5A'); shape(ctx, [[x, ground - s * 0.6], [x + s * 0.33, ground - s * 0.8], [x + s * 0.33, ground - s * 0.6], [x + s * 0.66, ground - s * 0.8], [x + s * 0.66, ground - s * 0.6], [x + s, ground - s * 0.8], [x + s, ground - s * 0.6]], '#73564A');
            const chimney = x + s * 1.14;
            rect(ctx, chimney - 14, ground - s * 1.35, 28, s * 1.35, '#A9B1C6');
            if (params.filter > 0) { rect(ctx, chimney - 21, ground - s * 1.1, 42, s * 0.34, '#4CAF7A', { radius: 5 }); text(ctx, `${format(params.filter, 0)}%`, chimney, ground - s * 0.93, { size: 12, weight: 800 }); }
            for (let i = 0; i < 34; i++) { const life = (clock * 0.12 + i / 34) % 1; ctx.globalAlpha = (1 - life) * Math.min(0.75, 0.06 + waste() / 110); circle(ctx, chimney + life * w * 0.55 + Math.sin(i * 2 + clock) * 9, ground - s * 1.4 - Math.sqrt(life) * h * 0.22, 9 + life * 30, '#4A4650'); } ctx.globalAlpha = 1;
            const cloudX = w * 0.7;
            [[-46, 6, 25], [-14, -7, 33], [24, -3, 30], [54, 8, 21]].forEach(([dx, dy, r]) => circle(ctx, cloudX + dx, h * 0.17 + dy, r, `rgb(${228 - air * 130}, ${235 - air * 135}, ${245 - air * 140})`));
            for (let i = 0; i < 40; i++) { const life = (clock * 0.7 + i * 0.137) % 1; const px = cloudX - 74 + ((i * 0.7549) % 1) * 148 - life * 12; const py = h * 0.22 + life * (ground - h * 0.22); line(ctx, [[px, py], [px - 2, py + 9]], `rgb(${120 + air * 125}, ${190 - air * 10}, ${255 - air * 190})`, 2); }
            [0.52, 0.66, 0.8].forEach((k, i) => { const [tx, tall] = [w * k, s * (0.62 + i * 0.08)]; rect(ctx, tx - 5, ground - tall * 0.5, 10, tall * 0.5, '#6B4A32'); const live = 1 - air; for (let n = 0; n < 16; n++) { if (n / 16 > live * 1.15 + 0.12) continue; circle(ctx, tx + Math.cos(n * 2.4) * tall * 0.24, ground - tall * 0.68 + Math.sin(n * 2.4) * tall * 0.24, tall * 0.13, `rgb(${70 + air * 110}, ${150 - air * 30}, 66)`); } if (live < 0.5) [-1, 1].forEach((side) => line(ctx, [[tx, ground - tall * 0.5], [tx + side * tall * 0.22, ground - tall * 0.85]], '#6B4A32', 3)); });
            text(ctx, `pH = ${format(pH(), 1)}`, cloudX, ground + 24, { size: 19, weight: 800, color: pH() > 5 ? colors.text : colors.yellow });
        },
    };
};
