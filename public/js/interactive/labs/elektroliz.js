/** Elektroliz: ionlar harakati va Faradey qonuni bo'yicha ajralgan modda massasi. */
export default function electrolysis({ params, labels, readout, format, colors, line, circle, text }) {
    const FARADAY = 96485;
    const CU = { formula: 'Cu', mass: 63.55, n: 2, metal: true, equation: 'Cu²⁺ + 2e⁻ → Cu' };
    const H2 = { formula: 'H₂↑', mass: 2.016, n: 2, equation: '2H₂O + 2e⁻ → H₂↑ + 2OH⁻' };
    const CL2 = { formula: 'Cl₂↑', mass: 70.9, n: 2, equation: '2Cl⁻ − 2e⁻ → Cl₂↑' };
    const O2 = { formula: 'O₂↑', mass: 32, n: 4, equation: '2H₂O − 4e⁻ → O₂↑ + 4H⁺' };
    const solutions = {
        cucl2: { cathode: CU, anode: CL2, cation: 'Cu²⁺', anion: 'Cl⁻', tint: [70, 170, 210] },
        nacl: { cathode: H2, anode: CL2, cation: 'Na⁺', anion: 'Cl⁻', tint: [120, 150, 220] },
        cuso4: { cathode: CU, anode: O2, cation: 'Cu²⁺', anion: 'SO₄²⁻', tint: [50, 120, 230] },
        na2so4: { cathode: H2, anode: O2, cation: 'Na⁺', anion: 'SO₄²⁻', tint: [120, 150, 220] },
    };
    let time = 0;
    let charge = 0;
    let ions = [];
    let bubbles = [];

    function restart() {
        time = 0;
        charge = 0;
        bubbles = [];
        ions = Array.from({ length: 18 }, (_, i) => ({ positive: i % 2 === 0, x: Math.random(), y: Math.random(), wave: i }));
        describe();
    }
    function describe() {
        const { cathode, anode } = solutions[params.solution];
        const mass = (product) => `${product.formula}: ${format((product.mass * charge) / (product.n * FARADAY), 3)} ${labels.gram}`;
        readout('time', `${format(time / 60, 0)} ${labels.minute}`);
        readout('charge', `${format(charge, 0)} C`);
        readout('cathode', mass(cathode));
        readout('anode', mass(anode));
    }
    restart();

    return {
        change(id) { if (id === 'solution') restart(); },
        action: restart,
        step(dt) {
            time += dt * 60;
            charge += dt * 60 * params.current;
            const { cathode, anode } = solutions[params.solution];
            ions.forEach((ion) => {
                ion.x += (ion.positive ? -1 : 1) * dt * (0.04 + params.current * 0.035);
                ion.y += Math.sin(time * 0.02 + ion.wave) * dt * 0.05;
                if (ion.x < 0 || ion.x > 1) { ion.x = ion.positive ? 1 : 0; ion.y = Math.random(); }
                ion.y = Math.min(0.95, Math.max(0.05, ion.y));
            });
            [[cathode, 0], [anode, 1]].forEach(([product, side]) => {
                if (!product.metal && Math.random() < dt * params.current * 9) bubbles.push({ side, shift: (Math.random() - 0.5) * 2, y: Math.random(), size: 2 + Math.random() * 3 });
            });
            bubbles.forEach((bubble) => { bubble.y -= dt * 0.35; });
            bubbles = bubbles.filter((bubble) => bubble.y > -0.02);
            describe();
        },
        draw(ctx, width, height) {
            const { cathode, anode, cation, anion, tint } = solutions[params.solution];
            const left = Math.max(26, width * 0.1);
            const right = width - left;
            const top = height * 0.3;
            const bottom = height - 74;
            const surface = top + (bottom - top) * 0.14;
            const strength = cathode.metal ? Math.max(0.16, 0.5 - charge / 60000) : 0.2;
            ctx.fillStyle = `rgba(${tint.join(',')}, ${strength})`;
            ctx.fillRect(left, surface, right - left, bottom - surface);
            line(ctx, [[left, top], [left, bottom], [right, bottom], [right, top]], colors.text, 3);

            const sides = [left + (right - left) * 0.2, left + (right - left) * 0.8];
            const wire = height * 0.11;
            line(ctx, [[sides[0], top], [sides[0], wire], [width / 2 - 9, wire]], colors.blue, 3);
            line(ctx, [[sides[1], top], [sides[1], wire], [width / 2 + 9, wire]], colors.red, 3);
            line(ctx, [[width / 2 - 9, wire - 9], [width / 2 - 9, wire + 9]], colors.blue, 6);
            line(ctx, [[width / 2 + 9, wire - 17], [width / 2 + 9, wire + 17]], colors.red, 3);
            text(ctx, '−', width / 2 - 24, wire - 13, { size: 18, color: colors.blue });
            text(ctx, '+', width / 2 + 24, wire - 13, { size: 18, color: colors.red });
            const flow = (time * 0.02 * params.current) % 1;
            for (let i = 0; i < 6; i++) {
                const t = (i + flow) / 6;
                circle(ctx, width / 2 - 14 - t * (width / 2 - 14 - sides[0]), wire, 3, colors.cyan);
                circle(ctx, sides[1] - t * (sides[1] - width / 2 - 14), wire, 3, colors.cyan);
            }

            const depth = surface + (bottom - surface) * 0.82;
            if (cathode.metal) {
                const layer = Math.min(15, 2 + charge / 1400);
                ctx.fillStyle = '#D9793D';
                ctx.fillRect(sides[0] - 8 - layer, surface, 16 + layer * 2, depth - surface + layer);
            }
            sides.forEach((x) => { ctx.fillStyle = '#5A6072'; ctx.fillRect(x - 8, top - 10, 16, depth - top + 10); });
            ions.forEach((ion) => {
                const x = sides[0] + 22 + ion.x * (sides[1] - sides[0] - 44);
                const y = surface + 16 + ion.y * (bottom - surface - 32);
                circle(ctx, x, y, 13, ion.positive ? 'rgba(255, 107, 107, .9)' : 'rgba(90, 169, 255, .9)');
                text(ctx, ion.positive ? cation : anion, x, y, { size: ion.positive ? 10 : 9, color: '#0B1026', weight: 700 });
            });
            bubbles.forEach((bubble) => circle(ctx, sides[bubble.side] + bubble.shift * 14, surface + bubble.y * (depth - surface), bubble.size, null, 'rgba(232, 236, 255, .85)', 1.3));
            const size = width < 520 ? 11 : 13;
            [[`${labels.cathode} (−)`, 0], [`${labels.anode} (+)`, 1]].forEach(([name, side]) => {
                const align = side ? 'right' : 'left';
                text(ctx, name, side ? width - 6 : 6, wire + 26, { align, size: Math.min(13, width / 28), color: side ? colors.red : colors.blue });
            });
            text(ctx, cathode.equation, 14, bottom + 20, { align: 'left', size, color: colors.blue });
            text(ctx, anode.equation, 14, bottom + 42, { align: 'left', size, color: colors.red });
        },
    };
}
