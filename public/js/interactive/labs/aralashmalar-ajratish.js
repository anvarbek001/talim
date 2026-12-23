/** Aralashmalarni ajratish: filtrlash, bug'latish, haydash, magnit, ajratgich voronka. */
export default function separation({ params, labels, readout, set, colors, line, circle, text, rect, shape, beaker, flame }) {
    let clock = 0;
    const grains = Array.from({ length: 60 }, () => [Math.random(), Math.random(), Math.random()]);
    const describe = () => { const [mixture, property, result] = labels[params.method]; readout('mixture', mixture); readout('property', property); readout('result', result); };
    describe();

    const views = {
        filter(ctx, x, y, s, p) {
            shape(ctx, [[x - s * 0.34, y - s * 0.34], [x + s * 0.34, y - s * 0.34], [x + s * 0.04, y], [x - s * 0.04, y]], 'rgba(244, 246, 255, .22)', '#F4F6FF');
            const left = 1 - p;
            const half = 0.3 * left + 0.03;
            if (left > 0.02) shape(ctx, [[x - s * half, y - s * half], [x + s * half, y - s * half], [x, y]], 'rgba(90, 169, 255, .55)');
            grains.forEach(([a, b]) => { const h = 0.02 + b * (0.06 + p * 0.06); circle(ctx, x + (a - 0.5) * 2 * s * h * 0.95, y - s * h, 2.2, colors.yellow); });
            line(ctx, [[x - s * 0.04, y], [x - s * 0.04, y + s * 0.14], [x + s * 0.04, y + s * 0.1], [x + s * 0.04, y]], colors.text, 2);
            const surface = beaker(ctx, x - s * 0.22, y + s * 0.2, s * 0.44, s * 0.34, 0.06 + p * 0.6, 'rgba(90, 169, 255, .55)');
            if (p < 0.98) for (let i = 0; i < 3; i++) circle(ctx, x, y + s * 0.12 + ((clock * 0.8 + i / 3) % 1) * (surface - y - s * 0.12), 3, colors.blue);
            text(ctx, labels.residue, x + s * 0.38, y - s * 0.12, { align: 'left', size: 12, color: colors.yellow });
            text(ctx, labels.filtrate, x + s * 0.27, y + s * 0.42, { align: 'left', size: 12, color: colors.cyan });
        },
        evaporate(ctx, x, y, s, p) {
            const water = 0.7 * (1 - p);
            beaker(ctx, x - s * 0.36, y - s * 0.1, s * 0.72, s * 0.28, water, 'rgba(90, 169, 255, .5)');
            grains.slice(0, Math.floor(p * 60)).forEach(([a, b]) => rect(ctx, x + (a - 0.5) * s * 0.62, y + s * (0.165 - b * 0.03), 5, 5, '#F4F6FF'));
            if (p < 0.99) grains.slice(0, 14).forEach(([a, b]) => { const rise = (clock * 0.35 + b) % 1; circle(ctx, x + (a - 0.5) * s * 0.6 + Math.sin(clock * 2 + b * 9) * 5, y - rise * s * 0.4, 3 + rise * 5, `rgba(214, 228, 255, ${0.45 * (1 - rise)})`); });
            flame(ctx, x, y + s * 0.48, s * 0.24, clock);
            text(ctx, labels.vapor, x, y - s * 0.42, { size: 12, color: colors.muted });
            text(ctx, labels.salt, x + s * 0.4, y + s * 0.15, { align: 'left', size: 12 });
        },
        distill(ctx, x, y, s, p) {
            const [fx, fy] = [x - s * 0.3, y + s * 0.12];
            circle(ctx, fx, fy, s * 0.17, 'rgba(214, 224, 255, .1)', colors.text, 2);
            const level = 0.14 - p * 0.2;
            ctx.save(); ctx.beginPath(); ctx.arc(fx, fy, s * 0.16, 0, Math.PI * 2); ctx.clip(); rect(ctx, fx - s * 0.2, fy - s * level, s * 0.4, s * 0.5, 'rgba(255, 159, 85, .5)'); ctx.restore();
            line(ctx, [[fx, fy - s * 0.17], [fx, fy - s * 0.32], [x + s * 0.36, y + s * 0.02]], colors.text, 7);
            line(ctx, [[x - s * 0.14, fy - s * 0.264], [x + s * 0.22, y - s * 0.028]], 'rgba(90, 169, 255, .4)', 24);
            const path = (k) => (k < 0.3 ? [fx, fy - s * 0.17 - (k / 0.3) * s * 0.15] : [fx + ((k - 0.3) / 0.7) * s * 0.66, fy - s * 0.32 + ((k - 0.3) / 0.7) * s * 0.22]);
            if (p < 0.99) for (let i = 0; i < 9; i++) { const k = (clock * 0.25 + i / 9) % 1; circle(ctx, ...path(k), 3.4, k < 0.45 ? '#E8ECFF' : colors.blue); }
            beaker(ctx, x + s * 0.27, y + s * 0.14, s * 0.22, s * 0.28, p * 0.75, 'rgba(90, 169, 255, .55)');
            flame(ctx, fx, y + s * 0.5, s * 0.17, clock);
            text(ctx, labels.cooler, x + s * 0.02, y - s * 0.3, { size: 12, color: colors.blue });
            text(ctx, labels.pure, x + s * 0.12, y + s * 0.34, { size: 12, color: colors.cyan });
        },
        magnet(ctx, x, y, s, p) {
            const my = y - s * 0.38 + Math.sin(Math.min(1, p * 2) * Math.PI) * s * 0.06;
            rect(ctx, x - s * 0.16, my - s * 0.12, s * 0.16, s * 0.18, colors.red, { radius: 5 });
            rect(ctx, x, my - s * 0.12, s * 0.16, s * 0.18, colors.blue, { radius: 5 });
            text(ctx, 'N', x - s * 0.08, my - s * 0.03, { weight: 800 }); text(ctx, 'S', x + s * 0.08, my - s * 0.03, { weight: 800 });
            line(ctx, [[x - s * 0.44, y + s * 0.34], [x + s * 0.44, y + s * 0.34]], colors.axis, 4);
            grains.forEach(([a, b, c], i) => {
                const [gx, gy] = [x + (a - 0.5) * s * 0.7 * (1 - Math.abs(b - 0.3) * 0.7), y + s * (0.33 - b * 0.13)];
                if (i % 2) { circle(ctx, gx, gy, 4, colors.yellow); return; }
                const k = Math.min(1, Math.max(0, p * 2.2 - c));
                circle(ctx, gx + (x + (a - 0.5) * s * 0.3 - gx) * k, gy + (my + s * 0.07 + b * s * 0.05 - gy) * k * k, 4, '#A9B4D0');
            });
            text(ctx, labels.iron, x + s * 0.22, my + s * 0.1, { align: 'left', size: 12, color: '#C6D0E6' });
            text(ctx, labels.sulfur, x, y + s * 0.42, { size: 12, color: colors.yellow });
        },
        funnel(ctx, x, y, s, p) {
            const [top, bottom] = [y - s * 0.42, y + s * 0.06];
            const at = (k) => [s * 0.2 * Math.sqrt(Math.max(0, 1 - k)) + 3, top + (bottom - top) * k];
            const band = (from, to, color) => { const side = Array.from({ length: 13 }, (_, i) => at(from + ((to - from) * i) / 12)); shape(ctx, [...side.map(([w, sy]) => [x - w, sy]), ...side.reverse().map(([w, sy]) => [x + w, sy])], color); };
            const mixed = Math.max(0, 1 - p * 3);
            const drained = Math.max(0, (p - 0.34) / 0.66);
            const water = 0.45 * (1 - drained);
            band(1 - water, 1, 'rgba(90, 169, 255, .65)');
            band(0.7 - water - 0.02, 1 - water, 'rgba(255, 209, 92, .7)');
            if (mixed) grains.forEach(([a, b, c]) => { const k = 0.28 + b * 0.68; const [w, gy] = at(k); circle(ctx, x + (a - 0.5) * 1.7 * w, gy, 3 + c * 2, c > 0.5 ? `rgba(255, 209, 92, ${mixed})` : `rgba(90, 169, 255, ${mixed})`); });
            const outline = Array.from({ length: 21 }, (_, i) => at(i / 20));
            line(ctx, outline.map(([w, sy]) => [x - w, sy]), colors.text, 2); line(ctx, outline.map(([w, sy]) => [x + w, sy]), colors.text, 2);
            line(ctx, [[x, bottom], [x, bottom + s * 0.12]], colors.text, 6);
            rect(ctx, x - 12, bottom + 5, 24, 8, colors.red, { radius: 3 });
            if (drained > 0 && drained < 1) line(ctx, [[x, bottom + s * 0.12], [x, y + s * 0.44]], colors.blue, 4);
            beaker(ctx, x - s * 0.16, y + s * 0.22, s * 0.32, s * 0.26, drained * 0.7, 'rgba(90, 169, 255, .6)');
            text(ctx, labels.oil, x + s * 0.25, y - s * 0.28, { align: 'left', size: 12, color: colors.yellow });
            text(ctx, labels.water, x + s * 0.25, y - s * 0.06, { align: 'left', size: 12, color: colors.cyan });
        },
    };
    return {
        change(id) { if (id === 'method') { set('progress', 0); describe(); } },
        step(dt) { clock += dt; if (params.auto) set('progress', params.progress >= 100 ? 0 : params.progress + dt * 14); },
        draw(ctx, width, height) { views[params.method](ctx, width * 0.47, height * 0.47, Math.min(width * 0.92, height * 0.86), params.progress / 100); },
    };
}
