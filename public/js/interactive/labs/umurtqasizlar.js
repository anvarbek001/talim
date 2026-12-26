/** Umurtqasiz hayvonlar. */
export default ({ THREE, gallery, part, ball, hose }) => {
    const legs = (count, spread, height, color, reach) => { const group = new THREE.Group(); [-1, 1].forEach((side) => { for (let i = 0; i < count; i++) { const z = (i - (count - 1) / 2) * spread; const leg = new THREE.Group(); leg.position.set(side * 0.35, 0, z * 0.45); leg.add(hose([[0, 0, 0], [side * reach * 0.45, height, z * 0.6], [side * reach * 0.8, height * 0.1, z * 1.1], [side * reach, -1.1, z * 1.3]], 0.06, color)); leg.userData.phase = i + (side > 0 ? 0.5 : 0); group.add(leg); } }); return group; };
    const walk = (set) => (dt, time) => set.children.forEach((leg) => { leg.rotation.y = Math.sin(time * 6 + leg.userData.phase * Math.PI) * 0.14; });
    return gallery({
        hydra: () => {
            const group = new THREE.Group();
            group.add(hose([[0, -3, 0], [0.15, -1.5, 0], [0, 0, 0], [0, 1.1, 0]], 0.42, 0x8fc77a), ball(0.6, 0x8fc77a, [0, -3, 0], [1.2, 0.3, 1.2]), ball(0.46, 0x9fd68a, [0, 1.15, 0]));
            const arms = new THREE.Group();
            for (let i = 0; i < 7; i++) { const arm = new THREE.Group(); arm.position.y = 1.25; arm.rotation.y = (i / 7) * Math.PI * 2; arm.add(hose([[0.3, 0, 0], [1, 0.7, 0], [1.8, 0.6, 0], [2.3, -0.2, 0]], 0.08, 0xb9e39a)); for (let n = 0; n < 6; n++) arm.add(ball(0.11, 0xffd15c, [0.7 + n * 0.28, 0.45 + Math.sin(n * 0.7) * 0.22, 0], [1, 1, 1])); arms.add(arm); }
            part(group, 'paypaslagich', arms, [2.6, 2.4, 0], [1.2, 1.9, 0]);
            group.userData.step = (dt, time) => arms.children.forEach((arm, i) => { arm.rotation.z = Math.sin(time * 1.3 + i) * 0.18; });
            return group;
        },
        worm: () => {
            const group = new THREE.Group();
            const rings = Array.from({ length: 64 }, (_, i) => { const belt = i > 14 && i < 21; const mesh = ball(0.34 * (i < 4 ? 0.55 + i * 0.11 : i > 57 ? 0.4 + (64 - i) * 0.08 : 1) * (belt ? 1.18 : 1), belt ? 0xe89a7a : 0xb5625a, [0, 0, 0], [0.55, 1, 1]); mesh.userData.belt = belt; return mesh; });
            const [body, belt] = [new THREE.Group(), new THREE.Group()];
            rings.forEach((ring) => (ring.userData.belt ? belt : body).add(ring));
            part(group, 'halqa', body, [2.2, 1.6, 0], [1.6, 0.3, 0]);
            part(group, 'belbog', belt, [-2, 1.7, 0], [-1.7, 0.3, 0]);
            const pose = (time) => rings.forEach((ring, i) => { const x = (i - 32) * 0.125 * (1 + Math.sin(time * 2 - i * 0.2) * 0.12); ring.position.set(x, Math.max(0, Math.sin(i * 0.18 - time * 2)) * 0.14, Math.sin(i * 0.11 + time * 0.8) * 0.7); });
            pose(0);
            group.userData.step = (dt, time) => pose(time);
            return group;
        },
        spider: () => {
            const group = new THREE.Group();
            const front = new THREE.Group();
            front.add(ball(0.62, 0x5a4030, [0, 0, 0.7], [1, 0.75, 1.1]), ...[-0.22, -0.08, 0.08, 0.22].map((x) => ball(0.07, 0x111111, [x, 0.22, 1.28])), hose([[-0.15, -0.1, 1.2], [-0.18, -0.4, 1.45]], 0.08, 0x2b1b10), hose([[0.15, -0.1, 1.2], [0.18, -0.4, 1.45]], 0.08, 0x2b1b10));
            part(group, 'boshkokrak', front, [2, 1.7, 1], [0.4, 0.3, 0.8]);
            part(group, 'qorin', ball(1.05, 0x7a5638, [0, 0.15, -1], [0.95, 0.9, 1.15]), [-2, 1.9, -1], [-0.4, 0.9, -1]);
            const set = legs(4, 0.95, 1.3, 0x5a4030, 2.7);
            set.position.z = 0.6;
            group.add(set);
            group.userData.step = walk(set);
            return group;
        },
        ant: () => {
            const group = new THREE.Group();
            const head = new THREE.Group();
            head.add(ball(0.5, 0x8a3a22, [0, 0.15, 1.6], [1, 0.85, 1]), ball(0.1, 0x111111, [-0.38, 0.3, 1.8]), ball(0.1, 0x111111, [0.38, 0.3, 1.8]), ...[-1, 1].flatMap((s) => [hose([[s * 0.2, 0.45, 1.9], [s * 0.6, 1.05, 2.3], [s * 0.7, 0.8, 3]], 0.045, 0x5a2414), hose([[s * 0.18, -0.05, 2], [s * 0.3, -0.1, 2.35], [s * 0.05, -0.12, 2.5]], 0.06, 0x3a160c)]));
            part(group, 'bosh', head, [2, 1.7, 1.6], [0.4, 0.4, 1.6]);
            part(group, 'kokrak', ball(0.42, 0x9a4a2c, [0, 0.1, 0.5], [0.85, 0.85, 1.6]), [-2.2, 1.6, 0.6], [-0.2, 0.4, 0.5]);
            group.add(ball(0.18, 0x8a3a22, [0, 0.12, -0.35]));
            part(group, 'qorin', ball(0.85, 0x6a2a18, [0, 0.15, -1.35], [0.9, 0.85, 1.2]), [2.1, 1.5, -1.4], [0.5, 0.6, -1.3]);
            const set = legs(3, 1.05, 0.9, 0x5a2414, 1.9);
            set.position.z = 0.5;
            group.add(set);
            group.userData.step = walk(set);
            return group;
        },
    }, { camera: { distance: 10, theta: 0.7, phi: 1.1 } });
};
