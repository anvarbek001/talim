/** Laboratoriyada kislorod olish va uni suv ostida yig'ish, cho'g'langan cho'p bilan tekshirish. */
export default function oxygen({ params, labels, readout, format, set, colors, line, circle, text, rect, beaker, flame }) {
    let clock = 0;
    let gas = 0;
    let test = 0;
    const full = () => (params.method === 'peroxide' ? params.mass * 0.03 * (32 / 68) : params.mass * (32 / 316)) / 32 * 22.4;
    const rate = () => (params.method === 'peroxide' ? (params.catalyst ? 0.35 : 0.012) : params.heat ? 0.22 : 0);
    function describe() {
        const volume = gas * full() * 1000;
        readout('equation', { permanganate: '2KMnO₄ = K₂MnO₄ + MnO₂ + O₂', peroxide: '2H₂O₂ = 2H₂O + O₂' }[params.method]);
        readout('volume', `${format(volume, 0)} ml`);
        readout('limit', `${format(full() * 1000, 0)} ml`);
        readout('speed', rate() > 0.1 ? labels.fast : rate() > 0 ? labels.slow : labels.none);
    }
    describe();
    return {
        change(id) { if (id === 'method' || id === 'mass') gas = 0; describe(); },
        action(id) { if (id === 'test') test = 3; else { gas = 0; describe(); } },
        step(dt) { clock += dt; test = Math.max(0, test - dt); gas = Math.min(1, gas + rate() * dt * (1.15 - gas)); describe(); },
        draw(ctx, width, height) {
            const s = Math.min(width, height * 1.25);
            const [x, y] = [width / 2, height * 0.46];
            const running = rate() > 0 && gas < 0.999;
            // Reaksiya idishi
            const [ax, ay] = [x - s * 0.33, y + s * 0.02];
            if (params.method === 'permanganate') {
                ctx.save(); ctx.translate(ax, ay); ctx.rotate(-0.12);
                rect(ctx, -s * 0.13, -s * 0.045, s * 0.26, s * 0.09, 'rgba(214, 224, 255, .12)', { radius: s * 0.04, stroke: colors.text });
                rect(ctx, -s * 0.12, s * 0.005, s * 0.13, s * 0.03, '#7B2D8E', { radius: 5 });
                ctx.restore();
                if (params.heat) flame(ctx, ax - s * 0.05, ay + s * 0.24, s * 0.15, clock);
                rect(ctx, ax - s * 0.09, ay + s * 0.24, s * 0.08, s * 0.05, '#8E99C7', { radius: 4 });
                text(ctx, 'KMnO₄', ax, ay - s * 0.11, { size: 13, color: colors.purple });
            } else {
                const surface = beaker(ctx, ax - s * 0.08, ay - s * 0.1, s * 0.16, s * 0.26, 0.6, 'rgba(127, 227, 255, .4)');
                if (params.catalyst) for (let i = 0; i < 8; i++) circle(ctx, ax - s * 0.06 + i * s * 0.017, ay + s * 0.145, 3.5, '#3B3F55');
                if (running) for (let i = 0; i < (params.catalyst ? 14 : 2); i++) { const k = (clock * 0.7 + i * 0.137) % 1; circle(ctx, ax + Math.sin(i * 7) * s * 0.06, ay + s * 0.14 - k * (ay + s * 0.14 - surface), 3, 'rgba(255, 255, 255, .7)'); }
                rect(ctx, ax - s * 0.07, ay - s * 0.13, s * 0.14, s * 0.035, '#B98A5A', { radius: 3 });
                text(ctx, params.catalyst ? 'H₂O₂ + MnO₂' : 'H₂O₂', ax, ay - s * 0.19, { size: 13, color: colors.cyan });
            }
            // Nay, tog'ora va to'ntarilgan idish
            const [bx, by] = [x + s * 0.24, y + s * 0.22];
            const start = params.method === 'permanganate' ? [ax + s * 0.13, ay - s * 0.015] : [ax, ay - s * 0.13];
            const lift = params.method === 'permanganate' ? start[1] : ay - s * 0.24;
            const pipe = [start, [start[0], lift], [x + s * 0.02, lift], [x + s * 0.02, by + s * 0.08], [bx, by + s * 0.08], [bx, by + s * 0.03]];
            rect(ctx, x - s * 0.02, by - s * 0.05, s * 0.48, s * 0.17, 'rgba(90, 169, 255, .35)', { radius: [0, 0, 8, 8] });
            line(ctx, [[x - s * 0.02, by - s * 0.09], [x - s * 0.02, by + s * 0.12], [x + s * 0.46, by + s * 0.12], [x + s * 0.46, by - s * 0.09]], colors.text, 2.5);
            line(ctx, pipe, 'rgba(214, 224, 255, .8)', 4);
            const [jw, jh, jt] = [s * 0.17, s * 0.42, by - s * 0.4];
            rect(ctx, bx - jw / 2, jt + jh * 0.94 * gas, jw, jh * (1 - 0.94 * gas), 'rgba(90, 169, 255, .5)');
            line(ctx, [[bx - jw / 2, jt + jh], [bx - jw / 2, jt], [bx + jw / 2, jt], [bx + jw / 2, jt + jh]], colors.text, 2.5);
            if (gas > 0.12) text(ctx, 'O₂', bx, jt + Math.max(14, jh * 0.47 * gas), { size: 17, weight: 800 });
            if (running) for (let i = 0; i < (rate() > 0.1 ? 5 : 1); i++) { const k = (clock * 0.6 + i / 5) % 1; circle(ctx, bx + Math.sin(i * 5 + clock * 3) * 6, by + s * 0.03 - k * (by + s * 0.03 - jt - jh * 0.94 * gas), 4, 'rgba(255, 255, 255, .75)'); }
            if (test) {
                const good = gas > 0.3;
                const [tx, ty] = [x - s * 0.05, jt - 4];
                line(ctx, [[tx - s * 0.12, ty - s * 0.03], [tx, ty + s * 0.02]], '#C39A6B', 6);
                circle(ctx, tx, ty + s * 0.02, 5, good ? colors.yellow : colors.red);
                if (good) flame(ctx, tx, ty + s * 0.02, s * 0.14, clock);
                text(ctx, good ? labels.lights : labels.weak, width / 2, 18, { size: 13, color: good ? colors.green : colors.orange });
            }
        },
    };
}
