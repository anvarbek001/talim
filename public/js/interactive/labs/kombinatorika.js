/** Kombinatorika: o'rin almashtirish, o'rinlashtirish, guruhlash — barcha variantlar. */
export default function combinatorics({ params, labels, readout, format, colors, circle, text }) {
    let at = 0; let list = [];
    const TINT = ['#FF6B6B', '#5AA9FF', '#FFD15C', '#5FD38D', '#B79CFF', '#FF9F55'];
    const fact = (n) => (n < 2 ? 1 : n * fact(n - 1)); const k = () => (params.kind === 'permutation' ? params.n : Math.min(params.k, params.n));
    function build() { const items = Array.from({ length: params.n }, (_, i) => i); const out = []; const go = (used, from) => { if (used.length === k()) { out.push([...used]); return; } for (let i = params.kind === 'combination' ? from : 0; i < params.n; i++) if (!used.includes(items[i])) go([...used, items[i]], i + 1); }; go([], 0); list = out; at = 0; const n = params.n; const m = k(); readout('count', format(list.length)); readout('formula', { permutation: `P = ${n}! = ${fact(n)}`, arrangement: `A = ${n}! / ${n - m}! = ${fact(n) / fact(n - m)}`, combination: `C = ${n}! / (${m}! · ${n - m}!) = ${fact(n) / fact(m) / fact(n - m)}` }[params.kind]); readout('order', params.kind === 'combination' ? labels.noOrder : labels.order); readout('example', labels.examples[params.kind]); }
    build();
    return {
        change: build, step(dt) { at = (at + dt * 1.5) % list.length; },
        draw(ctx, width, height) {
            const m = k(); const now = list[Math.floor(at)]; const big = Math.min(26, (width - 40) / (params.n * 2.4));
            for (let i = 0; i < params.n; i++) { ctx.globalAlpha = now.includes(i) ? 1 : 0.25; circle(ctx, width / 2 + (i - (params.n - 1) / 2) * big * 2.3, 34, big * 0.8, TINT[i]); text(ctx, 'ABCDEF'[i], width / 2 + (i - (params.n - 1) / 2) * big * 2.3, 34, { color: '#10142A', weight: 800, size: big * 0.8 }); ctx.globalAlpha = 1; }
            now.forEach((v, i) => { const x = width / 2 + (i - (m - 1) / 2) * big * 2.5; circle(ctx, x, 92, big, TINT[v], '#fff', 2.5); text(ctx, 'ABCDEF'[v], x, 92, { color: '#10142A', weight: 800, size: big }); }); text(ctx, `${Math.floor(at) + 1} / ${list.length}`, width - 16, 128, { align: 'right', size: 13, color: colors.muted });
            const [top, room] = [142, height - 204]; const total = list.length; let r = 15; let cols; let gapX; let gapY; do { r -= 0.4; gapX = m * r * 2.1 + r * 1.6; gapY = r * 2.7; cols = Math.floor((width - 24) / gapX); } while (r > 1.4 && Math.ceil(total / Math.max(cols, 1)) * gapY > room);
            const rowWidth = Math.min(cols, total) * gapX; list.forEach((one, i) => { const x = (width - rowWidth) / 2 + (i % cols) * gapX + gapX / 2; const y = top + Math.floor(i / cols) * gapY + r; if (i === Math.floor(at)) { ctx.beginPath(); ctx.roundRect(x - gapX / 2 + 1, y - gapY / 2, gapX - 2, gapY, 4); ctx.fillStyle = 'rgba(255, 255, 255, .3)'; ctx.fill(); } one.forEach((v, j) => circle(ctx, x + (j - (m - 1) / 2) * r * 2.1, y, r, TINT[v])); });
        },
    };
}
