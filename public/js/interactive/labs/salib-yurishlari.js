/** Birinchi salib yurishi: xarita bo'ylab yo'l. */
export default ({ journey, beast }) => journey({
    frame: [-2, 28, 42, 52],
    figure: () => beast({ rider: 0xd9d9d9 }),
    tint: 0xff7a6b,
    places: { klermon: [3.1, 45.8], konst: [29, 41], nikeya: [29.7, 40.1], antioxiya: [36.2, 36.2], quddus: [35.2, 31.8] },
    tracks: { main: { stops: ['klermon', [14,46], [21,43], 'konst', 'nikeya', [33,38], 'antioxiya', 'quddus'] } },
});
