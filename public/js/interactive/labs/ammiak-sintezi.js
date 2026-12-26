/** Ammiak sintezi (Gaber usuli): harorat va bosim muvozanat unumiga, katalizator esa faqat tezlikka ta'sir qiladi. */
export default ({ THREE, scene, view, studio, glossy, metal, compound, flock, params, labels, readout, info, format }) => {
    const SIZE = [4.2, 4.6, 4.2];
    studio({ floor: -2.8, light: 2.4 });
    Object.assign(view, { distance: 11, theta: 0.4, phi: 1.3, min: 4, max: 24 });
    const glass = new THREE.Mesh(new THREE.CylinderGeometry(3.05, 3.05, 5, 64, 1, true), glossy(0xbcd2ff, { transparent: true, opacity: 0.12, side: THREE.DoubleSide, depthWrite: false }));
    const steel = metal(0x8a93a8);
    const caps = [-2.62, 2.62].map((y) => { const cap = new THREE.Mesh(new THREE.CylinderGeometry(3.2, 3.2, 0.26, 64), steel); cap.position.y = y; return cap; });
    const bed = new THREE.InstancedMesh(new THREE.DodecahedronGeometry(0.17), metal(0x6b5a50, { roughness: 0.7 }), 260);
    const pose = new THREE.Object3D();
    for (let i = 0; i < bed.count; i++) { const [a, r] = [Math.random() * 6.28, Math.sqrt(Math.random()) * 2.85]; pose.position.set(Math.cos(a) * r, -2.4 + Math.random() * 0.25, Math.sin(a) * r); pose.rotation.set(a, r, 0); pose.updateMatrix(); bed.setMatrixAt(i, pose.matrix); }
    scene.add(glass, ...caps, bed);
    const many = (count, make) => Array.from({ length: count }, make);
    const small = { ball: 0.17, stick: 0.05 };
    const nitrogen = many(10, () => compound([['N', -0.17, 0, 0], ['N', 0.17, 0, 0]], [[0, 1, 3]], small));
    const hydrogen = many(30, () => compound([['H', -0.13, 0, 0], ['H', 0.13, 0, 0]], [[0, 1]], small));
    const ammonia = many(20, () => compound([['N', 0, 0, 0], ['H', 0.24, -0.1, 0], ['H', -0.12, -0.1, 0.21], ['H', -0.12, -0.1, -0.21]], [[0, 1], [0, 2], [0, 3]], small));
    scene.add(...nitrogen, ...hydrogen, ...ammonia);
    const gas = flock([...nitrogen, ...hydrogen, ...ammonia], SIZE, 0.2);
    let done = 0;
    /** Muvozanat aralashmasidagi ammiak ulushi: Larson tenglamasi, N₂ : H₂ = 1 : 3. */
    const share = () => {
        const T = params.temperature + 273;
        const K = 10 ** (2250.322 / T - 0.8534 - 1.51049 * Math.log10(T) - 2.58987e-4 * T + 1.48961e-7 * T * T);
        const c = 0.3248 * K * params.pressure * 9.87;
        return (2 * c + 1 - Math.sqrt(4 * c + 1)) / (2 * c);
    };
    const rate = () => (params.catalyst ? 1 : 0.02) * Math.exp((params.temperature - 450) / 90) * (0.4 + params.pressure / 40);
    const refresh = () => {
        const [y, speed] = [share(), rate()];
        readout('equilibrium', `${format(y * 100, 0)}%`);
        const grade = speed < 0.12 ? 'low' : speed < 0.8 ? 'middle' : 'high';
        readout('speed', labels.speeds[grade]);
        bed.visible = params.catalyst;
        info(labels.title, labels.notes[!params.catalyst ? 'bare' : y < 0.15 ? 'poor' : grade === 'low' ? 'slow' : 'good']);
    };
    refresh();
    return {
        change: refresh,
        action() { done = 0; },
        step(dt) {
            const y = share();
            const goal = (2 * y) / (1 + y);
            done += (goal - done) * Math.min(1, dt * rate() * 0.5);
            gas.step(dt, Math.sqrt((params.temperature + 273) / 700) * 1.6);
            const show = (list, count) => list.forEach((mesh, i) => { mesh.visible = i < Math.round(count); });
            show(nitrogen, 10 * (1 - done));
            show(hydrogen, 30 * (1 - done));
            show(ammonia, 20 * done);
            readout('now', `${format((100 * 2 * done) / (4 - 2 * done), 0)}%`);
        },
    };
};
