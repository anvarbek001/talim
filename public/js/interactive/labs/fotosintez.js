/** Fotosintez: tezlikni eng kam omil cheklaydi. Model soddalashtirilgan. */
export default function photosynthesis({ params, labels, readout, format, colors, line, circle, text, arrow }) {
    let particles = [];
    let clock = 0;
    let made = 0;

    const lightShare = (light) => Math.min(1, (light / 100) * 1.1);
    const carbonShare = () => Math.min(1, params.carbon / 0.1);
    function warmth() {
        const t = params.temperature;
        return t < 27 ? Math.exp(-(((27 - t) / 11) ** 2)) : Math.max(0, 1 - ((t - 27) / 18) ** 2);
    }
    const rate = (light = params.light) => Math.min(lightShare(light), carbonShare()) * warmth();
    function describe() {
        const value = rate();
        const [light, carbon, heat] = [lightShare(params.light), carbonShare(), warmth()];
        const lowest = Math.min(light, carbon);
        readout('rate', `${format(value * 100, 0)}%`);
        readout('limit', heat < 0.6 && heat <= lowest ? (params.temperature < 27 ? labels.cold : labels.hot) : lowest > 0.85 ? labels.none : light <= carbon ? labels.light : labels.carbon);
        readout('oxygen', value < 0.01 ? labels.stopped : value < 0.3 ? labels.weak : value < 0.65 ? labels.medium : labels.strong);
    }
    describe();

    /* Yo'llar 0–100 birlikda: barg markazi (62, 42), ildiz (45, 92). */
    const routes = {
        carbon: { from: [96, 24], to: [66, 42], color: '#B9C4DA', name: 'CO₂' },
        oxygen: { from: [60, 38], to: [88, 4], color: '#7FE3FF', name: 'O₂' },
        water: { from: [45, 94], to: [46, 44], color: '#5AA9FF', name: 'H₂O' },
        glucose: { from: [54, 44], to: [43, 92], color: '#FFD15C', name: '' },
    };

    return {
        change: describe,
        step(dt) {
            clock += dt;
            made += dt * rate() * 7;
            while (made > 1) {
                made -= 1;
                Object.keys(routes).forEach((kind) => particles.push({ kind, t: 0, shift: (Math.random() - 0.5) * 12, delay: kind === 'oxygen' || kind === 'glucose' ? 1.4 : 0 }));
            }
            particles.forEach((p) => { if (p.delay > 0) p.delay -= dt; else p.t += dt * 0.42; });
            particles = particles.filter((p) => p.t < 1).slice(-160);
        },
        draw(ctx, width, height) {
            const wide = width > 560;
            const area = wide ? [0, 0, width * 0.56, height] : [0, 0, width, height * 0.62];
            const at = (x, y) => [area[0] + (x / 100) * area[2], area[1] + (y / 100) * area[3]];
            const unit = Math.min(area[2], area[3]) / 100;
            const ground = at(0, 74)[1];
            const day = params.light / 100;
            ctx.fillStyle = `rgba(120, 190, 255, ${0.04 + day * 0.2})`;
            ctx.fillRect(0, 0, area[2], ground);
            ctx.fillStyle = '#4A3426';
            ctx.fillRect(0, ground, area[2], area[3] - ground);

            const sun = at(14, 16);
            circle(ctx, ...sun, unit * (8 + day * 5), `rgba(255, 209, 92, ${0.08 + day * 0.25})`);
            circle(ctx, ...sun, unit * 7, `rgb(${110 + day * 145}, ${100 + day * 101}, ${90 - day * 20})`);
            if (day > 0) {
                for (let i = 0; i < 4; i++) {
                    const t = (clock * 0.5 + i / 4) % 1;
                    ctx.globalAlpha = day * Math.sin(t * Math.PI);
                    const [a, b] = [at(20 + i * 3, 24 - i * 3), at(52 + i * 2, 42 - i * 4)];
                    arrow(ctx, a[0] + (b[0] - a[0]) * t * 0.6, a[1] + (b[1] - a[1]) * t * 0.6, a[0] + (b[0] - a[0]) * (0.35 + t * 0.6), a[1] + (b[1] - a[1]) * (0.35 + t * 0.6), colors.yellow, 2.5);
                }
                ctx.globalAlpha = 1;
            }

            const curve = (a, control, b, color, size) => { ctx.beginPath(); ctx.moveTo(...at(...a)); ctx.quadraticCurveTo(...at(...control), ...at(...b)); ctx.strokeStyle = color; ctx.lineWidth = size; ctx.lineCap = 'round'; ctx.stroke(); };
            [[28, 92], [38, 97], [52, 98], [64, 91]].forEach(([x, y]) => curve([45, 73], [45, 84], [x, y], '#C9A27A', unit * 1.6));
            curve([45, 74], [43, 50], [47, 24], '#4E9E57', unit * 2.6);
            const leaf = (x, y, length, thick, angle, color) => {
                ctx.save();
                ctx.translate(...at(x, y));
                ctx.rotate(angle);
                ctx.beginPath();
                ctx.moveTo(0, 0);
                ctx.quadraticCurveTo(length * unit * 0.45, -thick * unit, length * unit, 0);
                ctx.quadraticCurveTo(length * unit * 0.45, thick * unit, 0, 0);
                ctx.fillStyle = color;
                ctx.fill();
                ctx.restore();
                line(ctx, [at(x, y), [at(x, y)[0] + Math.cos(angle) * length * unit * 0.85, at(x, y)[1] + Math.sin(angle) * length * unit * 0.85]], 'rgba(20, 70, 35, .5)', 1.5);
            };
            const green = `rgb(${50 + rate() * 30}, ${140 + rate() * 70}, 80)`;
            leaf(45, 56, 26, 9, Math.PI + 0.35, green);
            leaf(46, 34, 24, 9, Math.PI + 0.5, green);
            leaf(47, 26, 22, 8, -0.9, green);
            leaf(46, 46, 36, 14, -0.16, green);

            particles.forEach((p) => {
                if (p.delay > 0) return;
                const { from, to, color, name } = routes[p.kind];
                const inside = p.kind === 'water' || p.kind === 'glucose';
                const swing = inside ? p.shift * 0.12 : p.shift;
                const [x, y] = at(from[0] + (to[0] - from[0]) * p.t, from[1] + (to[1] - from[1]) * p.t + swing);
                circle(ctx, x, y, inside ? 4 : 9, color);
                if (!inside) text(ctx, name, x, y, { size: 8, color: '#10142A', weight: 800 });
            });
            if (params.names) {
                const tag = (name, x, y, color, align = 'center') => text(ctx, name, ...at(x, y), { size: 12, color, align });
                tag(labels.leaf, 76, 53, '#BFF0C8');
                tag(labels.root, 70, 95, '#E8CDAE');
                tag(labels.water, 40, 82, colors.cyan, 'right');
                tag(labels.glucose, 50, 82, colors.yellow, 'left');
                tag('CO₂', 92, 34, '#B9C4DA');
                tag('O₂', 78, 6, colors.cyan);
            }

            const plot = wide ? [width * 0.62, 40, width - 24, height - 96] : [44, height * 0.69, width - 116, height - 30];
            const px = (light, value) => [plot[0] + (light / 100) * (plot[2] - plot[0]), plot[3] - value * (plot[3] - plot[1])];
            line(ctx, [px(0, 1.05), px(0, 0), px(100, 0)], colors.axis, 1.5);
            [0.5, 1].forEach((value) => { line(ctx, [px(0, value), px(100, value)], colors.grid, 1); text(ctx, `${value * 100}%`, px(0, value)[0] - 5, px(0, value)[1], { align: 'right', size: 10, color: colors.muted }); });
            line(ctx, Array.from({ length: 101 }, (_, i) => px(i, rate(i))), colors.green, 3);
            const point = px(params.light, rate());
            circle(ctx, ...point, 6, colors.yellow, '#fff', 2);
            text(ctx, labels.now, point[0], point[1] - 14, { size: 11, color: colors.yellow });
            text(ctx, '☀ %', plot[2], plot[3] + 14, { align: 'right', size: 11, color: colors.muted });
        },
    };
}
