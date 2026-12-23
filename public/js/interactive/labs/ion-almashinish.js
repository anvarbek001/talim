/** Ion almashinish: ikki eritma qo'shilganda cho'kma, gaz yoki suv hosil bo'lishi. */
export default function exchange({ params, labels, readout, set, colors, line, circle, text, rect, beaker, ball }) {
    const DATA = {
        agcl: { a: 'AgNO₃', b: 'NaCl', full: 'AgNO₃ + NaCl = AgCl↓ + NaNO₃', short: 'Ag⁺ + Cl⁻ = AgCl↓', solid: '#F4F6FF', pair: ['Ag⁺', 'Cl⁻'], rest: ['Na⁺', 'NO₃⁻'] },
        baso4: { a: 'BaCl₂', b: 'Na₂SO₄', full: 'BaCl₂ + Na₂SO₄ = BaSO₄↓ + 2NaCl', short: 'Ba²⁺ + SO₄²⁻ = BaSO₄↓', solid: '#FFFFFF', pair: ['Ba²⁺', 'SO₄²⁻'], rest: ['Na⁺', 'Cl⁻'] },
        cuoh: { a: 'CuSO₄', b: 'NaOH', full: 'CuSO₄ + 2NaOH = Cu(OH)₂↓ + Na₂SO₄', short: 'Cu²⁺ + 2OH⁻ = Cu(OH)₂↓', solid: '#4F9BFF', liquid: '80, 160, 255', pair: ['Cu²⁺', 'OH⁻'], rest: ['Na⁺', 'SO₄²⁻'] },
        feoh: { a: 'FeCl₃', b: 'NaOH', full: 'FeCl₃ + 3NaOH = Fe(OH)₃↓ + 3NaCl', short: 'Fe³⁺ + 3OH⁻ = Fe(OH)₃↓', solid: '#B5562B', liquid: '230, 170, 60', pair: ['Fe³⁺', 'OH⁻'], rest: ['Na⁺', 'Cl⁻'] },
        co2: { a: 'Na₂CO₃', b: 'HCl', full: 'Na₂CO₃ + 2HCl = 2NaCl + H₂O + CO₂↑', short: 'CO₃²⁻ + 2H⁺ = H₂O + CO₂↑', gas: true, pair: ['CO₃²⁻', 'H⁺'], rest: ['Na⁺', 'Cl⁻'] },
        none: { a: 'KNO₃', b: 'NaCl', full: 'KNO₃ + NaCl ≠', short: '—', pair: ['K⁺', 'Cl⁻'], rest: ['Na⁺', 'NO₃⁻'] },
    };
    const bits = Array.from({ length: 70 }, () => [Math.random(), Math.random(), Math.random()]);
    let clock = 0;
    const describe = () => { const item = DATA[params.pair]; readout('full', item.full); readout('short', item.short); readout('sign', labels[params.pair]); };
    describe();
    return {
        change(id) { if (id === 'pair') { set('progress', 0); describe(); } },
        step(dt) { clock += dt; if (params.auto) set('progress', params.progress >= 100 ? 0 : params.progress + dt * 14); },
        draw(ctx, width, height) {
            const p = params.progress / 100;
            const item = DATA[params.pair];
            const pour = Math.min(1, p * 2.4);
            const react = Math.max(0, (p - 0.2) / 0.8);
            const s = Math.min(width, height * 1.1);
            const [x, top, w, h] = [width / 2 - s * 0.27, height * 0.3, s * 0.54, height * 0.44];
            const tint = item.liquid ? `rgba(${item.liquid}, ${0.5 * (1 - react) + 0.08})` : 'rgba(127, 190, 255, .28)';
            const surface = beaker(ctx, x, top, w, h, 0.42 + pour * 0.36, tint);
            // Quyilayotgan probirka
            ctx.save(); ctx.translate(width / 2 + s * 0.2, height * 0.16); ctx.rotate(-1.15 * Math.min(1, pour * 4));
            rect(ctx, -9, -s * 0.13, 22, s * 0.26, 'rgba(214, 224, 255, .15)', { radius: [0, 0, 11, 11], stroke: colors.text });
            rect(ctx, -7, -s * 0.02 + pour * s * 0.12, 18, Math.max(0, s * 0.14 - pour * s * 0.12), 'rgba(127, 190, 255, .55)', { radius: [0, 0, 9, 9] });
            ctx.restore();
            if (pour > 0.2 && pour < 1) line(ctx, [[width / 2 + s * 0.07, height * 0.13], [width / 2 + s * 0.05, surface]], 'rgba(127, 190, 255, .8)', 4);
            text(ctx, item.a, x - 8, top + h * 0.6, { align: 'right', size: 13 }); text(ctx, item.b, width / 2 + s * 0.33, height * 0.13, { align: 'left', size: 13 });
            const bottom = top + h;
            // Erigan ionlar
            const r = Math.min(13, s * 0.036);
            const ionColor = (name) => (name.includes('⁺') ? colors.purple : colors.green);
            [...item.rest, ...item.rest].forEach((name, i) => { if (i < 2 || pour > 0.4) ball(ctx, x + w * (0.14 + ((i * 0.31 + 0.03 * Math.sin(clock + i)) % 0.76)), surface + 18 + (bottom - surface - 60) * ((i * 0.5698) % 1) + Math.sin(clock * 1.3 + i * 2) * 4, r, ionColor(name), name); });
            if (react < 0.5 || params.pair === 'none') item.pair.forEach((name, i) => { ctx.globalAlpha = params.pair === 'none' ? 1 : 1 - react * 2; ball(ctx, x + w * (0.35 + i * 0.3) + Math.sin(clock + i * 2) * 5, surface + (bottom - surface) * 0.45, r, ionColor(name), name); ctx.globalAlpha = 1; });
            if (item.solid) bits.slice(0, Math.floor(react * 70)).forEach(([a, b, c]) => { const fall = Math.min(1, Math.max(0, react * 1.8 - c)); circle(ctx, x + 8 + a * (w - 16), surface + 12 + (bottom - surface - 18 - b * 14) * (0.25 + fall * 0.75), 4.5, item.solid); });
            if (item.gas && react > 0 && react < 1) bits.slice(0, 34).forEach(([a, b]) => { const k = (clock * 0.6 + b) % 1; circle(ctx, x + 10 + a * (w - 20), bottom - 8 - k * (bottom - surface + 26), 2.5 + k * 3, 'rgba(255, 255, 255, .7)'); });
            text(ctx, item.full, width / 2, height - 62, { size: Math.min(15, width * 0.037), weight: 800 });
        },
    };
}
