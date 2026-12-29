/** Ionli bog'lanish: elektron o'tadi, ionlar tortishadi va kristall quriladi. */
const PAIRS = { nacl: ['Na', 'Cl', 1, 1, 1], mgo: ['Mg', 'O', 1, 1, 2], caf2: ['Ca', 'F', 1, 2, 2], na2o: ['Na', 'O', 2, 1, 1] };
const OUTER = { Na: 1, Mg: 2, Ca: 2, Cl: 7, F: 7, O: 6 };
const charge = (n, sign) => (n > 1 ? ['', '', '²'][n] : '') + sign;
export default ({ params, labels, readout, info, optionLabel, atoms, ball, circle, text, colors }) => {
    let [clock, t, stage] = [0, 0, -1];
    const refresh = () => {
        const [m, x, a, b, give] = PAIRS[params.pair];
        const now = t < 1.6 ? 0 : t < 4 ? 1 : t < 6 ? 2 : 3;
        if (now === stage) return;
        stage = now;
        readout('moved', String(give * a));
        readout('ions', `${m}${charge(give, '⁺')}, ${x}${charge((give * a) / b, '⁻')}`);
        info(`${optionLabel('pair')}: ${labels.stages[now][0]}`, labels.stages[now][1]);
    };
    refresh();
    return {
        change() { t = 0; stage = -1; refresh(); },
        action() { t = 0; stage = -1; refresh(); },
        step(dt) { clock += dt; t += dt; refresh(); },
        draw(ctx, w, h) {
            const [m, x, a, b, give] = PAIRS[params.pair];
            const take = (give * a) / b;
            const go = Math.min(1, Math.max(0, (t - 1.6) / 2));
            const near = Math.min(1, Math.max(0, (t - 4) / 1.4));
            const build = Math.min(1, Math.max(0, (t - 6) / 3));
            const r = Math.min(w, h) * 0.075;
            const y = (n, i) => h * 0.42 + (i - (n - 1) / 2) * r * 4.2;
            const [mx, xx] = [w * (0.28 + near * 0.11), w * (0.72 - near * 0.11)];
            if (build > 0) {
                const s = Math.min(w / 11, (h - 80) / 7);
                for (let i = 0; i < 48; i++) {
                    if (i / 48 > build * 1.05) break;
                    const [row, c] = [Math.floor(i / 8), i % 8];
                    const positive = params.pair === 'caf2' ? (row % 2 === 0 && (c + row / 2) % 2 === 0) : params.pair === 'na2o' ? !(row % 2 === 0 && (c + row / 2) % 2 === 0) : (row + c) % 2 === 0;
                    const symbol = positive ? m : x;
                    ball(ctx, w / 2 + (c - 3.5) * s + Math.sin(clock * 8 + i) * 0.8, h * 0.44 + (row - 2.5) * s, s * (positive ? 0.38 : 0.55), positive ? colors.orange : colors.green, `${symbol}${charge(positive ? give : take, positive ? '⁺' : '⁻')}`);
                }
                return;
            }
            for (let i = 0; i < a; i++) {
                const py = y(a, i);
                ball(ctx, mx, py, r * (1 - go * 0.2), atoms[m][0], go > 0.95 ? `${m}${charge(give, '⁺')}` : m);
                circle(ctx, mx, py, r * 1.8, null, `rgba(160, 180, 240, ${0.5 * (1 - go)})`, 1.5);
            }
            for (let i = 0; i < b; i++) {
                const py = y(b, i);
                ball(ctx, xx, py, r * (1 + go * 0.15), atoms[x][0], go > 0.95 ? `${x}${charge(take, '⁻')}` : x);
                circle(ctx, xx, py, r * 1.8, null, 'rgba(160, 180, 240, .5)', 1.5);
                for (let e = 0; e < OUTER[x]; e++) { const turn = (e / 8) * 6.283 + clock * 0.4; circle(ctx, xx + Math.cos(turn) * r * 1.8, py + Math.sin(turn) * r * 1.8, 5.5, colors.cyan); }
            }
            for (let e = 0; e < give * a; e++) {
                const [from, to] = [Math.floor(e / give), Math.floor(e / take)];
                const start = [mx + Math.cos(clock + (e % give) * 3.14) * r * 1.8, y(a, from) + Math.sin(clock + (e % give) * 3.14) * r * 1.8];
                const turn = ((OUTER[x] + (e % take)) / 8) * 6.283 + clock * 0.4;
                const goal = [xx + Math.cos(turn) * r * 1.8, y(b, to) + Math.sin(turn) * r * 1.8];
                const s = go * go * (3 - 2 * go);
                circle(ctx, start[0] + (goal[0] - start[0]) * s, start[1] + (goal[1] - start[1]) * s - Math.sin(s * Math.PI) * h * 0.14, 7, colors.yellow, '#FFFFFF', 1.5);
            }
            text(ctx, labels.stages[stage][0], w / 2, h - 34, { size: 15, weight: 700, color: colors.yellow });
        },
    };
};
