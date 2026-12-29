/** Foizli eritma: tuz tortiladi, suv o'lchab quyiladi, aralashtiriladi. */
export default ({ params, labels, readout, info, format, beaker, rect, line, circle, text, colors }) => {
    let [clock, t] = [0, 0];
    const share = () => (params.salt * 100) / (params.salt + params.water);
    const refresh = () => {
        readout('total', `${format(params.salt + params.water, 0)} g`);
        readout('percent', `${format(share(), 1)}%`);
        const stage = t < 2 ? 0 : t < 4.4 ? 1 : t < 7 ? 2 : 3;
        info(labels.steps[stage][0], labels.steps[stage][1]);
        return stage;
    };
    let shown = refresh();
    return {
        change() { t = Math.max(t, 7); shown = refresh(); },
        action() { t = 0; shown = refresh(); },
        step(dt) { clock += dt; t += dt; const stage = t < 2 ? 0 : t < 4.4 ? 1 : t < 7 ? 2 : 3; if (stage !== shown) shown = refresh(); },
        draw(ctx, w, h) {
            const [bw, bh] = [Math.min(w * 0.36, 230), h * 0.54];
            const [x, y] = [w * 0.5 - bw / 2, h * 0.27];
            const pour = Math.min(1, Math.max(0, (t - 2) / 2.2));
            const dissolve = Math.min(1, Math.max(0, (t - 4.4) / 2.6));
            const level = (0.16 + (params.water / 500) * 0.7) * pour;
            const strength = Math.min(1, share() / 40);
            const surface = beaker(ctx, x, y, bw, bh, level, `rgba(${90 - dissolve * 30}, ${170 - dissolve * strength * 60}, 255, ${0.28 + dissolve * strength * 0.5})`);
            const grains = Math.min(120, Math.round(params.salt * 1.1) + 4);
            for (let i = 0; i < grains; i++) {
                const fall = Math.min(1, Math.max(0, t * 1.1 - (i / grains) * 1.1));
                if (!fall) continue;
                const spread = (((i * 0.7549) % 1) - 0.5) * (1 - ((i * 0.5698) % 1) * 0.6);
                const [gx, gy] = [x + bw / 2 + spread * bw * 0.8 * fall, 40 + (y + bh - 5 - ((i * 0.5698) % 1) * params.salt * 0.35 - 40) * fall];
                const [sx, sy] = [x + 10 + ((i * 0.7549 + clock * 0.03) % 1) * (bw - 20), surface + 12 + ((i * 0.5698 + clock * 0.02 * (i % 3)) % 1) * Math.max(4, y + bh - surface - 22)];
                circle(ctx, gx + (sx - gx) * dissolve, gy + (sy - gy) * dissolve, 3.4 - dissolve * 1.2, '#FFFFFF');
            }
            if (pour > 0 && pour < 1) { rect(ctx, x + bw * 0.8, 24, 11, surface - 24, 'rgba(90, 170, 255, .65)', { radius: 5 }); }
            if (dissolve > 0 && dissolve < 1) { const a = clock * 6; line(ctx, [[x + bw / 2 + Math.cos(a) * bw * 0.12, y - h * 0.16], [x + bw / 2 + Math.cos(a) * bw * 0.3, y + bh - 12]], '#DCE6FF', 6); }
            text(ctx, `${format(params.salt, 0)} g ${labels.salt}`, x - 12, y + bh - 16, { align: 'right', size: 14 });
            text(ctx, `${format(params.water, 0)} g ${labels.water}`, x + bw + 14, (surface + y + bh) / 2, { align: 'left', size: 14, color: colors.cyan });
            text(ctx, `ω = ${format(share(), 1)}%`, w / 2, h - 34, { size: 24, weight: 800, color: colors.yellow });
        },
    };
};
