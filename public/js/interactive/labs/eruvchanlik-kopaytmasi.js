/** Eruvchanlik ko'paytmasi: ionlar ko'paytmasi EK dan oshsa, cho'kma tushadi. */
const SALTS = { agcl: ['Ag⁺', 'Cl⁻', -9.75, '#FFFFFF', '1.8 · 10⁻¹⁰'], baso4: ['Ba²⁺', 'SO₄²⁻', -9.96, '#FFFFFF', '1.1 · 10⁻¹⁰'], caco3: ['Ca²⁺', 'CO₃²⁻', -8.32, '#F4F1E4', '4.8 · 10⁻⁹'], agi: ['Ag⁺', 'I⁻', -16.08, '#F2E05A', '8.3 · 10⁻¹⁷'] };
const power = (n) => `10${[...String(Math.round(n * 10) / 10)].map((x) => ({ '-': '⁻', '.': '·' })[x] ?? '⁰¹²³⁴⁵⁶⁷⁸⁹'[x]).join('')}`;
export default ({ params, labels, readout, info, optionLabel, swarm, beaker, ball, circle, rect, line, text, colors }) => {
    let [clock, fallen] = [0, 0];
    const crowd = swarm(44);
    const product = () => params.cation + params.anion;
    const refresh = () => { const k = SALTS[params.salt][2]; readout('product', power(product())); readout('limit', SALTS[params.salt][4]); const s = product() > k + 0.05 ? 2 : product() < k - 0.05 ? 0 : 1; readout('state', labels.states[s][0]); info(`${optionLabel('salt')}: ${labels.states[s][0]}`, labels.states[s][1]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; crowd.step(dt, 0.12); const goal = Math.min(1, Math.max(0, (product() - SALTS[params.salt][2]) / 4)); fallen += (goal - fallen) * dt * 0.9; },
        draw(ctx, w, h) {
            const [plus, minus, limit, tint] = SALTS[params.salt];
            const [bw, bh, x, y] = [w * 0.56, h * 0.66, w * 0.05, 24];
            const top = beaker(ctx, x, y, bw, bh, 0.86, 'rgba(90, 169, 255, .24)');
            const [a, b] = [Math.round((params.cation + 9) * 2.6), Math.round((params.anion + 9) * 2.6)];
            crowd.each([x + 20, top + 16, bw - 40, y + bh - top - 66], (_, px, py, i) => { const own = i % 2 === 0; if (Math.floor(i / 2) >= (own ? a : b)) return; ball(ctx, px, py, 13, own ? '#C9D6F2' : '#7FE0A8', ''); text(ctx, own ? plus : minus, px, py, { size: 8.5, weight: 800, color: '#10142A' }); });
            for (let i = 0; i < 130 * fallen; i++) { const spread = ((i * 0.7549) % 1) * 2 - 1; circle(ctx, x + bw / 2 + spread * bw * 0.43, y + bh - 6 - ((i * 0.5698) % 1) * 38 * fallen * (1.2 - Math.abs(spread)), 4.5, tint); }
            if (fallen > 0.03) for (let i = 0; i < 16; i++) { const life = (clock * 0.35 + i * 0.29) % 1; circle(ctx, x + 20 + ((i * 0.7549) % 1) * (bw - 40), top + 14 + life * (y + bh - top - 24), 3.4, tint); }
            const [sx, sy, sh] = [w * 0.78, 40, h - 140];
            const at = (v) => sy + sh * (1 - (v + 18) / 15);
            rect(ctx, sx - 9, sy, 18, sh, 'rgba(255, 255, 255, .1)', { radius: 9 });
            rect(ctx, sx - 9, at(product()), 18, sy + sh - at(product()), product() > limit ? colors.red : colors.green, { radius: 9 });
            line(ctx, [[sx - 26, at(limit)], [sx + 26, at(limit)]], colors.yellow, 4);
            text(ctx, 'EK', sx + 40, at(limit), { size: 15, weight: 800, color: colors.yellow });
            text(ctx, 'IK', sx - 34, at(product()), { size: 15, weight: 800, color: product() > limit ? colors.red : colors.green });
            text(ctx, `${plus} + ${minus} ⇄ ${optionLabel('salt')}↓`, w * 0.36, h - 42, { size: w > 560 ? 18 : 12, weight: 800, color: colors.yellow });
        },
    };
};
