/** Atom modeli: proton, neytron va elektronlar soni; element, zaryad, izotop. */
export default function atomModel({ params, labels, readout, colors, circle, text, ball }) {
    const NAMES = ['', 'H', 'He', 'Li', 'Be', 'B', 'C', 'N', 'O', 'F', 'Ne', 'Na', 'Mg', 'Al', 'Si', 'P', 'S', 'Cl', 'Ar', 'K', 'Ca'];
    const STABLE = [[], [0, 1], [1, 2], [3, 4], [5], [5, 6], [6, 7], [7, 8], [8, 9, 10], [10], [10, 11, 12], [12], [12, 13, 14], [14], [14, 15, 16], [16], [16, 17, 18, 20], [18, 20], [18, 20, 22], [20, 22], [20, 22, 23, 24, 26]];
    let clock = 0;
    const shells = () => { let rest = params.electrons; return [2, 8, 8, 2].map((max) => { const n = Math.min(max, rest); rest -= n; return n; }).filter(Boolean); };
    const sup = (n) => String(n).split('').map((d) => '⁰¹²³⁴⁵⁶⁷⁸⁹'[d]).join('');
    function describe() {
        const charge = params.protons - params.electrons;
        readout('element', `${NAMES[params.protons]} — ${labels.names[params.protons - 1]}`);
        readout('mass', String(params.protons + params.neutrons));
        readout('charge', charge === 0 ? labels.neutral : `${Math.abs(charge)}${charge > 0 ? '+' : '−'} (${charge > 0 ? labels.cation : labels.anion})`);
        readout('nucleus', STABLE[params.protons].includes(params.neutrons) ? labels.stable : labels.radioactive);
        readout('shells', shells().join(', ') || '0');
    }
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const [x, y] = [width / 2, height * 0.48];
            const reach = Math.min(width, height * 0.92) / 2 - 14;
            const count = params.protons + params.neutrons;
            const r = Math.min(9, (reach * 0.3) / Math.sqrt(count + 1));
            const stable = STABLE[params.protons].includes(params.neutrons);
            Array.from({ length: count }, (_, i) => i).reverse().forEach((i) => {
                const d = r * 1.25 * Math.sqrt(i);
                const angle = i * 2.39996;
                const shake = stable ? 0 : Math.sin(clock * 30 + i * 4) * 1.4;
                const proton = Math.floor(((i + 1) * params.protons) / count) > Math.floor((i * params.protons) / count);
                ball(ctx, x + Math.cos(angle) * d + shake, y + Math.sin(angle) * d, r, proton ? colors.red : '#8E99C7', proton ? '+' : '');
            });
            const inner = r * 1.25 * Math.sqrt(count) + 16;
            const rings = shells();
            const gap = (reach - inner) / Math.max(1, Math.max(rings.length, 3) - 1);
            rings.forEach((n, k) => {
                const radius = inner + gap * k;
                circle(ctx, x, y, radius, null, 'rgba(127, 227, 255, .35)', 1.5);
                for (let i = 0; i < n; i++) { const a = clock * (0.9 / (k + 1)) * (k % 2 ? -1 : 1) + (i / n) * Math.PI * 2; ball(ctx, x + Math.cos(a) * radius, y + Math.sin(a) * radius, 6.5, colors.cyan, '−'); }
            });
            const symbol = `${sup(count)}${NAMES[params.protons]}`;
            text(ctx, symbol, 16, 26, { align: 'left', size: 26, weight: 800 });
            [[colors.red, labels.proton], ['#8E99C7', labels.neutron], [colors.cyan, labels.electron]].forEach(([color, name], i) => { circle(ctx, 18, height - 62 + i * 19, 5, color); text(ctx, name, 30, height - 62 + i * 19, { align: 'left', size: 11.5, color: colors.muted }); });
        },
    };
}
