/** Noma'lum moddani aniqlash: to'rt probirkaga birin-ketin reaktiv tomiziladi. */
const TUBES = { a: 'hcl', b: 'naoh', c: 'na2so4', d: 'na2co3' };
/** Reaktiv → modda → [eritma rangi, cho'kma, gaz, izoh kaliti]. */
const SEEN = {
    litmus: { hcl: ['#E5484D', 0, 0, 'red'], naoh: ['#4A6BE8', 0, 0, 'blue'], na2so4: ['#9A6BD0', 0, 0, 'violet'], na2co3: ['#4A6BE8', 0, 0, 'blue'] },
    acid: { hcl: ['#A9C4F2', 0, 0, 'nothing'], naoh: ['#A9C4F2', 0, 0, 'nothing'], na2so4: ['#A9C4F2', 0, 0, 'nothing'], na2co3: ['#A9C4F2', 0, 1, 'gas'] },
    barium: { hcl: ['#A9C4F2', 0, 0, 'nothing'], naoh: ['#A9C4F2', 0, 0, 'nothing'], na2so4: ['#C9D6F2', 1, 0, 'white'], na2co3: ['#C9D6F2', 1, 0, 'white'] },
    silver: { hcl: ['#C9D6F2', 1, 0, 'white'], naoh: ['#B9A58F', 2, 0, 'brown'], na2so4: ['#A9C4F2', 0, 0, 'nothing'], na2co3: ['#D9D3B0', 3, 0, 'yellow'] },
};
export default ({ params, labels, readout, info, optionLabel, rect, line, circle, text, colors }) => {
    let [clock, t] = [0, 0];
    const refresh = () => {
        const seen = SEEN[params.reagent][TUBES[params.tube]];
        readout('sign', labels.signs[seen[3]]);
        readout('answer', params.reveal ? labels.answers[TUBES[params.tube]] : '?');
        info(`${optionLabel('tube')} + ${optionLabel('reagent')}`, params.reveal ? labels.why[TUBES[params.tube]] : labels.signs[seen[3]]);
    };
    refresh();
    return {
        change(id) { if (id !== 'reveal') t = 0; refresh(); },
        step(dt) { clock += dt; t += dt; },
        draw(ctx, w, h) {
            const step = w / 4;
            const tw = Math.min(step * 0.42, 64);
            const [top, tall] = [h * 0.27, h * 0.5];
            rect(ctx, w * 0.04, top + tall * 0.4, w * 0.92, 14, '#8A5A30', { radius: 5 });
            Object.entries(TUBES).forEach(([id, kind], i) => {
                const x = step * (i + 0.5);
                const on = id === params.tube;
                const [tint, sediment, gas] = on ? SEEN[params.reagent][kind] : ['#A9C4F2', 0, 0];
                const run = on ? Math.min(1, Math.max(0, (t - 1.2) / 1.5)) : 0;
                const level = top + tall * 0.36;
                rect(ctx, x - tw / 2, level, tw, tall * 0.64, 'rgba(169, 196, 242, .4)', { radius: [0, 0, tw / 2, tw / 2] });
                if (run) { ctx.globalAlpha = run * 0.75; rect(ctx, x - tw / 2, level, tw, tall * 0.64, tint, { radius: [0, 0, tw / 2, tw / 2] }); ctx.globalAlpha = 1; }
                if (sediment) for (let k = 0; k < 44 * run; k++) { const fall = Math.min(1, run * 1.6 - k / 44); const a = ((k * 0.7549) % 1) * 2 - 1; if (fall > 0) circle(ctx, x + a * tw * 0.36 * (1 - fall * 0.2), level + 6 + fall * (tall * 0.6 - 10 - (k % 8) * 4), 4, ['', '#FFFFFF', '#5A3E2B', '#F0E39A'][sediment]); }
                if (gas && run) for (let k = 0; k < 16; k++) { const life = (clock * 0.7 + k * 0.3) % 1; circle(ctx, x + Math.sin(k * 2.3) * tw * 0.32, top + tall * 0.96 - life * tall * 0.6, 3 + (k % 3), 'rgba(255, 255, 255, .3)', '#FFFFFF'); }
                line(ctx, [[x - tw / 2 - 4, top], [x - tw / 2, top + 4], [x - tw / 2, top + tall - tw / 2]], '#DCE6FF', 2.5);
                line(ctx, [[x + tw / 2 + 4, top], [x + tw / 2, top + 4], [x + tw / 2, top + tall - tw / 2]], '#DCE6FF', 2.5);
                ctx.beginPath(); ctx.arc(x, top + tall - tw / 2, tw / 2, 0, Math.PI); ctx.strokeStyle = '#DCE6FF'; ctx.lineWidth = 2.5; ctx.stroke();
                text(ctx, params.reveal ? labels.answers[kind] : String(i + 1), x, top + tall + 26, { size: 17, weight: 800, color: on ? colors.yellow : colors.muted });
                if (on) {
                    const y = top - 24;
                    rect(ctx, x - 6, y - 38, 12, 44, 'rgba(220, 230, 255, .35)', { radius: 5, stroke: '#DCE6FF' });
                    rect(ctx, x - 11, y - 60, 22, 24, '#C2453B', { radius: 9 });
                    if (t < 1.6) { const drop = (t * 1.6) % 1; circle(ctx, x, y + 8 + drop * (level - y - 8), 5, colors.cyan); }
                }
            });
        },
    };
};
