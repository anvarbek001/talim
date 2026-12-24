/** Buyuk Ipak yo'li: karvon relyefli xarita bo'ylab yuradi. */
export default ({ journey, beast }) => journey({
    frame: [24, 18, 118, 54],
    figure: () => beast({ camel: true }),
    size: 0.55,
    places: { xian: [108.9, 34.3], dunhuang: [94.7, 40.1], kashgar: [76, 39.5], samarqand: [67, 39.65], buxoro: [64.4, 39.8], marv: [62.2, 37.7], bagdod: [44.4, 33.3], antakya: [36.2, 36.2], konstantinopol: [29, 41], turfon: [89.2, 42.9], taroz: [71.4, 42.9], otror: [68.3, 42.85], urganch: [59.2, 42.3], saroy: [47.4, 47.2] },
    tracks: {
        south: { stops: ['xian', [101, 38], 'dunhuang', [86, 38], 'kashgar', [72, 40.4], 'samarqand', 'buxoro', 'marv', [54, 36], 'bagdod', 'antakya'] },
        north: { stops: ['xian', [101, 38], 'dunhuang', 'turfon', [80, 43.5], 'taroz', 'otror', [63, 44], 'urganch', [53, 46], 'saroy', [39, 47], [34, 44], 'konstantinopol'] },
    },
});
