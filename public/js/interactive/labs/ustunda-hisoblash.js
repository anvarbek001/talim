/** Ustun ko'rinishida qo'shish va ayirish: xonalar o'ngdan chapga hisoblanadi, dildagi va qarz raqamlar ko'rinadi. */
export default ({ params, labels, readout, info, optionLabel, format, text, line, circle, rect, colors }) => {
    let clock = 0; const minus = () => params.operation === 'minus'; const scale = () => (params.kind === 'decimal' ? 100 : 1); const top = () => (minus() ? Math.max(params.a, params.b) : params.a); const low = () => (minus() ? Math.min(params.a, params.b) : params.b); const total = () => (minus() ? top() - low() : top() + low()); const write = (n) => format(n / scale());
    const refresh = () => { const sign = minus() ? '−' : '+'; readout('answer', `${write(top())} ${sign} ${write(low())} = ${write(total())}`); readout('check', minus() ? `${write(total())} + ${write(low())} = ${write(top())}` : `${write(total())} − ${write(low())} = ${write(top())}`); info(optionLabel('operation'), params.kind === 'decimal' ? labels.decimal : labels.notes[params.operation]); }; refresh();
    return {
        change() { clock = 0; refresh(); },
        step(dt) { clock += dt; if (clock > 9) clock = 0; },
        draw(ctx, w, h) {
            const width = 5; const digit = (n, i) => Math.floor(n / 10 ** i) % 10; const lead = params.kind === 'decimal' ? 3 : 1; const cell = Math.min(w * 0.13, h * 0.145, 82); const right = w / 2 + (cell * width) / 2; const y = [h * 0.2, h * 0.38, h * 0.63]; const now = Math.floor(clock / 1.2); let carry = 0;
            for (let i = 0; i < width; i++) { const x = right - (i + 0.5) * cell; const active = i === now && now < Math.max(String(params.a).length, String(params.b).length); if (active) rect(ctx, x - cell / 2 + 3, h * 0.08, cell - 6, h * 0.66, 'rgba(255, 209, 92, .16)', { radius: 10 }); const seen = (n) => n >= 10 ** i || i < lead; if (seen(top())) text(ctx, digit(top(), i), x, y[0], { size: cell * 0.6, weight: 800, color: colors.cyan }); if (seen(low())) text(ctx, digit(low(), i), x, y[1], { size: cell * 0.6, weight: 800, color: colors.orange });
                const raw = minus() ? digit(top(), i) - digit(low(), i) - carry : digit(top(), i) + digit(low(), i) + carry; if (carry && i <= now) text(ctx, minus() ? '•' : '1', x, h * 0.1, { size: cell * 0.32, weight: 800, color: colors.red }); carry = minus() ? (raw < 0 ? 1 : 0) : raw > 9 ? 1 : 0; if (i <= now && seen(total())) text(ctx, digit(total(), i), x, y[2], { size: cell * 0.6, weight: 800, color: colors.yellow }); }
            line(ctx, [[right - cell * width, h * 0.505], [right, h * 0.505]], colors.text, 4); text(ctx, minus() ? '−' : '+', Math.max(20, right - cell * width - 14), h * 0.29, { size: cell * 0.6, weight: 800 }); if (params.kind === 'decimal') y.forEach((v, i) => { if (i < 2 || now >= 2) circle(ctx, right - cell * 2, v + cell * 0.22, 5, colors.text); }); if (now >= width) text(ctx, `= ${write(total())}`, w * 0.42, h * 0.8, { size: 24, weight: 800, color: colors.yellow });
        },
    };
};
