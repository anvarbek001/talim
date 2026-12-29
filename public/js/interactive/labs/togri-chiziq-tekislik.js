/** To'g'ri chiziq va tekislik: yotadi, kesadi yoki parallel. */
export default ({ params, labels, readout, info, text, line, circle, shape, space, colors }) => {
    let [clock, turn] = [0, 0.4]; const state = () => (params.angle !== 0 ? 'cuts' : params.height === 0 ? 'lies' : 'parallel'); const refresh = () => { const s = state(); readout('state', labels.states[s]); readout('points', { cuts: 1, lies: labels.infinite, parallel: 0 }[s]); readout('distance', s === 'parallel' ? params.height : 0); info(labels.states[s], labels.notes[s]); }; refresh();
    return {
        change: refresh,
        drag(x, y, w) { turn = (x / w - 0.5) * 3; },
        step(dt) { clock += dt; turn += Math.cos(clock * 0.4) * dt * 0.16; },
        draw(ctx, w, h) {
            const u = Math.min(w * 0.125, h * 0.13); const at = space(w * 0.5, h * 0.5, u, turn, 0.4); const q = (params.angle * Math.PI) / 180; const H = params.height * 0.45; const p = (t) => [t * Math.cos(q), 0, H + t * Math.sin(q)]; const s = state(); const hit = s === 'cuts' ? -H / Math.sin(q) : null; const ends = [-2.9, 2.9]; const lower = (from, to) => line(ctx, [at(p(from)), at(p(to))], 'rgba(255, 159, 85, .4)', 4, [7, 6]); if (hit !== null && Math.abs(hit) < 2.9) { if (q > 0) lower(-2.9, hit); else lower(hit, 2.9); } shape(ctx, [[-3, -2.3, 0], [3, -2.3, 0], [3, 2.3, 0], [-3, 2.3, 0]].map((v) => at(v)), 'rgba(90, 169, 255, .28)', colors.blue, 2.5); const corner = at([2.6, 2, 0]); text(ctx, 'α', ...corner, { size: 21, weight: 800, color: colors.blue }); line(ctx, [at([-2.9, 0, 0]), at([2.9, 0, 0])], colors.green, s === 'lies' ? 2 : 3, [8, 6]); if (hit !== null && Math.abs(hit) < 2.9) { line(ctx, [at(p(hit)), at(p(q > 0 ? 2.9 : -2.9))], colors.orange, 6); const m = at(p(hit)); circle(ctx, ...m, 9 + Math.sin(clock * 4) * 2, colors.yellow, '#FFFFFF', 2); text(ctx, 'M', m[0] + 16, m[1] + 18, { size: 19, weight: 800, color: colors.yellow }); } else line(ctx, ends.map((t) => at(p(t))), colors.orange, 6); if (s === 'parallel') [-2, 0, 2].forEach((t) => line(ctx, [at(p(t)), at([t, 0, 0])], colors.yellow, 2.5, [5, 4])); const e = at(p(2.9)); text(ctx, 'a', e[0] + 12, e[1] - 12, { size: 21, weight: 800, color: colors.orange }); text(ctx, { cuts: 'a ∩ α = M', lies: 'a ⊂ α', parallel: 'a ∥ α' }[s], w * 0.43, h * 0.91, { size: 28, weight: 800, color: colors.yellow });
        },
    };
};
