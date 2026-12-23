/** Daraja va uning xossalari: xonalar soni, katta o'sish, manfiy ko'rsatkich. */
export default function powers({ params, labels, readout, format, colors, text, rect, bars }) {
    const sup = (n) => String(n).split('').map((c) => (c === '-' ? '⁻' : '⁰¹²³⁴⁵⁶⁷⁸⁹'[c])).join('');
    const value = (n) => params.base ** n;
    const show = (v) => (Math.abs(v) >= 1 || v === 0 ? format(v) : `1/${format(1 / v)}`);
    function describe() {
        const { base, m, n } = params;
        const e = { multiply: m + n, divide: m - n, power: m * n }[params.rule];
        readout('rule', { multiply: 'aᵐ · aⁿ = aᵐ⁺ⁿ', divide: 'aᵐ : aⁿ = aᵐ⁻ⁿ', power: '(aᵐ)ⁿ = aᵐⁿ' }[params.rule]);
        readout('example', { multiply: `${base}${sup(m)} · ${base}${sup(n)} = ${base}${sup(e)}`, divide: `${base}${sup(m)} : ${base}${sup(n)} = ${base}${sup(e)}`, power: `(${base}${sup(m)})${sup(n)} = ${base}${sup(e)}` }[params.rule]); readout('value', show(value(e))); readout('note', e === 0 ? labels.zero : e < 0 ? labels.negative : labels.positive);
    }
    describe();
    return {
        change: describe,
        draw(ctx, width, height) {
            const { base, m, n, rule } = params; const s = Math.min(30, (width - 40) / 13);
            const row = (count, y, color, start = 0, crossed = 0) => { for (let i = 0; i < count; i++) { const x = 20 + start + i * (s + 2); const off = i < crossed; rect(ctx, x, y, s, s, off ? 'rgba(142, 153, 199, .18)' : color, { radius: 5 }); text(ctx, String(base), x + s / 2, y + s / 2, { color: off ? colors.muted : '#10142A', weight: 800, size: s * 0.52 }); } };
            text(ctx, labels.factors, 20, 20, { align: 'left', size: 12.5, color: colors.muted });
            if (rule === 'multiply') { row(m, 38, colors.blue); row(n, 38 + s + 8, colors.yellow); } else if (rule === 'divide') { const common = Math.min(m, n); row(m, 38, colors.blue, 0, common); rect(ctx, 20, 38 + s + 4, Math.max(m, n) * (s + 2), 2, colors.text); row(n, 38 + s + 10, colors.yellow, 0, common); } else for (let i = 0; i < n; i++) row(m, 34 + i * (s + 3), [colors.blue, colors.yellow, colors.green, colors.orange, colors.purple][i % 5]);
            const top = Math.max(38 + 2 * s + 50, rule === 'power' ? 34 + n * (s + 3) + 52 : 0);
            const list = Array.from({ length: 6 }, (_, i) => ({ label: `${base}${sup(i)}`, value: value(i), color: i === m ? colors.blue : i === n ? colors.yellow : colors.purple, shown: format(value(i)) }));
            bars(ctx, [20, Math.min(top, height * 0.6), width - 20, height - 76], list, value(5));
        },
    };
}
