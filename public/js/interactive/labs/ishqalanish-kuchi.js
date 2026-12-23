/** Ishqalanish: tinchlikdagi va sirpanish ishqalanishi, tortish kuchiga bog'liqlik. */
export default function friction({ params, labels, readout, format, colors, line, circle, text, rect, axes, arrow }) {
    /* [μ tinchlik, μ sirpanish, rang] */
    const SURFACE = { ice: [0.1, 0.03, '#BFE6FF'], wood: [0.5, 0.3, '#B98A5A'], asphalt: [0.8, 0.6, '#5A6385'], rubber: [1, 0.8, '#3B3F55'] };
    let v = 0;
    let x = 0;
    const normal = () => params.mass * 9.81;
    const limit = () => SURFACE[params.surface][0] * normal();
    const slide = () => SURFACE[params.surface][1] * normal();
    const moving = () => v > 0.01 || params.force > limit();
    const force = () => (moving() ? slide() : params.force);
    function describe() { readout('normal', `${format(normal(), 1)} N`); readout('friction', `${format(force(), 1)} N`); readout('limit', `${format(limit(), 1)} N`); readout('motion', moving() ? `${labels.slides}, a = ${format((params.force - slide()) / params.mass, 1)} m/s²` : labels.rest); }
    describe();
    return {
        change(id) { if (id !== 'force') v = 0; describe(); },
        step(dt) { if (moving()) { v = Math.max(0, Math.min(12, v + ((params.force - slide()) / params.mass) * dt)); x += v * dt; } describe(); },
        draw(ctx, width, height) {
            const ground = height * 0.38;
            const color = SURFACE[params.surface][2];
            rect(ctx, 0, ground, width, 22, color);
            const shift = (x * 60) % 26;
            for (let i = -1; i < width / 26 + 1; i++) line(ctx, [[i * 26 - shift, ground + 20], [i * 26 + 13 - shift, ground + 3]], 'rgba(16, 20, 42, .45)', 2);
            const side = 34 + Math.cbrt(params.mass) * 12;
            const cx = width * 0.45;
            rect(ctx, cx - side / 2, ground - side, side, side, colors.orange, { radius: 5 });
            text(ctx, `${params.mass} kg`, cx, ground - side / 2, { size: 12, color: '#10142A', weight: 800 });
            const scale = (width * 0.3) / 200;
            const long = (value) => (value > 0.5 ? 12 + value * scale : 0);
            arrow(ctx, cx + side / 2, ground - side / 2, cx + side / 2 + long(params.force), ground - side / 2, colors.green, 4);
            arrow(ctx, cx - side / 2, ground - 5, cx - side / 2 - long(force()), ground - 5, colors.red, 4);
            text(ctx, `F = ${params.force} N`, cx + side / 2 + 6, ground - side / 2 - 16, { align: 'left', size: 12.5, color: colors.green });
            text(ctx, `Fᵢ = ${format(force(), 0)} N`, cx - side / 2 - 6, ground - 24, { align: 'right', size: 12.5, color: colors.red });
            const area = [46, height * 0.6, width - 26, height - 74];
            const max = 200;
            const at = axes(ctx, area, { x: `${labels.pull}, N`, y: `${labels.friction}, N`, maxX: max, maxY: Math.max(20, limit() * 1.2) });
            const top = Math.min(max, limit());
            line(ctx, [at(0, 0), at(top, top)], colors.cyan, 3);
            if (limit() < max) line(ctx, [at(top, top), at(top, slide()), at(max, slide())], colors.cyan, 3);
            circle(ctx, ...at(params.force, force()), 6, colors.yellow, '#fff', 1.5);
        },
    };
}
