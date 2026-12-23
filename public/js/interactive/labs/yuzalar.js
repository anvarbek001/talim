/** Yuza formulalari qayerdan kelib chiqadi: bo'laklarni ko'chirish. */
export default function areas({ params, labels, readout, format, colors, line, text, shape, rect }) {
    let k = 0;
    const describe = () => { const { a, b, h } = params; const data = { parallelogram: ['S = a · h', a * h], triangle: ['S = a · h / 2', (a * h) / 2], trapezoid: ['S = (a + b) · h / 2', ((a + b) * h) / 2] }[params.kind]; readout('formula', data[0]); readout('area', `${format(data[1])} cm²`); readout('idea', labels[params.kind]); };
    describe();
    return {
        change() { k = 0; describe(); }, action() { k = 0; },
        step(dt) { k += dt * 0.35; if (k > 2.2) k = -0.4; },
        draw(ctx, width, height) {
            const { a, b, h } = params; const s = 1.4; const e = (() => { const t = Math.min(1, Math.max(0, k)); return t * t * (3 - 2 * t); })();
            const span = params.kind === 'parallelogram' ? a + s : params.kind === 'triangle' ? a + s + 0.5 : a + b + s; const u = Math.min((width - 50) / span, (height - 130) / h, 56); const ox = (width - span * u) / 2; const oy = height * 0.42 + (h * u) / 2;
            const at = (x, y) => [ox + x * u, oy - y * u];
            for (let x = 0; x <= span; x++) line(ctx, [at(x, 0), at(x, h)], colors.grid, 1); for (let y = 0; y <= h; y++) line(ctx, [at(0, y), at(span, y)], colors.grid, 1);
            const turned = (points, [cx, cy], turn) => points.map(([x, y]) => at(cx + (x - cx) * Math.cos(turn) - (y - cy) * Math.sin(turn), cy + (x - cx) * Math.sin(turn) + (y - cy) * Math.cos(turn)));
            if (params.kind === 'parallelogram') { shape(ctx, [at(s, 0), at(a, 0), at(a + s, h), at(s, h)], 'rgba(90, 169, 255, .5)', colors.blue, 3); shape(ctx, [at(e * a, 0), at(s + e * a, 0), at(s + e * a, h)], 'rgba(255, 209, 92, .75)', colors.yellow, 3); line(ctx, [at(s, 0), at(s, h)], colors.red, 2.5, [6, 5]); text(ctx, `h = ${format(h)}`, at(s, h / 2)[0] + 28, at(0, h / 2)[1], { size: 14 }); } else if (params.kind === 'triangle') { const t = [[0, 0], [a, 0], [s, h]]; const center = [(a + s) / 2, h / 2]; shape(ctx, turned(t, center, Math.PI * e), 'rgba(255, 209, 92, .55)', colors.yellow, 3); shape(ctx, t.map((p) => at(...p)), 'rgba(90, 169, 255, .5)', colors.blue, 3); line(ctx, [at(s, 0), at(s, h)], colors.red, 2.5, [6, 5]); text(ctx, `h = ${format(h)}`, at(s, 0)[0] + 28, at(0, h * 0.35)[1], { size: 14 }); } else { const off = Math.min(1, Math.max(0, (a - b) / 2)); const t = [[0, 0], [a, 0], [off + b, h], [off, h]]; const center = [(a + off + b) / 2, h / 2]; shape(ctx, turned(t, center, Math.PI * e), 'rgba(255, 209, 92, .55)', colors.yellow, 3); shape(ctx, t.map((p) => at(...p)), 'rgba(90, 169, 255, .5)', colors.blue, 3); line(ctx, [at(off, 0), at(off, h)], colors.red, 2.5, [6, 5]); text(ctx, `h = ${format(h)}`, at(off, 0)[0] + 28, at(0, h * 0.45)[1], { size: 14 }); text(ctx, `b = ${format(b)}`, ...at(off + b / 2, h + 0.35), { size: 14 }); }
            text(ctx, `a = ${format(a)}`, at(a / 2, 0)[0], oy + 16, { size: 14 });
            rect(ctx, 14, height - 40, 14, 14, colors.blue, { radius: 3 }); text(ctx, labels.same, 34, height - 33, { align: 'left', size: 12, color: colors.muted });
        },
    };
}
