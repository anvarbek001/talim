/** Nyutonning uch qonuni: inersiya, F = ma, ta'sir va aks ta'sir. */
export default function newton({ params, labels, readout, format, colors, line, circle, text, rect, arrow, axes }) {
    let t = 0;
    let x = 0;
    const v = () => ({ first: 4, second: (params.force / params.mass1) * t, third: 0 }[params.law]);
    const PUSH = 60;
    const speeds = () => { const p = PUSH * 0.5; return [p / params.mass1, p / params.mass2]; };
    function describe() {
        if (params.law === 'first') { readout('acceleration', '0'); readout('speed', '4 m/s'); readout('conclusion', labels.first); }
        else if (params.law === 'second') { readout('acceleration', `${format(params.force / params.mass1)} m/s²`); readout('speed', `${format(v(), 1)} m/s`); readout('conclusion', labels.second); } else { const [v1, v2] = speeds(); readout('acceleration', `${format(PUSH / params.mass1, 1)} ${labels.and} ${format(PUSH / params.mass2, 1)} m/s²`); readout('speed', `${format(v1, 1)} ${labels.and} ${format(v2, 1)} m/s`); readout('conclusion', labels.third); }
    }
    const reset = () => { t = 0; x = 0; describe(); };
    describe();
    const cart = (ctx, cx, ground, mass, color, name) => { const w = 46 + Math.cbrt(mass) * 15; const h = 20 + Math.cbrt(mass) * 9; rect(ctx, cx - w / 2, ground - 12 - h, w, h, color, { radius: 6 }); [-w * 0.3, w * 0.3].forEach((d) => circle(ctx, cx + d, ground - 7, 7, '#10142A', '#C6D0E6', 2.5)); text(ctx, name ?? `${mass} kg`, cx, ground - 12 - h / 2, { size: 12, color: '#10142A', weight: 800 }); return [w, h]; };
    return {
        change: reset, action: reset,
        step(dt) { t += dt; x += v() * dt; if (params.law === 'second' && t > 6) reset(); if (params.law === 'third' && t > 5) reset(); describe(); },
        draw(ctx, width, height) {
            const ground = height * 0.44;
            rect(ctx, 0, ground, width, 10, '#3B4470');
            if (params.law !== 'third') {
                const shift = (x * 40) % 60;
                for (let i = -1; i < width / 60 + 1; i++) { line(ctx, [[i * 60 - shift, ground + 10], [i * 60 - shift, ground + 20]], colors.axis, 2); rect(ctx, i * 60 - shift + 20, ground - 82 - (i % 2) * 8, 16, 8, 'rgba(142, 153, 199, .16)', { radius: 4 }); }
                const cx = width * 0.42;
                const [w, h] = cart(ctx, cx, ground, params.mass1, colors.orange);
                if (params.law === 'second') { arrow(ctx, cx + w / 2, ground - 12 - h / 2, cx + w / 2 + 14 + params.force * 0.75, ground - 12 - h / 2, colors.red, 4); text(ctx, `F = ${params.force} N`, cx + w / 2 + 6, ground - 34 - h / 2, { align: 'left', color: colors.red, size: 13 }); }
                const long = Math.min(width * 0.3, 8 + v() * 7);
                arrow(ctx, cx, ground - 26 - h, cx + long, ground - 26 - h, colors.green, 3); text(ctx, `v = ${format(v(), 1)} m/s`, cx - 6, ground - 26 - h, { align: 'right', color: colors.green, size: 13 });
                const area = [48, height * 0.62, width - 26, height - 70];
                const max = params.law === 'first' ? 8 : Math.max(4, (params.force / params.mass1) * 6);
                const at = axes(ctx, area, { x: 't, s', y: 'v, m/s', maxX: 6, maxY: max });
                const now = Math.min(6, t % 6);
                line(ctx, params.law === 'first' ? [at(0, 4), at(6, 4)] : [at(0, 0), at(6, max > 4 ? max : (params.force / params.mass1) * 6)], 'rgba(142, 153, 199, .45)', 2);
                line(ctx, params.law === 'first' ? [at(0, 4), at(now, 4)] : [at(0, 0), at(now, (params.force / params.mass1) * now)], colors.green, 3);
                text(ctx, format(max, 0), area[0] - 5, area[1], { size: 10.5, align: 'right', color: colors.muted });
            } else {
                const [v1, v2] = speeds();
                const go = Math.max(0, t - 1);
                const scale = (width * 0.42) / (Math.max(v1, v2) * 4);
                const [x1, x2] = [width / 2 - 46 - v1 * go * scale, width / 2 + 46 + v2 * go * scale];
                const [, h1] = cart(ctx, x1, ground, params.mass1, colors.orange); const [, h2] = cart(ctx, x2, ground, params.mass2, colors.blue);
                if (t < 1.4) { const y = ground - 12 - Math.min(h1, h2) / 2; const spring = Array.from({ length: 11 }, (_, i) => [width / 2 - 14 + i * 2.8, y + (i % 2 ? 7 : -7)]); line(ctx, spring, '#fff', 2.5); arrow(ctx, x1, ground - 60 - h1 / 2, x1 - 44, ground - 60 - h1 / 2, colors.red, 4); arrow(ctx, x2, ground - 60 - h2 / 2, x2 + 44, ground - 60 - h2 / 2, colors.red, 4); text(ctx, 'F₁ = −F₂', width / 2, 24, { color: colors.red, size: 15 }); }
                [[v1, params.mass1, colors.orange, 0.3], [v2, params.mass2, colors.blue, 0.7]].forEach(([speed, mass, color, k]) => { text(ctx, `v = ${format(speed, 1)} m/s`, width * k, height * 0.6, { color, size: 14 }); text(ctx, `m · v = ${format(speed * mass, 0)}`, width * k, height * 0.67, { size: 13, color: colors.muted }); });
            }
        },
    };
}
