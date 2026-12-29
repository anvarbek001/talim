/** Elektroskop: zaryadli tayoqcha yaqinlashganda barglar ochiladi, tekkanda zaryad qoladi. */
export default ({ params, labels, readout, info, format, text, line, circle, rect, colors }) => {
    let [clock, near, kept, open] = [0, 0, 0, 0]; const sign = () => (params.rod === 'glass' ? 1 : -1);
    const refresh = () => { readout('rod', `${sign() > 0 ? '+' : '−'}${params.charge} nC`); readout('left', kept ? `${kept > 0 ? '+' : '−'}${format(Math.abs(kept), 1)} nC` : '0'); readout('leaves', open > 0.05 ? labels.open : labels.closed); };
    const describe = () => info(params.mode === 'touch' ? labels.touchTitle : labels.nearTitle, labels.notes[params.mode]); refresh(); describe();
    return {
        change(id) { if (id === 'mode') kept = 0; near = 0; describe(); refresh(); },
        action() { kept = 0; near = -1.5; },
        step(dt) { clock += dt; near = near >= 3.4 ? -1.2 : near + dt; const k = Math.max(0, Math.sin(Math.max(0, Math.min(1, near / 3.4)) * Math.PI)); if (params.mode === 'touch' && k > 0.97) kept = sign() * params.charge * 0.6; const goal = Math.min(1, Math.abs(kept + sign() * params.charge * k * (params.mode === 'touch' ? 0.35 : 0.8)) / 10); open += (goal - open) * Math.min(1, dt * 6); refresh(); },
        draw(ctx, w, h) {
            const [x, top] = [w * 0.42, h * 0.3]; const r = Math.min(w * 0.17, h * 0.22); const cy = top + r * 1.65; const k = Math.max(0, Math.sin(Math.max(0, Math.min(1, near / 3.4)) * Math.PI)); circle(ctx, x, cy, r, 'rgba(159, 192, 255, .1)', '#C9D3F5', 4); rect(ctx, x - r * 0.7, cy + r, r * 1.4, 12, '#8FA0C8', { radius: 4 }); line(ctx, [[x, top], [x, cy - r * 0.35]], '#E0B23F', 7); circle(ctx, x, top, 15, '#F2C94C');
            const a = open * 0.95; [-1, 1].forEach((s) => line(ctx, [[x, cy - r * 0.35], [x + s * Math.sin(a) * r * 0.9, cy - r * 0.35 + Math.cos(a) * r * 0.9]], '#FFE08A', 6)); const inLeaf = params.mode === 'touch' ? Math.sign(kept) || sign() : k > 0.1 ? sign() : 0; if (open > 0.08 && inLeaf) [-1, 1].forEach((s) => [0.45, 0.75, 1].forEach((v) => text(ctx, inLeaf > 0 ? '+' : '−', x + s * (Math.sin(a) * r * 0.9 * v + 13), cy - r * 0.35 + Math.cos(a) * r * 0.9 * v, { size: 17, weight: 800, color: inLeaf > 0 ? colors.red : colors.blue })));
            if (params.mode === 'near' && k > 0.1) [-9, 0, 9].forEach((dx) => text(ctx, sign() > 0 ? '−' : '+', x + dx, top - 1, { size: 15, weight: 800, color: '#10142A' }));
            const gap = params.mode === 'touch' ? 15 : 46; const ex = x + gap + (1 - k) * w * 0.34; const ey = top - 6 - (1 - k) * 30; const tint = sign() > 0 ? '#9FE3FF' : '#6B4A8C'; line(ctx, [[ex + 9, ey], [ex + w * 0.36, ey - 46]], tint, 18); for (let i = 0; i < params.charge; i++) { const v = 0.06 + i * 0.09; if (ex + 9 + (w * 0.36 - 9) * v > w - 10) break; text(ctx, sign() > 0 ? '+' : '−', ex + 9 + (w * 0.36 - 9) * v, ey - 46 * v, { size: 17, weight: 800, color: sign() > 0 ? '#C22F2F' : '#FFFFFF' }); }
        },
    };
};
