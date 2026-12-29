/** Elektrolitik dissotsilanish: qutbli suv molekulalari kristalldan ionlarni uzib oladi. */
export default ({ params, labels, set, readout, info, ball, molecule, line, text, rect, colors }) => {
    let clock = 0;
    const N = 20;
    const order = [0, 4, 15, 19, 1, 5, 14, 9, 3, 10, 16, 18, 2, 8, 6, 13, 17, 7, 11, 12];
    const refresh = () => {
        const freed = Math.round((params.progress / 100) * N);
        readout('ions', `${Math.round((freed * 100) / N)}%`);
        readout('particles', params.kind === 'nacl' ? 'Na⁺, Cl⁻' : 'H₃O⁺, Cl⁻');
        const stage = params.progress < 12 ? 0 : params.progress < 85 ? 1 : 2;
        info(labels.stages[stage], labels.notes[params.kind][stage]);
    };
    refresh();
    return {
        change(id) { if (id === 'kind') set('progress', 0); refresh(); },
        step(dt) { clock += dt; if (params.auto) { set('progress', params.progress >= 100 ? 0 : params.progress + dt * 9); refresh(); } },
        draw(ctx, w, h) {
            rect(ctx, 10, 12, w - 20, h - 76, 'rgba(70, 150, 255, .14)', { radius: 16 });
            const s = Math.min(w / 11, h / 9);
            const w3 = [['O', 0, 0], ['H', -0.95, 0.75], ['H', 0.95, 0.75]];
            for (let i = 0; i < 20; i++) molecule(ctx, 30 + ((i * 0.7549 + Math.sin(clock * 0.2 + i) * 0.02 + 1) % 1) * (w - 60), 34 + ((i * 0.5698) % 1) * (h - 124), s * 0.15, w3, { turn: clock * 0.3 + i, labels: false });
            const p = (params.progress / 100) * N;
            order.forEach((spot, k) => {
                const [row, c] = [Math.floor(spot / 5), spot % 5];
                const positive = (row + c) % 2 === 0;
                const out = Math.min(1, Math.max(0, p - k));
                const ease = out * out * (3 - 2 * out);
                const gas = params.kind === 'hcl';
                const [hx, hy] = gas ? [w / 2 + (Math.floor(spot / 2) % 5 - 2) * s * 1.9 + (spot % 2 ? s * 0.4 : -s * 0.4), h * 0.4 + (Math.floor(spot / 10) - 0.5) * s * 1.6] : [w / 2 + (c - 2) * s * 0.86, h * 0.44 + (row - 1.5) * s * 0.86];
                const angle = k * 2.4;
                const [gx, gy] = [w / 2 + Math.cos(angle) * w * (0.3 + (k % 3) * 0.06) + Math.sin(clock * 0.7 + k) * 8, h * 0.44 + Math.sin(angle) * h * (0.27 + (k % 2) * 0.05) + Math.cos(clock * 0.6 + k) * 6];
                const [x, y] = [hx + (gx - hx) * ease, hy + (gy - hy) * ease];
                const own = gas ? spot % 2 === 0 : positive;
                if (out > 0.02) for (let m = 0; m < 5; m++) { const turn = (m / 5) * 6.283 + clock * 0.4 + k; const d = s * (own ? 0.72 : 0.84); const [mx, my] = [x + Math.cos(turn) * d, y + Math.sin(turn) * d]; ctx.globalAlpha = Math.min(1, out * 3); molecule(ctx, mx, my, s * 0.13, w3, { turn: turn + (own ? -Math.PI / 2 : Math.PI / 2), labels: false }); ctx.globalAlpha = 1; }
                if (gas && out < 0.1 && spot % 2 === 0) line(ctx, [[x, y], [x + s * 0.8, y]], '#C9D3F5', 5);
                ball(ctx, x, y, s * (own ? (gas ? 0.24 : 0.3) : 0.42), own ? (gas ? '#F4F6FF' : '#C79BFF') : '#5FD38D', out > 0.4 || !gas ? (own ? (gas ? 'H⁺' : 'Na⁺') : 'Cl⁻') : own ? 'H' : 'Cl');
            });
            text(ctx, params.kind === 'nacl' ? 'NaCl → Na⁺ + Cl⁻' : 'HCl → H⁺ + Cl⁻', w / 2, h - 36, { size: 19, weight: 800, color: colors.yellow });
        },
    };
};
