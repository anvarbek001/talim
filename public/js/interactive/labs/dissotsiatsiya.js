/** Elektrolitik dissotsiatsiya: eritmadagi ionlar va lampochka yorqinligi. */
export default function dissociation({ params, labels, readout, format, colors, line, circle, text, rect, beaker, swarm, ball, atoms: ATOMS }) {
    /* alpha — dissotsiatsiya darajasi 0.1 M eritmada; Ka bo'lsa, konsentratsiyaga bog'liq. */
    const DATA = {
        nacl: { alpha: 1, ions: [['Na⁺', 1], ['Cl⁻', -1]] }, hcl: { alpha: 1, ions: [['H⁺', 1], ['Cl⁻', -1]] }, naoh: { alpha: 1, ions: [['Na⁺', 1], ['OH⁻', -1]] },
        acetic: { ka: 1.75e-5, ions: [['H⁺', 1], ['Ac⁻', -1]] }, ammonia: { ka: 1.75e-5, ions: [['NH₄⁺', 1], ['OH⁻', -1]] }, sugar: { alpha: 0, ions: [] },
    };
    const pairs = swarm(36);
    const partners = swarm(36);
    let clock = 0;
    let glow = 0;
    function solve() {
        const item = DATA[params.substance];
        const c = params.concentration;
        const alpha = item.ka ? (-item.ka + Math.sqrt(item.ka ** 2 + 4 * item.ka * c)) / (2 * c) : item.alpha;
        return { alpha, ions: alpha * c };
    }
    const describe = () => { const { alpha, ions } = solve(); readout('equation', labels.equations[params.substance]); readout('degree', `${format(alpha * 100, 1)}%`); readout('kind', alpha === 1 ? labels.strong : alpha ? labels.weak : labels.none); readout('ions', `${format(ions, 4)} mol/l`); };
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; pairs.step(dt, 0.12); partners.step(dt, 0.12); const goal = params.current ? Math.min(1, Math.sqrt(solve().ions / 0.6)) : 0; glow += (goal - glow) * Math.min(1, dt * 4); },
        draw(ctx, width, height) {
            const { alpha } = solve();
            const w = Math.min(width * 0.74, height * 0.9);
            const x = width / 2 - w / 2;
            const [top, h] = [height * 0.36, height * 0.4];
            const surface = beaker(ctx, x, top, w, h, 0.85, 'rgba(90, 169, 255, .28)');
            const [e1, e2] = [x + w * 0.1, x + w * 0.9];
            const bulb = [width / 2, height * 0.12];
            line(ctx, [[e1, top + h * 0.8], [e1, bulb[1]], [e2, bulb[1]], [e2, top + h * 0.8]], '#8E99C7', 2.5);
            rect(ctx, e1 - 5, surface - 24, 10, h * 0.7, '#5A6385', { radius: 3 }); rect(ctx, e2 - 5, surface - 24, 10, h * 0.7, '#5A6385', { radius: 3 });
            text(ctx, '−', e1, surface - 36, { size: 18, color: colors.blue }); text(ctx, '+', e2, surface - 36, { size: 18, color: colors.red });
            const light = ctx.createRadialGradient(...bulb, 4, ...bulb, 62);
            light.addColorStop(0, `rgba(255, 220, 120, ${glow * 0.9})`); light.addColorStop(1, 'rgba(255, 220, 120, 0)');
            circle(ctx, ...bulb, 62, light);
            circle(ctx, ...bulb, 16, `rgba(255, 225, 140, ${0.12 + glow * 0.88})`, colors.text, 2);
            const count = Math.max(3, Math.round(36 * Math.min(1, params.concentration)));
            const split = alpha && alpha < 1 ? Math.max(1, Math.round(count * alpha)) : Math.round(count * alpha);
            const [first, second] = DATA[params.substance].ions;
            const tint = (name) => (name === 'H⁺' ? '#F4F6FF' : name === 'Na⁺' || name === 'NH₄⁺' ? ATOMS.Na[0] : name === 'OH⁻' ? ATOMS.O[0] : ATOMS.Cl[0]);
            const area = [e1 + 18, surface + 14, e2 - e1 - 36, top + h - surface - 28];
            const r = Math.min(12, w * 0.036);
            const drift = (item, charge) => (params.current && glow > 0.02 ? ((item.x * 0.6 + clock * 0.06 * -charge + 40) % 1) : item.x);
            partners.items.slice(0, split).forEach((item) => ball(ctx, area[0] + drift(item, -1) * area[2], area[1] + item.y * area[3], r, tint(second[0]), second[0]));
            pairs.items.slice(0, count).forEach((item, i) => {
                const [px, py] = [area[0] + (i < split ? drift(item, 1) : item.x) * area[2], area[1] + item.y * area[3]];
                if (i < split) ball(ctx, px, py, r, tint(first[0]), first[0]);
                else if (!first) { rect(ctx, px - r, py - r * 0.7, r * 2, r * 1.4, '#F4F6FF', { radius: 5 }); } else { ball(ctx, px - r * 0.8, py, r, tint(first[0]), ''); ball(ctx, px + r * 0.8, py, r, tint(second[0]), ''); }
            });
            text(ctx, labels.equations[params.substance], width / 2, height - 66, { size: Math.min(14, width * 0.037) });
        },
    };
}
