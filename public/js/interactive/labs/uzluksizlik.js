/** Uzluksizlik tenglamasi: S₁v₁ = S₂v₂, tor joyda suyuqlik tezroq oqadi. */
export default ({ params, labels, readout, info, format, text, line, circle, arrow, shape, colors }) => {
    let clock = 0; const v2 = () => (params.v1 * params.s1) / params.s2; const drops = Array.from({ length: 60 }, (_, i) => ({ x: (i * 0.7549) % 1, y: ((i * 0.5698) % 1) * 2 - 1 }));
    const width = (x) => { const k = Math.max(0, Math.min(1, x < 0.5 ? (x - 0.32) / 0.12 : (0.68 - x) / 0.12)); const s = k * k * (3 - 2 * k); return params.s1 + (params.s2 - params.s1) * s; }; const refresh = () => { readout('v2', `${format(v2(), 2)} m/s`); readout('flow', `${format(params.s1 * params.v1 * 0.1, 2)} l/s`); readout('ratio', `${format(params.s1 / params.s2, 2)}×`); info(`${params.s1} · ${format(params.v1, 1)} = ${params.s2} · ${format(v2(), 2)}`, params.s2 < params.s1 ? labels.narrow : params.s2 > params.s1 ? labels.wide : labels.same); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; drops.forEach((d) => { d.x = (d.x + (dt * params.v1 * params.s1 * 0.05) / width(d.x)) % 1; }); },
        draw(ctx, w, h) {
            const y = h * 0.4; const unit = (h * 0.27) / 40; const half = (x) => width(x) * unit; const xs = Array.from({ length: 61 }, (_, i) => i / 60); shape(ctx, [...xs.map((x) => [x * w, y - half(x)]), ...xs.toReversed().map((x) => [x * w, y + half(x)])], 'rgba(90, 169, 255, .28)', '#9FC0FF', 4);
            drops.forEach((d, i) => { const long = 6 + (params.v1 * params.s1 * 1.6) / width(d.x); const [px, py] = [d.x * w, y + d.y * (half(d.x) - 7)]; line(ctx, [[px - Math.min(60, long), py], [px, py]], i % 6 ? 'rgba(191, 227, 255, .55)' : colors.yellow, 3); circle(ctx, px, py, 3.5, i % 6 ? '#DCF0FF' : colors.yellow); }); [[0.16, params.v1, 'v₁', params.s1, 'S₁'], [0.5, v2(), 'v₂', params.s2, 'S₂']].forEach(([x, v, name, s, area]) => { const r = half(x); line(ctx, [[x * w, y - r], [x * w, y + r]], colors.green, 2.5, [6, 4]); const top = y - r - 18; arrow(ctx, x * w, top, Math.min(w - 20, x * w + 20 + v * 12), top, colors.red, 5); text(ctx, name, x * w - 16, top, { size: 17, weight: 800, color: colors.red }); text(ctx, `${area} = ${s} cm²`, x * w, y + Math.max(half(0.16), half(0.5)) + 20, { size: 15, color: colors.green }); }); text(ctx, 'S₁ · v₁ = S₂ · v₂', w * 0.42, h - 36, { size: 20, weight: 800, color: colors.yellow });
        },
    };
};
