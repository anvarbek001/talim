/** Qisqa ko'paytirish formulalari yuzalar orqali. */
export default function identities({ params, labels, readout, format, colors, line, text, rect, note }) {
    let k = 0;
    let way = 1;
    const low = () => Math.min(params.a - 0.5, params.b);
    function describe() {
        const a = params.a; const b = params.formula === 'sum' ? params.b : low();
        const rows = { sum: ['(a + b)² = a² + 2ab + b²', a * a, 2 * a * b, b * b, (a + b) ** 2], difference: ['(a − b)² = a² − 2ab + b²', a * a, -2 * a * b, b * b, (a - b) ** 2], squares: ['a² − b² = (a − b)(a + b)', a * a, null, -b * b, a * a - b * b] }[params.formula];
        readout('formula', rows[0]); readout('parts', rows.slice(1, 4).filter((v) => v !== null).map((v, i) => (i && v >= 0 ? `+ ${format(v)}` : v < 0 ? `− ${format(-v)}` : format(v))).join(' ')); readout('result', format(rows[4]));
        readout('sides', `a = ${format(a)}, b = ${format(b)}`);
    }
    describe();
    const cell = (ctx, x, y, w, h, color, name) => { rect(ctx, x, y, w, h, color, { stroke: '#10142A', lineWidth: 2 }); if (Math.min(w, h) > 16) text(ctx, name, x + w / 2, y + h / 2, { size: Math.min(20, 9 + Math.min(w, h) * 0.12), color: '#10142A', weight: 800 }); };
    return {
        change() { describe(); },
        action() { k = 0; way = 1; },
        step(dt) { k += dt * 0.35 * way; if (k > 1.6) way = -1; if (k < -0.4) way = 1; },
        draw(ctx, width, height) {
            const a = params.a; const b = params.formula === 'sum' ? params.b : low();
            const move = Math.min(1, Math.max(0, k)); const ease = move * move * (3 - 2 * move);
            const room = Math.min(width - 60, height - 110);
            if (params.formula === 'sum') {
                const u = (room * 0.88) / (a + b); const gap = (1 - ease) * room * 0.1;
                const x = (width - room) / 2 + 6; const y = 38;
                cell(ctx, x, y, a * u, a * u, colors.blue, 'a²'); cell(ctx, x + a * u + gap, y, b * u, a * u, colors.yellow, 'ab'); cell(ctx, x, y + a * u + gap, a * u, b * u, colors.yellow, 'ab'); cell(ctx, x + a * u + gap, y + a * u + gap, b * u, b * u, colors.red, 'b²');
                text(ctx, 'a', x + (a * u) / 2, y - 14, { size: 15 }); text(ctx, 'b', x + a * u + gap + (b * u) / 2, y - 14, { size: 15 }); text(ctx, 'a', x - 14, y + (a * u) / 2, { size: 15 }); text(ctx, 'b', x - 14, y + a * u + gap + (b * u) / 2, { size: 15 });
            } else if (params.formula === 'difference') {
                const u = room / a; const x = (width - room) / 2 + 6; const y = 38; const c = (a - b) * u;
                cell(ctx, x, y, a * u, a * u, 'rgba(90, 169, 255, .25)', '');
                ctx.globalAlpha = 1 - ease * 0.8; cell(ctx, x + c, y, b * u, a * u, colors.yellow, 'ab'); cell(ctx, x, y + c, a * u, b * u, 'rgba(255, 159, 85, .8)', ''); cell(ctx, x + c, y + c, b * u, b * u, colors.red, 'b²'); ctx.globalAlpha = 1;
                cell(ctx, x, y, c, c, colors.green, '(a−b)²');
                text(ctx, 'a − b', x + c / 2, y - 14, { size: 14 }); text(ctx, 'b', x + c + (b * u) / 2, y - 14, { size: 15 }); text(ctx, 'a', x - 14, y + (a * u) / 2, { size: 15 });
            } else {
                const u = Math.min((width - 40) / (a + b), (height - 120) / a); const x = (width - (a + b) * u) / 2; const y = 40; const c = (a - b) * u;
                // Yuqori a×(a−b) tasma joyida, pastdagi b×(a−b) bo'lak o'ngga buriladi
                cell(ctx, x, y, a * u, c, colors.blue, 'a(a−b)');
                rect(ctx, x + c, y + c, b * u, b * u, null, { stroke: colors.red, lineWidth: 1.5 }); text(ctx, '− b²', x + c + (b * u) / 2, y + c + (b * u) / 2, { color: colors.red, size: 15 });
                const [fx, fy] = [x + c / 2, y + c + (b * u) / 2]; const [tx, ty] = [x + a * u + (b * u) / 2, y + c / 2];
                ctx.save(); ctx.translate(fx + (tx - fx) * ease, fy + (ty - fy) * ease - Math.sin(ease * Math.PI) * -20); ctx.rotate((ease * Math.PI) / 2); rect(ctx, -c / 2, (-b * u) / 2, c, b * u, colors.green, { stroke: '#10142A' }); ctx.restore();
                text(ctx, `(a + b) = ${format(a + b)}`, x + ((a + b) * u) / 2, y - 14, { size: 13, color: colors.muted });
                line(ctx, [[x, y - 5], [x + (a + b) * u, y - 5]], colors.axis, 1.5);
            }
            note(ctx, labels[params.formula], 18, height - 42, width - 130, { align: 'left', color: colors.text });
        },
    };
}
