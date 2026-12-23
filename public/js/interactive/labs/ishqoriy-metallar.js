/** Ishqoriy metallar suv bilan: guruhda pastga qarab faollik ortadi. */
export default function alkali({ params, labels, readout, colors, line, circle, text, rect, flame, ball, atoms: ATOMS }) {
    const DATA = {
        Li: { shells: 2, melt: 180, speed: 0.12, ring: '#E8ECFF' }, Na: { shells: 3, melt: 98, speed: 0.22, ring: '#FFD15C' }, K: { shells: 4, melt: 63, speed: 0.4, fire: '#C79BFF' },
        Rb: { shells: 5, melt: 39, speed: 0.8, fire: '#FF7AA8', blast: true }, Cs: { shells: 6, melt: 28, speed: 1.4, fire: '#7FB2FF', blast: true }, Ca: { shells: 4, melt: 842, speed: 0.09, sinks: true },
    };
    let clock = 0;
    let life = 1;
    let boom = 0;
    let pink = 0;
    const describe = () => { const m = params.metal; const item = DATA[m]; readout('equation', m === 'Ca' ? 'Ca + 2H₂O = Ca(OH)₂ + H₂↑' : `2${m} + 2H₂O = 2${m}OH + H₂↑`); readout('shells', String(item.shells)); readout('melting', `${item.melt} °C`); readout('look', labels[m]); };
    const restart = () => { life = 1; pink = 0; boom = 0; describe(); };
    describe();
    return {
        change: restart, action: restart,
        step(dt) { clock += dt; const item = DATA[params.metal]; boom = Math.max(0, boom - dt); if (life > 0) { life -= dt * item.speed; pink = Math.min(1, pink + dt * item.speed * 1.1); if (item.blast && life < 0.75 && life > 0) { boom = 1; life = 0; pink = 1; } } },
        draw(ctx, width, height) {
            const item = DATA[params.metal];
            const w = Math.min(width * 0.8, height * 1.1);
            const [x, top, h] = [width / 2 - w / 2, height * 0.42, height * 0.34];
            const mix = (a, b) => Math.round(a + (b - a) * pink);
            rect(ctx, x, top, w, h, params.indicator ? `rgba(${mix(90, 236)}, ${mix(169, 60)}, ${mix(255, 150)}, .5)` : 'rgba(90, 169, 255, .4)', { radius: [0, 0, 14, 14] });
            line(ctx, [[x, top - 26], [x, top + h - 12], [x + 12, top + h], [x + w - 12, top + h], [x + w, top + h - 12], [x + w, top - 26]], 'rgba(214, 224, 255, .8)', 3);
            const mx = width / 2 + (item.sinks ? 0 : Math.sin(clock * 1.7) * w * 0.3);
            const my = item.sinks ? top + h - 16 : top - 5;
            const r = 5 + 13 * Math.sqrt(Math.max(0, life));
            if (life > 0) {
                for (let i = 0; i < 16; i++) { const k = (clock * 0.9 + i / 16) % 1; const side = Math.sin(i * 5) * 26 * k; circle(ctx, mx + side, item.sinks ? my - k * (h + 10) : my - k * 46, 2 + k * 3, `rgba(255, 255, 255, ${0.7 * (1 - k)})`); }
                if (item.fire) flame(ctx, mx, my, 62, clock, item.fire);
                ball(ctx, mx, my, r, '#DDE4F2');
                text(ctx, params.metal, mx, my, { size: Math.max(9, r * 0.8), color: '#10142A', weight: 800 });
                if (!item.sinks) text(ctx, 'H₂', mx + 30, my - 34, { size: 13, color: colors.muted });
            }
            if (boom) { ctx.globalAlpha = boom; circle(ctx, width / 2, top - 6, 40 + (1 - boom) * 130, `${item.fire}99`); for (let i = 0; i < 22; i++) { const a = -Math.PI * (i / 21); const d = (1 - boom) * height * 0.5; circle(ctx, width / 2 + Math.cos(a) * d, top + Math.sin(a) * d * 0.8, 5, colors.yellow); } ctx.globalAlpha = 1; }
            // Atom kattaligi: qobiqlar soni
            const [ax, ay] = [width * 0.16, height * 0.17];
            const unit = Math.min(height * 0.024, width * 0.022);
            circle(ctx, ax, ay, 4, colors.red);
            for (let k = 1; k <= item.shells; k++) circle(ctx, ax, ay, unit * k + 3, null, 'rgba(127, 227, 255, .5)', 1.2);
            const outer = unit * item.shells + 3;
            (params.metal === 'Ca' ? [0, Math.PI] : [0]).forEach((a) => circle(ctx, ax + Math.cos(clock + a) * outer, ay + Math.sin(clock + a) * outer, 4, colors.cyan));
            text(ctx, labels.outer, ax + Math.max(outer, 50) + 14, ay, { align: 'left', size: 12, color: colors.muted });
            if (life <= 0 && !boom) text(ctx, labels.finished, width / 2, top + h / 2, { size: 13 });
        },
    };
}
