/** Hajm birliklari: 1 dm³ = 1 litr = 1000 cm³, idish kubchalar yoki suv bilan to'ladi. */
export default ({ params, labels, readout, info, format, text, line, shape, beaker, space, colors }) => {
    let clock = 0; const refresh = () => { const l = params.litres; readout('dm', `${format(l, 1)} dm³`); readout('cm', `${format(l * 1000, 0)} cm³`); readout('m', `${format(l / 1000, 4)} m³`); info('1 l = 1 dm³ = 1000 cm³', labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 9) clock = 0; },
        draw(ctx, w, h) {
            const s = Math.min(w * 0.3, h * 0.4); const [cx, cy] = [w * 0.29, h * 0.56]; const at = space(cx, cy, s / 1.4, 0.78, 0.5); const layers = Math.min(10, Math.floor(clock * 2.2)); const z = layers / 10; const face = (p, tint) => shape(ctx, p.map(at), tint); face([[-0.5, 0.5, 0], [0.5, 0.5, 0], [0.5, 0.5, z], [-0.5, 0.5, z]], '#3E7FD6'); face([[0.5, -0.5, 0], [0.5, 0.5, 0], [0.5, 0.5, z], [0.5, -0.5, z]], '#5AA9FF'); face([[-0.5, -0.5, z], [0.5, -0.5, z], [0.5, 0.5, z], [-0.5, 0.5, z]], '#A9D3FF'); for (let k = 0; k <= 10; k++) { const v = k / 10 - 0.5; if (k <= layers) { line(ctx, [at([-0.5, 0.5, k / 10]), at([0.5, 0.5, k / 10]), at([0.5, -0.5, k / 10])], 'rgba(16, 20, 42, .45)', 1); } line(ctx, [at([v, 0.5, 0]), at([v, 0.5, z]), at([v, -0.5, z])], 'rgba(16, 20, 42, .45)', 1); line(ctx, [at([0.5, v, 0]), at([0.5, v, z]), at([-0.5, v, z])], 'rgba(16, 20, 42, .45)', 1); }
            [[-0.5, 0.5], [0.5, 0.5], [0.5, -0.5]].forEach(([x, y]) => line(ctx, [at([x, y, 0]), at([x, y, 1])], '#DCE6FF', 2.5)); line(ctx, [[-0.5, -0.5], [0.5, -0.5], [0.5, 0.5], [-0.5, 0.5], [-0.5, -0.5]].map(([x, y]) => at([x, y, 1])), '#DCE6FF', 2.5); text(ctx, `${layers * 100} cm³`, cx, h * 0.8, { size: 21, weight: 800, color: colors.cyan }); text(ctx, '=', w * 0.55, h * 0.45, { size: 38, weight: 800 });
            const [bx, by, bw, bh] = [w * 0.65, h * 0.14, w * 0.24, h * 0.56]; const level = params.litres / 5; beaker(ctx, bx, by, bw, bh, level * Math.min(1, clock / 3), 'rgba(90, 169, 255, .6)'); for (let k = 1; k <= 5; k++) { const y = by + bh * (1 - k / 5); line(ctx, [[bx + bw - 22, y], [bx + bw, y]], '#DCE6FF', 2); text(ctx, `${k} l`, bx + bw + 20, y, { size: 15 }); } text(ctx, `${format(params.litres, 1)} l`, bx + bw / 2, h * 0.8, { size: 21, weight: 800, color: colors.yellow });
        },
    };
};
