/** O'simlik organlarining metamorfozi. */
export default ({ THREE, V, gallery, part, ball, hose, lathe, glossy, dice }) => {
    const leaf = (at, height, lean, turn) => { const mesh = new THREE.Mesh(new THREE.SphereGeometry(0.5, 20, 14), glossy(0x5fae3f)); mesh.scale.set(0.28, height, 0.08); mesh.position.set(at[0] + Math.sin(turn) * lean, at[1] + height * 0.45, at[2] + Math.cos(turn) * lean); mesh.rotation.set(Math.cos(turn) * lean, turn, -Math.sin(turn) * lean); return mesh; };
    const hairs = (from, count, spread, color) => { const group = new THREE.Group(); const random = dice(9); for (let i = 0; i < count; i++) { const a = i * 2.4; const start = from(i); group.add(hose([start, [start[0] + Math.cos(a) * spread * 0.5, start[1] - 0.3 - random() * 0.3, start[2] + Math.sin(a) * spread * 0.5], [start[0] + Math.cos(a) * spread, start[1] - 0.8 - random() * 0.5, start[2] + Math.sin(a) * spread]], 0.02, color)); } return group; };
    return gallery({
        carrot: () => {
            const group = new THREE.Group();
            part(group, 'ildiz', lathe([[0.001, 1.25], [0.55, 1.2], [0.85, 0.9], [0.8, 0.2], [0.55, -1], [0.25, -2.2], [0.03, -3.2]], glossy(0xf0812a)), [2.2, -0.6, 0], [0.6, -0.6, 0]);
            group.add(hairs((i) => [Math.cos(i * 2.4) * 0.4, 0.2 - i * 0.18, Math.sin(i * 2.4) * 0.4], 14, 0.7, 0xd9b98a));
            const greens = new THREE.Group();
            for (let i = 0; i < 11; i++) greens.add(leaf([0, 1.2, 0], 2.2 + (i % 3) * 0.4, 0.35, i * 0.6));
            part(group, 'barg', greens, [-2.2, 2.8, 0], [0, 2.6, 0]);
            return group;
        },
        potato: () => {
            const group = new THREE.Group();
            const tuber = ball(1.4, 0xc79a5f, [0, 0, 0], [1.45, 1, 1.05], { roughness: 0.75, clearcoat: 0.1 });
            part(group, 'poya', tuber, [-2.6, -1.6, 0], [-1.2, -0.7, 0.4]);
            const eyes = new THREE.Group();
            [[0.9, 0.75, 0.9], [-0.7, 0.5, 1.25], [0.3, -0.5, 1.33], [-1.5, 0.35, 0.8], [1.6, -0.1, 0.85]].forEach((p) => eyes.add(ball(0.13, 0x7a5a34, p, [1.4, 0.7, 0.8])));
            part(group, 'kurtak', eyes, [2.4, -1.5, 0.6], [1.6, -0.1, 0.9]);
            group.add(hose([[0.9, 0.8, 0.9], [1.05, 1.6, 1.05], [1, 2.4, 1]], 0.1, 0xa9d86a), leaf([1, 2.2, 1], 0.8, 0.3, 0.5), leaf([1, 2.2, 1], 0.8, 0.3, 3.4));
            return group;
        },
        onion: () => {
            const group = new THREE.Group();
            const scales = new THREE.Group();
            /* Ichma-ich qatlamlar: old choragi kesilgan. */
            for (let i = 0; i < 6; i++) { const k = 1.5 - i * 0.24; const mesh = new THREE.Mesh(new THREE.SphereGeometry(k, 48, 32, Math.PI * 0.8, Math.PI * 1.5), glossy(i % 2 ? 0xf6eedc : 0xdcb7d9, { side: THREE.DoubleSide })); mesh.scale.y = 1.05; scales.add(mesh); }
            scales.children[0].material.color.set(0xb0683a);
            part(group, 'barg', scales, [2.5, 0.8, 0], [0.9, 0.5, 0.6]);
            part(group, 'donacha', ball(0.55, 0xd9c08a, [0, -1.5, 0], [1.1, 0.3, 1.1]), [-2.3, -1.4, 0]);
            part(group, 'ildiz', hairs((i) => [Math.cos(i * 2.4) * 0.3, -1.6, Math.sin(i * 2.4) * 0.3], 18, 0.5, 0xf0e4c8), [2.2, -2.4, 0], [0.4, -2.2, 0]);
            for (let i = 0; i < 4; i++) group.add(hose([[0, 1.3, 0], [Math.sin(i * 1.6) * 0.3, 2.2, Math.cos(i * 1.6) * 0.3], [Math.sin(i * 1.6) * 0.9, 3.4, Math.cos(i * 1.6) * 0.9]], 0.11, 0x6fb84a));
            return group;
        },
        cactus: () => {
            const group = new THREE.Group();
            const ribs = new THREE.Shape(Array.from({ length: 72 }, (_, i) => { const a = (i / 72) * Math.PI * 2; const r = 0.85 + Math.cos(a * 12) * 0.09; return new THREE.Vector2(Math.cos(a) * r, Math.sin(a) * r); }));
            const stem = new THREE.Mesh(new THREE.ExtrudeGeometry(ribs, { depth: 3.6, bevelEnabled: true, bevelSize: 0.3, bevelThickness: 0.5, bevelOffset: -0.3, bevelSegments: 8 }).rotateX(-Math.PI / 2).translate(0, -2, 0), glossy(0x4f9a4a));
            part(group, 'poya', stem, [-2.4, -0.6, 0], [-0.8, -0.6, 0]);
            const needles = [];
            for (let ring = 0; ring < 9; ring++) for (let i = 0; i < 12; i++) { const a = (i / 12) * Math.PI * 2; const base = V(Math.cos(a) * 0.92, -1.9 + ring * 0.42, Math.sin(a) * 0.92); [-0.35, 0, 0.35].forEach((bend) => needles.push(base, base.clone().add(V(Math.cos(a + bend) * 0.42, 0.12 + bend * 0.3, Math.sin(a + bend) * 0.42)))); }
            const thorns = new THREE.LineSegments(new THREE.BufferGeometry().setFromPoints(needles), new THREE.LineBasicMaterial({ color: 0xfff1c8 }));
            part(group, 'tikan', thorns, [2.4, 1.2, 0], [1.25, 1.1, 0]);
            for (let i = 0; i < 8; i++) { const petal = ball(0.3, 0xff6fae, [Math.cos(i * 0.785) * 0.28, 2.25, Math.sin(i * 0.785) * 0.28], [0.8, 0.35, 0.5]); petal.rotation.y = -i * 0.785; petal.rotation.z = 0.7; group.add(petal); }
            return group;
        },
    }, { camera: { distance: 11, theta: 0.3, phi: 1.35 } });
};
