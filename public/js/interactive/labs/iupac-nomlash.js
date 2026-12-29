/** IUPAC nomenklaturasi: eng uzun zanjir, raqamlash, o'rinbosarlar va nom. main — zanjir, side — [qaysi uglerodda, belgi, yo'nalish], double — qo'shbog' boshlangan joy. */
const LIST = {
    a: { n: 5, side: [[2, 'CH₃', 1]] },
    b: { n: 6, side: [[2, 'CH₃', 1], [4, 'CH₃', -1]] },
    c: { n: 5, side: [[2, 'CH₃', 1], [3, 'C₂H₅', -1]], fix: 1 },
    d: { n: 4, side: [[3, 'CH₃', 1]], double: 1 },
    e: { n: 5, side: [[2, 'OH', 1], [4, 'CH₃', -1]] },
    f: { n: 4, side: [[2, 'Cl', 1], [3, 'CH₃', 1]] },
};
export default ({ params, labels, set, readout, info, circle, line, text, rect, colors }) => {
    let [clock, wait] = [0, 0];
    const refresh = () => {
        const { n, side } = LIST[params.molecule];
        readout('chain', `${n} C — ${labels.roots[n]}`);
        readout('groups', side.map(([i, name]) => `${i}-${name}`).join(', '));
        readout('name', params.step >= 4 ? labels.names[params.molecule] : '?');
        info(`${params.step}. ${labels.steps[params.step - 1][0]}`, params.step === 4 ? `${labels.steps[3][1]} ${labels.names[params.molecule]}.` : labels.steps[params.step - 1][1]);
    };
    refresh();
    return {
        change(id) { if (id === 'molecule') set('step', 1); wait = 0; refresh(); },
        step(dt) { clock += dt; wait += dt; if (params.auto && wait > 3.6) { wait = 0; set('step', params.step >= 4 ? 1 : params.step + 1); refresh(); } },
        draw(ctx, w, h) {
            const { n, side, double } = LIST[params.molecule];
            const gap = Math.min((w - 70) / (n - 1), 120);
            const at = (i) => [w / 2 + (i - (n + 1) / 2) * gap, h * 0.42 + (i % 2 ? 1 : -1) * gap * 0.16];
            const r = Math.min(24, gap * 0.27);
            const lit = params.step >= 1;
            if (lit) line(ctx, Array.from({ length: n }, (_, i) => at(i + 1)), `rgba(255, 209, 92, ${0.24 + Math.sin(clock * 3) * 0.08})`, r * 2.7);
            for (let i = 1; i < n; i++) { const [a, b] = [at(i), at(i + 1)]; if (double === i) [-5, 5].forEach((d) => line(ctx, [[a[0], a[1] + d], [b[0], b[1] + d]], colors.red, 4)); else line(ctx, [a, b], '#C9D3F5', 5); }
            side.forEach(([i, name, way]) => {
                const [x, y] = at(i);
                const ty = y - way * gap * 0.72;
                line(ctx, [[x, y], [x, ty]], '#C9D3F5', 5);
                const on = params.step >= 3;
                circle(ctx, x, ty, r * (on ? 1.24 + Math.sin(clock * 4) * 0.05 : 1.12), on ? colors.green : '#59648F');
                text(ctx, name, x, ty, { size: r * 0.72, weight: 800, color: on ? '#10142A' : colors.text });
            });
            for (let i = 1; i <= n; i++) {
                const [x, y] = at(i);
                circle(ctx, x, y, r, '#7E8AB0', lit ? colors.yellow : null, 3);
                text(ctx, 'C', x, y, { size: r, weight: 800, color: '#10142A' });
                if (params.step >= 2) { const free = side.find(([k]) => k === i); text(ctx, String(i), x + r * 1.05, y + (free && free[2] < 0 ? -1 : 1) * r * 1.35, { size: 19, weight: 800, color: colors.cyan }); }
            }
            if (params.step >= 4) { rect(ctx, w * 0.08, h - 86, w * 0.72, 46, 'rgba(95, 211, 141, .16)', { radius: 12, stroke: colors.green }); text(ctx, labels.names[params.molecule], w * 0.44, h - 63, { size: Math.min(21, w * 0.04), weight: 800, color: colors.green }); }
        },
    };
};
