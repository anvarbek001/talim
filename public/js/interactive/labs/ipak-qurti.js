/** Tut ipak qurtining to'liq o'zgarish bilan rivojlanishi, 0–60 kun. */
export default function silkworm({ params, labels, readout, set, info, format, colors, line, circle, text }) {
    const STAGES = [['egg', 0, 12], ['larva', 12, 40], ['cocoon', 40, 44], ['pupa', 44, 56], ['moth', 56, 61]];
    const MOLTS = [16, 20, 25, 31];
    let clock = 0;
    let stored = 0;
    const stage = () => STAGES.find(([, from, to]) => params.day >= from && params.day < to);
    const larvaLength = (day) => 3 * (80 / 3) ** Math.min(1, (day - 12) / 25);

    function describe() {
        const [id] = stage();
        const [name, food, explanation] = labels[id];
        const length = { egg: '1 mm', larva: `${format(larvaLength(params.day), 0)} mm`, cocoon: '35 mm', pupa: '27 mm', moth: '22 mm' }[id];
        readout('stage', MOLTS.includes(params.day) ? `${name} (${labels.molt})` : name);
        readout('length', length);
        readout('food', food);
        info(name, explanation);
    }
    describe();

    function leaf(ctx, x, y, size, eaten) {
        ctx.save();
        ctx.translate(x, y);
        ctx.beginPath();
        ctx.moveTo(-size, 0);
        ctx.bezierCurveTo(-size * 0.8, -size * 0.75, size * 0.3, -size * 0.7, size, 0);
        ctx.bezierCurveTo(size * 0.3, size * 0.7, -size * 0.8, size * 0.75, -size, 0);
        ctx.fillStyle = '#3F9A4E';
        ctx.fill();
        line(ctx, [[-size * 1.2, 0], [size * 0.95, 0]], '#2C6F38', 3);
        [-0.5, -0.1, 0.3].forEach((t) => [-1, 1].forEach((s) => line(ctx, [[size * t, 0], [size * (t + 0.28), s * size * 0.36]], '#2C6F38', 1.5)));
        ctx.globalCompositeOperation = 'destination-out';
        for (let i = 0; i < eaten * 9; i++) circle(ctx, size * (0.85 - i * 0.12), size * (i % 2 ? 0.42 - i * 0.012 : -0.42 + i * 0.012), size * 0.15, '#000');
        ctx.restore();
    }
    function caterpillar(ctx, x, y, length) {
        const count = 11;
        const thick = length * 0.075;
        for (let i = 0; i < count; i++) {
            const t = i / (count - 1);
            const px = x - length / 2 + t * length;
            const py = y - Math.max(0, Math.sin(clock * 3 - t * 6)) * thick * 0.8;
            if (i % 2) line(ctx, [[px, py + thick * 0.8], [px, py + thick * 1.5]], '#CFC7AE', Math.max(1.5, thick * 0.35));
            circle(ctx, px, py, thick * (i === count - 1 ? 0.85 : 1), i === count - 1 ? '#D9C9A0' : '#F4F0E2', 'rgba(120, 110, 80, .6)');
        }
        const head = y - Math.max(0, Math.sin(clock * 3 - 6)) * thick * 0.8;
        circle(ctx, x + length / 2 + thick * 0.35, head - thick * 0.2, Math.max(1, thick * 0.17), '#2B2B2B');
    }

    return {
        change(id) { if (id === 'day') set('move', false); if (id === 'move' && params.move && params.day >= 60) set('day', 0); describe(); },
        step(dt) {
            clock += dt;
            if (!params.move) return;
            stored += dt * 2.6;
            if (stored < 1) return;
            stored -= 1;
            if (params.day >= 60) { set('move', false); return; }
            set('day', params.day + 1);
            describe();
        },
        draw(ctx, width, height) {
            const [id, from, to] = stage();
            const t = (params.day - from) / (to - from);
            const [cx, cy] = [width / 2, (height - 90) * 0.5];
            const size = Math.min(width * 0.36, height * 0.36, 210);
            if (id === 'egg') {
                leaf(ctx, cx, cy, size * 1.1, 0);
                for (let i = 0; i < 46; i++) {
                    const angle = i * 2.4;
                    const r = Math.sqrt(i / 46) * size * 0.42;
                    circle(ctx, cx + Math.cos(angle) * r, cy + Math.sin(angle) * r * 0.7, size * 0.032, t > 0.2 ? '#7B8193' : '#F1DE8E', '#3A3F52');
                }
            } else if (id === 'larva') {
                leaf(ctx, cx, cy + size * 0.12, size * 1.15, t);
                caterpillar(ctx, cx, cy, Math.max(42, (larvaLength(params.day) / 80) * size * 1.7));
                if (MOLTS.includes(params.day)) text(ctx, labels.molt, cx, cy - size * 0.62, { color: colors.yellow, size: 15 });
            } else if (id === 'moth') {
                const flap = 0.88 + Math.abs(Math.sin(clock * 7)) * 0.12;
                [-1, 1].forEach((s) => {
                    ctx.beginPath();
                    ctx.moveTo(cx, cy - size * 0.2);
                    ctx.bezierCurveTo(cx + s * size * 0.4 * flap, cy - size * 0.75, cx + s * size * flap, cy - size * 0.55, cx + s * size * 0.92 * flap, cy - size * 0.2);
                    ctx.bezierCurveTo(cx + s * size * 0.8 * flap, cy + size * 0.1, cx + s * size * 0.75 * flap, cy + size * 0.5, cx + s * size * 0.3, cy + size * 0.42);
                    ctx.closePath();
                    ctx.fillStyle = '#F2EBDC';
                    ctx.fill();
                    ctx.strokeStyle = '#B7A98A';
                    ctx.lineWidth = 2;
                    ctx.stroke();
                    line(ctx, [[cx + s * size * 0.2, cy - size * 0.1], [cx + s * size * 0.75 * flap, cy - size * 0.28]], '#D2C4A4', 3);
                    for (let i = 0; i < 7; i++) line(ctx, [[cx + s * size * (0.05 + i * 0.035), cy - size * (0.4 + i * 0.03)], [cx + s * size * (0.05 + i * 0.045), cy - size * (0.33 + i * 0.03)]], '#8B7B5B', 1.5);
                    line(ctx, [[cx + s * size * 0.03, cy - size * 0.37], [cx + s * size * 0.28, cy - size * 0.6]], '#8B7B5B', 2);
                });
                ctx.beginPath();
                ctx.ellipse(cx, cy + size * 0.05, size * 0.12, size * 0.42, 0, 0, Math.PI * 2);
                ctx.fillStyle = '#E6D9BC';
                ctx.fill();
                circle(ctx, cx, cy - size * 0.36, size * 0.09, '#D8C8A6');
            } else {
                const made = id === 'cocoon' ? (t * 4 + 1) / 4 : 1;
                line(ctx, [[cx - size * 1.1, cy + size * 0.6], [cx + size * 1.1, cy + size * 0.5]], '#7A5A3C', 7);
                if (id === 'cocoon') caterpillar(ctx, cx, cy, size * 0.95);
                else {
                    /* Kesma ko'rinish: pilla ichidagi g'umbak. */
                    ctx.beginPath();
                    ctx.ellipse(cx, cy, size * 0.42, size * 0.22, 0, 0, Math.PI * 2);
                    ctx.fillStyle = `rgb(${150 - t * 50}, ${95 - t * 40}, 45)`;
                    ctx.fill();
                    for (let i = 0; i < 5; i++) { ctx.beginPath(); ctx.ellipse(cx + size * (0.05 + i * 0.07), cy, size * 0.02, size * (0.2 - i * 0.022), 0, -Math.PI / 2, Math.PI / 2); ctx.strokeStyle = 'rgba(50, 25, 10, .6)'; ctx.lineWidth = 2; ctx.stroke(); }
                }
                ctx.beginPath();
                ctx.ellipse(cx, cy, size * 0.78, size * 0.46, 0, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(250, 246, 232, ${id === 'cocoon' ? made * 0.4 : 0.22})`;
                ctx.fill();
                ctx.strokeStyle = `rgba(255, 252, 240, ${0.3 + made * 0.5})`;
                ctx.lineWidth = 2 + made * 7;
                ctx.stroke();
                ctx.beginPath();
                for (let i = 0; i < made * 420; i++) {
                    const angle = i * 0.47;
                    const r = 0.86 + 0.16 * Math.sin(i * 1.7);
                    ctx.lineTo(cx + Math.cos(angle) * size * 0.8 * r, cy + Math.sin(angle) * size * 0.48 * r);
                }
                ctx.strokeStyle = `rgba(255, 252, 240, ${id === 'cocoon' ? 0.3 : 0.13})`;
                ctx.lineWidth = 0.8;
                ctx.stroke();
            }

            const [left, right, y] = [18, width - 18, height - 78];
            const px = (day) => left + (day / 61) * (right - left);
            STAGES.forEach(([name, start, end], i) => {
                line(ctx, [[px(start) + 3, y], [px(end) - 3, y]], [colors.yellow, colors.green, '#F4F0E2', colors.orange, colors.purple][i], name === id ? 9 : 4);
            });
            circle(ctx, px(params.day), y, 8, '#fff', colors.red, 3);
            text(ctx, labels.day.replace(':day', params.day), Math.max(left + 30, Math.min(right - 34, px(params.day))), y - 20, { size: 13, weight: 700 });
            text(ctx, labels[id][0], left, height - 26, { align: 'left', size: 15, weight: 700, color: colors.yellow });
        },
    };
}
