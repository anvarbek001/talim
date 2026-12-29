/** Ko'paytirish: qatorlar soni × ustunlar soni; to'plamni 90° burganda ko'paytma o'zgarmaydi. */
export default ({ params, labels, readout, info, text, circle, colors }) => {
    let [clock, turn] = [0, 0]; const refresh = () => { const { rows, columns } = params; readout('product', `${rows} · ${columns} = ${rows * columns}`); readout('sum', rows <= 5 ? `${Array(rows).fill(columns).join(' + ')} = ${rows * columns}` : `${columns} + ${columns} + … (${rows}×)`); readout('swap', `${columns} · ${rows} = ${rows * columns}`); info('a · b = b · a', labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; const goal = clock % 9 > 5.5 ? 1 : 0; turn += (goal - turn) * Math.min(1, dt * 2.6); },
        draw(ctx, w, h) {
            const { rows, columns } = params; const u = Math.min((w * 0.8) / 12, (h * 0.66) / 12); const lit = Math.floor(clock / 0.35); ctx.save(); ctx.translate(w / 2, h * 0.42); ctx.rotate((turn * Math.PI) / 2); for (let r = 0; r < rows; r++) for (let c = 0; c < columns; c++) circle(ctx, (c - (columns - 1) / 2) * u, (r - (rows - 1) / 2) * u, u * 0.38, r === lit % (rows + 2) && turn < 0.1 ? colors.yellow : r <= lit || clock > 4 ? `hsl(${200 + r * 14}, 85%, 66%)` : 'rgba(142, 153, 199, .25)'); ctx.restore();
            text(ctx, `${turn < 0.5 ? rows : columns} × ${turn < 0.5 ? columns : rows} = ${rows * columns}`, w * 0.42, h - 38, { size: 27, weight: 800, color: colors.yellow });
        },
    };
};
