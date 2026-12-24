/** Amir Temurning asosiy yurishlari: suvoriy xarita bo'ylab voqealar tartibida yuradi. */
export default ({ journey, beast }) => journey({
    frame: [25, 14, 85, 58],
    figure: () => beast({ rider: 0x8f2f2f }),
    tint: 0xffa63d,
    places: { samarqand: [67, 39.65], isfahon: [51.7, 32.65], urganch: [59.2, 42.3], qunduzcha: [50.5, 53.9], terek: [45.2, 43.6], dehli: [77.2, 28.6], damashq: [36.3, 33.5], anqara: [32.9, 39.9], otror: [68.3, 42.85] },
    tracks: { main: { stops: ['samarqand', [60, 36], 'isfahon', [58, 37], 'urganch', [66, 45], 'qunduzcha', [52, 47], 'terek', [54, 38], [67, 35], 'dehli', [66, 34], [50, 35], 'damashq', [38, 37], 'anqara', [50, 38], [64, 39.8], 'otror'] } },
});
