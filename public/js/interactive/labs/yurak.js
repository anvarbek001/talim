/** Yurak sikli: to'rt bo'lma, klapanlar, qon yo'li va EKG. Koordinatalar 100×100 shartli birlikda. */
export default function heart({ params, labels, readout, format, colors, line, circle, text }) {
    const BLUE = '#4C7DFF';
    const RED = '#FF5563';
    /** Sikl ulushlari: bo'lmachalar qisqarishi 0–0.13, qorinchalar 0.13–0.5, bo'shashish 0.5–1. */
    const ATRIA_END = 0.13;
    const VENTRICLES_END = 0.5;
    let phase = 0;

    const bump = (from, to) => (phase < from || phase > to ? 0 : Math.sin(((phase - from) / (to - from)) * Math.PI));

    /* gates — klapanlar turgan nuqtalar: qon u yerda klapan ochilishini kutadi. */
    const routes = [
        { color: BLUE, points: [[21, -4], [22, 14], [27, 33], [32, 52], [36, 72], [43, 66], [44, 50], [46, 30], [40, 18], [12, 12]], av: 3, out: 6 },
        { color: BLUE, points: [[14, 104], [15, 70], [21, 46], [32, 52], [38, 76], [43, 64], [44, 50], [46, 30], [52, 20], [92, 22]], av: 3, out: 6 },
        { color: RED, points: [[104, 38], [88, 39], [74, 40], [68, 53], [66, 76], [57, 66], [55, 50], [56, 26], [60, 8], [74, 3], [83, 12], [97, 104]], av: 3, out: 6 },
        { color: RED, points: [[104, 48], [88, 46], [74, 44], [68, 53], [64, 72], [57, 62], [55, 50], [56, 26], [58, 8], [62, -5]], av: 3, out: 6 },
    ].map((route) => {
        const lengths = [0];
        for (let i = 1; i < route.points.length; i++) lengths.push(lengths[i - 1] + Math.hypot(route.points[i][0] - route.points[i - 1][0], route.points[i][1] - route.points[i - 1][1]));
        return { ...route, lengths, total: lengths.at(-1) };
    });
    const cells = routes.flatMap((route) => Array.from({ length: 17 }, (_, i) => ({ route, position: (route.total * i) / 17, shift: ((i * 37) % 11) / 11 - 0.5 })));

    function locate({ route, position, shift }) {
        const index = Math.max(1, route.lengths.findIndex((length) => length >= position));
        const [a, b] = [route.points[index - 1], route.points[index]];
        const t = (position - route.lengths[index - 1]) / (route.lengths[index] - route.lengths[index - 1]);
        const length = Math.hypot(b[0] - a[0], b[1] - a[1]);
        return [a[0] + (b[0] - a[0]) * t - ((b[1] - a[1]) / length) * shift * 5, a[1] + (b[1] - a[1]) * t + ((b[0] - a[0]) / length) * shift * 5];
    }

    const cycle = () => 60 / params.rate;
    function describe() {
        readout('cycle', `${format(cycle())} ${labels.second}`);
        readout('output', `${format((params.rate * 70) / 1000, 1)} ${labels.litre}`);
    }
    describe();

    function moveBlood(dt) {
        const ejecting = phase > ATRIA_END && phase < VENTRICLES_END;
        cells.forEach((cell) => {
            const { route } = cell;
            const av = route.lengths[route.av];
            const out = route.lengths[route.out];
            const inVentricle = cell.position >= av && cell.position < out;
            const speed = cell.position < av ? (ejecting ? 22 : 40) : inVentricle ? (ejecting ? 95 : 26) : (ejecting ? 80 : 22);
            let next = cell.position + speed * dt * (0.85 + Math.abs(cell.shift) * 0.5);
            if (cell.position < av && next >= av && ejecting) next = av - 0.4 - Math.abs(cell.shift) * 5;
            if (cell.position < out && next >= out && !ejecting) next = out - 0.4 - Math.abs(cell.shift) * 9;
            cell.position = next % route.total;
        });
    }

    const ecg = (p) => {
        const wave = (center, spread, size) => size * Math.exp(-(((p - center) / spread) ** 2));
        return wave(0.04, 0.022, 0.16) - wave(0.115, 0.008, 0.12) + wave(0.135, 0.01, 1) - wave(0.158, 0.009, 0.24) + wave(0.4, 0.045, 0.28);
    };

    return {
        change: describe,
        step(dt) {
            const scaled = dt * (params.slow / 100);
            phase = (phase + scaled / cycle()) % 1;
            moveBlood(scaled * (0.8 / cycle()));
            readout('phase', phase < ATRIA_END ? labels.atria : phase < VENTRICLES_END ? labels.ventricles : labels.rest);
        },
        draw(ctx, width, height) {
            const ecgHeight = 64;
            const scale = Math.min((height - ecgHeight - 30) / 108, width / 150);
            const px = (x, y) => [width / 2 + (x - 52) * scale, 20 + (y + 4) * scale];
            const path = (points, color, thickness) => {
                const p = points.map(([x, y]) => px(x, y));
                ctx.beginPath();
                ctx.moveTo(...p[0]);
                for (let i = 1; i < p.length - 1; i++) ctx.quadraticCurveTo(...p[i], (p[i][0] + p[i + 1][0]) / 2, (p[i][1] + p[i + 1][1]) / 2);
                ctx.lineTo(...p.at(-1));
                ctx.strokeStyle = color;
                ctx.lineWidth = thickness * scale;
                ctx.lineCap = 'butt';
                ctx.stroke();
            };
            const vessel = (points, color, fill, thickness = 9) => { path(points, color, thickness + 2.4); path(points, fill, thickness); };
            const DARK_BLUE = '#1B2C66';
            const DARK_RED = '#5E1C30';

            vessel([[14, 106], [15, 74], [21, 46]], BLUE, DARK_BLUE);
            vessel([[21, -5], [22, 14], [26, 34]], BLUE, DARK_BLUE);
            vessel([[106, 38], [88, 39], [74, 41]], RED, DARK_RED, 6);
            vessel([[106, 48], [88, 46], [74, 45]], RED, DARK_RED, 6);
            vessel([[55, 56], [56, 26], [59, 4], [74, -1], [85, 12], [97, 106]], RED, DARK_RED, 8);
            vessel([[60, 6], [62, -6]], RED, DARK_RED, 5);
            vessel([[44, 56], [46, 30], [40, 17], [10, 12]], BLUE, DARK_BLUE, 7);
            vessel([[46, 34], [52, 20], [94, 22]], BLUE, DARK_BLUE, 6);

            const atria = 1 - bump(0, ATRIA_END + 0.05) * 0.14;
            const ventricles = 1 - bump(ATRIA_END, VENTRICLES_END + 0.04) * 0.17;
            const chamber = (x, y, rx, ry, squeeze, fill, stroke, wall, tilt = 0) => {
                ctx.beginPath();
                ctx.ellipse(...px(x, y), rx * scale * squeeze, ry * scale * squeeze, tilt, 0, Math.PI * 2);
                ctx.fillStyle = fill;
                ctx.fill();
                ctx.strokeStyle = stroke;
                ctx.lineWidth = wall * scale;
                ctx.stroke();
            };
            chamber(36, 72, 14, 21, ventricles, DARK_BLUE, '#B5526A', 2.4, -0.22);
            chamber(65, 73, 13, 23, ventricles, DARK_RED, '#B5526A', 5.4, 0.2);
            chamber(27, 40, 13, 13, atria, DARK_BLUE, '#D0768A', 1.8);
            chamber(73, 42, 12, 11, atria, DARK_RED, '#D0768A', 1.8);

            const ejecting = phase > ATRIA_END && phase < VENTRICLES_END;
            const valve = (x, y, reach, open) => {
                [-1, 1].forEach((side) => {
                    const hinge = px(x + side * reach, y);
                    const tip = open ? px(x + side * reach * 0.75, y + reach * 0.9) : px(x, y + 1.6);
                    line(ctx, [hinge, tip], '#FFF3D6', Math.max(2.5, scale * 0.9));
                });
            };
            valve(32, 53, 5.5, !ejecting);
            valve(69, 53, 5.5, !ejecting);
            const outlet = (x, y, open) => [-1, 1].forEach((side) => line(ctx, [px(x + side * 3.8, y), open ? px(x + side * 3, y - 4) : px(x, y + 1)], '#FFF3D6', Math.max(2, scale * 0.8)));
            outlet(44, 49, ejecting);
            outlet(55, 49, ejecting);

            cells.forEach((cell) => {
                if (cell.position <= 0) return;
                circle(ctx, ...px(...locate(cell)), Math.max(2.2, scale * 0.95), cell.route.color === BLUE ? '#8FB0FF' : '#FF9AA3');
            });

            if (params.names) {
                const size = Math.max(10, Math.min(13, scale * 3.2));
                const name = (value, x, y, options = {}) => {
                    ctx.lineWidth = 4;
                    ctx.strokeStyle = 'rgba(16, 20, 42, .8)';
                    ctx.font = `600 ${size}px Inter, system-ui, sans-serif`;
                    ctx.textAlign = options.align ?? 'center';
                    ctx.textBaseline = 'middle';
                    ctx.strokeText(value, ...px(x, y));
                    text(ctx, value, ...px(x, y), { size, ...options });
                };
                name(labels.ra, 26, 39);
                name(labels.la, 75, 36);
                name(labels.rv, 34, 71);
                name(labels.lv, 67, 84);
                name(labels.cava, 13, 3, { align: 'right', color: '#A9BEFF' });
                name(labels.pulmonary, 6, 21, { align: 'center', color: '#A9BEFF' });
                name(labels.aorta, 90, 4, { align: 'left', color: '#FFB0B7' });
                name(labels.vein, 101, 56, { align: 'center', color: '#FFB0B7' });
            }

            const base = height - 26;
            const span = Math.max(width - 190, width * 0.4);
            const trace = Array.from({ length: Math.floor(span / 1.5) }, (_, i) => {
                const p = (((phase + (i * 1.5 - span) / 190) % 1) + 1) % 1;
                return [16 + i * 1.5, base - ecg(p) * 38];
            });
            line(ctx, trace, colors.green, 2);
            circle(ctx, 16 + span, base - ecg(phase) * 38, 4, '#fff');
            text(ctx, labels.ecg, 16, base - 40, { align: 'left', size: 12, color: colors.green });
        },
    };
}
