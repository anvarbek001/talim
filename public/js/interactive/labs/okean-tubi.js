/** Okean tubi relyefi: shelfdan cho'kmagacha bo'lgan kesim va chuqurlikni o'lchaydigan exolot. */
export default ({ THREE, scene, view, studio, glossy, ship, sprite, params, labels, readout, info, format, set, narrow }) => {
    const [W, D] = [14, 5];
    studio({ light: 2.4, reach: 9 });
    Object.assign(view, { distance: 15, theta: 0.3, phi: 1.2, min: 5, max: 34, fit: 1.6 });
    view.target.set(0, -1, 0);
    /* Kesim nuqtalari: [x (0–100), balandlik metrda] */
    const PROFILE = [[0, 500], [6, 120], [9, 0], [16, -120], [20, -200], [26, -2600], [32, -3900], [40, -4300], [43, -4200], [46, -1900], [48, 160], [50, -1700], [53, -4100], [60, -4400], [66, -3200], [70, -2500], [71, -2900], [72, -2450], [76, -3400], [82, -4900], [87, -6000], [90, -10900], [92.5, -6200], [95, -1200], [97, 250], [100, 400]];
    const height = (x) => { const i = Math.max(1, PROFILE.findIndex(([at]) => at >= x)); const [[a, from], [b, to]] = [PROFILE[i - 1], PROFILE[i]]; const k = (x - a) / (b - a); return from + (to - from) * k * k * (3 - 2 * k); };
    const scale = (metres) => metres / 2100;
    const zoneOf = (x) => (x < 9 ? 'land' : x < 20 ? 'shelf' : x < 32 ? 'slope' : x < 43 ? 'bed' : x < 52 ? 'volcano' : x < 62 ? 'bed' : x < 78 ? 'ridge' : x < 86 ? 'bed' : x < 94 ? 'trench' : 'arc');
    const COLORS = { land: 0x7fae5a, shelf: 0xe0c98a, slope: 0xb99a6a, bed: 0x7d7468, volcano: 0x8a4a35, ridge: 0x6a5a70, trench: 0x3f3a55, arc: 0x9a6a4a };
    const [NX, NZ] = [280, 60];
    const geometry = new THREE.PlaneGeometry(W, D, NX, NZ).rotateX(-Math.PI / 2);
    const spots = geometry.attributes.position;
    const colors = new Float32Array(spots.count * 3);
    const paint = new THREE.Color();
    const rough = (x, z) => Math.sin(x * 0.9 + z * 2.1) * Math.sin(z * 3.3 + x * 0.3) * 0.5 + Math.sin(x * 2.3 - z * 4) * 0.25;
    for (let i = 0; i < spots.count; i++) {
        const x = (spots.getX(i) / W + 0.5) * 100;
        const z = spots.getZ(i);
        let y = height(Math.min(100, Math.max(0, x + (x > 4 && x < 96 ? Math.sin(z * 1.1) * 0.8 : 0))));
        if (x > 43 && x < 53) y = -4200 + (y + 4200) * Math.exp(-z * z * 0.9);
        y += rough(x, z) * (Math.abs(z) < D / 2 - 0.05 ? 130 : 60);
        spots.setY(i, scale(y));
        paint.set(COLORS[zoneOf(x)]).offsetHSL(0, 0, rough(x * 3, z * 2) * 0.05).toArray(colors, i * 3);
    }
    geometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));
    geometry.computeVertexNormals();
    const bed = new THREE.Mesh(geometry, new THREE.MeshStandardMaterial({ vertexColors: true, roughness: 0.95, side: THREE.DoubleSide }));
    bed.receiveShadow = true;
    scene.add(bed);
    const LOW = -5.6;
    const edge = (from, bottom) => { const shape = new THREE.Shape(); shape.moveTo(-W / 2, bottom); for (let n = 0; n <= NX; n++) shape.lineTo(spots.getX(from + n), spots.getY(from + n)); shape.lineTo(W / 2, bottom); return shape; };
    const front = new THREE.Mesh(new THREE.ShapeGeometry(edge(NZ * (NX + 1), LOW)), new THREE.MeshStandardMaterial({ color: 0x5a4636, roughness: 1, side: THREE.DoubleSide }));
    front.position.z = D / 2;
    const magma = new THREE.Mesh(new THREE.BoxGeometry(W, 0.35, D), glossy(0xff5a1f, { emissive: 0xff3a00, emissiveIntensity: 0.7 }));
    magma.position.y = LOW - 0.15;
    const water = new THREE.Mesh(new THREE.BoxGeometry(W - 0.02, 5.4, D - 0.02), glossy(0x2f8fe0, { transparent: true, opacity: 0.2, depthWrite: false }));
    water.position.y = -2.7;
    scene.add(front, magma, water);
    const boat = ship();
    boat.scale.setScalar(0.42);
    scene.add(boat);
    const beam = new THREE.Mesh(new THREE.ConeGeometry(0.28, 1, 32, 1, true).translate(0, -0.5, 0), new THREE.MeshBasicMaterial({ color: 0x7fe3ff, transparent: true, opacity: 0.4, side: THREE.DoubleSide, depthWrite: false }));
    const pulse = new THREE.Mesh(new THREE.TorusGeometry(0.16, 0.02, 10, 40).rotateX(Math.PI / 2), new THREE.MeshBasicMaterial({ color: 0xffffff }));
    scene.add(beam, pulse);
    [['shelf', 15], ['slope', 26], ['volcano', 48], ['ridge', 71], ['trench', 89]].forEach(([id, x], i) => { const mark = sprite(labels.zones[id][0], { size: narrow ? 0.44 : 0.36 }); mark.position.set((x / 100 - 0.5) * W, 1.1 + (i % 2) * 0.5, -D / 2); scene.add(mark); });
    let clock = 0;
    let shown = '';
    const depthAt = () => Math.max(0, -height(params.place));
    const refresh = () => {
        const depth = depthAt();
        const zone = zoneOf(params.place);
        readout('depth', `${format(depth, 0)} m`);
        readout('zone', labels.zones[zone][0]);
        /* Exolot: tovush suvda 1500 m/s, yo'l ikki marta bosib o'tiladi. */
        readout('echo', `${format((2 * depth) / 1500, 2)} s`);
        readout('pressure', `${format(depth / 10 + 1, 0)} atm`);
        if (shown !== zone) { shown = zone; info(...labels.zones[zone]); }
    };
    refresh();
    let way = 1;
    return {
        change: refresh,
        step(dt) {
            clock += dt;
            if (params.auto) { if (params.place >= 93.5) way = -1; if (params.place <= 10) way = 1; set('place', params.place + dt * 4 * way); refresh(); }
            const x = (params.place / 100 - 0.5) * W;
            const depth = scale(depthAt());
            boat.position.set(x, 0.02 + Math.sin(clock * 2) * 0.02, 0);
            boat.rotation.y = way > 0 ? 0 : Math.PI;
            beam.position.set(x, 0, 0);
            beam.scale.set(1, Math.max(0.01, depth), 1);
            const k = (clock * 0.7) % 1;
            pulse.position.set(x, -depth * (k < 0.5 ? k * 2 : 2 - k * 2), 0);
        },
    };
};
