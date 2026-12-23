/** Trigonometrik tenglama: birlik aylana va grafikdagi yechimlar. */
export default function trigEquation({ params, labels, readout, format, colors, line, circle, text }) {
    const PI = Math.PI; let t = 0;
    const F = { sin: Math.sin, cos: Math.cos, tan: Math.tan };
    const a = () => (params.kind === 'tan' ? params.value * 2 : params.value);
    const roots = () => { const v = a(); if (params.kind === 'sin') { const r = Math.asin(v); return Math.abs(v) === 1 ? [r] : [r, PI - r]; } if (params.kind === 'cos') { const r = Math.acos(v); return Math.abs(v) === 1 ? [r] : [r, -r]; } return [Math.atan(v)]; };
    const show = (r) => { const k = (r / PI) * 12; const n = Math.round(k); if (Math.abs(k - n) > 0.02) return `${format(r)}`; if (!n) return '0'; const g = [6, 4, 3, 2, 1].find((d) => n % d === 0 && 12 % d === 0) ?? 1; const [p, q] = [n / g, 12 / g]; const m = Math.abs(p); return `${p < 0 ? '−' : ''}${m === 1 ? '' : m}π${q === 1 ? '' : `/${q}`}`; };
    function describe() { const v = a(); const list = roots(); readout('equation', `${{ sin: 'sin x', cos: 'cos x', tan: 'tg x' }[params.kind]} = ${format(v)}`); readout('formula', { sin: 'x = (−1)ⁿ arcsin a + πn', cos: 'x = ±arccos a + 2πn', tan: 'x = arctg a + πn' }[params.kind]); readout('roots', list.map(show).join('; ')); readout('degrees', list.map((r) => `${format((r / PI) * 180, 0)}°`).join('; ')); }
    describe();
    return {
        change: describe, step(dt) { t += dt * 0.8; },
        draw(ctx, width, height) {
            const v = a(); const wide = width > 560; const R = wide ? Math.min(width * 0.17, height * 0.32) : Math.min(width * 0.25, height * 0.2); const [cx, cy] = wide ? [width * 0.22, height * 0.45] : [width / 2, R + 24];
            line(ctx, [[cx - R - 14, cy], [cx + R + 14, cy]], colors.axis, 1.5); line(ctx, [[cx, cy - R - 14], [cx, cy + R + 14]], colors.axis, 1.5); circle(ctx, cx, cy, R, null, colors.blue, 2.5);
            if (params.kind === 'sin') line(ctx, [[cx - R - 14, cy - v * R], [cx + R + 14, cy - v * R]], colors.yellow, 2, [6, 5]); else if (params.kind === 'cos') line(ctx, [[cx + v * R, cy - R - 14], [cx + v * R, cy + R + 14]], colors.yellow, 2, [6, 5]); else { line(ctx, [[cx + R, cy - R * 1.2], [cx + R, cy + R * 1.2]], colors.axis, 1.5); const s = Math.max(-1.2, Math.min(1.2, v)); line(ctx, [[cx - Math.cos(roots()[0]) * R, cy + Math.sin(roots()[0]) * R], Math.abs(v) <= 1.2 ? [cx + R, cy - s * R] : [cx + Math.cos(roots()[0]) * R * 1.2, cy - Math.sin(roots()[0]) * R * 1.2]], colors.yellow, 2, [6, 5]); }
            const all = params.kind === 'tan' ? [roots()[0], roots()[0] + PI] : roots(); all.forEach((r) => { const p = [cx + Math.cos(r) * R, cy - Math.sin(r) * R]; line(ctx, [[cx, cy], p], colors.green, 2.5); circle(ctx, ...p, 7, colors.green, '#fff', 2); });
            const [l, r, mid, amp] = wide ? [width * 0.46, width - 16, height * 0.45, height * 0.28] : [16, width - 16, height * 0.71, height * 0.13]; const px = (x) => l + ((x + 2 * PI) / (4 * PI)) * (r - l); const k = params.kind === 'tan' ? amp / 3 : amp;
            line(ctx, [[l, mid], [r, mid]], colors.axis, 1.5); line(ctx, [[px(0), mid - amp - 10], [px(0), mid + amp + 10]], colors.axis, 1.5); [-2, -1, 1, 2].forEach((n) => text(ctx, `${n === 1 ? '' : n === -1 ? '−' : n}π`.replace('-', '−'), Math.min(r - 8, Math.max(l + 10, px(n * PI))), mid + 14, { size: 11, color: colors.muted }));
            let run = []; for (let x = -2 * PI; x <= 2 * PI; x += 0.03) { const y = F[params.kind](x); if (Math.abs(y * k) <= amp + 4) run.push([px(x), mid - y * k]); else { if (run.length > 1) line(ctx, run, colors.cyan, 2.5); run = []; } } if (run.length > 1) line(ctx, run, colors.cyan, 2.5); line(ctx, [[l, mid - v * k], [r, mid - v * k]], colors.yellow, 2, [6, 5]);
            const period = params.kind === 'tan' ? PI : 2 * PI; roots().forEach((q) => { for (let n = -3; n <= 3; n++) { const x = q + n * period; if (Math.abs(x) <= 2 * PI + 0.01) circle(ctx, px(x), mid - v * k, 5 + Math.sin(t * 4) * 0.8, colors.green, '#fff', 1.5); } }); text(ctx, labels.roots, wide ? l : 14, height - 28, { align: 'left', size: 12, color: colors.green });
        },
    };
}
