/** Kepler qonunlari: elliptik orbita, teng vaqtlarda teng yuzalar va davr bilan yarim o'q bog'lanishi. */
export default ({ THREE, V, scene, view, stars, sun, planetMaterial, sprite, pointer, params, labels, readout, info, format }) => {
    const [UNIT, PARTS] = [2.1, 12];
    stars(3000);
    Object.assign(view, { distance: 13, theta: 0, phi: 0.75, min: 4, max: 60 });
    const lamp = new THREE.PointLight(0xfff2d8, 60, 0, 1.6);
    scene.add(sun(0.38), lamp, new THREE.AmbientLight(0xffffff, 0.35));
    const planet = new THREE.Mesh(new THREE.SphereGeometry(0.2, 40, 28), planetMaterial('earth'));
    const arrow = pointer(0x5fd38d, 0.035);
    scene.add(planet, arrow);
    const marks = ['near', 'far'].map((id) => { const mark = sprite(labels[id], { size: 0.38, color: '#B9C6F5' }); scene.add(mark); return mark; });
    let orbit = null;
    let sectors = [];
    let anomaly = 0;
    const paints = [0x5aa9ff, 0xffd15c].map((color) => new THREE.MeshBasicMaterial({ color, transparent: true, opacity: 0.32, side: THREE.DoubleSide, depthWrite: false }));
    /** O'rtacha anomaliyadan orbitadagi nuqta: Kepler tenglamasi Nyuton usulida yechiladi. Quyosh (0, 0) fokusda. */
    const at = (M) => {
        const e = params.eccentricity;
        let E = M;
        for (let i = 0; i < 12; i++) E -= (E - e * Math.sin(E) - M) / (1 - e * Math.cos(E));
        const a = params.axis * UNIT;
        return V(a * (Math.cos(E) - e), 0, -a * Math.sqrt(1 - e * e) * Math.sin(E));
    };
    const refresh = () => {
        [orbit, ...sectors].filter(Boolean).forEach((mesh) => { mesh.removeFromParent(); mesh.geometry.dispose(); });
        orbit = new THREE.LineLoop(new THREE.BufferGeometry().setFromPoints(Array.from({ length: 240 }, (_, i) => at((i / 240) * Math.PI * 2))), new THREE.LineBasicMaterial({ color: 0xc9d4ff }));
        sectors = !params.areas ? [] : Array.from({ length: PARTS }, (_, i) => {
            const points = [V(), ...Array.from({ length: 21 }, (_, n) => at(((i + n / 20) / PARTS) * Math.PI * 2))];
            const geometry = new THREE.BufferGeometry().setFromPoints(points);
            geometry.setIndex(Array.from({ length: 20 }, (_, n) => [0, n + 1, n + 2]).flat());
            return new THREE.Mesh(geometry, paints[i % 2]);
        });
        scene.add(orbit, ...sectors);
        const [a, e] = [params.axis, params.eccentricity];
        marks[0].position.set(a * UNIT * (1 - e) + 0.3, 0.5, 0);
        marks[1].position.set(-a * UNIT * (1 + e) - 0.3, 0.5, 0);
        view.distance = 6 + a * UNIT * 2.1;
        view.target.set(-a * UNIT * e, 0, 0);
        readout('period', format(a ** 1.5, 2));
        readout('ratio', format(a ** 3 / (a ** 1.5) ** 2, 2));
        info(labels.title, labels.note);
    };
    refresh();
    return {
        change: refresh,
        step(dt) {
            anomaly = (anomaly + (dt * 1.1) / params.axis ** 1.5) % (Math.PI * 2);
            const here = at(anomaly);
            planet.position.copy(here);
            planet.rotation.y += dt * 2;
            const r = here.length() / UNIT;
            /* Vis-viva: Yer orbitasidagi o'rtacha tezlik 29,8 km/s. */
            const speed = 29.8 * Math.sqrt(2 / r - 1 / params.axis);
            const way = at(anomaly + 0.01).sub(here).normalize();
            arrow.userData.aim(here, here.clone().addScaledVector(way, speed / 22));
            readout('distance', format(r, 2));
            readout('speed', `${format(speed, 1)} km/s`);
        },
    };
};
