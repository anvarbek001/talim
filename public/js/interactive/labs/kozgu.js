/** Yorug'likning qaytishi: yassi, botiq va qavariq ko'zguda tasvir. */
export default function mirrors({ params, labels, readout, format, colors, line, circle, text, arrow, set }) {
    const center = () => (params.kind === 'flat' ? 0.5 : 0.62);
    const F = () => (params.kind === 'flat' ? Infinity : params.kind === 'concave' ? params.focus : -params.focus);
    function image() { const f = F(); const d = params.distance; if (f === Infinity) return { at: -d, scale: 1 }; if (Math.abs(d - f) < 0.6) return null; const at = 1 / (1 / f - 1 / d); return { at, scale: -at / d }; }
    function describe() { const i = image(); readout('where', !i ? labels.far : `${format(Math.abs(i.at), 1)} cm, ${i.at > 0 ? labels.front : labels.behind}`); readout('kind', !i ? '—' : i.at > 0 ? labels.real : labels.virtual); readout('size', !i ? '—' : `${format(Math.abs(i.scale), 2)} × (${i.scale > 0 ? labels.upright : labels.inverted})`); }
    describe();
    return {
        change: describe,
        drag(x, y, width) { set('distance', ((width * center() - x) / (width * (center() - 0.06))) * 60); describe(); },
        draw(ctx, width, height) {
            const mx = width * center();
            const unit = (width * (center() - 0.06)) / 60;
            const y0 = height * 0.48;
            const tall = Math.min(height * 0.16, 9 * unit * 1.6);
            const f = F();
            line(ctx, [[10, y0], [width - 10, y0]], colors.grid, 1.5);
            const bend = params.kind === 'flat' ? 0 : params.kind === 'concave' ? -16 : 16;
            const curve = Array.from({ length: 31 }, (_, i) => { const k = i / 15 - 1; return [mx + bend * k * k, y0 + k * height * 0.36]; });
            line(ctx, curve, '#DDE4F2', 5);
            curve.filter((_, i) => i % 3 === 0).forEach(([x, y]) => line(ctx, [[x + 3, y], [x + 11, y - 7]], '#5A6385', 2));
            if (f !== Infinity) { [[f, 'F'], [2 * f, '2F']].forEach(([d, name]) => { const x = mx - d * unit; if (x > 6 && x < width - 6) { circle(ctx, x, y0, 4, colors.yellow); text(ctx, name, x, y0 + 16, { size: 12, color: colors.yellow }); } }); }
            const ox = mx - params.distance * unit;
            const top = y0 - tall;
            const candle = (x, scale, ghost) => { ctx.globalAlpha = ghost ? 0.55 : 1; arrow(ctx, x, y0, x, y0 - tall * scale, ghost ? colors.purple : colors.green, 5); ctx.globalAlpha = 1; };
            const i = image();
            // Ikki nur: o'qqa parallel va ko'zgu markaziga
            const hits = [y0 - tall, y0];
            hits.forEach((hy, n) => {
                const color = n ? colors.orange : colors.cyan;
                line(ctx, [[ox, top], [mx, hy]], color, 2);
                let slope;
                if (f === Infinity) slope = n ? (y0 - top) / (mx - ox) : 0; else if (n) slope = (y0 - top) / (mx - ox); else slope = (y0 - hy) / (f * unit);
                const reach = mx - 8;
                line(ctx, [[mx, hy], [mx - reach, hy + slope * reach]], color, 2);
                if (i && i.at < 0) line(ctx, [[mx, hy], [mx - i.at * unit, hy + slope * i.at * unit]], color, 1.3, [5, 5]);
            });
            candle(ox, 1, false);
            if (i) { const ix = mx - i.at * unit; if (ix > -40 && ix < width + 60) candle(ix, Math.max(-2.6, Math.min(2.6, i.scale)), true); }
            text(ctx, labels.object, ox, y0 + 34, { size: 12, color: colors.green });
        },
    };
}
