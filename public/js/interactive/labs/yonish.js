/** Oddiy moddalarning havoda va toza kislorodda yonishi, hosil bo'ladigan oksid. */
export default function burning({ params, labels, readout, colors, line, circle, text, rect, flame, swarm, ball, atoms: ATOMS }) {
    const DATA = {
        s: ['S', 'S + O₂ = SO₂', '#6C8BFF', 0.75, 0.2], p: ['P', '4P + 5O₂ = 2P₂O₅', '#FFF3C4', 1, 1], c: ['C', 'C + O₂ = CO₂', '#FF9F55', 0.55, 0],
        fe: ['Fe', '3Fe + 2O₂ = Fe₃O₄', '#FFB347', 0.8, 0.12], mg: ['Mg', '2Mg + O₂ = 2MgO', '#FFFFFF', 1.25, 0.7],
    };
    const air = swarm(40, (i) => ({ oxygen: i % 5 === 0 }));
    let clock = 0;
    let left = 1;
    const burns = () => params.lit && left > 0 && (params.gas === 'oxygen' || params.substance !== 'fe');
    function describe() {
        const [equation, oxide, kind] = [DATA[params.substance][1], ...labels[params.substance]];
        readout('equation', equation); readout('oxide', oxide); readout('kind', kind);
        readout('look', params.lit ? (params.gas === 'air' && params.substance === 'fe' ? labels.noBurn : params.gas === 'oxygen' ? labels.bright : labels.calm) : labels.notLit);
    }
    describe();
    return {
        change(id) { if (id !== 'gas') left = 1; describe(); },
        step(dt) { clock += dt; air.step(dt, 0.2); if (burns()) left -= dt * (params.gas === 'oxygen' ? 0.1 : 0.04); if (left <= 0) left = 1; },
        draw(ctx, width, height) {
            const [symbol, , color, power, smoke] = DATA[params.substance];
            const s = Math.min(width * 0.86, height * 0.74);
            const [x, y] = [width / 2, height * 0.42];
            const jar = [x - s * 0.36, y - s * 0.46, s * 0.72, s * 0.92];
            rect(ctx, ...jar, 'rgba(142, 153, 199, .09)', { radius: 16, stroke: 'rgba(214, 224, 255, .6)' });
            air.each([jar[0] + 14, jar[1] + 14, jar[2] - 28, jar[3] - 28], (item, px, py) => {
                const oxygen = params.gas === 'oxygen' || item.oxygen;
                const shade = oxygen ? ATOMS.O[0] : ATOMS.N[0];
                ctx.globalAlpha = 0.75;
                circle(ctx, px - 3, py, 4, shade); circle(ctx, px + 3, py, 4, shade);
                ctx.globalAlpha = 1;
            });
            const spoon = [x, y + s * 0.16];
            line(ctx, [[x + s * 0.2, jar[1] - 14], [x + s * 0.2, spoon[1] + 8], [x + 24, spoon[1] + 8]], '#C6D0E6', 4);
            ctx.beginPath(); ctx.arc(x, spoon[1], 26, 0, Math.PI); ctx.fillStyle = '#8E99C7'; ctx.fill();
            const size = 8 + 12 * left;
            ball(ctx, x, spoon[1] - 4, size, ATOMS[symbol][0], symbol);
            if (burns()) {
                const strong = params.gas === 'oxygen' ? 1.75 : 1;
                const glow = ctx.createRadialGradient(x, spoon[1] - 10, 4, x, spoon[1] - 10, s * 0.22 * power * strong);
                glow.addColorStop(0, `${color}CC`); glow.addColorStop(1, `${color}00`);
                circle(ctx, x, spoon[1] - 10, s * 0.22 * power * strong, glow);
                if (params.substance !== 'c' && params.substance !== 'fe') flame(ctx, x, spoon[1] - 4, s * 0.16 * power * strong, clock, color);
                if (params.substance === 'fe') for (let i = 0; i < 18; i++) { const k = (clock * 1.4 + i * 0.173) % 1; const angle = i * 2.4; circle(ctx, x + Math.cos(angle) * k * s * 0.3, spoon[1] - 6 + Math.sin(angle) * k * s * 0.26 + k * k * 30, 2.6 * (1 - k) + 0.6, colors.yellow); }
                if (smoke) for (let i = 0; i < 12; i++) { const k = (clock * 0.3 + i / 12) % 1; circle(ctx, x + Math.sin(i * 3 + clock) * 22 * (0.4 + k), spoon[1] - 30 - k * s * 0.4, 6 + k * 14, `rgba(244, 246, 255, ${smoke * 0.45 * (1 - k)})`); }
            }
            circle(ctx, 24, 22, 5, ATOMS.O[0]); text(ctx, 'O₂', 34, 22, { align: 'left', size: 12.5 });
            if (params.gas === 'air') { circle(ctx, 74, 22, 5, ATOMS.N[0]); text(ctx, 'N₂', 84, 22, { align: 'left', size: 12.5 }); }
            text(ctx, DATA[params.substance][1], width / 2, height - 60, { size: 16, weight: 800, color: params.lit ? colors.text : colors.muted });
        },
    };
}
