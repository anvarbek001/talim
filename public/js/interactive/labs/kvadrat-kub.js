/** Sonning kvadrati va kubi: n × n katak va n × n × n birlik kubchalar. */
export default ({ params, labels, readout, info, text, rect, shape, space, colors }) => {
    let clock = 0; const { n: start } = params; let was = start; const refresh = () => { const n = params.n; readout('square', `${n}² = ${n * n}`); readout('cube', `${n}³ = ${n ** 3}`); readout('sum', `${n} · ${n} · ${n}`); info(params.power === 'square' ? `${n}² = ${n} · ${n}` : `${n}³ = ${n} · ${n} · ${n}`, labels.notes[params.power]); }; refresh();
    return {
        change() { if (was !== params.n) was = params.n; clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 9) clock = 0; },
        draw(ctx, w, h) {
            const n = params.n; if (params.power === 'square') { const u = Math.min((w * 0.7) / n, (h * 0.62) / n, 60); const [x, y] = [w / 2 - (n * u) / 2, h * 0.4 - (n * u) / 2]; const count = Math.min(n * n, Math.floor(clock * Math.max(6, (n * n) / 3))); for (let i = 0; i < n * n; i++) rect(ctx, x + (i % n) * u + 1.5, y + Math.floor(i / n) * u + 1.5, u - 3, u - 3, i < count ? `hsl(${205 + Math.floor(i / n) * 9}, 85%, 64%)` : 'rgba(142, 153, 199, .15)', { radius: 4 }); text(ctx, `${n} · ${n} = ${count}`, w * 0.42, h - 40, { size: 28, weight: 800, color: colors.yellow }); return; }
            const m = Math.min(n, 7); const u = Math.min(w / (m * 2.4), h / (m * 2.5), 56); const at = space(w / 2, h * 0.42 + m * u * 0.42, u, Math.PI / 4, 0.55); const layers = Math.min(m, Math.floor(clock * 1.2)); const face = (p, tint) => shape(ctx, p.map(at), tint, 'rgba(16, 20, 42, .6)', 1); const c = m / 2; for (let z = 0; z < layers; z++) { const drop = z === layers - 1 ? Math.max(0, 1 - (clock * 1.2 - layers) * 2.5) : 0; const lift = z + drop; for (let i = 0; i < m; i++) { face([[i - c, c, lift], [i + 1 - c, c, lift], [i + 1 - c, c, lift + 1], [i - c, c, lift + 1]], '#3E7FD6'); face([[c, i - c, lift], [c, i + 1 - c, lift], [c, i + 1 - c, lift + 1], [c, i - c, lift + 1]], '#5AA9FF'); } if (z === layers - 1) for (let i = 0; i < m; i++) for (let j = 0; j < m; j++) face([[i - c, j - c, lift + 1], [i + 1 - c, j - c, lift + 1], [i + 1 - c, j + 1 - c, lift + 1], [i - c, j + 1 - c, lift + 1]], '#A9D3FF'); }
            text(ctx, `${n * n} · ${layers} = ${n * n * layers}`, w * 0.42, h - 40, { size: 28, weight: 800, color: colors.yellow });
        },
    };
};
