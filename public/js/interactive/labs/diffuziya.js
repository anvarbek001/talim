/** Diffuziya: gaz, suyuqlik va qattiq jismda zarrachalarning aralashishi. */
export default function diffusion({ params, labels, readout, format, colors, line, circle, rect, axes, text }) {
    const N = 90;
    let parts = [];
    let history = [];
    let clock = 0;
    const reset = () => { parts = Array.from({ length: N }, (_, i) => ({ x: (i % 2 ? 0.52 : 0.02) + Math.random() * 0.46, y: Math.random(), kind: i % 2 })); history = []; clock = 0; describe(); };
    const mixed = () => { const over = parts.filter((p) => (p.kind ? p.x < 0.5 : p.x > 0.5)).length; return Math.min(1, (over / N) * 2); };
    const speed = () => ({ gas: 0.62, liquid: 0.17, solid: 0.012 }[params.medium] * Math.sqrt((params.temperature + 273) / 293) * (params.medium === 'gas' ? 1 : 1 + (params.temperature - 20) / 60));
    function describe() { readout('mixed', `${format(mixed() * 100, 0)}%`); readout('time', labels.times[params.medium]); readout('example', labels.examples[params.medium]); }
    reset();
    return {
        change(id) { if (id === 'medium') reset(); else describe(); },
        action: reset,
        step(dt) {
            if (params.wall) return;
            clock += dt;
            const s = Math.max(0.001, speed()) * Math.sqrt(dt);
            parts.forEach((p) => { p.x = Math.abs(p.x + (Math.random() - 0.5) * s); p.y = Math.abs(p.y + (Math.random() - 0.5) * s * 1.6); if (p.x > 1) p.x = 2 - p.x; if (p.y > 1) p.y = 2 - p.y; });
            if (history.length < 600) history.push(mixed());
            describe();
        },
        draw(ctx, width, height) {
            const box = [18, 16, width - 36, height * 0.5];
            rect(ctx, ...box, 'rgba(142, 153, 199, .09)', { radius: 10, stroke: 'rgba(214, 224, 255, .6)' });
            const r = Math.min(7, width / 55);
            parts.forEach((p) => circle(ctx, box[0] + r + p.x * (box[2] - 2 * r), box[1] + r + p.y * (box[3] - 2 * r), r, p.kind ? colors.yellow : colors.blue));
            if (params.wall) rect(ctx, box[0] + box[2] / 2 - 3, box[1], 6, box[3], '#E8ECFF');
            const area = [48, height * 0.64, width - 24, height - 74];
            const at = axes(ctx, area, { x: labels.clock, y: `${labels.mixing}, %`, maxX: 600, maxY: 1 });
            text(ctx, '100', area[0] - 5, at(0, 1)[1], { size: 10.5, align: 'right', color: colors.muted });
            if (history.length > 1) line(ctx, history.map((v, i) => at(i, v)), colors.green, 2.5);
        },
    };
}
