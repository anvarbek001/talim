/** To'g'ri to'rtburchak va kvadratning perimetri va yuzi. */
export default ({ params, labels, readout, info, format, text, line, circle, rect, colors }) => {
    let clock = 0; const refresh = () => { const { a, b } = params; readout('perimeter', `2 · (${a} + ${b}) = ${2 * (a + b)} cm`); readout('area', `${a} · ${b} = ${a * b} cm²`); info(a === b ? labels.square : labels.rectangle, labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock = (clock + dt) % 10; },
        draw(ctx, w, h) {
            const { a, b } = params; const u = Math.min((w * 0.72) / 12, (h * 0.6) / 10); const [x, y, rw, rh] = [w / 2 - (a * u) / 2, h * 0.4 - (b * u) / 2, a * u, b * u]; const count = Math.min(a * b, Math.floor(Math.max(0, clock - 4) * (a * b) / 3)); for (let i = 0; i < a * b; i++) rect(ctx, x + (i % a) * u, y + Math.floor(i / a) * u, u, u, i < count ? 'rgba(90, 169, 255, .6)' : 'rgba(142, 153, 199, .1)', { stroke: 'rgba(142, 153, 199, .4)', lineWidth: 1 }); line(ctx, [[x, y], [x + rw, y], [x + rw, y + rh], [x, y + rh], [x, y]], '#C9D8FF', 3);
            const all = 2 * (a + b); const gone = Math.min(all, clock * (all / 3.5)); const pts = [[x, y]]; let left = gone; for (const [dx, dy, n] of [[1, 0, a], [0, 1, b], [-1, 0, a], [0, -1, b]]) { const s = Math.min(n, left); const [px, py] = pts.at(-1); pts.push([px + dx * s * u, py + dy * s * u]); left -= s; if (left <= 0) break; } line(ctx, pts, colors.yellow, 6); circle(ctx, ...pts.at(-1), 9, colors.orange); text(ctx, `${a} cm`, w / 2, y - 22, { size: 19, weight: 800, color: colors.cyan }); text(ctx, `${b} cm`, Math.max(30, x - 34), y + rh / 2, { size: 19, weight: 800, color: colors.cyan }); text(ctx, clock < 4 ? `P = ${format(gone, 0)} cm` : `S = ${count} cm²`, w * 0.42, h - 38, { size: 27, weight: 800, color: clock < 4 ? colors.yellow : colors.blue });
        },
    };
};
