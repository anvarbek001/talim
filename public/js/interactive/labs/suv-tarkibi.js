/** Suvning hosil bo'lishi: vodorod va kislorod hajmlari 2 : 1 nisbatda birikadi. */
export default function water({ params, labels, readout, format, colors, line, circle, text, rect, swarm, molecule }) {
    let clock = 0;
    let fired = 0;
    let state = null;
    const gas = swarm(60);
    const reset = () => { fired = 0; state = null; describe(); };
    const result = () => { const used = Math.min(params.hydrogen / 2, params.oxygen); return { used, h: params.hydrogen - used * 2, o: params.oxygen - used }; };
    function describe() {
        const { used, h, o } = result();
        readout('ratio', `${params.hydrogen} : ${params.oxygen}`);
        readout('left', !state ? '—' : h > 0.01 ? `H₂, ${format(h)} ml` : o > 0.01 ? `O₂, ${format(o)} ml` : labels.nothing);
        readout('water', state ? `${format((used * 2 * 18) / 22.4, 1)} mg` : '—');
    }
    describe();
    const MOLECULES = { h: [['H', -0.55, 0], ['H', 0.55, 0]], o: [['O', -0.7, 0], ['O', 0.7, 0]], w: [['O', 0, 0], ['H', -0.85, 0.7], ['H', 0.85, 0.7]] };
    return {
        change: reset,
        action(id) { if (id === 'spark' && !state) { fired = 1; state = result(); describe(); } else if (id === 'again') reset(); },
        step(dt) { clock += dt; fired = Math.max(0, fired - dt * 0.8); gas.step(dt, state ? 0.2 : 0.3); },
        draw(ctx, width, height) {
            const now = state ?? { h: params.hydrogen, o: params.oxygen, used: 0 };
            const total = now.h + now.o;
            const [w, top, bottom] = [Math.min(150, width * 0.36), 24, height - 74];
            const x = width * 0.36;
            const unit = (bottom - top - 20) / 60;
            const gasHigh = total * unit;
            const extra = fired * 18 * Math.sin(clock * 40);
            rect(ctx, x - w / 2, top + gasHigh + extra, w, bottom - top - gasHigh - extra, 'rgba(90, 169, 255, .45)');
            line(ctx, [[x - w / 2, bottom], [x - w / 2, top], [x + w / 2, top], [x + w / 2, bottom]], colors.text, 3);
            for (let v = 10; v <= 60; v += 10) { line(ctx, [[x + w / 2 - 9, top + v * unit], [x + w / 2, top + v * unit]], colors.axis, 1.5); text(ctx, `${v}`, x + w / 2 + 14, top + v * unit, { size: 11, color: colors.muted }); }
            rect(ctx, x - w / 2 - 26, bottom - 24, w + 52, 34, 'rgba(90, 169, 255, .3)', { radius: 6 });
            const count = Math.round(total);
            if (gasHigh > 14) gas.each([x - w / 2 + 11, top + 9, w - 22, Math.max(1, gasHigh - 18)], (item, px, py, i) => { if (i < count) molecule(ctx, px, py, 5, i < (count * now.h) / total ? MOLECULES.h : MOLECULES.o, { turn: item.turn, labels: false }); });
            line(ctx, [[x - w / 2 - 10, top + 12], [x - w / 2 + 14, top + 12]], colors.yellow, 3); line(ctx, [[x + w / 2 - 14, top + 12], [x + w / 2 + 10, top + 12]], colors.yellow, 3);
            if (fired) { ctx.globalAlpha = fired; circle(ctx, x, top + 40, 60 * (1.3 - fired) + 20, 'rgba(255, 209, 92, .6)'); ctx.globalAlpha = 1; }
            const side = width * 0.76;
            text(ctx, '2H₂ + O₂ = 2H₂O', side, 30, { size: Math.min(16, width * 0.043), weight: 800 });
            const r = Math.min(15, width * 0.032);
            molecule(ctx, side - r * 3, 74, r, MOLECULES.h); molecule(ctx, side - r * 3, 74 + r * 2, r, MOLECULES.h); molecule(ctx, side + r * 2, 74 + r, r, MOLECULES.o);
            text(ctx, '↓', side, 82 + r * 3.6, { size: 20, color: colors.muted });
            molecule(ctx, side - r * 2.2, 104 + r * 5.6, r, MOLECULES.w); molecule(ctx, side + r * 2.2, 104 + r * 5.6, r, MOLECULES.w);
            text(ctx, state ? labels.done : labels.press, side, 118 + r * 9, { size: 12, color: state ? colors.green : colors.muted });
        },
    };
}
