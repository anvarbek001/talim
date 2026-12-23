/** Paskal qonuni va gidravlik press: kichik porshendagi kuch kattasida ortadi. */
export default function hydraulic({ params, labels, readout, format, colors, line, circle, text, rect, arrow }) {
    let clock = 0;
    let push = 0;
    const solve = () => ({ pressure: params.force / (params.small / 1e4), output: (params.force * params.large) / params.small });
    const describe = () => { const { pressure, output } = solve(); readout('pressure', `${format(pressure / 1000, 1)} kPa`); readout('output', `${format(output, 0)} N`); readout('lift', `${format(output / 9.81, 0)} kg`); readout('gain', `${format(params.large / params.small, 1)} ×`); readout('path', `10 cm → ${format((10 * params.small) / params.large, 2)} cm`); };
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; push = (Math.sin(clock * 1.1 - Math.PI / 2) + 1) / 2; },
        draw(ctx, width, height) {
            const { output } = solve();
            const unit = Math.min(width, 640) * 0.021;
            const [w1, w2] = [Math.sqrt(params.small) * unit, Math.sqrt(params.large) * unit];
            const [x1, x2] = [width * 0.2, width * 0.66];
            const base = height * 0.76;
            const level = height * 0.5;
            const travel = height * 0.13;
            const y1 = level - travel / 2 + push * travel;
            const y2 = level + 6 - push * travel * (params.small / params.large);
            const liquid = 'rgba(90, 169, 255, .5)';
            rect(ctx, x1 - w1 / 2, base - 2, x2 + w2 / 2 - x1 + w1 / 2, 26, liquid, { radius: 6 });
            rect(ctx, x1 - w1 / 2, y1, w1, base - y1, liquid); rect(ctx, x2 - w2 / 2, y2, w2, base - y2, liquid);
            [[x1, w1], [x2, w2]].forEach(([x, w]) => { line(ctx, [[x - w / 2, height * 0.32], [x - w / 2, base]], colors.text, 2.5); line(ctx, [[x + w / 2, height * 0.32], [x + w / 2, base]], colors.text, 2.5); });
            for (let i = 0; i < 26; i++) { const a = i * 2.4; const inside = i < 8 ? [x1 + Math.cos(a) * w1 * 0.3, y1 + 14 + ((i * 17) % Math.max(1, base - y1 - 10))] : [x2 + Math.cos(a) * w2 * 0.4, y2 + 14 + ((i * 23) % Math.max(1, base - y2 - 10))]; circle(ctx, ...inside, 2.2, 'rgba(255, 255, 255, .55)'); }
            rect(ctx, x1 - w1 / 2 + 1, y1 - 12, w1 - 2, 12, '#C6D0E6'); rect(ctx, x2 - w2 / 2 + 1, y2 - 14, w2 - 2, 14, '#C6D0E6');
            line(ctx, [[x1, y1 - 12], [x1, y1 - 44]], '#C6D0E6', 6);
            arrow(ctx, x1, y1 - 92, x1, y1 - 48, colors.green, 5); text(ctx, `${params.force} N`, x1, y1 - 104, { size: 13.5, color: colors.green });
            // Avtomobil
            const s = Math.min(1.1, Math.max(0.62, w2 / 110));
            const cy = y2 - 14;
            rect(ctx, x2 - 46 * s, cy - 30 * s, 92 * s, 20 * s, colors.red, { radius: 7 }); rect(ctx, x2 - 26 * s, cy - 48 * s, 52 * s, 20 * s, '#FF9C9C', { radius: [9, 9, 0, 0] });
            [-26, 26].forEach((d) => circle(ctx, x2 + d * s, cy - 9 * s, 9 * s, '#10142A', '#C6D0E6', 2.5));
            text(ctx, `${format(output, 0)} N`, x2, cy - 64 * s, { size: 13.5, color: colors.yellow });
            text(ctx, `S₁ = ${params.small} cm²`, x1, base + 40, { size: 12, color: colors.muted }); text(ctx, `S₂ = ${params.large} cm²`, x2 - 20, base + 40, { size: 12, color: colors.muted });
        },
    };
}
