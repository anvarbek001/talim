/** Statistika: o'rtacha qiymat, mediana, moda va tarqoqlik. */
export default function statistics({ params, labels, readout, format, colors, line, text, rect, circle }) {
    const SETS = { marks: [4, 5, 3, 4, 5, 5, 2, 4, 3, 5], heat: [32, 35, 38, 41, 40, 37, 36, 39, 41, 38], salary: [3, 3.5, 4, 3, 4.5, 3.5, 3, 4, 5, 30] };
    let data = [...SETS.marks];
    let view = [];
    const sorted = () => [...data].sort((a, b) => a - b);
    const mean = () => data.reduce((a, b) => a + b, 0) / data.length;
    const median = () => { const s = sorted(); return s.length % 2 ? s[(s.length - 1) / 2] : (s[s.length / 2 - 1] + s[s.length / 2]) / 2; };
    function describe() { const count = {}; data.forEach((v) => { count[v] = (count[v] ?? 0) + 1; }); const top = Math.max(...Object.values(count)); const m = mean(); const variance = data.reduce((s, v) => s + (v - m) ** 2, 0) / data.length; readout('mean', format(m)); readout('median', format(median())); readout('mode', top === 1 ? labels.none : Object.keys(count).filter((v) => count[v] === top).map(Number).sort((a, b) => a - b).map((v) => format(v)).join('; ')); readout('range', format(Math.max(...data) - Math.min(...data))); readout('deviation', format(Math.sqrt(variance))); }
    describe();
    const scale = () => ({ marks: 6, heat: 50, salary: 34 }[params.data]);
    return {
        change(id) { if (id === 'data') data = [...SETS[params.data]]; describe(); },
        action() { data = [...SETS[params.data]]; describe(); },
        drag(x, y, width, height) { if (params.sort) return; const i = Math.floor(((x - 24) / (width - 48)) * data.length); if (i < 0 || i >= data.length) return; const step = params.data === 'salary' ? 0.5 : 1; data[i] = Math.max(step, Math.min(scale(), Math.round((((height * 0.74 - y) / (height * 0.6)) * scale()) / step) * step)); describe(); },
        step(dt) { const goal = params.sort ? sorted() : data; view = goal.map((v, i) => (view[i] ?? 0) + (v - (view[i] ?? 0)) * Math.min(1, dt * 8)); },
        draw(ctx, width, height) {
            const base = height * 0.74; const u = (height * 0.6) / scale(); const step = (width - 48) / data.length; line(ctx, [[20, base], [width - 20, base]], colors.axis, 2);
            view.forEach((v, i) => { const x = 24 + i * step; const middle = params.sort && (i === 4 || i === 5); rect(ctx, x + step * 0.12, base - v * u, step * 0.76, v * u, middle ? colors.yellow : colors.blue, { radius: [4, 4, 0, 0] }); text(ctx, format((params.sort ? sorted() : data)[i], 1), x + step / 2, base - v * u - 9, { size: 12 }); });
            [[mean(), colors.green, labels.mean, 20, 'left'], [median(), colors.orange, labels.median, width - 20, 'right']].forEach(([v, color, name, x, align]) => { line(ctx, [[20, base - v * u], [width - 20, base - v * u]], color, 2, [7, 5]); circle(ctx, x, base - v * u, 4, color); text(ctx, name, x, base + (align === 'left' ? 18 : 18), { size: 12.5, color, align }); });
            if (!params.sort) text(ctx, labels.hint, 16, height - 26, { align: 'left', size: 12, color: colors.muted });
        },
    };
}
