/** To'rt taktli ichki yonuv dvigateli. */
export default function engine({ params, labels, readout, info, format, colors, line, circle, text, rect, shape, set }) {
    let angle = 0;
    let shown = -1;
    let clock = 0;
    const dust = Array.from({ length: 40 }, () => [Math.random(), Math.random()]);
    const stroke = () => Math.floor(((angle % 720) + 720) % 720 / 180);
    function describe() { const s = stroke(); if (s !== shown) { shown = s; info(labels.strokes[s][0], labels.strokes[s][1]); } readout('stroke', labels.strokes[s][0]); readout('valves', labels.valves[s]); readout('turns', `${format(angle / 360, 1)}`); readout('ratio', `${params.compression} : 1`); readout('efficiency', `${format((1 - params.compression ** -0.35) * 100, 0)}%`); }
    describe();
    return {
        change(id) { if (id === 'step') angle = Number(params.step) * 180 + 60; shown = -1; describe(); },
        step(dt) { clock += dt; if (!params.run) return; angle += dt * params.speed; const s = String(stroke()); if (params.step !== s) set('step', s); describe(); },
        draw(ctx, width, height) {
            const s = stroke();
            const rad = (angle * Math.PI) / 180;
            const u = Math.min(width / 300, height / 420);
            const cx = width * 0.36;
            const [bore, crank, rod] = [104 * u, 42 * u, 128 * u];
            const oy = height * 0.77;
            const px = cx + Math.sin(rad) * crank;
            const py = oy - Math.cos(rad) * crank;
            const pin = py - Math.sqrt(rod * rod - (px - cx) ** 2);
            const topPin = oy - crank - rod;
            const gap = (2 * crank) / (params.compression - 1);
            const head = topPin - 24 * u - Math.max(9 * u, gap);
            const crown = pin - 24 * u;
            const k = ((angle % 180) + 180) % 180 / 180;
            const tint = ['rgba(90, 169, 255, .35)', `rgba(90, 169, 255, ${0.35 + k * 0.4})`, `rgba(255, ${150 - k * 60}, 60, ${0.85 - k * 0.45})`, 'rgba(150, 150, 165, .45)'][s];
            rect(ctx, cx - bore / 2, head, bore, crown - head, tint);
            dust.forEach(([a, b]) => { if (s === 0 && b > k + 0.1) return; if (s === 3 && b < k) return; circle(ctx, cx - bore / 2 + 6 + a * (bore - 12), head + 4 + b * Math.max(0, crown - head - 8), 2.2 * u + 0.6, s === 2 ? colors.yellow : s === 3 ? '#B7BCCB' : '#BFE6FF'); });
            if (s === 2 && k < 0.45) { ctx.globalAlpha = 1 - k * 2; circle(ctx, cx, head + 10, 30 * u + k * 70 * u, 'rgba(255, 230, 140, .8)'); ctx.globalAlpha = 1; }
            line(ctx, [[cx - bore / 2 - 4, head - 4], [cx - bore / 2 - 4, topPin + 2 * crank + 34 * u]], '#8E99C7', 8 * u); line(ctx, [[cx + bore / 2 + 4, head - 4], [cx + bore / 2 + 4, topPin + 2 * crank + 34 * u]], '#8E99C7', 8 * u);
            line(ctx, [[cx - bore / 2 - 4, head - 6], [cx + bore / 2 + 4, head - 6]], '#8E99C7', 10 * u);
            [[-1, s === 0, colors.cyan], [1, s === 3, '#B7BCCB']].forEach(([side, open, color]) => { const vx = cx + side * bore * 0.28; const vy = head + (open ? 11 * u : 0); line(ctx, [[vx, vy - 40 * u], [vx, vy]], '#DDE4F2', 4 * u); shape(ctx, [[vx - 15 * u, vy + 3], [vx + 15 * u, vy + 3], [vx, vy - 7 * u]], '#DDE4F2'); if (open) for (let i = 0; i < 4; i++) { const q = (clock * 1.6 + i / 4) % 1; const d = side < 0 ? q : 1 - q; circle(ctx, vx + side * (1 - d) * 46 * u, head - 18 * u + d * 16 * u, 3 * u, color); } });
            rect(ctx, cx - 3 * u, head - 26 * u, 6 * u, 28 * u, s === 2 && k < 0.2 ? colors.yellow : '#C39A6B');
            rect(ctx, cx - bore / 2 + 1, crown, bore - 2, 44 * u, '#C6D0E6', { radius: 4 });
            line(ctx, [[cx, pin], [px, py]], '#8E99C7', 11 * u);
            circle(ctx, cx, oy, crank + 13 * u, 'rgba(142, 153, 199, .22)', '#5A6385', 2); line(ctx, [[cx, oy], [px, py]], '#DDE4F2', 9 * u); circle(ctx, cx, oy, 8 * u, colors.yellow); circle(ctx, px, py, 7 * u, colors.red);
            labels.strokes.forEach(([name], i) => { const y = 40 + i * 30; const x = width * 0.66; rect(ctx, x, y - 12, width * 0.33, 24, i === s ? colors.purple : 'rgba(142, 153, 199, .14)', { radius: 7 }); text(ctx, `${i + 1}. ${name}`, x + 8, y + 1, { align: 'left', size: Math.min(12, width * 0.031), color: i === s ? '#10142A' : colors.muted, weight: 700 }); });
        },
    };
}
