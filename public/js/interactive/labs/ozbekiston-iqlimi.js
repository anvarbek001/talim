/** O'zbekiston shaharlari iqlimi, 1991–2020-yillar o'rtachasi. */
export default function climate({ params, labels, readout, format, set, optionLabel, colors, line, circle, text }) {
    const DATA = {
        tashkent: { t: [2.3, 4.2, 10.2, 15.9, 21.1, 26.2, 28.3, 26.6, 21.0, 14.4, 8.1, 3.5], p: [54.9, 72.1, 66.4, 63.3, 41.1, 16.8, 3.4, 2.1, 4.6, 23.7, 51.2, 58.4], year: [15.2, 458.0] },
        samarkand: { t: [2.3, 4.0, 9.3, 15.2, 20.4, 25.4, 27.2, 25.6, 20.6, 14.1, 8.0, 3.7], p: [41.1, 52.2, 73.2, 62.9, 40.0, 6.8, 1.6, 1.6, 2.7, 16.0, 40.3, 39.2], year: [14.7, 377.6] },
        fergana: { t: [0.5, 3.2, 9.9, 16.3, 21.4, 25.9, 27.8, 26.3, 21.2, 14.1, 7.1, 1.9], p: [16.0, 21.6, 25.1, 22.5, 21.4, 13.6, 4.5, 3.8, 4.0, 13.9, 18.9, 22.0], year: [14.6, 187.3] },
        termez: { t: [4.6, 6.9, 12.7, 19.2, 25.0, 29.5, 30.8, 28.6, 23.4, 16.9, 10.4, 5.5], p: [22.9, 29.6, 31.5, 24.3, 9.5, 1.3, 0.2, 0, 0.5, 3.0, 20.0, 17.8], year: [17.8, 160.6] },
        nukus: { t: [-3.7, -1.4, 6.4, 15.1, 22.3, 27.7, 29.4, 27.1, 20.1, 12.0, 3.6, -2.0], p: [9.6, 9.2, 16.3, 16.6, 11.5, 3.4, 2.5, 1.7, 2.8, 7.1, 12.8, 10.6], year: [13.1, 104.1] },
    };
    const COLOR = { tashkent: colors.yellow, samarkand: colors.green, fergana: colors.cyan, termez: colors.red, nukus: colors.purple };
    let stored = 0;
    let shape = null;

    function describe() {
        const { t, p, year } = DATA[params.city];
        const i = params.month - 1;
        readout('now', labels.months[i]);
        readout('temperature', `${format(t[i], 1)} °C`);
        readout('rain', `${format(p[i], 1)} ${labels.mm}`);
        readout('yearTemperature', `${format(year[0], 1)} °C`);
        readout('yearRain', `${format(year[1], 0)} ${labels.mm}`);
        readout('range', `${format(Math.max(...t) - Math.min(...t), 1)} °C`);
    }
    describe();

    return {
        change(id) { if (id === 'month') set('move', false); describe(); },
        step(dt) {
            if (!params.move) return;
            stored += dt * 1.2;
            if (stored < 1) return;
            stored -= 1;
            set('month', (params.month % 12) + 1);
            describe();
        },
        drag(x, y, width) {
            const month = Math.floor(((x - 42) / (width - 84)) * 12) + 1;
            if (month < 1 || month > 12) return;
            set('move', false);
            set('month', month);
            describe();
        },
        draw(ctx, width, height) {
            const { t, p } = DATA[params.city];
            const target = [...t, ...p];
            shape = shape ? shape.map((value, i) => value + (target[i] - value) * 0.14) : target;
            const [left, right, top, bottom] = [42, width - 42, params.compare ? 66 : 44, height - 78];
            const step = (right - left) / 12;
            const ty = (value) => bottom - ((value + 10) / 45) * (bottom - top);
            const ry = (value) => ty(0) - (value / 80) * (ty(0) - top) * 0.95;
            for (let value = -10; value <= 30; value += 10) {
                line(ctx, [[left, ty(value)], [right, ty(value)]], value ? colors.grid : colors.axis, 1);
                text(ctx, format(value), left - 6, ty(value), { align: 'right', size: 11, color: colors.orange });
            }
            [0, 20, 40, 60, 80].forEach((value) => text(ctx, String(value), right + 6, ry(value), { align: 'left', size: 11, color: colors.blue }));
            text(ctx, labels.temperature, 8, 18, { align: 'left', size: 12, color: colors.orange });
            text(ctx, labels.rain, width - 8, 18, { align: 'right', size: 12, color: colors.blue });
            const chosen = params.month - 1;
            ctx.fillStyle = 'rgba(255, 255, 255, .08)';
            ctx.fillRect(left + step * chosen, top - 8, step, bottom - top + 24);
            for (let i = 0; i < 12; i++) {
                const x = left + step * (i + 0.5);
                if (!params.compare) {
                    ctx.fillStyle = i === chosen ? colors.blue : 'rgba(90, 169, 255, .5)';
                    ctx.fillRect(x - step * 0.33, ry(shape[12 + i]), step * 0.66, ty(0) - ry(shape[12 + i]));
                }
                text(ctx, step > 44 ? labels.months[i].slice(0, 3) : String(i + 1), x, bottom + 14, { size: 11, color: i === chosen ? colors.text : colors.muted });
            }
            const curve = (values, color, size) => line(ctx, values.map((value, i) => [left + step * (i + 0.5), ty(value)]), color, size);
            if (params.compare) {
                const names = Object.keys(DATA);
                names.forEach((city) => curve(DATA[city].t, COLOR[city], city === params.city ? 4 : 1.8));
                const room = (width - 16) / names.length;
                names.forEach((city, i) => text(ctx, optionLabel('city', city), 8 + room * (i + 0.5), 42, { size: room < 76 ? 10.5 : 13, color: COLOR[city], weight: city === params.city ? 800 : 600 }));
            } else {
                curve(shape.slice(0, 12), colors.orange, 3.5);
                shape.slice(0, 12).forEach((value, i) => circle(ctx, left + step * (i + 0.5), ty(value), i === chosen ? 7 : 3.5, colors.orange, '#fff', i === chosen ? 2 : 0.5));
            }
            text(ctx, `${optionLabel('city')}: ${labels.months[chosen]}, ${format(t[chosen], 1)} °C, ${format(p[chosen], 1)} ${labels.mm}`, 12, height - 26, { align: 'left', size: width < 420 ? 11 : 14, weight: 700 });
        },
    };
}
