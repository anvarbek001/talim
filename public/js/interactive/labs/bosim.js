/** Bosim: qattiq jism, suyuqlik ustuni va tutash idishlar. */
export default function pressure({ params, labels, readout, format, colors, line, circle, text, rect, arrow, note }) {
    const RHO = { water: [1000, 'rgba(90, 169, 255, .5)'], oil: [800, 'rgba(255, 209, 92, .5)'], mercury: [13600, 'rgba(214, 222, 240, .75)'] };
    let clock = 0;
    const kpa = (value) => (value >= 1000 ? `${format(value / 1000, 1)} kPa` : `${format(value, 0)} Pa`);
    function describe() {
        const rho = RHO[params.liquid][0];
        if (params.mode === 'solid') { const force = params.mass * 9.81; readout('pressure', kpa(force / (params.area / 1e4))); readout('formula', `p = F / S = ${format(force, 0)} N / ${format(params.area / 1e4, 4)} m²`); readout('note', labels.solidNote); }
        else if (params.mode === 'liquid') { readout('pressure', kpa(rho * 9.81 * params.depth)); readout('formula', `p = ρgh = ${rho} · 9.81 · ${format(params.depth, 1)}`); readout('note', labels.liquidNote); }
        else { const other = (params.depth * 1000) / rho; readout('pressure', kpa(1000 * 9.81 * params.depth)); readout('formula', `h₂ = ${format(params.depth, 1)} · 1000 / ${rho} = ${format(other, 2)} m`); readout('note', params.liquid === 'water' ? labels.equal : labels.unequal); }
    }
    describe();
    const views = {
        solid(ctx, width, height) {
            const p = (params.mass * 9.81) / (params.area / 1e4);
            const ground = height * 0.56;
            const sink = Math.min(height * 0.2, Math.sqrt(p) * 0.16);
            const w = Math.sqrt(params.area) * Math.min(width, height) * 0.017;
            const x = width / 2;
            rect(ctx, 0, ground, width, height - ground, '#C9A76B');
            for (let i = 0; i < 90; i++) circle(ctx, (i * 73) % width, ground + 8 + ((i * 41) % (height - ground)), 1.6, 'rgba(90, 60, 20, .45)');
            rect(ctx, x - w / 2 - 2, ground, w + 4, sink, '#8A6C3C');
            const side = 40 + Math.cbrt(params.mass) * 11;
            rect(ctx, x - w / 2, ground + sink - 34, w, 34, '#8E99C7', { radius: 3 });
            rect(ctx, x - side / 2, ground + sink - 34 - side, side, side, colors.orange, { radius: 6 });
            text(ctx, `${params.mass} kg`, x, ground + sink - 34 - side / 2, { color: '#10142A', weight: 800 });
            for (let i = 0; i < 5; i++) arrow(ctx, x - w / 2 + (w * (i + 0.5)) / 5, ground + sink + 4, x - w / 2 + (w * (i + 0.5)) / 5, ground + sink + 14 + Math.min(44, Math.sqrt(p) * 0.09), colors.red, 2);
            text(ctx, `S = ${params.area} cm²`, x + Math.max(w, side) / 2 + 12, ground + sink - 16, { align: 'left', size: 12 });
        },
        liquid(ctx, width, height) {
            const [x, y, w, h] = [width * 0.16, 30, width * 0.52, height - 96];
            rect(ctx, x, y, w, h, RHO[params.liquid][1], { radius: [0, 0, 8, 8] });
            line(ctx, [[x, y - 16], [x, y + h], [x + w, y + h], [x + w, y - 16]], colors.text, 3);
            const at = y + (params.depth / 10) * (h - 16);
            const force = 8 + params.depth * 3.4;
            circle(ctx, x + w / 2, at, 13, '#1B2142', '#fff', 2);
            for (let i = 0; i < 8; i++) { const a = (i / 8) * Math.PI * 2; arrow(ctx, x + w / 2 + Math.cos(a) * (18 + force), at + Math.sin(a) * (18 + force), x + w / 2 + Math.cos(a) * 16, at + Math.sin(a) * 16, colors.red, 2); }
            line(ctx, [[x + w + 16, y], [x + w + 16, at]], colors.yellow, 2); text(ctx, `h = ${format(params.depth, 1)} m`, x + w + 24, (y + at) / 2, { align: 'left', size: 12.5, color: colors.yellow });
            [0.25, 0.55, 0.85].forEach((k) => { const reach = 14 + k * width * 0.2; ctx.beginPath(); ctx.moveTo(x, y + h * k); ctx.quadraticCurveTo(x - reach * 0.7, y + h * k, x - reach * 0.6, y + h * k + 34 + Math.sin(clock * 6) * 2); ctx.strokeStyle = RHO[params.liquid][1]; ctx.lineWidth = 5; ctx.stroke(); });
        },
        vessels(ctx, width, height) {
            const rho = RHO[params.liquid][0];
            const base = height * 0.7;
            const unit = (height * 0.52) / 13;
            const [h1, h2] = [params.depth, Math.min(13, (params.depth * 1000) / rho)];
            const pipes = [[width * 0.16, width * 0.12], [width * 0.4, width * 0.2], [width * 0.74, width * 0.1]];
            rect(ctx, width * 0.1, base, width * 0.76, 22, RHO.water[1], { radius: 8 });
            pipes.forEach(([x, w], i) => {
                const special = i === 2 && params.liquid !== 'water';
                const level = (special ? h2 : h1) * unit;
                rect(ctx, x, base - level, w, level + 2, special ? RHO[params.liquid][1] : RHO.water[1]);
                line(ctx, [[x, height * 0.12], [x, base]], colors.text, 2.5); line(ctx, [[x + w, height * 0.12], [x + w, base]], colors.text, 2.5);
                text(ctx, `${format(special ? h2 : h1, 1)} m`, x + w / 2, base - level - 12, { size: 12 });
            });
            line(ctx, [[width * 0.1, base - h1 * unit], [width * 0.88, base - h1 * unit]], colors.yellow, 1.2, [5, 5]);
            note(ctx, params.liquid === 'water' ? labels.equal : labels.unequal, width / 2, height - 66 + 2, width * 0.9, { size: 12 });
        },
    };
    return { change: describe, step(dt) { clock += dt; }, draw(ctx, width, height) { views[params.mode](ctx, width, height); } };
}
