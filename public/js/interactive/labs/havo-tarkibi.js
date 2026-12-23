/** Havo tarkibi: nafas olinadigan va chiqariladigan havo, molekulalar va ulushlar. */
export default function air({ params, labels, readout, colors, circle, text, rect, swarm, bars, molecule }) {
    const DATA = { inhaled: { N2: 78.1, O2: 20.9, Ar: 0.93, CO2: 0.04 }, exhaled: { N2: 78, O2: 16.4, Ar: 0.93, CO2: 4 } };
    const COLOR = { N2: '#6C8BFF', O2: '#FF5F6B', Ar: '#B79CFF', CO2: '#7E8AB0' };
    const SHAPES = { N2: [['N', -0.7, 0], ['N', 0.7, 0]], O2: [['O', -0.7, 0], ['O', 0.7, 0]], CO2: [['O', -1.5, 0], ['O', 1.5, 0], ['C', 0, 0]] };
    const gas = swarm(100);
    const kind = (i) => { const mix = DATA[params.air]; const n = Math.round(mix.O2); const c = Math.round(mix.CO2); return i < n ? 'O2' : i < n + 1 ? 'Ar' : i < n + 1 + c ? 'CO2' : 'N2'; };
    function describe() {
        const mix = DATA[params.air];
        readout('oxygen', `${mix.O2}%`); readout('carbon', `${mix.CO2}%`);
        readout('lamp', params.air === 'exhaled' ? labels.dims : labels.burns); readout('limewater', params.air === 'exhaled' ? labels.cloudy : labels.clear);
    }
    describe();
    return {
        change: describe,
        step(dt) { gas.step(dt, 0.16); },
        draw(ctx, width, height) {
            const wide = width > 560;
            const box = wide ? [20, 20, width * 0.5, height - 40] : [12, 12, width - 24, height * 0.46];
            rect(ctx, ...box, 'rgba(142, 153, 199, .09)', { radius: 14 });
            const r = wide ? 7.5 : 6;
            gas.each([box[0] + 14, box[1] + 14, box[2] - 28, box[3] - 28], (item, x, y, i) => {
                const type = kind(i);
                ctx.globalAlpha = params.show === 'all' || params.show === type ? 1 : 0.13;
                if (type === 'Ar') circle(ctx, x, y, r * 1.2, COLOR.Ar); else molecule(ctx, x, y, r, SHAPES[type], { turn: item.turn, labels: false });
                ctx.globalAlpha = 1;
            });
            const area = wide ? [width * 0.6, 60, width - 24, height - 96] : [24, height * 0.58, width - 24, height - 78];
            const names = { N2: 'N₂', O2: 'O₂', Ar: 'Ar', CO2: 'CO₂' };
            bars(ctx, area, Object.entries(DATA[params.air]).map(([key, value]) => ({ label: names[key], value: Math.max(value, 0.6), color: COLOR[key], shown: `${value}%` })), 100);
            text(ctx, labels.hundred, wide ? (area[0] + area[2]) / 2 : width / 2, wide ? 28 : height * 0.51, { size: 12, color: colors.muted });
        },
    };
}
