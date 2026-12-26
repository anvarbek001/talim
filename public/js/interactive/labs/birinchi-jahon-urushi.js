/** Birinchi jahon urushi (1914–1918): boshlanishidan sulhgacha. */
export default ({ journey, banner }) => journey({
    frame: [-8, 36, 40, 60],
    figure: () => banner(0xc9455e),
    tint: 0xff8a5a,
    size: 0.5,
    places: { sarajevo: [18.4, 43.85], marne: [3.4, 48.95], gallipoli: [26.4, 40.3], verdun: [5.4, 49.16], somme: [2.7, 50], petrograd: [30.3, 59.3], brest: [23.7, 52.1], compiegne: [2.9, 49.4] },
    tracks: { main: { stops: ['sarajevo', 'marne', 'gallipoli', 'verdun', 'somme', 'petrograd', 'brest', 'compiegne'] } },
});
