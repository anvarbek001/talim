/** Elektromagnit to'lqinlar shkalasi: radioto'lqindan gamma nurgacha. */
export default function spectrum({ params, labels, readout, info, format, colors, line, circle, text, rect }) {
    /* lg λ(m) chegaralari */
    const BANDS = [['radio', 4, -1], ['micro', -1, -3], ['infra', -3, -6.12], ['visible', -6.12, -6.42], ['ultra', -6.42, -8], ['xray', -8, -11], ['gamma', -11, -14]];
    const TINT = ['#B79CFF', '#7E8AF5', '#FF6B6B', '#5FD38D', '#7FE3FF', '#5AA9FF', '#FFD15C'];
    let clock = 0;
    const power = () => -params.position;
    const band = () => BANDS.findIndex(([, a, b]) => power() <= a && power() >= b);
    const sup = (n) => String(n).split('').map((c) => (c === '-' ? '⁻' : '⁰¹²³⁴⁵⁶⁷⁸⁹'[c])).join('');
    const sci = (value) => { const e = Math.floor(Math.log10(value) + 1e-9); return `${format(value / 10 ** e, 1)} · 10${sup(e)}`; };
    const visible = (nm) => { const t = Math.min(755, Math.max(385, nm)); const c = t < 440 ? [(440 - t) / 60, 0, 1] : t < 490 ? [0, (t - 440) / 50, 1] : t < 510 ? [0, 1, (510 - t) / 20] : t < 580 ? [(t - 510) / 70, 1, 0] : t < 645 ? [1, (645 - t) / 65, 0] : [1, 0, 0]; return `rgb(${c.map((v) => Math.round(255 * v)).join(', ')})`; };
    function describe() {
        const wave = 10 ** power(); const f = 3e8 / wave; const ev = (6.626e-34 * f) / 1.602e-19;
        const [name, use, effect] = labels.bands[Math.max(0, band())];
        readout('kind', name); readout('wavelength', wave >= 1 ? `${format(wave, wave < 10 ? 1 : 0)} m` : wave >= 1e-3 ? `${format(wave * 1000, 1)} mm` : wave >= 1e-6 ? `${format(wave * 1e6, 1)} ${labels.micron}` : wave >= 1e-9 ? `${format(wave * 1e9, wave > 1e-7 ? 0 : 1)} nm` : `${sci(wave)} m`); readout('frequency', `${sci(f)} Hz`); readout('energy', `${ev > 0.01 && ev < 1000 ? format(ev) : sci(ev)} ${labels.ev}`); readout('use', use); info(name, effect);
    }
    describe();
    return {
        change: describe,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const i = Math.max(0, band());
            const k = (params.position + 4) / 18;
            const color = i === 3 ? visible(10 ** power() * 1e9) : TINT[i];
            const y = height * 0.3;
            const waves = 1.2 + k * 26;
            const points = Array.from({ length: 401 }, (_, n) => { const x = 14 + (n / 400) * (width - 28); return [x, y - Math.sin((n / 400) * waves * Math.PI * 2 - clock * 5) * height * 0.17]; });
            line(ctx, points, color, 3);
            const [left, w, bar] = [18, width - 36, height * 0.62];
            const at = (p) => left + ((4 - p) / 18) * w;
            BANDS.forEach(([, a, b], n) => { rect(ctx, at(a), bar, Math.max(3, at(b) - at(a) - 1.5), 26, TINT[n], { radius: 3 }); });
            const colorsOf = ctx.createLinearGradient(at(-6.12), 0, at(-6.42), 0); ['#FF2020', '#FFD000', '#30E060', '#3060FF', '#9030FF'].forEach((c, n) => colorsOf.addColorStop(n / 4, c)); rect(ctx, at(-6.12), bar - 5, Math.max(5, at(-6.42) - at(-6.12)), 36, colorsOf);
            circle(ctx, at(power()), bar + 13, 10, null, '#fff', 3);
            [3, 0, -3, -6, -9, -12].forEach((p) => text(ctx, `10${sup(p)}`, at(p), bar + 42, { size: 11, color: colors.muted }));
            text(ctx, 'λ, m', left, bar + 60, { align: 'left', size: 11.5, color: colors.muted });
            text(ctx, labels.bands[i][0], width / 2, bar - 24, { size: 16, weight: 800, color });
        },
    };
}
