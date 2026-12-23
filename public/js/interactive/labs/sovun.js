/** Yog'dan sovun: gidroliz va sovun molekulalari kirni qanday yuvadi. */
export default function soap({ params, labels, readout, set, colors, line, circle, text, rect, note }) {
    let clock = 0;
    const COUNT = 22;
    const start = Array.from({ length: COUNT }, () => [Math.random(), Math.random(), Math.random() * 6]);
    const stage = () => (params.soap ? (params.progress < 35 ? 0 : params.progress < 70 ? 1 : 2) : 3);
    const describe = () => { readout('equation', labels.equation); readout('stage', labels.stages[stage()]); readout('head', labels.head); readout('tail', labels.tail); };
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; if (params.auto) { set('progress', params.progress >= 100 ? 0 : params.progress + dt * 11); describe(); } },
        draw(ctx, width, height) {
            const p = params.progress / 100;
            const floor = height * 0.72;
            rect(ctx, 0, 0, width, floor, 'rgba(60, 130, 220, .22)');
            rect(ctx, 0, floor, width, height * 0.09, '#C9D2E8');
            for (let i = 0; i < width / 14; i++) line(ctx, [[i * 14, floor], [i * 14 + 7, floor + height * 0.09]], 'rgba(90, 100, 140, .4)', 1.5);
            const lift = params.soap ? Math.max(0, (p - 0.55) / 0.45) : 0;
            const attach = params.soap ? Math.min(1, p / 0.45) : 0;
            const R = Math.min(width, height) * 0.13;
            const [cx, cy] = [width / 2, floor - R * (0.55 + lift * 0.45) - lift * height * 0.26];
            const squash = 0.6 + lift * 0.4;
            ctx.beginPath(); ctx.ellipse(cx, cy, R * (1.35 - lift * 0.35), R * squash, 0, 0, Math.PI * 2); ctx.fillStyle = '#D79A3B'; ctx.fill();
            text(ctx, labels.fat, cx, cy, { size: 13, color: '#2A1B05', weight: 800 });
            start.forEach(([a, b, t], i) => {
                const angle = lift > 0.05 ? (i / COUNT) * Math.PI * 2 : Math.PI + (i / (COUNT - 1)) * Math.PI;
                const freeX = 20 + a * (width - 40) + Math.sin(clock + t) * 10;
                const freeY = 24 + b * (floor * 0.6) + Math.cos(clock * 0.8 + t) * 10;
                const [ex, ey] = [cx + Math.cos(angle) * R * (1.35 - lift * 0.35), cy + Math.sin(angle) * R * squash];
                const joined = Math.min(1, Math.max(0, attach * 1.8 - (i % 6) * 0.13));
                const turn = joined > 0.6 ? angle : t + clock * 0.3;
                if (!params.soap) return;
                const [tx, ty] = [freeX + (ex - freeX) * joined, freeY + (ey - freeY) * joined];
                const tail = Math.min(30, width * 0.075);
                const wave = Array.from({ length: 6 }, (_, k) => { const d = (k / 5) * tail - tail * 0.35; const off = k % 2 ? 3 : -3; return [tx + Math.cos(turn) * d - Math.sin(turn) * off, ty + Math.sin(turn) * d + Math.cos(turn) * off]; });
                line(ctx, wave, colors.yellow, 2.5);
                circle(ctx, tx + Math.cos(turn) * tail * 0.72, ty + Math.sin(turn) * tail * 0.72, 6, colors.cyan);
            });
            circle(ctx, 18, height - 34, 6, colors.cyan); text(ctx, labels.headShort, 30, height - 34, { align: 'left', size: 11.5, color: colors.muted });
            line(ctx, [[12, height - 15], [24, height - 15]], colors.yellow, 3); text(ctx, labels.tailShort, 30, height - 15, { align: 'left', size: 11.5, color: colors.muted });
            note(ctx, labels.stages[stage()], width / 2, 18, width - 30, { color: colors.text, size: 13 });
        },
    };
}
