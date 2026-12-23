/** Magnit va g'altak: oqim o'zgarishi EYuK hosil qiladi. Magnit g'altakning chap tomonida harakatlanadi. */
export default function induction({ params, labels, readout, format, set, colors, line, circle, text }) {
    const AREA = 0.001;
    const RADIUS = 0.03;
    const FAR = -0.16;
    let position = FAR;
    let phase = Math.PI;
    let target = null;
    let emf = 0;
    let trace = [];

    const flux = () => ((params.flip ? -1 : 1) * params.field * AREA) / (1 + (position / RADIUS) ** 2) ** 1.5;
    let previous = flux();

    return {
        freeDrag: true,
        change(id) { if (id === 'auto') { phase = Math.acos(Math.max(-1, Math.min(1, 1 + (2 * position) / -FAR))); target = null; } if (id === 'flip' || id === 'field') previous = flux(); },
        step(dt) {
            if (dt <= 0) return;
            if (params.auto) {
                phase += dt * 2 * Math.PI * params.frequency;
                position = (FAR / 2) * (1 - Math.cos(phase));
            } else if (target !== null) position += (target - position) * Math.min(1, dt * 14);
            const now = flux();
            emf += (-params.turns * (now - previous) / dt - emf) * Math.min(1, dt * 30);
            if (Math.abs(emf) < 0.004) emf = 0;
            previous = now;
            trace.push(emf);
            trace = trace.slice(-240);
        },
        drag(x, y, width) {
            set('auto', false);
            target = Math.min(0, Math.max(FAR, ((x - width * 0.62) / (width * 0.42)) * 0.16));
        },
        draw(ctx, width, height) {
            const coil = [width * 0.62, height * 0.36];
            const radius = Math.min(height * 0.2, width * 0.15, 92);
            const mx = coil[0] + (position / 0.16) * width * 0.42;
            const [mw, mh] = [Math.min(width * 0.25, 170), radius * 0.62];
            const loops = 7;
            const gap = Math.min(15, width * 0.022);
            const loop = (i, back) => {
                ctx.beginPath();
                ctx.ellipse(coil[0] + (i - (loops - 1) / 2) * gap, coil[1], radius * 0.3, radius, 0, back ? Math.PI / 2 : -Math.PI / 2, back ? Math.PI * 1.5 : Math.PI / 2);
                ctx.strokeStyle = back ? '#8A4B2B' : '#E08A4A';
                ctx.lineWidth = 5;
                ctx.stroke();
            };
            for (let i = 0; i < loops; i++) loop(i, true);
            const poles = params.flip ? [['N', '#FF6B6B'], ['S', '#5AA9FF']] : [['S', '#5AA9FF'], ['N', '#FF6B6B']];
            for (let k = 1; k <= 3; k++) {
                [-1, 1].forEach((side) => {
                    ctx.beginPath();
                    ctx.ellipse(mx, coil[1] + side * (mh / 2 + k * 11), mw * (0.45 + k * 0.1), k * 13, 0, side > 0 ? 0 : Math.PI, side > 0 ? Math.PI : Math.PI * 2);
                    ctx.strokeStyle = `rgba(183, 156, 255, ${0.12 + params.field * 0.3})`;
                    ctx.lineWidth = 1.5;
                    ctx.stroke();
                });
            }
            poles.forEach(([name, color], i) => {
                ctx.fillStyle = color;
                ctx.fillRect(mx - mw / 2 + (i * mw) / 2, coil[1] - mh / 2, mw / 2, mh);
                text(ctx, name, mx + (i - 0.5) * (mw / 2), coil[1], { size: 20, color: '#fff', weight: 800 });
            });
            for (let i = 0; i < loops; i++) loop(i, false);

            const wire = coil[1] + radius + 34;
            const lampX = coil[0];
            [-1, 1].forEach((side) => line(ctx, [[coil[0] + side * gap * 3, coil[1] + radius], [coil[0] + side * gap * 3, wire], [lampX + side * 17, wire]], '#E08A4A', 3));
            const glow = 1 - Math.exp(-(emf ** 2) / 6);
            if (glow > 0.02) {
                const shine = ctx.createRadialGradient(lampX, wire, 4, lampX, wire, 26 + glow * 44);
                shine.addColorStop(0, `rgba(255, 214, 92, ${0.9 * glow})`);
                shine.addColorStop(1, 'rgba(255, 214, 92, 0)');
                ctx.fillStyle = shine;
                ctx.fillRect(lampX - 74, wire - 74, 148, 148);
            }
            circle(ctx, lampX, wire, 17, `rgb(${50 + glow * 205}, ${56 + glow * 168}, ${90 + glow * 40})`, colors.text, 2);
            line(ctx, [[lampX - 9, wire], [lampX - 4, wire - 7], [lampX + 4, wire + 7], [lampX + 9, wire]], colors.text, 1.5);

            const [left, right, axis, tall] = [18, width - 116, height - 46, Math.min(34, height * 0.09)];
            line(ctx, [[left, axis], [right, axis]], colors.grid, 1.5);
            const peak = Math.max(2, ...trace.map(Math.abs));
            line(ctx, trace.map((value, i) => [left + (i / 240) * (right - left), axis - (value / peak) * tall]), colors.yellow, 2);
            text(ctx, 'ε', left + 4, axis - tall - 8, { color: colors.yellow, align: 'left' });
            if (!params.auto || width > 520) text(ctx, labels.hint, 18, 22, { align: 'left', size: 12, color: colors.muted });
            readout('flux', `${format(flux() * 1000, 3)} mWb`);
            readout('emf', `${format(emf)} V`);
            readout('direction', Math.abs(emf) < 0.02 ? labels.none : emf < 0 ? labels.backward : labels.forward);
        },
    };
}
