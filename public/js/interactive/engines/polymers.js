/** Polimer zanjirlari: rezina cho'zilishi, tolaning tortilishi, plastmassaning qizishi, kraxmal va sellyuloza shakli. data.mode shuni tanlaydi. */
export default ({ params, labels, data, readout, info, optionLabel, format, line, circle, text, arrow, rect, colors }) => {
    let clock = 0;
    const TINTS = ['#7FE3FF', '#5FD38D', '#FFD15C', '#FF9F55', '#B79CFF', '#FF7A8A'];
    const LINKS = 26;
    const state = () => {
        const option = data.options?.[params.kind] ?? {};
        if (data.mode === 'rubber') { const links = params.sulfur; const broken = params.pull > 55 + links * 1.5; return { straight: params.pull / 100, wiggle: 0.5, cross: links, slip: broken && links < 8, span: 0.5 + params.pull / 220 }; }
        if (data.mode === 'fiber') return { straight: params.pull / 100, wiggle: 0.18, cross: option.cross * (params.pull / 100), span: 0.62 + params.pull / 320, order: true };
        if (data.mode === 'heat') { const hot = Math.max(0, (params.temperature - option.soft) / 60); return { straight: 0.35, wiggle: 0.12 + Math.min(1.6, hot) * (option.set ? 0.1 : 1), cross: option.set ? 14 : 0, span: 0.8, flow: option.set ? 0 : Math.min(1, hot), burnt: params.temperature > option.burn }; }
        return { straight: params.kind === 'cellulose' ? 1 : 0, wiggle: 0.12, cross: params.kind === 'cellulose' ? 16 : 0, span: 0.86, helix: params.kind === 'amylose', branch: params.kind === 'amylopectin' };
    };
    const refresh = () => {
        const s = state();
        if (data.mode === 'rubber') {
            readout('stretch', `${format(params.pull, 0)}%`);
            readout('state', s.slip ? labels.states.slip : params.sulfur > 30 ? labels.states.hard : params.sulfur < 1 ? labels.states.raw : labels.states.elastic);
        } else if (data.mode === 'fiber') {
            readout('strength', `${format((data.options[params.kind].strength * (0.3 + 0.7 * params.pull / 100)), 0)} MPa`);
            readout('origin', labels.origins[params.kind]);
        } else if (data.mode === 'heat') {
            readout('state', s.burnt ? labels.states.burnt : data.options[params.kind].set ? labels.states.solid : s.flow > 0.6 ? labels.states.melt : s.flow > 0 ? labels.states.soft : labels.states.solid);
            readout('soft', data.options[params.kind].set ? labels.states.never : `${data.options[params.kind].soft} °C`);
        } else {
            readout('shape', labels.shapes[params.kind]);
            readout('iodine', params.iodine ? (params.kind === 'cellulose' ? labels.none : params.kind === 'amylose' ? labels.blue : labels.violet) : '—');
        }
        const title = params.kind ? optionLabel('kind') : labels.title;
        info(title, params.kind ? labels.notes[params.kind] : labels.notes[s.slip ? 'slip' : params.sulfur < 1 ? 'raw' : 'elastic']);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; },
        draw(ctx, w, h) {
            const s = state();
            const rows = 6;
            const wide = w * s.span;
            const left = (w - wide) / 2;
            const all = [];
            for (let row = 0; row < rows; row++) {
                const y = 44 + ((h - 110) * (row + 0.5)) / rows;
                const amp = (1 - s.straight) * ((h - 110) / rows) * 0.62;
                const chain = Array.from({ length: LINKS }, (_, i) => {
                    const t = i / (LINKS - 1);
                    const shake = s.wiggle * 6;
                    let [x, dy] = [left + wide * t, Math.sin(i * 1.15 + row * 1.7) * amp + Math.sin(i * 0.52 + row) * amp * 0.5];
                    if (s.helix) { x = left + wide * t + Math.cos(i * 1.05) * 13; dy = Math.sin(i * 1.05) * 20; }
                    if (s.straight === 1 && s.order === undefined) dy = (i % 2 ? 3 : -3);
                    if (s.flow) { x += Math.sin(clock * 0.8 + row * 2) * 26 * s.flow; dy += Math.sin(clock * 1.1 + i * 0.4 + row * 1.3) * 16 * s.flow; }
                    if (s.slip) x += (row % 2 ? 1 : -1) * w * 0.07;
                    return [x + Math.sin(clock * 6 + i * 2.1 + row) * shake * 0.5, y + dy + Math.cos(clock * 5 + i * 1.7 + row * 3) * shake * 0.5];
                });
                all.push(chain);
            }
            const count = Math.round(Math.min(24, s.cross * (data.mode === 'rubber' ? 0.6 : 1)));
            for (let k = 0; k < count; k++) {
                const row = k % (rows - 1);
                const i = (k * 7 + row * 3) % (LINKS - 1);
                const [a, b] = [all[row][i], all[row + 1][i]];
                line(ctx, [a, b], data.mode === 'rubber' ? colors.yellow : 'rgba(255, 255, 255, .5)', data.mode === 'rubber' ? 4 : 1.8, data.mode === 'rubber' ? [] : [4, 4]);
                if (data.mode === 'rubber') { const [mx, my] = [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2]; circle(ctx, mx, my, 8, colors.yellow); text(ctx, 'S', mx, my + 0.5, { size: 10, color: '#10142A', weight: 800 }); }
            }
            all.forEach((chain, row) => {
                const tint = s.burnt ? '#5B5560' : TINTS[row];
                line(ctx, chain, tint, 3);
                chain.forEach(([x, y]) => circle(ctx, x, y, 5, tint));
                if (s.branch) for (let i = 4; i < LINKS; i += 7) { const [x, y] = chain[i]; const side = row % 2 ? 1 : -1; const twig = [[x, y], [x + 11, y + side * 14], [x + 25, y + side * 22], [x + 40, y + side * 25]]; line(ctx, twig, tint, 2.5); twig.slice(1).forEach(([a, b]) => circle(ctx, a, b, 4, tint)); }
                if (params.iodine && !s.straight) for (let i = 2; i < LINKS; i += s.branch ? 6 : 3) circle(ctx, chain[i][0], 44 + ((h - 110) * (row + 0.5)) / rows, 5, s.branch ? '#A43BD1' : '#3E4BFF', '#FFFFFF', 1);
            });
            if (params.pull !== undefined && params.pull > 3) { const d = 14 + params.pull * 0.3; arrow(ctx, left - 8, h * 0.45, left - 8 - Math.min(d, left - 14), h * 0.45, colors.red, 4); arrow(ctx, w - left + 8, h * 0.45, w - left + 8 + Math.min(d, left - 14), h * 0.45, colors.red, 4); }
            if (data.mode === 'heat') { const t = Math.min(1, params.temperature / 350); rect(ctx, 16, h - 34, w * 0.5, 9, 'rgba(255, 255, 255, .12)', { radius: 5 }); rect(ctx, 16, h - 34, w * 0.5 * t, 9, t > 0.5 ? colors.red : colors.orange, { radius: 5 }); }
            if (s.burnt) for (let i = 0; i < 18; i++) { const life = (clock * 0.3 + i * 0.27) % 1; ctx.globalAlpha = 0.35 * (1 - life); circle(ctx, w * (0.2 + ((i * 0.7549) % 1) * 0.6), h * 0.6 - life * h * 0.5, 8 + life * 18, '#8B8F9C'); ctx.globalAlpha = 1; }
        },
    };
};
