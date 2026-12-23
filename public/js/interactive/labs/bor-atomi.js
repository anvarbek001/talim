/** Vodorod atomi (Bor modeli): energiya sathlari va spektr chiziqlari. */
export default function bohr({ params, labels, readout, format, colors, line, circle, text, rect }) {
    let angle = 0;
    let level = params.from;
    let k = 1;
    const energy = (n) => -13.606 / (n * n);
    const jump = () => ({ from: params.from, to: Math.max(1, Math.min(6, params.to)) });
    const wave = () => { const { from, to } = jump(); return from === to ? null : 1239.84 / Math.abs(energy(from) - energy(to)); };
    const color = (nm) => { if (!nm || nm < 380) return '#B79CFF'; if (nm > 750) return '#C2504A'; const c = nm < 440 ? [(440 - nm) / 60, 0, 1] : nm < 490 ? [0, (nm - 440) / 50, 1] : nm < 580 ? [Math.max(0, (nm - 510) / 70), 1, 0] : nm < 645 ? [1, (645 - nm) / 65, 0] : [1, 0, 0]; return `rgb(${c.map((v) => Math.round(255 * v)).join(', ')})`; };
    function describe() { const { from, to } = jump(); const nm = wave(); readout('energies', `${format(energy(from))} → ${format(energy(to))} ${labels.ev}`); readout('action', from > to ? labels.emits : from < to ? labels.absorbs : labels.stays); readout('photon', nm ? `${format(1239.84 / nm)} ${labels.ev}` : '—'); readout('wavelength', nm ? `${format(nm, 0)} nm (${nm < 380 ? labels.uv : nm > 750 ? labels.ir : labels.seen})` : '—'); readout('series', from === to ? '—' : labels.series[Math.min(from, to) - 1] ?? '—'); }
    describe();
    return {
        change() { k = 0; level = params.from; describe(); },
        action() { k = 0; level = params.from; },
        step(dt) { k = Math.min(1, k + dt * 0.45); const { from, to } = jump(); const m = Math.min(1, Math.max(0, (k - 0.3) / 0.25)); level = from + (to - from) * m; angle += dt * (3.2 / level); },
        draw(ctx, width, height) {
            const { from, to } = jump();
            const [cx, cy] = [width * 0.36, height * 0.4];
            const unit = Math.min(width * 0.33, height * 0.37) / 6;
            const rad = (n) => 12 + (n - 1) * unit * 1.02 + unit * 0.5;
            for (let n = 1; n <= 6; n++) circle(ctx, cx, cy, rad(n), null, n === from || n === to ? 'rgba(255, 209, 92, .7)' : 'rgba(127, 227, 255, .25)', 1.5);
            circle(ctx, cx, cy, 9, colors.red); text(ctx, '+', cx, cy, { size: 13, weight: 800 });
            const nm = wave();
            if (nm) {
                const out = from > to; const p = out ? (k - 0.45) / 0.55 : 1 - k / 0.35;
                if (p > 0 && p < 1) { const [x0, y0] = [cx + rad(level) * 0.7, cy - rad(level) * 0.3]; const x = x0 + p * width * 0.5; const y = y0 - p * height * 0.2; line(ctx, Array.from({ length: 27 }, (_, i) => [x + i * 1.6, y - i * 0.6 + Math.sin(i * 1.1 - k * 60) * 5]), color(nm), 2.5); }
            }
            circle(ctx, cx + Math.cos(angle) * rad(level), cy + Math.sin(angle) * rad(level), 7, colors.cyan, '#fff', 1.5);
            // Energiya sathlari
            const [lx, lw, low, high] = [width * 0.76, width * 0.19, height * 0.7, height * 0.07];
            const ey = (n) => low - (1 - 1 / (n * n)) ** 1.6 * (low - high);
            for (let n = 1; n <= 6; n++) { line(ctx, [[lx, ey(n)], [lx + lw, ey(n)]], n === from || n === to ? colors.yellow : colors.axis, 2); if (n < 5) text(ctx, `n=${n}`, lx - 5, ey(n), { size: 11, align: 'right', color: colors.muted }); }
            if (nm) { const a = lx + lw / 2; line(ctx, [[a, ey(from)], [a, ey(to)]], color(nm), 3); const d = ey(to) > ey(from) ? 1 : -1; line(ctx, [[a - 5, ey(to) - 8 * d], [a, ey(to)], [a + 5, ey(to) - 8 * d]], color(nm), 3); }
            const [left, w, y] = [20, width - 40, height - 82];
            rect(ctx, left, y, w, 18, '#05070F', { radius: 3 });
            const at = (v) => left + ((v - 380) / 320) * w;
            [656.3, 486.1, 434, 410.2].forEach((v) => rect(ctx, at(v) - 1.5, y, 3, 18, color(v)));
            if (nm && nm > 380 && nm < 700) circle(ctx, at(nm), y + 9, 11, null, '#fff', 2);
            text(ctx, labels.balmer, left, y + 32, { align: 'left', size: 11, color: colors.muted });
        },
    };
}
