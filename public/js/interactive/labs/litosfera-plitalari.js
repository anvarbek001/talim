/** Litosfera plitalari chegaralari: to'qnashuv, cho'kish, uzoqlashish va siljish. */
export default function plates({ params, labels, readout, format, colors, line, circle, text, arrow }) {
    const FULL = 400;
    const [ROCK, SEABED, HOT] = ['#B98A5C', '#5E6C85', '#C2452F'];
    let years = 0;
    let shift = 0;
    let hold = 0;
    let clock = 0;

    function describe() {
        const [result, example] = labels[params.boundary];
        readout('time', `${format(years, 1)} ${labels.million}`);
        readout('shift', `${format(shift, 0)} ${labels.km}`);
        readout('result', result);
        readout('example', example);
    }
    function restart() { years = 0; shift = 0; hold = 0; describe(); }
    describe();

    function shape(ctx, points, fill, stroke = 'rgba(16, 20, 42, .6)') {
        ctx.beginPath();
        points.forEach((point) => ctx.lineTo(...point));
        ctx.closePath();
        ctx.fillStyle = fill;
        ctx.fill();
        ctx.strokeStyle = stroke;
        ctx.lineWidth = 1.5;
        ctx.stroke();
    }
    function moves(ctx, width, y, ways) {
        ways.forEach((way, i) => { const x = width * (i ? 0.84 : 0.16); arrow(ctx, x - way * 22, y, x + way * 22, y, colors.yellow, 4); });
    }

    function side(ctx, width, height, g) {
        const { boundary } = params;
        const ground = height * 0.42;
        const thick = height * 0.13;
        const sea = ground - height * 0.055;
        const middle = width / 2;
        ctx.fillStyle = 'rgba(110, 180, 240, .22)';
        ctx.fillRect(0, 0, width, ground + thick);
        const mantle = ctx.createLinearGradient(0, ground, 0, height);
        mantle.addColorStop(0, '#7A2E25');
        mantle.addColorStop(1, HOT);
        ctx.fillStyle = mantle;
        ctx.fillRect(0, ground + thick * 0.6, width, height);
        const drift = (clock * 14) % 60;
        for (let x = -60; x < width; x += 60) line(ctx, [[x + drift, height * 0.86], [x + drift + 22, height * 0.86]], 'rgba(255, 190, 120, .25)', 3);

        if (boundary === 'collision') {
            const spread = width * (0.14 + 0.1 * g);
            const ridge = (x) => Math.max(0, 1 - Math.abs(x - middle) / spread);
            const top = [];
            const root = [];
            for (let i = 0; i <= 90; i++) {
                const x = (i / 90) * width;
                const r = ridge(x);
                top.push([x, ground - r * g * height * 0.27 * (0.72 + 0.28 * Math.abs(Math.sin(x * 0.055)))]);
                root.push([x, ground + thick + r * r * g * height * 0.17]);
            }
            shape(ctx, [...top, ...root.reverse()], ROCK);
            for (let k = 1; k <= 3; k++) {
                const layer = [];
                for (let i = 0; i <= 90; i++) { const x = (i / 90) * width; const r = ridge(x); layer.push([x, ground + (thick * k) / 4 - r * g * height * (0.2 - k * 0.035) + Math.sin(x * 0.07) * r * g * 13]); }
                line(ctx, layer, 'rgba(90, 55, 30, .55)', 2.5);
            }
            ctx.save();
            ctx.beginPath();
            top.forEach((point) => ctx.lineTo(...point));
            ctx.closePath();
            ctx.clip();
            ctx.fillStyle = 'rgba(255, 255, 255, .85)';
            ctx.fillRect(0, 0, width, ground - height * 0.17);
            ctx.restore();
            moves(ctx, width, ground + thick / 2, [1, -1]);
        } else if (boundary === 'subduction') {
            ctx.fillStyle = 'rgba(60, 140, 235, .7)';
            ctx.fillRect(0, sea, middle + 6, ground + thick * 0.45 - sea);
            const bend = middle - width * 0.03;
            const slab = 0.25 + g * 0.75;
            const [dx, dy] = [width * 0.27 * slab, height * 0.4 * slab];
            const plate = thick * 0.62;
            const low = ground + thick * 0.3;
            shape(ctx, [[0, low], [bend - 20, low], [bend + 10, low + 10], [bend + dx, low + dy], [bend + dx - plate * 0.75, low + dy + plate * 0.55], [bend - 26, low + plate], [0, low + plate]], SEABED);
            const volcano = middle + width * 0.17;
            const tall = height * (0.05 + 0.15 * g);
            shape(ctx, [[bend + 8, low + 4], [middle + 14, ground - 4], [volcano - 40, ground - 8], [volcano - 7, ground - tall], [volcano + 7, ground - tall], [volcano + 40, ground - 8], [width, ground], [width, ground + thick], [bend + thick * 0.95, ground + thick]], ROCK);
            line(ctx, [[volcano, ground - tall + 4], [volcano - 5, ground + thick * 0.6], [volcano + 4, ground + thick * 1.35]], '#FF8A3C', 6);
            for (let i = 0; i < 6; i++) { const t = (clock * 0.35 + i / 6) % 1; circle(ctx, volcano + Math.sin(i * 3 + t * 4) * 9 * t, ground - tall - t * height * 0.13, 4 + t * 10, `rgba(190, 195, 215, ${0.45 * (1 - t) * g})`); }
            [0.3, 0.55, 0.8].forEach((t, i) => { const pulse = (clock * 0.8 + i * 0.33) % 1; circle(ctx, bend + dx * t, low + dy * t, 4 + pulse * 13, null, `rgba(255, 209, 92, ${1 - pulse})`, 2); });
            text(ctx, labels.quake, bend + dx * 0.55 + 26, low + dy * 0.55, { align: 'left', size: 12, color: colors.yellow });
            moves(ctx, width, ground + thick * 0.6, [1, -1]);
        } else {
            ctx.fillStyle = 'rgba(60, 140, 235, .7)';
            ctx.fillRect(0, sea - height * 0.05, width, ground + thick * 0.5 - sea);
            const open = width * 0.4 * g;
            const plate = thick * 0.75;
            [-1, 1].forEach((s) => {
                shape(ctx, [[middle, ground - 16], [middle + s * 26, ground - 4], [middle + s * width, ground + 10], [middle + s * width, ground + plate + 10], [middle + s * 26, ground + plate * 0.75], [middle + s * 5, ground + plate * 0.35]], SEABED);
                /* Yangi po'st: qotgan bazalt navbatma-navbat magnitlangan yo'llar bo'lib uzoqlashadi. */
                for (let d = open; d > 3; d -= width * 0.05) {
                    const band = Math.round((open - d) / (width * 0.05));
                    const from = Math.max(3, d - width * 0.05);
                    const slope = (x) => ground - 12 + (x / width) * 28;
                    shape(ctx, [[middle + s * from, slope(from)], [middle + s * d, slope(d)], [middle + s * d, slope(d) + plate * 0.6], [middle + s * from, slope(from) + plate * 0.6]], band % 2 ? '#8493B0' : '#46536B', 'rgba(16, 20, 42, .25)');
                }
            });
            shape(ctx, [[middle - 5, ground - 14], [middle + 5, ground - 14], [middle + 26, ground + thick * 1.5], [middle - 26, ground + thick * 1.5]], '#FF8A3C', 'rgba(0, 0, 0, 0)');
            for (let i = 0; i < 5; i++) { const t = (clock * 0.4 + i / 5) % 1; circle(ctx, middle + Math.sin(i * 2) * 6, ground + thick * 1.4 - t * thick * 1.5, 4, '#FFD15C'); }
            moves(ctx, width, ground + plate * 0.6, [-1, 1]);
        }
        const size = width < 480 ? 11 : 13;
        text(ctx, labels.mantle, 14, height - 24, { align: 'left', size });
        text(ctx, boundary === 'collision' ? labels.continent : labels.ocean, 10, ground + thick + 13, { align: 'left', size });
        if (boundary !== 'divergent') text(ctx, labels.continent, width - 10, ground + thick + 13, { align: 'right', size });
        else text(ctx, labels.ocean, width - 10, ground + thick + 13, { align: 'right', size });
    }

    function above(ctx, width, height, g) {
        /* Tepadan ko'rinish: yo'l va daryo yoriq bo'ylab uziladi. */
        const middle = height * 0.46;
        const slip = Math.min(width * 0.3, 190) * g;
        [[0, middle, '#6F8F57', -1], [middle, height - middle, '#8A9A5E', 1]].forEach(([y, tall, color, way]) => {
            ctx.save();
            ctx.beginPath();
            ctx.rect(0, y, width, tall);
            ctx.clip();
            ctx.fillStyle = color;
            ctx.fillRect(0, y, width, tall);
            const offset = (way * slip) / 2;
            line(ctx, [[width * 0.36 + offset, -10], [width * 0.36 + offset, height + 10]], '#4A9BEA', 13);
            line(ctx, [[width * 0.62 + offset, -10], [width * 0.62 + offset, height + 10]], '#3A3F52', 15);
            line(ctx, [[width * 0.62 + offset, -10], [width * 0.62 + offset, height + 10]], '#F0E6B8', 2, [9, 9]);
            for (let i = -3; i < 16; i++) circle(ctx, (i * width) / 12 + offset, y + tall * (0.2 + ((i * 0.37 + 2) % 1) * 0.6), 6, '#3E6B45');
            ctx.restore();
        });
        const crack = Array.from({ length: 41 }, (_, i) => [(i / 40) * width, middle + Math.sin(i * 2.1) * 3]);
        line(ctx, crack, '#2B1B14', 6);
        const pulse = (clock * 0.7) % 1;
        [0.2, 0.48, 0.8].forEach((x) => circle(ctx, width * x, middle, 6 + pulse * 30, null, `rgba(255, 107, 107, ${1 - pulse})`, 3));
        text(ctx, labels.quake, width * 0.48, middle - 26, { color: '#fff', size: 14 });
        arrow(ctx, width * 0.24, middle * 0.35, width * 0.1, middle * 0.35, colors.yellow, 5);
        arrow(ctx, width * 0.76, middle + (height - middle) * 0.5, width * 0.9, middle + (height - middle) * 0.5, colors.yellow, 5);
    }

    return {
        change(id) { if (id === 'boundary') restart(); },
        action: restart,
        step(dt) {
            clock += dt;
            if (shift >= FULL) { hold += dt; if (hold > 4) restart(); return; }
            /* 1 sm/yil = 10 km/mln yil. */
            years += dt * 1.6;
            shift = Math.min(FULL, shift + dt * 1.6 * params.speed * 10);
            describe();
        },
        draw(ctx, width, height) { (params.boundary === 'transform' ? above : side)(ctx, width, height, shift / FULL); },
    };
}
