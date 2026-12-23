/** Birlik aylana va undan hosil bo'ladigan sinus to'lqini. */
export default function unitCircle({ params, labels, readout, format, set, colors, line, circle, text }) {
    const EXACT = { 0: '0', 0.5: '1/2', 0.7071: '√2/2', 0.866: '√3/2', 1: '1' };
    const EXACT_TAN = { 0: '0', 0.5774: '√3/3', 1: '1', 1.7321: '√3' };
    let angle = params.angle;

    function named(value, table) {
        const exact = table[Number(Math.abs(value).toFixed(4))];
        const number = format(value, 3);
        return exact && exact.length > 1 ? `${value < 0 ? '−' : ''}${exact} ≈ ${number}` : number;
    }

    function update() {
        const degrees = params.angle;
        const radians = (degrees * Math.PI) / 180;
        const [sin, cos] = [Math.sin(radians), Math.cos(radians)];
        const flat = degrees % 90 === 0;
        readout('radians', `${format(radians)} (${format(degrees / 180, 3)}π)`);
        readout('sin', named(sin, EXACT));
        readout('cos', named(cos, EXACT));
        readout('tan', Math.abs(cos) < 1e-9 ? labels.undefined : named(sin / cos, EXACT_TAN));
        readout('quarter', flat ? labels.axis : ['I', 'II', 'III', 'IV'][Math.floor(degrees / 90)]);
    }
    update();

    function layout(width, height) {
        const wide = width > 560;
        const radius = wide ? Math.min(height * 0.34, width * 0.19) : Math.min(height * 0.17, width * 0.32);
        return { wide, radius, center: wide ? [radius + 48, height / 2 - 26] : [width / 2, radius + 18] };
    }

    return {
        freeDrag: true,
        change() { angle = params.angle; update(); },
        step(dt) {
            if (!params.spin) return;
            angle = (angle + dt * 28) % 360;
            set('angle', Math.round(angle));
            update();
        },
        drag(x, y, width, height) {
            const { center } = layout(width, height);
            set('spin', false);
            set('angle', Math.round(((Math.atan2(center[1] - y, x - center[0]) * 180) / Math.PI + 360) % 360));
            angle = params.angle;
            update();
        },
        draw(ctx, width, height) {
            const { wide, radius, center: [cx, cy] } = layout(width, height);
            const radians = ((params.spin ? angle : params.angle) * Math.PI) / 180;
            const [x, y] = [cx + Math.cos(radians) * radius, cy - Math.sin(radians) * radius];

            line(ctx, [[cx - radius - 22, cy], [cx + radius + 22, cy]], colors.axis, 1.5);
            line(ctx, [[cx, cy - radius - 14], [cx, cy + radius + 14]], colors.axis, 1.5);
            circle(ctx, cx, cy, radius, null, colors.muted, 2);
            [['1', radius + 12, 14], ['−1', -radius - 14, 14]].forEach(([label, dx, dy]) => text(ctx, label, cx + dx, cy + dy, { size: 12, color: colors.muted }));

            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.arc(cx, cy, radius * 0.24, 0, -radians, true);
            ctx.fillStyle = 'rgba(255, 209, 92, .35)';
            ctx.fill();
            if (params.tangent && Math.abs(Math.cos(radians)) > 0.03) {
                const tangentY = cy - Math.tan(radians) * radius;
                line(ctx, [[cx + radius, cy - radius * 1.25], [cx + radius, cy + radius * 1.25]], colors.grid, 2);
                line(ctx, [[cx, cy], [cx + radius, tangentY]], colors.muted, 1.5, [5, 5]);
                line(ctx, [[cx + radius, cy], [cx + radius, tangentY]], colors.purple, 4);
            }
            line(ctx, [[cx, cy], [x, y]], colors.text, 2.5);
            line(ctx, [[cx, cy], [x, cy]], colors.blue, 4);
            line(ctx, [[x, cy], [x, y]], colors.red, 4);
            text(ctx, 'cos', (cx + x) / 2, cy + (y < cy ? 15 : -13), { color: colors.blue, size: 12 });
            text(ctx, 'sin', x + (x >= cx ? 18 : -18), (cy + y) / 2, { color: colors.red, size: 12 });
            circle(ctx, x, y, 8, colors.yellow, '#fff', 2);

            const left = wide ? cx + radius + 62 : 22;
            const right = width - 22;
            const waveY = wide ? cy : height - radius * 0.72 - 74;
            const amplitude = wide ? radius : radius * 0.72;
            const waveX = (degrees) => left + ((right - left) * degrees) / 360;
            line(ctx, [[left, waveY], [right, waveY]], colors.axis, 1.5);
            [0, 90, 180, 270, 360].forEach((mark) => {
                line(ctx, [[waveX(mark), waveY - amplitude], [waveX(mark), waveY + amplitude]], colors.grid, 1);
                text(ctx, `${mark}°`, waveX(mark), waveY + amplitude + 14, { size: 11, color: colors.muted });
            });
            const degrees = (radians * 180) / Math.PI;
            const wave = (until) => Array.from({ length: 121 }, (_, i) => [waveX((until * i) / 120), waveY - Math.sin((until * i * Math.PI) / 21600) * amplitude]);
            line(ctx, wave(360), 'rgba(255, 107, 107, .3)', 2);
            line(ctx, wave(degrees), colors.red, 3);
            const point = [waveX(degrees), waveY - Math.sin(radians) * amplitude];
            if (wide) line(ctx, [[x, y], point], 'rgba(255, 209, 92, .5)', 1.5, [4, 5]);
            circle(ctx, ...point, 7, colors.yellow, '#fff', 2);
        },
    };
}
