/** Taqsimot qonuni: a · (b + c) to'g'ri to'rtburchagi a·b va a·c bo'laklarga ajraladi. */
export default ({ params, labels, readout, info, text, line, rect, colors }) => {
    let [clock, open] = [0, 0]; const refresh = () => { const { a, b, c } = params; readout('left', `${a} · (${b} + ${c}) = ${a * (b + c)}`); readout('right', `${a * b} + ${a * c} = ${a * (b + c)}`); info('a · (b + c) = a · b + a · c', labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; open += ((clock % 6 > 2.5 ? 1 : 0) - open) * Math.min(1, dt * 3); },
        draw(ctx, w, h) {
            const { a, b, c } = params; const u = Math.min((w * 0.74) / (b + c), (h * 0.5) / a, 52); const gap = open * w * 0.07; const [x, y] = [w / 2 - ((b + c) * u + gap) / 2, h * 0.4 - (a * u) / 2]; const part = (n, px, tint, value) => { rect(ctx, px, y, n * u, a * u, tint, { radius: 4 }); for (let i = 1; i < n; i++) line(ctx, [[px + i * u, y], [px + i * u, y + a * u]], 'rgba(16, 20, 42, .3)', 1); for (let i = 1; i < a; i++) line(ctx, [[px, y + i * u], [px + n * u, y + i * u]], 'rgba(16, 20, 42, .3)', 1); text(ctx, n, px + (n * u) / 2, y - 18, { size: 20, weight: 800, color: tint }); if (open > 0.4) text(ctx, value, px + (n * u) / 2, y + (a * u) / 2, { size: Math.min(24, u * Math.min(n, a) * 0.6 + 7), weight: 800, color: '#10142A' }); };
            part(b, x, colors.blue, a * b); part(c, x + b * u + gap, colors.orange, a * c); if (open > 0.4) text(ctx, '+', x + b * u + gap / 2, y + (a * u) / 2, { size: 26, weight: 800 }); text(ctx, a, x - 22, y + (a * u) / 2, { size: 22, weight: 800, color: colors.green }); text(ctx, open > 0.5 ? `${a} · ${b} + ${a} · ${c} = ${a * (b + c)}` : `${a} · (${b} + ${c}) = ${a * (b + c)}`, w * 0.45, h - 44, { size: Math.min(25, w * 0.055), weight: 800, color: colors.yellow });
        },
    };
};
