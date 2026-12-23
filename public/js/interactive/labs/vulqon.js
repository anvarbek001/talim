/** Vulqon kesimi: gaz va magma quyuqligi otilish turi hamda tog' shaklini belgilaydi. */
export default function volcano({ params, labels, readout, colors, line, circle, text }) {
    const DURATION = 11;
    let clock = 0;
    let eruption = null;
    let flow = 0;
    let bombs = [];
    let ash = [];

    const power = () => (params.gas / 100) * (0.35 + 0.65 * (params.viscosity / 100));
    const slope = () => 0.3 + (params.viscosity / 100) * 0.7;

    function describe() {
        const strength = power();
        readout('type', strength < 0.25 ? labels.calm : strength < 0.55 ? labels.medium : labels.explosive);
        readout('shape', params.viscosity < 45 ? labels.shield : labels.cone);
        readout('state', eruption === null ? labels.sleeping : labels.erupting);
    }

    function erupt() {
        eruption = 0;
        flow = 0;
        bombs = [];
        describe();
    }
    erupt();

    return {
        change(id) { if (id !== 'names') { flow = 0; describe(); } },
        action: erupt,
        step(dt) {
            clock += dt;
            if (eruption !== null) {
                eruption += dt;
                const strength = power();
                const force = Math.sin(Math.min(eruption / DURATION, 1) * Math.PI) ** 0.5;
                flow = Math.min(1, flow + dt * 0.16 * (1.35 - params.viscosity / 100));
                const count = dt * force * (12 + strength * 130);
                for (let i = 0; i < Math.floor(count) + (Math.random() < count % 1 ? 1 : 0); i++) {
                    const speed = (0.22 + strength * 0.75) * (0.6 + Math.random() * 0.6);
                    const angle = (Math.random() - 0.5) * (0.5 + strength * 0.8);
                    bombs.push({ x: 0, y: 0, vx: Math.sin(angle) * speed, vy: -Math.cos(angle) * speed, size: 1.5 + Math.random() * 3 * (0.6 + strength), life: 0 });
                }
                if (strength > 0.22 && Math.random() < dt * force * strength * 60) {
                    ash.push({ x: (Math.random() - 0.5) * 0.03, y: 0, vx: (Math.random() - 0.35) * 0.05, vy: -0.13 - Math.random() * 0.2 * strength, size: 0.02 + Math.random() * 0.03, life: 0 });
                }
                if (eruption > DURATION) { eruption = null; describe(); }
            }
            bombs.forEach((bomb) => { bomb.vy += 0.55 * dt; bomb.x += bomb.vx * dt; bomb.y += bomb.vy * dt; bomb.life += dt; });
            bombs = bombs.filter((bomb) => bomb.life < 4 && !bomb.landed);
            ash.forEach((puff) => { puff.x += (puff.vx + 0.02) * dt; puff.y += puff.vy * dt; puff.vy *= 1 - dt * 0.35; puff.size += dt * 0.022; puff.life += dt; });
            ash = ash.filter((puff) => puff.life < 7);
        },
        draw(ctx, width, height) {
            const center = width / 2;
            const ground = height * 0.66;
            const rise = height * 0.36 * slope();
            const half = Math.min(width * 0.46, height * (0.92 - 0.35 * slope()));
            const craterY = ground - rise;
            const mouth = 17;
            const edge = (side, t) => [center + side * (mouth + (half - mouth) * t), craterY + rise * (1 - (1 - t) ** 1.55)];

            const sky = ctx.createLinearGradient(0, 0, 0, ground);
            sky.addColorStop(0, '#141A38');
            sky.addColorStop(1, '#4A3A5C');
            ctx.fillStyle = sky;
            ctx.fillRect(0, 0, width, ground);
            ash.forEach((puff) => circle(ctx, center + puff.x * height, craterY + puff.y * height, puff.size * height, `rgba(120, 116, 130, ${0.4 * (1 - puff.life / 7)})`));

            [['#5B4636', 0], ['#4A3A30', 0.12], ['#3A2E2A', 0.24]].forEach(([color, offset]) => {
                ctx.fillStyle = color;
                ctx.fillRect(0, ground + offset * height, width, height);
            });

            const left = Array.from({ length: 25 }, (_, i) => edge(-1, 1 - i / 24));
            const right = Array.from({ length: 25 }, (_, i) => edge(1, i / 24));
            ctx.beginPath();
            [...left, [center, craterY + 14], ...right].forEach(([x, y]) => ctx.lineTo(x, y));
            ctx.closePath();
            ctx.fillStyle = '#6E5648';
            ctx.fill();
            [0.32, 0.62].forEach((inset) => [-1, 1].forEach((side) => line(ctx, Array.from({ length: 13 }, (_, i) => {
                const [x, y] = edge(side, i / 12);
                return [center + (x - center) * (1 - inset * 0.55), y + (ground - y) * inset];
            }), 'rgba(40, 28, 26, .5)', 3)));

            const chamberY = height * 0.88;
            const pulse = 1 + Math.sin(clock * 2) * 0.02 + (eruption === null ? 0.03 : 0);
            const magma = ctx.createRadialGradient(center, chamberY, 6, center, chamberY, width * 0.2);
            magma.addColorStop(0, '#FFD15C');
            magma.addColorStop(1, '#E8431F');
            ctx.fillStyle = magma;
            ctx.beginPath();
            ctx.ellipse(center, chamberY, Math.min(width * 0.2, 150) * pulse, height * 0.085 * pulse, 0, 0, Math.PI * 2);
            ctx.fill();
            const level = eruption === null ? ground : craterY + 8;
            ctx.fillStyle = '#F0592A';
            ctx.beginPath();
            ctx.moveTo(center - 15, chamberY);
            ctx.lineTo(center - 8, level);
            ctx.lineTo(center + 8, level);
            ctx.lineTo(center + 15, chamberY);
            ctx.fill();
            for (let i = 0; i < Math.round(params.gas / 6); i++) {
                const t = (clock * (0.12 + (i % 5) * 0.02) + i * 0.137) % 1;
                circle(ctx, center + Math.sin(i * 2.3 + clock) * 5, chamberY - (chamberY - level) * t, 1.5 + (i % 3), 'rgba(255, 240, 200, .8)');
            }

            if (flow > 0) {
                const reach = flow * (1.05 - 0.6 * (params.viscosity / 100));
                [-1, 1].forEach((side) => {
                    const points = Array.from({ length: 21 }, (_, i) => edge(side, (reach * i) / 20)).map(([x, y]) => [x, y - 1]);
                    line(ctx, points, '#D93A16', 7 + (params.viscosity / 100) * 6);
                    line(ctx, points, '#FFB23E', 2.5);
                });
            }
            bombs.forEach((bomb) => {
                const x = center + bomb.x * height;
                const y = craterY + bomb.y * height;
                const t = (Math.abs(x - center) - mouth) / (half - mouth);
                if (bomb.vy > 0 && y > (t >= 0 && t <= 1 ? edge(1, t)[1] : t > 1 ? ground : craterY + 10)) { bomb.landed = true; return; }
                circle(ctx, x, y, bomb.size, bomb.life < 0.5 ? '#FFE08A' : bomb.life < 1.3 ? '#FF9A3C' : '#C8502A');
            });

            if (params.names) {
                const label = (value, from, to, align) => {
                    ctx.font = '600 13px Inter, system-ui, sans-serif';
                    if (align === 'right') to[0] = Math.max(to[0], ctx.measureText(value).width + 14);
                    line(ctx, [from, to], 'rgba(232, 236, 255, .6)', 1.5);
                    text(ctx, value, to[0] + (align === 'left' ? 6 : -6), to[1], { align, size: 13 });
                };
                const small = width < 520;
                const reach = small ? 40 : 90;
                label(labels.crater, [center + 12, craterY], [center + reach, craterY - 26], 'left');
                label(labels.vent, [center + 9, ground + 14], [center + reach, ground + 22], 'left');
                if (small) text(ctx, labels.chamber, 12, chamberY - height * 0.085 - 12, { size: 12, align: 'left' });
                else label(labels.chamber, [center - 90, chamberY], [center - 176, chamberY - 6], 'right');
                if (flow > 0.15) label(labels.lava, edge(-1, 0.25), [edge(-1, 0.25)[0] - 40, edge(-1, 0.25)[1] - 34], 'right');
                if (ash.length > 4) text(ctx, labels.ash, center - height * 0.16, Math.max(craterY - height * 0.2, 20), { align: 'right', color: colors.muted });
            }
        },
    };
}
