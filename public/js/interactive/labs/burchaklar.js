/** Qo'shni, vertikal burchaklar va parallel to'g'ri chiziqlar kesishmasi. */
export default function angles({ params, labels, readout, colors, line, circle, text, set }) {
    const parts = () => { const a = params.angle; return { adjacent: [a, 180 - a], vertical: [a, 180 - a, a, 180 - a], parallel: [a, 180 - a, a, 180 - a, a, 180 - a, a, 180 - a] }[params.mode]; };
    function describe() { const a = params.angle; readout('first', `${a}°`); readout('second', `${180 - a}°`); readout('rule', labels[params.mode]); readout('kind', a < 90 ? labels.acute : a > 90 ? labels.obtuse : labels.right); }
    describe();
    return {
        change: describe,
        drag(x, y, width, height) { const oy = params.mode === 'adjacent' ? height * 0.66 : params.mode === 'vertical' ? height * 0.46 : height * 0.28; const a = Math.round((Math.atan2(oy - y, x - width / 2) * 180) / Math.PI); if (a > 0) { set('angle', a); describe(); } },
        draw(ctx, width, height) {
            const rad = (params.angle * Math.PI) / 180;
            const cx = width / 2;
            const tint = [colors.yellow, colors.cyan, colors.yellow, colors.cyan];
            const wedge = (x, y, from, to, r, color, name) => { ctx.beginPath(); ctx.moveTo(x, y); ctx.arc(x, y, r, -from, -to, true); ctx.closePath(); ctx.globalAlpha = 0.32; ctx.fillStyle = color; ctx.fill(); ctx.globalAlpha = 1; const m = (from + to) / 2; text(ctx, name, x + Math.cos(m) * (r + 17), y - Math.sin(m) * (r + 14), { size: 13, color }); };
            const corner = (x, y, r, count) => parts().slice(0, count).forEach((value, i) => wedge(x, y, [0, rad, Math.PI, Math.PI + rad][i], [rad, Math.PI, Math.PI + rad, Math.PI * 2][i], r, tint[i], `${value}°`));
            if (params.mode === 'adjacent') {
                const y = height * 0.66; corner(cx, y, 44, 2); line(ctx, [[20, y], [width - 20, y]], colors.text, 3); line(ctx, [[cx, y], [cx + Math.cos(rad) * height * 0.52, y - Math.sin(rad) * height * 0.52]], colors.green, 3); circle(ctx, cx, y, 5, '#fff'); circle(ctx, cx + Math.cos(rad) * height * 0.4, y - Math.sin(rad) * height * 0.4, 8, colors.green);
                text(ctx, `${params.angle}° + ${180 - params.angle}° = 180°`, cx, y + 34, { size: 15 });
            } else if (params.mode === 'vertical') {
                const y = height * 0.46; corner(cx, y, 40, 4); const l = Math.max(width, height); line(ctx, [[14, y], [width - 14, y]], colors.text, 3); line(ctx, [[cx - Math.cos(rad) * l * 0.4, y + Math.sin(rad) * l * 0.4], [cx + Math.cos(rad) * l * 0.4, y - Math.sin(rad) * l * 0.4]], colors.green, 3); circle(ctx, cx, y, 5, '#fff');
            } else {
                const [y1, y2] = [height * 0.28, height * 0.64]; const shift = (y2 - y1) / 2 / Math.tan(rad); const x1 = cx + Math.max(-width * 0.36, Math.min(width * 0.36, shift)); const x2 = cx - Math.max(-width * 0.36, Math.min(width * 0.36, shift));
                corner(x1, y1, 26, 4); corner(x2, y2, 26, 4);
                [[y1, 'a'], [y2, 'b']].forEach(([y, name]) => { line(ctx, [[12, y], [width - 12, y]], colors.text, 3); text(ctx, name, 18, y - 14, { size: 15 }); });
                const [dx, dy] = [(x1 - x2) * 0.6, (y1 - y2) * 0.6]; line(ctx, [[x2 - dx, y2 - dy], [x1 + dx, y1 + dy]], colors.green, 3);
                text(ctx, 'a || b', 18, height - 28, { align: 'left', size: 14 });
            }
        },
    };
}
