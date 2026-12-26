/** Zahiriddin Muhammad Bobur hayot yo'li: Andijondan Agragacha. */
export default ({ journey, beast }) => journey({
    frame: [62, 23, 84, 43],
    figure: () => beast({ rider: 0x8a2f5a }),
    tint: 0xffd15c,
    places: { andijon: [72.35, 40.78], samarqand: [67, 39.65], kobul: [69.2, 34.5], panipat: [76.97, 29.39], agra: [78.02, 27.18] },
    tracks: { main: { stops: ['andijon', [69.6, 40.2], 'samarqand', [68.2, 37.6], 'kobul', [71.8, 33.6], [74.3, 31.5], 'panipat', 'agra'] } },
});
