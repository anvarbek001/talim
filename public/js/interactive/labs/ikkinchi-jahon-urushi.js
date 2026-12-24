/** Ikkinchi jahon urushi: Yevropadagi burilish voqealari vaqt tartibida. */
export default ({ journey, banner }) => journey({
    frame: [-12, 36, 56, 62],
    figure: () => { const flag = banner(0xd63d3d); flag.userData.idle = true; return flag; },
    tint: 0xff6b6b,
    places: { varshava: [21, 52.2], parij: [2.35, 48.85], london: [-0.1, 51.5], brest: [23.7, 52.1], moskva: [37.6, 55.75], stalingrad: [44.5, 48.7], kursk: [36.2, 51.7], normandiya: [-0.6, 49.3], berlin: [13.4, 52.5] },
    tracks: { main: { stops: ['varshava', 'parij', 'london', 'brest', 'moskva', 'stalingrad', 'kursk', 'normandiya', 'berlin'] } },
});
