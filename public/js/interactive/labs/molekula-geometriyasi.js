/** Molekulalar geometriyasi: gibridlanish, valent burchak va taqsimlanmagan elektron juftlar. */
export default ({ THREE, V, compound, gallery, glossy }) => {
    const [t, q] = [1 / Math.sqrt(3), Math.sqrt(3) / 2];
    const TETRA = [[t, t, t], [-t, -t, t], [-t, t, -t], [t, -t, -t]];
    const FLAT = [[0, 1, 0], [q, -0.5, 0], [-q, -0.5, 0]];
    /* [markaz, qo'shni atomlar, yo'nalishlar, bog' karrasi, erkin juftlar yo'nalishi]; suv va ammiakda burchak haqiqiysiga moslangan. */
    const bent = (degrees) => [-1, 1].map((side) => [side * Math.sin((degrees * Math.PI) / 360), -Math.cos((degrees * Math.PI) / 360), 0]);
    const ammonia = [0, 1, 2].map((i) => { const [a, low] = [(i * 2 * Math.PI) / 3, 0.381]; return [Math.cos(a) * Math.sqrt(1 - low * low), -low, Math.sin(a) * Math.sqrt(1 - low * low)]; });
    const MODELS = {
        becl2: ['Be', 'Cl', [[1, 0, 0], [-1, 0, 0]], 1, []],
        co2: ['C', 'O', [[1, 0, 0], [-1, 0, 0]], 2, []],
        bf3: ['B', 'F', FLAT, 1, []],
        ch4: ['C', 'H', TETRA, 1, []],
        nh3: ['N', 'H', ammonia, 1, [[0, 1, 0]]],
        h2o: ['O', 'H', bent(104.5), 1, [[0, 0.6, 0.8], [0, 0.6, -0.8]]],
        sf6: ['S', 'F', [[1, 0, 0], [-1, 0, 0], [0, 1, 0], [0, -1, 0], [0, 0, 1], [0, 0, -1]], 1, []],
    };
    const lobe = glossy(0xffd15c, { transparent: true, opacity: 0.45, depthWrite: false });
    const make = ([middle, outer, ways, order, lone]) => () => {
        const model = compound([[middle, 0, 0, 0], ...ways.map((way) => [outer, ...way.map((k) => k * 1.75)])], ways.map((_, i) => [0, i + 1, order]), { ball: 0.5, stick: 0.12 });
        lone.forEach((way) => {
            const cloud = new THREE.Mesh(new THREE.SphereGeometry(0.42, 32, 24), lobe.clone());
            cloud.scale.set(0.8, 1.35, 0.8);
            cloud.quaternion.setFromUnitVectors(V(0, 1, 0), V(...way).normalize());
            cloud.position.set(...way).multiplyScalar(0.95);
            cloud.userData.name = true;
            model.add(cloud);
        });
        return model;
    };
    return gallery(Object.fromEntries(Object.entries(MODELS).map(([id, model]) => [id, make(model)])), { camera: { distance: 8.5, theta: 0.45 } });
};
