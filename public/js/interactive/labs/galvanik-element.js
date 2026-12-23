/** Galvanik element: ikki metall, tuz ko'prigi va voltmetr. */
export default function galvanic({ params, labels, readout, format, colors, line, circle, text, rect, beaker, ball, atoms: ATOMS }) {
    const E = { Mg: -2.37, Zn: -0.76, Fe: -0.44, Cu: 0.34, Ag: 0.8 };
    const ION = { Mg: 'Mg²⁺', Zn: 'Zn²⁺', Fe: 'Fe²⁺', Cu: 'Cu²⁺', Ag: 'Ag⁺' };
    const TONE = { Mg: '#D5DEEF', Zn: '#A9B4D0', Fe: '#8C95AD', Cu: '#D9824A', Ag: '#EEF2FA' };
    const WATER = { Mg: 'rgba(200, 220, 255, .25)', Zn: 'rgba(200, 220, 255, .25)', Fe: 'rgba(120, 220, 160, .3)', Cu: 'rgba(60, 140, 255, .5)', Ag: 'rgba(200, 220, 255, .25)' };
    let clock = 0;
    let used = 0;
    const solve = () => { const difference = E[params.right] - E[params.left]; const anode = difference >= 0 ? 'left' : 'right'; return { volt: Math.abs(difference), anode, minus: params[anode], plus: params[anode === 'left' ? 'right' : 'left'] }; };
    function describe() {
        const { volt, minus, plus } = solve();
        const half = (m, out) => (m === 'Ag' ? (out ? 'Ag − e⁻ → Ag⁺' : 'Ag⁺ + e⁻ → Ag') : out ? `${m} − 2e⁻ → ${ION[m]}` : `${ION[m]} + 2e⁻ → ${m}`);
        readout('voltage', `${format(volt)} V`); readout('anode', volt ? half(minus, true) : '—'); readout('cathode', volt ? half(plus, false) : '—');
        readout('flow', !volt ? labels.same : !params.bridge ? labels.noBridge : `${minus} → ${plus}`);
    }
    describe();
    return {
        change() { used = 0; describe(); },
        step(dt) { clock += dt; if (params.bridge && solve().volt) used = Math.min(1, used + dt * 0.04); },
        draw(ctx, width, height) {
            const { volt, anode } = solve();
            const on = params.bridge && volt > 0;
            const w = Math.min(width * 0.34, height * 0.42);
            const [top, h] = [height * 0.42, height * 0.38];
            const sides = [['left', width * 0.26], ['right', width * 0.74]];
            sides.forEach(([side, x]) => {
                const metal = params[side];
                const surface = beaker(ctx, x - w / 2, top, w, h, 0.75, WATER[metal]);
                const isAnode = side === anode && volt > 0;
                const pw = w * 0.22 * (1 + (volt ? (isAnode ? -0.45 : 0.4) * used : 0));
                rect(ctx, x - pw / 2, top - h * 0.24, pw, h * 1.02, TONE[metal], { radius: 4 });
                text(ctx, metal, x, top - h * 0.1, { color: '#10142A', weight: 800 });
                if (volt) text(ctx, isAnode ? '−' : '+', x + (side === 'left' ? -w * 0.32 : w * 0.32), top - h * 0.14, { size: 24, color: isAnode ? colors.blue : colors.red });
                if (on) for (let i = 0; i < 3; i++) { const k = (clock * 0.3 + i / 3) % 1; const d = isAnode ? k : 1 - k; ctx.globalAlpha = 1 - d * 0.7; ball(ctx, x + (side === 'left' ? -1 : 1) * (pw / 2 + 8 + d * w * 0.22), surface + h * (0.14 + i * 0.18), Math.min(12, w * 0.1), ATOMS[metal][0], ION[metal]); ctx.globalAlpha = 1; }
            });
            const wire = [[sides[0][1], top - h * 0.24], [sides[0][1], height * 0.13], [sides[1][1], height * 0.13], [sides[1][1], top - h * 0.24]];
            line(ctx, wire, '#D9824A', 3);
            if (on) for (let i = 0; i < 9; i++) { const k = (clock * 0.18 + i / 9) % 1; const t = anode === 'left' ? k : 1 - k; circle(ctx, sides[0][1] + (sides[1][1] - sides[0][1]) * t, height * 0.13, 5, colors.cyan); }
            const [vx, vy, vr] = [width / 2, height * 0.13, Math.min(34, height * 0.1)];
            circle(ctx, vx, vy, vr, '#1B2142', '#C6D0E6', 3);
            text(ctx, `${format(on ? volt : 0)} V`, vx, vy, { size: Math.min(14, vr * 0.42 + 2), weight: 800, color: on ? colors.yellow : colors.muted });
            if (params.bridge) { const inner = [sides[0][1] + w * 0.32, sides[1][1] - w * 0.32]; line(ctx, [[inner[0], top + h * 0.6], [inner[0], top - 14], [inner[1], top - 14], [inner[1], top + h * 0.6]], 'rgba(255, 209, 92, .75)', 13); text(ctx, labels.bridge, width / 2, top - 32, { size: 11.5, color: colors.yellow }); }
        },
    };
}
