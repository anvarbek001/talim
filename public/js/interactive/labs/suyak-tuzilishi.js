/** Suyak va bo'g'im tuzilishi. */
export default ({ THREE, gallery, part, ball, hose, glossy }) => {
    const ivory = 0xf0e4c8;
    /* Aylanma jismning old choragi ochiq: ichki qatlamlar ko'rinadi. */
    const shell = (profile, color, options = {}) => new THREE.Mesh(new THREE.LatheGeometry(profile.map((p) => new THREE.Vector2(...p)), 64, Math.PI * 0.35, Math.PI * 1.3), glossy(color, { side: THREE.DoubleSide, ...options }));
    return gallery({
        bone: () => {
            const group = new THREE.Group();
            const outline = (k) => [[0.001, 3.3], [0.7, 3.2], [1.15, 2.75], [1, 2.2], [0.62, 1.6], [0.52, 0.6], [0.52, -0.6], [0.62, -1.6], [1, -2.2], [1.15, -2.75], [0.7, -3.2], [0.001, -3.3]].map(([x, y]) => [x * k, y * (0.94 + k * 0.06)]);
            part(group, 'parda', shell(outline(1.06), 0xe0907a, { transparent: true, opacity: 0.55 }), [-2.6, 0.7, 0], [-0.55, 0.7, 0]);
            part(group, 'zich', shell(outline(1), ivory), [-2.6, -0.8, 0], [-0.5, -0.8, 0]);
            part(group, 'ilik', ball(0.3, 0xffd15c, [0, 0, 0], [1, 5, 1]), [2.4, 0.2, 0], [0.25, 0.2, 0.2]);
            const spongy = new THREE.Group();
            [2.55, -2.55].forEach((y) => { for (let i = 0; i < 70; i++) { const a = i * 2.4; const r = 0.75 * Math.sqrt((i % 23) / 23); spongy.add(ball(0.11, i % 3 ? 0xd9b98a : 0xc4525a, [Math.cos(a) * r, y + Math.sin(i * 1.7) * 0.4, Math.sin(a) * r])); } });
            part(group, 'govak', spongy, [2.5, 2.3, 0], [0.6, 2.5, 0.3]);
            const caps = new THREE.Group();
            [1, -1].forEach((side) => { const cap = shell([[0.001, 3.42], [0.72, 3.32], [1.18, 2.85]].map(([x, y]) => [x, y * side]), 0x9fd8ff); caps.add(cap); });
            part(group, 'togay', caps, [-2.4, 3.2, 0], [-0.6, 3.3, 0]);
            return group;
        },
        joint: () => {
            const group = new THREE.Group();
            const upper = new THREE.Group();
            upper.add(hose([[0, 0.7, 0], [0, 2, 0], [0, 3.6, 0]], 0.42, ivory), ball(0.55, ivory, [-0.38, 0.45, 0], [1, 0.95, 1.2]), ball(0.55, ivory, [0.38, 0.45, 0], [1, 0.95, 1.2]));
            const lower = new THREE.Group();
            lower.add(hose([[0, -0.5, 0], [0, -2, 0], [0, -3.7, 0]], 0.36, ivory), ball(0.8, ivory, [0, -0.45, 0], [1.15, 0.4, 0.85]), ball(0.82, 0x9fd8ff, [0, -0.3, 0], [1.13, 0.26, 0.84]));
            const cover = ball(0.6, 0x9fd8ff, [0, 0.3, 0], [1.5, 0.9, 1.12]);
            cover.material.transparent = true;
            cover.material.opacity = 0.5;
            upper.add(cover);
            part(group, 'son', upper, [2.4, 2.4, 0], [0.3, 2.4, 0]);
            part(group, 'boldir', lower, [2.4, -2.4, 0], [0.3, -2.4, 0]);
            const ties = new THREE.Group();
            [-1, 1].forEach((side) => ties.add(hose([[side * 0.95, 0.9, 0], [side * 1.08, 0.1, 0], [side * 0.7, -1.3, 0]], 0.1, 0xf6f1ea)));
            part(group, 'pay', ties, [-2.4, -0.8, 0], [-0.95, -0.6, 0]);
            part(group, 'togay', new THREE.Group(), [-2.4, 0.7, 0], [-0.7, 0.1, 0.4]);
            group.rotation.y = -0.85;
            group.userData.step = (dt, time) => { lower.rotation.x = (1 - Math.cos(time)) * 0.45; };
            return group;
        },
    }, { camera: { distance: 11, theta: 0.15, phi: 1.4 } });
};
