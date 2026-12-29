/**
 * Tenglamani bosqichma-bosqich tenglashtirish: qatorlar birin-ketin ochiladi, elektronlar qaytaruvchidan oksidlovchiga o'tadi.
 * data.examples[kalit] = { lines: [tenglama qatorlari], from, to, electrons }; izohlar labels.notes[kalit] ichida, har qatorga bittadan.
 */
export default ({ params, labels, data, set, readout, info, formula, ball, circle, line, text, rect, colors }) => {
    let clock = 0;
    const example = () => data.examples[params.example];
    const refresh = () => {
        const { electrons, from, to } = example();
        readout('reducer', formula(from));
        readout('oxidizer', formula(to));
        readout('electrons', String(electrons));
        const step = Math.min(params.step, example().lines.length);
        info(`${labels.step} ${step}`, labels.notes[params.example][step - 1]);
    };
    refresh();
    return {
        change(id) { if (id === 'example') set('step', 1); refresh(); },
        action() { set('step', params.step >= example().lines.length ? 1 : params.step + 1); refresh(); },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const { lines, from, to, electrons } = example();
            const r = Math.min(34, h * 0.085);
            const [x1, x2, y] = [w * 0.2, w * 0.8, r + 26];
            ball(ctx, x1, y, r, colors.orange, '');
            ball(ctx, x2, y, r, colors.blue, '');
            text(ctx, formula(from), x1, y, { size: 15, weight: 800, color: '#10142A' });
            text(ctx, formula(to), x2, y, { size: 15, weight: 800, color: '#10142A' });
            text(ctx, labels.gives, x1, y + r + 13, { size: 11.5, color: colors.muted });
            text(ctx, labels.takes, x2, y + r + 13, { size: 11.5, color: colors.muted });
            for (let i = 0; i < Math.min(electrons, 10); i++) {
                const t = (clock * 0.35 + i / Math.min(electrons, 10)) % 1;
                const x = x1 + r + (x2 - x1 - 2 * r) * t;
                circle(ctx, x, y - Math.sin(t * Math.PI) * r * 0.9, 7, colors.yellow);
                text(ctx, 'e⁻', x, y - Math.sin(t * Math.PI) * r * 0.9, { size: 8, color: '#10142A', weight: 800 });
            }
            const top = y + r + 32;
            const step = Math.min(params.step, lines.length);
            const rowH = Math.min(58, (h - top - 54) / lines.length);
            lines.forEach((value, i) => {
                if (i >= step) { rect(ctx, w * 0.06, top + rowH * i + 3, w * 0.88, rowH - 7, null, { radius: 10, stroke: 'rgba(130, 150, 220, .2)', lineWidth: 1 }); return; }
                const on = i === step - 1;
                rect(ctx, w * 0.06, top + rowH * i + 3, w * 0.88, rowH - 7, on ? 'rgba(255, 209, 92, .16)' : 'rgba(120, 140, 220, .09)', { radius: 10, stroke: on ? colors.yellow : null, lineWidth: 2 });
                const shown = formula(value);
                let size = Math.min(19, rowH * 0.42);
                do { ctx.font = `700 ${size}px Inter, system-ui, sans-serif`; size--; } while (ctx.measureText(shown).width > w * 0.84 && size > 8);
                text(ctx, shown, w / 2, top + rowH * (i + 0.5), { size: size + 1, weight: 700, color: on ? colors.yellow : colors.text });
            });
        },
    };
};
