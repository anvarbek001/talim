/** Issiqlik mintaqalari: quyosh nurlari tushish burchagi kenglik va faslga bog'liq. */
export default ({ THREE, V, scene, view, stars, earth, pointer, sprite, glossy, params, labels, readout, info, format }) => {
    const [R, TILT] = [2.4, 23.44];
    const rad = Math.PI / 180;
    stars(2500);
    Object.assign(view, { distance: 11, theta: -0.35, phi: 1.35, min: 4, max: 30 });
    /* Quyosh −x tomonda; yil davomida Yer o'qining Quyoshga nisbatan og'ishi o'zgaradi. */
    const lamp = new THREE.DirectionalLight(0xfff4e0, 3);
    lamp.position.set(-20, 0, 0);
    scene.add(lamp, new THREE.AmbientLight(0x8fa4d8, 0.35));
    const axis = new THREE.Group();
    const globe = earth(R, { clouds: false });
    axis.add(globe);
    scene.add(axis);
    const belt = (from, to, color) => axis.add(new THREE.Mesh(new THREE.SphereGeometry(R * 1.006, 72, 24, 0, Math.PI * 2, (90 - to) * rad, (to - from) * rad), new THREE.MeshStandardMaterial({ color, transparent: true, opacity: 0.34, depthWrite: false })));
    belt(-23.44, 23.44, 0xff5a3a);
    [[23.44, 66.56], [-66.56, -23.44]].forEach(([a, b]) => belt(a, b, 0x5fd38d));
    [[66.56, 90], [-90, -66.56]].forEach(([a, b]) => belt(a, b, 0x5aa9ff));
    const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, R * 2.6, 12), glossy(0xf4f6ff));
    axis.add(pole);
    const circle = (lat, color) => { const line = new THREE.LineLoop(new THREE.BufferGeometry().setFromPoints(Array.from({ length: 120 }, (_, i) => V(Math.cos(i / 19.1) * Math.cos(lat * rad), Math.sin(lat * rad), Math.sin(i / 19.1) * Math.cos(lat * rad)).multiplyScalar(R * 1.012))), new THREE.LineBasicMaterial({ color })); return line; };
    [0, 23.44, -23.44, 66.56, -66.56].forEach((lat) => axis.add(circle(lat, 0xffffff)));
    let own = null;
    const rays = Array.from({ length: 9 }, () => { const ray = pointer(0xffd15c, 0.028); scene.add(ray); return ray; });
    const [spot, normal] = [pointer(0xff5f6b, 0.045), pointer(0x7fe3ff, 0.035)];
    scene.add(spot, normal);
    const refresh = () => {
        /* 21-mart — 0; og'ish δ = 23,44°·sin(...) */
        const decline = { march: 0, june: TILT, september: 0, december: -TILT }[params.season];
        axis.rotation.z = decline * rad;
        rays.forEach((ray, i) => { const y = (i - 4) * 0.55; ray.userData.aim(V(-6.2, y, 0), V(-Math.sqrt(Math.max(0, R * R - y * y)) - 0.08, y, 0)); });
        if (own) { own.removeFromParent(); own.geometry.dispose(); }
        own = circle(params.latitude, 0xffd15c);
        axis.add(own);
        const turn = (params.latitude - decline) * rad;
        const here = V(-Math.cos(turn), Math.sin(turn), 0).multiplyScalar(R);
        const height = 90 - Math.abs(params.latitude - decline);
        normal.userData.aim(here, here.clone().multiplyScalar(1.45));
        spot.userData.aim(here.clone().add(V(-2.4, 0, 0)), here);
        spot.visible = height > 0;
        const zone = Math.abs(params.latitude) <= TILT ? 'hot' : Math.abs(params.latitude) < 90 - TILT ? 'mild' : 'cold';
        /* Kun uzunligi: cos H = −tan φ · tan δ */
        const c = -Math.tan(Math.max(-89.9, Math.min(89.9, params.latitude)) * rad) * Math.tan(decline * rad);
        const day = (2 * Math.acos(Math.max(-1, Math.min(1, c)))) / rad / 15;
        readout('zone', labels.zones[zone]);
        readout('height', `${format(Math.max(0, height), 1)}°`);
        readout('power', `${format(Math.max(0, Math.sin(height * rad)) * 100, 0)}%`);
        readout('day', `${format(day, 1)} ${labels.hours}`);
        info(labels.zones[zone], labels.notes[zone]);
    };
    const names = ['hot', 'mild', 'cold'].map((id, i) => { const mark = sprite(labels.zones[id], { size: 0.32 }); mark.position.set(3.4, [0, 1.7, 2.8][i], 0); scene.add(mark); return mark; });
    refresh();
    return { change() { refresh(); names.forEach((mark) => { mark.visible = params.names; }); }, step(dt) { globe.rotation.y += dt * 0.15; } };
};
