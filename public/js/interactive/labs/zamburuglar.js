/** Zamburug'lar dunyosi. */
export default ({ THREE, gallery, part, ball, hose, lathe, glossy, dice }) => {
    const threads = (count, y, reach, color) => { const group = new THREE.Group(); const random = dice(21); for (let i = 0; i < count; i++) { const a = random() * 6.28; const r = reach * (0.5 + random() * 0.5); group.add(hose([[0, y, 0], [Math.cos(a) * r * 0.4, y - 0.3 - random() * 0.5, Math.sin(a) * r * 0.4], [Math.cos(a + 0.5) * r, y - 0.4 - random(), Math.sin(a + 0.5) * r]], 0.022, color)); } return group; };
    const mushroom = (scale, x, z) => {
        const group = new THREE.Group();
        const cap = lathe([[0.001, 1.6], [0.7, 1.45], [1.25, 1], [1.5, 0.45], [1.42, 0.35]], glossy(0xb8622f, { side: THREE.DoubleSide }));
        const gills = new THREE.Group();
        for (let i = 0; i < 40; i++) { const blade = new THREE.Mesh(new THREE.PlaneGeometry(1.1, 0.35), glossy(0xf3e2c4, { side: THREE.DoubleSide })); blade.position.set(Math.cos(i * 0.157) * 0.8, 0.5, Math.sin(i * 0.157) * 0.8); blade.rotation.y = -i * 0.157; gills.add(blade); }
        const top = new THREE.Group();
        top.add(cap, gills);
        const leg = lathe([[0.5, -1.9], [0.42, -1], [0.33, 0.6], [0.3, 1.1]], glossy(0xf6ecd6));
        group.add(top, leg);
        group.scale.setScalar(scale);
        group.position.set(x, (scale - 1) * 1.9, z);
        return { group, top, leg };
    };
    return gallery({
        cap: () => {
            const group = new THREE.Group();
            const [big, little] = [mushroom(1, 0, 0), mushroom(0.45, 1.7, 0.7)];
            group.add(big.group, little.group);
            part(big.group, 'qalpoq', big.top, [-2.4, 1.6, 0], [-1.1, 1, 0]);
            part(big.group, 'oyoq', big.leg, [-2.3, -0.7, 0], [-0.4, -0.7, 0]);
            part(group, 'mitseliy', threads(34, -1.8, 2.8, 0xf6f1ea), [2.6, -2.6, 0], [1, -2.3, 0]);
            return group;
        },
        mold: () => {
            const group = new THREE.Group();
            const bread = new THREE.Mesh(new THREE.CylinderGeometry(3, 3, 0.6, 60), glossy(0xe0b070, { roughness: 0.9, clearcoat: 0 }));
            bread.position.y = -2.3;
            group.add(bread);
            const heads = new THREE.Group();
            const random = dice(5);
            const stems = [];
            for (let i = 0; i < 26; i++) { const [a, r, h] = [i * 2.4, Math.sqrt(i / 26) * 2.4, 1.3 + random() * 1.9]; const [x, z] = [Math.cos(a) * r, Math.sin(a) * r]; stems.push(hose([[x, -2, z], [x + 0.1, -2 + h * 0.5, z], [x, -2 + h, z]], 0.03, 0xe6ebff)); heads.add(ball(0.17, i % 3 ? 0x2b2f3a : 0x6a7a5a, [x, -2 + h, z])); }
            group.add(...stems);
            part(group, 'spora', heads, [2.4, 1.9, 0], [0.5, 0.6, 0]);
            part(group, 'mitseliy', threads(40, -1.9, 2.7, 0xf6f1ea), [-3, -1.2, 0], [-1.5, -2, 0.6]);
            group.userData.step = (dt, time) => heads.children.forEach((head, i) => head.scale.setScalar(1 + Math.sin(time * 1.5 + i) * 0.1));
            return group;
        },
        yeast: () => {
            const group = new THREE.Group();
            const buds = new THREE.Group();
            [[0, 0, 0, 1.25], [2.3, 1.1, -0.8, 0.95], [-2.3, -0.8, -0.4, 1], [1.3, -1.9, 0.4, 0.8]].forEach(([x, y, z, r], i) => {
                group.add(ball(r, 0xf0d9a0, [x, y, z], [1, 1.12, 1], { transparent: true, opacity: 0.55 }), ball(r * 0.32, 0x9a5bd0, [x - r * 0.2, y, z]), ball(r * 0.4, 0x9fd8ff, [x + r * 0.3, y - r * 0.2, z], [1, 1, 1], { transparent: true, opacity: 0.7 }));
                const bud = ball(r * 0.55, 0xffc46b, [x + r * 0.7, y + r * 0.95, z]);
                bud.userData.phase = i;
                buds.add(bud);
            });
            part(group, 'kurtak', buds, [2.6, 2.9, 0], [1, 1.4, 0]);
            group.userData.step = (dt, time) => buds.children.forEach((bud) => bud.scale.setScalar(0.25 + ((time * 0.15 + bud.userData.phase * 0.25) % 1) * 0.75));
            return group;
        },
    }, { camera: { distance: 11, theta: 0.4, phi: 1.3 } });
};
