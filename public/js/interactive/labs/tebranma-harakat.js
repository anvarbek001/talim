/** Tebranma harakat: amplituda, davr, chastota va x(t) grafigi. */
export default ({ params, labels, readout, info, format, text, line, circle, arrow, ball, colors }) => {
    let clock = 0; const x = (t) => params.amplitude * Math.cos((2 * Math.PI * t) / params.period); const refresh = () => { readout('frequency', `${format(1 / params.period)} Hz`); readout('omega', `${format((2 * Math.PI) / params.period)} rad/s`); readout('speed', `${format((params.amplitude * 2 * Math.PI) / params.period, 1)} cm/s`); info(`x = ${params.amplitude} · cos(2πt / ${format(params.period, 1)})`, labels.note); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; readout('position', `${format(x(clock), 1)} cm`); },
        draw(ctx, w, h) {
            const [cx, cy] = [w * 0.17, h * 0.48]; const unit = (h * 0.33) / 20; const y = cy - x(clock) * unit; line(ctx, [[cx - 44, 16], [cx + 44, 16]], '#8FA0C8', 7); line(ctx, Array.from({ length: 23 }, (_, i) => [cx + (i === 0 || i === 22 ? 0 : i % 2 ? 14 : -14), 16 + ((y - 38) * i) / 22]), '#C9D3F5', 3); ball(ctx, cx, y, 22, colors.orange);
            [1, -1].forEach((s) => line(ctx, [[cx - 50, cy - s * params.amplitude * unit], [w - 20, cy - s * params.amplitude * unit]], 'rgba(255, 209, 92, .4)', 1.5, [6, 6])); line(ctx, [[cx - 50, cy], [w - 16, cy]], colors.axis, 1.5); const [l, r] = [w * 0.32, w - 24]; const span = 6; line(ctx, Array.from({ length: 160 }, (_, i) => { const back = (i / 159) * span; return [l + (i / 159) * (r - l), cy - x(clock - back) * unit]; }), colors.cyan, 3.5); line(ctx, [[cx + 22, y], [l, y]], colors.muted, 1.5, [4, 4]); circle(ctx, l, y, 6, colors.yellow);
            const one = (params.period / span) * (r - l); if (one < r - l) { const ty = cy + params.amplitude * unit + 24; arrow(ctx, l + 2, ty, l + one, ty, colors.green, 2.5); arrow(ctx, l + one, ty, l + 2, ty, colors.green, 2.5); text(ctx, `T = ${format(params.period, 1)} s`, l + one / 2, ty + 18, { size: 14, color: colors.green }); } arrow(ctx, cx - 40, cy, cx - 40, cy - params.amplitude * unit, colors.yellow, 3); text(ctx, 'A', Math.max(12, cx - 58), cy - (params.amplitude * unit) / 2, { size: 17, weight: 800, color: colors.yellow });
        },
    };
};
