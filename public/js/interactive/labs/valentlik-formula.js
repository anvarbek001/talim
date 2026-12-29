/** Valentlikka ko'ra formula: eng kichik umumiy karrali topiladi, ilgaklar juft-juft ulanadi. */
const V = { H: 1, Na: 1, K: 1, Mg: 2, Ca: 2, Zn: 2, Al: 3, C: 4, P: 5, S: 6, O: 2, Cl: 1, N: 3 };
export default ({ params, labels, readout, info, formula, atoms, ball, line, circle, text, colors }) => {
    let t = 0;
    const gcd = (a, b) => (b ? gcd(b, a % b) : a);
    const now = () => { const [a, b] = [V[params.first], V[params.second]]; const all = (a * b) / gcd(a, b); return { a, b, all, n: all / a, m: all / b }; };
    const written = () => { const { n, m } = now(); return formula(`${params.first}${n > 1 ? n : ''}${params.second}${m > 1 ? m : ''}`); };
    const refresh = () => {
        const { a, b, all, n, m } = now();
        t = 0;
        readout('valences', `${params.first} (${labels.roman[a - 1]}), ${params.second} (${labels.roman[b - 1]})`);
        readout('common', String(all));
        readout('index', `${all} : ${a} = ${n},  ${all} : ${b} = ${m}`);
        readout('formula', written());
        info(written(), labels.note);
    };
    refresh();
    return {
        change: refresh,
        action: refresh,
        step(dt) { t += dt; },
        draw(ctx, w, h) {
            const { a, b, all, n, m } = now();
            const close = Math.min(1, Math.max(0, (t - 1.2) / 1.6));
            const ease = close * close * (3 - 2 * close);
            const r = Math.min(34, (w - 60) / Math.max(n, m) / 2.7, h * 0.09);
            const [y1, y2] = [h * 0.24 - (1 - ease) * 10, h * 0.62 + (1 - ease) * 26];
            const place = (count, i) => w / 2 + (i - (count - 1) / 2) * Math.min(r * 3.6, (w - 40) / count);
            for (let k = 0; k < all; k++) {
                const [i, j] = [Math.floor(k / a), Math.floor(k / b)];
                const top = [place(n, i) + ((k % a) - (a - 1) / 2) * r * 0.42, y1 + r * 0.8];
                const low = [place(m, j) + ((k % b) - (b - 1) / 2) * r * 0.42, y2 - r * 0.8];
                const middle = [(top[0] + low[0]) / 2, (y1 + y2) / 2];
                const reach = 0.42 + ease * 0.58;
                const [p, q] = [[top[0] + (middle[0] - top[0]) * reach, top[1] + (middle[1] - top[1]) * reach], [low[0] + (middle[0] - low[0]) * reach, low[1] + (middle[1] - low[1]) * reach]];
                line(ctx, [top, p], colors.cyan, 4);
                line(ctx, [low, q], colors.yellow, 4);
                circle(ctx, ...p, 4, colors.cyan);
                circle(ctx, ...q, 4, ease > 0.98 ? colors.green : colors.yellow);
            }
            for (let i = 0; i < n; i++) ball(ctx, place(n, i), y1, r, atoms[params.first][0], params.first);
            for (let i = 0; i < m; i++) ball(ctx, place(m, i), y2, r, atoms[params.second][0], params.second);
            ctx.globalAlpha = Math.min(1, Math.max(0, t - 2.6));
            text(ctx, written(), w / 2, h - 46, { size: 32, weight: 800, color: colors.green });
            ctx.globalAlpha = 1;
        },
    };
};
