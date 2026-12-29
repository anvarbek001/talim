/** Gazlarning nisbiy zichligi: havodan yengil gazli shar ko'tariladi, og'iri tushadi. */
const GAS = { H2: 2, He: 4, CH4: 16, NH3: 17, N2: 28, O2: 32, CO2: 44, Cl2: 71 };
export default ({ params, labels, readout, info, format, formula, circle, line, rect, text, arrow, colors }) => {
    let [clock, y, v] = [0, 0.5, 0];
    const refresh = () => {
        const m = GAS[params.gas];
        readout('molar', `${m} g/mol`);
        readout('density', `${format(m / 22.4)} g/L`);
        readout('hydrogen', format(m / 2, 1));
        readout('air', format(m / 29));
        info(`${formula(params.gas)}: D = ${m} / 29 = ${format(m / 29)}`, m < 28 ? labels.up : m > 30 ? labels.down : labels.same);
    };
    refresh();
    return {
        change() { y = 0.5; v = 0; refresh(); },
        step(dt) { clock += dt; const force = (GAS[params.gas] - 29) / 29; v += (force * 0.24 - v * 1.4) * dt; y = Math.min(0.94, Math.max(0.06, y + v * dt * 2)); },
        draw(ctx, w, h) {
            const r = Math.min(w * 0.13, h * 0.14);
            const top = 24 + r;
            const floor = h - 60 - r;
            const [x, cy] = [w * 0.42 + Math.sin(clock) * 8, top + (floor - top) * y];
            for (let i = 0; i < 40; i++) circle(ctx, ((i * 0.7549 + clock * 0.012 * (1 + (i % 3))) % 1) * w, ((i * 0.5698 + Math.sin(clock * 0.4 + i) * 0.02) % 1) * (h - 70), 4, i % 5 ? 'rgba(108, 139, 255, .34)' : 'rgba(255, 95, 107, .38)');
            rect(ctx, 0, h - 52, w, 5, '#5F8F5F');
            line(ctx, [[x, cy + r + 8], [x + Math.sin(clock * 2) * 6, cy + r + 30], [x, cy + r + 48]], '#C9D3F5', 1.5);
            const tint = `hsl(${GAS[params.gas] * 3 + 200}, 75%, 66%)`;
            ctx.globalAlpha = 0.82; circle(ctx, x, cy, r, tint); ctx.globalAlpha = 1;
            circle(ctx, x - r * 0.36, cy - r * 0.4, r * 0.16, 'rgba(255, 255, 255, .65)');
            text(ctx, formula(params.gas), x, cy, { size: r * 0.52, weight: 800, color: '#10142A' });
            const m = GAS[params.gas];
            const px = w * 0.72;
            const scale = (h * 0.2) / 71;
            arrow(ctx, px, h * 0.42, px, h * 0.42 - 29 * scale * 1.6, colors.green, 5);
            arrow(ctx, px + 34, h * 0.42, px + 34, h * 0.42 + m * scale * 1.6, colors.red, 5);
            text(ctx, labels.push, px + 10, h * 0.42 - 29 * scale * 1.6 - 14, { size: 12.5, color: colors.green });
            text(ctx, labels.weight, px + 34, h * 0.42 + m * scale * 1.6 + 15, { size: 12.5, color: colors.red });
        },
    };
};
