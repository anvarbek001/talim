/** Yuza birliklari: kattaroq kvadrat ichiga 100 ta kichik kvadrat sig'adi. */
export default ({ params, labels, readout, info, format, text, line, rect, colors }) => {
    let clock = 0; const all = ['cm', 'dm', 'm', 'ar', 'ha', 'km']; const place = () => all.indexOf(params.unit); const refresh = () => { const i = place(); const m2 = 10 ** (i * 2 - 4); readout('side', labels.sides[i]); readout('metres', `${format(m2, 4)} m²`); readout('inside', `100 ${labels.units[i]}`); info(`1 ${labels.units[i + 1]} = 100 ${labels.units[i]}`, labels.notes[i]); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock = (clock + dt) % 9; },
        draw(ctx, w, h) {
            const i = place(); const s = Math.min(w * 0.62, h * 0.66); const [x, y] = [w * 0.5 - s / 2, h * 0.07]; const zoom = Math.max(0, Math.min(1, clock / 1.6)); const u = s / 10; rect(ctx, x, y, s, s, ['#23396B', '#1F4A5E', '#2A5A48', '#3A6B3E', '#4F7A35', '#5C7E3A'][i], { radius: 4 }); const full = Math.min(100, Math.floor(Math.max(0, clock - 1.6) * 24)); for (let n = 0; n < 100; n++) if (n < full) rect(ctx, x + (n % 10) * u + 1, y + Math.floor(n / 10) * u + 1, u - 2, u - 2, 'rgba(255, 209, 92, .55)'); for (let k = 0; k <= 10; k++) { line(ctx, [[x + k * u, y], [x + k * u, y + s]], 'rgba(255, 255, 255, .3)', 1); line(ctx, [[x, y + k * u], [x + s, y + k * u]], 'rgba(255, 255, 255, .3)', 1); }
            const big = u + (s - u) * (1 - zoom); rect(ctx, x, y + s - big, big, big, colors.orange, { radius: 3 }); if (zoom < 0.6) text(ctx, `1 ${labels.units[i]}`, x + big / 2, y + s - big / 2, { size: 24, weight: 800, color: '#10142A' }); text(ctx, labels.sides[i], x + s / 2, y + s + 22, { size: 18, weight: 800, color: colors.cyan }); text(ctx, `${full} ${labels.units[i]}${full === 100 ? ` = 1 ${labels.units[i + 1]}` : ''}`, w * 0.42, h - 32, { size: 23, weight: 800, color: colors.yellow });
        },
    };
};
