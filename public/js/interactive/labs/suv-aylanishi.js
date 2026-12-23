/** Suvning tabiatda aylanishi: bug'lanish, yog'in, daryo va yer osti suvi. */
export default function waterCycle({ params, labels, readout, format, colors, line, circle, text }) {
    let clock = 0;
    let snow = 0.25;
    let drops = [];
    const quota = { vapour: 0, fall: 0, river: 0, ground: 0 };

    function flows() {
        const evaporation = params.sun / 100;
        const frozen = params.temperature <= 0;
        const soak = params.forest ? 0.5 : 0.2;
        return { evaporation, frozen, ground: frozen ? 0 : evaporation * soak, river: frozen ? 0 : evaporation * (1 - soak) + (params.temperature > 0 && snow > 0.02 ? 0.12 : 0) };
    }
    const level = (value) => (value < 0.05 ? labels.none : value < 0.3 ? labels.weak : value < 0.6 ? labels.middle : labels.strong);
    function describe() {
        const { evaporation, frozen, ground, river } = flows();
        readout('evaporation', `${level(evaporation)} (${format(evaporation * 100, 0)}%)`);
        readout('precipitation', evaporation < 0.05 ? labels.none : `${frozen ? labels.snow : labels.rain}, ${level(evaporation)}`);
        readout('river', frozen && evaporation >= 0.05 ? `${labels.none}: ${labels.stored}` : level(river));
        readout('ground', level(ground));
    }
    describe();

    /* Yer yuzasi, 0–100 birlikda: chapda dengiz, o'ngda tog'. */
    const LAND = [[34, 74], [44, 71], [54, 66], [62, 56], [70, 42], [78, 27], [83, 32], [88, 24], [94, 34], [100, 38]];
    const surface = (x) => { const i = Math.max(1, LAND.findIndex(([lx]) => lx >= x)); const [[x0, y0], [x1, y1]] = [LAND[i - 1], LAND[i]]; return y0 + ((y1 - y0) * (x - x0)) / (x1 - x0); };

    return {
        change: describe,
        step(dt) {
            clock += dt;
            const { evaporation, frozen, ground, river } = flows();
            snow = Math.max(0, Math.min(1, snow + dt * (frozen ? evaporation * 0.09 : -params.temperature * 0.004)));
            const rates = { vapour: evaporation * 11, fall: evaporation * 26, river: river * 16, ground: ground * 11 };
            Object.entries(rates).forEach(([kind, rate]) => {
                quota[kind] += rate * dt;
                while (quota[kind] > 1) {
                    quota[kind] -= 1;
                    const x = { vapour: 3 + Math.random() * 28, fall: 62 + Math.random() * 34, river: 72, ground: 58 + Math.random() * 30 }[kind];
                    drops.push({ kind, x, y: { vapour: 73, fall: 19, river: surface(72), ground: surface(x) + 3 }[kind], phase: Math.random() * 6, snow: frozen });
                }
            });
            drops.forEach((d) => {
                if (d.kind === 'vapour') { d.y -= dt * 13; if (d.y < 26) d.x += dt * 16; }
                else if (d.kind === 'fall') { d.y += dt * (d.snow ? 11 : 38); if (d.snow) d.x += Math.sin(clock * 3 + d.phase) * dt * 2; if (d.y > surface(Math.min(99, d.x))) d.done = true; }
                else if (d.kind === 'river') { d.x -= dt * 13; d.y = d.x > 34 ? surface(d.x) : 74; if (d.x < 33) d.done = true; }
                else if (d.y < 88) d.y += dt * 13;
                else { d.x -= dt * 8; if (d.x < 34) d.done = true; }
                if (d.kind === 'vapour' && d.x > 58) d.done = true;
            });
            drops = drops.filter((d) => !d.done).slice(-420);
        },
        draw(ctx, width, height) {
            const bottom = height;
            const at = (x, y) => [(x / 100) * width, (y / 100) * bottom];
            const sun = params.sun / 100;
            const { evaporation, frozen } = flows();
            ctx.fillStyle = `rgba(110, 180, 245, ${0.14 + sun * 0.24})`;
            ctx.fillRect(0, 0, width, bottom);
            const unit = Math.min(width, height) / 100;
            circle(ctx, ...at(13, 13), unit * (7 + sun * 7), `rgba(255, 209, 92, ${sun * 0.3})`);
            circle(ctx, ...at(13, 13), unit * 6, `rgb(${120 + sun * 135}, ${110 + sun * 99}, 92)`);

            ctx.beginPath();
            LAND.forEach(([x, y]) => ctx.lineTo(...at(x, y)));
            ctx.lineTo(width, bottom);
            ctx.lineTo(...at(20, 100));
            ctx.closePath();
            ctx.fillStyle = '#7A6248';
            ctx.fill();
            ctx.save();
            ctx.clip();
            ctx.fillStyle = 'rgba(70, 150, 240, .45)';
            ctx.beginPath();
            [[20, 82], [55, 86], [100, 84], [100, 95], [20, 95]].forEach((point) => ctx.lineTo(...at(...point)));
            ctx.fill();
            if (snow > 0.01) {
                const edge = 26 + snow * 22;
                const cap = ctx.createLinearGradient(0, at(0, edge - 5)[1], 0, at(0, edge)[1]);
                cap.addColorStop(0, 'rgba(245, 250, 255, .95)');
                cap.addColorStop(1, 'rgba(245, 250, 255, 0)');
                ctx.fillStyle = cap;
                ctx.fillRect(at(60, 0)[0], 0, width, at(0, edge)[1]);
            }
            ctx.restore();
            line(ctx, LAND.map(([x, y]) => at(x, y)), '#5F8F55', 4);
            ctx.fillStyle = '#2F7FD6';
            ctx.beginPath();
            [[0, 74], [34, 74], [27, 88], [20, 100], [0, 100]].forEach((point) => ctx.lineTo(...at(...point)));
            ctx.fill();
            line(ctx, Array.from({ length: 30 }, (_, i) => at((i / 29) * 33, 74 + Math.sin(clock * 2 + i * 0.9) * 0.6)), '#9BD4FF', 2);
            line(ctx, [72, 70, 62, 54, 44, 34].map((x) => at(x, surface(x) + 0.6)), '#4FA8FF', 2 + flows().river * 6);
            if (params.forest) {
                for (let i = 0; i < 9; i++) {
                    const x = 48 + i * 3.1;
                    const [tx, ty] = at(x, surface(x));
                    const s = unit * (3 + (i % 3));
                    line(ctx, [[tx, ty], [tx, ty - s]], '#5B402A', 3);
                    ctx.beginPath();
                    ctx.moveTo(tx - s * 0.7, ty - s * 0.6);
                    ctx.lineTo(tx, ty - s * 2.3);
                    ctx.lineTo(tx + s * 0.7, ty - s * 0.6);
                    ctx.fillStyle = '#2F8A4A';
                    ctx.fill();
                }
            }
            const cloud = (x, y, s, alpha) => [[-1.3, 0.2, 0.8], [-0.4, -0.25, 1.05], [0.6, -0.1, 0.95], [1.4, 0.25, 0.7]].forEach(([dx, dy, r]) => { const [cx, cy] = at(x, y); circle(ctx, cx + dx * s, cy + dy * s, r * s, `rgba(${205 - evaporation * 45}, ${215 - evaporation * 45}, ${235 - evaporation * 35}, ${alpha})`); });
            cloud(50 + Math.sin(clock * 0.25) * 3, 12, unit * 5 * (0.5 + evaporation * 0.7), 0.75);
            cloud(79 + Math.sin(clock * 0.2) * 2, 11, unit * 6.5 * (0.5 + evaporation * 0.7), 0.95);

            drops.forEach((d) => {
                const [x, y] = at(d.x, d.y);
                if (d.kind === 'vapour') circle(ctx, x + Math.sin(clock * 3 + d.phase) * 4, y, 3.5, 'rgba(225, 240, 255, .6)');
                else if (d.kind === 'fall' && !d.snow) line(ctx, [[x, y], [x - 1, y + 8]], '#8CCBFF', 2);
                else circle(ctx, x, y, d.kind === 'fall' ? 2.8 : 3, d.kind === 'fall' ? '#fff' : '#BFE4FF');
            });
            if (!params.names) return;
            const size = width < 480 ? 11 : 13;
            const tag = (value, x, y, align = 'center') => { ctx.font = `700 ${size}px Inter, system-ui, sans-serif`; ctx.lineWidth = 3; ctx.strokeStyle = 'rgba(16, 20, 42, .8)'; ctx.textAlign = align; ctx.textBaseline = 'middle'; ctx.strokeText(value, ...at(x, y)); text(ctx, value, ...at(x, y), { size, weight: 700, align }); };
            tag(labels.evaporation, 3, 50, 'left');
            tag(labels.condensation, 48, 24);
            tag(`${labels.precipitation} (${frozen ? labels.snow : labels.rain})`, 98, 20, 'right');
            tag(labels.river, 47, 61);
            tag(labels.groundwater, 34, 91, 'left');
            tag(labels.sea, 2, 80, 'left');
        },
    };
}
