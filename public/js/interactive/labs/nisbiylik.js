/** Maxsus nisbiylik nazariyasi: yorug'lik soati, vaqtning sekinlashishi va uzunlikning qisqarishi. */
export default ({ THREE, V, scene, view, stars, studio, solid, glossy, metal, lathe, box, sprite, params, labels, readout, info, format }) => {
    const [TALL, PERIOD, SPAN] = [1.9, 1.6, 6.5];
    studio({ light: 2.2 });
    const sky = stars(2500);
    Object.assign(view, { distance: 13, theta: 0, phi: 1.4, min: 5, max: 40, fit: 1.5 });
    const clock = (color) => {
        const group = new THREE.Group();
        [0, TALL].forEach((y) => group.add(box(1, 0.1, 0.8, metal(0xdfe6ff, { roughness: 0.08 }), [0, y, 0])));
        group.add(box(0.05, TALL, 0.05, metal(), [-0.48, TALL / 2, -0.38]), box(0.05, TALL, 0.05, metal(), [0.48, TALL / 2, -0.38]));
        const photon = new THREE.Mesh(new THREE.SphereGeometry(0.1, 24, 16), new THREE.MeshBasicMaterial({ color }));
        group.add(photon);
        return { group: solid(group), photon };
    };
    const still = clock(0xffd15c);
    still.group.position.set(0, -3, 0);
    const ship = new THREE.Group();
    const hull = lathe([[0.01, 2.6], [0.55, 1.7], [0.8, 0.6], [0.8, -1.7], [0.55, -2.1], [0.01, -2.1]], glossy(0x5aa9ff, { transparent: true, opacity: 0.3, depthWrite: false, side: THREE.DoubleSide }));
    hull.rotation.z = -Math.PI / 2;
    hull.scale.set(1.7, 1, 1.2);
    hull.position.y = TALL / 2;
    const moving = clock(0xff9f55);
    ship.add(hull, moving.group);
    ship.position.y = 0.5;
    scene.add(still.group, ship);
    const [, shipMark] = [[labels.home, -3.6], [labels.ship, 3.3]].map(([text, y]) => { const mark = sprite(text, { size: 0.4, color: '#C9D4FF' }); mark.position.set(0, y, 0); scene.add(mark); return mark; });
    const path = new THREE.Line(new THREE.BufferGeometry(), new THREE.LineBasicMaterial({ color: 0xff9f55 }));
    path.frustumCulled = false;
    scene.add(path);
    let trace = [];
    let time = 0;
    let x = -SPAN;
    const gamma = () => 1 / Math.sqrt(1 - (params.speed / 100) ** 2);
    const bounce = (t) => { const k = (t / PERIOD) % 1; return k < 0.5 ? k * 2 : 2 - k * 2; };
    const refresh = () => {
        const g = gamma();
        readout('gamma', format(g, 3));
        readout('time', `${format(10 / g, 2)} ${labels.years}`);
        readout('length', `${format(100 / g, 1)} m`);
        info(labels.title, labels.notes[params.speed < 10 ? 'slow' : params.speed < 80 ? 'middle' : 'fast']);
    };
    refresh();
    return {
        change() { refresh(); trace = []; },
        action() { time = 0; trace = []; },
        step(dt) {
            const [b, g] = [params.speed / 100, gamma()];
            time += dt;
            /* Yorug'lik tezligi ikkala sanoqda bir xil: c = 2·TALL / PERIOD birlik/s. */
            x += ((b * 2 * TALL) / PERIOD) * dt;
            if (x > SPAN) { x = -SPAN; trace = []; }
            ship.position.x = x;
            shipMark.position.x = x;
            ship.scale.x += (1 / g - ship.scale.x) * Math.min(1, dt * 4);
            still.photon.position.y = 0.1 + bounce(time) * (TALL - 0.2);
            moving.photon.position.y = 0.1 + bounce(time / g) * (TALL - 0.2);
            moving.photon.scale.x = 1 / ship.scale.x;
            trace.push(V(x, 0.5 + moving.photon.position.y, 0.05));
            if (trace.length > 400) trace.shift();
            path.geometry.dispose();
            path.geometry = new THREE.BufferGeometry().setFromPoints(trace);
            sky.rotation.y -= b * dt * 0.02;
            readout('home', format(time / PERIOD, 1));
            readout('away', format(time / g / PERIOD, 1));
        },
    };
};
