/** 1219–1221-yillar: mo'g'ul istilosi va Jaloliddin Manguberdi kurashi. */
export default ({ journey, beast }) => journey({
    frame: [54, 31, 78, 47],
    figure: () => beast({ rider: 0x4a5a34 }),
    tint: 0xff6b6b,
    places: { otror: [68.3, 42.85], buxoro: [64.4, 39.8], samarqand: [67, 39.65], xojand: [69.6, 40.3], urganch: [59.2, 42.3], parvon: [69, 35.2], sind: [72, 33.4] },
    tracks: { main: { stops: ['otror', [65.6, 41.6], 'buxoro', 'samarqand', 'xojand', [64, 41.4], 'urganch', [62, 37.5], 'parvon', 'sind'] } },
});
