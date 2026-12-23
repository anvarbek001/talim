/** Kristall panjaralar: osh tuzi, olmos, grafit, quruq muz, temir. */
export default function crystalLattice({ THREE, scene, view, params, labels, readout, dispose }) {
    view.distance = 13;
    view.phi = 1.2;
    view.min = 5;
    view.max = 24;
    scene.add(new THREE.AmbientLight(0xffffff, 1.5));
    const light = new THREE.DirectionalLight(0xffffff, 2.4);
    light.position.set(5, 8, 7);
    scene.add(light);
    let group = null;

    /* Har biri: atoms — [x, y, z, tur], bond — bog' uzunligi, sizes — oddiy va zich radiuslar. */
    const grid = (n, visit) => { for (let x = 0; x < n; x++) for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) visit(x, y, z); };
    const FCC = [[0, 0, 0], [0.5, 0.5, 0], [0.5, 0, 0.5], [0, 0.5, 0.5]];
    const builders = {
        nacl() {
            const atoms = [];
            grid(4, (x, y, z) => atoms.push([x * 1.3, y * 1.3, z * 1.3, (x + y + z) % 2 ? 'Cl' : 'Na']));
            return { atoms, bond: 1.3, sizes: { Na: [0.24, 0.47], Cl: [0.36, 0.83] } };
        },
        diamond() {
            const atoms = [];
            const cell = 2.9;
            grid(3, (x, y, z) => FCC.forEach(([a, b, c]) => [0, 0.25].forEach((shift) => {
                const point = [x + a + shift, y + b + shift, z + c + shift];
                if (point.every((value) => value <= 2)) atoms.push([...point.map((value) => value * cell * 0.8), 'C']);
            })));
            const bond = (cell * 0.8 * Math.sqrt(3)) / 4;
            const near = (a) => atoms.filter((b) => Math.abs(Math.hypot(a[0] - b[0], a[1] - b[1], a[2] - b[2]) - bond) < 0.05).length;
            /* Chetda bitta bog' bilan yoki bog'siz qolgan atomlar ko'rsatilmaydi. */
            return { atoms: atoms.filter((atom) => near(atom) > 1), bond, sizes: { C: [0.24, 0.5] } };
        },
        graphite() {
            const atoms = [];
            const bond = 0.95;
            for (let layer = 0; layer < 3; layer++) {
                for (let i = -2; i <= 2; i++) {
                    for (let j = -2; j <= 2; j++) {
                        const x = (i + j / 2) * bond * Math.sqrt(3);
                        const z = j * bond * 1.5 + (layer % 2) * bond;
                        [0, bond].forEach((shift) => { if (Math.hypot(x, z + shift) < 3.3) atoms.push([x, layer * 2.25, z + shift, 'C']); });
                    }
                }
            }
            return { atoms, bond, sizes: { C: [0.22, 0.5] } };
        },
        co2() {
            const atoms = [];
            const axes = [[1, 1, 1], [-1, -1, 1], [-1, 1, -1], [1, -1, -1]];
            grid(3, (x, y, z) => FCC.forEach(([a, b, c], k) => {
                const point = [x + a, y + b, z + c];
                if (point.some((value) => value > 1.01)) return;
                const center = point.map((value) => value * 4.4);
                atoms.push([...center, 'C']);
                [-1, 1].forEach((side) => atoms.push([...center.map((value, i) => value + side * axes[k][i] * 0.4), 'O']));
            }));
            return { atoms, bond: 0.4 * Math.sqrt(3), sizes: { C: [0.28, 0.5], O: [0.25, 0.56] } };
        },
        iron() {
            const atoms = [];
            grid(3, (x, y, z) => {
                atoms.push([x * 2, y * 2, z * 2, 'Fe']);
                if (x < 2 && y < 2 && z < 2) atoms.push([x * 2 + 1, y * 2 + 1, z * 2 + 1, 'Fe']);
            });
            return { atoms, bond: Math.sqrt(3), sizes: { Fe: [0.32, Math.sqrt(3) / 2] } };
        },
    };
    const COLOR = { Na: 0xc79bff, Cl: 0x5fd38d, C: 0x8b95b5, O: 0xff5f6b, Fe: 0xe08a4a };

    function build() {
        const angle = group?.rotation.y ?? 0.4;
        if (group) dispose(group);
        group = new THREE.Group();
        group.rotation.y = angle;
        const { atoms, bond, sizes } = builders[params.substance]();
        const center = new THREE.Vector3();
        const box = new THREE.Box3().setFromPoints(atoms.map((atom) => new THREE.Vector3(atom[0], atom[1], atom[2])));
        box.getCenter(center);
        const points = atoms.map((atom) => new THREE.Vector3(atom[0], atom[1], atom[2]).sub(center));
        const matrix = new THREE.Matrix4();
        Object.entries(sizes).forEach(([kind, radii]) => {
            const chosen = points.filter((_, i) => atoms[i][3] === kind);
            const mesh = new THREE.InstancedMesh(new THREE.SphereGeometry(radii[params.dense ? 1 : 0], 24, 16), new THREE.MeshStandardMaterial({ color: COLOR[kind], roughness: 0.4 }), chosen.length);
            chosen.forEach((point, i) => mesh.setMatrixAt(i, matrix.makeTranslation(point.x, point.y, point.z)));
            group.add(mesh);
        });
        if (!params.dense) {
            const pairs = [];
            points.forEach((a, i) => { for (let j = i + 1; j < points.length; j++) if (Math.abs(a.distanceTo(points[j]) - bond) < 0.05) pairs.push([a, points[j]]); });
            const rods = new THREE.InstancedMesh(new THREE.CylinderGeometry(0.055, 0.055, bond, 8), new THREE.MeshStandardMaterial({ color: 0xc3cdf5, roughness: 0.6 }), pairs.length);
            const up = new THREE.Vector3(0, 1, 0);
            pairs.forEach(([a, b], i) => {
                const turn = new THREE.Quaternion().setFromUnitVectors(up, b.clone().sub(a).normalize());
                rods.setMatrixAt(i, matrix.compose(a.clone().add(b).multiplyScalar(0.5), turn, new THREE.Vector3(1, 1, 1)));
            });
            group.add(rods);
        }
        scene.add(group);
        ['lattice', 'nodes', 'melting', 'hardness', 'current'].forEach((id, i) => readout(id, labels[params.substance][i]));
    }
    build();

    return {
        change(id) { if (id !== 'spin') build(); },
        step(dt) { if (params.spin) group.rotation.y += dt * 0.3; },
    };
}
