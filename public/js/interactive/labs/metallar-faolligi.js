/** Metallarning faollik qatori: metall plastinka kislota yoki tuz eritmasida. */
export default function activity({ params, labels, readout, colors, line, circle, text, rect, beaker, ball, atoms: ATOMS }) {
    const SERIES = ['Mg', 'Al', 'Zn', 'Fe', 'Pb', 'H', 'Cu', 'Ag'];
    const CHARGE = { Mg: '²⁺', Zn: '²⁺', Fe: '²⁺', Cu: '²⁺', Ag: '⁺' };
    const TONE = { Mg: '#D5DEEF', Zn: '#A9B4D0', Fe: '#8C95AD', Cu: '#D9824A', Ag: '#EEF2FA' };
    const EQUATIONS = {
        'Mg+HCl': 'Mg + 2HCl = MgCl₂ + H₂↑', 'Zn+HCl': 'Zn + 2HCl = ZnCl₂ + H₂↑', 'Fe+HCl': 'Fe + 2HCl = FeCl₂ + H₂↑',
        'Mg+CuSO4': 'Mg + CuSO₄ = MgSO₄ + Cu', 'Zn+CuSO4': 'Zn + CuSO₄ = ZnSO₄ + Cu', 'Fe+CuSO4': 'Fe + CuSO₄ = FeSO₄ + Cu',
        'Mg+AgNO3': 'Mg + 2AgNO₃ = Mg(NO₃)₂ + 2Ag', 'Zn+AgNO3': 'Zn + 2AgNO₃ = Zn(NO₃)₂ + 2Ag', 'Fe+AgNO3': 'Fe + 2AgNO₃ = Fe(NO₃)₂ + 2Ag', 'Cu+AgNO3': 'Cu + 2AgNO₃ = Cu(NO₃)₂ + 2Ag',
        'Mg+FeSO4': 'Mg + FeSO₄ = MgSO₄ + Fe', 'Zn+FeSO4': 'Zn + FeSO₄ = ZnSO₄ + Fe',
    };
    const TARGET = { HCl: 'H', CuSO4: 'Cu', AgNO3: 'Ag', FeSO4: 'Fe' };
    const bits = Array.from({ length: 60 }, () => [Math.random(), Math.random(), Math.random()]);
    let clock = 0;
    let done = 0;
    const key = () => `${params.metal}+${params.solution}`;
    const speed = () => (EQUATIONS[key()] ? 0.4 + (SERIES.indexOf(TARGET[params.solution]) - SERIES.indexOf(params.metal)) * 0.14 : 0);
    function describe() {
        const active = EQUATIONS[key()];
        readout('equation', active ?? labels.none);
        readout('gives', active ? `${params.metal} → ${params.metal}${CHARGE[params.metal]}` : '—');
        readout('takes', active ? { HCl: '2H⁺ → H₂', CuSO4: 'Cu²⁺ → Cu', AgNO3: 'Ag⁺ → Ag', FeSO4: 'Fe²⁺ → Fe' }[params.solution] : '—');
        readout('speed', !active ? '—' : speed() > 1 ? labels.fast : speed() > 0.65 ? labels.medium : labels.slow);
    }
    describe();
    return {
        change() { done = 0; describe(); },
        step(dt) { clock += dt; done = Math.min(1, done + speed() * dt * 0.12); },
        draw(ctx, width, height) {
            const gap = (width - 24) / SERIES.length;
            SERIES.forEach((symbol, i) => {
                const chosen = symbol === params.metal;
                const target = symbol === TARGET[params.solution];
                rect(ctx, 12 + gap * i + 2, 12, gap - 4, 30, chosen ? colors.purple : target ? colors.cyan : 'rgba(142, 153, 199, .16)', { radius: 7 });
                text(ctx, symbol, 12 + gap * (i + 0.5), 28, { color: chosen || target ? '#10142A' : colors.muted, weight: 800, size: 13 });
            });
            text(ctx, `← ${labels.more}`, 14, 56, { align: 'left', size: 11.5, color: colors.muted });
            const s = Math.min(width, height * 0.95);
            const [x, top, w, h] = [width / 2 - s * 0.24, height * 0.28, s * 0.48, height * 0.48];
            const liquid = { HCl: 'rgba(200, 220, 255, .22)', CuSO4: `rgba(60, 140, 255, ${0.6 - done * 0.4})`, AgNO3: params.metal === 'Cu' ? `rgba(60, 140, 255, ${0.1 + done * 0.4})` : 'rgba(200, 220, 255, .22)', FeSO4: `rgba(120, 220, 160, ${0.4 - done * 0.25})` }[params.solution];
            const surface = beaker(ctx, x, top, w, h, 0.78, liquid);
            const bottom = top + h;
            const pw = w * 0.2 * (1 - done * 0.35);
            rect(ctx, width / 2 - pw / 2, top - h * 0.16, pw, h * 1.02, TONE[params.metal], { radius: 4 });
            text(ctx, params.metal, width / 2, top - h * 0.06, { color: '#10142A', weight: 800 });
            const active = speed() > 0;
            if (active && params.solution === 'HCl') bits.slice(0, Math.round(18 + speed() * 30)).forEach(([a, b, c]) => { const k = (clock * (0.4 + speed() * 0.4) + b) % 1; const side = a > 0.5 ? 1 : -1; circle(ctx, width / 2 + side * (pw / 2 + 3 + c * 16 * k), surface + (h * 0.62 + 8) * (1 - k), 2 + k * 2.5, 'rgba(255, 255, 255, .75)'); });
            if (active && params.solution !== 'HCl') bits.slice(0, Math.floor(done * 60)).forEach(([a, b, c]) => circle(ctx, width / 2 + (a > 0.5 ? 1 : -1) * (pw / 2 + c * 6), surface + 6 + b * h * 0.58, 3 + c * 3, TONE[TARGET[params.solution]]));
            if (active) for (let i = 0; i < 3; i++) { const k = (clock * 0.25 + i / 3) % 1; ctx.globalAlpha = 1 - k; ball(ctx, width / 2 - pw / 2 - 6 - k * w * 0.24, surface + h * (0.2 + i * 0.17), Math.min(13, s * 0.035), ATOMS[params.metal][0], `${params.metal}${CHARGE[params.metal]}`); ctx.globalAlpha = 1; }
            else text(ctx, labels.quiet, width / 2, bottom + 16, { size: 12.5, color: colors.orange });
            line(ctx, [[x, bottom + 2], [x + w, bottom + 2]], colors.axis, 1);
            text(ctx, { HCl: 'HCl', CuSO4: 'CuSO₄', AgNO3: 'AgNO₃', FeSO4: 'FeSO₄' }[params.solution], x + w + 12, top + h * 0.55, { align: 'left' });
        },
    };
}
