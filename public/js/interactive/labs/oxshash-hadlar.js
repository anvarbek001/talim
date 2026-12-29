/** O'xshash hadlar: bir xil harfli plitkalar yig'iladi, qarama-qarshi ishoralilari yo'qoladi. */
export default ({ params, labels, readout, info, format, text, rect, colors }) => {
    let clock = 0; const term = (n, x, first) => (n === 0 ? '' : `${n < 0 ? (first ? '−' : ' − ') : first ? '' : ' + '}${x && Math.abs(n) === 1 ? '' : Math.abs(n)}${x}`); const line2 = (list) => { let s = ''; list.forEach(([n, x]) => { s += term(n, x, !s); }); return s || '0'; };
    const refresh = () => { const { a, b, c, d } = params; readout('before', line2([[a, 'x'], [c, ''], [b, 'x'], [d, '']])); readout('after', line2([[a + b, 'x'], [c + d, '']])); readout('check', format(a * 2 + c + b * 2 + d)); info(`(${a} ${b < 0 ? '−' : '+'} ${Math.abs(b)})x = ${a + b}x`, labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock = (clock + dt) % 8; },
        draw(ctx, w, h) {
            const { a, b, c, d } = params; const k = Math.max(0, Math.min(1, (clock - 1.6) / 1.4)); const gone = Math.max(0, Math.min(1, (clock - 3.4) / 0.8)); const u = Math.min(w * 0.05, h * 0.062, 34); const tile = (x, y, long, plus, alpha) => { ctx.globalAlpha = alpha; rect(ctx, x, y, u * 0.86, long ? u * 2.6 : u * 0.86, plus ? (long ? colors.blue : colors.yellow) : colors.red, { radius: 5 }); text(ctx, long ? (plus ? 'x' : '−x') : plus ? '1' : '−1', x + u * 0.43, y + (long ? u * 1.3 : u * 0.43), { size: u * 0.5, weight: 800, color: '#10142A' }); ctx.globalAlpha = 1; };
            const heap = (n1, n2, long, y) => { const kill = Math.sign(n1) !== Math.sign(n2) ? Math.min(Math.abs(n1), Math.abs(n2)) : 0; const same = !kill; const [l, m] = [w * 0.08, w * 0.56]; for (let i = 0; i < Math.abs(n1); i++) tile(l + i * u, y, long, n1 > 0, i >= Math.abs(n1) - kill ? 1 - gone : 1); for (let i = 0; i < Math.abs(n2); i++) { const goal = same ? l + (Math.abs(n1) + i) * u : l + (Math.abs(n1) - 1 - i) * u + (i >= kill ? (i - kill + 1) * u * 1 + kill * u - u : 0); const down = same || i >= kill ? 0 : u * 0.35; tile(m + i * u + (goal - m - i * u) * k, y + down * k, long, n2 > 0, i < kill ? 1 - gone : 1); } };
            heap(a, b, true, h * 0.22); heap(c, d, false, h * 0.55); text(ctx, line2([[a, 'x'], [c, ''], [b, 'x'], [d, '']]), w * 0.5, h * 0.1, { size: Math.min(25, w * 0.058), weight: 800 }); if (gone > 0.5) text(ctx, `= ${line2([[a + b, 'x'], [c + d, '']])}`, w * 0.42, h * 0.78, { size: 28, weight: 800, color: colors.yellow });
        },
    };
};
