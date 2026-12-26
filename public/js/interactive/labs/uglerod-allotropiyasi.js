/** Uglerod allotropiyasi: olmos, grafit, grafen, fulleren va nanotrubka. Atomlar bir xil, bog'lanishi har xil. */
export default ({ THREE, V, gallery, glossy, metal }) => {
    const paint = glossy(0x59637f);
    /** Nuqtalarni atomga, orasi reach dan yaqinlarini bog'ga aylantiradi. */
    const lattice = (points, reach, radius = 0.17) => {
        const group = new THREE.Group();
        const pose = new THREE.Object3D();
        const balls = new THREE.InstancedMesh(new THREE.SphereGeometry(radius, 20, 14), paint.clone(), points.length);
        points.forEach((point, i) => { pose.position.copy(point); pose.updateMatrix(); balls.setMatrixAt(i, pose.matrix); });
        const pairs = [];
        points.forEach((a, i) => points.slice(i + 1).forEach((b) => { if (a.distanceTo(b) < reach) pairs.push([a, b]); }));
        const sticks = new THREE.InstancedMesh(new THREE.CylinderGeometry(radius * 0.36, radius * 0.36, 1, 10), metal(0xaab4d4, { metalness: 0.3 }), pairs.length);
        pairs.forEach(([a, b], i) => {
            const way = b.clone().sub(a);
            pose.position.copy(a).addScaledVector(way, 0.5);
            pose.scale.set(1, way.length(), 1);
            pose.quaternion.setFromUnitVectors(V(0, 1, 0), way.normalize());
            pose.updateMatrix();
            sticks.setMatrixAt(i, pose.matrix);
        });
        group.add(balls, sticks);
        return group;
    };
    /** Asalari ini shaklidagi qatlam: qo'shni atomlar orasi 1 ga teng. */
    const sheet = (columns, rows) => {
        const points = [];
        for (let i = 0; i < columns; i++) for (let j = 0; j < rows; j++) points.push([(i + (j % 2) / 2) * Math.sqrt(3), j * 1.5], [(i + (j % 2) / 2) * Math.sqrt(3), j * 1.5 + 1]);
        return points;
    };
    const flat = (y, shift = 0) => sheet(5, 5).map(([x, z]) => V((x - 3.9) * 0.62 + shift, y, (z - 3.5) * 0.62)).filter((p) => Math.hypot(p.x - shift, p.z) < 2.7);
    const diamond = () => {
        const points = [];
        for (let x = 0; x <= 4; x++) for (let y = 0; y <= 4; y++) for (let z = 0; z <= 4; z++) {
            if ((x + y + z) % 2 === 0) points.push([x * 2, y * 2, z * 2], [x * 2 + 1, y * 2 + 1, z * 2 + 1]);
        }
        return lattice(points.map(([x, y, z]) => V(x - 4, y - 4, z - 4).multiplyScalar(0.5)).filter((p) => p.length() < 2.35), 0.9);
    };
    const fullerene = () => {
        const f = (1 + Math.sqrt(5)) / 2;
        const points = [];
        [[0, 1, 3 * f], [1, 2 + f, 2 * f], [f, 2, 2 * f + 1]].forEach((base) => {
            for (let signs = 0; signs < 8; signs++) {
                if (base[0] === 0 && signs & 1) continue;
                const [a, b, c] = base.map((value, i) => (signs & (1 << i) ? -value : value));
                points.push(V(a, b, c), V(c, a, b), V(b, c, a));
            }
        });
        return lattice(points.map((p) => p.multiplyScalar(0.46)), 1.02);
    };
    const nanotube = () => {
        const around = 9;
        const radius = (around * Math.sqrt(3) * 0.62) / (2 * Math.PI);
        return lattice(sheet(around, 7).map(([x, z]) => { const a = (x / (around * Math.sqrt(3))) * Math.PI * 2; return V((z - 5) * 0.62, Math.cos(a) * radius, Math.sin(a) * radius); }), 0.72, 0.14);
    };
    return gallery({
        diamond,
        graphite: () => {
            const group = new THREE.Group();
            [-1.5, 0, 1.5].forEach((y, i) => { const layer = lattice(flat(0, 0), 0.72, 0.13); layer.position.set(i === 1 ? 0.54 : 0, y, i === 1 ? 0.31 : 0); group.add(layer); });
            /* Qatlamlar orasidagi bog' kuchsiz: ular bir-birining ustida siljiydi. */
            group.userData.step = (dt, clock) => { group.children[2].position.x = 0.6 + Math.sin(clock * 0.8) * 0.6; };
            return group;
        },
        graphene: () => { const group = lattice(flat(0), 0.72, 0.13); group.rotation.x = 0.5; return group; },
        fullerene,
        nanotube,
    }, { camera: { distance: 9, phi: 1.2 } });
};
