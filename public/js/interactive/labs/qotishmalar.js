/** Qotishmalar: begona atomlar panjarani qiyshaytiradi, qatlamlar qiyin siljiydi. */
const KINDS = { bronze: ['#D88A54', '#A7B7C9', 1.13, 30, 7], brass: ['#D88A54', '#F1D77A', 0.95, 40, 4], steel: ['#9AA3B5', '#3B4058', 0.42, 2, 90], dural: ['#C6D0E6', '#D88A54', 0.89, 6, 26] };
export default ({ params, labels, readout, info, optionLabel, format, ball, circle, arrow, rect, text, colors }) => {
    let [clock, slide] = [0, 0];
    const hardness = () => { const [, , , , gain] = KINDS[params.alloy]; return 40 + params.percent * gain; };
    const refresh = () => { readout('hardness', `${format(hardness(), 0)} HB`); readout('slip', params.force > hardness() / 3 ? labels.moves : labels.holds); info(optionLabel('alloy'), params.percent < 0.1 ? labels.pure : labels.notes[params.alloy]); };
    refresh();
    return {
        change(id) { if (id === 'alloy') params.percent = Math.min(params.percent, KINDS[params.alloy][3]); refresh(); },
        step(dt) { clock += dt; const goal = Math.max(0, params.force - hardness() / 3) / 60; slide += (Math.min(2, goal * 3) - slide) * dt * 2; },
        draw(ctx, w, h) {
            const [main, guest, scale] = KINDS[params.alloy];
            const [rows, cols] = [6, w > 560 ? 11 : 8];
            const r = Math.min((w * 0.8) / cols / 2, (h - 110) / rows / 1.9);
            const small = scale < 0.5;
            for (let row = 0; row < rows; row++) for (let c = 0; c < cols; c++) {
                const i = row * cols + c;
                const share = params.alloy === 'steel' ? params.percent * 9 : params.percent;
                const own = ((i * 0.618034) % 1) * 100 < share;
                const push = slide * (rows - 1 - row) * r * 0.62;
                const bend = own && !small ? 0 : Math.sin(i * 7.1) * Math.min(4, share * 0.12);
                const x = w * 0.46 + (c - (cols - 1) / 2) * r * 2 + (row % 2) * r + push + Math.sin(clock * 10 + i) * 0.7;
                const y = h * 0.42 + (row - (rows - 1) / 2) * r * 1.76 + bend;
                ball(ctx, x, y, r * (own && !small ? scale : 1) * 0.97, own && !small ? guest : main);
                if (own && small) circle(ctx, x + r, y + r * 0.62, r * 0.36, guest, '#FFFFFF', 1.5);
            }
            if (params.force > 2) arrow(ctx, 14, h * 0.42 - r * 4.4, 14 + params.force * 0.9, h * 0.42 - r * 4.4, colors.red, 5);
            const width = w * 0.6;
            rect(ctx, 18, h - 38, width, 12, 'rgba(255, 255, 255, .1)', { radius: 6 });
            rect(ctx, 18, h - 38, width * Math.min(1, hardness() / 260), 12, colors.orange, { radius: 6 });
            text(ctx, `${labels.hard}: ${format(hardness(), 0)} HB`, 18, h - 54, { size: 13, align: 'left' });
        },
    };
};
