/** Murakkab foiz va o'sish modeli. */
export default ({ graph, labels, format }) => graph(({ rate, years, fall }) => {
    const step = 1 + ((fall ? -1 : 1) * rate) / 100;
    const grown = (t) => 100 * step ** t;
    const plain = (t) => Math.max(0, 100 * (1 + (step - 1) * t));
    return {
        curves: [{ f: grown, color: 0xffd15c, from: 0 }, { f: plain, color: 0x6c8bff, from: 0 }],
        points: [[years, grown(years), format(grown(years), 0)], [years, plain(years), format(plain(years), 0)]],
        lines: [[[years, 0], [years, Math.min(1000, grown(years))]]],
        read: { compound: format(grown(years), 1), simple: format(plain(years), 1), double: fall ? '—' : `${format(Math.log(2) / Math.log(step), 1)} ${labels.yr}` },
        note: [labels.title, fall ? labels.half : labels.note],
    };
}, { x: [0, 20], y: [0, 1000], sx: 0.6, sy: 0.0085, ticks: [2, 100] });
