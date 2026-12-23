/** Tebranish konturi: elektr va magnit maydon energiyasining almashinuvi. */
export default function oscillating({ params, labels, readout, format, colors, line, text, rect, axes, arrow }) {
    let t = 0;
    let trace = [];
    const L = () => params.inductance * 1e-3; const C = () => params.capacity * 1e-9;
    const period = () => 2 * Math.PI * Math.sqrt(L() * C());
    const wave = () => 3e8 * period();
    const Q = () => { const r = params.resistance; return r ? (r / (2 * L())) * period() : 0; };
    const describe = () => { const T = period(); readout('period', `${format(T * 1e6, 1)} ${labels.micro}`); readout('frequency', `${format(1 / T / 1000, 1)} ${labels.kilo}`); readout('wavelength', wave() > 1000 ? `${format(wave() / 1000, 1)} km` : `${format(wave(), 0)} m`); };
    describe();
    return {
        change() { t = 0; trace = []; describe(); }, action() { t = 0; trace = []; },
        step(dt) { t += dt * 0.42; trace.push([Math.exp(-Q() * t) * Math.cos(2 * Math.PI * t), Math.exp(-Q() * t) * Math.sin(2 * Math.PI * t)]); if (trace.length > 320) trace.shift(); },
        draw(ctx, width, height) {
            const [q, i] = trace[trace.length - 1] ?? [1, 0];
            const [l, r, top, bottom] = [width * 0.2, width * 0.72, 30, height * 0.48];
            const my = (top + bottom) / 2;
            line(ctx, [[l, my - 9], [l, top], [r, top], [r, my - 46]], '#D9824A', 3); line(ctx, [[l, my + 9], [l, bottom], [r, bottom], [r, my + 46]], '#D9824A', 3);
            rect(ctx, l - 30, my - 12, 60, 6, '#C6D0E6'); rect(ctx, l - 30, my + 6, 60, 6, '#C6D0E6');
            for (let k = 0; k < 5; k++) { const a = Math.abs(q); ctx.globalAlpha = a; text(ctx, q > 0 ? '+' : '−', l - 24 + k * 12, my - 22, { size: 14, color: q > 0 ? colors.red : colors.blue, weight: 800 }); text(ctx, q > 0 ? '−' : '+', l - 24 + k * 12, my + 23, { size: 14, color: q > 0 ? colors.blue : colors.red, weight: 800 }); ctx.globalAlpha = 1; }
            for (let k = 0; k < 6; k++) { ctx.beginPath(); ctx.arc(r, my - 38 + k * 15.5, 8.5, -Math.PI / 2, Math.PI / 2); ctx.strokeStyle = '#D9824A'; ctx.lineWidth = 3.5; ctx.stroke(); }
            [22, 34, 46].forEach((d) => { ctx.beginPath(); ctx.ellipse(r + 4, my, d, 40 + d * 0.5, 0, 0, Math.PI * 2); ctx.strokeStyle = `rgba(95, 211, 141, ${Math.abs(i) * 0.8})`; ctx.lineWidth = 2; ctx.stroke(); });
            if (Math.abs(i) > 0.08) arrow(ctx, (l + r) / 2 - Math.sign(i) * 24, top, (l + r) / 2 + Math.sign(i) * 24, top, colors.yellow, 4);
            text(ctx, 'C', l + 42, my, { size: 15 }); text(ctx, 'L', r + 22, my, { size: 15 });
            const e = [q * q, i * i];
            const bx = l + 56;
            [[e[0], colors.red, 'Wₑ'], [e[1], colors.green, 'Wₘ']].forEach(([value, color, name], k) => { const y = my - 14 + k * 28; rect(ctx, bx, y - 7, 56, 13, 'rgba(142, 153, 199, .15)', { radius: 4 }); rect(ctx, bx, y - 7, 56 * value, 13, color, { radius: 4 }); text(ctx, name, bx + 68, y, { size: 12, color }); });
            const area = [44, height * 0.62, width - 22, height - 66];
            const at = axes(ctx, area, { x: labels.time, y: 'q, i', maxX: 320, minY: -1.1, maxY: 1.1 });
            if (trace.length > 1) { line(ctx, trace.map(([a], k) => at(k, a)), colors.red, 2.5); line(ctx, trace.map(([, b], k) => at(k, b)), colors.green, 2.5); }
        },
    };
}
