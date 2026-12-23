/** Urug'ning unishi: suv, issiqlik va havo sharti. */
export default function germination({ params, labels, readout, format, colors, line, circle, text, rect, info }) {
    let day = 0; let growth = 0; let clock = 0; let shown = -1;
    const reason = () => (params.water < 20 ? 'dry' : params.water > 85 ? 'flood' : !params.air ? 'air' : params.temperature < 5 ? 'cold' : params.temperature > 40 ? 'hot' : null);
    const rate = () => (reason() ? 0 : Math.max(0.05, 1 - Math.abs(params.temperature - 25) / 24)); const stage = () => Math.min(4, Math.floor(growth / 2.5));
    function describe() { readout('day', `${format(day, 0)}`); readout('stage', labels.stages[stage()][0]); readout('speed', reason() ? labels.reasons[reason()] : `${format(rate() * 100, 0)}%`); readout('light', params.light ? labels.green : labels.pale); if (stage() !== shown) { shown = stage(); info(labels.stages[shown][0], labels.stages[shown][1]); } }
    describe();
    return {
        change: describe, action() { day = 0; growth = 0; shown = -1; describe(); },
        step(dt) { clock += dt; if (day < 21) { day = Math.min(21, day + dt * 1.6); growth = Math.min(12, growth + dt * 1.6 * rate() * 0.75); } describe(); },
        draw(ctx, width, height) {
            const ground = height * 0.52; const cx = width * 0.5; const wet = params.water / 100; rect(ctx, 0, 0, width, ground, params.light ? '#15254A' : '#070A16'); if (params.light) { circle(ctx, width - 40, 38, 17, '#FFD766'); circle(ctx, width - 40, 38, 27, 'rgba(255, 215, 102, .22)'); }
            rect(ctx, 0, ground, width, height - ground, `rgb(${Math.round(112 - wet * 60)}, ${Math.round(82 - wet * 44)}, ${Math.round(56 - wet * 28)})`); for (let i = 0; i < 60; i++) circle(ctx, (i * 97) % width, ground + 8 + ((i * 61) % (height - ground)), 1.8, params.air ? 'rgba(214, 224, 255, .3)' : 'rgba(0, 0, 0, .3)'); for (let i = 0; i < wet * 34; i++) circle(ctx, (i * 131 + 40) % width, ground + 12 + ((i * 47 + Math.sin(clock + i) * 3) % (height - ground - 10)), 2.4, 'rgba(90, 169, 255, .6)');
            const g = growth; const sy = ground + height * 0.13; const u = height / 380; const shoot = Math.max(0, g - 3) * 21 * u; const root = Math.max(0, g - 1.4) * 13 * u; const green = params.light ? '#5FD38D' : '#E9E3A2'; const tip = sy - shoot; const hook = shoot > 0 && tip > ground - 26 * u ? 1 : 0;
            if (root) { const pts = Array.from({ length: 15 }, (_, i) => [cx + Math.sin(i * 0.6) * 4 * u, sy + (root * i) / 14]); line(ctx, pts, '#F1E6CF', 5 * u); for (let i = 2; i < 13; i += 2) { const l = Math.max(0, root - i * 9 * u) * 0.42; if (l) [-1, 1].forEach((s) => line(ctx, [pts[i], [pts[i][0] + s * l, pts[i][1] + l * 0.6]], '#E5D6B8', 2 * u)); } }
            if (shoot) { line(ctx, [[cx, sy], [cx, tip]], green, 7 * u); if (hook) { ctx.beginPath(); ctx.arc(cx + 8 * u, tip, 8 * u, Math.PI, 0.3); ctx.strokeStyle = green; ctx.lineWidth = 6 * u; ctx.stroke(); } }
            const lift = Math.min(1, Math.max(0, (g - 4.4) / 2.6)); const seedY = lift ? Math.min(sy, tip + 10 * u) : sy; const open = Math.min(1, Math.max(0, (g - 5) / 2)); const s = (15 + Math.min(1.6, g) * 5) * u; [-1, 1].forEach((side) => { ctx.save(); ctx.translate(cx, seedY); ctx.rotate(side * open * 1.15); ctx.beginPath(); ctx.ellipse(side * s * 0.42, 0, s * 0.62, s * 1.05, 0, 0, Math.PI * 2); ctx.fillStyle = open > 0.3 && params.light ? '#7CC98D' : '#E3C48C'; ctx.fill(); ctx.strokeStyle = '#8A5A2B'; ctx.lineWidth = g < 2 ? 3 : 1; ctx.stroke(); ctx.restore(); });
            if (g > 7) { const l = Math.min(1, (g - 7) / 4); line(ctx, [[cx, tip], [cx, tip - 40 * u * l]], green, 5 * u); [-1, 1].forEach((side) => { ctx.save(); ctx.translate(cx, tip - 38 * u * l); ctx.rotate(side * 1.05); ctx.beginPath(); ctx.ellipse(0, -30 * u * l, 15 * u * l, 32 * u * l, 0, 0, Math.PI * 2); ctx.fillStyle = green; ctx.fill(); ctx.restore(); }); }
            text(ctx, `${format(day, 0)}${labels.day}`, 16, 22, { align: 'left', size: 15 }); if (reason()) text(ctx, labels.reasons[reason()], width / 2, 50, { size: 13.5, color: colors.orange });
        },
    };
}
