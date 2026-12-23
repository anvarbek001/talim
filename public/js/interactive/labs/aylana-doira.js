/** Aylana uzunligi va doira yuzi: yoyilgan aylana, sektorlardan to'rtburchak. */
export default function disk({ params, labels, readout, format, colors, line, circle, text, note }) {
    let k = 0;
    const PI = Math.PI;
    const describe = () => { const r = params.radius; readout('length', `${format(2 * PI * r)} cm`); readout('area', `${format(PI * r * r)} cm²`); readout('arc', `${format((PI * r * params.angle) / 180)} cm`); readout('sector', `${format((PI * r * r * params.angle) / 360)} cm²`); };
    describe();
    return {
        change(id) { if (id === 'mode') k = 0; describe(); }, action() { k = 0; },
        step(dt) { k += dt * 0.3; if (k > 1.7) k = -0.3; },
        draw(ctx, width, height) {
            const t = Math.min(1, Math.max(0, k)); const e = t * t * (3 - 2 * t); const s = 0.62 + params.radius * 0.038;
            if (params.mode === 'roll') {
                const R = Math.min((width - 50) / (2 * PI + 1), height * 0.24) * s; const y = height * 0.56; const x0 = (width - 2 * PI * R) / 2; const x = x0 + e * 2 * PI * R;
                line(ctx, [[8, y], [width - 8, y]], colors.axis, 2); line(ctx, [[x0, y], [x, y]], colors.yellow, 5); circle(ctx, x, y - R, R, 'rgba(90, 169, 255, .3)', colors.blue, 3);
                const a = PI / 2 + e * 2 * PI; line(ctx, [[x, y - R], [x + Math.cos(a) * R, y - R + Math.sin(a) * R]], colors.red, 3); circle(ctx, x + Math.cos(a) * R, y - R + Math.sin(a) * R, 6, colors.red);
                for (let i = 0; i <= 3; i++) { const px = x0 + i * 2 * R; line(ctx, [[px, y + 6], [px, y + 18]], colors.cyan, 2); if (i < 3) text(ctx, 'd', px + R, y + 16, { size: 14, color: colors.cyan }); } text(ctx, '+ 0.14d', Math.min(width - 34, x0 + 6 * R + 30), y + 34, { size: 12.5, color: colors.orange }); text(ctx, 'C = πd ≈ 3.14d', width / 2, y + 60, { size: 16 });
            } else if (params.mode === 'cut') {
                const n = params.parts; const R = Math.min(width * 0.27, height * 0.3) * s; const step = (2 * PI) / n; const [cx, cy] = [width / 2, height * 0.42]; const chord = 2 * R * Math.sin(step / 2); const long = (n / 2) * chord;
                for (let i = 0; i < n; i++) {
                    const up = i % 2 === 0; const slot = Math.floor(i / 2); const target = [cx - long / 2 + (slot + (up ? 0.5 : 1)) * chord - chord * 0.25, cy + (up ? -R / 2 : R / 2)];
                    const [px, py] = [cx + (target[0] - cx) * e, cy + (target[1] - cy) * e]; const from = i * step + step / 2; const goal = (up ? PI / 2 : -PI / 2); let d = ((goal - from + PI * 3) % (2 * PI)) - PI; if (d < -PI) d += 2 * PI; const a = from + d * e;
                    ctx.beginPath(); ctx.moveTo(px, py); ctx.arc(px, py, R, a - step / 2, a + step / 2); ctx.closePath(); ctx.fillStyle = up ? colors.blue : colors.yellow; ctx.fill(); ctx.strokeStyle = '#10142A'; ctx.lineWidth = 1; ctx.stroke();
                }
                if (e > 0.95) { text(ctx, 'πr', cx, cy + R / 2 + 24, { size: 16 }); text(ctx, 'r', cx - long / 2 - 20, cy, { size: 16 }); } text(ctx, 'S = πr · r = πr²', cx, height * 0.8, { size: 16 });
            } else {
                const R = Math.min(width * 0.38, height * 0.36) * s; const [cx, cy] = [width / 2, height * 0.44]; const a = (params.angle * PI) / 180;
                circle(ctx, cx, cy, R, 'rgba(90, 169, 255, .18)', colors.blue, 2.5); ctx.beginPath(); ctx.moveTo(cx, cy); ctx.arc(cx, cy, R, 0, -a, true); ctx.closePath(); ctx.fillStyle = 'rgba(255, 209, 92, .45)'; ctx.fill(); ctx.beginPath(); ctx.arc(cx, cy, R, 0, -a, true); ctx.strokeStyle = colors.yellow; ctx.lineWidth = 6; ctx.stroke();
                line(ctx, [[cx + R, cy], [cx, cy], [cx + Math.cos(a) * R, cy - Math.sin(a) * R]], colors.text, 2.5); text(ctx, `${params.angle}°`, cx + Math.cos(a / 2) * R * 0.45, cy - Math.sin(a / 2) * R * 0.45, { size: 15 }); text(ctx, `r = ${format(params.radius)}`, cx + R / 2, cy + 14, { size: 13 });
            }
            note(ctx, labels[params.mode], 14, height - 40, width - 130, { align: 'left', size: 12 });
        },
    };
}
