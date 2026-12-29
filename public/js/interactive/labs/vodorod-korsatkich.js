/** pH shkalasi: H⁺ va OH⁻ ionlari nisbati, ko'paytmasi har doim 10⁻¹⁴. */
const THINGS = [[1.5, 0], [2.4, 1], [3, 2], [5.5, 3], [7, 4], [7.4, 5], [8.3, 6], [10, 7], [12.5, 8]];
const small = (n) => `10${[...String(Math.round(n * 10) / 10)].map((x) => ({ '-': '⁻', '.': '·' })[x] ?? '⁰¹²³⁴⁵⁶⁷⁸⁹'[x]).join('')}`;
export default ({ params, labels, readout, info, format, swarm, rect, circle, text, ball, colors }) => {
    let clock = 0;
    const crowd = swarm(48);
    const refresh = () => {
        const pH = params.ph;
        readout('h', `${small(-pH)} mol/L`); readout('oh', `${small(pH - 14)} mol/L`); readout('poh', format(14 - pH, 1));
        const near = THINGS.reduce((best, item) => (Math.abs(item[0] - pH) < Math.abs(best[0] - pH) ? item : best));
        info(labels.mediums[pH < 6.5 ? 0 : pH > 7.5 ? 2 : 1], `${labels.like}: ${labels.things[near[1]]} (pH ≈ ${near[0]}).`);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; crowd.step(dt, 0.13); },
        drag(x, y, w, h) { if (y > h * 0.55) { params.ph = Math.min(14, Math.max(0, Math.round(((x - 20) / (w - 40)) * 140) / 10)); refresh(); } },
        draw(ctx, w, h) {
            const pH = params.ph;
            const box = [20, 16, w - 40, h * 0.5];
            rect(ctx, ...box, `hsla(${pH * 20}, 72%, 52%, .28)`, { radius: 16, stroke: `hsl(${pH * 20}, 72%, 60%)` });
            const acid = Math.round(24 + (7 - pH) * 3.4);
            crowd.each([box[0] + 18, box[1] + 18, box[2] - 36, box[3] - 36], (_, x, y, i) => { const plus = i < acid; ball(ctx, x, y, plus ? 12 : 15, plus ? '#FF7A6B' : '#6FA8FF', ''); text(ctx, plus ? 'H⁺' : 'OH⁻', x, y, { size: 10, weight: 800, color: '#10142A' }); });
            const y = h * 0.66;
            const cell = (w - 40) / 14;
            for (let i = 0; i < 56; i++) rect(ctx, 20 + (cell * i) / 4, y, cell / 4 + 1, 26, `hsl(${(i / 4) * 20}, 76%, 55%)`);
            for (let i = 0; i <= 14; i++) text(ctx, String(i), 20 + cell * i, y + 41, { size: w > 560 ? 14 : 10, weight: i === 7 ? 800 : 500 });
            THINGS.forEach(([v]) => circle(ctx, 20 + cell * v, y - 9, 3.5, colors.muted));
            const x = 20 + cell * pH;
            circle(ctx, x, y + 13, 16 + Math.sin(clock * 4), '#FFFFFF', '#10142A', 3);
            text(ctx, format(pH, 1), x, y + 13, { size: 12, weight: 800, color: '#10142A' });
            text(ctx, '[H⁺] · [OH⁻] = 10⁻¹⁴', w / 2 - 20, h - 34, { size: 15, weight: 700, color: colors.yellow });
        },
    };
};
