/** Kimyoviy tenglamani tenglashtirish: tarozida atomlar soni va massa solishtiriladi. */
export default function massConservation({ params, labels, readout, format, colors, line, circle, text }) {
    const MASS = { H: 1.008, C: 12.011, N: 14.007, O: 15.999, Fe: 55.845, Al: 26.982, Cl: 35.45 };
    const COLOR = { H: '#F2F4FA', C: '#7A849C', N: '#6C8CFF', O: '#FF5F6B', Fe: '#E08A4A', Al: '#B9C4DA', Cl: '#5FD38D' };
    const reactions = {
        water: { left: [['H₂', { H: 2 }], ['O₂', { O: 2 }]], right: [['H₂O', { O: 1, H: 2 }]] },
        ammonia: { left: [['N₂', { N: 2 }], ['H₂', { H: 2 }]], right: [['NH₃', { N: 1, H: 3 }]] },
        methane: { left: [['CH₄', { C: 1, H: 4 }], ['O₂', { O: 2 }]], right: [['CO₂', { C: 1, O: 2 }], ['H₂O', { O: 1, H: 2 }]] },
        iron: { left: [['Fe', { Fe: 1 }], ['O₂', { O: 2 }]], right: [['Fe₂O₃', { Fe: 2, O: 3 }]] },
        aluminium: { left: [['Al', { Al: 1 }], ['HCl', { Cl: 1, H: 1 }]], right: [['AlCl₃', { Al: 1, Cl: 3 }], ['H₂', { H: 2 }]] },
    };
    let tilt = 0;
    let state = null;

    function solve() {
        const { left, right } = reactions[params.reaction];
        const count = (side, offset) => {
            const atoms = {};
            side.forEach(([, content], i) => Object.entries(content).forEach(([symbol, n]) => { atoms[symbol] = (atoms[symbol] ?? 0) + n * params[`k${offset + i + 1}`]; }));
            return atoms;
        };
        const [a, b] = [count(left, 0), count(right, left.length)];
        const mass = (atoms) => Object.entries(atoms).reduce((sum, [symbol, n]) => sum + MASS[symbol] * n, 0);
        const list = (atoms) => Object.keys(a).map((symbol) => `${symbol}: ${atoms[symbol] ?? 0}`).join(', ');
        const used = [...left, ...right].map((_, i) => params[`k${i + 1}`]);
        const divisor = used.reduce(function gcd(x, y) { return y ? gcd(y, x % y) : x; });
        const balanced = Object.keys(a).every((symbol) => a[symbol] === b[symbol]);
        const write = (side, offset) => side.map(([formula], i) => (params[`k${offset + i + 1}`] > 1 ? params[`k${offset + i + 1}`] : '') + formula).join(' + ');
        state = { left, right, a, b, balanced, masses: [mass(a), mass(b)] };
        readout('equation', `${write(left, 0)} → ${write(right, left.length)}`);
        readout('left', list(a));
        readout('right', list(b));
        readout('mass', `${format(state.masses[0], 1)} / ${format(state.masses[1], 1)} ${labels.unit}`);
        readout('state', balanced ? (divisor > 1 ? labels.reduce : labels.balanced) : labels.wrong);
    }
    solve();

    function molecule(ctx, content, x, y, r) {
        const atoms = Object.entries(content).flatMap(([symbol, n]) => Array(n).fill(symbol));
        const size = (symbol) => r * (symbol === 'H' ? 0.72 : 1);
        if (atoms.length < 3) {
            atoms.forEach((symbol, i) => circle(ctx, x + (atoms.length === 1 ? 0 : (i ? 1 : -1) * r * 0.75), y, size(symbol), COLOR[symbol], 'rgba(10, 14, 34, .6)'));
            return;
        }
        const outer = atoms.slice(1);
        outer.forEach((symbol, i) => {
            const angle = outer.length === 2 ? (atoms[0] === 'C' ? i * Math.PI : Math.PI / 2 + (i ? 0.91 : -0.91)) : (i / outer.length) * Math.PI * 2 + Math.PI / 4;
            circle(ctx, x + Math.cos(angle) * r * 1.35, y + Math.sin(angle) * r * 1.35, size(symbol), COLOR[symbol], 'rgba(10, 14, 34, .6)');
        });
        circle(ctx, x, y, size(atoms[0]), COLOR[atoms[0]], 'rgba(10, 14, 34, .6)');
    }

    return {
        change: solve,
        step(dt) {
            const [a, b] = state.masses;
            tilt += (Math.max(-1, Math.min(1, ((b - a) / (a + b)) * 3)) * 0.16 - tilt) * Math.min(1, dt * 5);
        },
        draw(ctx, width, height) {
            const center = [width / 2, height * 0.26];
            const arm = width * 0.27;
            const base = height * 0.84;
            line(ctx, [center, [center[0], base]], colors.muted, 6);
            line(ctx, [[center[0] - 46, base], [center[0] + 46, base]], colors.muted, 8);
            const ends = [-1, 1].map((side) => [center[0] + side * Math.cos(tilt) * arm, center[1] + side * Math.sin(tilt) * arm]);
            line(ctx, ends, state.balanced ? colors.green : colors.text, 6);
            circle(ctx, ...center, 8, colors.yellow);
            [[state.left, 0], [state.right, state.left.length]].forEach(([side, offset], index) => {
                const [x, y] = ends[index];
                const pan = y + height * 0.44;
                const half = Math.min(arm * 0.84, 150);
                line(ctx, [[x - half, pan], [x, y], [x + half, pan]], colors.grid, 2);
                ctx.beginPath();
                ctx.ellipse(x, pan, half, 12, 0, 0, Math.PI);
                ctx.fillStyle = colors.blue;
                ctx.fill();
                const items = side.flatMap(([, content], i) => Array(params[`k${offset + i + 1}`]).fill(content));
                const columns = Math.max(2, Math.ceil(Math.sqrt(items.length * 1.1)));
                const cell = Math.min((half * 1.9) / columns, (height * 0.38) / Math.ceil(items.length / columns), 58);
                items.forEach((content, i) => {
                    const row = Math.floor(i / columns);
                    const inRow = Math.min(columns, items.length - row * columns);
                    molecule(ctx, content, x + ((i % columns) - (inRow - 1) / 2) * cell, pan - cell * (row + 0.55), cell * 0.19);
                });
                text(ctx, `${format(state.masses[index], 1)}`, x, pan + 28, { color: colors.muted, size: 13 });
            });
            text(ctx, state.balanced ? '=' : '≠', center[0], center[1] - 34, { size: 30, color: state.balanced ? colors.green : colors.red });
        },
    };
}
