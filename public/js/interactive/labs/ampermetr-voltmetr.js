/** Ampermetr zanjirga ketma-ket, voltmetr esa parallel ulanadi. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, circle, rect, colors }) => {
    let [clock, needle, flow] = [0, 0, 0]; const current = () => params.voltage / params.resistance; const value = () => (params.meter === 'ammeter' ? current() / 3 : params.voltage / 15);
    const refresh = () => { readout('current', `${format(current())} A`); readout('voltage', `${format(params.voltage, 1)} V`); readout('charge', `${format(current() * 60, 1)} C`); info(optionLabel('meter'), labels.notes[params.meter]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; needle += (value() - needle) * Math.min(1, dt * 6); flow += dt * current() * 0.12; },
        draw(ctx, w, h) {
            const amp = params.meter === 'ammeter'; const [l, r, top, low] = [w * 0.09, w * 0.5, h * 0.24, h * 0.7]; const mid = (l + r) / 2; const loop = [[l, low], [l, top], [r, top], [r, low], [l, low]]; line(ctx, loop, '#DCE6FF', 3.5); const parts = [low - top, r - l, low - top, r - l]; const all = parts.reduce((a, b) => a + b);
            for (let i = 0; i < 20; i++) { let left = ((i / 20 + flow) % 1) * all; let n = 0; while (left > parts[n]) left -= parts[n++]; const k = left / parts[n]; circle(ctx, loop[n][0] + (loop[n + 1][0] - loop[n][0]) * k, loop[n][1] + (loop[n + 1][1] - loop[n][1]) * k, 4, colors.cyan); }
            rect(ctx, mid - 34, top - 13, 68, 26, '#10142A', { stroke: '#DCE6FF', lineWidth: 3 }); text(ctx, `${params.resistance} Ω`, mid, top, { size: 14, weight: 800 }); rect(ctx, mid - 7, low - 20, 14, 40, '#10142A'); line(ctx, [[mid - 7, low - 9], [mid - 7, low + 9]], '#DCE6FF', 6); line(ctx, [[mid + 7, low - 20], [mid + 7, low + 20]], '#DCE6FF', 3); text(ctx, `${format(params.voltage, 1)} V`, mid, low + 36, { size: 14, weight: 800, color: colors.yellow });
            const [mx, my] = amp ? [r, (top + low) / 2] : [mid, top - h * 0.13]; if (!amp) line(ctx, [[mid - 52, top], [mid - 52, my], [mid + 52, my], [mid + 52, top]], colors.yellow, 3); circle(ctx, mx, my, 19, '#10142A', colors.yellow, 3.5); text(ctx, amp ? 'A' : 'V', mx, my, { size: 18, weight: 800, color: colors.yellow });
            const [x, y, R] = [w * 0.76, h * 0.52, Math.min(w * 0.2, h * 0.32)]; rect(ctx, x - R * 1.12, y - R * 1.15, R * 2.24, R * 1.6, '#F2F5FF', { radius: 14 }); const max = amp ? 3 : 15; for (let i = 0; i <= 15; i++) { const a = Math.PI * (1.12 - (i / 15) * 1.24) ; const c = [Math.cos(a), -Math.sin(a)]; line(ctx, [[x + c[0] * R * 0.84, y + c[1] * R * 0.84], [x + c[0] * R * (i % 5 ? 0.92 : 0.98), y + c[1] * R * (i % 5 ? 0.92 : 0.98)]], '#1B2342', 2); if (i % 5 === 0) text(ctx, String((max * i) / 15), x + c[0] * R * 0.68, y + c[1] * R * 0.68, { size: 13, color: '#1B2342' }); }
            const a = Math.PI * (1.12 - Math.min(1.03, needle) * 1.24); line(ctx, [[x, y], [x + Math.cos(a) * R * 0.84, y - Math.sin(a) * R * 0.84]], '#E04848', 3.5); circle(ctx, x, y, 7, '#1B2342'); text(ctx, amp ? 'A' : 'V', x, y + R * 0.27, { size: 20, weight: 800, color: '#1B2342' });
        },
    };
};
