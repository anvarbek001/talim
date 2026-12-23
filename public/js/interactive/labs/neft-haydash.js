/** Neftni haydash kolonnasi: fraksiyalar qaynash haroratiga qarab ajraladi. */
export default function refinery({ params, labels, readout, colors, line, circle, text, rect, flame }) {
    /* [pastki va yuqori qaynash chegarasi °C, uglerod atomlari, rang] — baland tokchadan pastga. */
    const CUTS = [[-160, 40, 'C₁–C₄', '#9FE7FF'], [40, 180, 'C₅–C₁₂', '#FFE68A'], [180, 240, 'C₁₂–C₁₆', '#FFC45C'], [240, 350, 'C₁₆–C₂₀', '#E89345'], [350, 500, 'C₂₀+', '#6B4A3A']];
    const drops = Array.from({ length: 44 }, (_, i) => ({ cut: i % 5, k: Math.random(), side: Math.random() }));
    let clock = 0;
    const hot = (i) => CUTS[i][0] < params.temperature;
    function describe() {
        const i = Number(params.fraction);
        readout('boils', i === 0 ? labels.below : i === 4 ? '> 350 °C' : `${CUTS[i][0]}–${CUTS[i][1]} °C`);
        readout('carbon', CUTS[i][2]); readout('use', labels.uses[i]); readout('state', i === 4 || !hot(i) ? labels.stays : labels.rises);
    }
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; drops.forEach((d) => { d.k += dt * 0.28; if (d.k > 1) { d.k = 0; d.side = Math.random(); } }); },
        draw(ctx, width, height) {
            const [x, top, w, h] = [width * 0.3, 26, Math.min(130, width * 0.3), height - 90];
            const tone = ctx.createLinearGradient(0, top, 0, top + h);
            tone.addColorStop(0, '#22365C'); tone.addColorStop(1, '#8A3B34');
            rect(ctx, x, top, w, h, tone, { radius: 20, stroke: '#C6D0E6', lineWidth: 3 });
            const level = (i) => top + h * (0.1 + i * 0.2);
            CUTS.forEach(([, , size, color], i) => {
                const y = level(i);
                const chosen = Number(params.fraction) === i;
                if (i < 4) { line(ctx, [[x + 5, y + 14], [x + w * 0.42, y + 14]], '#C6D0E6', 3); line(ctx, [[x + w * 0.58, y + 14], [x + w - 5, y + 14]], '#C6D0E6', 3); }
                const flows = i === 4 || hot(i);
                line(ctx, [[x + w, y + 8], [x + w + width * 0.08, y + 8]], flows ? color : '#4A5170', chosen ? 9 : 6);
                text(ctx, labels.names[i], x + w + width * 0.1, y, { align: 'left', size: Math.min(13.5, width * 0.036, (width - x - w - width * 0.1 - 6) / (labels.names[i].length * 0.58)), color: chosen ? colors.text : colors.muted, weight: chosen ? 800 : 600 });
                text(ctx, size, x + w + width * 0.1, y + 17, { align: 'left', size: 11, color: chosen ? color : colors.muted });
            });
            drops.forEach(({ cut, k, side }) => {
                if (cut < 4 && !hot(cut)) return;
                const [, , , color] = CUTS[cut];
                const [from, to] = [top + h * 0.88, level(cut) + 8];
                const rise = Math.min(1, k / 0.75);
                const px = x + w * (0.5 + Math.sin(k * 14 + side * 6) * 0.06 + (k > 0.75 ? ((k - 0.75) / 0.25) * 0.5 : 0));
                circle(ctx, px, from + (to - from) * rise, 4, color);
            });
            rect(ctx, 10, top + h * 0.78, x * 0.62, h * 0.2, '#3B3F55', { radius: 8 });
            flame(ctx, 10 + x * 0.31, top + h * 0.98, 26 + params.temperature / 14, clock);
            line(ctx, [[10 + x * 0.62, top + h * 0.86], [x, top + h * 0.86]], '#6B4A3A', 9);
            text(ctx, labels.furnace, 10 + x * 0.31, top + h * 0.73, { size: 12, color: colors.orange });
            text(ctx, `${params.temperature} °C`, 10 + x * 0.31, top + h * 0.66, { size: 14 });
        },
    };
}
