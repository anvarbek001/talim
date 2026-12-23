/** Kimyoviy bog'lanish: tashqi qobiq elektronlari yaqinlashganda qanday joylashadi. */
export default function chemicalBond({ params, labels, readout, format, set, colors, line, circle, text }) {
    const EN = { H: 2.2, Cl: 3.16, N: 3.04, O: 3.44, Na: 0.93 };
    const COLOR = { H: '#E8ECFF', Cl: '#5FD38D', N: '#6C8CFF', O: '#FF6B6B', Na: '#C79BFF' };
    const side = (degrees) => (degrees * Math.PI) / 180;
    /* atoms: [belgi, qobiq radiusi, bo'sh juftlar burchaklari]; bonds: [i, j, juftlar soni, j ga yo'nalish]. */
    const H = (symbol = 'H') => [symbol, 32, []];
    const molecules = {
        h2: { atoms: [H(), H()], bonds: [[0, 1, 1, 0]] },
        cl2: { atoms: [['Cl', 54, [90, 180, 270]], ['Cl', 54, [0, 90, 270]]], bonds: [[0, 1, 1, 0]] },
        n2: { atoms: [['N', 50, [180]], ['N', 50, [0]]], bonds: [[0, 1, 3, 0]] },
        hcl: { atoms: [H(), ['Cl', 54, [0, 90, 270]]], bonds: [[0, 1, 1, 0]] },
        h2o: { atoms: [['O', 50, [235, 305]], H(), H()], bonds: [[0, 1, 1, 38], [0, 2, 1, 142]] },
    };
    let clock = 0;
    let pause = 0;
    const free = Array.from({ length: 26 }, (_, i) => ({ x: Math.random(), y: Math.random(), a: i * 2.4 }));

    function describe() {
        const { substance } = params;
        if (substance === 'cu') { readout('type', labels.metallic); readout('difference', '0'); readout('pairs', labels.free); return; }
        if (substance === 'nacl') { readout('type', labels.ionic); readout('difference', format(EN.Cl - EN.Na)); readout('pairs', labels.transfer); return; }
        const { atoms, bonds } = molecules[substance];
        const difference = Math.abs(EN[atoms[0][0]] - EN[atoms[1][0]]);
        readout('type', difference ? labels.polar : labels.nonpolar);
        readout('difference', format(difference));
        readout('pairs', String(bonds.reduce((sum, bond) => sum + bond[2], 0)));
    }
    describe();

    const electron = (ctx, x, y, color) => circle(ctx, x, y, 5, color, 'rgba(10, 14, 34, .9)', 1.5);
    function nucleus(ctx, x, y, symbol, radius = 17) {
        circle(ctx, x, y, radius, COLOR[symbol] ?? colors.orange);
        text(ctx, symbol, x, y + 1, { color: '#10142A', size: 15, weight: 800 });
    }

    function covalent(ctx, t) {
        const { atoms, bonds } = molecules[params.substance];
        const centers = atoms.map(() => [0, 0]);
        bonds.forEach(([i, j, , angle]) => {
            const distance = (atoms[i][1] + atoms[j][1]) * 0.76 + (1 - t) * 90;
            centers[j] = [centers[i][0] + Math.cos(side(angle)) * distance, centers[i][1] + Math.sin(side(angle)) * distance];
        });
        const middle = [0, 1].map((k) => (Math.min(...centers.map((c) => c[k])) + Math.max(...centers.map((c) => c[k]))) / 2);
        centers.forEach((center) => { center[0] -= middle[0]; center[1] -= middle[1]; });
        atoms.forEach(([symbol, radius, lone], i) => {
            circle(ctx, ...centers[i], radius, 'rgba(122, 150, 255, .10)', COLOR[symbol], 1.5);
            nucleus(ctx, ...centers[i], symbol);
            lone.forEach((angle) => [-9, 9].forEach((shift) => electron(ctx, centers[i][0] + Math.cos(side(angle + shift)) * radius, centers[i][1] + Math.sin(side(angle + shift)) * radius, COLOR[symbol])));
        });
        bonds.forEach(([i, j, pairs, angle]) => {
            const [a, b] = [atoms[i], atoms[j]];
            const pull = (EN[b[0]] - EN[a[0]]) * 0.11;
            const direction = [Math.cos(side(angle)), Math.sin(side(angle))];
            const shared = Math.min(0.62, Math.max(0.38, a[1] / (a[1] + b[1]) + pull));
            for (let k = 0; k < pairs * 2; k++) {
                const own = k % 2 ? j : i;
                const sign = k % 2 ? -1 : 1;
                const spread = (Math.floor(k / 2) - (pairs - 1) / 2) * 17;
                const home = [centers[own][0] + direction[0] * sign * atoms[own][1] - direction[1] * spread, centers[own][1] + direction[1] * sign * atoms[own][1] + direction[0] * spread];
                const offset = sign * -5.5;
                const goal = [0, 1].map((axis) => centers[i][axis] + (centers[j][axis] - centers[i][axis]) * shared + direction[axis] * offset + (axis ? direction[0] : -direction[1]) * spread);
                electron(ctx, home[0] + (goal[0] - home[0]) * t, home[1] + (goal[1] - home[1]) * t, COLOR[atoms[own][0]]);
            }
        });
        if (t > 0.85 && EN[atoms[0][0]] !== EN[atoms[1][0]]) {
            atoms.forEach(([symbol, radius], i) => {
                const strongest = EN[symbol] === Math.max(...atoms.map((atom) => EN[atom[0]]));
                text(ctx, strongest ? 'δ−' : 'δ+', centers[i][0], centers[i][1] - radius - 13, { color: strongest ? colors.cyan : colors.red, size: 15 });
            });
        }
    }

    function ionic(ctx, t) {
        const distance = 108 + (1 - t) * 90;
        const [na, cl] = [[-distance / 2, 0], [distance / 2, 0]];
        const jump = Math.min(1, Math.max(0, (t - 0.35) / 0.4));
        circle(ctx, ...na, 54, jump < 1 ? 'rgba(199, 155, 255, .10)' : null, jump < 1 ? COLOR.Na : 'rgba(199, 155, 255, .25)', 1.5);
        circle(ctx, ...cl, 54, 'rgba(95, 211, 141, .12)', COLOR.Cl, 1.5);
        nucleus(ctx, ...na, 'Na');
        nucleus(ctx, ...cl, 'Cl');
        [0, 90, 270].forEach((angle) => [-9, 9].forEach((shift) => electron(ctx, cl[0] + Math.cos(side(angle + shift)) * 54, Math.sin(side(angle + shift)) * 54, COLOR.Cl)));
        electron(ctx, cl[0] + Math.cos(side(171)) * 54, Math.sin(side(171)) * 54, COLOR.Cl);
        const [from, to] = [na[0] + 54, cl[0] + Math.cos(side(189)) * 54];
        electron(ctx, from + (to - from) * jump, -Math.sin(jump * Math.PI) * 26 - 8 * jump, COLOR.Na);
        if (jump === 1) {
            text(ctx, 'Na⁺', na[0], -74, { color: colors.red, size: 18 });
            text(ctx, 'Cl⁻', cl[0], -74, { color: colors.cyan, size: 18 });
        }
    }

    return {
        change(id) {
            if (id === 'substance') { set('approach', 0); set('auto', true); pause = 0; }
            if (id === 'approach') set('auto', false);
            describe();
        },
        step(dt) {
            clock += dt;
            if (!params.auto || params.substance === 'cu') return;
            if (params.approach < 100) { pause += dt * 45; if (pause >= 1) { set('approach', params.approach + Math.floor(pause)); pause %= 1; } }
        },
        draw(ctx, width, height) {
            if (params.substance === 'cu') {
                const gap = Math.min(width / 6.5, height / 5.4);
                const left = width / 2 - gap * 2.5;
                const top = height / 2 - gap * 1.8;
                for (let row = 0; row < 4; row++) {
                    for (let column = 0; column < 6; column++) {
                        circle(ctx, left + column * gap, top + row * gap, gap * 0.29, colors.orange);
                        text(ctx, 'Cu²⁺', left + column * gap, top + row * gap, { color: '#10142A', size: Math.min(13, gap * 0.22) });
                    }
                }
                free.forEach((e, i) => {
                    const x = ((e.x + clock * 0.05 * Math.cos(e.a + Math.sin(clock * 0.7 + i))) % 1 + 1) % 1;
                    const y = ((e.y + clock * 0.05 * Math.sin(e.a + Math.cos(clock * 0.6 + i))) % 1 + 1) % 1;
                    circle(ctx, left - gap * 0.5 + x * gap * 6, top - gap * 0.5 + y * gap * 4, 4, colors.cyan);
                });
                if (width > 480) text(ctx, labels.ions, 16, height - 24, { align: 'left', size: 12, color: colors.cyan });
                return;
            }
            const scale = Math.min(width / 340, height / 300, 1.7);
            ctx.save();
            ctx.translate(width / 2, height / 2 - 8);
            ctx.scale(scale, scale);
            const t = params.approach / 100;
            (params.substance === 'nacl' ? ionic : covalent)(ctx, t * t * (3 - 2 * t));
            ctx.restore();
        },
    };
}
