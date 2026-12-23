/** Valentlik: "ilgaklar" soni teng bo'lganda formula tuziladi. */
export default function valence({ params, labels, readout, colors, line, text, ball, atoms: ATOMS }) {
    const FIRST = { H: 1, Na: 1, Ca: 2, Mg: 2, Al: 3, C: 4, P: 5, S: 6 };
    const SECOND = { O: 2, Cl: 1, H: 1 };
    const ROMAN = ['', 'I', 'II', 'III', 'IV', 'V', 'VI'];
    const sub = (n) => (n > 1 ? String.fromCharCode(8320 + n) : '');
    const gcd = (a, b) => (b ? gcd(b, a % b) : a);
    let clock = 0;
    let pull = 0;
    const solve = () => {
        const [a, b] = [FIRST[params.first], SECOND[params.second]];
        const lcm = (a * b) / gcd(a, b);
        return { a, b, lcm, x: lcm / a, y: lcm / b, valid: params.first !== params.second };
    };
    function describe() {
        const { a, b, lcm, x, y, valid } = solve();
        readout('valences', `${params.first} — ${ROMAN[a]}, ${params.second} — ${ROMAN[b]}`);
        readout('lcm', String(lcm));
        readout('indices', `${lcm} : ${a} = ${x}; ${lcm} : ${b} = ${y}`);
        const hydrogenLast = params.second === 'H' && params.first !== 'H';
        readout('formula', valid ? `${params.first}${sub(x)}${params.second}${sub(y)}${hydrogenLast && ['P', 'S'].includes(params.first) ? ` (${labels.rare})` : ''}` : 'H₂');
    }
    describe();
    return {
        change() { pull = 0; describe(); },
        step(dt) { clock += dt; pull = Math.min(1, pull + dt * 0.6); },
        draw(ctx, width, height) {
            const { a, b, lcm, x, y } = solve();
            const ease = pull * pull * (3 - 2 * pull);
            const [left, right] = [width * (0.12 + ease * 0.14), width * (0.88 - ease * 0.14)];
            const [top, bottom] = [54, height - 76];
            const r = Math.min(30, (bottom - top) / (Math.max(x, y) * 2.5));
            const place = (n, i) => top + ((bottom - top) * (i + 0.5)) / n;
            for (let k = 0; k < lcm; k++) {
                const [i, j] = [Math.floor(k / a), Math.floor(k / b)];
                const [y1, y2] = [place(x, i) + ((k % a) - (a - 1) / 2) * Math.min(11, (r * 1.7) / a), place(y, j) + ((k % b) - (b - 1) / 2) * Math.min(12, r)];
                const mid = width / 2;
                const gap = (1 - ease) * (mid - left - r) * 0.7;
                const at = (t) => [left + (right - left) * t, y1 + (y2 - y1) * t];
                const cut = gap / (right - left);
                line(ctx, [at(0), at(0.5 - cut)], ATOMS[params.first][0], 3.5);
                line(ctx, [at(0.5 + cut), at(1)], ATOMS[params.second][0], 3.5);
            }
            for (let i = 0; i < x; i++) ball(ctx, left, place(x, i), r, ATOMS[params.first][0], params.first);
            for (let i = 0; i < y; i++) ball(ctx, right, place(y, i), r, ATOMS[params.second][0], params.second);
            text(ctx, `${params.first} (${ROMAN[a]})`, left, 26, { size: 16 });
            text(ctx, `${params.second} (${ROMAN[b]})`, right, 26, { size: 16 });
            const formula = params.first === params.second ? 'H₂' : `${params.first}${sub(x)}${params.second}${sub(y)}`;
            text(ctx, formula, width / 2, height - 34 + Math.sin(clock * 2) * 1.5, { size: 28, weight: 800, color: ease > 0.95 ? colors.green : colors.muted });
        },
    };
}
