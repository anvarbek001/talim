/** Kvant sonlar: n — pog'ona, l — orbital shakli, m — yo'nalishi, s — spin. */
export default ({ params, labels, set, readout, info, circle, line, text, arrow, colors }) => {
    let clock = 0;
    const LETTERS = ['s', 'p', 'd', 'f'];
    const refresh = () => {
        if (params.l > params.n - 1) set('l', params.n - 1);
        if (Math.abs(params.m) > params.l) set('m', Math.sign(params.m) * params.l);
        readout('orbital', `${params.n}${LETTERS[params.l]}`);
        readout('count', String(2 * params.l + 1));
        readout('room', String(2 * params.n ** 2));
        info(`n = ${params.n}, l = ${params.l}, m = ${String(params.m).replace('-', '−')}, s = ${params.spin === 'up' ? '+½' : '−½'}`, `${labels.shapes[params.l]} ${labels.rule}`);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const [x, y] = [w * 0.4, h * 0.46];
            const r = Math.min(w * 0.3, h * 0.38) * (0.55 + params.n * 0.1125);
            const turn = params.l === 1 ? (params.m * Math.PI) / 2.9 : params.l > 1 ? (params.m * Math.PI) / (2 * params.l + 1) / 1.4 : 0;
            line(ctx, [[x - r * 1.15, y], [x + r * 1.15, y]], 'rgba(160, 180, 240, .3)', 1.2);
            line(ctx, [[x, y - r * 1.15], [x, y + r * 1.15]], 'rgba(160, 180, 240, .3)', 1.2);
            const petals = params.l === 0 ? 0 : params.l * 2;
            if (!petals) { for (let k = params.n; k > 0; k--) { circle(ctx, x, y, (r * k) / params.n, `rgba(90, 169, 255, ${0.2 + (0.5 * (params.n - k + 1)) / params.n})`, k > 1 ? 'rgba(16, 20, 42, .8)' : null, 5); } } else for (let k = 0; k < petals; k++) {
                const a = turn + (k / petals) * 6.283 + Math.PI / 2;
                const shade = ctx.createRadialGradient(x + Math.cos(a) * r * 0.55, y + Math.sin(a) * r * 0.55, 4, x + Math.cos(a) * r * 0.55, y + Math.sin(a) * r * 0.55, r * 0.55);
                shade.addColorStop(0, k % 2 ? '#FF8A6B' : '#7FC4FF');
                shade.addColorStop(1, k % 2 ? 'rgba(255, 90, 60, .25)' : 'rgba(70, 130, 255, .25)');
                ctx.beginPath(); ctx.ellipse(x + Math.cos(a) * r * 0.54, y + Math.sin(a) * r * 0.54, r * 0.5, r * (0.34 - params.l * 0.055), a, 0, 7); ctx.fillStyle = shade; ctx.fill();
            }
            for (let i = 0; i < 70; i++) { const a = petals ? turn + (Math.floor(i % petals) / petals) * 6.283 + Math.PI / 2 + Math.sin(i * 9.1 + Math.floor(clock * 5 + i)) * 0.24 : (i * 2.4 + Math.floor(clock * 5 + i) * 1.7); const d = r * (0.15 + 0.8 * Math.abs(Math.sin(i * 5.3 + Math.floor(clock * 5 + i) * 2.1))); circle(ctx, x + Math.cos(a) * d, y + Math.sin(a) * d, 1.8, 'rgba(255, 255, 255, .75)'); }
            circle(ctx, x, y, 6, colors.red);
            const sx = w * 0.83;
            const up = params.spin === 'up';
            circle(ctx, sx, h * 0.34, 24, colors.cyan);
            arrow(ctx, sx, h * 0.34 + (up ? 48 : -48), sx, h * 0.34 + (up ? -52 : 52), colors.yellow, 5);
            ctx.beginPath(); ctx.ellipse(sx, h * 0.34, 38, 12, 0, clock * 3 * (up ? 1 : -1), clock * 3 * (up ? 1 : -1) + 4.4); ctx.strokeStyle = '#FFFFFF'; ctx.lineWidth = 2.5; ctx.stroke();
            text(ctx, up ? 's = +½' : 's = −½', sx, h * 0.34 + 78, { size: 16, weight: 800 });
            text(ctx, `${params.n}${LETTERS[params.l]}`, sx, h * 0.72, { size: 42, weight: 800, color: colors.yellow });
        },
    };
};
