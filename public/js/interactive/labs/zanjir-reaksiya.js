/** Uran-235 bo'linishi: zanjir reaksiya va boshqaruvchi sterjenlar. */
export default function chain({ params, labels, readout, colors, line, circle, text, rect, axes }) {
    let nuclei = [];
    let neutrons = [];
    let pieces = [];
    let history = [];
    let total = 0;
    let recent = 0;
    const reset = () => { const n = params.fuel; nuclei = Array.from({ length: n }, () => ({ x: 0.05 + Math.random() * 0.9, y: 0.05 + Math.random() * 0.9, alive: true, wait: 0 })); neutrons = []; pieces = []; history = []; total = 0; recent = 0; describe(); };
    const shoot = (x, y, a = Math.random() * Math.PI * 2) => neutrons.push({ x, y, dx: Math.cos(a), dy: Math.sin(a) });
    function describe() { readout('split', String(total)); readout('neutrons', String(neutrons.length)); readout('mode', !total ? labels.waiting : neutrons.length === 0 ? labels.stopped : recent > 14 ? labels.explosive : recent > 3 ? labels.steady : labels.fading); }
    reset();
    return {
        change(id) { if (id === 'fuel') reset(); },
        action(id) { if (id === 'fire') shoot(0.01, 0.3 + Math.random() * 0.4, 0); else reset(); },
        step(dt) {
            const speed = 0.42 * dt;
            const rods = params.rods;
            neutrons.forEach((n) => {
                n.x += n.dx * speed; n.y += n.dy * speed * 1.3;
                if (n.x < 0 || n.x > 1 || n.y < 0 || n.y > 1) n.gone = true;
                [0.25, 0.5, 0.75].forEach((x) => { if (Math.abs(n.x - x) < 0.014 && n.y < rods / 100) n.gone = true; });
                if (n.gone) return;
                const hit = nuclei.find((u) => u.alive && Math.hypot(u.x - n.x, (u.y - n.y) * 0.8) < 0.026);
                if (hit) { hit.alive = false; hit.wait = 7; n.gone = true; total++; recent += 1; pieces.push({ x: hit.x, y: hit.y, a: Math.random() * 6, k: 1 }); const more = Math.random() < 0.45 ? 3 : 2; for (let i = 0; i < more; i++) shoot(hit.x, hit.y); }
            });
            neutrons = neutrons.filter((n) => !n.gone).slice(-260);
            nuclei.forEach((u) => { if (!u.alive && params.refill) { u.wait -= dt; if (u.wait <= 0) u.alive = true; } });
            pieces = pieces.filter((p) => { p.k -= dt * 0.9; return p.k > 0; });
            recent *= Math.exp(-dt * 0.8);
            history.push(recent); if (history.length > 400) history.shift();
            describe();
        },
        draw(ctx, width, height) {
            const box = [12, 12, width - 24, height * 0.62];
            const at = (x, y) => [box[0] + x * box[2], box[1] + y * box[3]];
            rect(ctx, ...box, 'rgba(142, 153, 199, .08)', { radius: 10, stroke: 'rgba(214, 224, 255, .4)' });
            const r = Math.min(9, width * 0.02);
            nuclei.forEach((u) => circle(ctx, ...at(u.x, u.y), r, u.alive ? colors.green : 'rgba(142, 153, 199, .2)'));
            pieces.forEach((p) => { const [x, y] = at(p.x, p.y); const d = (1 - p.k) * 24; circle(ctx, x, y, 22 * p.k, `rgba(255, 209, 92, ${p.k * 0.45})`); [0, Math.PI].forEach((b) => circle(ctx, x + Math.cos(p.a + b) * d, y + Math.sin(p.a + b) * d, r * 0.72, `rgba(255, 159, 85, ${p.k})`)); });
            neutrons.forEach((n) => { const [x, y] = at(n.x, n.y); line(ctx, [[x - n.dx * 7, y - n.dy * 7], [x, y]], 'rgba(127, 227, 255, .5)', 2); circle(ctx, x, y, 3, '#fff'); });
            if (params.rods > 0) [0.25, 0.5, 0.75].forEach((x) => rect(ctx, at(x, 0)[0] - 6, box[1], 12, (box[3] * params.rods) / 100, '#5A6385', { radius: 3 }));
            const area = [44, height * 0.77, width - 118, height - 26];
            const max = Math.max(12, ...history);
            const px = axes(ctx, area, { x: '', y: labels.power, maxX: 400, maxY: max });
            if (history.length > 1) line(ctx, history.map((v, i) => px(i, v)), colors.orange, 2.5);
            if (!total) text(ctx, labels.press, width / 2, height * 0.33, { size: 13 });
        },
    };
}
