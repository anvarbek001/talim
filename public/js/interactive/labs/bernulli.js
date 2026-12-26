/** Bernulli qonuni: tezlik oshsa, bosim kamayadi. */
export default ({ THREE, gallery, tube, V, glossy, params, readout, format }) => gallery({
    main: () => {
        const group = new THREE.Group();
        const k = params.narrow / 100;
        const wide = 1.1;
        const radius = (x) => { const t = Math.min(1, Math.max(0, (Math.abs(x) - 1) / 1.4)); return wide * (k + (1 - k) * t * t * (3 - 2 * t)); };
        const profile = Array.from({ length: 81 }, (_, i) => { const x = -5 + i / 8; return new THREE.Vector2(radius(x) + 0.05, x); });
        const pipe = new THREE.Mesh(new THREE.LatheGeometry(profile, 64).rotateZ(-Math.PI / 2), glossy(0xcfe4ff, { transparent: true, opacity: 0.22, side: THREE.DoubleSide, depthWrite: false }));
        group.add(pipe);
        const v2 = params.speed / (k * k);
        const drop = 500 * (v2 * v2 - params.speed ** 2);
        /* Naychadagi suv: keng joyda 2,4 birlik, tor joyda bosim farqiga mos past. */
        [-3.6, 0, 3.6].forEach((x) => {
            const height = Math.max(0.1, 2.6 - (x ? 0 : (drop / 15000) * 2.4));
            const glass = new THREE.Mesh(new THREE.CylinderGeometry(0.2, 0.2, 3.2, 30, 1, true), glossy(0xffffff, { transparent: true, opacity: 0.25, side: THREE.DoubleSide, depthWrite: false }));
            glass.position.set(x, radius(x) + 1.6, 0);
            group.add(glass, tube(V(x, radius(x) - 0.1, 0), V(x, radius(x) + height, 0), 0.15, glossy(0x2f8fe0)));
        });
        const drops = Array.from({ length: 170 }, (_, i) => { const drop = new THREE.Mesh(new THREE.SphereGeometry(0.06, 12, 10), glossy(0x5fb8ff)); drop.userData = { x: -5 + (i / 170) * 10, r: Math.sqrt((i * 0.618) % 1) * 0.88, a: i * 2.4 }; group.add(drop); return drop; });
        group.userData.step = (dt) => drops.forEach((drop) => {
            const data = drop.userData;
            data.x += dt * params.speed * (wide / radius(data.x)) ** 2;
            if (data.x > 5) data.x -= 10;
            drop.position.set(data.x, Math.cos(data.a) * data.r * radius(data.x), Math.sin(data.a) * data.r * radius(data.x));
        });
        readout('v2', `${format(v2)} m/s`);
        readout('drop', `${format(drop, 0)} Pa`);
        readout('flow', format(1 / (k * k)));
        return group;
    },
}, { only: true, camera: { distance: 14.5, theta: 0.2, phi: 1.3 } });
