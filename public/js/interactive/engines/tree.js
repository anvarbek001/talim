/**
 * Tasnif daraxti: tanlangan modda ildizdan o'z sinfigacha tushadi.
 * data.tree[tugun] = ota tuguni (ildizda null), data.examples[modda] = { leaf, formula }; matnlar labels.nodes va labels.notes ichida.
 */
export default ({ params, labels, data, info, readout, optionLabel, formula, circle, line, rect, note, colors }) => {
    let [clock, way] = [0, 0];
    const depth = (id) => (data.tree[id] ? depth(data.tree[id]) + 1 : 0);
    const levels = [];
    Object.keys(data.tree).forEach((id) => { (levels[depth(id)] ??= []).push(id); });
    const path = () => { const list = []; for (let id = data.examples[params.example].leaf; id; id = data.tree[id]) list.unshift(id); return list; };
    const refresh = () => {
        way = 0;
        const list = path();
        readout('formula', formula(data.examples[params.example].formula));
        readout('kind', labels.nodes[list[list.length - 1]]);
        info(optionLabel('example'), labels.notes[params.example]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; way = Math.min(way + dt * 0.9, path().length + 0.5); },
        draw(ctx, w, h) {
            const list = path();
            const spots = {};
            const rowH = (h - 70) / levels.length;
            levels.forEach((ids, row) => ids.forEach((id, i) => { spots[id] = [12 + ((w - 24) * (i + 0.5)) / ids.length, 14 + rowH * (row + 0.5), Math.min((w - 24) / ids.length - 8, 210)]; }));
            const reached = (id) => list.indexOf(id) >= 0 && way >= list.indexOf(id);
            const half = Math.min(rowH * 0.31, 30);
            Object.entries(data.tree).forEach(([id, parent]) => { if (parent) { const [[x1, y1], [x2, y2]] = [spots[parent], spots[id]]; const middle = (y1 + y2) / 2; line(ctx, [[x1, y1 + half], [x1, middle], [x2, middle], [x2, y2 - half]], reached(id) ? colors.yellow : 'rgba(140, 158, 215, .4)', reached(id) ? 4 : 2); } });
            Object.entries(spots).forEach(([id, [x, y, wide]]) => {
                const on = reached(id);
                const end = on && id === list[list.length - 1];
                rect(ctx, x - wide / 2, y - half, wide, half * 2, end ? colors.green : on ? '#4A5FC4' : 'rgba(45, 56, 100, .95)', { radius: 11, stroke: on ? colors.yellow : '#56659E', lineWidth: on ? 2.5 : 1.2 });
                const size = Math.min(14, Math.max(8.5, wide / 10.5));
                const lines = labels.nodes[id].length * size * 0.56 > wide - 8 ? 2 : 1;
                note(ctx, labels.nodes[id], x, y - (lines - 1) * size * 0.68, wide - 8, { size, weight: 800, color: end ? '#10142A' : colors.text });
            });
            const i = Math.min(list.length - 1, Math.floor(way));
            const next = spots[list[Math.min(list.length - 1, i + 1)]];
            const t = Math.min(1, way - i);
            const [x, y] = [spots[list[i]][0] + (next[0] - spots[list[i]][0]) * t, spots[list[i]][1] + (next[1] - spots[list[i]][1]) * t];
            if (way < list.length - 1) circle(ctx, x, y, 9 + Math.sin(clock * 8), colors.yellow, '#FFFFFF', 2);
            else note(ctx, formula(data.examples[params.example].formula), Math.min(w - 90, Math.max(70, next[0])), next[1] + half + 16, 200, { size: 17, weight: 800, color: colors.yellow });
        },
    };
};
