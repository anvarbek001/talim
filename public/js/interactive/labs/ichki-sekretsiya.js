/** Ichki sekretsiya bezlari. */
export default ({ THREE, gallery, part, ball, hose, glossy, V, tube }) => gallery({
    body: () => {
        const group = new THREE.Group();
        const ghost = { transparent: true, opacity: 0.2, depthWrite: false };
        const skin = 0xe8b48f;
        group.add(ball(0.62, skin, [0, 3.1, 0], [0.85, 1.12, 0.95], ghost), ball(1, skin, [0, 1, 0], [1.05, 1.45, 0.6], ghost), ball(0.9, skin, [0, -0.9, 0], [1, 0.95, 0.62], ghost), tube(V(0, 2.3, 0), V(0, 2.7, 0), 0.24, glossy(skin, ghost)));
        [-1, 1].forEach((side) => group.add(hose([[side * 0.95, 1.9, 0], [side * 1.35, 0.6, 0], [side * 1.45, -0.8, 0.1]], 0.2, skin, ghost), hose([[side * 0.45, -1.4, 0], [side * 0.5, -2.6, 0], [side * 0.5, -3.9, 0]], 0.3, skin, ghost), ball(0.33, 0x9a4a3f, [side * 0.52, 0.05, -0.15], [0.62, 1, 0.55])));
        group.add(ball(0.4, 0xd9a0a0, [0, 3.32, 0], [0.95, 0.75, 1.05], { transparent: true, opacity: 0.45, depthWrite: false }));
        part(group, 'gipofiz', ball(0.09, 0xffd15c, [0, 3.02, 0.12]), [1.9, 3.1, 0]);
        part(group, 'epifiz', ball(0.07, 0x9a7bff, [0, 3.25, -0.16]), [-1.9, 3.5, 0]);
        const thyroid = new THREE.Group();
        thyroid.add(ball(0.13, 0xff6b6b, [-0.11, 2.4, 0.22], [0.8, 1.3, 0.7]), ball(0.13, 0xff6b6b, [0.11, 2.4, 0.22], [0.8, 1.3, 0.7]));
        part(group, 'qalqon', thyroid, [-2.1, 2.5, 0], [-0.15, 2.4, 0.2]);
        part(group, 'ayri', ball(0.2, 0x5ff0b0, [0, 1.72, 0.25], [0.9, 1.1, 0.5]), [2, 2, 0]);
        const adrenal = new THREE.Group();
        [-1, 1].forEach((side) => adrenal.add(ball(0.13, 0xffa24d, [side * 0.5, 0.42, -0.12], [1.3, 0.7, 0.7])));
        part(group, 'buyrak', adrenal, [-2.4, 0.7, 0], [-0.5, 0.42, -0.1]);
        part(group, 'oshqozon', ball(0.16, 0xf0c98a, [0, 0.42, 0.2], [2.6, 0.75, 0.7]), [2.4, 0.5, 0]);
        const gonads = new THREE.Group();
        [-1, 1].forEach((side) => gonads.add(ball(0.11, 0xff8fc7, [side * 0.28, -1.25, 0.15])));
        part(group, 'jinsiy', gonads, [2, -1.4, 0], [0.28, -1.25, 0.15]);
        group.userData.step = (dt, time) => { thyroid.scale.setScalar(1 + Math.sin(time * 2) * 0.012); };
        return group;
    },
}, { camera: { distance: 11.5, theta: 0.2, phi: 1.45 } });
