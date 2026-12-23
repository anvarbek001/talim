/** Chiziqli tenglama tarozida: ax + b = cx + d. */
export default function equation({ params, labels, readout, format, colors, line, circle, text, rect, shape }) {
    let stage = 0;
    let tilt = 0;
    const root = () => (params.a === params.c ? null : (params.d - params.b) / (params.a - params.c));
    const side = (k, n) => [k ? `${k === 1 ? '' : k === -1 ? '−' : format(k)}x` : '', n ? `${k ? (n < 0 ? ' − ' : ' + ') : n < 0 ? '−' : ''}${format(Math.abs(n))}` : ''].join('') || '0';
    /* Har bosqichdagi [a, b, c, d] */
    function stages() { const { a, b, c, d } = params; const least = Math.min(a, c); const small = Math.min(b, d); const list = [[a, b, c, d]]; if (least) list.push([a - least, b, c - least, d]); if (small) list.push([a - least, b - small, c - least, d - small]); const x = root(); if (x !== null && Math.abs(a - c) > 1) list.push(a > c ? [1, 0, 0, x] : [0, x, 1, 0].map((v) => v)); return list; }
    const now = () => { const list = stages(); return list[Math.min(stage, list.length - 1)]; };
    function describe() { const [a, b, c, d] = now(); readout('equation', `${side(a, b)} = ${side(c, d)}`); const x = root(); readout('root', x === null ? (params.b === params.d ? labels.any : labels.none) : `x = ${format(x)}`); readout('check', x === null ? '—' : `${format(params.a * x + params.b)} = ${format(params.c * x + params.d)}`); readout('step', `${Math.min(stage, stages().length - 1) + 1} / ${stages().length}`); }
    describe();
    return {
        change() { stage = 0; describe(); },
        action(id) { stage = id === 'next' ? (stage + 1) % stages().length : 0; describe(); },
        step(dt) { const x = root(); const goal = x === null ? Math.max(-0.16, Math.min(0.16, (params.d - params.b) * 0.03)) : 0; tilt += (goal - tilt) * dt * 3; },
        draw(ctx, width, height) {
            const [cx, cy] = [width / 2, height * 0.3]; const half = Math.min(width * 0.27, 210);
            const base = height * 0.76;
            line(ctx, [[cx, cy], [cx, base]], '#8E99C7', 7); shape(ctx, [[cx - 46, base + 10], [cx + 46, base + 10], [cx, base - 12]], '#8E99C7');
            const [dx, dy] = [Math.cos(tilt) * half, Math.sin(tilt) * half]; line(ctx, [[cx - dx, cy - dy], [cx + dx, cy + dy]], '#C6D0E6', 6); circle(ctx, cx, cy, 8, colors.yellow);
            const [a, b, c, d] = now();
            [[cx - dx, cy - dy, a, b], [cx + dx, cy + dy, c, d]].forEach(([x, y, k, n]) => {
                const w = Math.min(width * 0.43, 220); const pan = y + height * 0.33;
                line(ctx, [[x, y], [x - w * 0.42, pan]], colors.axis, 1.5); line(ctx, [[x, y], [x + w * 0.42, pan]], colors.axis, 1.5);
                rect(ctx, x - w / 2, pan, w, 9, '#C6D0E6', { radius: [0, 0, 9, 9] });
                const s = 24; const cols = Math.floor(w / (s + 2)); const units = Math.floor(Math.abs(n) + 1e-9); const rest = Math.abs(n) - units;
                const items = [...Array(Math.round(Math.abs(k))).fill('x'), ...Array(Math.min(units, 24)).fill('1'), ...(rest > 0.01 ? ['·'] : [])];
                items.forEach((item, i) => { const row = Math.floor(i / cols); const count = Math.min(cols, items.length - row * cols); const px = x + ((i % cols) - (count - 1) / 2) * (s + 2); const py = pan - s / 2 - 1 - row * (s + 2); if (item === 'x') { rect(ctx, px - s / 2, py - s / 2, s, s, colors.purple, { radius: 5 }); text(ctx, 'x', px, py, { color: '#10142A', weight: 800, size: 15 }); } else if (item === '1') { circle(ctx, px, py, s / 2 - 1, colors.yellow); text(ctx, '1', px, py, { color: '#10142A', weight: 800, size: 12 }); } else { circle(ctx, px, py, 7, colors.orange); } });
            });
            text(ctx, `${side(a, b)} = ${side(c, d)}`, cx, 26, { size: 20, weight: 800 });
            text(ctx, labels.next, 14, height - 26, { align: 'left', size: 12, color: colors.muted });
        },
    };
}
