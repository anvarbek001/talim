/** Energiyaning saqlanishi: tepalikdan tushayotgan aravacha. */
export default function energy({ params, labels, readout, format, colors, line, circle, text, rect, bars }) {
    const profile = (u) => { const start = params.height; return u < 0.45 ? start * (1 + Math.cos((u / 0.45) * Math.PI)) / 2 : u < 0.72 ? params.hill * (1 - Math.cos(((u - 0.45) / 0.27) * Math.PI)) / 2 : params.hill + (start * 1.15 - params.hill) * (1 - Math.cos(((u - 0.72) / 0.28) * Math.PI)) / 2; };
    const LENGTH = 60;
    let u = 0.03;
    let v = 0;
    let lost = 0;
    const g = () => Number(params.gravity);
    const total = () => params.mass * g() * params.height;
    const reset = () => { u = 0.03; v = 0; lost = 0; describe(); };
    function describe() { const ep = params.mass * g() * profile(u); const ek = (params.mass * v * v) / 2; readout('height', `${format(profile(u), 1)} m`); readout('speed', `${format(Math.abs(v), 1)} m/s`); readout('potential', `${format(ep, 0)} J`); readout('kinetic', `${format(ek, 0)} J`); readout('lost', `${format(lost, 0)} J`); }
    describe();
    return {
        change: reset, action: reset,
        step(dt) {
            for (let i = 0; i < 8; i++) {
                const h = dt / 8;
                const slope = (profile(Math.min(1, u + 0.001)) - profile(Math.max(0, u - 0.001))) / (0.002 * LENGTH);
                const norm = Math.hypot(1, slope);
                const drag = params.friction * g();
                const before = v;
                let a = (-g() * slope) / norm;
                if (Math.abs(v) > 0.02) a -= Math.sign(v) * drag / norm; else if (Math.abs(a) < drag / norm) a = 0;
                v += a * h;
                if (before * v < 0 && Math.abs((g() * slope) / norm) < drag / norm) v = 0;
                u += ((v / norm) * h) / LENGTH;
                if (u <= 0.002 || u >= 0.998) { u = Math.min(0.998, Math.max(0.002, u)); v = -v * 0.999; }
            }
            // Energiya balansi: potensial + kinetik + issiqlik = boshlang'ich energiya
            const ep = params.mass * g() * profile(u);
            const left = total() - lost - ep;
            if (params.friction) lost = Math.max(lost, total() - ep - (params.mass * v * v) / 2); else v = Math.sign(v || 1) * Math.sqrt(Math.max(0, (2 * left) / params.mass));
            describe();
        },
        draw(ctx, width, height) {
            const base = height * 0.56;
            const unit = (base - 46) / 23;
            const at = (k) => [30 + k * (width - 60), base - profile(k) * unit];
            const track = Array.from({ length: 101 }, (_, i) => at(i / 100));
            ctx.beginPath(); track.forEach(([x, y], i) => (i ? ctx.lineTo(x, y) : ctx.moveTo(x, y))); ctx.lineTo(width - 30, base + 14); ctx.lineTo(30, base + 14); ctx.closePath(); ctx.fillStyle = 'rgba(95, 211, 141, .22)'; ctx.fill();
            line(ctx, track, colors.green, 4);
            line(ctx, [[30, at(0)[1]], [width - 30, at(0)[1]]], colors.muted, 1.2, [5, 6]);
            const [x, y] = at(u);
            const [a, b] = [at(Math.max(0, u - 0.01)), at(Math.min(1, u + 0.01))];
            ctx.save(); ctx.translate(x, y); ctx.rotate(Math.atan2(b[1] - a[1], b[0] - a[0]));
            rect(ctx, -17, -21, 34, 13, colors.red, { radius: 4 }); circle(ctx, -9, -5, 5, '#E8ECFF'); circle(ctx, 9, -5, 5, '#E8ECFF'); ctx.restore();
            const sum = total() || 1;
            const ep = params.mass * g() * profile(u); const ek = (params.mass * v * v) / 2;
            bars(ctx, [24, height * 0.68, width - 108, height - 34], [{ label: 'Eₚ', value: ep, color: colors.blue, shown: format(ep, 0) }, { label: 'Eₖ', value: ek, color: colors.orange, shown: format(ek, 0) }, { label: 'Q', value: lost, color: colors.red, shown: format(lost, 0) }, { label: labels.sum, value: sum, color: colors.purple, shown: format(ep + ek + lost, 0) }].slice(0, width < 480 ? 3 : 4), sum * 1.12);
            text(ctx, `h = ${params.height} m`, width * 0.36, at(0)[1] - 10, { align: 'left', size: 12, color: colors.muted });
        },
    };
}
