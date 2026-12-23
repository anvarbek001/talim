/** Uchburchak burchaklari yig'indisi va uchburchak tengsizligi. */
export default function triangles({ params, labels, readout, format, colors, line, circle, text }) {
    const DEG = 180 / Math.PI;
    const points = [[-125, 80], [125, 80], [-30, -75]];
    let held = null;
    const COLOR = [colors.blue, colors.green, colors.yellow];
    const scaleOf = (width, height) => Math.min(width / 330, height / 270, 1.9);

    /** Uch tomondan burchaklar: a — A qarshisida. */
    function solve(a, b, c) {
        const angle = (x, y, z) => Math.acos(Math.max(-1, Math.min(1, (y * y + z * z - x * x) / (2 * y * z)))) * DEG;
        return [angle(a, b, c), angle(b, a, c), angle(c, a, b)];
    }
    const distance = (p, q) => Math.hypot(p[0] - q[0], p[1] - q[1]);
    const sides = () => (params.view === 'inequality' ? [params.a, params.b, params.c] : [distance(points[1], points[2]), distance(points[0], points[2]), distance(points[0], points[1])]);
    const possible = ([a, b, c]) => a < b + c && b < a + c && c < a + b;

    function describe() {
        const s = sides();
        if (!possible(s)) { readout('angles', '—'); readout('sum', '—'); readout('byAngles', labels.impossible); readout('bySides', labels.impossible); return; }
        const [a, b] = solve(...s).map(Math.round);
        const shown = [a, b, 180 - a - b];
        readout('angles', shown.map((value) => `${value}°`).join(', '));
        readout('sum', `${shown.join('° + ')}° = 180°`);
        const largest = Math.max(...shown);
        readout('byAngles', largest === 90 ? labels.right : largest > 90 ? labels.obtuse : labels.acute);
        const same = (x, y) => Math.abs(x - y) / Math.max(x, y) < 0.015;
        const equal = [same(s[0], s[1]), same(s[1], s[2]), same(s[0], s[2])].filter(Boolean).length;
        readout('bySides', equal === 3 ? labels.equilateral : equal ? labels.isosceles : labels.scalene);
    }
    describe();

    function sector(ctx, center, from, to, radius, color) {
        let turn = Math.atan2(to[1] - center[1], to[0] - center[0]) - Math.atan2(from[1] - center[1], from[0] - center[0]);
        turn = Math.atan2(Math.sin(turn), Math.cos(turn));
        const start = Math.atan2(from[1] - center[1], from[0] - center[0]);
        ctx.beginPath();
        ctx.moveTo(...center);
        ctx.arc(...center, radius, start, start + turn, turn < 0);
        ctx.closePath();
        ctx.globalAlpha = 0.55;
        ctx.fillStyle = color;
        ctx.fill();
        ctx.globalAlpha = 1;
        return [center[0] + Math.cos(start + turn / 2) * radius * 1.45, center[1] + Math.sin(start + turn / 2) * radius * 1.45];
    }

    function drawAngles(ctx, width, height) {
        const k = scaleOf(width, height);
        const p = points.map(([x, y]) => [width / 2 + x * k, height / 2 - 6 + y * k]);
        const shown = solve(...sides()).map(Math.round);
        shown[2] = 180 - shown[0] - shown[1];
        ctx.beginPath();
        p.forEach((point) => ctx.lineTo(...point));
        ctx.closePath();
        ctx.fillStyle = 'rgba(122, 150, 255, .13)';
        ctx.fill();
        const radius = 30 * Math.min(k, 1.3);
        p.forEach((point, i) => {
            const label = sector(ctx, point, p[(i + 1) % 3], p[(i + 2) % 3], radius, COLOR[i]);
            text(ctx, `${shown[i]}°`, ...label, { size: 13, weight: 700 });
        });
        if (params.parallel) {
            const [a, b, c] = p;
            const way = [(b[0] - a[0]) / distance(a, b), (b[1] - a[1]) / distance(a, b)];
            const [left, right] = [-1, 1].map((side) => [c[0] + way[0] * side * 400, c[1] + way[1] * side * 400]);
            line(ctx, [left, right], colors.muted, 2, [7, 6]);
            sector(ctx, c, left, a, radius, COLOR[0]);
            sector(ctx, c, right, b, radius, COLOR[1]);
        }
        line(ctx, [...p, p[0]], colors.text, 3);
        const center = [0, 1].map((axis) => (p[0][axis] + p[1][axis] + p[2][axis]) / 3);
        p.forEach((point, i) => {
            circle(ctx, ...point, 9, COLOR[i], '#fff', 2);
            const far = distance(point, center) || 1;
            text(ctx, 'ABC'[i], point[0] + ((point[0] - center[0]) / far) * 20, point[1] + ((point[1] - center[1]) / far) * 20, { size: 16, weight: 800, color: COLOR[i] });
        });
        text(ctx, labels.hint, 14, height - 20, { align: 'left', size: 12, color: colors.muted });
    }

    function drawSides(ctx, width, height) {
        const { a, b, c } = params;
        const works = possible([a, b, c]);
        /* Yasab bo'lmasa, a va b tomonlar uchrashmasligi ko'rinadigan qilib yotqiziladi. */
        const tilt = 0.2;
        const apex = (b * b + c * c - a * a) / (2 * c);
        const tall = works ? Math.sqrt(Math.max(0, b * b - apex * apex)) : 0;
        const towards = a + b <= c || b > a ? 1 : -1;
        const endB = works ? [apex, tall] : [(a + b <= c ? 1 : towards) * b * Math.cos(tilt), b * Math.sin(tilt)];
        const endA = works ? endB : [c - (a + b <= c ? 1 : -towards) * a * Math.cos(tilt), a * Math.sin(tilt)];
        const xs = [0, c, endA[0], endB[0]];
        const [low, high] = [Math.min(...xs), Math.max(...xs)];
        const top = Math.max(endA[1], endB[1], 1);
        const unit = Math.min((width - 70) / (high - low), (height - 150) / top, 60);
        const base = height / 2 + (top * unit) / 2;
        const at = ([x, y]) => [width / 2 + (x - (low + high) / 2) * unit, base - y * unit];
        const [A, B, P, Q] = [at([0, 0]), at([c, 0]), at(endB), at(endA)];
        if (works) {
            ctx.beginPath();
            [A, B, P].forEach((point) => ctx.lineTo(...point));
            ctx.fillStyle = 'rgba(95, 211, 141, .18)';
            ctx.fill();
        }
        ctx.save();
        ctx.beginPath();
        ctx.rect(0, 0, width, base);
        ctx.clip();
        circle(ctx, ...A, b * unit, null, 'rgba(95, 211, 141, .35)', 1.5);
        circle(ctx, ...B, a * unit, null, 'rgba(90, 169, 255, .35)', 1.5);
        ctx.restore();
        line(ctx, [A, B], colors.yellow, 5);
        line(ctx, [A, P], colors.green, 5);
        line(ctx, [B, Q], colors.blue, 5);
        [A, B, P, Q].forEach((point) => circle(ctx, ...point, 5, '#fff'));
        const name = (p, q, value, color, dx) => text(ctx, value, (p[0] + q[0]) / 2 + dx, (p[1] + q[1]) / 2 - 14, { color, size: 14 });
        name(A, P, `b = ${format(b)}`, colors.green, works ? -24 : 0);
        name(B, Q, `a = ${format(a)}`, colors.blue, works ? 24 : 0);
        text(ctx, `c = ${format(c)}`, (A[0] + B[0]) / 2, base + 20, { color: colors.yellow, size: 14 });
        const [x, y, z] = [a, b, c].sort((p, q) => p - q);
        text(ctx, `${format(x)} + ${format(y)} ${works ? '>' : x + y === z ? '=' : '<'} ${format(z)}`, width / 2, 24, { size: 18, weight: 800, color: works ? colors.green : colors.red });
    }

    return {
        freeDrag: true,
        change: describe,
        drag(x, y, width, height) {
            if (params.view !== 'angles') return;
            const k = scaleOf(width, height);
            const point = [(x - width / 2) / k, (y - height / 2 + 6) / k];
            if (held === null) {
                const near = points.map((p, i) => [distance(p, point), i]).sort((p, q) => p[0] - q[0])[0];
                held = near[0] * k < 46 ? near[1] : -1;
            }
            if (held < 0) return;
            const next = [Math.max(-145, Math.min(145, point[0])), Math.max(-108, Math.min(100, point[1]))];
            const [p, q] = points.filter((_, i) => i !== held);
            const area = Math.abs((p[0] - next[0]) * (q[1] - next[1]) - (q[0] - next[0]) * (p[1] - next[1]));
            if (area < 3500) return;
            points[held] = next;
            describe();
        },
        drop() { held = null; },
        draw(ctx, width, height) { (params.view === 'angles' ? drawAngles : drawSides)(ctx, width, height); },
    };
}
