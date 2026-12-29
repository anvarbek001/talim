/** Faradey qonuni: ajralgan metall massasi tok kuchi va vaqtga proporsional. */
const METALS = { cu: [64, 2, '#D88A54', 'Cu²⁺', '#2F7BFF'], ag: [108, 1, '#DDE4F2', 'Ag⁺', '#C9D9F2'], zn: [65, 2, '#A9B4D0', 'Zn²⁺', '#C9D9F2'], au: [197, 3, '#F2C230', 'Au³⁺', '#F2D36A'] };
export default ({ params, labels, readout, info, optionLabel, format, rect, circle, line, text, ball, arrow, colors }) => {
    let clock = 0;
    const mass = () => { const [m, n] = METALS[params.metal]; return (m * params.current * params.time * 60) / (n * 96485); };
    const refresh = () => { const [m, n] = METALS[params.metal]; const q = params.current * params.time * 60; readout('charge', `${format(q, 0)} C`); readout('moles', `${format(q / 96485, 3)} mol e⁻`); readout('mass', `${format(mass(), 2)} g`); info(optionLabel('metal'), `m = ${m} · ${format(params.current, 1)} · ${format(params.time * 60, 0)} / (${n} · 96485) = ${format(mass(), 2)} g. ${labels.note}`); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const [, n, tint, ion, water] = METALS[params.metal];
            const [x, y, bw, bh] = [w * 0.14, h * 0.26, w * 0.62, h * 0.5];
            ctx.globalAlpha = 0.25; rect(ctx, x, y + bh * 0.14, bw, bh * 0.86, water, { radius: [0, 0, 14, 14] }); ctx.globalAlpha = 1;
            line(ctx, [[x, y], [x, y + bh], [x + bw, y + bh], [x + bw, y]], '#DCE6FF', 3);
            const [cx, ax] = [x + bw * 0.2, x + bw * 0.8];
            const [ey, eh] = [y - h * 0.08, bh * 0.84];
            line(ctx, [[cx, ey], [cx, 34], [w * 0.45 - 34, 34]], '#7F8AB0', 4); line(ctx, [[ax, ey], [ax, 34], [w * 0.45 + 34, 34]], '#7F8AB0', 4);
            rect(ctx, w * 0.45 - 36, 14, 72, 40, '#3D4C8A', { radius: 8, stroke: '#C9D3F5' }); text(ctx, `${format(params.current, 1)} A`, w * 0.45, 34, { size: 15, weight: 800 });
            const thick = Math.min(26, Math.sqrt(mass()) * 5.5);
            rect(ctx, cx - 9 - thick, y + bh * 0.16, 18 + thick * 2, eh - bh * 0.2 + thick * 0.4, tint, { radius: 6 + thick * 0.3 });
            rect(ctx, cx - 7, ey, 14, eh, '#59617A', { radius: 3 }); rect(ctx, ax - 9, ey, 18, eh, tint, { radius: 3 });
            text(ctx, '−', cx - 34, ey + 14, { size: 26, weight: 800, color: colors.blue }); text(ctx, '+', ax + 34, ey + 14, { size: 26, weight: 800, color: colors.red });
            const many = Math.round(5 + params.current * 1.6);
            for (let i = 0; i < many; i++) { const t = (clock * (0.05 + params.current * 0.022) + i / many) % 1; const px = ax - 16 - (ax - cx - 40 - thick) * t; const py = y + bh * (0.24 + ((i * 0.7549) % 1) * 0.6) + Math.sin(clock * 2 + i) * 5; ball(ctx, px, py, 13, tint, ''); text(ctx, ion, px, py, { size: 8.5, weight: 800, color: '#10142A' }); }
            for (let i = 0; i < 7; i++) { const t = (clock * (0.06 + params.current * 0.03) + i / 7) % 1; const px = ax - (ax - cx) * t; if (Math.abs(px - w * 0.45) > 40) circle(ctx, px, 34, 4.5, colors.cyan); }
            const sx = w * 0.87;
            rect(ctx, sx - 34, h * 0.34, 68, 44, '#0B1024', { radius: 8, stroke: colors.green }); text(ctx, `${format(mass(), 2)} g`, sx, h * 0.34 + 22, { size: 14, weight: 800, color: colors.green });
            text(ctx, `${format(params.time, 0)} ${labels.minute}`, sx, h * 0.34 + 62, { size: 13, color: colors.muted });
            text(ctx, `${ion} + ${n > 1 ? n : ''}e⁻ → ${ion.replace(/[⁰¹²³⁴-⁹⁺]+$/, '')}`, w * 0.42, h - 38, { size: 17, weight: 800, color: colors.yellow });
        },
    };
};
