/** Yorug'likning sinishi (Snellius qonuni) va prizmada dispersiya. */
export default function refraction({ params, labels, readout, format, set, colors, line, circle, text, arrow }) {
    const RAD = Math.PI / 180;
    const LIGHT_SPEED = 299792;
    /** Og'ir shisha (flint) uchun rang => sindirish ko'rsatkichi. */
    const SPECTRUM = [['#FF4D4D', 1.612], ['#FF9A3C', 1.616], ['#FFE14D', 1.62], ['#5FE07A', 1.627], ['#4DC3FF', 1.634], ['#5B6CFF', 1.642], ['#B25CFF', 1.652]];
    const APEX = 60 * RAD;

    /** Prizmaning ikki qirrasidan o'tgan nur: chiqish burchagi yoki null (to'la qaytish). */
    function throughPrism(incidence, n) {
        const inside = Math.asin(Math.sin(incidence) / n);
        const second = n * Math.sin(APEX - inside);
        return { inside, exit: Math.abs(second) > 1 ? null : Math.asin(second) };
    }

    function describe() {
        const angle = params.angle * RAD;
        if (params.view === 'prism') {
            const [red, violet] = [throughPrism(angle, SPECTRUM[0][1]), throughPrism(angle, SPECTRUM.at(-1)[1])];
            readout('refracted', `${format(red.inside / RAD, 1)}°`);
            readout('reflected', `${params.angle}°`);
            readout('critical', `${format(Math.asin(1 / SPECTRUM[2][1]) / RAD, 1)}°`);
            readout('speed', red.exit === null || violet.exit === null ? labels.total : `${labels.spread}: ${format((violet.exit - red.exit) / RAD, 1)}°`);
            return;
        }
        const [n1, n2] = [Number(params.top), Number(params.bottom)];
        const sine = (n1 * Math.sin(angle)) / n2;
        readout('refracted', sine > 1 ? labels.total : `${format(Math.asin(sine) / RAD, 1)}°`);
        readout('reflected', `${params.angle}°`);
        readout('critical', n1 > n2 ? `${format(Math.asin(n2 / n1) / RAD, 1)}°` : labels.none);
        readout('speed', `${Math.round(LIGHT_SPEED / n2).toLocaleString('ru-RU')} ${labels.unit}`);
    }
    describe();

    function boundary(ctx, width, height) {
        const [n1, n2] = [Number(params.top), Number(params.bottom)];
        const [cx, cy] = [width / 2, height / 2 - 14];
        const shade = (n) => `rgba(90, 169, 255, ${Math.min(0.42, (n - 1) * 0.42)})`;
        ctx.fillStyle = shade(n1);
        ctx.fillRect(0, 0, width, cy);
        ctx.fillStyle = shade(n2);
        ctx.fillRect(0, cy, width, height - cy);
        line(ctx, [[0, cy], [width, cy]], colors.text, 1.5);
        line(ctx, [[cx, 20], [cx, height - 20]], colors.muted, 1.5, [6, 6]);
        const reach = Math.min(cy - 20, width / 2 - 20);
        const angle = params.angle * RAD;
        const start = [cx - Math.sin(angle) * reach, cy - Math.cos(angle) * reach];
        arrow(ctx, ...start, (start[0] + cx) / 2, (start[1] + cy) / 2, colors.yellow, 4);
        line(ctx, [start, [cx, cy]], colors.yellow, 4);
        const sine = (n1 * Math.sin(angle)) / n2;
        const beta = sine > 1 ? null : Math.asin(sine);
        /* Frenel formulasi: qaytgan nur ulushi (ikki qutblanish o'rtachasi). */
        let share = 1;
        if (beta !== null) {
            const [a, b] = [Math.cos(angle), Math.cos(beta)];
            share = (((n1 * a - n2 * b) / (n1 * a + n2 * b)) ** 2 + ((n1 * b - n2 * a) / (n1 * b + n2 * a)) ** 2) / 2;
        }
        ctx.globalAlpha = Math.min(1, 0.22 + share * 0.78);
        arrow(ctx, cx, cy, cx + Math.sin(angle) * reach, cy - Math.cos(angle) * reach, colors.yellow, 3);
        ctx.globalAlpha = 1;
        const arc = (from, to, radius, color, name, direction) => {
            if (Math.abs(to - from) < 0.03) return;
            ctx.beginPath();
            ctx.arc(cx, cy, radius, Math.min(from, to), Math.max(from, to));
            ctx.strokeStyle = color;
            ctx.lineWidth = 2;
            ctx.stroke();
            text(ctx, name, cx + Math.cos(direction) * (radius + 16), cy + Math.sin(direction) * (radius + 16), { color, size: 14 });
        };
        arc(-Math.PI / 2 - angle, -Math.PI / 2, 40, colors.yellow, 'α', -Math.PI / 2 - angle / 2);
        if (beta !== null) {
            arrow(ctx, cx, cy, cx + Math.sin(beta) * reach, cy + Math.cos(beta) * reach, colors.orange, 4);
            arc(Math.PI / 2 - beta, Math.PI / 2, 40, colors.orange, 'β', Math.PI / 2 - beta / 2);
        } else text(ctx, labels.total, cx, cy + 34, { color: colors.red, size: 15 });
        text(ctx, `n₁ = ${n1}`, 16, 24, { align: 'left' });
        text(ctx, `n₂ = ${n2}`, 16, height - 24, { align: 'left' });
    }

    function prism(ctx, width, height) {
        const edge = Math.min(width * 0.46, (height - 110) * 1.05);
        const tall = (edge * Math.sqrt(3)) / 2;
        const top = [width * 0.42, height / 2 - tall / 2 - 20];
        const [left, right] = [[top[0] - edge / 2, top[1] + tall], [top[0] + edge / 2, top[1] + tall]];
        ctx.beginPath();
        [top, right, left].forEach((point) => ctx.lineTo(...point));
        ctx.closePath();
        ctx.fillStyle = 'rgba(160, 200, 255, .16)';
        ctx.fill();
        ctx.strokeStyle = colors.text;
        ctx.lineWidth = 2;
        ctx.stroke();
        const enter = [top[0] + (left[0] - top[0]) * 0.55, top[1] + (left[1] - top[1]) * 0.55];
        /* Chap qirraning ichkariga normali x o'qidan +30° (pastga) yo'nalgan. */
        const inward = 30 * RAD;
        const angle = params.angle * RAD;
        const from = inward - angle;
        const far = Math.max(width, height);
        line(ctx, [[enter[0] - Math.cos(from) * far, enter[1] - Math.sin(from) * far], enter], '#FFFFFF', 4);
        SPECTRUM.forEach(([color, n]) => {
            const { inside, exit } = throughPrism(angle, n);
            const heading = inward - inside;
            const direction = [Math.cos(heading), Math.sin(heading)];
            /* O'ng qirra bilan kesishish nuqtasi. */
            const side = [right[0] - top[0], right[1] - top[1]];
            const det = direction[0] * side[1] - direction[1] * side[0];
            const t = ((top[0] - enter[0]) * side[1] - (top[1] - enter[1]) * side[0]) / det;
            const leave = [enter[0] + direction[0] * t, enter[1] + direction[1] * t];
            line(ctx, [enter, leave], color, 1.8);
            if (exit === null) return;
            /* O'ng qirraning tashqi normali x o'qidan −30°; nur asosga qarab og'adi. */
            const out = -30 * RAD + exit;
            line(ctx, [leave, [leave[0] + Math.cos(out) * far, leave[1] + Math.sin(out) * far]], color, 3.2);
        });
        if (throughPrism(angle, SPECTRUM[0][1]).exit === null) text(ctx, labels.total, width / 2, 26, { color: colors.red, size: 14 });
    }

    return {
        change(id) { if (id === 'view' && params.view === 'prism') set('angle', 54); describe(); },
        drag(x, y, width, height) {
            if (params.view === 'prism') return;
            const dy = height / 2 - 14 - y;
            if (dy > 4) { set('angle', Math.round(Math.atan2(Math.abs(width / 2 - x), dy) / RAD)); describe(); }
        },
        draw(ctx, width, height) { (params.view === 'prism' ? prism : boundary)(ctx, width, height); },
    };
}
