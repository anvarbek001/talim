/** Yorug'lik interferensiyasi va difraksiyasi: ikki tirqish va difraksion panjara. */
export default function interference({ params, labels, readout, format, colors, line, circle, text, rect }) {
    const shade = (nm) => (nm < 440 ? [(440 - nm) / 60, 0, 1] : nm < 490 ? [0, (nm - 440) / 50, 1] : nm < 510 ? [0, 1, (510 - nm) / 20] : nm < 580 ? [(nm - 510) / 70, 1, 0] : nm < 645 ? [1, (645 - nm) / 65, 0] : [1, 0, 0]).map((v) => Math.round(255 * v));
    let clock = 0;
    const slits = () => (params.mode === 'grating' ? 8 : params.mode === 'single' ? 1 : 2);
    const period = () => (params.mode === 'grating' ? 1e-3 / params.lines : params.gap * 1e-6);
    const spread = () => (params.wavelength * 1e-9 * params.screen) / period();
    const show = (m) => (m >= 0.1 ? `${format(m * 100, 1)} cm` : `${format(m * 1000, 2)} mm`);
    /* x — ekrandagi nuqta, polosa kengligi (spread) birligida */
    function light(x) { if (params.mode === 'single') { const b = Math.PI * x; return Math.abs(b) < 1e-6 ? 1 : (Math.sin(b) / b) ** 2; } const n = slits(); const p = Math.PI * x; const s = Math.sin(p); const many = Math.abs(s) < 1e-6 ? 1 : (Math.sin(n * p) / (n * s)) ** 2; return many; }
    function describe() { readout('fringe', params.mode === 'single' ? `${show(2 * spread())}` : show(spread())); readout('period', params.mode === 'grating' ? `${format(1000 / params.lines, 2)} ${labels.micro}` : `${params.gap} ${labels.micro}`); readout('rule', labels[params.mode]); }
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const rgb = shade(params.wavelength).join(', ');
            const wx = width * 0.2; const sx = width * 0.74;
            const mid = height * 0.44; const half = height * 0.36;
            const n = Math.min(5, slits());
            const gap = params.mode === 'grating' ? 15 : 20 + (params.gap / 200) * 40;
            const holes = Array.from({ length: n }, (_, i) => mid + (i - (n - 1) / 2) * gap);
            const lambda = 9 + ((params.wavelength - 380) / 370) * 9;
            for (let x = 14; x < wx; x += lambda) line(ctx, [[x + ((clock * 30) % lambda), mid - half], [x + ((clock * 30) % lambda), mid + half]], `rgba(${rgb}, .5)`, 2);
            ctx.save(); ctx.beginPath(); ctx.rect(wx, mid - half, sx - wx, half * 2); ctx.clip();
            holes.forEach((hy) => { for (let r = (clock * 30) % lambda; r < width; r += lambda) { ctx.beginPath(); ctx.arc(wx, hy, r, -Math.PI / 2, Math.PI / 2); ctx.strokeStyle = `rgba(${rgb}, ${0.42 / Math.sqrt(n)})`; ctx.lineWidth = 1.7; ctx.stroke(); } });
            ctx.restore();
            let from = mid - half; [...holes, null].forEach((hy) => { const to = hy === null ? mid + half : hy - 4; line(ctx, [[wx, from], [wx, to]], '#C6D0E6', 6); from = hy === null ? 0 : hy + 4; });
            const mm = Math.max(0.004, Math.min(0.6, spread() * 5));
            const steps = Math.floor(half * 2);
            for (let i = 0; i < steps; i += 2) { const x = ((i / steps - 0.5) * mm) / spread(); rect(ctx, sx, mid - half + i, 16, 2.4, `rgba(${rgb}, ${light(x)})`); }
            rect(ctx, sx, mid - half, 16, half * 2, null, { stroke: '#8E99C7', lineWidth: 1 });
            line(ctx, Array.from({ length: 221 }, (_, i) => [sx + 26 + light(((i / 220 - 0.5) * mm) / spread()) * width * 0.13, mid - half + (i / 220) * half * 2]), colors.yellow, 2);
            text(ctx, labels.screen, sx + 8, mid + half + 15, { size: 12, color: colors.muted }); text(ctx, labels.slits, wx, mid + half + 15, { size: 12, color: colors.muted });
            circle(ctx, 12, mid, 6, `rgb(${rgb})`);
        },
    };
}
