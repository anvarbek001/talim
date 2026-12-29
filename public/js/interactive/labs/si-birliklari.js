/** SI birliklari: old qo'shimcha sonni o'nning darajasiga ko'paytiradi. */
const PREFIX = { '-9': 'n', '-6': 'µ', '-3': 'm', 0: '', 3: 'k', 6: 'M', 9: 'G' };
export default ({ params, labels, readout, info, format, text, line, circle, note, colors }) => {
    let [clock, place] = [0, params.power];
    const symbol = () => (params.quantity === 'length' ? 'm' : params.quantity === 'mass' ? 'g' : 's');
    const power = (n) => `10${String(n).replace(/./g, (c) => (c === '-' ? '⁻' : '⁰¹²³⁴⁵⁶⁷⁸⁹'[c]))}`;
    const refresh = () => {
        const unit = `${PREFIX[params.power]}${symbol()}`;
        const main = params.quantity === 'mass' ? 'kg' : symbol();
        readout('shown', `${format(params.value)} ${unit}`);
        readout('si', `${format(params.value)} · ${power(params.power - (params.quantity === 'mass' ? 3 : 0))} ${main}`);
        readout('prefix', labels.prefixes[params.power / 3 + 3]);
        info(`1 ${unit}`, labels.examples[params.quantity][params.power / 3 + 3]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; place += (params.power - place) * Math.min(1, dt * 5); },
        draw(ctx, w, h) {
            const [left, right, y] = [34, w - 34, h * 0.76];
            const at = (n) => left + ((n + 9) / 18) * (right - left);
            line(ctx, [[left, y], [right, y]], colors.axis, 3);
            Object.keys(PREFIX).map(Number).sort((a, b) => a - b).forEach((n) => {
                const on = n === params.power;
                line(ctx, [[at(n), y - 9], [at(n), y + 9]], on ? colors.yellow : colors.axis, 3);
                text(ctx, power(n), at(n), y + 26, { size: w > 560 ? 15 : 11, color: on ? colors.yellow : colors.muted });
                text(ctx, `${PREFIX[n]}${symbol()}`, at(n), y - 24, { size: w > 560 ? 17 : 13, weight: 800, color: on ? colors.yellow : colors.text });
            });
            circle(ctx, at(place), y, 9 + Math.sin(clock * 4), colors.yellow);
            const r = Math.min(w * 0.3, h * 0.22) * (0.55 + (place + 9) / 40);
            circle(ctx, w / 2, h * 0.32, r + 14 + Math.sin(clock * 2) * 3, 'rgba(90, 169, 255, .14)'); circle(ctx, w / 2, h * 0.32, r, '#34509E', '#9FC0FF', 3);
            note(ctx, labels.examples[params.quantity][params.power / 3 + 3], w / 2, h * 0.32 - 8, Math.max(110, r * 1.7), { size: w > 560 ? 16 : 12, color: '#FFFFFF' });
        },
    };
};
