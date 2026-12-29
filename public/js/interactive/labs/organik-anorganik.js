/** Organik va anorganik moddalarni qizdirib solishtirish. [suyuqlanish, ko'mirlanish/yonish, rang]. */
const LIST = { sugar: [186, 210, '#FFFFFF', '#D08A2A'], paraffin: [55, 230, '#F0EEE4', '#EFE8C8'], citric: [153, 175, '#FDFDF5', '#E6C06A'], salt: [801, 9999, '#EEF2FB', '#DCE8FF'], sand: [1710, 9999, '#D9B36A', '#E8B070'] };
export default ({ params, labels, readout, info, optionLabel, format, rect, circle, flame, line, text, colors }) => {
    let clock = 0;
    const stage = () => { const [melt, burn] = LIST[params.substance]; return params.temperature >= burn ? 2 : params.temperature >= melt ? 1 : 0; };
    const refresh = () => {
        const [melt, burn] = LIST[params.substance];
        readout('kind', burn < 9000 ? labels.organic : labels.inorganic);
        readout('melting', `${melt} °C`);
        readout('state', labels.states[stage()]);
        info(optionLabel('substance'), labels.notes[params.substance]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const [, burn, cold, hot] = LIST[params.substance];
            const s = stage();
            const [x, y, r] = [w / 2, h * 0.48, Math.min(w * 0.23, h * 0.27)];
            const char = Math.min(1, Math.max(0, (params.temperature - burn) / 60));
            const fire = burn < 9000 && params.temperature > burn + 30;
            [-0.5, 0, 0.5].forEach((k) => flame(ctx, x + k * r, h * 0.86, r * (0.35 + params.temperature / 2600), clock + k * 3, params.temperature > 700 ? colors.blue : colors.orange));
            line(ctx, [[x + r * 0.9, y + r * 0.1], [x + r * 2.1, y - r * 0.25]], '#8A93AB', 9);
            ctx.save();
            ctx.beginPath(); ctx.ellipse(x, y, r, r * 0.52, 0, 0, Math.PI); ctx.closePath(); ctx.fillStyle = '#6C758F'; ctx.fill();
            ctx.restore();
            if (s === 0) for (let i = 0; i < 90; i++) { const a = ((i * 0.7549) % 1) * 2 - 1; rect(ctx, x + a * r * 0.78 - 4, y - ((i * 0.5698) % 1) * (1 - Math.abs(a)) * r * 0.5 - 4, 8, 8, cold, { radius: 2 }); } else {
                ctx.beginPath(); ctx.ellipse(x, y, r * 0.86, r * 0.16, 0, 0, 7); ctx.fillStyle = hot; ctx.fill();
                if (char) { ctx.globalAlpha = char; for (let i = 0; i < 26; i++) { const a = ((i * 0.7549) % 1) * 2 - 1; circle(ctx, x + a * r * 0.7, y - ((i * 0.5698) % 1) * (1 - Math.abs(a)) * r * 0.62 * (params.substance === 'paraffin' ? 0.1 : 1), r * 0.11, i % 3 ? '#17141A' : '#332B2E'); } ctx.globalAlpha = 1; }
                if (!char) circle(ctx, x - r * 0.3, y - r * 0.03, 6, 'rgba(255, 255, 255, .6)');
            }
            if (char) for (let i = 0; i < 22; i++) { const life = (clock * 0.25 + i * 0.29) % 1; ctx.globalAlpha = 0.35 * char * (1 - life); circle(ctx, x + Math.sin(i * 2 + clock) * r * 0.5, y - r * 0.3 - life * h * 0.34, 8 + life * 20, '#9298AC'); } ctx.globalAlpha = 1;
            if (fire) flame(ctx, x, y - r * 0.08, r * 0.9, clock, '#FFC04D');
            text(ctx, `${format(params.temperature, 0)} °C`, 22, 32, { size: 23, align: 'left', weight: 800, color: colors.orange });
            text(ctx, labels.states[s], 22, 60, { size: 15, align: 'left', color: s === 2 ? colors.red : colors.text });
        },
    };
};
