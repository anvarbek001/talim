/** Funksiya xossalari. */
export default ({ graph, labels, format }) => graph(({ fn, x, mirror }) => {
    const SET = {
        sq: [(t) => t * t - 4, labels.all, 'even', [[0, 6]], '(0; +∞)'],
        cu: [(t) => t ** 3 - 3 * t, labels.all, 'odd', [[-6, -1], [1, 6]], '(−∞; −1) ∪ (1; +∞)'],
        ro: [(t) => (t < -4 ? NaN : Math.sqrt(t + 4)), 'x ≥ −4', 'none', [[-4, 6]], '(−4; +∞)'],
        fr: [(t) => (Math.abs(t * t - 4) < 0.02 ? NaN : 1 / (t * t - 4)), 'x ≠ ±2', 'even', [[-6, -2], [-2, 0]], '(−∞; −2) ∪ (−2; 0)'],
        ev: [(t) => Math.abs(t) - 2, labels.all, 'even', [[0, 6]], '(0; +∞)'],
        li: [(t) => t / 2 + 1, labels.all, 'none', [[-6, 6]], '(−∞; +∞)'],
    };
    const [f, domain, even, zones, grow] = SET[fn];
    const show = (v) => (Number.isFinite(v) ? format(v) : labels.out);
    return {
        curves: [{ f, color: 0x5fd3ff }],
        points: [[x, f(x), 'x'], ...(mirror ? [[-x, f(-x), '−x']] : [])],
        zones,
        read: { value: show(f(x)), back: show(f(-x)), domain, even: labels.names[even], grow },
        note: [labels.title, labels.note],
    };
}, { x: [-6, 6], y: [-5, 6], sx: 0.95, sy: 0.8 });
