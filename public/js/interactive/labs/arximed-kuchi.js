/** Arximed kuchi: jism suyuqlikka tashlanadi va muvozanatga keladi. */
export default function buoyancy({ params, labels, readout, format, colors, line, text, arrow }) {
    const G = 9.81;
    const LIQUID = { 1000: '70, 150, 240', 1200: '80, 190, 200', 920: '240, 200, 70', 13600: '175, 185, 205' };
    const BODY = { 600: '#B07A45', 917: '#CDEBFF', 2700: '#B9C4DA', 7800: '#7C8394' };
    /* depth — jism ostining sirtdan pastdagi chuqurligi, jism balandligi birligida. */
    let depth = -1.1;
    let velocity = 0;
    const FLOOR = 2.6;

    const ratio = () => Number(params.body) / Number(params.liquid);
    const part = () => Math.min(1, Math.max(0, depth));
    function describe() {
        const weight = (Number(params.body) * G * params.volume) / 1000;
        const share = Math.min(1, ratio());
        readout('weight', `${format(weight, 1)} N`);
        readout('state', ratio() < 1 ? labels.floats : labels.sinks);
        readout('submerged', `${format(share * 100, 0)}%`);
    }
    describe();

    return {
        change: describe,
        action() { depth = -1.1; velocity = 0; },
        step(dt) {
            const inside = part();
            const lift = inside / ratio();
            velocity += (9 * (1 - lift) - velocity * inside * 3.2) * dt;
            depth += velocity * dt;
            if (depth > FLOOR) { depth = FLOOR; velocity = 0; }
        },
        draw(ctx, width, height) {
            const half = Math.min(width * 0.36, 230);
            const [left, right] = [width / 2 - half, width / 2 + half];
            const size = 50 + Math.cbrt(params.volume) * 24;
            const bottom = height - 66;
            const surface = Math.max(height * 0.3, bottom - size * 2.6);
            const level = surface - part() * size * size * 0.35 / (half * 2);
            const tone = LIQUID[params.liquid];
            const bodyBottom = Math.min(bottom, level + (depth <= 1 ? depth * size : size + ((depth - 1) / (FLOOR - 1)) * (bottom - level - size)));
            const x = width / 2 - size / 2;
            ctx.fillStyle = BODY[params.body];
            ctx.fillRect(x, bodyBottom - size, size, size);
            ctx.fillStyle = `rgba(${tone}, .42)`;
            ctx.fillRect(left, level, right - left, bottom - level);
            line(ctx, [[left, level], [right, level]], `rgb(${tone})`, 2);
            line(ctx, [[left, surface - 36], [left, bottom], [right, bottom], [right, surface - 36]], colors.text, 4);

            const weight = (Number(params.body) * G * params.volume) / 1000;
            const force = (Number(params.liquid) * G * params.volume * part()) / 1000;
            const settledOnFloor = depth >= FLOOR;
            const unit = Math.min(height * 0.2, 84) / Math.max(weight, force);
            const middle = bodyBottom - size / 2;
            const tag = (value, name) => `${name} = ${format(value, 1)} N`;
            arrow(ctx, width / 2 - 8, middle, width / 2 - 8, middle + weight * unit, colors.red, 4);
            text(ctx, tag(weight, 'mg'), width / 2 - 18, Math.min(middle + weight * unit, height - 14), { align: 'right', color: colors.red, size: 13 });
            if (force > 0.05) {
                arrow(ctx, width / 2 + 8, middle, width / 2 + 8, middle - force * unit, colors.green, 4);
                text(ctx, tag(force, 'F'), width / 2 + 18, middle - force * unit, { align: 'left', color: colors.green, size: 13 });
            }
            if (settledOnFloor && weight > force) arrow(ctx, width / 2 + 24, bottom, width / 2 + 24, bottom - (weight - force) * unit, colors.muted, 3);
            text(ctx, `ρ = ${params.liquid} kg/m³`, left + 10, bottom - 14, { align: 'left', size: 12 });
            text(ctx, params.body, width / 2, bodyBottom - size + 14, { size: 12, color: '#10142A', weight: 700 });
            readout('force', `${format(force, 1)} N`);
        },
    };
}
