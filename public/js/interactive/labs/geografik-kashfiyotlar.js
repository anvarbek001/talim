/** Buyuk geografik kashfiyotlar: kema 3D globus bo'ylab suzadi. */
export default ({ journey, ship }) => journey({
    figure: ship,
    size: 0.16,
    camera: { theta: 1.1, phi: 1.15 },
    places: { palos: [-6.9, 37.2], kanar: [-16, 28], sansalvador: [-74.5, 24], kuba: [-76, 20.6], lissabon: [-9.2, 38.7], umid: [18.4, -34.4], malindi: [40.2, -3.2], kalikut: [75.7, 11.2], sanlukar: [-6.4, 36.8], rio: [-43, -23.2], bogoz: [-70, -53.5], guam: [144.8, 13.4], filippin: [124, 10.3] },
    tracks: {
        columbus: { stops: ['palos', 'kanar', [-45, 27], 'sansalvador', 'kuba'] },
        gama: { stops: ['lissabon', [-19, 20], [-22, 0], [-10, -30], 'umid', [33, -32], [41, -18], 'malindi', 'kalikut'] },
        magellan: { stops: ['sanlukar', [-19, 20], [-27, 0], 'rio', [-54, -40], 'bogoz', [-82, -45], [-110, -20], [-160, 0], [-190, 11], [-215.2, 13.4], 'guam', 'filippin', [120, 4], [126, -9], [90, -28], [45, -38], 'umid', [-5, -15], [-24, 10], [-22, 30], 'sanlukar'] },
    },
});
