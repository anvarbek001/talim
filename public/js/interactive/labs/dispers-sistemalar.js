/** Dispers sistemalar: zarracha o'lchami, yorug'lik nurining ko'rinishi (Tindal effekti) va cho'kish. */
const KIND = { solution: [1.6, 170, '#BFD8FF', 0, 0.04], colloid: [4, 130, '#FFE3A8', 0, 0.5], suspension: [8, 80, '#C08A52', 1, 0.7], emulsion: [9, 60, '#FFE27A', -1, 0.6] };
export default ({ params, labels, readout, info, optionLabel, circle, rect, line, text, beaker, colors }) => {
    let [clock, t] = [0, 0];
    const refresh = () => { readout('size', labels.facts[params.kind][0]); readout('beam', labels.facts[params.kind][1]); readout('settle', labels.facts[params.kind][2]); info(optionLabel('kind'), labels.notes[params.kind]); };
    refresh();
    return {
        change(id) { if (id === 'kind') t = 0; refresh(); },
        action() { t = 0; },
        step(dt) { clock += dt; t += dt; },
        draw(ctx, w, h) {
            const [r, n, tint, way, glow] = KIND[params.kind];
            const [bw, bh] = [Math.min(w * 0.5, 330), h * 0.68];
            const [x, y] = [w / 2 - bw / 2, 26];
            const top = beaker(ctx, x, y, bw, bh, 0.86, 'rgba(90, 169, 255, .24)');
            const mid = (top + y + bh) / 2;
            const settle = Math.min(1, Math.max(0, (t - 2) / 9));
            if (params.beam) {
                rect(ctx, 10, mid - 17, x - 34, 34, '#3D4C8A', { radius: 7, stroke: '#C9D3F5' });
                rect(ctx, x - 24, mid - 5, 24, 10, 'rgba(255, 90, 90, .5)');
                const shown = glow * (way ? 1 - settle * 0.85 : 1);
                ctx.fillStyle = `rgba(255, 70, 70, ${shown})`;
                ctx.beginPath(); ctx.moveTo(x, mid - 5); ctx.lineTo(x + bw, mid - 5 - shown * 9); ctx.lineTo(x + bw, mid + 5 + shown * 9); ctx.lineTo(x, mid + 5); ctx.fill();
                rect(ctx, x + bw, mid - 5, w - x - bw, 10, `rgba(255, 90, 90, ${0.55 - shown * 0.45})`);
            }
            for (let i = 0; i < n; i++) {
                const speed = 3 / r;
                const px = x + 12 + (((i * 0.7549) % 1) * (bw - 24)) + Math.sin(clock * speed * 1.4 + i * 2.7) * 9;
                const free = top + 12 + ((i * 0.5698) % 1) * (y + bh - top - 24) + Math.cos(clock * speed + i * 1.9) * 7;
                const layer = ((i * 0.77) % 1) * (way > 0 ? 26 : 34);
                const goal = way > 0 ? y + bh - 8 - layer : top + 8 + layer;
                const own = way ? Math.min(1, Math.max(0, settle * 1.7 - ((i * 0.13) % 1) * 0.7)) : 0;
                const size = r * (0.75 + (i % 4) * 0.16) * (way < 0 ? 1 + settle * 0.5 : 1);
                circle(ctx, px, free + (goal - free) * own, size, tint);
                if (params.beam && params.kind !== 'solution' && Math.abs(free + (goal - free) * own - mid) < 14) circle(ctx, px, free + (goal - free) * own, size + 1.5, '#FF8A8A');
            }
            line(ctx, [[x + 9, top], [x + bw - 9, top]], 'rgba(255, 255, 255, .35)', 1.5);
            text(ctx, optionLabel('kind'), w / 2, h - 34, { size: 17, weight: 800, color: colors.yellow });
        },
    };
};
