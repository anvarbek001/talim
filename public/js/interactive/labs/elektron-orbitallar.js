/** Elektron orbitallari: nuqtalar bulutining zichligi — elektronni shu joyda uchratish ehtimoli (vodorodsimon atom). */
export default function orbitals({ THREE, scene, view, studio, glossy, sprite, tube, metal, V, params, labels, readout, info, optionLabel }) {
    const ORBITALS = {
        '1s': [5, 1, (x, y, z, r) => Math.exp(-r)],
        '2s': [13, 1, (x, y, z, r) => (2 - r) * Math.exp(-r / 2)],
        '2px': [13, 2, (x, y, z, r) => x * Math.exp(-r / 2)],
        '2py': [13, 2, (x, y, z, r) => y * Math.exp(-r / 2)],
        '2pz': [13, 2, (x, y, z, r) => z * Math.exp(-r / 2)],
        '3dxy': [24, 3, (x, y, z, r) => x * y * Math.exp(-r / 3)],
        '3dz2': [24, 3, (x, y, z, r) => (2 * y * y - x * x - z * z) * Math.exp(-r / 3)],
    };
    const COUNT = 9000;
    studio({ light: 2 });
    Object.assign(view, { distance: 10, theta: 0.6, phi: 1.2, min: 3, max: 25 });
    const rail = metal(0x7f8bb0);
    [['x', V(1, 0, 0)], ['y', V(0, 1, 0)], ['z', V(0, 0, 1)]].forEach(([name, way]) => {
        scene.add(tube(way.clone().multiplyScalar(-3.4), way.clone().multiplyScalar(3.4), 0.012, rail));
        const mark = sprite(name, { size: 0.4, color: '#8E99C7' });
        mark.position.copy(way).multiplyScalar(3.7);
        scene.add(mark);
    });
    scene.add(new THREE.Mesh(new THREE.SphereGeometry(0.07, 24, 16), glossy(0xff5f6b, { emissive: 0xff3040, emissiveIntensity: 0.8 })));
    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(new Float32Array(COUNT * 3), 3));
    geometry.setAttribute('color', new THREE.BufferAttribute(new Float32Array(COUNT * 3), 3));
    const cloud = new THREE.Points(geometry, new THREE.PointsMaterial({ size: 0.045, vertexColors: true, transparent: true, opacity: 0.8, depthWrite: false, toneMapped: false }));
    cloud.frustumCulled = false;
    scene.add(cloud);
    const tints = [new THREE.Color(0x5aa9ff), new THREE.Color(0xff9f55)];
    let shown = 0;

    function build() {
        const [reach, shell, psi] = ORBITALS[params.orbital];
        const way = V();
        const density = (r) => (psi(way.x * r, way.y * r, way.z * r, r) * r) ** 2;
        let most = 0;
        for (let i = 0; i < 6000; i++) { way.randomDirection(); most = Math.max(most, density(Math.random() * reach)); }
        for (let i = 0, tries = 0; i < COUNT && tries < 2e6; tries++) {
            way.randomDirection();
            const r = Math.random() * reach;
            if (Math.random() * most > density(r)) continue;
            geometry.attributes.position.setXYZ(i, ...way.clone().multiplyScalar((r * 3.2) / reach).toArray());
            const tint = tints[psi(way.x * r, way.y * r, way.z * r, r) > 0 ? 0 : 1];
            geometry.attributes.color.setXYZ(i++, tint.r, tint.g, tint.b);
        }
        geometry.attributes.position.needsUpdate = geometry.attributes.color.needsUpdate = true;
        shown = 0;
        const kind = params.orbital[1];
        readout('shell', String(shell));
        readout('shape', labels.shapes[kind]);
        readout('count', { s: '1', p: '3', d: '5' }[kind]);
        readout('most', { s: '2', p: '6', d: '10' }[kind]);
        info(optionLabel('orbital'), labels.notes[kind]);
    }
    build();
    return {
        change: build,
        action() { shown = 0; },
        step(dt) {
            shown = Math.min(COUNT, shown + dt * (shown < 300 ? 200 : 3500));
            geometry.setDrawRange(0, Math.floor(shown));
            readout('dots', String(Math.floor(shown)));
        },
    };
}
