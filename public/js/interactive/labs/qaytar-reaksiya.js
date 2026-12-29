/** Qaytar reaksiya A ⇄ B: to'g'ri va teskari tezliklar tenglashganda muvozanat qaror topadi. */
export default ({ params, labels, readout, info, format, swarm, rect, circle, text, line, axes, arrow, colors }) => {
    let [clock, t, a, wait] = [0, 0, 1, 0];
    let history = [];
    const N = 60;
    const crowd = swarm(N, () => ({ b: false, flash: 0 }));
    let stage = -1;
    const refresh = () => {
        const K = params.forward / params.backward;
        const [v1, v2] = [params.forward * a, params.backward * (1 - a)];
        readout('constant', format(K)); readout('speeds', `${format(v1, 1)} / ${format(v2, 1)}`); readout('share', `${format((1 - a) * 100, 0)}% B`);
        const now = Math.abs(v1 - v2) < 0.05 * (params.forward + params.backward) ? 1 : 0;
        if (now !== stage) { stage = now; info(labels.states[now][0], labels.states[now][1]); }
    };
    const reset = () => { [t, a, history, stage] = [0, params.start === 'a' ? 1 : 0, [], -1]; crowd.items.forEach((x) => { x.b = params.start === 'b'; }); refresh(); };
    reset();
    return {
        change(id) { if (id === 'start') reset(); else { stage = -1; refresh(); } },
        action: reset,
        step(dt) {
            clock += dt; t += dt; wait += dt;
            crowd.step(dt, 0.16);
            a += (params.backward * (1 - a) - params.forward * a) * dt * 0.06;
            const goal = Math.round((1 - a) * N);
            const made = crowd.items.filter((x) => x.b).length;
            if (made !== goal) { const x = crowd.items.find((item) => item.b === made > goal); if (x) Object.assign(x, { b: !x.b, flash: 1 }); }
            if (Math.random() < dt * (params.forward * a + 0.5) * 0.7) { const [p, q] = [crowd.items.find((x) => !x.b && !x.flash), crowd.items.find((x) => x.b && !x.flash)]; if (p && q) { Object.assign(p, { b: true, flash: 1 }); Object.assign(q, { b: false, flash: 1 }); } }
            crowd.items.forEach((x) => { x.flash = Math.max(0, x.flash - dt * 1.6); });
            if (wait > 0.12) { wait = 0; if (history.length < 170) history.push(a); refresh(); }
        },
        draw(ctx, w, h) {
            const wide = w > 560;
            const box = wide ? [14, 20, w * 0.42, h * 0.56] : [12, 12, w - 24, h * 0.4];
            rect(ctx, ...box, 'rgba(130, 160, 240, .08)', { radius: 14, stroke: '#C9D3F5' });
            crowd.each([box[0] + 12, box[1] + 12, box[2] - 24, box[3] - 24], (item, x, y) => { circle(ctx, x, y, 8, item.b ? colors.green : colors.orange); if (item.flash) circle(ctx, x, y, 9 + (1 - item.flash) * 13, null, `rgba(255, 255, 255, ${item.flash})`, 2); });
            if (wide) {
                const [x, y] = [box[0] + box[2] / 2, h * 0.76];
                text(ctx, 'A', x - 92, y, { size: 26, weight: 800, color: colors.orange }); text(ctx, 'B', x + 92, y, { size: 26, weight: 800, color: colors.green });
                const unit = 104 / Math.max(params.forward, params.backward);
                arrow(ctx, x - 52, y - 9, x - 52 + Math.max(9, params.forward * a * unit), y - 9, colors.orange, 5);
                arrow(ctx, x + 52, y + 9, x + 52 - Math.max(9, params.backward * (1 - a) * unit), y + 9, colors.green, 5);
            }
            const at = axes(ctx, wide ? [w * 0.53, 48, w - 22, h - 92] : [46, h * 0.4 + 46, w - 22, h - 72], { x: labels.time, y: 'C, mol/L', minX: 0, maxX: 170, minY: 0, maxY: 1.05 });
            if (history.length > 1) { line(ctx, history.map((x, i) => at(i, x)), colors.orange, 3.5); line(ctx, history.map((x, i) => at(i, 1 - x)), colors.green, 3.5); text(ctx, '[A]', ...((p) => [p[0] + 14, p[1] - 10])(at(Math.min(155, history.length), history.at(-1))), { size: 13, color: colors.orange }); text(ctx, '[B]', ...((p) => [p[0] + 14, p[1] + 12])(at(Math.min(155, history.length), 1 - history.at(-1))), { size: 13, color: colors.green }); }
        },
    };
};
