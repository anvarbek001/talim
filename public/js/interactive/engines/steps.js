/**
 * Qadamma-qadam zanjir: jarayon bosqichlari yoki moddalarning bir-biriga aylanishi.
 * labels.chains[kalit] = [[nomi, yozuvi, izohi], …]; yozuv keyingi bosqichga o'tish strelkasi ostida turadi.
 */
export default ({ params, labels, info, readout, formula, line, text, note, rect, circle, arrow, colors }) => {
    const TINTS = ['#5AA9FF', '#5FD38D', '#FFD15C', '#FF9F55', '#B79CFF', '#FF7A8A', '#7FE3FF', '#C3E06B'];
    let [clock, place, wait] = [0, 0, 0];
    const steps = () => labels.chains[params.chain ?? Object.keys(labels.chains)[0]];
    const show = () => {
        const list = steps();
        const i = Math.min(list.length - 1, Math.round(place));
        readout('step', `${i + 1} / ${list.length}`);
        info(`${i + 1}. ${formula(list[i][0])}`, list[i][2]);
    };
    show();
    let shown = 0;
    let goal = null;
    return {
        change() { place = 0; wait = 0; goal = null; shown = 0; show(); },
        action() { place = Math.round(place) >= steps().length - 1 ? 0 : Math.round(place) + 1; wait = 0; goal = null; shown = place; show(); },
        step(dt) {
            clock += dt;
            if (params.auto === false) return;
            if (goal === null) {
                wait += dt;
                if (wait < 3.2) return;
                wait = 0;
                if (place < steps().length - 1) { goal = place + 1; return; }
                [place, shown] = [0, 0];
                show();
                return;
            }
            place = Math.min(goal, place + dt * 1.1);
            if (place === goal) goal = null;
            if (Math.round(place) !== shown) { shown = Math.round(place); show(); }
        },
        draw(ctx, w, h) {
            const list = steps();
            const columns = w > 760 ? 4 : w > 520 ? 3 : 2;
            const rows = Math.ceil(list.length / columns);
            const [cw, ch] = [(w - 24) / columns, (h - 62) / rows];
            const at = (i) => { const row = Math.floor(i / columns); const c = i % columns; return [12 + cw * ((row % 2 ? columns - 1 - c : c) + 0.5), 14 + ch * (row + 0.5)]; };
            const [bw, bh] = [cw * 0.76, Math.min(ch * 0.66, 118)];
            const active = Math.round(place);
            list.slice(0, -1).forEach((_, i) => {
                const [[x1, y1], [x2, y2]] = [at(i), at(i + 1)];
                const done = place > i + 0.5;
                const flat = y1 === y2;
                const side = Math.sign(x2 - x1);
                arrow(ctx, flat ? x1 + (side * bw) / 2 : x1, flat ? y1 : y1 + bh / 2, flat ? x2 - (side * bw) / 2 - side * 2 : x2, flat ? y2 : y2 - bh / 2 - 2, done ? colors.green : 'rgba(150, 165, 215, .5)', 3);
            });
            list.forEach(([name, sign], i) => {
                const [x, y] = at(i);
                const on = i === active;
                const tint = TINTS[i % TINTS.length];
                const past = i <= active;
                ctx.globalAlpha = past ? 1 : 0.45;
                rect(ctx, x - bw / 2, y - bh / 2, bw, bh, on ? tint : 'rgba(45, 56, 100, .95)', { radius: 13, stroke: tint, lineWidth: on ? 3 + Math.sin(clock * 5) : 1.5 });
                const size = Math.min(15, Math.max(10.5, bw / 10.5));
                note(ctx, formula(name), x, y - (sign ? bh * 0.24 : bh * 0.08), bw - 10, { size, weight: 800, color: on ? '#10142A' : colors.text });
                if (sign) note(ctx, formula(sign), x, y + bh * 0.24, bw - 8, { size: Math.max(9.5, size - 2.5), color: on ? '#263056' : colors.muted });
                ctx.globalAlpha = 1;
            });
            const i = Math.min(list.length - 2, Math.floor(place));
            if (place > i && place < i + 1 && list.length > 1) {
                const [[x1, y1], [x2, y2]] = [at(i), at(i + 1)];
                const t = place - i;
                for (let k = 0; k < 5; k++) { const s = Math.max(0, t - k * 0.05); circle(ctx, x1 + (x2 - x1) * s, y1 + (y2 - y1) * s, 8 - k * 1.3, colors.yellow); }
            }
        },
    };
};
