/** Trigonometrik funksiyalar grafigi. */
export default ({ graph, labels, format }) => graph(({ fn, k, w, p }) => {
    const base = { sin: Math.sin, cos: Math.cos, tan: Math.tan, cot: (x) => 1 / Math.tan(x), asin: Math.asin, atan: Math.atan }[fn];
    const inverse = fn === 'asin' || fn === 'atan';
    const period = fn === 'sin' || fn === 'cos' ? 2 : 1;
    const f = (x) => k * base(w * x + p);
    return {
        curves: [{ f, color: 0xff7ac6 }],
        points: inverse || period === 1 ? [] : [[(fn === 'sin' ? Math.PI / 2 - p : -p) / w, k, `A = ${format(k)}`]],
        lines: period === 2 && !inverse ? [[[-7, k], [7, k]], [[-7, -k], [7, -k]]] : [],
        read: {
            period: inverse ? labels.no : `${format(period / w)}π ≈ ${format((period * Math.PI) / w)}`,
            range: fn === 'asin' ? `[−${format((k * Math.PI) / 2)}; ${format((k * Math.PI) / 2)}]` : fn === 'atan' ? `(−${format((k * Math.PI) / 2)}; ${format((k * Math.PI) / 2)})` : period === 2 ? `[−${format(k)}; ${format(k)}]` : '(−∞; +∞)',
            even: fn === 'cos' ? labels.even : labels.odd,
        },
        note: [labels.title, inverse ? labels.inv : labels.note],
    };
}, { x: [-7, 7], y: [-5, 5], sx: 0.9, sy: 0.7, ticks: [Math.PI / 2, 1] });
