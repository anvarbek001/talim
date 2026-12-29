/** Ulushlar va oddiy kasrlar: butun teng bo'laklarga bo'linadi, bir nechtasi olinadi. */
export default ({ params, labels, readout, info, format, line, circle, rect, note, fraction, colors }) => {
    let clock = 0; const n = () => Math.min(params.top, params.bottom); const refresh = () => { const { bottom } = params; readout('fraction', `${n()}/${bottom}`); readout('rest', `${bottom - n()}/${bottom}`); readout('share', `${format((n() / bottom) * 100, 1)}%`); info(`${n()}/${bottom}`, n() === bottom ? labels.whole : labels.note); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const d = params.bottom; const [cx, cy, r] = [w * 0.36, h * 0.4, Math.min(w * 0.27, h * 0.31)]; const cut = Math.min(d, clock * d * 0.8); const pull = Math.max(0, Math.min(1, clock - 1.6)) * r * 0.16; for (let i = 0; i < d; i++) { const [a, b] = [(i / d) * Math.PI * 2 - Math.PI / 2, ((i + 1) / d) * Math.PI * 2 - Math.PI / 2]; const taken = i < n(); const m = (a + b) / 2; const [x, y] = [cx + (taken && d > 1 ? Math.cos(m) * pull : 0), cy + (taken && d > 1 ? Math.sin(m) * pull : 0)]; const slice = (radius, fill) => { ctx.beginPath(); ctx.moveTo(x, y); ctx.arc(x, y, radius, a, b); ctx.closePath(); ctx.fillStyle = fill; ctx.fill(); }; slice(r, taken ? '#C9762F' : '#5B5F7E'); slice(r * 0.9, taken ? '#FFC94D' : '#7A7F9F'); for (let k = 0; k < 3; k++) { const q = a + (b - a) * (0.25 + k * 0.25); const s = r * (0.45 + (k % 2) * 0.25); if (d <= 8) circle(ctx, x + Math.cos(q) * s, y + Math.sin(q) * s, r * 0.055, taken ? '#D8412F' : '#5B5F7E'); } if (i < cut) line(ctx, [[x, y], [x + Math.cos(a) * r, y + Math.sin(a) * r]], '#10142A', 3); }
            fraction(ctx, n(), d, w * 0.8, h * 0.36, { size: Math.min(58, w * 0.1), color: colors.yellow }); note(ctx, labels.top, w * 0.8, h * 0.13, w * 0.34, { size: 13 }); note(ctx, labels.bottom, w * 0.8, h * 0.56, w * 0.34, { size: 13 }); const [bx, bw, by] = [w * 0.06, w * 0.7, h * 0.82]; for (let i = 0; i < d; i++) rect(ctx, bx + (i * bw) / d + 1, by, bw / d - 2, 30, i < n() ? colors.yellow : 'rgba(142, 153, 199, .3)', { radius: 4 });
        },
    };
};
