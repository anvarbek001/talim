/** A + B → AB: to'qnashuvlar, harorat, konsentratsiya va katalizator. */
export default function reactionRate({ params, labels, readout, format, colors, line, circle, text }) {
    const RADIUS = 0.013;
    let particles = [];
    let history = [];
    let time = 0;
    let half = null;
    let total = 0;

    function restart() {
        total = params.concentration;
        particles = ['A', 'B'].flatMap((kind) => Array.from({ length: total }, () => {
            const angle = Math.random() * Math.PI * 2;
            return { kind, x: Math.random(), y: Math.random(), dx: Math.cos(angle), dy: Math.sin(angle), glow: 0 };
        }));
        history = [[0, 0]];
        time = 0;
        half = null;
        describe();
    }

    const factor = () => 2 ** ((params.temperature - 20) / 10) * (params.catalyst ? 4 : 1);
    function describe() {
        readout('factor', `${format(factor() * (params.concentration / 25) ** 2)} ${labels.times}`);
        const done = total - particles.filter((p) => p.kind === 'A').length;
        readout('reacted', `${format((done / total) * 100, 0)}%`);
        readout('time', `${format(time, 0)} ${labels.second}`);
        readout('half', half === null ? '—' : `${format(half, 1)} ${labels.second}`);
    }
    restart();

    return {
        change(id) { if (id === 'concentration') restart(); else describe(); },
        action: restart,
        step(dt) {
            const done = total - particles.filter((p) => p.kind === 'A').length;
            const speed = 0.17 * Math.sqrt((273 + params.temperature) / 293);
            particles.forEach((p) => {
                p.x += p.dx * speed * dt;
                p.y += p.dy * speed * dt;
                if (p.x < 0 || p.x > 1) { p.dx = Math.abs(p.dx) * (p.x < 0 ? 1 : -1); p.x = Math.min(1, Math.max(0, p.x)); }
                if (p.y < 0 || p.y > 1) { p.dy = Math.abs(p.dy) * (p.y < 0 ? 1 : -1); p.y = Math.min(1, Math.max(0, p.y)); }
                p.glow = Math.max(0, p.glow - dt * 2);
            });
            if (done === total) return;
            time += dt;
            /* Tezlik v = k·C(A)·C(B): shu miqdordagi eng yaqin juftlar birikadi. */
            const left = total - done;
            if (Math.random() < 0.0011 * factor() * left * left * dt * 1.6) {
                let best = null;
                const a = particles.filter((p) => p.kind === 'A');
                const b = particles.filter((p) => p.kind === 'B');
                a.forEach((p) => b.forEach((q) => { const d = (p.x - q.x) ** 2 + (p.y - q.y) ** 2; if (!best || d < best.d) best = { d, p, q }; }));
                best.p.kind = 'AB';
                best.p.x = (best.p.x + best.q.x) / 2;
                best.p.y = (best.p.y + best.q.y) / 2;
                best.p.glow = 1;
                particles.splice(particles.indexOf(best.q), 1);
                if (half === null && (done + 1) / total >= 0.5) half = time;
            }
            if (time - history.at(-1)[0] > 0.2) history.push([time, done / total]);
            describe();
        },
        draw(ctx, width, height) {
            const chart = Math.max(96, height * 0.27);
            const box = [16, 16, width - 32, height - chart - 44];
            ctx.fillStyle = params.catalyst ? 'rgba(255, 209, 92, .07)' : 'rgba(122, 150, 255, .06)';
            ctx.fillRect(...box);
            ctx.strokeStyle = colors.muted;
            ctx.lineWidth = 2;
            ctx.strokeRect(...box);
            const radius = Math.max(5, Math.min(box[2], box[3]) * RADIUS * 1.7);
            particles.forEach((p) => {
                const x = box[0] + 12 + p.x * (box[2] - 24);
                const y = box[1] + 12 + p.y * (box[3] - 24);
                if (p.glow) circle(ctx, x, y, radius * (2 + 2 * (1 - p.glow)), `rgba(255, 209, 92, ${p.glow * 0.5})`);
                if (p.kind === 'AB') { circle(ctx, x - radius * 0.7, y, radius, colors.red); circle(ctx, x + radius * 0.7, y, radius, colors.blue); }
                else circle(ctx, x, y, radius, p.kind === 'A' ? colors.red : colors.blue);
            });
            const [left, bottom, right] = [44, height - 14, width - 116];
            const top = bottom - chart + 18;
            line(ctx, [[left, top], [left, bottom], [right, bottom]], colors.axis, 1.5);
            text(ctx, '100%', left - 6, top + 3, { align: 'right', size: 11, color: colors.muted });
            text(ctx, labels.product, left + 8, top - 6, { align: 'left', size: 12, color: colors.green });
            const span = Math.max(20, time);
            line(ctx, history.map(([t, share]) => [left + (t / span) * (right - left), bottom - share * (bottom - top)]), colors.green, 2.5);
        },
    };
}
