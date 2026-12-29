/** Bo'lish: narsalar savatlarga teng taqsimlanadi, ortgani — qoldiq. */
export default ({ params, labels, readout, info, text, line, circle, colors }) => {
    let clock = 0; const q = () => Math.floor(params.total / params.groups); const rest = () => params.total % params.groups; const refresh = () => { const { total, groups } = params; readout('quotient', q()); readout('rest', rest()); readout('check', `${groups} · ${q()}${rest() ? ` + ${rest()}` : ''} = ${total}`); info(`${total} : ${groups} = ${q()}${rest() ? ` (${rest()})` : ''}`, rest() ? labels.rest : labels.even); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        action() { clock = 0; },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const { total, groups } = params; const r = Math.min(13, w * 0.021, h * 0.022); const box = (w * 0.94) / groups; const by = h * 0.72; const depth = h * 0.3; const start = (i) => [w * 0.5 + ((i % 15) - 7) * r * 2.4, h * 0.08 + Math.floor(i / 15) * r * 2.5]; const per = Math.max(1, Math.floor((box - 16) / (r * 2.2))); const pace = Math.max(0.05, Math.min(0.22, 7 / total));
            for (let g = 0; g < groups; g++) { const x = w * 0.03 + g * box; line(ctx, [[x + 5, by - depth], [x + 9, by], [x + box - 9, by], [x + box - 5, by - depth]], '#C98B4A', 4); }
            let landed = 0; for (let i = 0; i < total; i++) { const [sx, sy] = start(i); const extra = i >= q() * groups; const g = i % groups; const n = Math.floor(i / groups); const x = w * 0.03 + g * box + box / 2 + ((n % per) - (Math.min(per, q()) - 1) / 2) * r * 2.2; const y = by - r - 4 - Math.floor(n / per) * r * 2.2; const k = extra ? 0 : Math.max(0, Math.min(1, (clock - 0.5 - i * pace) / 0.6)); if (k === 1) landed++; circle(ctx, sx + (x - sx) * k, sy + (y - sy) * k - Math.sin(k * Math.PI) * 20, r, extra && clock > 0.5 + total * pace ? colors.red : colors.green); }
            const each = Math.floor(landed / groups); for (let g = 0; g < groups; g++) text(ctx, each + (g < landed % groups ? 1 : 0), w * 0.03 + (g + 0.5) * box, by + 20, { size: 18, weight: 800, color: colors.yellow }); text(ctx, `${total} : ${groups} = ${q()}${rest() ? `  (${labels.word} ${rest()})` : ''}`, w * 0.42, h - 34, { size: 21, weight: 800 });
        },
    };
};
