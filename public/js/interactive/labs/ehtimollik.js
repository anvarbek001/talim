/** Ehtimollik: tajriba ko'paygan sari nisbiy chastota nazariy ehtimollikka yaqinlashadi. */
export default function probability({ params, labels, readout, format, colors, line, circle, text }) {
    const die = () => 1 + Math.floor(Math.random() * 6);
    const experiments = {
        coin: { outcomes: [labels.heads, labels.tails], theory: [0.5, 0.5], watch: 0, name: labels.heads, ratio: '1/2', roll: () => { const i = Math.random() < 0.5 ? 0 : 1; return [i, [i]]; } },
        die: { outcomes: ['1', '2', '3', '4', '5', '6'], theory: Array(6).fill(1 / 6), watch: 5, name: labels.six, ratio: '1/6', roll: () => { const n = die(); return [n - 1, [n]]; } },
        dice: { outcomes: Array.from({ length: 11 }, (_, i) => String(i + 2)), theory: Array.from({ length: 11 }, (_, i) => (6 - Math.abs(i - 5)) / 36), watch: 5, name: labels.seven, ratio: '6/36', roll: () => { const pair = [die(), die()]; return [pair[0] + pair[1] - 2, pair]; } },
    };
    let counts = [];
    let trials = 0;
    let faces = [];
    let history = [];
    let gap = 1;
    let pending = 0;
    let flash = 0;
    const current = () => experiments[params.experiment];

    function clear() {
        counts = current().outcomes.map(() => 0);
        trials = 0;
        faces = [];
        history = [];
        gap = 1;
        describe();
    }
    function run(times) {
        for (let i = 0; i < times; i++) {
            const [index, shown] = current().roll();
            counts[index]++;
            trials++;
            faces = shown;
            if (trials % gap === 0) history.push([trials, counts[current().watch] / trials]);
            if (history.length > 400) { history = history.filter((_, k) => k % 2); gap *= 2; }
        }
        flash = 1;
        describe();
    }
    function describe() {
        const { watch, theory, ratio, name } = current();
        readout('trials', String(trials));
        readout('event', name);
        readout('frequency', trials ? `${counts[watch]} / ${trials} = ${format((counts[watch] / trials) * 100, 1)}%` : '—');
        readout('theory', `${ratio} ≈ ${format(theory[watch] * 100, 1)}%`);
    }
    clear();
    run(10);

    function drawFace(ctx, value, x, y, size) {
        if (params.experiment === 'coin') {
            circle(ctx, x, y, size / 2, value ? '#C9D2E8' : colors.yellow, '#fff', 2);
            text(ctx, (value ? labels.tails : labels.heads), x, y, { color: '#10142A', size: size * 0.21, weight: 800 });
            return;
        }
        ctx.fillStyle = '#F4F6FF';
        ctx.beginPath();
        ctx.roundRect(x - size / 2, y - size / 2, size, size, size * 0.18);
        ctx.fill();
        const spots = { 1: [[0, 0]], 2: [[-1, -1], [1, 1]], 3: [[-1, -1], [0, 0], [1, 1]], 4: [[-1, -1], [1, -1], [-1, 1], [1, 1]], 5: [[-1, -1], [1, -1], [0, 0], [-1, 1], [1, 1]], 6: [[-1, -1], [1, -1], [-1, 0], [1, 0], [-1, 1], [1, 1]] }[value];
        spots.forEach(([sx, sy]) => circle(ctx, x + sx * size * 0.26, y + sy * size * 0.26, size * 0.085, '#1B2142'));
    }

    return {
        change(id) { if (id === 'experiment') clear(); },
        action(id) { if (id === 'clear') clear(); else run(id === 'one' ? 1 : 100); },
        step(dt) {
            flash = Math.max(0, flash - dt * 4);
            if (!params.auto) return;
            pending += dt * 25;
            const times = Math.floor(pending);
            pending -= times;
            if (times) run(times);
        },
        draw(ctx, width, height) {
            const { outcomes, theory, watch } = current();
            const size = Math.min(58, height * 0.15);
            faces.forEach((value, i) => drawFace(ctx, value, width / 2 + (i - (faces.length - 1) / 2) * size * 1.25, 14 + size / 2 + Math.sin(flash * Math.PI) * 4, size));
            const [left, right] = [46, width - 18];
            const top = size + 44;
            const bottom = top + (height - top) * 0.46;
            const step = (right - left) / outcomes.length;
            const peak = Math.max(...theory.map((p) => p * 1.35), ...counts.map((n) => (trials ? n / trials : 0)));
            line(ctx, [[left, bottom], [right, bottom]], colors.axis, 1.5);
            outcomes.forEach((name, i) => {
                const share = trials ? counts[i] / trials : 0;
                const x = left + step * (i + 0.5);
                const tall = (share / peak) * (bottom - top);
                ctx.fillStyle = i === watch ? colors.yellow : colors.blue;
                ctx.fillRect(x - step * 0.34, bottom - tall, step * 0.68, tall);
                const y = bottom - (theory[i] / peak) * (bottom - top);
                line(ctx, [[x - step * 0.44, y], [x + step * 0.44, y]], colors.red, 2.5);
                text(ctx, name, x, bottom + 13, { size: 12, color: colors.muted });
                if (trials && step > 30) text(ctx, String(counts[i]), x, bottom - tall - 9, { size: 11 });
            });
            text(ctx, `— ${labels.expected}`, right, top - 18, { align: 'right', size: 12, color: colors.red });

            const [low, floor, end] = [bottom + 44, height - 20, width - 116];
            const limit = theory[watch] * 2;
            const py = (share) => floor - Math.min(1, share / limit) * (floor - low);
            line(ctx, [[left, low - 6], [left, floor], [end, floor]], colors.axis, 1.5);
            text(ctx, `${format(theory[watch] * 100, 0)}%`, left - 5, py(theory[watch]), { align: 'right', size: 11, color: colors.muted });
            line(ctx, [[left, py(theory[watch])], [end, py(theory[watch])]], colors.red, 1.5, [6, 5]);
            if (history.length > 1) line(ctx, history.map(([n, share]) => [left + (n / trials) * (end - left), py(share)]), colors.yellow, 2);
        },
    };
}
