/** Matematik mayatnik: θ'' = −(g/l)·sin θ, Runge–Kutta usulida. */
export default function pendulum({ params, labels, readout, format, set, colors, line, circle, text }) {
    let theta = 0;
    let omega = 0;
    let held = false;
    const gravity = () => Number(params.gravity);

    /** Katta burchakdagi aniq davr: arifmetik-geometrik o'rta orqali. */
    function exactPeriod(base) {
        let a = 1;
        let b = Math.cos((params.angle * Math.PI) / 360);
        for (let i = 0; i < 6; i++) [a, b] = [(a + b) / 2, Math.sqrt(a * b)];
        return base / a;
    }

    function restart() {
        theta = (params.angle * Math.PI) / 180;
        omega = 0;
        const base = 2 * Math.PI * Math.sqrt(params.length / gravity());
        const period = exactPeriod(base);
        readout('formulaPeriod', `${format(base)} s`);
        readout('period', `${format(period)} s`);
        readout('frequency', `${format(1 / period)} Hz`);
    }
    restart();

    const acceleration = (angle) => (-gravity() / params.length) * Math.sin(angle);
    function integrate(dt) {
        const k1 = [omega, acceleration(theta)];
        const k2 = [omega + (k1[1] * dt) / 2, acceleration(theta + (k1[0] * dt) / 2)];
        const k3 = [omega + (k2[1] * dt) / 2, acceleration(theta + (k2[0] * dt) / 2)];
        const k4 = [omega + k3[1] * dt, acceleration(theta + k3[0] * dt)];
        theta += (dt / 6) * (k1[0] + 2 * k2[0] + 2 * k3[0] + k4[0]);
        omega += (dt / 6) * (k1[1] + 2 * k2[1] + 2 * k3[1] + k4[1]);
    }

    return {
        freeDrag: true,
        change(id) { if (id !== 'mass') restart(); },
        step(dt) {
            if (held) return;
            for (let i = 0; i < 6; i++) integrate(dt / 6);
        },
        drag(x, y, width) {
            const angle = (Math.atan2(x - width / 2, Math.max(y - 40, 1)) * 180) / Math.PI;
            held = true;
            set('angle', Math.round(Math.abs(angle)));
            restart();
            if (angle < 0) theta = -theta;
        },
        drop() { held = false; },
        draw(ctx, width, height) {
            const scale = Math.min((height - 110) / 3, (width / 2 - 34) / 2.6);
            const pivot = [width / 2, 40];
            const length = params.length * scale;
            const amplitude = (params.angle * Math.PI) / 180;
            const x = pivot[0] + Math.sin(theta) * length;
            const y = pivot[1] + Math.cos(theta) * length;
            const radius = 11 + Math.cbrt(params.mass) * 7;

            line(ctx, [[pivot[0] - 60, pivot[1]], [pivot[0] + 60, pivot[1]]], colors.muted, 6);
            line(ctx, [pivot, [pivot[0], pivot[1] + length + 34]], colors.grid, 2, [6, 6]);
            ctx.beginPath();
            ctx.arc(...pivot, length, Math.PI / 2 - amplitude, Math.PI / 2 + amplitude);
            ctx.strokeStyle = colors.grid;
            ctx.lineWidth = 2;
            ctx.stroke();
            line(ctx, [pivot, [x, y]], colors.text, 2);
            circle(ctx, ...pivot, 5, colors.text);
            circle(ctx, x, y, radius, colors.blue);
            circle(ctx, x - radius * 0.3, y - radius * 0.3, radius * 0.28, 'rgba(255,255,255,.55)');
            text(ctx, `${format(Math.abs((theta * 180) / Math.PI), 0)}°`, pivot[0] + 24, pivot[1] + 24, { color: colors.yellow });

            const speed = Math.abs(omega) * params.length;
            const kinetic = 0.5 * params.mass * speed ** 2;
            const potential = params.mass * gravity() * params.length * (1 - Math.cos(theta));
            const total = Math.max(params.mass * gravity() * params.length * (1 - Math.cos(amplitude)), 1e-9);
            const barWidth = Math.min(150, width * 0.3);
            [[labels.kinetic, kinetic, colors.green], [labels.potential, potential, colors.orange]].forEach(([label, energy, color], i) => {
                const top = height - 58 + i * 26;
                ctx.fillStyle = colors.grid;
                ctx.fillRect(16, top + 8, barWidth, 6);
                ctx.fillStyle = color;
                ctx.fillRect(16, top + 8, barWidth * Math.min(energy / total, 1), 6);
                text(ctx, `${label}: ${format(energy)} J`, 16, top, { align: 'left', size: 12, color });
            });
            readout('speed', `${format(speed)} m/s`);
        },
    };
}
