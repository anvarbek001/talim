/** To'g'ri burchakli parallelepiped hajmi: qavatma-qavat birlik kubchalar bilan to'ldiriladi. */
export default ({ params, labels, readout, info, text, line, shape, space, colors }) => {
    let [clock, turn] = [0, 0.7]; const refresh = () => { const { a, b, c } = params; readout('volume', `${a} · ${b} · ${c} = ${a * b * c} cm³`); readout('layer', `${a} · ${b} = ${a * b}`); readout('surface', `${2 * (a * b + b * c + a * c)} cm²`); info(a === b && b === c ? labels.cube : labels.box, labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > params.c + 6) clock = 0; },
        draw(ctx, w, h) {
            const { a, b, c } = params; turn = 0.75; const u = Math.min(w / ((a + b) * 0.95), h / ((a + b) * 0.5 + c * 1.25), 70); const at = space(w / 2, h * 0.44 + c * u * 0.4, u, turn, 0.5); const layers = Math.min(c, Math.floor(clock)); const face = (p, tint, edge = 'rgba(16, 20, 42, .55)') => shape(ctx, p.map(at), tint, edge, 1.2); const [p, q] = [a / 2, b / 2];
            for (let z = 0; z < layers; z++) { const lift = z + (z === layers - 1 ? Math.max(0, 1 - (clock - layers) * 2.4) : 0); for (let i = 0; i < a; i++) face([[i - p, q, lift], [i + 1 - p, q, lift], [i + 1 - p, q, lift + 1], [i - p, q, lift + 1]], `hsl(${206 + z * 8}, 70%, 52%)`); for (let j = 0; j < b; j++) face([[p, j - q, lift], [p, j + 1 - q, lift], [p, j + 1 - q, lift + 1], [p, j - q, lift + 1]], `hsl(${206 + z * 8}, 75%, 62%)`); if (z === layers - 1) for (let i = 0; i < a; i++) for (let j = 0; j < b; j++) face([[i - p, j - q, lift + 1], [i + 1 - p, j - q, lift + 1], [i + 1 - p, j + 1 - q, lift + 1], [i - p, j + 1 - q, lift + 1]], `hsl(${206 + z * 8}, 85%, 78%)`); }
            const box = [[-p, q], [p, q], [p, -q]]; [0, c].forEach((z) => line(ctx, box.map(([x, y]) => at([x, y, z])), '#DCE6FF', 2.5, z ? [6, 5] : [])); box.forEach(([x, y]) => line(ctx, [at([x, y, 0]), at([x, y, c])], '#DCE6FF', 2.5, [6, 5])); const [ax, ay] = at([0, q, 0]); const [bx, by] = at([p, 0, 0]); const [cx, cy] = at([-p, q, c / 2]); text(ctx, a, ax - 8, ay + 20, { size: 20, weight: 800, color: colors.cyan }); text(ctx, b, bx + 12, by + 20, { size: 20, weight: 800, color: colors.orange }); text(ctx, c, cx - 18, cy, { size: 20, weight: 800, color: colors.green }); text(ctx, `V = ${a * b} · ${layers} = ${a * b * layers} cm³`, w * 0.42, h - 32, { size: 23, weight: 800, color: colors.yellow });
        },
    };
};
