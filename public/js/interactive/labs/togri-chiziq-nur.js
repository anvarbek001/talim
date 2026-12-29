/** To'g'ri chiziq, nur, kesma va yarimtekislik: cheksiz davom etishi animatsiyada ko'rinadi. */
export default ({ params, labels, readout, info, optionLabel, text, line, circle, arrow, shape, colors }) => {
    let clock = 0; const refresh = () => { readout('ends', labels.ends[params.figure]); readout('length', params.figure === 'segment' ? labels.finite : labels.infinite); readout('sign', { line: 'AB', ray: '[AB)', segment: '[AB]', plane: 'α' }[params.figure]); info(optionLabel('figure'), labels.notes[params.figure]); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const a = (params.angle * Math.PI) / 180; const [cx, cy] = [w / 2, h * 0.42]; const [dx, dy] = [Math.cos(a), -Math.sin(a)]; const at = (t) => [cx + dx * t, cy + dy * t]; const r = Math.min(w, h) * 0.24; const long = Math.max(w, h); const grow = Math.min(1, clock * 0.5); const kind = params.figure;
            if (kind === 'plane') { const side = (s, tint) => shape(ctx, [at(-long), at(long), [at(long)[0] + dy * long * s, at(long)[1] - dx * long * s], [at(-long)[0] + dy * long * s, at(-long)[1] - dx * long * s]], tint); side(1, 'rgba(90, 169, 255, .24)'); side(-1, 'rgba(255, 159, 85, .2)'); }
            const [from, to] = kind === 'segment' ? [-r, r] : kind === 'ray' ? [-r, r + (long - r) * grow] : [-r - (long - r) * grow, r + (long - r) * grow]; line(ctx, [at(from), at(to)], colors.cyan, 5);
            if (kind !== 'segment') { const signs = kind === 'ray' ? [1] : [1, -1]; signs.forEach((s) => { const k = (clock * 0.4) % 1; const t = s * (r + 30 + k * r * 1.6); arrow(ctx, ...at(t), ...at(t + s * 24), `rgba(255, 209, 92, ${1 - k})`, 4); }); }
            [[-r, 'A'], [r, 'B']].forEach(([t, name]) => { const [x, y] = at(t); circle(ctx, x, y, 9, colors.orange, '#FFFFFF', 2); text(ctx, name, x + dy * 26, y - dx * 26, { size: 21, weight: 800 }); });
            if (kind === 'plane') { const [x, y] = [cx + dy * r * 0.8, cy - dx * r * 0.8]; circle(ctx, x, y, 7, colors.green); text(ctx, 'C', x + 18, y, { size: 18, weight: 800, color: colors.green }); const [x2, y2] = [cx - dy * r * 0.8, cy + dx * r * 0.8]; circle(ctx, x2, y2, 7, colors.red); text(ctx, 'D', x2 + 18, y2, { size: 18, weight: 800, color: colors.red }); }
        },
    };
};
