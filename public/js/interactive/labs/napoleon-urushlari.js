/** Napoleon urushlari: asosiy janglar ketma-ketligi. */
export default ({ journey, beast }) => journey({
    frame: [-10, 34, 42, 60],
    figure: () => beast({ rider: 0x2f4d8f }),
    tint: 0x7fb8ff,
    size: 0.36,
    places: { paris: [2.35, 48.85], austerlitz: [16.76, 49.13], jena: [11.6, 50.93], borodino: [35.8, 55.5], moscow: [37.6, 55.75], leipzig: [12.4, 51.34], elba: [10.3, 42.8], waterloo: [4.4, 50.7] },
    tracks: { main: { stops: ['paris', 'austerlitz', 'jena', [22, 54.5], 'borodino', 'moscow', [26, 54], 'leipzig', [8, 47], 'elba', [6, 45], 'waterloo'] } },
});
