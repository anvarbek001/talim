/** Ko'rsatkichli funksiya. */
export default ({ graph, labels, format }) => graph(({ a, level }) => {
    const root = Math.abs(a - 1) < 1e-6 ? NaN : Math.log(level) / Math.log(a);
    return {
        curves: [{ f: (x) => a ** x, color: 0x5ff0b0 }, { f: () => level, color: 0x6c8bff }],
        points: [[0, 1, '(0; 1)'], ...(Number.isFinite(root) ? [[root, level, `x = ${format(root)}`]] : [])],
        lines: Number.isFinite(root) && Math.abs(root) < 6 ? [[[root, 0], [root, level]]] : [],
        read: { kind: a > 1 ? labels.up : a < 1 ? labels.down : labels.flat, root: Number.isFinite(root) ? format(root) : '—' },
        note: [labels.title, labels.note],
    };
}, { x: [-6, 6], y: [-1, 9], sy: 0.8 });
