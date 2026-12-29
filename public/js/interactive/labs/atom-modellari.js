/** Atom modellari tarixi: Daltondan kvant-mexanik modelgacha. */
export default ({ params, labels, readout, info, optionLabel, circle, ball, line, text, colors }) => {
    let clock = 0;
    let rays = [];
    const cloud = Array.from({ length: 900 }, () => { let r = 0; for (let i = 0; i < 3; i++) r -= Math.log(1 - Math.random()); const a = Math.random() * 6.283; return [Math.cos(a) * r * 0.16 * Math.sqrt(Math.random()), Math.sin(a) * r * 0.16]; });
    const refresh = () => { readout('year', labels.facts[params.model][0]); readout('author', labels.facts[params.model][1]); info(optionLabel('model'), labels.notes[params.model]); };
    refresh();
    let wait = 0;
    return {
        change() { rays = []; refresh(); },
        step(dt) {
            clock += dt;
            wait += dt;
            if (params.alpha && wait > 0.16) { wait = 0; rays.push({ x: -1.7, y: (Math.random() - 0.5) * 1.7, vx: 1.5, vy: 0, trail: [] }); }
            rays.forEach((ray) => {
                const heavy = ['rutherford', 'bohr', 'quantum'].includes(params.model);
                for (let i = 0; i < 4; i++) { const d2 = ray.x ** 2 + ray.y ** 2 + 0.0004; if (heavy) { const f = 0.052 / d2 / Math.sqrt(d2); ray.vx += ray.x * f * dt * 0.25; ray.vy += ray.y * f * dt * 0.25; } ray.x += ray.vx * dt * 0.25; ray.y += ray.vy * dt * 0.25; }
                ray.trail.push([ray.x, ray.y]);
                if (params.model === 'dalton' && Math.hypot(ray.x, ray.y) < 1.02) { ray.vx = -Math.abs(ray.vx); ray.vy = ray.y * 2; }
            });
            rays = rays.filter((ray) => Math.abs(ray.x) < 1.9 && Math.abs(ray.y) < 1.5);
        },
        draw(ctx, w, h) {
            const [x, y, r] = [w / 2, h * 0.46, Math.min(w * 0.3, h * 0.38)];
            if (params.model === 'dalton') ball(ctx, x, y, r, '#7C93D6');
            if (params.model === 'thomson') { circle(ctx, x, y, r, 'rgba(255, 122, 107, .5)', '#FF9C8F', 3); for (let i = 0; i < 11; i++) { const [a, d] = [i * 2.4, Math.sqrt(i / 11) * r * 0.86]; const [px, py] = [x + Math.cos(a) * d + Math.sin(clock * 3 + i) * 2, y + Math.sin(a) * d + Math.cos(clock * 3 + i) * 2]; circle(ctx, px, py, 10, colors.cyan); text(ctx, '−', px, py, { size: 15, color: '#10142A', weight: 800 }); } }
            if (params.model === 'rutherford') { [0, 1.05, 2.1].forEach((turn, k) => { ctx.beginPath(); ctx.ellipse(x, y, r, r * 0.36, turn, 0, 7); ctx.strokeStyle = 'rgba(160, 180, 240, .45)'; ctx.lineWidth = 1.5; ctx.stroke(); const a = clock * 2.2 + k * 2; const [px, py] = [Math.cos(a) * r, Math.sin(a) * r * 0.36]; circle(ctx, x + px * Math.cos(turn) - py * Math.sin(turn), y + px * Math.sin(turn) + py * Math.cos(turn), 7, colors.cyan); }); ball(ctx, x, y, 13, colors.red, '+'); }
            if (params.model === 'bohr') { [[2, 0.36], [8, 0.68], [1, 1]].forEach(([n, k], s) => { circle(ctx, x, y, r * k, null, 'rgba(160, 180, 240, .5)', 1.6); for (let i = 0; i < n; i++) { const a = (i / n) * 6.283 + clock * (1.4 - s * 0.45); circle(ctx, x + Math.cos(a) * r * k, y + Math.sin(a) * r * k, 6, colors.cyan); } text(ctx, `n = ${s + 1}`, x + r * k * 0.72 + 16, y - r * k * 0.72 - 6, { size: 12, color: colors.muted }); }); ball(ctx, x, y, 17, colors.red, '+11'); }
            if (params.model === 'quantum') { const n = Math.min(cloud.length, 100 + clock * 260); for (let i = 0; i < n; i++) { const [px, py] = cloud[(i + Math.floor(clock * 30)) % cloud.length]; circle(ctx, x + px * r * 1.4, y + py * r * 1.4, 2, 'rgba(127, 227, 255, .5)'); } ball(ctx, x, y, 6, colors.red); }
            rays.forEach((ray) => { line(ctx, ray.trail.map(([a, b]) => [x + a * r, y + b * r]), 'rgba(255, 209, 92, .5)', 1.6); circle(ctx, x + ray.x * r, y + ray.y * r, 4, colors.yellow); });
        },
    };
};
