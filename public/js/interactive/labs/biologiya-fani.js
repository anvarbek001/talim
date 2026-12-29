/** Biologiya va uning tarmoqlari: har bir tarmoq nimani o'rganishi. */
export default ({ params, labels, readout, info, optionLabel, text, line, circle, note, colors }) => {
    let [clock, now] = [0, 0]; const list = () => labels.fields[params.branch]; const refresh = () => { const [, name, about] = list()[now]; readout('studies', optionLabel('branch')); readout('now', name); info(name, about); }; refresh();
    return {
        change() { clock = 0; now = 0; refresh(); },
        step(dt) { clock += dt; const next = Math.floor(clock / 2.6) % list().length; if (next !== now) { now = next; refresh(); } },
        draw(ctx, w, h) {
            const items = list(); const [cx, cy] = [w * 0.5, h * 0.46]; const [rx, ry] = [Math.min(w * 0.36, 300), h * 0.33]; const unit = Math.min(w * 0.13, h * 0.13, 58); items.forEach(([icon], i) => { const t = -Math.PI / 2 + (i / items.length) * Math.PI * 2 + Math.sin(clock * 0.5) * 0.08; const [x, y] = [cx + Math.cos(t) * rx, cy + Math.sin(t) * ry]; const on = i === now; line(ctx, [[cx, cy], [x, y]], on ? colors.yellow : 'rgba(142, 153, 199, .35)', on ? 4 : 2, on ? [] : [6, 6]); if (on) { const p = (clock * 0.9) % 1; circle(ctx, cx + (x - cx) * p, cy + (y - cy) * p, 6, colors.yellow); } circle(ctx, x, y, unit * (on ? 0.92 + Math.sin(clock * 5) * 0.03 : 0.72), on ? '#4A5FC4' : 'rgba(45, 56, 100, .95)', on ? colors.yellow : '#56659E', on ? 4 : 2); text(ctx, icon, x, y + 2, { size: unit * (on ? 0.95 : 0.7) }); }); circle(ctx, cx, cy, unit * 1.02, '#1E5B46', colors.green, 4); text(ctx, labels.centre[params.branch], cx, cy + 2, { size: unit * 1.05 }); note(ctx, items[now][1], w * 0.45, h * 0.93, w * 0.72, { size: 20, weight: 800, color: colors.yellow });
        },
    };
};
