/** Ovqat hazm qilish sistemasi: luqma yo'li va a'zolar. Koordinatalar 100 × 140 birlikda. */
export default function digestion({ params, labels, readout, set, info, optionLabel, colors, circle, text }) {
    const ROUTE = [
        ['mouth', [[38, 17], [47, 16], [52, 20]]],
        ['esophagus', [[53, 28], [53, 40], [53, 52]]],
        ['stomach', [[60, 56], [67, 63], [65, 72], [57, 76], [48, 75]]],
        ['small', [[43, 80], [44, 88], [58, 89], [61, 94], [42, 96], [40, 102], [59, 103], [60, 109], [44, 111], [36, 112]]],
        ['large', [[31, 110], [30, 98], [31, 85], [50, 83], [69, 85], [70, 98], [69, 112], [58, 119], [50, 122], [50, 134]]],
    ];
    const points = ROUTE.flatMap(([organ, list]) => list.map((point) => ({ organ, point })));
    const SPEED = { mouth: 9, esophagus: 22, stomach: 7, small: 16, large: 15 };
    const CENTER = { mouth: [45, 15], esophagus: [53, 38], stomach: [62, 66], liver: [38, 62], pancreas: [55, 79], small: [50, 99], large: [70, 98] };
    let segment = 0;
    let along = 0;
    let clock = 0;

    function describe() {
        const [time, ph, digests, explanation] = labels[params.organ];
        readout('time', time);
        readout('ph', ph);
        readout('digests', digests);
        info(optionLabel('organ'), explanation);
    }
    describe();

    function choose(organ) {
        set('organ', organ);
        const start = points.findIndex((item) => item.organ === organ);
        if (start >= 0) { segment = start; along = 0; }
        set('move', false);
        describe();
    }
    const place = () => {
        const [a, b] = [points[segment].point, points[Math.min(segment + 1, points.length - 1)].point];
        return [a[0] + (b[0] - a[0]) * along, a[1] + (b[1] - a[1]) * along];
    };
    const layout = (width, height) => { const unit = Math.min(width / 100, (height - 8) / 142); return { unit, left: width / 2 - 50 * unit, top: 2 }; };
    let pressed = false;

    return {
        change(id) { if (id === 'organ') choose(params.organ); if (id === 'move' && params.move) { set('organ', points[segment].organ); describe(); } },
        step(dt) {
            clock += dt;
            if (!params.move) return;
            const [a, b] = [points[segment].point, points[segment + 1].point];
            along += (dt * SPEED[points[segment].organ]) / Math.hypot(a[0] - b[0], a[1] - b[1]);
            if (along < 1) return;
            along = 0;
            segment += 1;
            if (segment >= points.length - 1) segment = 0;
            if (points[segment].organ !== params.organ) { set('organ', points[segment].organ); describe(); }
        },
        drag(x, y, width, height) {
            if (pressed) return;
            pressed = true;
            const { unit, left, top } = layout(width, height);
            const [px, py] = [(x - left) / unit, (y - top) / unit];
            const near = [...points.map(({ organ, point }) => [organ, Math.hypot(point[0] - px, point[1] - py)]), ...Object.entries(CENTER).map(([organ, point]) => [organ, Math.hypot(point[0] - px, point[1] - py) * (organ === 'liver' ? 0.45 : 0.9)])].sort((p, q) => p[1] - q[1])[0];
            if (near[1] < 9) choose(near[0]);
        },
        drop() { pressed = false; },
        draw(ctx, width, height) {
            const { unit, left, top } = layout(width, height);
            ctx.save();
            ctx.translate(left, top);
            ctx.scale(unit, unit);
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            ctx.beginPath();
            ctx.moveTo(40, 34);
            ctx.lineTo(40, 27);
            ctx.bezierCurveTo(30, 28, 32, 22, 31, 18);
            ctx.lineTo(28, 15);
            ctx.lineTo(32, 9);
            ctx.bezierCurveTo(32, -2, 68, -4, 68, 14);
            ctx.bezierCurveTo(68, 22, 63, 24, 62, 34);
            ctx.bezierCurveTo(70, 40, 88, 38, 90, 50);
            ctx.lineTo(86, 140);
            ctx.lineTo(14, 140);
            ctx.lineTo(10, 50);
            ctx.bezierCurveTo(12, 38, 34, 40, 40, 34);
            ctx.closePath();
            ctx.fillStyle = 'rgba(255, 190, 150, .13)';
            ctx.strokeStyle = 'rgba(255, 205, 175, .5)';
            ctx.lineWidth = 0.7;
            ctx.fill();
            ctx.stroke();

            const chosen = (organ) => params.organ === organ;
            const pulse = 0.6 + 0.4 * Math.sin(clock * 5);
            const tube = (list, thick, organ, color) => {
                ctx.beginPath();
                ctx.moveTo(...list[0]);
                for (let i = 1; i < list.length - 1; i++) ctx.quadraticCurveTo(...list[i], (list[i][0] + list[i + 1][0]) / 2, (list[i][1] + list[i + 1][1]) / 2);
                ctx.lineTo(...list.at(-1));
                ctx.strokeStyle = chosen(organ) ? `rgba(255, 224, 110, ${pulse})` : 'rgba(16, 20, 42, .8)';
                ctx.lineWidth = thick + (chosen(organ) ? 2 : 1);
                ctx.stroke();
                ctx.strokeStyle = color;
                ctx.lineWidth = thick;
                ctx.stroke();
            };
            const blob = (path, organ, color) => {
                ctx.beginPath();
                path();
                ctx.closePath();
                ctx.fillStyle = color;
                ctx.fill();
                ctx.strokeStyle = chosen(organ) ? `rgba(255, 224, 110, ${pulse})` : 'rgba(16, 20, 42, .8)';
                ctx.lineWidth = chosen(organ) ? 1.3 : 0.6;
                ctx.stroke();
            };
            const list = (organ) => ROUTE.find(([name]) => name === organ)[1];
            tube(list('large'), 7.5, 'large', '#C9805C');
            tube([[48, 75], ...list('small'), [32, 111]], 4.6, 'small', '#F09A8C');
            tube([[52, 20], ...list('esophagus')], 3.6, 'esophagus', '#D98C9C');
            blob(() => { ctx.moveTo(33, 13.5); ctx.bezierCurveTo(40, 10, 50, 11, 54, 17); ctx.bezierCurveTo(54, 24, 47, 21, 43, 20); ctx.bezierCurveTo(39, 21, 35, 20, 33, 18); }, 'mouth', '#C9465E');
            blob(() => { ctx.moveTo(51, 52); ctx.bezierCurveTo(54, 46, 74, 48, 73, 62); ctx.bezierCurveTo(72, 76, 58, 81, 46, 78); ctx.lineTo(46, 73); ctx.bezierCurveTo(56, 74, 60, 70, 57, 63); ctx.bezierCurveTo(56, 58, 53, 57, 51, 52); }, 'stomach', '#E57F8C');
            blob(() => { ctx.moveTo(18, 58); ctx.bezierCurveTo(20, 48, 44, 46, 57, 54); ctx.bezierCurveTo(54, 62, 42, 66, 34, 74); ctx.bezierCurveTo(22, 78, 17, 70, 18, 58); }, 'liver', '#9C4A3C');
            blob(() => { ctx.moveTo(43, 79); ctx.bezierCurveTo(50, 76, 60, 80, 70, 74); ctx.bezierCurveTo(72, 79, 60, 84, 50, 83); ctx.bezierCurveTo(46, 84, 42, 82, 43, 79); }, 'pancreas', '#F0C36A');
            for (let i = 0; i < 6; i++) circle(ctx, 35 + i * 2.2, 13.4 - Math.sin(i / 2) * 0.7, 0.9, '#fff');

            const [fx, fy] = place();
            circle(ctx, fx, fy, 2.5, colors.green, '#fff', 0.6);
            ctx.restore();

            const [x, y] = CENTER[params.organ];
            const right = x >= 50;
            const px = left + (right ? 84 : 16) * unit;
            const label = optionLabel('organ');
            const size = Math.max(12, Math.min(16, unit * 4));
            ctx.font = `700 ${size}px Inter, system-ui, sans-serif`;
            const wide = ctx.measureText(label).width + 16;
            const py = Math.max(16, top + (y - 12) * unit);
            const start = Math.min(width - wide - 4, Math.max(4, right ? px - wide + 24 : px - 24));
            ctx.fillStyle = 'rgba(16, 20, 42, .82)';
            ctx.fillRect(start, py - size * 0.85, wide, size * 1.7);
            text(ctx, label, start + wide / 2, py, { size, weight: 700, color: colors.yellow, align: 'center' });
        },
    };
}
