/** Shimoliy Amerika tabiati: relyefli xarita bo'ylab sayohat. */
export default ({ atlas }) => atlas({
    frame: [-170, 7, -50, 74],
    places: {
        denali: [-151, 63.07],
        death: [-116.9, 36.25],
        canyon: [-112.1, 36.1],
        lakes: [-86, 45.5],
        miss: [-90.5, 34],
        niagara: [-79.07, 43.08],
        yellow: [-110.6, 44.6],
        mexico: [-99.1, 19.4],
    },
    rivers: [
        [[-95, 47], [-91, 43], [-90.2, 38.6], [-91, 33], [-90, 29.3]],
        [[-111, 45.8], [-101, 47], [-96.5, 41.5], [-90.2, 38.6]],
        [[-134, 61], [-139, 64], [-151, 65.7], [-162, 62.7]],
    ],
});
