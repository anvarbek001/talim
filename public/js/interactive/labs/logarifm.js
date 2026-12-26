/** Logarifm va logarifmik funksiya. */
export default ({ graph, labels, format }) => graph(({ a, x, mirror }) => {
    if (Math.abs(a - 1) < 1e-6) return { read: { value: '—', check: '—' }, note: [labels.title, labels.one] };
    const value = Math.log(x) / Math.log(a);
    return {
        curves: [{ f: (t) => (t > 0 ? Math.log(t) / Math.log(a) : NaN), color: 0xffd15c }, ...(mirror ? [{ f: (t) => a ** t, color: 0x5ff0b0 }, { f: (t) => t, color: 0x7f8bb0 }] : [])],
        points: [[1, 0, '(1; 0)'], [x, value, format(value)]],
        lines: [[[x, 0], [x, value]]],
        read: { value: format(value, 3), check: `${format(a, 1)}^${format(value)} = ${format(x, 1)}` },
        note: [labels.title, labels.note],
    };
}, { x: [-4, 9], y: [-5, 6], sx: 0.9, sy: 0.75 });
