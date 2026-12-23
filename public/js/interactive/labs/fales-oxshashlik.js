/** Fales teoremasi va o'xshash uchburchaklar: soya orqali balandlikni o'lchash. */
export default function similarity({ params, labels, readout, format, colors, line, circle, text, shape, rect }) {
    const describe = () => {
        if (params.mode === 'thales') { readout('ratio', `${format(params.part)} : ${format(1 - params.part)}`); readout('first', `AD : DB = AE : EC = ${format(params.part / (1 - params.part))}`); readout('second', `DE = ${format(params.part * 8)}, BC = 8`); readout('conclusion', params.part === 0.5 ? labels.midline : labels.thales); }
        else { const tall = (params.stick * params.shadow) / params.small; readout('ratio', `k = ${format(params.shadow / params.small)}`); readout('first', `${format(params.stick)} : ${format(params.small)} = H : ${format(params.shadow)}`); readout('second', `H = ${format(tall)} m`); readout('conclusion', labels.shadow); }
    };
    describe();
    return {
        change: describe,
        draw(ctx, width, height) {
            if (params.mode === 'thales') {
                const A = [width * 0.42, 34]; const B = [width * 0.1, height * 0.74]; const C = [width * 0.88, height * 0.74]; const mix = (p, q, t) => [p[0] + (q[0] - p[0]) * t, p[1] + (q[1] - p[1]) * t]; const D = mix(A, B, params.part); const E = mix(A, C, params.part);
                shape(ctx, [A, B, C], 'rgba(90, 169, 255, .22)', colors.blue, 3); shape(ctx, [A, D, E], 'rgba(255, 209, 92, .35)', colors.yellow, 3);
                line(ctx, [D, E], colors.red, 3.5); [[A, 'A', 0, -15], [B, 'B', -4, 16], [C, 'C', 6, 16], [D, 'D', -15, 0], [E, 'E', 15, 0]].forEach(([p, name, dx, dy]) => { circle(ctx, ...p, 5, '#fff'); text(ctx, name, p[0] + dx, p[1] + dy, { size: 15 }); });
                text(ctx, 'DE || BC', (D[0] + E[0]) / 2, D[1] + 16, { size: 13, color: colors.red });
            } else {
                const tall = (params.stick * params.shadow) / params.small; const total = params.shadow + params.small + 2.4; const u = Math.min((width - 30) / total, (height * 0.6) / tall); const ground = height * 0.74; const x0 = (width - total * u) / 2;
                rect(ctx, 0, ground, width, 40, '#233528'); circle(ctx, 30, 30, 15, '#FFD766');
                const one = (x, h, l, color, name) => { shape(ctx, [[x, ground], [x, ground - h * u], [x + l * u, ground]], 'rgba(255, 209, 92, .14)'); line(ctx, [[x, ground - h * u], [x + l * u, ground]], colors.yellow, 2, [6, 5]); line(ctx, [[x, ground + 3], [x + l * u, ground + 3]], '#05070F', 7); line(ctx, [[x, ground], [x, ground - h * u]], color, 7); text(ctx, name, x + 8, ground - h * u - 13, { size: 13, align: 'left' }); text(ctx, `${format(l)} m`, x + (l * u) / 2, ground + 21, { size: 12.5 }); };
                one(x0 + 8, tall, params.shadow, '#C9A76B', `H = ${format(tall)} m`); one(x0 + (params.shadow + 1.8) * u, params.stick, params.small, colors.red, `${format(params.stick)} m`);
            }
        },
    };
}
