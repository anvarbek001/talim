/** Rossiya imperiyasining Turkistondagi harbiy yurishlari, 1853–1885-yillar. */
export default ({ journey, banner }) => journey({
    frame: [54, 34.5, 75, 47],
    figure: () => { const flag = banner(0xe8edf5); flag.userData.idle = true; return flag; },
    tint: 0xff8a5c,
    places: { oqmasjid: [65.5, 44.85], chimkent: [69.6, 42.3], toshkent: [69.25, 41.3], jizzax: [67.85, 40.1], samarqand: [67, 39.65], xiva: [60.35, 41.4], qoqon: [70.95, 40.55], goktepa: [58, 38.15], marv: [62.2, 37.6] },
    tracks: { main: { stops: ['oqmasjid', 'chimkent', 'toshkent', 'jizzax', 'samarqand', 'xiva', [66, 41.3], 'qoqon', [64, 39.6], 'goktepa', 'marv'] } },
});
