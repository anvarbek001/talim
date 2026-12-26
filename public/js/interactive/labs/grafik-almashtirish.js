/** Grafiklarni almashtirish. */
export default ({ graph, labels, format, optionLabel }) => graph(({ base, m, n, k }) => {
    const f = { square: (x) => x * x, root: Math.sqrt, modul: Math.abs, sine: Math.sin, cube: (x) => x ** 3, back: (x) => (Math.abs(x) < 0.01 ? NaN : 1 / x) }[base];
    const sign = (v) => (v < 0 ? '− ' : '+ ') + format(Math.abs(v), 1);
    const inner = m ? `(x ${sign(-m)})` : 'x';
    return {
        curves: [{ f: (x) => k * f(x - m) + n, color: 0xffd15c }, { f, color: 0x6d7899 }],
        points: [[m, base === 'back' ? NaN : k * f(0) + n, `(${format(m, 1)}; ${format(n, 1)})`]],
        read: { rule: `y = ${format(k)}·${optionLabel('base').replace('x', inner)} ${sign(n)}` },
        note: [labels.title, labels.note],
    };
}, { x: [-7, 7], y: [-6, 6], sx: 0.8, sy: 0.75 });
