/** Kvadrat tengsizlik va intervallar usuli. */
export default ({ graph, labels, format }) => graph(({ sign, p, q, flip }) => {
    const a = flip ? -0.5 : 0.5;
    const [l, r] = [Math.min(p, q), Math.max(p, q)];
    const outside = (sign === 'gt') === (a > 0);
    const zones = outside ? [[-7, l], [r, 7]] : l === r ? [] : [[l, r]];
    const [x1, x2] = [format(l, 1), format(r, 1)];
    return {
        curves: [{ f: (x) => a * (x - l) * (x - r), color: 0x6c8bff }],
        points: [[l, 0, x1], ...(l === r ? [] : [[r, 0, x2]])],
        zones,
        read: { answer: outside ? `(−∞; ${x1}) ∪ (${x2}; +∞)` : zones.length ? `(${x1}; ${x2})` : labels.none },
        note: [labels.title, labels.note],
    };
}, { x: [-7, 7], y: [-7, 7], sx: 0.8, sy: 0.6 });
