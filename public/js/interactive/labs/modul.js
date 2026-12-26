/** Sonning moduli: |x − a| = b. */
export default ({ graph, labels, format }) => graph(({ a, b, sign }) => {
    const [l, r] = [format(a - b, 1), format(a + b, 1)];
    const answer = {
        eq: b < 0 ? labels.none : b === 0 ? `x = ${l}` : `x = ${l};  x = ${r}`,
        lt: b <= 0 ? labels.none : `(${l}; ${r})`,
        gt: b < 0 ? labels.all : `(−∞; ${l}) ∪ (${r}; +∞)`,
    }[sign];
    const zones = sign === 'eq' ? [] : sign === 'lt' ? (b > 0 ? [[a - b, a + b]] : []) : b < 0 ? [[-9, 9]] : [[-9, a - b], [a + b, 9]];
    return {
        curves: [{ f: (x) => Math.abs(x - a), color: 0xffd15c }, { f: () => b, color: 0x6c8bff }],
        points: b < 0 ? [] : b === 0 ? [[a, 0, l]] : [[a - b, b, l], [a + b, b, r]],
        zones,
        lines: b > 0 ? [[[a - b, 0], [a - b, b]], [[a + b, 0], [a + b, b]]] : [],
        read: { answer },
        note: [labels.title, labels.note],
    };
}, { x: [-9, 9], y: [-3, 7], sx: 0.65, sy: 0.8 });
