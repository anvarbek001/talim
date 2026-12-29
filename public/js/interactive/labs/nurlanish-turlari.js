/** Alfa, beta va gamma nurlari: magnit maydonda og'ishi va to'siqdan o'tishi. */
const STOP = { none: [0, 0, 0], paper: [1, 0, 0], aluminium: [1, 1, 0.1], lead: [1, 1, 0.85] };
export default ({ params, labels, readout, info, optionLabel, text, line, circle, rect, colors }) => {
    let [clock, wait] = [0, 0]; let rays = []; const refresh = () => { const [a, b, g] = STOP[params.shield]; readout('alpha', a ? labels.stopped : labels.passed); readout('beta', b ? labels.stopped : labels.passed); readout('gamma', g > 0.5 ? labels.weakened : labels.passed); info(optionLabel('shield'), labels.notes[params.shield]); }; refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; wait += dt; if (wait > 0.12) { wait = 0; const kind = Math.floor(Math.random() * 3); rays.push({ kind, x: 0, y: (Math.random() - 0.5) * 0.01, v: (Math.random() - 0.5) * 0.03, dead: false, luck: Math.random() }); } rays.forEach((r) => { const speed = [0.22, 0.45, 0.6][r.kind]; const bend = [-0.09, 0.85, 0][r.kind] * params.field; if (r.x > 0.08 && r.x < 0.5) r.v += bend * dt * 0.5; r.x += speed * dt; r.y += r.v * dt * 1.6; if (r.x > 0.62 && !r.checked) { r.checked = true; if (r.luck < STOP[params.shield][r.kind]) r.dead = true; } }); rays = rays.filter((r) => !r.dead && r.x < 1.1); },
        draw(ctx, w, h) {
            const [x0, y] = [w * 0.13, h * 0.45]; const long = w * 0.82; rect(ctx, 14, y - 38, x0 - 14, 76, '#5C6480', { radius: 8, stroke: '#A9B4D0' }); rect(ctx, x0 - 26, y - 5, 26, 10, '#10142A'); circle(ctx, x0 - 30, y, 8 + Math.sin(clock * 6) * 1.5, colors.green);
            if (params.field) { rect(ctx, x0 + long * 0.08, h * 0.1, long * 0.42, h * 0.68, 'rgba(90, 169, 255, .08)', { radius: 10, stroke: 'rgba(90, 169, 255, .4)' }); for (let i = 0; i < 5; i++) for (let j = 0; j < 5; j++) text(ctx, '×', x0 + long * (0.12 + i * 0.085), h * (0.16 + j * 0.14), { size: 15, color: 'rgba(127, 200, 255, .55)' }); text(ctx, 'B', x0 + long * 0.29, h * 0.055, { size: 16, weight: 800, color: colors.blue }); }
            const wide = { none: 0, paper: 4, aluminium: 14, lead: 40 }[params.shield]; if (wide) rect(ctx, x0 + long * 0.62, h * 0.08, wide, h * 0.74, { paper: '#F2F5FF', aluminium: '#C6D0E6', lead: '#59617A' }[params.shield], { radius: 3 }); rays.forEach((r) => { const [px, py] = [x0 + r.x * long, y + r.y * h]; if (r.kind === 0) { [[-4, -4], [4, -4], [-4, 4], [4, 4]].forEach(([a, b], i) => circle(ctx, px + a, py + b, 6, i % 3 ? '#C9D3F5' : '#FF6B6B')); } else if (r.kind === 1) circle(ctx, px, py, 5, colors.cyan); else line(ctx, Array.from({ length: 12 }, (_, i) => [px - i * 3, py + Math.sin(i * 1.4 + clock * 20) * 5]), colors.yellow, 2.5); });
            [['α', '#FF6B6B'], ['β', colors.cyan], ['γ', colors.yellow]].forEach(([name, tint], i) => { circle(ctx, w * (0.2 + i * 0.16), h - 40, 7, tint); text(ctx, name, w * (0.2 + i * 0.16) + 20, h - 40, { size: 20, weight: 800, color: tint }); });
        },
    };
};
