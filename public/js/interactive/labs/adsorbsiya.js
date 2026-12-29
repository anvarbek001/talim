/** Adsorbsiya: faollangan ko'mir sirti bo'yoq molekulalarini ushlab qoladi. */
export default ({ params, labels, readout, info, format, rect, circle, line, text, note, colors }) => {
    let [clock, held, passed, wait] = [0, 0, 0, 0];
    let drops = [];
    const room = () => params.carbon * 3;
    const refresh = () => {
        readout('held', String(held));
        readout('free', `${Math.max(0, Math.round((1 - held / Math.max(1, room())) * 100))}%`);
        readout('clean', held + passed ? `${format((held * 100) / (held + passed), 0)}%` : '—');
        const full = held >= room();
        info(labels.states[full ? 1 : 0][0], labels.states[full ? 1 : 0][1]);
    };
    refresh();
    const reset = () => { [held, passed] = [0, 0]; drops = []; refresh(); };
    return {
        change(id) { if (id === 'carbon') reset(); },
        action: reset,
        step(dt) {
            clock += dt; wait += dt * params.flow;
            while (wait > 0.22) { wait -= 0.22; drops.push({ x: Math.random(), y: 0, dye: Math.random() < 0.5, stuck: false, seed: Math.random() * 9 }); }
            drops.forEach((d) => {
                if (d.stuck) return;
                d.y += dt * 0.16;
                d.x = Math.min(0.97, Math.max(0.03, d.x + Math.sin(clock * 3 + d.seed) * dt * 0.12));
                if (d.dye && !d.gone && d.y > 0.3 && d.y < 0.68 && held < room() && Math.random() < dt * 5.5) { d.stuck = true; held++; refresh(); }
                if (d.dye && !d.gone && !d.stuck && d.y > 0.7) { d.gone = true; passed++; refresh(); }
            });
            drops = drops.filter((d) => d.y < 1);
        },
        draw(ctx, w, h) {
            const [x, y, bw, bh] = [w * 0.24, 14, w * 0.52, h - 88];
            const clean = held + passed ? passed / (held + passed) : 0;
            rect(ctx, x, y, bw, bh * 0.3, 'rgba(183, 80, 220, .3)');
            rect(ctx, x, y + bh * 0.68, bw, bh * 0.32, `rgba(${90 + clean * 95}, ${170 - clean * 80}, 245, .3)`);
            rect(ctx, x, y + bh * 0.29, bw, bh * 0.4, '#1E2233');
            const n = 12 + params.carbon;
            for (let i = 0; i < n * 3; i++) { const [cx, cy, r] = [x + 12 + ((i * 0.7549) % 1) * (bw - 24), y + bh * (0.31 + ((i * 0.5698) % 1) * 0.35), 9 + (i % 4) * 3]; circle(ctx, cx, cy, r, '#3B4058', '#565D7C', 1.5); circle(ctx, cx - r * 0.25, cy + r * 0.2, r * 0.24, '#191C2B'); circle(ctx, cx + r * 0.35, cy - r * 0.2, r * 0.17, '#191C2B'); }
            drops.forEach((d) => circle(ctx, x + d.x * bw, y + d.y * bh, d.dye ? 6 : 4, d.dye ? '#E05CFF' : '#7FC4FF', d.stuck ? '#FFFFFF' : null, 1.5));
            line(ctx, [[x, y], [x, y + bh], [x + bw, y + bh], [x + bw, y]], '#DCE6FF', 3);
            [[0.15, labels.dirty], [0.49, labels.carbon], [0.84, labels.water]].forEach(([k, name]) => note(ctx, name, x - 10, y + bh * k, x - 14, { size: w > 560 ? 13 : 9, align: 'right', color: colors.muted }));
        },
    };
};
