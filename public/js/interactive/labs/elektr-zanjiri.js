/** Ikki lampali zanjir: ketma-ket va parallel ulash, Om qonuni. */
export default function circuit({ params, labels, readout, format, colors, line, circle, text }) {
    let phase = [0, 0];
    let state = null;

    function solve() {
        const { voltage, r1, r2, mode, closed } = params;
        const series = mode === 'series';
        const resistance = series ? r1 + r2 : (r1 * r2) / (r1 + r2);
        const current = closed ? voltage / resistance : 0;
        const currents = series ? [current, current] : closed ? [voltage / r1, voltage / r2] : [0, 0];
        const lamps = [r1, r2].map((r, i) => ({ current: currents[i], voltage: currents[i] * r, power: currents[i] ** 2 * r }));
        state = { series, lamps };
        readout('resistance', `${format(resistance)} Ω`);
        readout('current', `${format(current)} A`);
        lamps.forEach((lamp, i) => readout(`lamp${i + 1}`, `${format(lamp.voltage, 1)} V · ${format(lamp.current)} A`));
        readout('power', `${format(voltage * current, 1)} W`);
    }
    solve();

    /** Siniq chiziq bo'ylab har `gap` pikselda elektron qo'yadi. */
    function electrons(ctx, points, offset, gap = 26) {
        let distance = ((offset % gap) + gap) % gap;
        for (let i = 1; i < points.length; i++) {
            const [ax, ay] = points[i - 1];
            const [bx, by] = points[i];
            const length = Math.hypot(bx - ax, by - ay);
            for (; distance < length; distance += gap) {
                const t = distance / length;
                circle(ctx, ax + (bx - ax) * t, ay + (by - ay) * t, 3.6, colors.cyan);
            }
            distance -= length;
        }
    }

    function lamp(ctx, x, y, name, data) {
        const glow = 1 - Math.exp(-data.power / 7);
        if (glow > 0.01) {
            const light = ctx.createRadialGradient(x, y, 8, x, y, 34 + glow * 62);
            light.addColorStop(0, `rgba(255, 214, 92, ${0.85 * glow})`);
            light.addColorStop(1, 'rgba(255, 214, 92, 0)');
            ctx.fillStyle = light;
            ctx.fillRect(x - 110, y - 110, 220, 220);
        }
        circle(ctx, x, y, 21, `rgb(${40 + glow * 215}, ${46 + glow * 178}, ${78 + glow * 60})`, colors.text, 2.5);
        const ink = glow > 0.45 ? '#3A2A00' : colors.text;
        line(ctx, [[x - 14, y - 14], [x + 14, y + 14]], ink, 2);
        line(ctx, [[x - 14, y + 14], [x + 14, y - 14]], ink, 2);
        text(ctx, name, x, y + 38, { size: 13 });
        text(ctx, `${format(data.power, 1)} W`, x, y + 55, { size: 12, color: colors.yellow });
    }

    return {
        change: solve,
        step(dt) {
            phase = phase.map((value, i) => value - dt * Math.min(state.lamps[i].current * 42, 210));
        },
        draw(ctx, width, height) {
            const left = Math.max(54, width * 0.14);
            const right = width - Math.max(40, width * 0.12);
            const top = state.series ? height * 0.27 : height * 0.17;
            const bottom = height * 0.8;
            const middle = height * 0.46;
            const center = (top + bottom) / 2;
            const switchX = (left + right) / 2;
            const battery = [[left, center - 11], [left, center + 11]];
            const loops = state.series
                ? [[battery[0], [left, top], [right, top], [right, bottom], [left, bottom], battery[1]]]
                : [
                    [battery[0], [left, top], [right, top], [right, bottom], [left, bottom], battery[1]],
                    [[left, middle], [right, middle]],
                ];

            loops.forEach((points) => line(ctx, points, '#5A668F', 5));
            if (!state.series) {
                line(ctx, [[left, center - 11], [left, middle]], '#5A668F', 5);
                [left, right].forEach((x) => circle(ctx, x, middle, 6, '#8E99C7'));
            }
            if (params.closed) {
                electrons(ctx, loops[0], phase[0]);
                if (loops[1]) electrons(ctx, loops[1], phase[1]);
            }

            ctx.fillStyle = '#10142A';
            ctx.fillRect(left - 10, center - 11, 20, 22);
            line(ctx, [[left - 22, center - 11], [left + 22, center - 11]], colors.red, 4);
            line(ctx, [[left - 11, center + 11], [left + 11, center + 11]], colors.blue, 7);
            text(ctx, '+', left - 32, center - 14, { size: 18, color: colors.red });
            text(ctx, '−', left - 32, center + 13, { size: 18, color: colors.blue });
            text(ctx, `${format(params.voltage)} V`, left + 30, center, { align: 'left', size: 14 });

            ctx.fillStyle = '#10142A';
            ctx.fillRect(switchX - 24, bottom - 8, 48, 16);
            line(ctx, [[switchX - 24, bottom], params.closed ? [switchX + 24, bottom] : [switchX + 18, bottom - 26]], colors.text, 4);
            [-24, 24].forEach((dx) => circle(ctx, switchX + dx, bottom, 5, colors.text));

            if (state.series) {
                lamp(ctx, left + (right - left) * 0.3, top, '1', state.lamps[0]);
                lamp(ctx, left + (right - left) * 0.72, top, '2', state.lamps[1]);
            } else {
                lamp(ctx, switchX, top, '1', state.lamps[0]);
                lamp(ctx, switchX, middle, '2', state.lamps[1]);
            }
            if (width > 460) text(ctx, labels.electrons, 16, height - 24, { align: 'left', size: 12, color: colors.cyan });
        },
    };
}
