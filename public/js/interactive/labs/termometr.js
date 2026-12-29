/** Uch harorat shkalasi yonma-yon: Selsiy, Kelvin, Farengeyt. */
const MARKS = [-273, -196, -89, 0, 36.6, 100, 180];
export default ({ params, labels, readout, info, format, text, line, circle, rect, colors }) => {
    let [clock, level] = [0, params.celsius];
    const refresh = () => { const c = params.celsius; readout('celsius', `${format(c, 1)} °C`); readout('kelvin', `${format(c + 273, 1)} K`); readout('fahrenheit', `${format(c * 1.8 + 32, 1)} °F`); const near = MARKS.reduce((best, v, i) => (Math.abs(v - c) < Math.abs(MARKS[best] - c) ? i : best), 0); info(`${format(MARKS[near], 1)} °C`, labels.marks[near]); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; level += (params.celsius - level) * Math.min(1, dt * 5); },
        draw(ctx, w, h) {
            const [top, bottom] = [48, h - 92]; const at = (c) => bottom - ((c + 273) / 473) * (bottom - top); const hue = 220 - Math.max(0, Math.min(1, (level + 50) / 200)) * 220;
            [['°C', (c) => c], ['K', (c) => c + 273], ['°F', (c) => c * 1.8 + 32]].forEach(([name, turn], i) => {
                const x = w * (0.2 + i * 0.27); rect(ctx, x - 9, top - 14, 18, bottom - top + 24, 'rgba(255, 255, 255, .13)', { radius: 9, stroke: '#C9D3F5' }); circle(ctx, x, bottom + 22, 20, `hsl(${hue}, 80%, 58%)`, '#C9D3F5', 2); rect(ctx, x - 5, at(level), 10, bottom + 12 - at(level), `hsl(${hue}, 80%, 58%)`);
                [-273, -200, -100, 0, 100, 200].forEach((c) => { line(ctx, [[x + 10, at(c)], [x + 18, at(c)]], colors.axis, 2); text(ctx, format(turn(c), 0), x + 22, at(c), { size: 11.5, align: 'left', color: c === 0 ? colors.cyan : c === 100 ? colors.red : colors.muted }); });
                text(ctx, name, x, 20, { size: 18, weight: 800, color: colors.yellow }); circle(ctx, x, at(level), 5 + Math.sin(clock * 5), '#FFFFFF');
            });
            line(ctx, [[14, at(level)], [w - 14, at(level)]], 'rgba(255, 209, 92, .5)', 1.5, [5, 5]);
        },
    };
};
