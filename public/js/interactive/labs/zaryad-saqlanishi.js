/** Elektr zaryadining saqlanish qonuni: ikki bir xil sharcha tekkanda yig'indi zaryad teng bo'linadi. */
export default ({ params, labels, readout, info, format, text, line, circle, arrow, colors }) => {
    let [clock, t] = [0, 0]; const half = () => (params.q1 + params.q2) / 2; const touched = () => t > 1.6; const now = () => (touched() ? [half(), half()] : [params.q1, params.q2]); const signed = (v) => `${v > 0 ? '+' : ''}${format(v, 1)}`;
    const force = ([a, b]) => (8.99 * Math.abs(a * b)) / (params.distance / 10) ** 2 / 10; const refresh = () => { const q = now(); readout('charges', `${signed(q[0])} · ${signed(q[1])} nC`); readout('sum', `${signed(q[0] + q[1])} nC`); readout('force', `${format(force(q), 1)} µN`); }; const describe = () => info(touched() ? labels.afterTitle : labels.beforeTitle, touched() ? labels.after : labels.before); refresh(); describe();
    return {
        change() { t = 0; refresh(); describe(); }, action() { t = 0; refresh(); describe(); },
        step(dt) { const was = touched(); clock += dt; t += dt * 0.8; if (t > 7) t = 0; if (was !== touched()) { refresh(); describe(); } },
        draw(ctx, w, h) {
            const y = h * 0.44; const r = Math.min(46, w * 0.09); const far = r + 12 + (params.distance / 30) * w * 0.22; const k = t < 0.6 ? 0 : t < 1.4 ? (t - 0.6) / 0.8 : t < 2 ? 1 : t < 2.8 ? 1 - (t - 2) / 0.8 : 0; const gap = far + (r - far) * k * k * (3 - 2 * k); const q = now();
            [-1, 1].forEach((s, i) => { const x = w / 2 + s * gap; line(ctx, [[x, 0], [x, y - r]], '#8FA0C8', 2); circle(ctx, x, y, r, '#5C688F', '#C9D3F5', 3); const n = Math.round(Math.abs(q[i])); for (let j = 0; j < n; j++) { const a = (j / n) * Math.PI * 2 + (i ? 0.3 : 0); text(ctx, q[i] > 0 ? '+' : '−', x + Math.cos(a) * r * 0.68, y + Math.sin(a) * r * 0.68, { size: 20, weight: 800, color: q[i] > 0 ? colors.red : colors.cyan }); } text(ctx, `${signed(q[i])} nC`, x, y + r + 24, { size: 17, weight: 800, color: q[i] > 0 ? colors.red : q[i] < 0 ? colors.cyan : colors.muted }); if (k < 0.05 && q[0] * q[1]) { const same = q[0] * q[1] > 0; const long = 18 + Math.min(60, force(q)); arrow(ctx, x, y - r - 20, x + s * (same ? 1 : -1) * long, y - r - 20, colors.yellow, 5); } });
            if (k > 0.95 && params.q1 !== params.q2) for (let i = 0; i < 6; i++) { const p = (clock * 2 + i / 6) % 1; const dir = params.q1 > params.q2 ? -1 : 1; circle(ctx, w / 2 + dir * (p - 0.5) * r * 2, y + (i - 2.5) * 6, 4, colors.cyan); } text(ctx, `q₁ + q₂ = ${signed(params.q1 + params.q2)} nC`, w * 0.42, h - 40, { size: 20, weight: 800, color: colors.yellow });
        },
    };
};
