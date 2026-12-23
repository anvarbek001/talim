/** Fotoeffekt: Eynshteyn tenglamasi, qizil chegara va to'xtatuvchi kuchlanish. */
export default function photoeffect({ params, labels, readout, format, colors, line, circle, text, rect, axes }) {
    const WORK = { cs: 2.14, na: 2.36, zn: 4.33, cu: 4.65, pt: 5.65 };
    let clock = 0;
    let photons = [];
    let electrons = [];
    let due = 0;
    const photon = () => 1239.84 / params.wavelength;
    const kinetic = () => photon() - WORK[params.metal];
    const tint = () => { const nm = params.wavelength; if (nm < 380) return '200, 170, 255'; const c = nm < 440 ? [(440 - nm) / 60, 0, 1] : nm < 490 ? [0, (nm - 440) / 50, 1] : nm < 510 ? [0, 1, (510 - nm) / 20] : nm < 580 ? [(nm - 510) / 70, 1, 0] : nm < 645 ? [1, (645 - nm) / 65, 0] : [1, 0, 0]; return c.map((v) => Math.round(255 * v)).join(', '); };
    function describe() { const k = kinetic(); readout('photon', `${format(photon())} ${labels.ev}`); readout('work', `${format(WORK[params.metal])} ${labels.ev}`); readout('kinetic', k > 0 ? `${format(k)} ${labels.ev}` : labels.none); readout('speed', k > 0 ? `${format(Math.sqrt((2 * k * 1.602e-19) / 9.109e-31) / 1000, 0)} km/s` : '—'); readout('border', `${format(1239.84 / WORK[params.metal], 0)} nm`); }
    describe();
    return {
        change: describe,
        step(dt) {
            clock += dt; due += dt * params.intensity * 0.12;
            while (due > 1) { due -= 1; photons.push({ k: 0, y: 0.15 + Math.random() * 0.7 }); }
            photons = photons.filter((p) => { p.k += dt * 1.1; if (p.k < 1) return true; if (kinetic() > 0 && Math.random() < 0.8) electrons.push({ x: 0, y: p.y, a: (Math.random() - 0.5) * 0.8, v: Math.sqrt(kinetic()) * 0.42 }); return false; });
            electrons = electrons.filter((e) => { const push = params.voltage * 0.05; e.v += push * dt; e.x += e.v * dt; e.y += e.a * dt * 0.12; return e.x < 1 && e.x >= 0; }).slice(-120);
        },
        draw(ctx, width, height) {
            const [x1, x2, top, h] = [width * 0.16, width * 0.84, 34, height * 0.4];
            rect(ctx, x1 - 26, top - 16, x2 - x1 + 52, h + 32, 'rgba(127, 227, 255, .05)', { radius: 22, stroke: 'rgba(214, 224, 255, .5)' });
            rect(ctx, x1, top, 10, h, '#C6D0E6', { radius: 3 }); rect(ctx, x2 - 10, top, 10, h, '#8E99C7', { radius: 3 });
            const color = tint();
            photons.forEach((p) => { const ty = top + p.y * h; const x = x1 + 10 + (1 - p.k) * width * 0.5; const y = ty - (1 - p.k) * h * 0.75; const wave = Array.from({ length: 13 }, (_, i) => [x + i * 1.9, y - i * 1.3 + Math.sin(i * 1.5 - clock * 20) * 3]); line(ctx, wave, `rgb(${color})`, 2); });
            electrons.forEach((e) => circle(ctx, x1 + 12 + e.x * (x2 - x1 - 24), top + Math.min(1, Math.max(0, e.y)) * h, 4, colors.cyan));
            const volts = params.voltage;
            text(ctx, volts > 0 ? '−' : volts < 0 ? '+' : '0', x1 + 5, top - 9 + h + 24, { size: 14, color: colors.muted }); text(ctx, volts > 0 ? '+' : volts < 0 ? '−' : '0', x2 - 5, top + h + 15, { size: 14, color: colors.muted });
            text(ctx, `${format(volts, 1)} V`, width / 2, top + h + 10, { size: 13, color: colors.yellow });
            if (kinetic() <= 0) text(ctx, labels.below, width / 2, 16, { size: 12.5, color: colors.orange });
            const area = [48, height * 0.66, width - 26, height - 66];
            const at = axes(ctx, area, { x: labels.photonEnergy, y: `Eₖ, ${labels.ev}`, maxX: 7, maxY: 5 });
            const w = WORK[params.metal];
            line(ctx, [at(0, 0), at(w, 0), at(7, Math.min(5, 7 - w))], colors.green, 3);
            text(ctx, format(w), at(w, 0)[0], area[3] + 12, { size: 10.5, color: colors.green });
            circle(ctx, ...at(Math.min(7, photon()), Math.min(5, Math.max(0, kinetic()))), 6, colors.yellow, '#fff', 1.5);
        },
    };
}
