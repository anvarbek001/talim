/** O'nli sanoq sistemasi: sonning har bir raqami xonasiga qarab bloklar bilan ko'rsatiladi. */
export default ({ params, labels, readout, info, text, line, rect, shape, colors }) => {
    let grown = 0; const digits = () => String(params.number).padStart(4, '0').split('').map(Number);
    const refresh = () => { const list = digits(); const parts = list.map((d, i) => d * 10 ** (3 - i)).filter(Boolean); readout('sum', parts.length ? parts.join(' + ') : '0'); readout('count', String(params.number).length); readout('next', params.number + 1); info(String(params.number), params.number ? labels.note : labels.zero); }; refresh();
    return {
        change() { grown = 0; refresh(); },
        step(dt) { grown = Math.min(1, grown + dt * 1.2); },
        draw(ctx, w, h) {
            const tints = [colors.purple, colors.blue, colors.green, colors.yellow]; const col = w / 4; const [top, low] = [h * 0.12, h * 0.68]; const s = Math.min(col * 0.075, (low - top) / 26);
            digits().forEach((d, i) => { const x = col * i; if (i) line(ctx, [[x, top - 20], [x, h * 0.9]], colors.grid, 2); const shown = Math.ceil(d * grown);
                for (let n = 0; n < shown; n++) { const [c, r] = [n % 3, Math.floor(n / 3)];
                    if (i === 3) rect(ctx, x + col / 2 + (c - 1) * s * 3 - s, low - (r + 1) * s * 3, s * 2, s * 2, tints[3], { radius: 3 });
                    else if (i === 2) { const px = x + col / 2 + (n - (d - 1) / 2) * s * 1.35 - s / 2; for (let k = 0; k < 10; k++) rect(ctx, px, low - (k + 1) * s * 2, s, s * 1.8, tints[2], { radius: 2 }); }
                    else { const size = s * 3.6; const [px, py] = [x + col / 2 + (c - 1) * size * 1.15 - size / 2, low - (r + 1) * size * 1.35]; if (i === 0) { shape(ctx, [[px, py], [px + size * 0.25, py - size * 0.25], [px + size * 1.05, py - size * 0.25], [px + size * 1.05, py + size * 0.55], [px + size * 0.8, py + size * 0.8], [px, py + size * 0.8]], '#7F62D9'); rect(ctx, px, py, size * 0.8, size * 0.8, tints[0]); } else rect(ctx, px, py, size, size, tints[1], { radius: 2 }); for (let k = 1; k < 5; k++) { const e = (i === 0 ? size * 0.8 : size) * (k / 5); const m = i === 0 ? size * 0.8 : size; line(ctx, [[px + e, py], [px + e, py + m]], 'rgba(16, 20, 42, .35)', 1); line(ctx, [[px, py + e], [px + m, py + e]], 'rgba(16, 20, 42, .35)', 1); } }
                }
                text(ctx, d, x + col / 2, h * 0.78, { size: Math.min(44, h * 0.1), weight: 800, color: tints[i] }); text(ctx, labels.places[i], x + col / 2, h * 0.87, { size: Math.min(15, col * 0.15), color: colors.muted });
            });
        },
    };
};
