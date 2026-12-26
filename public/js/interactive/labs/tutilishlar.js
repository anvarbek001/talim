/** Quyosh va Oy tutilishi: soya va yarim soya konuslari. Masofa va o'lchamlar ko'rinishi uchun qisqartirilgan. */
export default ({ THREE, V, scene, view, stars, sun, earth, planetMaterial, sprite, params, labels, readout, info, format, set }) => {
    const [SUN, EARTH, MOON] = [V(-9, 0, 0), V(3, 0, 0), 2.6];
    stars(3000);
    Object.assign(view, { distance: 13, theta: 0.25, phi: 1.1, min: 4, max: 45, fit: 1.4 });
    view.target.set(1, 0, 0);
    const star = sun(1.6);
    star.position.copy(SUN);
    const lamp = new THREE.PointLight(0xfff2dc, 400, 0, 2);
    lamp.position.copy(SUN);
    lamp.castShadow = true;
    lamp.shadow.mapSize.set(1024, 1024);
    lamp.shadow.camera.near = 4;
    lamp.shadow.camera.far = 20;
    const home = earth(1, { clouds: false });
    home.position.copy(EARTH);
    const moon = new THREE.Mesh(new THREE.SphereGeometry(0.27, 48, 32), planetMaterial('mercury', 2));
    [home, moon].forEach((root) => root.traverse((mesh) => { mesh.castShadow = mesh.receiveShadow = true; }));
    scene.add(star, lamp, home, moon, new THREE.AmbientLight(0x8fa4d8, 0.15));
    const orbit = new THREE.LineLoop(new THREE.BufferGeometry(), new THREE.LineBasicMaterial({ color: 0x7f8bb0 }));
    scene.add(orbit);
    /* Soya konusi: Quyosh va jismning tashqi urinmalari; yarim soya — ichki urinmalar. */
    const cone = (opacity, color) => { const mesh = new THREE.Mesh(new THREE.BufferGeometry(), new THREE.MeshBasicMaterial({ color, transparent: true, opacity, depthWrite: false, side: THREE.DoubleSide })); scene.add(mesh); return mesh; };
    const [dark, pale] = [cone(0.55, 0x05060f), cone(0.14, 0xc9a05c)];
    const beam = (mesh, from, radius, end, length) => {
        const way = from.clone().sub(SUN).normalize();
        mesh.geometry.dispose();
        mesh.geometry = new THREE.CylinderGeometry(end, radius, length, 48, 1, true);
        mesh.quaternion.setFromUnitVectors(V(0, 1, 0), way);
        mesh.position.copy(from).addScaledVector(way, length / 2);
    };
    const tag = sprite(labels.sizes, { size: 0.34, color: '#8E99C7' });
    tag.position.set(1, -3.4, 0);
    scene.add(tag);
    let shown = '';
    const refresh = () => {
        const [a, tilt] = [((params.angle + 180) * Math.PI) / 180, params.tilt ? 0.36 : 0];
        const spot = (t) => EARTH.clone().add(V(Math.cos(t) * MOON, -Math.cos(t) * MOON * tilt, -Math.sin(t) * MOON));
        moon.position.copy(spot(a));
        orbit.geometry.dispose();
        orbit.geometry = new THREE.BufferGeometry().setFromPoints(Array.from({ length: 120 }, (_, i) => spot((i * Math.PI) / 60)));
        const solar = params.angle < 90 || params.angle > 270;
        const [body, r] = solar ? [moon, 0.27] : [home, 1];
        const far = body.position.distanceTo(SUN);
        const length = solar ? 2.4 : 4.4;
        const umbra = r - ((1.6 - r) * length) / far * (solar ? 0.5 : 0.35);
        beam(dark, body.position, r, Math.max(0.02, umbra), length);
        beam(pale, body.position, r, r + ((1.6 + r) * length) / far, length);
        const way = body.position.clone().sub(SUN).normalize();
        const other = solar ? home : moon;
        const off = other.position.clone().sub(body.position);
        const miss = off.clone().addScaledVector(way, -off.dot(way)).length();
        const kind = solar ? (miss < 0.92 ? 'solar' : miss < 1.5 ? 'partial' : 'new') : miss < 0.62 ? 'lunar' : miss < 1.6 ? 'penumbra' : 'full';
        const state = Math.abs(params.angle - 180) > 60 && !solar || solar && Math.min(params.angle, 360 - params.angle) > 60 ? 'none' : kind;
        moon.material.color.setHex(state === 'lunar' ? 0xff6a40 : 0xffffff);
        moon.material.emissive.setHex(state === 'lunar' ? 0x5a1a08 : 0x000000);
        readout('state', labels.states[state][0]);
        readout('phase', labels.moons[params.angle < 45 || params.angle > 315 ? 'new' : params.angle < 135 ? 'first' : params.angle < 225 ? 'full' : 'last']);
        readout('angle', `${format(params.angle, 0)}°`);
        if (shown !== state) { shown = state; info(...labels.states[state]); }
    };
    refresh();
    return {
        change: refresh,
        action() { set('angle', params.angle === 0 ? 180 : 0); set('tilt', false); set('auto', false); refresh(); },
        step(dt) { home.rotation.y += dt * 0.2; if (params.auto) { set('angle', (params.angle + dt * 14) % 360); refresh(); } },
    };
};
