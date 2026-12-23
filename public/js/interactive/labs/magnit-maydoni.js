/** Magnit maydoni: doimiy magnit, tokli sim va g'altak; kompas strelkalari. */
export default function magneticField({ params, labels, readout, format, colors, line, circle, text, rect }) {
    let clock = 0;
    const MU = 4e-7 * Math.PI;
    let probe = [0.8, 0.25];
    function describe() {
        readout('source', labels.sources[params.source]);
        readout('strength', params.source === 'magnet' ? '—' : params.source === 'wire' ? `${format((MU * Math.abs(params.current)) / (2 * Math.PI * 0.05) * 1e6, 0)} ${labels.micro}` : `${format(MU * (params.turns / 0.1) * Math.abs(params.current) * (params.core ? 500 : 1) * 1000, 2)} ${labels.mili}`);
        readout('rule', labels.rules[params.source]);
    }
    describe();
    function field(x, y, unit) {
        if (params.source === 'wire') { const d = Math.max(0.02, x * x + y * y); const s = params.current; return [(s * y) / d, (-s * x) / d]; }
        const sign = params.source === 'magnet' ? 1 : Math.sign(params.current);
        const half = unit;
        return [[half, sign], [-half, -sign]].reduce(([bx, by], [px, q]) => { const d = Math.max(0.01, (x - px) ** 2 + y * y) ** 1.5; return [bx + (q * (x - px)) / d, by + (q * y) / d]; }, [0, 0]);
    }
    return {
        change: describe,
        drag(x, y, width, height) { probe = [x / width, y / height]; },
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const [cx, cy] = [width / 2, height * 0.46];
            const s = Math.min(width, height * 1.3) * 0.5;
            const half = 0.42;
            const needle = (x, y, size) => {
                const [bx, by] = field((x - cx) / s, (y - cy) / s, half);
                if (!bx && !by) { circle(ctx, x, y, 2, colors.muted); return; }
                const inside = params.source !== 'wire' && Math.abs(y - cy) < s * 0.13 && Math.abs(x - cx) < s * half;
                const a = inside ? (field(half + 0.3, 0, half)[0] > 0 ? 0 : Math.PI) : Math.atan2(by, bx);
                const [ux, uy] = [Math.cos(a) * size, Math.sin(a) * size];
                line(ctx, [[x, y], [x + ux, y + uy]], colors.red, size * 0.38); line(ctx, [[x, y], [x - ux, y - uy]], colors.blue, size * 0.38);
            };
            const step = Math.max(30, width / 14);
            for (let x = step / 2; x < width; x += step) for (let y = step / 2; y < height - 6; y += step) if (!(params.source !== 'wire' && Math.abs(y - cy) < s * 0.17 && Math.abs(x - cx) < s * (half + 0.05)) && !(params.source === 'wire' && Math.hypot(x - cx, y - cy) < 26)) needle(x, y, 9);
            if (params.source === 'magnet') {
                rect(ctx, cx - s * half, cy - s * 0.12, s * half, s * 0.24, colors.blue, { radius: [6, 0, 0, 6] }); rect(ctx, cx, cy - s * 0.12, s * half, s * 0.24, colors.red, { radius: [0, 6, 6, 0] });
                text(ctx, 'S', cx - s * half * 0.6, cy, { size: 20, weight: 800 }); text(ctx, 'N', cx + s * half * 0.6, cy, { size: 20, weight: 800 });
            } else if (params.source === 'wire') {
                [0.18, 0.34, 0.52, 0.72].forEach((k) => circle(ctx, cx, cy, s * k, null, 'rgba(255, 209, 92, .35)', 1.3));
                circle(ctx, cx, cy, 18, '#D9824A', '#fff', 2);
                if (params.current > 0) circle(ctx, cx, cy, 5, '#10142A'); else if (params.current < 0) { line(ctx, [[cx - 8, cy - 8], [cx + 8, cy + 8]], '#10142A', 3); line(ctx, [[cx + 8, cy - 8], [cx - 8, cy + 8]], '#10142A', 3); }
            } else {
                if (params.core) rect(ctx, cx - s * half * 1.08, cy - s * 0.06, s * half * 2.16, s * 0.12, '#A9B4D0', { radius: 4 });
                const n = Math.max(5, Math.round(params.turns / 40));
                for (let i = 0; i < n; i++) { const x = cx - s * half + (s * half * 2 * (i + 0.5)) / n; ctx.beginPath(); ctx.ellipse(x, cy, s * 0.035, s * 0.14, 0, 0, Math.PI * 2); ctx.strokeStyle = '#D9824A'; ctx.lineWidth = 4; ctx.stroke(); const a = clock * params.current * 0.8 + i; circle(ctx, x + Math.cos(a) * s * 0.035, cy + Math.sin(a) * s * 0.14, 3.5, colors.cyan); }
                if (params.current) { const north = params.current > 0 ? 1 : -1; text(ctx, 'N', cx + north * s * (half + 0.12), cy, { size: 18, color: colors.red, weight: 800 }); text(ctx, 'S', cx - north * s * (half + 0.12), cy, { size: 18, color: colors.blue, weight: 800 }); }
            }
            const [px, py] = [probe[0] * width, probe[1] * height];
            circle(ctx, px, py, 24, '#F4F6FF', '#8E99C7', 3); needle(px, py, 17);
        },
    };
}
