/** Mitoz va meyoz: 4 xromosomali (2 juft) hujayra. Uzunlik birligi — ona hujayra radiusi. */
export default function cellDivision({ params, labels, readout, set, info, colors, circle }) {
    const MOTHER = '#FF7A8A';
    const FATHER = '#6CA8FF';
    /* Xromosoma: juft raqami (0 — uzun, 1 — kalta) va ota/onadan kelgani. */
    const chromosomes = [{ pair: 0, parent: 0 }, { pair: 0, parent: 1 }, { pair: 1, parent: 0 }, { pair: 1, parent: 1 }];
    const chromatids = chromosomes.flatMap((chromosome, index) => [0, 1].map((sister) => ({ ...chromosome, index, sister })));
    const SCATTER = [[-0.3, -0.22, 0.5], [0.28, 0.26, -0.7], [0.3, -0.26, 1.2], [-0.28, 0.3, 2.2]];
    const NEAR = 0.055;
    let clock = 0;
    let stored = 0;
    const smooth = (t) => { const x = Math.min(1, Math.max(0, t)); return x * x * (3 - 2 * x); };
    const ramp = (t, from, to) => smooth((t - from) / (to - from));

    const poles = { mitosis: 1.02, meiosis: 1.02 };
    /* Har bir kadr: [vaqt, xromatida => [x, y, burilish]]. Burilish 0 — vertikal. */
    const scatter = (c) => { const [x, y, a] = SCATTER[c.index]; const side = (c.sister ? 1 : -1) * NEAR; return [x + Math.cos(a) * side, y + Math.sin(a) * side, a]; };
    const settle = (c, cx, cy, k) => [cx + SCATTER[c.index][0] * k, cy + SCATTER[c.index][1] * k, SCATTER[c.index][2]];
    const lane = (index, gap) => (index - 1.5) * gap;
    const side = (value) => (value ? 1 : -1);
    /* I bo'linishda juftlar mustaqil taqsimlanadi: uzun juftning onadan kelgani chapga, kaltasiniki o'ngga. */
    const leaves = (c) => side(c.parent !== c.pair);
    const frames = {
        mitosis: [
            [0, scatter], [0.36, scatter],
            [0.5, (c) => [side(c.sister) * NEAR, lane(c.index, 0.4), 0]], [0.61, (c) => [side(c.sister) * NEAR, lane(c.index, 0.4), 0]],
            [0.79, (c) => [side(c.sister) * 0.6, lane(c.index, 0.3), 0]],
            [1, (c) => settle(c, side(c.sister) * poles.mitosis, 0, 0.75)],
        ],
        meiosis: [
            [0, scatter], [0.13, scatter],
            [0.23, (c) => [side(c.parent) * 0.11 + side(c.sister) * NEAR + side(c.pair) * 0.3, side(c.pair) * 0.22, 0]],
            [0.33, (c) => [leaves(c) * 0.13 + side(c.sister) * NEAR, side(c.pair) * 0.36, 0]], [0.38, (c) => [leaves(c) * 0.13 + side(c.sister) * NEAR, side(c.pair) * 0.36, 0]],
            [0.49, (c) => [leaves(c) * 0.62 + side(c.sister) * NEAR, side(c.pair) * 0.3, 0]],
            [0.62, (c) => [leaves(c) * 0.98 + side(c.sister) * NEAR, side(c.pair) * 0.26, 0]],
            [0.72, (c) => [leaves(c) * 0.98 + side(c.pair) * 0.27, side(c.sister) * NEAR, Math.PI / 2]], [0.76, (c) => [leaves(c) * 0.98 + side(c.pair) * 0.27, side(c.sister) * NEAR, Math.PI / 2]],
            [0.87, (c) => [leaves(c) * 0.98 + side(c.pair) * 0.22, side(c.sister) * 0.5, Math.PI / 2]],
            [1, (c) => [leaves(c) * 0.98 + side(c.pair) * 0.21, side(c.sister) * 0.82, Math.PI / 2]],
        ],
    };

    function place(chromatid, t) {
        const list = frames[params.kind];
        const next = Math.max(1, list.findIndex(([time]) => time >= t));
        const [[t0, from], [t1, to]] = [list[next - 1], list[next]];
        const k = smooth((t - t0) / (t1 - t0));
        const [a, b] = [from(chromatid), to(chromatid)];
        return a.map((value, i) => value + (b[i] - value) * k);
    }
    function cells(t) {
        if (params.kind === 'mitosis') {
            const split = ramp(t, 0.78, 0.97);
            return { list: [-1, 1].map((s) => [s * poles.mitosis * split, 0]), radius: 1 - 0.18 * split };
        }
        const [first, second] = [ramp(t, 0.47, 0.62), ramp(t, 0.86, 0.98)];
        return { list: [-1, 1].flatMap((x) => [-1, 1].map((y) => [x * 0.98 * first, y * 0.82 * second])), radius: 1 - 0.2 * first - 0.16 * second };
    }
    const phase = () => Math.min(labels[params.kind].length - 1, Math.floor((params.progress / 100) * labels[params.kind].length));
    function describe() {
        const t = params.progress / 100;
        const [name, explanation] = labels[params.kind][phase()];
        readout('phase', name);
        const mitosis = params.kind === 'mitosis';
        readout('cells', String(mitosis ? (t > 0.92 ? 2 : 1) : t > 0.95 ? 4 : t > 0.57 ? 2 : 1));
        readout('chromosomes', mitosis ? (t > 0.61 && t <= 0.92 ? '8 (4n)' : '4 (2n)') : t <= 0.57 ? '4 (2n)' : t > 0.76 && t <= 0.95 ? '4 (2n)' : '2 (n)');
        info(name, explanation);
    }
    describe();

    function rod(ctx, x, y, angle, length, thick, color, tip) {
        ctx.save();
        ctx.translate(x, y);
        ctx.rotate(angle);
        ctx.lineCap = 'round';
        ctx.lineWidth = thick;
        ctx.strokeStyle = color;
        ctx.beginPath();
        ctx.moveTo(0, -length);
        ctx.lineTo(0, length);
        ctx.stroke();
        if (tip) {
            ctx.strokeStyle = tip;
            ctx.beginPath();
            ctx.moveTo(0, length * 0.55);
            ctx.lineTo(0, length);
            ctx.stroke();
        }
        circle(ctx, 0, 0, thick * 0.42, '#10142A');
        ctx.restore();
    }

    return {
        change(id) { if (id === 'kind') { set('progress', 0); set('move', true); } if (id === 'progress') set('move', false); if (id === 'move' && params.move && params.progress >= 100) set('progress', 0); describe(); },
        step(dt) {
            clock += dt;
            if (!params.move) return;
            stored += dt * (params.kind === 'mitosis' ? 6 : 4.2);
            if (stored < 1) return;
            stored -= 1;
            if (params.progress >= 100) { set('move', false); return; }
            set('progress', params.progress + 1);
            describe();
        },
        draw(ctx, width, height) {
            const t = params.progress / 100;
            const mitosis = params.kind === 'mitosis';
            const unit = Math.min((width - 24) / 3.75, (height - 76) / (mitosis ? 2.1 : 3.1));
            ctx.save();
            ctx.translate(width / 2, (height - 46) / 2);
            const { list, radius } = cells(t);
            list.forEach(([x, y]) => circle(ctx, x * unit, y * unit, radius * unit + 3, colors.cyan));
            list.forEach(([x, y]) => circle(ctx, x * unit, y * unit, radius * unit, '#1D3358'));
            const last = 1 - ramp(t, 0.9, 1);
            const nucleus = Math.max(1 - ramp(t, mitosis ? 0.26 : 0.17, mitosis ? 0.36 : 0.24), 1 - last);
            if (nucleus > 0.01) {
                ctx.globalAlpha = nucleus;
                list.forEach(([x, y]) => circle(ctx, x * unit, y * unit, radius * unit * 0.62, 'rgba(183, 156, 255, .14)', colors.purple, 2));
                ctx.globalAlpha = 1;
            }
            const condensed = Math.min(ramp(t, mitosis ? 0.18 : 0.1, mitosis ? 0.34 : 0.2), mitosis ? last : 1);
            /* Bo'linish ipi: ajralish bosqichida xromosomalarni qutblarga bog'laydi. */
            const strands = mitosis ? [[0.4, 0.8, 'x']] : [[0.27, 0.5, 'x'], [0.65, 0.88, 'y']];
            const active = strands.find(([from, to]) => t > from && t < to);
            const placed = chromatids.map((c) => place(c, t));
            if (active) {
                placed.forEach(([x, y], i) => {
                    const c = chromatids[i];
                    const cell = !mitosis && active[2] === 'y' ? [leaves(c) * 0.98, 0] : [0, 0];
                    const toward = mitosis || active[2] === 'y' ? side(c.sister) : leaves(c);
                    const pole = active[2] === 'x' ? [toward * 0.88, 0] : [cell[0], toward * 0.7];
                    ctx.beginPath();
                    ctx.moveTo(x * unit, y * unit);
                    ctx.lineTo(pole[0] * unit, pole[1] * unit);
                    ctx.strokeStyle = 'rgba(255, 209, 92, .35)';
                    ctx.lineWidth = 1.2;
                    ctx.stroke();
                });
            }
            const doubled = ramp(t, 0.03, mitosis ? 0.15 : 0.1);
            chromatids.forEach((c, i) => {
                let [x, y, angle] = placed[i];
                if (c.sister && doubled < 1) { const twin = place({ ...c, sister: 0 }, t); x = twin[0] + (x - twin[0]) * doubled; y = twin[1] + (y - twin[1]) * doubled; }
                const long = (c.pair ? 0.13 : 0.2) * unit * (1 + (1 - condensed) * 0.25);
                const thick = unit * (0.022 + 0.058 * condensed);
                const color = c.parent ? FATHER : MOTHER;
                /* Krossingover: juftning ichki xromatidalari uchlarini almashadi. */
                const crossed = !mitosis && t > 0.21 && c.sister !== c.parent;
                const shake = (1 - condensed) * 0.02 * Math.sin(clock * 2 + i);
                rod(ctx, (x + shake) * unit, y * unit, angle, long, thick, color, crossed ? (c.parent ? MOTHER : FATHER) : null);
            });
            ctx.restore();
        },
    };
}
