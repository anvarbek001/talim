/** Tovush: chastota — balandlik, amplituda — qattiqlik; infratovush va ultratovush. */
export default function sound({ params, labels, readout, format, colors, line, circle, text, rect }) {
    const SPEED = { air: 343, water: 1480, steel: 5900 };
    let clock = 0;
    let audio = null;
    const frequency = () => 10 ** params.pitch;
    const nice = (f) => (f >= 1000 ? `${format(f / 1000, 1)} ${labels.kilo}` : `${format(f, 0)} Hz`);
    function describe() { const f = frequency(); const wave = SPEED[params.medium] / f; readout('frequency', nice(f)); readout('kind', f < 20 ? labels.infra : f > 20000 ? labels.ultra : labels.heard); readout('wavelength', wave >= 1 ? `${format(wave, 1)} m` : `${format(wave * 100, 1)} cm`); readout('speed', `${SPEED[params.medium]} m/s`); readout('who', labels.who[f < 20 ? 0 : f < 300 ? 1 : f < 4000 ? 2 : f < 20000 ? 3 : 4]); }
    const tune = () => { if (audio) { audio.tone.frequency.value = Math.min(20000, frequency()); audio.gain.gain.value = (params.volume / 100) * 0.12; } };
    describe();
    return {
        change() { describe(); tune(); },
        action() {
            if (audio) { audio.tone.stop(); audio.context.close(); audio = null; return; }
            if (typeof AudioContext === 'undefined') return;
            const context = new AudioContext(); const gain = context.createGain(); const tone = context.createOscillator();
            tone.connect(gain).connect(context.destination); audio = { context, gain, tone }; tune(); tone.start();
        },
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const waves = 1.2 + ((params.pitch - 1) / 3.7) * 9;
            const k = (waves * Math.PI * 2) / (width - 70);
            const amp = params.volume / 100;
            const mid = height * 0.24;
            const move = Math.sin(clock * 9) * 5 * amp;
            rect(ctx, 10, mid - 40, 18, 80, '#3B4470', { radius: 4 });
            line(ctx, [[28 + move, mid - 34], [44 + move, mid - 52], [44 + move, mid + 52], [28 + move, mid + 34]], '#C6D0E6', 3);
            for (let row = 0; row < 7; row++) for (let i = 0; i < 46; i++) { const x0 = 56 + (i / 45) * (width - 76); const phase = k * (x0 - 56) - clock * 9; circle(ctx, x0 + (amp * 0.62 * Math.sin(-phase)) / k, mid - 48 + row * 16, 2.3, colors.cyan); }
            const y = height * 0.58;
            line(ctx, [[56, y], [width - 16, y]], colors.axis, 1.2);
            line(ctx, Array.from({ length: 181 }, (_, i) => { const x = 56 + (i / 180) * (width - 76); return [x, y - Math.cos(k * (x - 56) - clock * 9) * height * 0.11 * amp]; }), colors.yellow, 2.5);
            text(ctx, 'p', 42, y - height * 0.1, { size: 13, color: colors.muted });
            const [left, w, bar] = [22, width - 44, height * 0.77];
            const at = (f) => left + ((Math.log10(f) - 1) / 3.7) * w;
            [[10, 20, colors.purple], [20, 20000, colors.green], [20000, 50119, colors.red]].forEach(([a, b, color]) => rect(ctx, at(a), bar, at(b) - at(a) - 2, 10, color, { radius: 4 }));
            circle(ctx, at(frequency()), bar + 5, 9, '#fff', colors.yellow, 3);
            text(ctx, '20 Hz', at(20), bar + 24, { size: 11, color: colors.muted }); text(ctx, `20 ${labels.kilo}`, at(20000) - 12, bar + 24, { size: 11, color: colors.muted });
            text(ctx, labels.heard, (at(20) + at(20000)) / 2, bar - 13, { size: 11.5, color: colors.green });
        },
    };
}
