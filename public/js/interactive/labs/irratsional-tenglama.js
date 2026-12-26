/** Irratsional tenglama: chet ildiz. */
export default ({ graph, labels, format }) => graph(({ a, b, shadow }) => {
    const d = (2 * b - 1) ** 2 - 4 * (b * b - a);
    const roots = d < 0 ? [] : [...new Set([(1 - 2 * b - Math.sqrt(d)) / 2, (1 - 2 * b + Math.sqrt(d)) / 2])];
    const real = roots.filter((x) => x + b >= -1e-9);
    const fake = roots.filter((x) => x + b < -1e-9);
    const show = (list) => list.map((x) => `x = ${format(x)}`).join(';  ') || labels.none;
    return {
        curves: [{ f: (x) => (x + a < 0 ? NaN : Math.sqrt(x + a)), color: 0xffd15c }, { f: (x) => x + b, color: 0x6c8bff }, ...(shadow ? [{ f: (x) => (x + a < 0 ? NaN : -Math.sqrt(x + a)), color: 0xa85a6a }] : [])],
        points: [...real.map((x) => [x, x + b, format(x)]), ...(shadow ? fake.map((x) => [x, x + b, `✗ ${format(x)}`]) : [])],
        read: { real: show(real), fake: show(fake) },
        note: [labels.title, labels.note],
    };
}, { x: [-6, 10], y: [-5, 6], sx: 0.75, sy: 0.8 });
