/** Quvvat: ikki kran bir xil ishni turli vaqtda bajaradi. */
export default ({ params, labels, readout, info, format, text, line, rect, colors }) => {
    let [clock, rest] = [0, 0];
    const work = () => params.mass * 9.81 * params.height;
    const refresh = () => { readout('work', `${format(work() / 1000, 1)} kJ`); readout('first', `${format(work() / params.time1 / 1000, 2)} kW`); readout('second', `${format(work() / params.time2 / 1000, 2)} kW`); const same = params.time1 === params.time2; info('N = A / t', same ? labels.same : params.time1 < params.time2 ? labels.first : labels.second); };
    refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { const most = Math.max(params.time1, params.time2); if (clock < most) clock = Math.min(most, clock + dt * 3); else if ((rest += dt) > 2) [clock, rest] = [0, 0]; },
        draw(ctx, w, h) {
            const base = h - 74; const top = 58; const rise = (base - top - 60) * (0.25 + 0.75 * (params.height / 30));
            [[w * 0.27, params.time1, colors.green, 1], [w * 0.72, params.time2, colors.orange, 2]].forEach(([x, time, tint, n]) => {
                const k = Math.min(1, clock / time); const y = base - k * rise; const arm = w * 0.15;
                line(ctx, [[x + arm, base], [x + arm, 36]], '#E0B23F', 9); line(ctx, [[x + arm + 14, 36], [x - 12, 36]], '#E0B23F', 8); for (let i = 0; i < 9; i++) line(ctx, [[x + arm - 4, 44 + i * ((base - 44) / 9)], [x + arm + 4, 44 + (i + 1) * ((base - 44) / 9)]], '#8E6E1E', 2);
                line(ctx, [[x, 38], [x, y - 40]], '#DCE6FF', 2); rect(ctx, x - 30, y - 40, 60, 40, tint, { radius: 5 }); text(ctx, `${params.mass} kg`, x, y - 20, { size: 13, color: '#10142A', weight: 800 });
                line(ctx, [[x - 44, base - rise - 40], [x + 40, base - rise - 40]], colors.muted, 1.5, [5, 5]); text(ctx, `${n}: ${format(Math.min(clock, time), 1)} s`, x, base + 24, { size: 16, weight: 800, color: tint });
                if (k >= 1) text(ctx, `${format(work() / time / 1000, 2)} kW`, x, base + 46, { size: 15, weight: 800 });
            });
            rect(ctx, 0, base, w, 7, '#6B7596');
        },
    };
};
