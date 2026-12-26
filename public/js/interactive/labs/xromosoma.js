/** DNKdan xromosomagacha: qo'sh spiral, nukleosomalar, xromatin ipi va metafaza xromosomasi. */
export default ({ THREE, V, gallery, part, glossy, tube }) => {
    const path = (points, r, paint, steps = 300) => new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points), steps, r, 10), paint);
    const helix = () => {
        const all = new THREE.Group();
        const strand = (shift) => Array.from({ length: 90 }, (_, i) => V((i - 44.5) * 0.09, Math.cos(i * 0.36 + shift), Math.sin(i * 0.36 + shift)));
        const [a, b] = [strand(0), strand(2.3)];
        const rails = new THREE.Group();
        rails.add(path(a, 0.12, glossy(0x5aa9ff)), path(b, 0.12, glossy(0xff9f55)));
        part(all, 'backbone', rails, [-2.6, 2, 0], [-2.6, 0.9, 0]);
        const pairs = new THREE.Group();
        const paints = [0xe0435a, 0x5fd38d, 0xffd15c, 0xb79cff].map((color) => glossy(color));
        for (let i = 2; i < 90; i += 2) { const middle = a[i].clone().lerp(b[i], 0.5); const kind = (i * 7) % 4; pairs.add(tube(a[i], middle, 0.055, paints[kind], 8), tube(middle, b[i], 0.055, paints[[1, 0, 3, 2][kind]], 8)); }
        part(all, 'bases', pairs, [2.4, -1.9, 0], [2.2, -0.3, 0]);
        all.userData.step = (dt) => { all.children[0].rotation.x += dt * 0.4; pairs.rotation.x += dt * 0.4; };
        return all;
    };
    /** Nukleosoma: 8 ta giston oqsili atrofida DNK 1,65 marta o'raladi. */
    const bead = (scale = 1) => {
        const group = new THREE.Group();
        const paints = [0xffb13d, 0xe0763d, 0xffd15c, 0xd9594c].map((color) => glossy(color));
        for (let i = 0; i < 8; i++) { const ball = new THREE.Mesh(new THREE.SphereGeometry(0.3, 24, 18), paints[i % 4]); ball.position.set(Math.cos((i % 4) * 1.571) * 0.26, i < 4 ? 0.2 : -0.2, Math.sin((i % 4) * 1.571) * 0.26); group.add(ball); }
        group.scale.setScalar(scale);
        return group;
    };
    const nucleosome = () => {
        const all = new THREE.Group();
        const points = [];
        const cores = new THREE.Group();
        for (let n = 0; n < 5; n++) {
            const x = (n - 2) * 1.75;
            const core = bead();
            core.position.x = x;
            cores.add(core);
            for (let i = 0; i <= 20; i++) { const a = -0.6 + (i / 20) * 10.4; points.push(V(x + Math.sin(a) * 0.62, 0.32 - (i / 20) * 0.64, Math.cos(a) * 0.62)); }
        }
        part(all, 'thread', path(points, 0.075, glossy(0x5aa9ff), 700), [-2.5, -1.9, 0], [-2.6, -0.3, 0.4]);
        part(all, 'histone', cores, [1.6, 1.9, 0], [1.75, 0.4, 0]);
        return all;
    };
    const fibre = () => {
        const all = new THREE.Group();
        const coil = new THREE.Group();
        const points = [];
        for (let i = 0; i < 54; i++) { const a = i * 1.047; const at = V((i - 26.5) * 0.115, Math.cos(a) * 1.05, Math.sin(a) * 1.05); const core = bead(0.62); core.position.copy(at); core.rotation.x = -a; coil.add(core); points.push(at.clone().multiply(V(1, 1.4, 1.4))); }
        part(all, 'fibre', coil, [2.2, 2.2, 0], [1.6, 1.2, 0]);
        part(all, 'thread', path(points, 0.07, glossy(0x5aa9ff), 600), [-2.4, -2.2, 0], [-2.2, -1.3, 0]);
        return all;
    };
    const chromosome = () => {
        const all = new THREE.Group();
        const pose = new THREE.Object3D();
        [[-1, 0xe0435a], [1, 0xc9374c]].forEach(([side, color]) => {
            const arm = new THREE.InstancedMesh(new THREE.TorusGeometry(0.4, 0.15, 12, 28), glossy(color), 64);
            const line = new THREE.CatmullRomCurve3([V(side * 0.95, 2.1, 0), V(side * 0.6, 1, 0), V(side * 0.27, 0.35, 0), V(side * 0.6, -0.6, 0), V(side * 1.05, -2.6, 0)]);
            for (let i = 0; i < 64; i++) { const k = i / 63; pose.position.copy(line.getPointAt(k)); pose.quaternion.setFromUnitVectors(V(0, 0, 1), line.getTangentAt(k)); pose.scale.setScalar((0.55 + 0.55 * Math.min(1, Math.abs(k - 0.375) * 7)) * Math.min(1, 0.6 + Math.min(k, 1 - k) * 8)); pose.updateMatrix(); arm.setMatrixAt(i, pose.matrix); }
            part(all, 'chromatid', arm, side > 0 ? [2.6, 1.7, 0] : null, [0.95, 1.6, 0]);
        });
        const waist = new THREE.Mesh(new THREE.SphereGeometry(0.28, 28, 20), glossy(0xffd15c));
        waist.scale.set(1.5, 0.8, 1);
        waist.position.y = 0.35;
        part(all, 'centromere', waist, [-2.4, 0.4, 0]);
        const tips = new THREE.Group();
        [[-0.95, 2.15], [0.95, 2.15], [-1.05, -2.65], [1.05, -2.65]].forEach(([x, y]) => { const tip = new THREE.Mesh(new THREE.SphereGeometry(0.3, 24, 18), glossy(0x5fd38d)); tip.position.set(x, y, 0); tips.add(tip); });
        part(all, 'telomere', tips, [-2.6, -2.3, 0], [-1.2, -2.6, 0]);
        return all;
    };
    return gallery({ helix, nucleosome, fibre, chromosome }, { camera: { distance: 10.5, theta: 0.3, phi: 1.3, fit: 1.3 } });
};
