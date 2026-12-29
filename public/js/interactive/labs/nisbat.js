/** Nisbat: bo'yoqlarni aralashtirganda rang faqat nisbatga bog'liq. */
export default ({ params, labels, readout, info, format, text, circle, rect, beaker, colors }) => {
    let clock = 0; const gcd = (a, b) => (b ? gcd(b, a % b) : a); const mix = () => params.a / (params.a + params.b); const refresh = () => { const { a, b } = params; const g = gcd(a, b); readout('ratio', `${a} : ${b} = ${a / g} : ${b / g}`); readout('times', `${format(a / b)}`); readout('share', `${a}/${a + b} · ${b}/${a + b}`); info(`${a} : ${b}`, a % b === 0 || b % a === 0 ? labels.times : labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock = Math.min(8, clock + dt); },
        draw(ctx, w, h) {
            const { a, b } = params; const [k, tint] = [Math.max(0, Math.min(1, (clock - 0.6) / 2)), `hsl(${50 + (1 - mix()) * 165}, 78%, ${54 - Math.abs(mix() - 0.5) * 6}%)`]; const jar = (x, n, fill, name) => { const s = Math.min(w * 0.05, h * 0.06); for (let i = 0; i < n; i++) { const [c, r] = [i % 3, Math.floor(i / 3)]; const gone = i >= n * (1 - k); ctx.globalAlpha = gone ? 0.18 : 1; rect(ctx, x + (c - 1.5) * s * 1.2, h * 0.38 - (r + 1) * s * 1.35, s, s * 1.15, fill, { radius: 5 }); ctx.globalAlpha = 1; } text(ctx, `${n} ${name}`, x, h * 0.44, { size: Math.min(18, w * 0.04), weight: 800, color: fill }); }; jar(w * 0.17, a, '#FFD23F', labels.parts); jar(w * 0.83, b, '#3E7BFF', labels.parts); const [bx, bw, by, bh] = [w * 0.35, w * 0.3, h * 0.14, h * 0.46]; beaker(ctx, bx, by, bw, bh, k * Math.min(0.95, (a + b) / 20 + 0.08), tint); if (k > 0 && k < 1) [[w * 0.2, '#FFD23F'], [w * 0.8, '#3E7BFF']].forEach(([x, c], i) => { for (let j = 0; j < 5; j++) { const q = (clock * 1.5 + j / 5) % 1; circle(ctx, x + (w / 2 + (i ? 14 : -14) - x) * q, h * 0.16 - Math.sin(q * Math.PI) * h * 0.08 + q * h * 0.2, 5, c); } });
            const [x, y, long] = [w * 0.08, h * 0.71, w * 0.84]; const u = long / (a + b); for (let i = 0; i < a + b; i++) rect(ctx, x + i * u + 1, y, u - 2, 32, i < a ? '#FFD23F' : '#3E7BFF', { radius: 4 }); text(ctx, `${a} : ${b}`, w * 0.44, h * 0.9, { size: 28, weight: 800, color: colors.text });
        },
    };
};
