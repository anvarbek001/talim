/** Impulsning saqlanishi: elastik va noelastik to'qnashuv. */
export default function collision({ params, labels, readout, format, colors, line, circle, text, arrow, rect }) {
    let t = 0;
    const after = () => { const { mass1: m1, mass2: m2, speed1: u1, speed2: u2 } = params; if (params.kind === 'inelastic') { const v = (m1 * u1 + m2 * u2) / (m1 + m2); return [v, v]; } return [((m1 - m2) * u1 + 2 * m2 * u2) / (m1 + m2), ((m2 - m1) * u2 + 2 * m1 * u1) / (m1 + m2)]; };
    const meets = () => params.speed1 > params.speed2;
    const energy = (a, b) => (params.mass1 * a * a + params.mass2 * b * b) / 2;
    function describe() { const [v1, v2] = meets() ? after() : [params.speed1, params.speed2]; readout('momentum', `${format(params.mass1 * params.speed1 + params.mass2 * params.speed2, 1)} ${labels.unit}`); readout('after', `${format(params.mass1 * v1 + params.mass2 * v2, 1)} ${labels.unit}`); readout('speeds', meets() ? `${format(v1, 1)} ${labels.and} ${format(v2, 1)} m/s` : labels.miss); readout('energy', `${format(energy(params.speed1, params.speed2), 1)} → ${format(energy(v1, v2), 1)} J`); readout('heat', `${format(energy(params.speed1, params.speed2) - energy(v1, v2), 1)} J`); }
    describe();
    const reset = () => { t = 0; describe(); };
    return {
        change: reset, action: reset,
        step(dt) { t += dt; if (t > 5) t = 0; },
        draw(ctx, width, height) {
            const y = height * 0.32;
            rect(ctx, 0, y + 2, width, 8, '#3B4470');
            const [r1, r2] = [params.mass1, params.mass2].map((m) => 12 + Math.cbrt(m) * 9);
            const hit = 2;
            const [v1, v2] = meets() ? after() : [params.speed1, params.speed2];
            const unit = (width * 0.4) / (Math.max(Math.abs(params.speed1), Math.abs(params.speed2), Math.abs(v1), Math.abs(v2), 1) * 2.4);
            const now = t - hit;
            const gap = params.kind === 'inelastic' && now > 0 && meets() ? 0.94 : 1;
            const pick = (u, v) => (now < 0 ? u : v);
            const x1 = width / 2 - r1 * gap + pick(params.speed1, v1) * now * unit; const x2 = width / 2 + r2 * gap + pick(params.speed2, v2) * now * unit;
            const draw = (x, r, m, color, v) => { circle(ctx, x, y - r + 2, r, color); text(ctx, `${m}`, x, y - r + 2, { color: '#10142A', weight: 800 }); if (Math.abs(v) > 0.05) arrow(ctx, x, y - 2 * r - 12, x + v * 9 + Math.sign(v) * 8, y - 2 * r - 12, colors.green, 3); };
            if (meets()) { draw(x1, r1, params.mass1, colors.orange, pick(params.speed1, v1)); draw(x2, r2, params.mass2, colors.blue, pick(params.speed2, v2)); if (Math.abs(now) < 0.12) circle(ctx, width / 2, y - 14, 26, 'rgba(255, 209, 92, .5)'); } else { draw(width * 0.3 + (params.speed1 * t * unit) / 3, r1, params.mass1, colors.orange, params.speed1); draw(width * 0.7 + (params.speed2 * t * unit) / 3, r2, params.mass2, colors.blue, params.speed2); }
            const p = [params.mass1 * params.speed1, params.mass2 * params.speed2, params.mass1 * v1, params.mass2 * v2];
            const max = Math.max(1, Math.abs(p[0]) + Math.abs(p[1]), Math.abs(p[2]) + Math.abs(p[3]));
            const mid = width / 2;
            [[labels.before, p[0], p[1]], [labels.later, p[2], p[3]]].forEach(([name, a, b], i) => {
                const by = height * (0.5 + i * 0.19);
                const k = (width * 0.42) / max;
                text(ctx, name, 14, by - 12, { align: 'left', size: 12, color: colors.muted });
                line(ctx, [[mid, by - 6], [mid, by + 42]], colors.axis, 1.5);
                rect(ctx, a < 0 ? mid + a * k : mid, by, Math.abs(a) * k, 11, colors.orange, { radius: 3 }); rect(ctx, b < 0 ? mid + b * k : mid, by + 13, Math.abs(b) * k, 11, colors.blue, { radius: 3 });
                const sum = a + b; rect(ctx, sum < 0 ? mid + sum * k : mid, by + 26, Math.abs(sum) * k, 11, colors.green, { radius: 3 });
            });
            text(ctx, labels.legend, 14, height - 26, { align: 'left', size: 11.5, color: colors.green });
        },
    };
}
