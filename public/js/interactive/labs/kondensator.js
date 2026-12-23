/** Yassi kondensator: sig'im, zaryad va energiya. */
export default function capacitor({ params, labels, readout, format, colors, line, circle, text, rect, arrow }) {
    const EPS = 8.854e-12;
    const K = { air: 1, paper: 3.5, glass: 7, ceramic: 1000 };
    const TINT = { air: null, paper: 'rgba(241, 230, 207, .55)', glass: 'rgba(127, 227, 255, .4)', ceramic: 'rgba(255, 159, 85, .55)' };
    let charge = 0;
    let volts = 0;
    let clock = 0;
    const cap = () => (K[params.dielectric] * EPS * params.area * 1e-4) / (params.distance * 1e-3);
    const show = (value, unit) => { const [k, p] = value >= 1e-6 ? [1e6, 'μ'] : value >= 1e-9 ? [1e9, 'n'] : [1e12, 'p']; return `${format(value * k, 1)} ${labels.prefix[p]}${labels[unit]}`; };
    function describe() { const c = cap(); readout('capacity', show(c, 'farad')); readout('charge', show(charge, 'coulomb')); readout('voltage', `${format(charge / c, 1)} V`); readout('energy', show(charge ** 2 / c / 2, 'joule')); readout('field', `${format(charge / c / params.distance, 1)} kV/m`); }
    const settle = () => { if (params.source) { volts = params.voltage; charge = cap() * volts; } describe(); };
    settle();
    return {
        change: settle,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const cx = width * 0.56; const cy = height * 0.42;
            const h = Math.sqrt(params.area) * height * 0.0245;
            const gap = 16 + params.distance * Math.min(22, width * 0.034);
            const [x1, x2] = [cx - gap / 2, cx + gap / 2];
            const left = width * 0.13;
            const wire = [[x1, cy], [left, cy - 0], [left, height * 0.85], [cx + gap / 2 + width * 0.12, height * 0.85], [cx + gap / 2 + width * 0.12, cy], [x2, cy]];
            line(ctx, params.source ? wire : wire.slice(0, 2), '#D9824A', 3); if (!params.source) line(ctx, wire.slice(4), '#D9824A', 3);
            if (params.source) { const by = height * 0.66; rect(ctx, left - 18, by - 24, 36, 48, '#10142A'); line(ctx, [[left - 17, by - 9], [left + 17, by - 9]], colors.red, 4); line(ctx, [[left - 9, by + 9], [left + 9, by + 9]], colors.blue, 6); text(ctx, `${params.voltage} V`, left + 28, by, { align: 'left', size: 13, color: colors.yellow }); }
            if (TINT[params.dielectric]) rect(ctx, x1 + 5, cy - h / 2, gap - 10, h, TINT[params.dielectric]);
            const e = charge / cap() / params.distance;
            const lines = Math.min(9, Math.round(1 + e * 0.9));
            if (charge > 0) for (let i = 0; i < lines; i++) { const y = cy - h / 2 + (h * (i + 0.5)) / lines; arrow(ctx, x1 + 7, y, x2 - 7, y, colors.yellow, 1.6); }
            rect(ctx, x1 - 5, cy - h / 2, 10, h, '#C6D0E6', { radius: 2 }); rect(ctx, x2 - 5, cy - h / 2, 10, h, '#C6D0E6', { radius: 2 });
            const n = charge > 0 ? Math.max(1, Math.min(11, Math.round(2 + Math.log10(charge / 1e-12) * 1.8))) : 0;
            for (let i = 0; i < n; i++) { const y = cy - h / 2 + (h * (i + 0.5)) / n; circle(ctx, x1 - 12, y, 6, colors.red); text(ctx, '+', x1 - 12, y, { size: 11, weight: 800 }); circle(ctx, x2 + 12, y, 6, colors.blue); text(ctx, '−', x2 + 12, y, { size: 11, weight: 800 }); }
            text(ctx, `d = ${format(params.distance, 1)} mm`, cx, cy + h / 2 + 18, { size: 12, color: colors.muted });
            text(ctx, params.source ? labels.connected : labels.free, width / 2, 18, { size: 12.5, color: params.source ? colors.green : colors.orange });
        },
    };
}
