/** Kvadrat funksiya va parabola. */
export default ({ graph, labels, format }) => graph(({ a, b, c }) => {
    const f = (x) => a * x * x + b * x + c;
    if (!a) return { curves: [{ f, color: 0xffd15c }], read: { disc: '—', top: '—', roots: b ? format(-c / b) : '—' }, note: [labels.title, labels.line] };
    const d = b * b - 4 * a * c;
    const top = -b / (2 * a);
    const roots = d < 0 ? [] : d === 0 ? [top] : [(-b - Math.sqrt(d)) / (2 * a), (-b + Math.sqrt(d)) / (2 * a)].sort((p, q) => p - q);
    return {
        curves: [{ f, color: 0xffd15c }],
        points: [[top, f(top), labels.top], ...roots.map((x) => [x, 0, format(x, 1)])],
        lines: [[[top, -9], [top, 6]]],
        read: { disc: format(d, 2), top: `(${format(top)}; ${format(f(top))})`, roots: roots.map((x) => format(x)).join(';  ') || labels.none },
        note: [labels.title, a > 0 ? labels.up : labels.down],
    };
}, { x: [-7, 7], y: [-9, 6], sx: 0.8, sy: 0.55 });
