/** Ko'char va ko'chmas bloklar, polispast: kuchdan yutuq, yo'ldan yutqazish, FIK. */
export default function pulleys({ params, labels, readout, format, colors, line, circle, text, rect, arrow }) {
    let clock = 0;
    let up = 0;
    const ropes = () => ({ fixed: 1, moving: 2, four: 4 }[params.system]);
    const solve = () => { const load = (params.mass + (ropes() > 1 ? params.block : 0)) * 9.81; return { force: load / ropes(), useful: params.mass * 9.81 }; };
    const describe = () => { const { force, useful } = solve(); readout('force', `${format(force, 0)} N`); readout('weight', `${format(useful, 0)} N`); readout('rope', `${ropes()} m`); readout('efficiency', `${format((useful / (force * ropes())) * 100, 0)}%`); };
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; up = (1 - Math.cos(clock * 0.9)) / 2; },
        draw(ctx, width, height) {
            const n = ropes();
            const s = Math.min(1.2, height / 420);
            const r = 24 * s;
            const [x, top] = [width * 0.45, 24];
            rect(ctx, width * 0.12, top - 14, width * 0.72, 14, '#8E99C7', { radius: 3 });
            const y1 = top + r + 16;
            const rise = up * height * 0.2;
            const load = height * 0.72 - rise;
            const wheel = (cx, cy, radius, turn) => { circle(ctx, cx, cy, radius, '#3B4470', '#C6D0E6', 3); for (let i = 0; i < 3; i++) { const a = turn + (i * Math.PI * 2) / 3; line(ctx, [[cx, cy], [cx + Math.cos(a) * radius * 0.8, cy + Math.sin(a) * radius * 0.8]], '#8E99C7', 2); } circle(ctx, cx, cy, 4, colors.yellow); };
            const side = 34 + Math.cbrt(params.mass) * 8;
            const hand = Math.min(height - 80, y1 + height * 0.18 + rise * n * 0.4);
            let handX = x + r;
            const spin = -rise * 0.05;
            if (n === 1) {
                line(ctx, [[x - r, y1], [x - r, load]], colors.yellow, 3); line(ctx, [[x + r, y1], [x + r, hand]], colors.yellow, 3); line(ctx, [[x, top], [x, y1]], '#C6D0E6', 4); wheel(x, y1, r, spin);
                rect(ctx, x - r - side / 2, load, side, side, colors.orange, { radius: 5 }); text(ctx, `${params.mass} kg`, x - r, load + side / 2, { size: 11.5, color: '#10142A', weight: 800 });
            } else {
                const y2 = load - r - 12;
                const pairs = n / 2;
                const fixed = Array.from({ length: pairs }, (_, i) => x + r + i * r * 2.3);
                const moving = Array.from({ length: pairs }, (_, i) => x + (i * r * 2.3));
                moving.forEach((mx, i) => { line(ctx, [[mx - r * 0.95, i === 0 ? top : y1], [mx - r * 0.95, y2]], colors.yellow, 3); line(ctx, [[mx + r * 0.95, y2], [mx + r * 0.95, y1]], colors.yellow, 3); });
                fixed.forEach((fx) => { line(ctx, [[fx + r * 0.5, top], [fx + r * 0.5, y1]], '#C6D0E6', 4); wheel(fx + r * 0.55, y1, r * 0.62, spin); });
                handX = fixed[pairs - 1] + r * 1.17;
                line(ctx, [[handX, y1], [handX, hand]], colors.yellow, 3);
                const middle = (moving[0] + moving[pairs - 1]) / 2;
                rect(ctx, moving[0] - 6, y2 + 4, moving[pairs - 1] - moving[0] + 12, 7, '#C6D0E6', { radius: 3 });
                moving.forEach((mx) => wheel(mx, y2, r * 0.95, spin));
                line(ctx, [[middle, y2 + 8], [middle, load]], '#C6D0E6', 4);
                rect(ctx, middle - side / 2, load, side, side, colors.orange, { radius: 5 }); text(ctx, `${params.mass} kg`, middle, load + side / 2, { size: 11.5, color: '#10142A', weight: 800 });
            }
            arrow(ctx, handX, hand, handX, hand + 38, colors.green, 5);
            text(ctx, `F = ${format(solve().force, 0)} N`, Math.min(handX + 12, width - 92), hand + 22, { align: 'left', size: 13, color: colors.green });
            text(ctx, `${labels.strands}: ${n}`, 16, height - 30, { align: 'left', size: 12.5, color: colors.muted });
        },
    };
}
