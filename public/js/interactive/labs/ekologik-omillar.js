/** Ekologik omillar: abiotik, biotik va antropogen omillarning organizmga ta'siri. */
export default ({ params, labels, readout, info, optionLabel, text, circle, arrow, note }) => {
    let [clock, now] = [0, 0]; const list = () => labels.factors[params.group]; const refresh = () => { const [, name, about] = list()[now]; readout('now', name); readout('group', optionLabel('group')); readout('kind', labels.kinds[params.group]); info(name, about); }; refresh();
    return {
        change() { [clock, now] = [0, 0]; refresh(); },
        step(dt) { clock += dt; const next = Math.floor(clock / 2.8) % list().length; if (next !== now) { now = next; refresh(); } },
        draw(ctx, w, h) {
            const items = list(); const [cx, cy] = [w * 0.5, h * 0.46]; const s = Math.min(w * 0.16, h * 0.2); const tint = { abiotic: '#FFD15C', biotic: '#8FD45F', human: '#FF8F7A' }[params.group]; circle(ctx, cx, cy, s * 1.5, 'rgba(95, 211, 141, .12)'); ctx.beginPath(); ctx.ellipse(cx, cy + s * 0.75, s * 1.35, s * 0.25, 0, 0, 7); ctx.fillStyle = '#4E8A3E'; ctx.fill(); const hit = Math.sin(((clock % 2.8) / 2.8) * Math.PI); text(ctx, labels.animal, cx + Math.sin(clock * 9) * hit * 2, cy + s * 0.12, { size: s * 1.25 }); items.forEach(([icon], i) => { const t = -Math.PI / 2 + (i / items.length) * Math.PI * 2; const [x, y] = [cx + Math.cos(t) * Math.min(w * 0.37, 300), cy + Math.sin(t) * h * 0.345]; const on = i === now; const r = Math.min(w * 0.078, h * 0.088, 42); const d = Math.hypot(cx - x, cy - y); const [ux, uy] = [(cx - x) / d, (cy - y) / d]; if (on) { arrow(ctx, x + ux * (r + 6), y + uy * (r + 6), cx - ux * s * 0.95, cy - uy * s * 0.95, tint, 5); for (let k = 0; k < 3; k++) { const p = r + ((clock * 0.8 + k / 3) % 1) * (d - r - s * 0.95); circle(ctx, x + ux * p, y + uy * p, 6, '#FFFFFF'); } } circle(ctx, x, y, r * (on ? 1.12 : 1), on ? '#4A5FC4' : 'rgba(45, 56, 100, .95)', on ? tint : '#56659E', on ? 4 : 2); text(ctx, icon, x, y + 1, { size: r * 1.05 }); }); note(ctx, items[now][1], w * 0.43, h * 0.935, w * 0.72, { size: 20, weight: 800, color: tint });
        },
    };
};
