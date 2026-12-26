/** Teskari proporsionallik: y = k/x. */
export default ({ graph, labels, format }) => graph(({ k, x }) => (k ? {
    curves: [{ f: (t) => (t > 0.02 ? k / t : NaN), color: 0xffd15c }, { f: (t) => (t < -0.02 ? k / t : NaN), color: 0xffd15c }],
    points: [[x, k / x, `(${format(x, 1)}; ${format(k / x)})`]],
    lines: Math.abs(k / x) > 7 ? [] : [[[x, 0], [x, k / x]], [[0, k / x], [x, k / x]]],
    read: { value: format(k / x), area: format(Math.abs(k), 1) },
    note: [labels.title, labels.note],
} : { read: { value: '0', area: '0' }, note: [labels.title, labels.zero] }), { x: [-8, 8], y: [-7, 7], sx: 0.72, sy: 0.65 });
