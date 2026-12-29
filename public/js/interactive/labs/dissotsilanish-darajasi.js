/** Dissotsilanish darajasi va Ostvald qonuni: K = α²C / (1 − α). */
const K = { hcl: Infinity, hf: 6.8e-4, acetic: 1.8e-5, ammonia: 1.8e-5, hcn: 6.2e-10 };
const PARTS = { hcl: ['HCl', 'H⁺', 'Cl⁻'], hf: ['HF', 'H⁺', 'F⁻'], acetic: ['CH₃COOH', 'H⁺', 'CH₃COO⁻'], ammonia: ['NH₄OH', 'NH₄⁺', 'OH⁻'], hcn: ['HCN', 'H⁺', 'CN⁻'] };
const degree = (k, c) => (k === Infinity ? 1 : (-k + Math.sqrt(k * k + 4 * k * c)) / (2 * c));
export default ({ params, labels, readout, info, optionLabel, format, swarm, axes, curve, circle, ball, rect, text, colors }) => {
    let clock = 0;
    const crowd = swarm(50);
    const c = () => 10 ** params.concentration;
    const alpha = () => degree(K[params.substance], c());
    const refresh = () => {
        const a = alpha();
        readout('concentration', `${format(c(), 5)} M`);
        readout('degree', `${format(a * 100, a < 0.01 ? 4 : 1)}%`);
        readout('constant', K[params.substance] === Infinity ? '—' : K[params.substance].toExponential(1).replace(/e-(\d+)/, (_, n) => ` · 10${[...`-${n}`].map((x) => (x === '-' ? '⁻' : '⁰¹²³⁴⁵⁶⁷⁸⁹'[x])).join('')}`));
        info(optionLabel('substance'), a > 0.3 ? labels.strong : a > 0.03 ? labels.middle : labels.weak);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; crowd.step(dt, 0.09); },
        draw(ctx, w, h) {
            const wide = w > 560;
            const box = wide ? [14, 18, w * 0.5, h - 86] : [12, 12, w - 24, h * 0.5];
            rect(ctx, ...box, 'rgba(70, 150, 255, .14)', { radius: 14, stroke: 'rgba(201, 211, 245, .5)' });
            const [whole, plus, minus] = PARTS[params.substance];
            const split = Math.round(alpha() * 50);
            crowd.each([box[0] + 26, box[1] + 18, box[2] - 52, box[3] - 36], (item, x, y, i) => {
                if (i < split) { const d = 16 + Math.sin(clock + i) * 3; ball(ctx, x + Math.cos(item.turn) * d, y + Math.sin(item.turn) * d, 9, '#FF8A80', ''); ball(ctx, x - Math.cos(item.turn) * d, y - Math.sin(item.turn) * d, 11, '#7FC4FF', ''); text(ctx, '+', x + Math.cos(item.turn) * d, y + Math.sin(item.turn) * d, { size: 13, color: '#10142A', weight: 800 }); text(ctx, '−', x - Math.cos(item.turn) * d, y - Math.sin(item.turn) * d, { size: 13, color: '#10142A', weight: 800 }); } else { ball(ctx, x - 6, y, 8, '#FF8A80', ''); ball(ctx, x + 6, y, 10, '#7FC4FF', ''); }
            });
            text(ctx, `${whole} ${K[params.substance] === Infinity ? '→' : '⇄'} ${plus} + ${minus}`, box[0] + box[2] / 2, wide ? h - 42 : box[1] + box[3] + 18, { size: wide ? 18 : 14, weight: 800, color: colors.yellow });
            const at = axes(ctx, wide ? [w * 0.6, 46, w - 22, h - 92] : [46, h * 0.5 + 60, w - 22, h - 72], { x: 'lg C', y: 'α', minX: -5, maxX: 0, minY: 0, maxY: 1.05 });
            curve(ctx, at, (x) => degree(K[params.substance], 10 ** x), -5, 0, colors.cyan, 3);
            circle(ctx, ...at(params.concentration, alpha()), 7 + Math.sin(clock * 5), colors.yellow, '#FFFFFF', 2);
        },
    };
};
