/** Yirtqich–o'lja modeli: quyonlar soni oziq bilan cheklangan, bo'rilar quyonga bog'liq. */
export default function ecosystem({ params, labels, readout, format, colors, line, circle, text }) {
    const [BIRTH, HUNT, GAIN, DEATH] = [0.9, 0.04, 0.006, 0.4];
    let hares = 0;
    let wolves = 0;
    let year = 0;
    let clock = 0;
    let history = [];
    let lost = false;
    const spots = Array.from({ length: 90 }, (_, i) => ({ x: (i * 1.5098) % 2, y: (i * 0.5698 + 0.13) % 1, phase: i * 1.7 }));

    const capacity = () => params.grass * 2.5;
    const growth = () => BIRTH * (1 - hares / capacity()) - HUNT * wolves;
    function describe() {
        readout('year', format(year, 0));
        readout('haresNow', format(hares, 0));
        readout('wolvesNow', format(wolves, 0));
        const g = growth();
        readout('state', lost || hares === 0 ? labels.extinct : Math.abs(g) < 0.03 ? labels.steady : g > 0 ? labels.more : labels.less);
    }
    function restart() {
        hares = params.hares;
        wolves = params.wolves;
        year = 0;
        lost = false;
        history = [[0, hares, wolves]];
        describe();
    }
    restart();

    function hare(ctx, x, y, s) {
        circle(ctx, x, y, s, '#E9DCC3');
        circle(ctx, x + s * 0.95, y - s * 0.55, s * 0.6, '#E9DCC3');
        line(ctx, [[x + s * 0.8, y - s], [x + s * 0.55, y - s * 2]], '#E9DCC3', s * 0.4);
        line(ctx, [[x + s * 1.1, y - s], [x + s * 1.05, y - s * 2.1]], '#E9DCC3', s * 0.4);
        circle(ctx, x - s, y, s * 0.35, '#fff');
    }
    function wolf(ctx, x, y, s) {
        line(ctx, [[x - s, y], [x + s, y]], '#8790A6', s * 1.1);
        [-0.9, -0.5, 0.6, 1].forEach((leg) => line(ctx, [[x + s * leg, y + s * 0.3], [x + s * leg, y + s * 1.3]], '#6B7388', s * 0.3));
        circle(ctx, x + s * 1.6, y - s * 0.7, s * 0.6, '#9AA3BA');
        line(ctx, [[x + s * 1.9, y - s * 0.6], [x + s * 2.4, y - s * 0.5]], '#9AA3BA', s * 0.5);
        line(ctx, [[x + s * 1.35, y - s * 1.1], [x + s * 1.25, y - s * 1.6]], '#6B7388', s * 0.35);
        line(ctx, [[x - s * 1.2, y - s * 0.1], [x - s * 2, y + s * 0.5]], '#8790A6', s * 0.4);
    }

    return {
        change(id) { if (id !== 'grass') restart(); else describe(); },
        action: restart,
        step(dt) {
            clock += dt;
            const span = dt * 1.6;
            for (let i = 0; i < 8; i++) {
                const h = span / 8;
                const [dh, dw] = [hares * growth(), wolves * (GAIN * hares - DEATH)];
                hares = Math.max(0, hares + dh * h);
                wolves = Math.max(0, wolves + dw * h);
            }
            if (hares > 0 && hares < 0.5) { hares = 0; lost = true; }
            if (wolves > 0 && wolves < 0.5) { wolves = 0; lost = true; }
            year += span;
            if (year - history.at(-1)[0] > 0.15) history.push([year, hares, wolves]);
            history = history.filter(([t]) => t > year - 40);
            describe();
        },
        draw(ctx, width, height) {
            const field = height * 0.48;
            const green = params.grass / 100;
            ctx.fillStyle = `rgb(${120 - green * 75}, ${85 + green * 45}, ${55 + green * 8})`;
            ctx.fillRect(0, 0, width, field);
            for (let i = 0; i < params.grass; i++) {
                const [x, y] = [((i * 0.7548) % 1) * width, 14 + ((i * 0.5698) % 1) * (field - 18)];
                line(ctx, [[x - 3, y - 7], [x, y], [x + 3, y - 8]], '#6FCB6A', 1.6);
            }
            const s = Math.max(5, Math.min(8.5, width / 90));
            const roam = (spot, pace) => [24 + Math.abs((((spot.x + clock * 0.012 * pace * (spot.phase % 2 > 1 ? 1 : 0.6)) % 2) + 2) % 2 - 1) * (width - 56), 24 + spot.y * (field - 46) + Math.sin(clock * 2 + spot.phase) * 4];
            const shown = Math.min(60, Math.ceil(hares / 3));
            for (let i = 0; i < shown; i++) hare(ctx, ...roam(spots[i], 1), s);
            for (let i = 0; i < Math.min(24, Math.ceil(wolves / 1.5)); i++) wolf(ctx, ...roam(spots[89 - i], 1.8), s * 1.05);

            const [left, right, top, bottom] = [42, width - 18, field + 34, height - 62];
            const start = Math.max(0, year - 40);
            const maxHares = Math.max(100, ...history.map((item) => item[1])) * 1.1;
            const maxWolves = Math.max(15, ...history.map((item) => item[2])) * 1.1;
            const px = (t) => left + ((t - start) / 40) * (right - left);
            const plot = (index, max, color) => line(ctx, history.map((item) => [px(item[0]), bottom - (item[index] / max) * (bottom - top)]), color, 2.5);
            line(ctx, [[left, top - 4], [left, bottom], [right, bottom]], colors.axis, 1.5);
            plot(1, maxHares, '#E9DCC3');
            plot(2, maxWolves, colors.red);
            text(ctx, format(maxHares, 0), left - 5, top, { align: 'right', size: 11, color: '#E9DCC3' });
            text(ctx, `${labels.hares}: ${format(hares, 0)}`, left, field + 16, { align: 'left', size: 13, color: '#E9DCC3' });
            text(ctx, `${labels.wolves}: ${format(wolves, 0)}`, right, field + 16, { align: 'right', size: 13, color: colors.red });
            for (let t = Math.ceil(start / 10) * 10; t <= start + 40; t += 10) text(ctx, String(t), px(t), bottom + 14, { size: 11, color: colors.muted });
        },
    };
}
