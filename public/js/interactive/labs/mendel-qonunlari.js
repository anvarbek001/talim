/** Mendel qonunlari: Pennet katagi va tasodifiy o'stirilgan no'xatlar. */
export default function mendel({ params, labels, readout, format, colors, line, circle, text }) {
    const GROW = 100;
    let grown = {};
    let last = [];
    const di = () => params.mode === 'di';

    const gametes = (parent) => {
        const a = [...params[`${parent}A`]];
        return di() ? a.flatMap((x) => [...params[`${parent}B`]].map((y) => x + y)) : a;
    };
    /** Allellarni birlashtiradi: katta harf doim oldinda. */
    const join = (x, y) => [...x].map((letter, i) => [letter, y[i]].sort().join('')).join('');
    const look = (genotype) => `${genotype.includes('A') ? 'yellow' : 'green'}${di() ? (genotype.includes('B') ? ' smooth' : ' wrinkled') : ''}`;
    const describeLook = (key) => key.split(' ').map((part) => labels[part]).join(', ');
    const tally = (list) => list.reduce((counts, key) => ({ ...counts, [key]: (counts[key] ?? 0) + 1 }), {});
    const offspring = () => gametes('mother').flatMap((x) => gametes('father').map((y) => join(x, y)));
    const gcd = (a, b) => (b ? gcd(b, a % b) : a);
    const ratio = (counts, name) => {
        const divisor = Object.values(counts).reduce(gcd);
        return Object.entries(counts).sort((p, q) => q[1] - p[1] || (p[0] < q[0] ? -1 : 1)).map(([key, n]) => `${n / divisor} ${name(key)}`).join(' : ');
    };

    function describe() {
        const all = offspring();
        readout('genotype', ratio(tally(all), (key) => key));
        const looks = tally(all.map(look));
        readout('phenotype', Object.entries(looks).sort((p, q) => q[1] - p[1]).map(([key, n]) => `${describeLook(key)} — ${format((n / all.length) * 100, 1)}%`).join('; '));
        const entries = Object.entries(grown).sort((p, q) => q[1] - p[1]);
        readout('grown', entries.length ? entries.map(([key, n]) => `${describeLook(key)}: ${n}`).join('; ') : '0');
    }
    describe();

    function pea(ctx, x, y, radius, key) {
        const wrinkled = key.includes('wrinkled');
        ctx.beginPath();
        for (let i = 0; i <= 48; i++) {
            const angle = (i / 48) * Math.PI * 2;
            const r = radius * (wrinkled ? 0.9 + 0.1 * Math.cos(angle * 8) : 1);
            ctx.lineTo(x + Math.cos(angle) * r, y + Math.sin(angle) * r);
        }
        ctx.fillStyle = key.startsWith('yellow') ? '#F6CF45' : '#58B95F';
        ctx.fill();
        circle(ctx, x - radius * 0.3, y - radius * 0.32, radius * 0.2, 'rgba(255, 255, 255, .55)');
    }

    return {
        change() { grown = {}; last = []; describe(); },
        action(id) {
            if (id === 'clear') { grown = {}; last = []; describe(); return; }
            const all = offspring();
            last = Array.from({ length: GROW }, () => look(all[Math.floor(Math.random() * all.length)]));
            last.forEach((key) => { grown[key] = (grown[key] ?? 0) + 1; });
            describe();
        },
        draw(ctx, width, height) {
            const [rows, columns] = [gametes('mother'), gametes('father')];
            const n = rows.length;
            const gap = Math.min(17, (width - 130) / 25);
            const strip = last.length ? gap * 4 + 6 : 0;
            const size = Math.min((width - 34) / (n + 1), (height - 84 - strip) / (n + 1), 118);
            const [left, top] = [width / 2 - (size * (n + 1)) / 2 + 9, 30];
            text(ctx, labels.father, left + size * (1 + n / 2), 16, { color: colors.blue, size: 13 });
            ctx.save();
            ctx.translate(left - 10, top + size * (1 + n / 2));
            ctx.rotate(-Math.PI / 2);
            text(ctx, labels.mother, 0, 0, { color: colors.red, size: 13 });
            ctx.restore();
            const letters = Math.min(19, size * 0.3);
            columns.forEach((gamete, i) => text(ctx, gamete, left + size * (i + 1.5), top + size * 0.5, { color: colors.blue, size: letters + 2, weight: 800 }));
            rows.forEach((gamete, i) => text(ctx, gamete, left + size * 0.5, top + size * (i + 1.5), { color: colors.red, size: letters + 2, weight: 800 }));
            rows.forEach((x, i) => columns.forEach((y, j) => {
                const genotype = join(x, y);
                const [cx, cy] = [left + size * (j + 1), top + size * (i + 1)];
                ctx.fillStyle = 'rgba(122, 150, 255, .08)';
                ctx.fillRect(cx, cy, size, size);
                pea(ctx, cx + size / 2, cy + size * 0.38, size * 0.25, look(genotype));
                text(ctx, genotype, cx + size / 2, cy + size * 0.82, { size: Math.min(15, size * 0.25), weight: 700 });
            }));
            for (let i = 1; i <= n + 1; i++) {
                line(ctx, [[left + size * i, top + size], [left + size * i, top + size * (n + 1)]], colors.muted, 1.2);
                line(ctx, [[left + size, top + size * i], [left + size * (n + 1), top + size * i]], colors.muted, 1.2);
            }
            last.forEach((key, i) => pea(ctx, 16 + (i % 25) * gap, height - 14 - gap * (3.5 - Math.floor(i / 25)), gap * 0.42, key));
        },
    };
}
