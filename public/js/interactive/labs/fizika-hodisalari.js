/** Fizika nimani o'rganadi: olti xil tabiat hodisasi kichik sahnalarda. */
export default ({ params, labels, readout, info, optionLabel, text, line, circle, arrow, rect, shape, flame, ball, colors }) => {
    let clock = 0;
    const refresh = () => { readout('branch', labels.branches[params.kind]); readout('quantity', labels.quantities[params.kind]); info(optionLabel('kind'), labels.notes[params.kind]); };
    const scenes = {
        mechanical(ctx, w, h, s) {
            const t = (clock * 0.55) % 2; const k = t < 1 ? t : 2 - t; const x = w * (0.2 + 0.6 * k);
            const y = h * 0.72 - Math.abs(Math.sin(clock * 3.4)) * h * 0.42;
            line(ctx, [[w * 0.08, h * 0.72 + s * 0.16], [w * 0.92, h * 0.72 + s * 0.16]], '#5F8A5A', 6);
            ball(ctx, x, y, s * 0.15, colors.orange); arrow(ctx, x, y, x + (t < 1 ? 1 : -1) * s * 0.4, y, colors.cyan, 3);
        },
        heat(ctx, w, h, s) {
            const [x, y] = [w / 2, h * 0.5];
            rect(ctx, x - s * 0.35, y - s * 0.3, s * 0.7, s * 0.55, '#8FA0C8', { radius: [18, 18, 10, 10] }); line(ctx, [[x + s * 0.35, y - s * 0.02], [x + s * 0.56, y - s * 0.2]], '#8FA0C8', 14);
            for (let i = 0; i < 9; i++) { const life = (clock * 0.4 + i / 9) % 1; ctx.globalAlpha = (1 - life) * 0.5; circle(ctx, x + s * 0.58 + Math.sin(i * 2 + clock) * 8 + life * 24, y - s * 0.24 - life * h * 0.28, 6 + life * 16, '#E8F0FF'); }
            ctx.globalAlpha = 1; [-1, 0, 1].forEach((i) => flame(ctx, x + i * s * 0.2, y + s * 0.56, s * 0.26, clock + i));
        },
        electric(ctx, w, h, s) {
            [[-0.34, 0], [0, -0.08], [0.32, 0.02], [-0.12, 0.08], [0.16, 0.1]].forEach(([dx, dy]) => circle(ctx, w / 2 + dx * s, h * 0.26 + dy * s, s * 0.24, '#5C688F'));
            const flash = (clock * 0.8) % 1;
            if (flash < 0.45) { ctx.globalAlpha = 1 - flash * 2; line(ctx, [[0, 0], [-0.1, 0.2], [0.04, 0.22], [-0.08, 0.46], [0.02, 0.48], [-0.05, 0.72]].map(([dx, dy], i) => [w / 2 + (dx + Math.sin(i * 7 + Math.floor(clock * 0.8) * 3) * 0.06) * s, h * 0.38 + dy * (h * 0.62)]), '#FFF3B0', 5); ctx.globalAlpha = 1; }
            line(ctx, [[w * 0.1, h * 0.84], [w * 0.9, h * 0.84]], '#5F8A5A', 6);
        },
        light(ctx, w, h, s) {
            circle(ctx, w * 0.24, h * 0.3, s * (0.2 + Math.sin(clock * 2) * 0.008), '#FFD86B');
            for (let i = 0; i < 12; i++) { const a = (i * Math.PI) / 6 + clock * 0.2; line(ctx, [[w * 0.24 + Math.cos(a) * s * 0.26, h * 0.3 + Math.sin(a) * s * 0.26], [w * 0.24 + Math.cos(a) * s * 0.34, h * 0.3 + Math.sin(a) * s * 0.34]], '#FFD86B', 3); }
            ['#FF5B5B', '#FF9F55', '#FFE066', '#5FD38D', '#5AA9FF', '#5A6BFF', '#A06BFF'].forEach((tint, i) => { ctx.beginPath(); ctx.arc(w * 0.62, h * 0.82, s * (0.62 - i * 0.045), Math.PI, Math.PI * (1 + Math.min(1, ((clock * 0.35) % 1.6)))); ctx.strokeStyle = tint; ctx.lineWidth = s * 0.045; ctx.stroke(); });
        },
        sound(ctx, w, h, s) {
            const [x, y] = [w * 0.26, h * 0.5];
            shape(ctx, [[x - s * 0.22, y - s * 0.1], [x - s * 0.08, y - s * 0.1], [x + s * 0.1, y - s * 0.28], [x + s * 0.1, y + s * 0.28], [x - s * 0.08, y + s * 0.1], [x - s * 0.22, y + s * 0.1]], '#8FA0C8');
            for (let i = 0; i < 6; i++) { const life = (clock * 0.45 + i / 6) % 1; ctx.globalAlpha = 1 - life; ctx.beginPath(); ctx.arc(x, y, s * 0.2 + life * w * 0.52, -0.6, 0.6); ctx.strokeStyle = colors.cyan; ctx.lineWidth = 4; ctx.stroke(); }
            ctx.globalAlpha = 1;
        },
        magnetic(ctx, w, h, s) {
            const pull = Math.min(1, (clock * 0.4) % 1.5); const [x, y] = [w * 0.3, h * 0.45];
            rect(ctx, x - s * 0.4, y - s * 0.1, s * 0.3, s * 0.2, '#5A7BFF'); rect(ctx, x - s * 0.1, y - s * 0.1, s * 0.3, s * 0.2, '#FF6B6B');
            text(ctx, 'S', x - s * 0.25, y, { size: 20, weight: 800 }); text(ctx, 'N', x + s * 0.05, y, { size: 20, weight: 800 });
            for (let i = 0; i < 6; i++) { const far = x + s * 0.7 + (i % 3) * s * 0.16; const near = x + s * 0.24 + (i % 3) * 5; const px = far + (near - far) * pull ** 2; line(ctx, [[px, y - s * 0.12 + i * s * 0.05], [px + s * 0.2, y - s * 0.12 + i * s * 0.05]], '#C9D3E8', 4); }
        },
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) { scenes[params.kind](ctx, w, h - 30, Math.min(w * 0.55, h * 0.62)); },
    };
};
