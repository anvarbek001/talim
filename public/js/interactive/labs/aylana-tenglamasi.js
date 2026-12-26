/** Aylana tenglamasi va nuqtalar orasidagi masofa. */
export default ({ graph, labels, format }) => graph(({ a, b, r, k }) => {
    const half = (sign) => (x) => (Math.abs(x - a) > r ? NaN : b + sign * Math.sqrt(Math.max(0, r * r - (x - a) ** 2)));
    const d = Math.abs(k - b);
    const reach = d < r ? Math.sqrt(r * r - d * d) : 0;
    const common = d < r ? [a - reach, a + reach] : d === r ? [a] : [];
    const sign = (v) => (v > 0 ? `− ${format(v, 1)}` : `+ ${format(-v, 1)}`);
    return {
        curves: [1, -1].map((s) => ({ f: half(s), color: 0xffd15c, from: a - r, to: a + r })).concat({ f: () => k, color: 0x6c8bff }),
        points: [[a, b, `(${format(a, 1)}; ${format(b, 1)})`], ...common.map((x) => [x, k, `${format(x, 1)}`])],
        lines: [[[a, b], [a, k > b ? b + r : b - r]]],
        read: { rule: `(x ${sign(a)})² + (y ${sign(b)})² = ${format(r * r)}`, common: String(common.length) },
        note: [labels.title, d < r ? labels.two : d === r ? labels.one : labels.none],
    };
}, { x: [-8, 8], y: [-7, 7], sx: 0.7, sy: 0.7 });
