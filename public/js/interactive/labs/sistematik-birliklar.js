/** Sistematik birliklar: turdan olamgacha guruh kengayib boradi. */
export default ({ params, labels, readout, info, text }) => {
    let [clock, level] = [0, params.level]; const being = () => labels.beings[params.being]; const refresh = () => { const row = being().ranks[params.level]; readout('rank', labels.ranks[params.level]); readout('name', row[0]); readout('count', row[1]); info(`${labels.ranks[params.level]}: ${row[0]}`, being().about); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; level += (params.level - level) * Math.min(1, dt * 4); },
        draw(ctx, w, h) {
            const { icon, ranks, mates } = being(); const n = ranks.length; const [cx, bottom] = [w * 0.5, h * 0.86]; const tints = ['#FF7FA8', '#FF9F55', '#FFD15C', '#8FD45F', '#5FD3B0', '#6FA8FF', '#A78BFA', '#E07BE0']; for (let i = n - 1; i >= 0; i--) { const k = (i + 1) / n; const [a, b] = [w * (0.11 + 0.35 * k), h * (0.085 + 0.33 * k)]; const on = Math.round(level) === i; const inside = i <= level + 0.5; ctx.beginPath(); ctx.ellipse(cx, bottom - b, a, b, 0, 0, 7); ctx.fillStyle = inside ? `${tints[i]}${on ? '44' : '1E'}` : 'rgba(45, 56, 100, .25)'; ctx.fill(); ctx.strokeStyle = inside ? tints[i] : 'rgba(142, 153, 199, .35)'; ctx.lineWidth = on ? 4 : 1.6; ctx.stroke(); } for (let i = 1; i < n; i++) { const k = (i + 0.5) / n; const [a, b] = [w * (0.11 + 0.35 * k), h * (0.085 + 0.33 * k)]; const mate = mates[i - 1]; if (!mate || i > level + 0.5) continue; const t = -0.35 - i * 0.12; const spots = [[cx + Math.cos(t) * a, bottom - b + Math.sin(t) * b], [cx - Math.cos(t) * a, bottom - b + Math.sin(t) * b]]; const s = Math.min(27, w * 0.055); text(ctx, mate[0], spots[0][0], spots[0][1] + Math.sin(clock * 2 + i) * 2, { size: s }); if (mate[1]) text(ctx, mate[1], spots[1][0], spots[1][1] + Math.cos(clock * 2 + i) * 2, { size: s }); } text(ctx, icon, cx, bottom - h * 0.115, { size: Math.min(50, h * 0.13) }); const now = Math.round(level); text(ctx, `${labels.ranks[now]}: ${ranks[now][0]}`, w * 0.45, h * 0.94, { size: Math.min(23, w * 0.045), weight: 800, color: tints[now] });
        },
    };
};
