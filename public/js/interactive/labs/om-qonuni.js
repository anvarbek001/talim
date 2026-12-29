/** Om qonuni: tok kuchi kuchlanishga to'g'ri, qarshilikka teskari proporsional. */
export default ({ params, labels, readout, info, format, text, line, circle, arrow, shape, axes, colors }) => {
    let [clock, flow] = [0, 0]; const current = () => params.voltage / params.resistance; const refresh = () => { readout('current', `${format(current())} A`); readout('voltage', `${format(params.voltage, 1)} V`); readout('resistance', `${params.resistance} Ω`); info(`I = U / R = ${format(params.voltage, 1)} / ${params.resistance} = ${format(current())} A`, labels.note); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; flow += dt * current() * 0.14; },
        draw(ctx, w, h) {
            const [l, r, y] = [w * 0.05, w * 0.47, h * 0.42]; const tall = h * 0.24; const neck = tall * (0.95 - (params.resistance / 50) * 0.72); const mid = (l + r) / 2; const push = params.voltage / 24;
            shape(ctx, [[l, y - tall / 2], [mid - 34, y - tall / 2], [mid - 14, y - neck / 2], [mid + 14, y - neck / 2], [mid + 34, y - tall / 2], [r, y - tall / 2], [r, y + tall / 2], [mid + 34, y + tall / 2], [mid + 14, y + neck / 2], [mid - 14, y + neck / 2], [mid - 34, y + tall / 2], [l, y + tall / 2]], 'rgba(227, 154, 98, .25)', '#E39A62', 3);
            for (let i = 0; i < 36; i++) { const k = (((i * 0.7549 + flow) % 1) + 1) % 1; const x = l + k * (r - l); const near = Math.max(0, 1 - Math.abs(x - mid) / 40); const half = (tall * (1 - near) + neck * near) / 2 - 7; circle(ctx, x, y + (((i * 0.5698) % 1) * 2 - 1) * half, 5, colors.cyan); } arrow(ctx, l, y - tall / 2 - 26, l + 24 + push * (r - l - 24), y - tall / 2 - 26, colors.red, 6); text(ctx, `U = ${format(params.voltage, 1)} V`, l, y - tall / 2 - 50, { size: 16, align: 'left', weight: 800, color: colors.red }); text(ctx, `R = ${params.resistance} Ω`, mid, y + tall / 2 + 28, { size: 16, weight: 800, color: colors.orange });
            const at = axes(ctx, [w * 0.58, 46, w - 22, h - 96], { x: 'U, V', y: 'I, A', maxX: 24, maxY: 5 }); [5, 10, 25, 50].forEach((ohm) => { const end = Math.min(24, ohm * 5); line(ctx, [at(0, 0), at(end, end / ohm)], 'rgba(142, 153, 199, .35)', 1.5); }); const end = Math.min(24, params.resistance * 5); line(ctx, [at(0, 0), at(end, end / params.resistance)], colors.green, 3.5); const [px, py] = at(params.voltage, Math.min(5, current())); line(ctx, [[px, h - 96], [px, py], [w * 0.58, py]], colors.muted, 1.5, [4, 4]); circle(ctx, px, py, 7 + Math.sin(clock * 4), colors.yellow); text(ctx, `I = ${format(current())} A`, w * 0.4, h - 34, { size: 19, weight: 800, color: colors.yellow });
        },
    };
};
