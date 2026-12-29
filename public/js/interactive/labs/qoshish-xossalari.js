/** Qo'shishning o'rin almashtirish va guruhlash xossalari: ustunchalar joyini almashtiradi, yig'indi o'zgarmaydi. */
export default ({ params, labels, readout, info, text, line, rect, colors }) => {
    let [clock, swap] = [0, 0]; const total = () => params.a + params.b + params.c; const refresh = () => { const { a, b, c } = params; readout('first', params.law === 'swap' ? `${a} + ${b} = ${a + b}` : `(${a} + ${b}) + ${c} = ${total()}`); readout('second', params.law === 'swap' ? `${b} + ${a} = ${a + b}` : `${a} + (${b} + ${c}) = ${total()}`); info(params.law === 'swap' ? 'a + b = b + a' : '(a + b) + c = a + (b + c)', labels.notes[params.law]); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; const goal = clock % 6 > 3 ? 1 : 0; swap += (goal - swap) * Math.min(1, dt * 3); },
        draw(ctx, w, h) {
            const { a, b, c } = params; const three = params.law === 'group'; const all = three ? a + b + c : a + b; const u = (w * 0.86) / Math.max(all, 12); const [x0, y, tall] = [w * 0.07, h * 0.34, Math.min(70, h * 0.15)]; const block = (n, x, py, tint, name) => { for (let i = 0; i < n; i++) rect(ctx, x + i * u + 1, py, u - 2, tall, tint, { radius: 3 }); text(ctx, name, x + (n * u) / 2, py + tall / 2, { size: Math.min(26, tall * 0.5), weight: 800, color: '#10142A' }); };
            const lift = Math.sin(swap * Math.PI) * tall * 1.2;
            if (!three) { block(a, x0 + swap * b * u, y - lift, colors.blue, a); block(b, x0 + (1 - swap) * a * u, y + lift, colors.orange, b); } else { const gap = 26; const near = swap; block(a, x0 - gap * near * 0.5, y, colors.blue, a); block(b, x0 + a * u + 0, y, colors.orange, b); block(c, x0 + (a + b) * u + gap * (1 - near) * 0.5, y, colors.green, c); const [l, r] = near < 0.5 ? [x0, x0 + (a + b) * u] : [x0 + a * u, x0 + (a + b + c) * u]; ctx.globalAlpha = Math.abs(near - 0.5) * 2; rect(ctx, l - 5, y - 9, r - l + 10, tall + 18, null, { radius: 10, stroke: colors.yellow, lineWidth: 4 }); ctx.globalAlpha = 1; }
            const ly = h * 0.66; line(ctx, [[x0, ly - 10], [x0, ly], [x0 + all * u, ly], [x0 + all * u, ly - 10]], colors.yellow, 3); text(ctx, all, x0 + (all * u) / 2, ly + 28, { size: 34, weight: 800, color: colors.yellow }); const shown = three ? (swap < 0.5 ? `(${a} + ${b}) + ${c}` : `${a} + (${b} + ${c})`) : swap < 0.5 ? `${a} + ${b}` : `${b} + ${a}`; text(ctx, shown, w / 2, h * 0.09, { size: 25, weight: 800 });
        },
    };
};
