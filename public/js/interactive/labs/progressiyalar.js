/** Arifmetik va geometrik progressiya: hadlar, yig'indi. */
export default function progressions({ params, labels, readout, format, colors, line, circle, text, rect, axes }) {
    const N = () => params.count;
    const term = (n) => (params.kind === 'arithmetic' ? params.first + (n - 1) * params.difference : params.first * params.ratio ** (n - 1));
    const sum = (n) => Array.from({ length: n }, (_, i) => term(i + 1)).reduce((a, b) => a + b, 0);
    let grown = 0;
    function describe() { const list = Array.from({ length: Math.min(6, N()) }, (_, i) => format(term(i + 1))); readout('terms', `${list.join('; ')}${N() > 6 ? '; …' : ''}`); readout('last', format(term(N()))); readout('sum', format(sum(N()))); const geometric = params.kind === 'geometric'; readout('formula', geometric ? 'bₙ = b₁ · qⁿ⁻¹' : 'aₙ = a₁ + (n − 1)d'); readout('limit', geometric && Math.abs(params.ratio) < 1 ? format(params.first / (1 - params.ratio)) : labels.none); }
    describe();
    return {
        change() { grown = 0; describe(); }, action() { grown = 0; },
        step(dt) { grown = Math.min(N(), grown + dt * 3); },
        draw(ctx, width, height) {
            const values = Array.from({ length: N() }, (_, i) => term(i + 1)); const min = Math.min(0, ...values); const max = Math.max(0.001, ...values);
            const area = [46, 40, width - 20, height * 0.62]; const at = axes(ctx, area, { x: 'n', y: params.kind === 'geometric' ? 'bₙ' : 'aₙ', maxX: N() + 0.6, minY: min, maxY: max * 1.08 });
            const w = Math.min(34, ((area[2] - area[0]) / (N() + 0.6)) * 0.68);
            values.forEach((v, i) => { const k = Math.min(1, Math.max(0, grown - i)); if (!k) return; const [x, y] = at(i + 1, v * k); const zero = at(0, 0)[1]; rect(ctx, x - w / 2, Math.min(y, zero), w, Math.abs(y - zero), `hsl(${215 + i * 9}, 85%, 70%)`, { radius: 3 }); if (w > 13) text(ctx, format(v, Math.abs(v) < 10 ? 1 : 0), x, y + (v < 0 ? 11 : -9), { size: Math.min(11.5, w * 0.62) }); });
            line(ctx, values.slice(0, Math.max(1, Math.floor(grown))).map((v, i) => at(i + 1, v)), colors.yellow, 2); values.slice(0, Math.floor(grown)).forEach((v, i) => circle(ctx, ...at(i + 1, v), 3, colors.yellow));
            // Yig'indi: bo'laklar bitta chiziqda
            const total = values.reduce((a, v) => a + Math.abs(v), 0) || 1; let x = 20; const y = height * 0.75; const long = width - 40; const whole = params.kind === 'geometric' && params.ratio > 0 && params.ratio < 1 ? params.first / (1 - params.ratio) : total;
            rect(ctx, 20, y, long, 22, null, { stroke: colors.axis, radius: 4 }); values.forEach((v, i) => { const part = (Math.abs(v) / Math.abs(whole)) * long * Math.min(1, Math.max(0, grown - i)); rect(ctx, x, y, part, 22, `hsl(${215 + i * 9}, 85%, 70%)`); x += part; }); text(ctx, `S = ${format(sum(N()))}`, 20, y + 38, { align: 'left', size: 14 });
        },
    };
}
