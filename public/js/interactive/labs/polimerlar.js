/** Polimerlanish va polikondensatlanish: monomerlardan uzun zanjir hosil bo'lishi. */
export default function polymers({ params, labels, readout, set, colors, line, circle, text, rect, ball }) {
    const DATA = {
        pe: { mono: 'CH₂=CH₂', poly: '(–CH₂–CH₂–)ₙ', color: '#5AA9FF', unit: 28 }, pvc: { mono: 'CH₂=CHCl', poly: '(–CH₂–CHCl–)ₙ', color: '#5FD38D', unit: 62.5 },
        rubber: { mono: 'CH₂=C(CH₃)–CH=CH₂', poly: '(–CH₂–C(CH₃)=CH–CH₂–)ₙ', color: '#FFD15C', unit: 68 }, starch: { mono: 'C₆H₁₂O₆', poly: '(C₆H₁₀O₅)ₙ', color: '#FF9F55', unit: 162, water: true }, protein: { mono: 'H₂N–CHR–COOH', poly: '(–NH–CHR–CO–)ₙ', color: '#B79CFF', unit: 110, water: true },
    };
    const COUNT = 24;
    const loose = Array.from({ length: COUNT }, () => [Math.random(), Math.random(), Math.random() * 6]);
    let clock = 0;
    function describe() { const item = DATA[params.polymer]; readout('monomer', item.mono); readout('type', item.water ? labels.condensation : labels.polymerization); readout('chain', String(Math.max(1, Math.round((params.progress / 100) * COUNT)))); readout('use', labels.uses[params.polymer]); }
    describe();
    return {
        change(id) { if (id === 'polymer') set('progress', 0); describe(); },
        step(dt) { clock += dt; if (params.auto) { set('progress', params.progress >= 100 ? 0 : params.progress + dt * 9); describe(); } },
        draw(ctx, width, height) {
            const item = DATA[params.polymer];
            const joined = (params.progress / 100) * COUNT;
            const perRow = width < 480 ? 6 : 8;
            const [w, h] = [width - 60, height - 140];
            const rows = Math.ceil(COUNT / perRow);
            const r = Math.min(19, w / perRow / 3, h / rows / 2.6);
            const chain = (i) => { const row = Math.floor(i / perRow); const c = row % 2 ? perRow - 1 - (i % perRow) : i % perRow; return [30 + (w * (c + 0.5)) / perRow, 56 + (h * (row + 0.5)) / rows + Math.sin(clock * 1.4 + i * 0.6) * 5 + (i % 2 ? 7 : -7)]; };
            const free = ([a, b, t]) => [30 + a * w + Math.sin(clock * 0.8 + t) * 14, 56 + b * h + Math.cos(clock * 0.7 + t) * 14];
            const at = loose.map((one, i) => { const k = Math.min(1, Math.max(0, joined - i)); const [fx, fy] = free(one); const [cx, cy] = chain(i); return [fx + (cx - fx) * k, fy + (cy - fy) * k, k]; });
            for (let i = 1; i < COUNT; i++) if (at[i][2] >= 1) line(ctx, [at[i - 1].slice(0, 2), at[i].slice(0, 2)], '#fff', 4);
            at.forEach(([x, y, k], i) => {
                ctx.globalAlpha = k > 0 ? 1 : 0.6;
                ball(ctx, x, y, r, item.color);
                if (k === 0 && !item.water) { line(ctx, [[x - r * 0.5, y - 3], [x + r * 0.5, y - 3]], '#10142A', 2.5); line(ctx, [[x - r * 0.5, y + 3], [x + r * 0.5, y + 3]], '#10142A', 2.5); }
                ctx.globalAlpha = 1;
                if (item.water && i > 0 && k > 0 && k < 1) { circle(ctx, x, y - r - 14 * k, 6, '#FF5F6B'); circle(ctx, x - 6, y - r - 14 * k + 5, 4, '#fff'); circle(ctx, x + 6, y - r - 14 * k + 5, 4, '#fff'); text(ctx, 'H₂O', x + 16, y - r - 16 * k, { align: 'left', size: 11, color: colors.cyan }); }
            });
            rect(ctx, 10, 8, width - 20, 30, 'rgba(142, 153, 199, .12)', { radius: 8 });
            text(ctx, `n ${item.mono} → ${item.poly}${item.water ? ' + H₂O' : ''}`, width / 2, 24, { size: Math.min(14, width * 0.034) });
        },
    };
}
