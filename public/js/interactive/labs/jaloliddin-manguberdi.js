/** Jaloliddin Manguberdi yo'li: xarita bo'ylab yo'l. */
export default ({ journey, beast }) => journey({
    frame: [38, 24, 76, 46],
    figure: () => beast({ rider: 0x1f6f5c }),
    tint: 0x5ff0b0,
    places: { gurganj: [59.1, 42.3], niso: [58.2, 37.95], parvon: [69.2, 35.1], sind: [72, 33.2], tabriz: [46.3, 38.1], garni: [44.7, 40.1], silvan: [41, 38.1] },
    tracks: { main: { stops: ['gurganj', 'niso', [63,34.5], 'parvon', 'sind', [66,28.5], [58,30], 'tabriz', 'garni', 'silvan'] } },
});
