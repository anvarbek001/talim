/** Funksiya grafigi: beshta asosiy funksiya, nollari va muhim nuqtalari. */
export default function functionGraph({ params, labels, readout, format, colors, line, circle, text }) {
    let traceX = 2;
    let markers = [];

    const functions = {
        linear: ({ a, b }) => (x) => a * x + b,
        quadratic: ({ a, b, c }) => (x) => a * x * x + b * x + c,
        modulus: ({ a, b, c }) => (x) => a * Math.abs(x + b) + c,
        hyperbola: ({ a, b, c }) => (x) => (Math.abs(x + b) < 1e-9 ? NaN : a / (x + b) + c),
        sine: ({ a, b, c }) => (x) => a * Math.sin(b * x) + c,
    };
    const value = (x) => functions[params.kind](params)(x);

    /** "+ 3", "− 2" yoki bo'sh satr. */
    const term = (number, suffix = '') => (number === 0 ? '' : ` ${number > 0 ? '+' : '−'} ${suffix && Math.abs(number) === 1 ? '' : format(Math.abs(number))}${suffix}`);
    const lead = (number, suffix) => (number === 1 ? suffix : number === -1 ? `−${suffix}` : `${format(number)}${suffix}`);
    const tidy = (equation) => {
        const body = equation.trim().replace(/^\+ /, '').replace(/^− /, '−');
        return `y = ${body || '0'}`;
    };

    function describe() {
        const { kind, a, b, c } = params;
        let equation = '';
        let roots = [];
        let feature = labels.constant;
        let everywhere = false;
        markers = [];

        if (kind === 'linear') {
            equation = tidy((a ? lead(a, 'x') : '') + term(b));
            if (a) { roots = [-b / a]; feature = `${labels.slope}: ${format(a)}`; }
            everywhere = !a && !b;
        } else if (kind === 'quadratic') {
            equation = tidy((a ? lead(a, 'x²') : '') + term(b, 'x') + term(c));
            if (a) {
                const discriminant = b * b - 4 * a * c;
                if (discriminant === 0) roots = [-b / (2 * a)];
                if (discriminant > 0) roots = [-1, 1].map((sign) => (-b + sign * Math.sqrt(discriminant)) / (2 * a)).sort((p, q) => p - q);
                markers = [[-b / (2 * a), c - (b * b) / (4 * a)]];
            } else if (b) { roots = [-c / b]; feature = `${labels.slope}: ${format(b)}`; }
            everywhere = !a && !b && !c;
        } else if (kind === 'modulus') {
            equation = tidy((a ? lead(a, b ? `|x${term(b)}|` : '|x|') : '') + term(c));
            if (a) {
                markers = [[-b, c]];
                const reach = -c / a;
                if (reach === 0) roots = [-b];
                if (reach > 0) roots = [-b - reach, -b + reach];
            }
            everywhere = !a && !c;
        } else if (kind === 'hyperbola') {
            equation = tidy((a ? `${format(a)} / ${b ? `(x${term(b)})` : 'x'}` : '') + term(c));
            if (a) {
                feature = `${labels.asymptotes}: x = ${format(-b)}, y = ${format(c)}`;
                if (c) roots = [-a / c - b];
            }
            everywhere = !a && !c;
        } else {
            const wave = a && b;
            equation = tidy((wave ? lead(a, `sin(${lead(b, 'x')})`) : '') + term(c));
            if (wave) {
                feature = `${labels.period}: ${format((2 * Math.PI) / Math.abs(b))}`;
                const ratio = -c / a;
                if (Math.abs(ratio) <= 1) {
                    const first = Math.asin(ratio);
                    const found = new Set();
                    for (let n = -30; n <= 30; n++) [first + 2 * Math.PI * n, Math.PI - first + 2 * Math.PI * n].forEach((u) => { if (Math.abs(u / b) <= 10) found.add(Number((u / b).toFixed(4))); });
                    roots = [...found].sort((p, q) => p - q);
                }
            }
            everywhere = !wave && !c;
        }

        if (markers.length) feature = `${labels.vertex}: (${format(markers[0][0])}; ${format(markers[0][1])})`;
        const shown = roots.slice().sort((p, q) => Math.abs(p) - Math.abs(q)).slice(0, 4).sort((p, q) => p - q).map((root) => format(root));
        readout('equation', equation);
        readout('roots', everywhere ? labels.all : roots.length ? shown.join('; ') + (roots.length > 4 ? ' …' : '') : labels.none);
        readout('feature', feature);
        markers = [...markers, ...roots.map((root) => [root, 0])];
    }
    describe();

    return {
        hover: true,
        change: describe,
        drag(x, y, width) { traceX = Math.round(((x - width / 2) / (width / 20)) * 20) / 20; },
        draw(ctx, width, height) {
            const unit = width / 20;
            const px = (x, y) => [width / 2 + x * unit, height / 2 - y * unit];
            const rows = Math.ceil(height / unit / 2);
            const every = unit < 26 ? 2 : 1;
            for (let i = -10; i <= 10; i++) line(ctx, [[px(i, 0)[0], 0], [px(i, 0)[0], height]], colors.grid, 1);
            for (let i = -rows; i <= rows; i++) line(ctx, [[0, px(0, i)[1]], [width, px(0, i)[1]]], colors.grid, 1);
            line(ctx, [[0, height / 2], [width, height / 2]], colors.axis, 2);
            line(ctx, [[width / 2, 0], [width / 2, height]], colors.axis, 2);
            for (let i = -9; i <= 9; i++) if (i && i % every === 0) text(ctx, format(i), px(i, 0)[0], height / 2 + 13, { size: 11, color: colors.muted });
            for (let i = 1 - rows; i < rows; i++) if (i && i % every === 0) text(ctx, format(i), width / 2 - 8, px(0, i)[1], { size: 11, color: colors.muted, align: 'right' });
            text(ctx, 'x', width - 12, height / 2 - 12, { color: colors.text });
            text(ctx, 'y', width / 2 + 13, 12, { color: colors.text });

            if (params.kind === 'hyperbola' && params.a) {
                line(ctx, [[px(-params.b, 0)[0], 0], [px(-params.b, 0)[0], height]], colors.orange, 1.5, [6, 6]);
                line(ctx, [[0, px(0, params.c)[1]], [width, px(0, params.c)[1]]], colors.orange, 1.5, [6, 6]);
            }

            let segment = [];
            const flush = () => { if (segment.length > 1) line(ctx, segment, colors.cyan, 3); segment = []; };
            let previous = NaN;
            for (let i = 0; i <= width; i++) {
                const x = (i - width / 2) / unit;
                const y = value(x);
                const broken = params.kind === 'hyperbola' && Math.sign(x + params.b) !== Math.sign(previous + params.b);
                if (!Number.isFinite(y) || broken) flush();
                if (Number.isFinite(y)) segment.push([i, Math.max(-height, Math.min(height * 2, px(0, y)[1]))]);
                previous = x;
            }
            flush();

            markers.forEach(([x, y]) => circle(ctx, ...px(x, y), 5.5, colors.yellow));
            const y = value(traceX);
            if (Number.isFinite(y)) {
                const [x, top] = px(traceX, y);
                line(ctx, [[x, height / 2], [x, top], [width / 2, top]], 'rgba(255, 107, 107, .6)', 1.5, [4, 5]);
                circle(ctx, x, top, 6.5, colors.red, '#fff', 2);
                readout('point', `(${format(traceX)}; ${format(y)})`);
            } else readout('point', labels.none);
        },
    };
}
