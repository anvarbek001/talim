/** Galogenlar: faolroq galogen kamroq faolini tuzidan siqib chiqaradi. */
export default function halogens({ params, labels, readout, colors, text, rect, circle, ball, beaker, atoms: ATOMS }) {
    const ORDER = ['Cl', 'Br', 'I'];
    const LOOK = { Cl: '205, 230, 120', Br: '230, 130, 40', I: '150, 90, 40' };
    let clock = 0;
    let mix = 0;
    const active = () => ORDER.indexOf(params.halogen) < ORDER.indexOf(params.salt);
    const describe = () => { const [h, s] = [params.halogen, params.salt]; readout('equation', active() ? `${h}₂ + 2K${s} = 2K${h} + ${s}₂` : labels.none); readout('electrons', active() ? `2${s}⁻ − 2e⁻ → ${s}₂` : '—'); readout('look', active() ? labels.out[s] : labels.same); readout('state', labels.state[h]); };
    describe();
    return {
        change() { mix = 0; describe(); },
        step(dt) { clock += dt; mix = Math.min(1, mix + dt * 0.3); },
        draw(ctx, width, height) {
            const [h, s] = [params.halogen, params.salt];
            const run = active();
            const w = Math.min(width * 0.42, 210);
            const [x, top, high] = [width * 0.06, height * 0.12, height * 0.58];
            const final = run ? s : h;
            const surface = beaker(ctx, x, top, w, high, 0.7, `rgba(${LOOK[final]}, ${0.12 + mix * 0.55})`);
            for (let i = 0; i < 5; i++) { const k = (clock * 0.5 + i / 5) % 1; if (mix < 0.9) circle(ctx, x + w * 0.5, top - 24 + k * (surface - top + 24), 4, `rgb(${LOOK[h]})`); }
            text(ctx, `${h}₂`, x + w / 2 + 26, top - 12, { size: 14 }); text(ctx, `K${s}`, x + w / 2, top + high + 18, { size: 14 });
            // Elektronning o'tishi yirik ko'rinishda
            const cx = width * 0.74;
            const r = Math.min(30, width * 0.066);
            const p = run ? mix : 0;
            const [y1, y2] = [height * 0.2, height * 0.56];
            [-1, 1].forEach((side) => {
                const wide1 = 0.95 + p * 0.45;
                ball(ctx, cx + side * r * wide1, y1, r * 0.95, ATOMS[h][0], p > 0.6 ? `${h}⁻` : h);
                const wide2 = 1.5 - p * 0.45;
                ball(ctx, cx + side * r * wide2, y2, r * 1.05, ATOMS[s][0], p > 0.6 ? s : `${s}⁻`);
                const jump = Math.min(1, Math.max(0, p * 1.7));
                if (run && jump < 1) circle(ctx, cx + side * r * 1.4, y2 - r + (y1 + r - y2 + r) * jump, 6, colors.cyan, '#fff', 1.5);
            });
            text(ctx, run ? labels.electron : labels.noElectron, cx, (y1 + y2) / 2, { size: 11.5, color: run ? colors.cyan : colors.orange });
            const base = height - 62;
            ORDER.forEach((one, i) => { const bx = 20 + i * Math.min(70, width * 0.17); rect(ctx, bx, base, Math.min(60, width * 0.15), 28, one === h ? colors.purple : one === s ? colors.cyan : 'rgba(142, 153, 199, .16)', { radius: 7 }); text(ctx, one, bx + Math.min(30, width * 0.075), base + 15, { color: one === h || one === s ? '#10142A' : colors.muted, weight: 800 }); });
            text(ctx, labels.weaker, 20, base + 42, { align: 'left', size: 11, color: colors.muted });
        },
    };
}
