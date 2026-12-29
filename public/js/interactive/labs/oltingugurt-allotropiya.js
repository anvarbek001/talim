/** Oltingugurt qizdirilganda: S₈ halqalari erkin harakatlanadi, keyin uzilib zanjirga aylanadi. */
export default ({ params, labels, readout, info, format, circle, line, rect, text, flame, colors }) => {
    let clock = 0;
    let plastic = false;
    const form = () => (plastic ? 5 : params.temperature < 95 ? 0 : params.temperature < 119 ? 1 : params.temperature < 160 ? 2 : params.temperature < 445 ? 3 : 4);
    const TINT = ['#F2D93B', '#F0C92E', '#E9B21F', '#8E3B16', '#C98A3A', '#A8641F'];
    const refresh = () => { const f = form(); readout('form', labels.forms[f][0]); readout('color', labels.forms[f][1]); readout('particles', labels.forms[f][2]); info(labels.forms[f][0], labels.forms[f][3]); };
    refresh();
    return {
        change() { plastic = false; refresh(); },
        action() { plastic = params.temperature >= 160 && params.temperature < 445; if (plastic) refresh(); else info(labels.forms[form()][0], labels.hotter); },
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const f = form();
            const box = [w * 0.05, 18, w * 0.9, h - 104];
            rect(ctx, ...box, f === 4 ? 'rgba(201, 138, 58, .12)' : 'rgba(242, 217, 59, .07)', { radius: 16, stroke: TINT[f], lineWidth: 2.5 });
            const s = Math.min(box[2] / 7, box[3] / 4.4);
            if (f <= 2) {
                for (let row = 0; row < 4; row++) for (let c = 0; c < 6; c++) {
                    const drift = f === 2 ? 16 : 1.4;
                    const x = box[0] + box[2] * ((c + 0.5 + (f === 1 && row % 2 ? 0.3 : 0)) / 6.3) + Math.sin(clock * (f === 2 ? 1 : 8) + row * 5 + c * 2) * drift;
                    const y = box[1] + box[3] * ((row + 0.5) / 4) + Math.cos(clock * (f === 2 ? 0.8 : 7) + c * 4 + row) * drift;
                    const turn = f === 2 ? clock * 0.6 + row + c : f === 1 ? 0.4 : (row + c) % 2 ? 0.2 : -0.2;
                    const ring = Array.from({ length: 9 }, (_, i) => { const a = (i / 8) * 6.283; const k = s * (i % 2 ? 0.27 : 0.36); const [px, py] = [Math.cos(a) * k * 1.2, Math.sin(a) * k * 0.8]; return [x + px * Math.cos(turn) - py * Math.sin(turn), y + px * Math.sin(turn) + py * Math.cos(turn)]; });
                    line(ctx, ring, '#B8921A', 3);
                    ring.slice(0, 8).forEach((p) => circle(ctx, ...p, s * 0.095, TINT[f], '#7A5C08'));
                }
            } else if (f === 4) for (let i = 0; i < 22; i++) { const x = box[0] + 24 + ((i * 0.7549 + clock * 0.09 * (1 + (i % 3))) % 1) * (box[2] - 48); const y = box[1] + 24 + ((i * 0.5698 + clock * 0.07 * (1 + (i % 2))) % 1) * (box[3] - 48); const a = clock * 2 + i; line(ctx, [[x - Math.cos(a) * 9, y - Math.sin(a) * 9], [x + Math.cos(a) * 9, y + Math.sin(a) * 9]], '#B8921A', 4); [-1, 1].forEach((k) => circle(ctx, x + Math.cos(a) * 9 * k, y + Math.sin(a) * 9 * k, 8, TINT[f])); } else for (let row = 0; row < 7; row++) {
                const move = plastic ? 0.15 : 1;
                const chain = Array.from({ length: 30 }, (_, i) => [box[0] + 16 + ((box[2] - 32) * i) / 29, box[1] + (box[3] * (row + 0.5)) / 7 + Math.sin(i * 0.9 + row * 2 + clock * move) * box[3] * 0.045 + Math.sin(i * 0.35 + row + clock * 0.5 * move) * box[3] * 0.04]);
                line(ctx, chain, '#6B2E10', 3);
                chain.forEach((p) => circle(ctx, ...p, 7, TINT[f], '#40200C'));
            }
            if (params.temperature > 40 && !plastic) [-1, 0, 1].forEach((k) => flame(ctx, w / 2 + k * 44, h - 34, 16 + params.temperature * 0.06, clock + k));
            text(ctx, plastic ? labels.water : `${format(params.temperature, 0)} °C`, w * 0.06, h - 48, { size: 18, align: 'left', weight: 800, color: plastic ? colors.cyan : colors.orange });
        },
    };
};
