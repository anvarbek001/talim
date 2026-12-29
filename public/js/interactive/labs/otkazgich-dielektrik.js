/** O'tkazgichda erkin elektronlar bor, dielektrikda elektronlar atomlariga bog'langan. */
const STUFF = { copper: [1, '#E39A62'], iron: [0.6, '#9AA0B4'], graphite: [0.4, '#5C6480'], water: [0.25, '#5AA9FF'], glass: [0, '#BFE3E8'], rubber: [0, '#4A4550'], wood: [0, '#A8743F'] };
export default ({ params, labels, readout, info, optionLabel, text, line, circle, rect, colors }) => {
    let [clock, drift] = [0, 0]; const refresh = () => { const [k] = STUFF[params.material]; readout('type', k ? labels.conductor : labels.insulator); readout('lamp', k ? labels.on : labels.off); readout('carriers', labels.carriers[params.material]); info(optionLabel('material'), labels.notes[params.material]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; drift += dt * STUFF[params.material][0] * params.voltage * 0.02; },
        draw(ctx, w, h) {
            const [k, tint] = STUFF[params.material]; const [l, r, top, low] = [w * 0.1, w * 0.86, h * 0.17, h * 0.58]; line(ctx, [[l, low], [l, top], [r, top], [r, low]], '#DCE6FF', 4); const glow = k * (params.voltage / 12); const lx = w * 0.62; if (glow) circle(ctx, lx, top, 24 + glow * 34, `rgba(255, 220, 120, ${0.12 + glow * 0.3})`); circle(ctx, lx, top, 21, glow ? `hsl(45, 95%, ${45 + glow * 35}%)` : '#39426B', '#DCE6FF', 3); line(ctx, [[lx - 13, top - 13], [lx + 13, top + 13]], '#7A5A1A', 2.5); line(ctx, [[lx - 13, top + 13], [lx + 13, top - 13]], '#7A5A1A', 2.5);
            const bx = w * 0.3; rect(ctx, bx - 13, top - 22, 26, 44, '#10142A'); line(ctx, [[bx - 9, top - 24], [bx - 9, top + 24]], '#DCE6FF', 4); line(ctx, [[bx + 9, top - 12], [bx + 9, top + 12]], '#DCE6FF', 7); text(ctx, `${params.voltage} V`, bx, top - 40, { size: 15, weight: 800, color: colors.yellow });
            const [y, bh] = [h * 0.4, h * 0.36]; rect(ctx, l - 6, y, r - l + 12, bh, '#1C2547', { radius: 14, stroke: tint, lineWidth: 5 }); const [cols, rows] = [w > 560 ? 9 : 6, 3];
            for (let c = 0; c < cols; c++) for (let q = 0; q < rows; q++) { const [ax, ay] = [l + ((c + 0.5) / cols) * (r - l), y + ((q + 0.5) / rows) * bh]; circle(ctx, ax, ay, 14, tint); text(ctx, k ? '+' : '', ax, ay, { size: 16, weight: 800, color: '#10142A' }); if (!k) { const a = clock * 3 + c + q * 2; circle(ctx, ax, ay, 21, null, 'rgba(127, 227, 255, .3)', 1); circle(ctx, ax + Math.cos(a) * 21 - params.voltage * 0.35, ay + Math.sin(a) * 21, 5, colors.cyan); } }
            if (k) for (let i = 0; i < 12 + k * 26; i++) { const px = l + 10 + ((((i * 0.7549 - drift) % 1) + 1) % 1) * (r - l - 20); circle(ctx, px + Math.sin(clock * 7 + i) * 6, y + 12 + ((i * 0.5698) % 1) * (bh - 24) + Math.cos(clock * 8 + i * 2) * 6, 5, colors.cyan); } text(ctx, optionLabel('material'), w * 0.42, h - 38, { size: 17, weight: 800 });
        },
    };
};
