/** Fuko mayatnigi: Yer aylanishining dalili. */
export default ({ THREE, V, gallery, ball, tube, metal, wood, params, labels, readout, format }) => gallery({
    main: () => {
        const group = new THREE.Group();
        const rate = 15 * Math.sin((params.lat * Math.PI) / 180);
        const disc = new THREE.Mesh(new THREE.CylinderGeometry(3, 3.1, 0.2, 80), wood('#8a5a30', [3, 3]));
        disc.position.y = -2.6;
        const floor = new THREE.Group();
        const pins = Array.from({ length: 36 }, (_, i) => { const a = (i / 36) * Math.PI * 2; const pin = new THREE.Group(); pin.add(tube(V(0, 0, 0), V(0, 0.42, 0), 0.045, metal(i % 9 ? 0xd9dce6 : 0xff6b6b))); pin.position.set(Math.cos(a) * 2.5, -2.5, Math.sin(a) * 2.5); pin.rotation.y = -a; pin.userData.a = a; floor.add(pin); return pin; });
        group.add(disc, floor);
        group.add(...[[-3.6, 0], [3.6, 0]].map(([x]) => tube(V(x, -2.7, 0), V(x * 0.03, 3.6, 0), 0.07, metal(0x6d7690))));
        const arm = new THREE.Group();
        arm.position.y = 3.5;
        arm.add(tube(V(0, 0, 0), V(0, -5.55, 0), 0.012, metal()), ball(0.3, 0xe0b050, [0, -5.55, 0], [1, 1, 1], { metalness: 0.9 }), tube(V(0, -5.8, 0), V(0, -5.98, 0), 0.03, metal()));
        const plane = new THREE.Group();
        plane.add(arm);
        group.add(plane);
        let turned = 0;
        group.userData.step = (dt, time) => {
            turned = (turned + dt * rate * params.fast * 0.25) % 360;
            /* Kuzatuvchi pol bilan birga aylanadi: unga tekislik soat strelkasi bo'yicha burilayotgandek ko'rinadi. */
            plane.rotation.y = (-turned * Math.PI) / 180;
            arm.rotation.z = Math.sin(time * 1.9) * 0.46;
            pins.forEach((pin) => { const gap = ((((pin.userData.a * 180) / Math.PI) % 180) + 180) % 180; pin.rotation.z += ((gap < turned || turned > 180 ? -1.45 : 0) - pin.rotation.z) * Math.min(1, dt * 5); });
            readout('turned', `${format(turned, 0)}°`);
        };
        group.userData.step(0, 0);
        readout('hour', `${format(rate, 1)}°`);
        readout('full', rate < 0.1 ? labels.never : `${format(360 / rate, 1)} ${labels.hours}`);
        return group;
    },
}, { only: true, camera: { distance: 11.5, theta: 0.5, phi: 1.1 } });
