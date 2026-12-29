/** Uzunlik, yuza va hajmni o'lchash: chizg'ich, katakchalar va menzurka. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, circle, rect, shape, colors }) => {
    let [clock, sink] = [0, 0];
    const refresh = () => {
        const { mode, a, b, stone } = params;
        readout('result', mode === 'length' ? `${format(a, 1)} cm` : mode === 'area' ? `${format(a, 1)} · ${b} = ${format(a * b, 1)} cm²` : `${100 + stone} − 100 = ${stone} cm³`);
        readout('tool', labels.tools[mode]); readout('division', mode === 'volume' ? '10 cm³' : mode === 'area' ? '1 cm²' : '0.1 cm');
        info(optionLabel('mode'), labels.notes[mode]);
    };
    refresh();
    return {
        change(id) { if (id !== 'a' && id !== 'b') sink = 0; refresh(); },
        step(dt) { clock += dt; sink = Math.min(1, sink + dt * 0.6); },
        draw(ctx, w, h) {
            const cell = Math.min((w - 60) / 13, (h - 110) / 9);
            if (params.mode === 'volume') {
                const [cw, ch, x, y] = [Math.min(w * 0.3, 150), h - 110, w / 2 - Math.min(w * 0.3, 150) / 2, 40];
                const level = 100 + params.stone * Math.max(0, sink * 2 - 1);
                const top = y + ch * (1 - level / 200);
                rect(ctx, x, top, cw, y + ch - top, 'rgba(90, 169, 255, .5)', { radius: [0, 0, 10, 10] }); line(ctx, [[x, y], [x, y + ch], [x + cw, y + ch], [x + cw, y]], '#DCE6FF', 3);
                for (let v = 0; v <= 200; v += 10) { const ly = y + ch * (1 - v / 200); line(ctx, [[x, ly], [x + (v % 50 ? 12 : 24), ly]], '#DCE6FF', 1.5); if (v % 50 === 0) text(ctx, String(v), x - 22, ly, { size: 13 }); }
                const r = 10 + Math.cbrt(params.stone) * 7; const sy = Math.min(y - 14 + sink * (ch - r + 14), y + ch - r - 2);
                line(ctx, [[x + cw * 0.6, 4], [x + cw * 0.6, sy - r]], colors.muted, 1.5); circle(ctx, x + cw * 0.6, sy, r, '#9A8F86', '#6E645C', 3);
                line(ctx, [[x - 8, top], [x + cw + 18, top]], colors.yellow, 2, [6, 4]); text(ctx, `${format(level, 0)} cm³`, x + cw + 24, top, { size: 16, weight: 800, align: 'left', color: colors.yellow });
                return;
            }
            const [x, y] = [30, params.mode === 'length' ? h * 0.42 : 30];
            if (params.mode === 'length') {
                const end = x + params.a * cell;
                shape(ctx, [[x, y - 34], [end - 22, y - 34], [end, y - 20], [end - 22, y - 6], [x, y - 6]], '#FFB84D', '#C98518', 2);
                rect(ctx, x - 10, y, cell * 12 + 20, 62, '#E9D9A8', { radius: 6 });
                for (let i = 0; i <= 120; i++) { const lx = x + (i * cell) / 10; if (cell > 24 || i % 5 === 0) line(ctx, [[lx, y], [lx, y + (i % 10 ? (i % 5 ? 8 : 14) : 22)]], '#4A3B1B', 1); if (i % 10 === 0) text(ctx, String(i / 10), lx, y + 38, { size: 13, color: '#4A3B1B' }); }
                line(ctx, [[end, y - 50], [end, y + 62]], colors.red, 2, [5, 4]); text(ctx, `${format(params.a, 1)} cm`, Math.min(end, w - 40), y - 62, { size: 18, weight: 800, color: colors.yellow });
                return;
            }
            const done = Math.floor((clock * 9) % (params.a * params.b + 14));
            for (let r = 0; r < 8; r++) for (let c = 0; c < 12; c++) { const inside = r < params.b && c < params.a; const lit = inside && r * Math.ceil(params.a) + c <= done; const share = inside ? Math.min(1, params.a - c) : 1; rect(ctx, x + c * cell + 1, y + r * cell + 1, (cell - 2) * share, cell - 2, lit ? '#4F7BE8' : inside ? 'rgba(90, 169, 255, .3)' : 'rgba(255, 255, 255, .05)', { radius: 3 }); }
            rect(ctx, x, y, params.a * cell, params.b * cell, null, { stroke: colors.yellow, lineWidth: 3 });
            text(ctx, `S = ${format(params.a * params.b, 1)} cm²`, x + 6 * cell, y + 8 * cell + 24, { size: 19, weight: 800, color: colors.yellow });
        },
    };
};
