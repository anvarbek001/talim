/** Lorens va Amper kuchlari: zarracha va tokli sim magnit maydonda. */
export default function lorentz({ params, labels, readout, format, colors, line, circle, text, rect, arrow }) {
    const DATA = { electron: [-1.602e-19, 9.109e-31, colors.blue, '−'], proton: [1.602e-19, 1.6726e-27, colors.red, '+'], alpha: [3.204e-19, 6.645e-27, colors.orange, '2+'] };
    let a = 0;
    let swing = 0;
    let clock = 0;
    const MASS = 0.02; const LENGTH = 0.2;
    function describe() {
        if (params.mode === 'particle') { const [q, m] = DATA[params.particle]; const v = params.speed * 1e5; const r = (m * v) / (Math.abs(q) * params.field * 1e-3); readout('force', `${format(Math.abs(q) * v * params.field * 1e-3 * 1e17, 2)} · 10⁻¹⁷ N`); readout('radius', r >= 1 ? `${format(r)} m` : r >= 0.01 ? `${format(r * 100, 1)} cm` : `${format(r * 1000, 2)} mm`); const T = (2 * Math.PI * m) / (Math.abs(q) * params.field * 1e-3); readout('period', `${format(T * 1e9, T * 1e9 < 10 ? 2 : 0)} ${labels.nano}`); } else { const f = params.field * 1e-3 * params.current * LENGTH; readout('force', `${format(f * 1000, 1)} ${labels.milli}`); readout('radius', '—'); readout('period', '—'); }
        readout('rule', params.mode === 'particle' ? labels.leftParticle : labels.leftWire);
    }
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; a += dt * params.field * 0.045 * { electron: 1.6, proton: 0.9, alpha: 0.45 }[params.particle]; const goal = Math.atan((params.field * 1e-3 * params.current * LENGTH) / (MASS * 9.81)); swing += (-goal * params.direction - swing) * Math.min(1, dt * 4); },
        draw(ctx, width, height) {
            const step = Math.max(34, width / 11);
            const into = params.direction === '1';
            const dense = 0.25 + (params.field / 100) * 0.6;
            for (let x = step / 2; x < width; x += step) for (let y = step / 2; y < height; y += step) { ctx.globalAlpha = dense; if (into) { line(ctx, [[x - 4, y - 4], [x + 4, y + 4]], colors.green, 1.8); line(ctx, [[x + 4, y - 4], [x - 4, y + 4]], colors.green, 1.8); } else { circle(ctx, x, y, 6, null, colors.green, 1.5); circle(ctx, x, y, 2, colors.green); } ctx.globalAlpha = 1; }
            rect(ctx, 6, 6, 52, 24, '#10142A', { radius: 6 });
            text(ctx, `B ${into ? labels.into : labels.out}`, 14, 18, { align: 'left', color: colors.green, size: 13 });
            const [cx, cy] = [width / 2, height * 0.47];
            if (params.mode === 'particle') {
                const [q, , color, sign] = DATA[params.particle];
                const base = { electron: 0.5, proton: 0.75, alpha: 1 }[params.particle];
                const R = Math.min(Math.min(width, height) * 0.38, Math.max(18, (base * params.speed * 260) / params.field));
                // Maydon tekislik ichiga: musbat zarracha soat miliga teskari aylanadi
                const turn = (q > 0 ? 1 : -1) * (into ? 1 : -1);
                const angle = -turn * a;
                circle(ctx, cx, cy, R, null, 'rgba(255, 209, 92, .45)', 2);
                const [x, y] = [cx + Math.cos(angle) * R, cy + Math.sin(angle) * R];
                const [vx, vy] = [Math.sin(angle) * turn, -Math.cos(angle) * turn];
                arrow(ctx, x, y, x + vx * 46, y + vy * 46, colors.cyan, 3); arrow(ctx, x, y, x - Math.cos(angle) * 36, y - Math.sin(angle) * 36, colors.red, 3);
                circle(ctx, x, y, 12, color, '#fff', 1.5); text(ctx, sign, x, y, { size: 13, weight: 800 });
                text(ctx, 'v', x + vx * 58, y + vy * 58, { color: colors.cyan }); text(ctx, 'F', x - Math.cos(angle) * 48, y - Math.sin(angle) * 48, { color: colors.red });
            } else {
                const top = height * 0.14; const long = height * 0.44;
                const [bx, by] = [cx + Math.sin(swing) * long, top + Math.cos(swing) * long];
                rect(ctx, cx - 60, top - 10, 120, 10, '#8E99C7', { radius: 3 });
                line(ctx, [[cx, top], [bx, by]], '#D9824A', 3); line(ctx, [[cx, top], [cx, top + long + 20]], colors.muted, 1, [4, 5]);
                line(ctx, [[bx, by - 32], [bx, by + 32]], '#FFB07A', 9);
                for (let i = 0; i < 3; i++) { const k = (clock * 0.8 + i / 3) % 1; circle(ctx, bx, by + 30 - k * 60, 3.5, colors.cyan); }
                if (params.current) { arrow(ctx, bx, by, bx + Math.sign(swing || 1) * (18 + Math.abs(swing) * 60), by, colors.red, 4); text(ctx, 'F', bx + Math.sign(swing || 1) * (34 + Math.abs(swing) * 60), by, { color: colors.red }); }
                text(ctx, `I = ${params.current} A ↑`, bx, by + 50, { size: 13, color: colors.orange });
            }
        },
    };
}
