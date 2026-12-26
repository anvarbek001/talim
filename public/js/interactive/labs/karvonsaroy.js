/** Karvonsaroy: karvonlar tunaydigan hovlili bino. Tomini ochib, ichini ko'rish mumkin. */
export default ({ THREE, V, gallery, part, outdoors, brick, dome, stone, wood, box, lathe, arch, person, beast, tube, tree, params }) => {
    let sky = false;
    const inn = () => {
        const all = new THREE.Group();
        const bricks = brick('#c99a62', [2, 2]);
        const clay = stone(0xcaa472);
        const S = 4.2;
        const outer = new THREE.Group();
        const roof = [];
        /* Hovli atrofidagi hujralar: har tomonda ravoqli ayvonchalar qatori. */
        const row = (turn, skip) => {
            const wing = new THREE.Group();
            for (let i = -3; i <= 3; i++) {
                if (skip && Math.abs(i) < 1) continue;
                const face = new THREE.Shape([[-0.5, 0], [0.5, 0], [0.5, 1.5], [-0.5, 1.5]].map((p) => new THREE.Vector2(...p)));
                face.holes.push(arch(new THREE.Path(), 0, 0.001, 0.62, 1.15));
                const front = new THREE.Mesh(new THREE.ExtrudeGeometry(face, { depth: 0.14, bevelEnabled: false }), clay);
                front.position.set(i, 0, 2.7);
                wing.add(front, box(0.1, 1.5, 1.4, clay, [i + 0.5, 0.75, 3.5]), box(0.5, 0.18, 0.8, wood('#8a5a30'), [i, 0.09, 3.7]));
                const cap = new THREE.Mesh(new THREE.SphereGeometry(0.52, 28, 14, 0, Math.PI * 2, 0, Math.PI / 2), clay);
                cap.scale.y = 0.55;
                cap.position.set(i, 1.5, 3.5);
                wing.add(cap);
                roof.push(cap);
            }
            wing.rotation.y = turn;
            return wing;
        };
        const cells = new THREE.Group();
        [[0, true], [Math.PI / 2, false], [Math.PI, false], [-Math.PI / 2, false]].forEach(([turn, skip]) => cells.add(row(turn, skip)));
        part(all, 'cells', cells, [-3.4, 3.2, -3.5], [-3.4, 1.7, -3.5]);
        [[0, -S, 2 * S, 0.22], [-S, 0, 0.22, 2 * S], [S, 0, 0.22, 2 * S], [-S / 2 - 0.55, S, S - 1.1, 0.22], [S / 2 + 0.55, S, S - 1.1, 0.22]].forEach(([x, z, w, d]) => outer.add(box(w, 1.9, d, bricks, [x, 0.95, z])));
        [[-1, -1], [1, -1], [1, 1], [-1, 1]].forEach(([a, b]) => { const tower = lathe([[0.62, 0], [0.48, 2.3], [0.55, 2.4], [0.001, 2.45]], bricks); tower.position.set(a * S, 0, b * S); outer.add(tower); });
        part(all, 'wall', outer, [4.8, 3.3, 3.8], [4.2, 2.4, 4.2]);
        const portal = new THREE.Group();
        const face = new THREE.Shape([[-1.15, 0], [1.15, 0], [1.15, 2.9], [-1.15, 2.9]].map((p) => new THREE.Vector2(...p)));
        face.holes.push(arch(new THREE.Path(), 0, 0.001, 1.25, 2.2));
        const body = new THREE.Mesh(new THREE.ExtrudeGeometry(face, { depth: 1.3, bevelEnabled: false }), stone(0xd0a468));
        body.position.z = S - 0.9;
        portal.add(body);
        part(all, 'portal', portal, [-1.7, 3.8, 4.4], [-0.9, 2.8, 4.3]);
        /* Sardoba: suv saqlanadigan gumbazli hovuz. */
        const well = new THREE.Group();
        const ring = new THREE.Mesh(new THREE.CylinderGeometry(0.62, 0.68, 0.4, 40), bricks);
        ring.position.y = 0.2;
        const water = new THREE.Mesh(new THREE.CircleGeometry(0.5, 40).rotateX(-Math.PI / 2), new THREE.MeshPhysicalMaterial({ color: 0x2f8fd0, roughness: 0.05, clearcoat: 1 }));
        water.position.y = 0.41;
        const cap = lathe([[0.72, 0], [0.66, 0.35], [0.38, 0.65], [0.001, 0.8]], dome(0x2f9e8f));
        cap.position.y = 1.15;
        well.add(ring, water, cap, ...[0, 1, 2, 3].map((i) => tube(V(Math.cos(i * 1.571 + 0.78) * 0.62, 0.4, Math.sin(i * 1.571 + 0.78) * 0.62), V(Math.cos(i * 1.571 + 0.78) * 0.62, 1.16, Math.sin(i * 1.571 + 0.78) * 0.62), 0.05, wood())));
        part(all, 'well', well, [0.2, 3, 0], [0, 1.9, 0]);
        const goods = new THREE.Group();
        [[-1.6, 1.5, 0xa33a2e], [-1.25, 1.65, 0x2d5c8f], [-1.5, 1.2, 0xd9a441], [1.7, -1.6, 0x2f7a5a], [1.4, -1.8, 0xa33a2e]].forEach(([x, z, color], i) => goods.add(box(0.36, 0.28, 0.26, new THREE.MeshStandardMaterial({ color, roughness: 0.95 }), [x, 0.14 + (i === 2 ? 0.02 : 0), z])));
        part(all, 'goods', goods, [-2.6, 2.2, 1.6], [-1.5, 0.3, 1.5]);
        const herd = [[1.6, 0.9, 0.5], [2, 0.1, 0.2], [-1.7, -1.2, 2.6]].map(([x, z, turn]) => { const camel = beast({ camel: true }); camel.scale.setScalar(0.52); camel.position.set(x, 0, z); camel.rotation.y = turn; part(all, 'camels', camel); return camel; });
        const walker = beast({ camel: true });
        walker.scale.setScalar(0.52);
        part(all, 'camels', walker);
        [[-0.9, 1.5, 0x8a2f3a], [1, 1.4, 0x2f4d8f], [-0.9, -0.9, 0x2f7a5a]].forEach(([x, z, robe]) => { const man = person({ robe, height: 0.8, hat: 0xf4f1ea }); man.position.set(x, 0, z); all.add(man); });
        all.add(tree(-6, 3, 2.4, 4), tree(6.2, -2, 2.8, 9));
        if (!sky) { sky = true; outdoors({ ground: 0xc7a878 }); }
        all.userData.step = (dt, clock) => {
            /* Karvon darvozadan kirib, chiqib ketadi. */
            const k = (clock * 0.05) % 1;
            walker.position.set(0, 0, 9 - k * 7.6);
            walker.rotation.y = Math.PI / 2;
            walker.userData.walk(clock * 5);
            herd.forEach((camel, i) => camel.userData.walk(Math.sin(clock * 0.7 + i) * 0.3));
            roof.forEach((mesh) => { mesh.visible = !params.open; });
        };
        return all;
    };
    const lab = gallery({ inn }, { only: true, light: 2.8, camera: { distance: 15, theta: 0.45, phi: 0.95, max: 40, fit: 1.4 } });
    return { ...lab, change(id) { if (id !== 'open') lab.change(id); } };
};
