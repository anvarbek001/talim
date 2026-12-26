/** Xiva Ichan qal'asi: devor, darvozalar va mashhur obidalar (reja soddalashtirilgan). */
export default ({ THREE, V, gallery, part, outdoors, brick, glaze, dome, stone, wood, box, lathe, arch, person, tube }) => {
    let sky = false;
    const city = () => {
        const all = new THREE.Group();
        const clay = stone(0xcaa676);
        const bricks = brick('#cfa670', [3, 3]);
        const [W, D] = [11, 15];
        const wall = new THREE.Group();
        /* Devor pastdan keng, tepasi tishli; yarim doira burjlar bilan mustahkamlangan. */
        const side = (from, to) => {
            const length = from.distanceTo(to);
            const slope = new THREE.Shape([[-0.42, 0], [0.42, 0], [0.18, 1.25], [-0.18, 1.25]].map((p) => new THREE.Vector2(...p)));
            const body = new THREE.Mesh(new THREE.ExtrudeGeometry(slope, { depth: length, bevelEnabled: false }), clay);
            const group = new THREE.Group();
            group.add(body);
            const count = Math.floor(length / 0.3);
            const teeth = new THREE.InstancedMesh(new THREE.BoxGeometry(0.12, 0.2, 0.17), clay, count);
            const pose = new THREE.Matrix4();
            for (let i = 0; i < count; i++) teeth.setMatrixAt(i, pose.makeTranslation(0, 1.34, (i + 0.5) * (length / count)));
            group.add(teeth);
            for (let k = 0.9; k < length; k += 1.45) { const tower = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.42, 1.35, 20), clay); tower.position.set(-0.24, 0.67, k); group.add(tower); }
            group.position.copy(from);
            group.lookAt(to);
            return group;
        };
        const c = [V(-W / 2, 0, -D / 2), V(W / 2, 0, -D / 2), V(W / 2, 0, D / 2), V(-W / 2, 0, D / 2)];
        /* Burjlar tashqariga qarashi uchun aylanib chiqish yo'nalishi muhim. */
        [[3, 2], [2, 1], [1, 0], [0, 3]].forEach(([a, b]) => wall.add(side(c[a], c[b])));
        part(all, 'wall', wall, [-4.4, 3.2, 7.5], [-4.4, 1.2, 7.5]);
        const gates = new THREE.Group();
        [[-W / 2, 0, Math.PI / 2], [W / 2, 0, Math.PI / 2], [0, D / 2, 0], [0, -D / 2, 0]].forEach(([x, z, turn]) => {
            const gate = new THREE.Group();
            const face = new THREE.Shape([[-0.95, 0], [0.95, 0], [0.95, 1.7], [-0.95, 1.7]].map((p) => new THREE.Vector2(...p)));
            face.holes.push(arch(new THREE.Path(), 0, 0.001, 0.8, 1.25));
            const body = new THREE.Mesh(new THREE.ExtrudeGeometry(face, { depth: 1, bevelEnabled: false }), stone(0xcfa670));
            body.position.z = -0.5;
            gate.add(body);
            [-1, 1].forEach((s) => { const tower = lathe([[0.42, 0], [0.33, 1.9], [0.38, 2], [0.01, 2]], bricks); tower.position.set(s * 0.98, 0, 0); const cap = lathe([[0.3, 0], [0.32, 0.12], [0.2, 0.3], [0.01, 0.42]], dome(0x2f9e8f)); cap.position.set(s * 0.98, 2, 0); gate.add(tower, cap); });
            gate.position.set(x, 0, z);
            gate.rotation.y = turn;
            gates.add(gate);
        });
        part(all, 'gate', gates, [-7.2, 3.3, 0], [-5.5, 2.2, 0]);
        /* Kalta minor: poydevori keng (diametri 14,2 m), balandligi 29 m — qurilishi tugallanmagan. */
        const kalta = new THREE.Group();
        kalta.add(lathe([[0.95, 0], [0.72, 2.3], [0.001, 2.32]], glaze([8, 3], '#1f8f9f')));
        kalta.position.set(-3.5, 0, 1.4);
        part(all, 'kalta', kalta, [-3.5, 3.5, 1.4], [-3.5, 2.3, 1.4]);
        const khoja = new THREE.Group();
        khoja.add(lathe([[0.42, 0], [0.2, 4], [0.3, 4.12], [0.3, 4.4], [0.17, 4.5], [0.001, 4.75]], bricks));
        [0.7, 1.4, 2.1, 2.8, 3.4].forEach((y) => { const r = 0.42 - y * 0.055 + 0.008; const belt = new THREE.Mesh(new THREE.CylinderGeometry(r - 0.012, r, 0.24, 40, 1, true), glaze([10, 1])); belt.position.y = y; khoja.add(belt); });
        khoja.position.set(2.6, 0, 1.9);
        part(all, 'khoja', khoja, [2.6, 5.4, 1.9], [2.6, 4.7, 1.9]);
        /* Pahlavon Mahmud maqbarasi: Xivadagi eng katta gumbaz. */
        const tomb = new THREE.Group();
        const cube = box(1.7, 1.35, 1.7, bricks, [0, 0.67, 0]);
        const drum = new THREE.Mesh(new THREE.CylinderGeometry(0.66, 0.66, 0.4, 48), glaze([10, 1]));
        drum.position.y = 1.5;
        const crown = lathe([[0.68, 0], [0.76, 0.24], [0.7, 0.55], [0.42, 0.95], [0.001, 1.2]], dome(0x17a09a));
        crown.position.y = 1.7;
        tomb.add(cube, drum, crown, tube(V(0, 2.85, 0), V(0, 3.2, 0), 0.025, glaze([1, 1], '#f0c04a')));
        tomb.position.set(1.1, 0, 3.6);
        part(all, 'pahlavon', tomb, [1.1, 4, 3.6], [1.1, 3, 3.6]);
        /* Juma masjidi: ko'p yog'och ustunli yassi zal. */
        const mosque = new THREE.Group();
        const timber = wood('#6d4524');
        mosque.add(box(2.9, 0.1, 2.2, clay, [0, 0.95, 0]), box(2.9, 0.95, 0.1, clay, [0, 0.47, -1.1]), box(0.1, 0.95, 2.2, clay, [-1.45, 0.47, 0]));
        const posts = new THREE.InstancedMesh(new THREE.CylinderGeometry(0.035, 0.055, 0.9, 10), timber, 70);
        const pose = new THREE.Matrix4();
        for (let i = 0; i < 70; i++) posts.setMatrixAt(i, pose.makeTranslation(((i % 10) - 4.5) * 0.28, 0.45, (Math.floor(i / 10) - 3) * 0.31));
        const tower = lathe([[0.24, 0], [0.12, 2.9], [0.18, 3], [0.18, 3.2], [0.001, 3.4]], bricks);
        tower.position.set(1.7, 0, 0.9);
        mosque.add(posts, tower);
        mosque.position.set(0, 0, -0.6);
        part(all, 'juma', mosque, [1.4, 3.9, -0.4], [1.6, 3.2, 0.2]);
        const ark = new THREE.Group();
        ark.add(box(2.3, 1.5, 3, clay, [0, 0.75, 0]), box(1.1, 0.9, 1, clay, [-0.3, 1.95, -0.7]));
        const porch = box(1.4, 0.1, 0.8, timber, [0, 1.95, 0.9]);
        ark.add(porch, ...[-0.55, 0, 0.55].map((x) => tube(V(x, 1.5, 1.25), V(x, 1.95, 1.25), 0.035, timber)));
        ark.position.set(-3.9, 0, -2.2);
        part(all, 'ark', ark, [-3.9, 3.6, -2.4], [-4, 2.4, -2.6]);
        const houses = new THREE.Group();
        [[3.4, -3.6], [4.2, -5.4], [2.4, -5.8], [0.4, -4.4], [-1.4, -5.6], [-2.6, -4.9], [4.2, -1.4], [4.3, 4.6], [3, 6], [-1.2, 5.4], [-3, 5.6], [-3.8, 3.8], [-1.6, 3.4], [4.4, 0.4]].forEach(([x, z], i) => { const [w, h, d] = [0.9 + (i % 3) * 0.3, 0.5 + (i % 4) * 0.13, 1 + (i % 2) * 0.4]; houses.add(box(w, h, d, clay, [x, h / 2, z]), box(w + 0.06, 0.06, d + 0.06, stone(0xb8935f), [x, h, z])); });
        all.add(houses);
        [[-1.8, 1.8, 0x8a2f3a], [-0.6, 2.2, 0x2f4d8f], [1.8, 0.9, 0x2f7a5a]].forEach(([x, z, robe]) => { const man = person({ robe, height: 0.42 }); man.position.set(x, 0, z); all.add(man); });
        if (!sky) { sky = true; outdoors({ ground: 0xc7a878 }); }
        return all;
    };
    return gallery({ city }, { only: true, light: 2.8, camera: { distance: 19, theta: 0.5, phi: 1.02, max: 45, min: 4, fit: 1.4 } });
};
