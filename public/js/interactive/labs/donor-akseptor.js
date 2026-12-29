/** Kovalent bog'lanish mexanizmlari: almashinish (har atomdan bittadan) va donor-akseptor (tayyor juft + bo'sh orbital). */
const LIST = { h2: ['H', 'H', 'H₂', 1], hcl: ['H', 'Cl', 'HCl', 1], nh4: ['NH₃', 'H⁺', 'NH₄⁺', 2], h3o: ['H₂O', 'H⁺', 'H₃O⁺', 2], bf4: ['F⁻', 'BF₃', 'BF₄⁻', 2] };
const TINT = { H: '#F4F6FF', Cl: '#5FD38D', 'NH₃': '#6C8BFF', 'H₂O': '#FF5F6B', 'H⁺': '#F4F6FF', 'F⁻': '#A6E86A', 'BF₃': '#FFB5A8' };
export default ({ params, labels, readout, info, optionLabel, ball, circle, text, rect, colors }) => {
    let [clock, t] = [0, 0];
    const refresh = () => { t = 0; const [a, b, , own] = LIST[params.example]; readout('kind', own === 2 ? labels.donor : labels.exchange); readout('donor', own === 2 ? a : '—'); readout('acceptor', own === 2 ? b : '—'); info(optionLabel('example'), labels.notes[params.example]); };
    refresh();
    return {
        change: refresh,
        action: refresh,
        step(dt) { clock += dt; t += dt; },
        draw(ctx, w, h) {
            const [a, b, made, own] = LIST[params.example];
            const p = Math.min(1, Math.max(0, (t - 1.2) / 2.4));
            const s = p * p * (3 - 2 * p);
            const [y, r] = [h * 0.42, Math.min(w * 0.095, h * 0.13)];
            const d = w * 0.27 - s * (w * 0.27 - r * 1.42);
            const [x1, x2] = [w / 2 - d, w / 2 + d];
            [[x1, 1], [x2, -1]].forEach(([x, side]) => { ctx.globalAlpha = 0.3; ctx.beginPath(); ctx.ellipse(x + side * r * 1.05, y, r * 0.85, r * 0.42, 0, 0, 7); ctx.fillStyle = side > 0 ? '#5AA9FF' : own === 2 ? 'transparent' : '#FFB454'; ctx.fill(); ctx.globalAlpha = 1; ctx.strokeStyle = side > 0 ? '#7FC4FF' : '#FFC97A'; ctx.setLineDash(own === 2 && side < 0 ? [5, 5] : []); ctx.lineWidth = 2; ctx.stroke(); ctx.setLineDash([]); });
            ball(ctx, x1, y, r, TINT[a], ''); ball(ctx, x2, y, r, TINT[b], '');
            text(ctx, a, x1 - (s * r) / 4, y, { size: r * 0.62, weight: 800, color: '#10142A' }); text(ctx, b, x2 + (s * r) / 4, y, { size: r * 0.62, weight: 800, color: '#10142A' });
            const wag = Math.sin(clock * 3) * 4;
            const spots = own === 2 ? [[x1 + r * 1.2, y - 11 + wag, colors.cyan], [x1 + r * 1.2, y + 11 - wag, colors.cyan]] : [[x1 + r * 1.2, y - 11 + wag, colors.cyan], [x2 - r * 1.2, y + 11 - wag, colors.yellow]];
            spots.forEach(([x, py, tint]) => { const cx = x + (w / 2 - x) * s; circle(ctx, cx, py, 8, tint, '#FFFFFF', 2); });
            if (own === 2) { text(ctx, labels.pair, x1, y - r * 1.6, { size: 13, color: colors.cyan }); if (s < 0.9) text(ctx, labels.empty, x2, y - r * 1.6, { size: 13, color: '#FFC97A' }); }
            ctx.globalAlpha = Math.max(0, Math.min(1, t - 3.6));
            rect(ctx, w * 0.3, h * 0.72, w * 0.4, 50, 'rgba(95, 211, 141, .15)', { radius: 12, stroke: colors.green });
            text(ctx, made, w / 2, h * 0.72 + 26, { size: 26, weight: 800, color: colors.green });
            ctx.globalAlpha = 1;
        },
    };
};
