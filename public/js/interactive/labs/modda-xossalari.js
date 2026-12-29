/** Moddalarning xossalari: suvga solish, qizdirish, tok va magnit bilan sinash. */
const PROPS = { iron: [7.87, 1538, true, true, '#9AA3B5'], copper: [8.96, 1085, true, false, '#D88A54'], sulfur: [2.07, 115, false, false, '#F2D544'], paraffin: [0.9, 55, false, false, '#F0EEE4'], salt: [2.16, 801, false, false, '#EEF2FB'] };
export default ({ params, labels, readout, info, optionLabel, format, beaker, rect, line, circle, flame, text, arrow, colors }) => {
    let [clock, t] = [0, 0];
    const refresh = () => {
        const [density, melting, current, magnet] = PROPS[params.substance];
        readout('density', `${density} g/cm³`);
        readout('melting', `${melting} °C`);
        readout('current', current ? labels.yes : labels.no);
        readout('magnet', magnet ? labels.yes : labels.no);
        info(optionLabel('test'), labels.results[params.test][params.test === 'water' ? (params.substance === 'salt' ? 'dissolves' : density < 1 ? 'floats' : 'sinks') : params.test === 'heat' ? (params.temperature >= melting ? 'melted' : 'solid') : (params.test === 'current' ? current : magnet) ? 'yes' : 'no']);
    };
    refresh();
    return {
        change(id) { if (id !== 'temperature') t = 0; refresh(); },
        step(dt) { clock += dt; t = Math.min(1, t + dt * 0.45); },
        draw(ctx, w, h) {
            const [density, melting, current, magnet, tint] = PROPS[params.substance];
            const s = Math.min(w * 0.16, h * 0.2);
            const [x, y] = [w / 2, h * 0.5];
            const ease = t * t * (3 - 2 * t);
            if (params.test === 'water') {
                const [bw, bh] = [s * 3.4, s * 3];
                const top = beaker(ctx, x - bw / 2, y - bh * 0.42, bw, bh, 0.68, 'rgba(90, 169, 255, .4)');
                const floor = y + bh * 0.58;
                const goal = density < 1 ? top - s * 0.1 : floor - s;
                const melt = params.substance === 'salt' ? Math.max(0, 1 - Math.max(0, t - 0.5) * 2) : 1;
                const cy = 20 + (goal - 20) * ease + (density < 1 ? Math.sin(clock * 2) * 3 : 0);
                if (melt > 0.02) rect(ctx, x - (s / 2) * melt, cy + s * (1 - melt), s * melt, s * melt, tint, { radius: 7 });
                if (melt < 1) for (let i = 0; i < 60; i++) circle(ctx, x + Math.sin(i * 2.4 + clock * 0.4) * bw * 0.44, floor - ((i * 0.7549) % 1) * bh * 0.62 * (1 - melt) - 4, 2.4, '#EEF2FB');
            } else if (params.test === 'heat') {
                const melted = Math.min(1, Math.max(0, (params.temperature - melting) / 40 + 0.5));
                line(ctx, [[x - s * 1.5, y - s * 0.2], [x - s * 1.2, y + s * 0.55], [x + s * 1.2, y + s * 0.55], [x + s * 1.5, y - s * 0.2]], '#AEB8D6', 6);
                const [bw, bh] = [s * (1 + melted * 1.35), s * (1 - melted * 0.68)];
                const glow = Math.max(0, Math.min(1, (params.temperature - 500) / 900));
                rect(ctx, x - bw / 2, y + s * 0.5 - bh, bw, bh, tint, { radius: 6 + melted * bh * 0.4 });
                if (glow && (params.substance === 'iron' || params.substance === 'copper')) { ctx.globalAlpha = glow * 0.75; rect(ctx, x - bw / 2, y + s * 0.5 - bh, bw, bh, '#FF6A1F', { radius: 6 + melted * bh * 0.4 }); ctx.globalAlpha = 1; }
                [-1, 0, 1].forEach((k) => flame(ctx, x + k * s * 0.6, y + s * 1.75, s * (0.5 + params.temperature / 2200), clock + k, colors.orange));
                text(ctx, `${format(params.temperature, 0)} °C`, x, 34, { size: 22, weight: 800, color: colors.orange });
            } else if (params.test === 'current') {
                const on = current && t > 0.4;
                const [l, r, up, down] = [x - s * 2, x + s * 2, y - s * 1.3, y + s * 1.2];
                line(ctx, [[x - s * 0.5, down], [l, down], [l, up], [x - 26, up]], '#7F8AB0', 4);
                line(ctx, [[x + 26, up], [r, up], [r, down], [x + s * 0.5, down]], '#7F8AB0', 4);
                rect(ctx, x - s * 0.6, down - s * 0.32, s * 1.2, s * 0.64, tint, { radius: 6 });
                if (on) { ctx.globalAlpha = 0.25; circle(ctx, x, up, 56, colors.yellow); ctx.globalAlpha = 1; }
                circle(ctx, x, up, 25, on ? '#FFE79A' : 'rgba(200, 210, 240, .15)', '#C9D3F5', 3);
                rect(ctx, l - 15, y - 26, 30, 52, '#3D4C8A', { radius: 5, stroke: '#C9D3F5' });
                text(ctx, '+ −', l, y, { size: 14 });
                if (on) for (let i = 0; i < 14; i++) { const d = ((clock * 0.12 + i / 14) % 1) * 4; const p = d < 1 ? [l + (r - l) * d, up] : d < 2 ? [r, up + (down - up) * (d - 1)] : d < 3 ? [r - (r - l) * (d - 2), down] : [l, down - (down - up) * (d - 3)]; circle(ctx, ...p, 4.5, colors.cyan); }
            } else {
                const lift = magnet ? ease : 0;
                const my = h * 0.16;
                ctx.lineWidth = s * 0.34;
                [['#E5484D', -1], ['#4A78E8', 1]].forEach(([color, side]) => { ctx.beginPath(); ctx.arc(x, my + s * 0.2, s * 0.6, side < 0 ? Math.PI : -Math.PI / 2, side < 0 ? Math.PI * 1.5 : 0); ctx.strokeStyle = color; ctx.stroke(); rect(ctx, x + side * s * 0.6 - s * 0.17, my + s * 0.2, s * 0.34, s * 0.5, color); });
                const base = h * 0.78;
                line(ctx, [[x - s * 2, base], [x + s * 2, base]], '#7F8AB0', 5);
                for (let i = 0; i < 26; i++) { const px = x + (((i * 0.7549) % 1) - 0.5) * s * 2.4; const up = lift * (base - my - s * 0.9 - (i % 4) * 5); rect(ctx, px + (x + (i % 2 ? 0.6 : -0.6) * s - px) * lift * 0.8 - 6, base - 12 - ((i * 7) % 16) - up, 12, 9, tint, { radius: 2 }); }
            }
        },
    };
};
