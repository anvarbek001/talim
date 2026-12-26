/** Kometalar va asteroidlar. */
export default ({ THREE, V, gallery, ball, halo, scene, dice, params, labels, readout, format }) => gallery({
    main: () => {
        scene.background = new THREE.Color(0x03040b);
        const group = new THREE.Group();
        const [a, e] = [4.4, params.shape];
        const spot = (E) => V(a * (Math.cos(E) - e) + 1.6, 0, -a * Math.sqrt(1 - e * e) * Math.sin(E));
        const home = V(1.6, 0, 0);
        const sun = ball(0.42, 0xffd15c, home.toArray(), [1, 1, 1], { emissive: 0xffb020, emissiveIntensity: 1.6 });
        const shine = halo(0xffb45a, 3.6, 0.9);
        shine.position.copy(home);
        group.add(sun, shine, new THREE.LineLoop(new THREE.BufferGeometry().setFromPoints(Array.from({ length: 200 }, (_, i) => spot((i / 100) * Math.PI))), new THREE.LineBasicMaterial({ color: 0x6d7899 })));
        const random = dice(8);
        const rocks = new THREE.InstancedMesh(new THREE.IcosahedronGeometry(0.045, 0), new THREE.MeshStandardMaterial({ color: 0x9a8a78, roughness: 1 }), 260);
        const matrix = new THREE.Matrix4();
        for (let i = 0; i < 260; i++) { const [r, t] = [3 + random() * 0.8, random() * 6.283]; rocks.setMatrixAt(i, matrix.makeTranslation(home.x + Math.cos(t) * r, (random() - 0.5) * 0.35, Math.sin(t) * r)); }
        const nucleus = ball(0.13, 0xbfd8e6);
        const count = 700;
        const place = new Float32Array(count * 3);
        const geometry = new THREE.BufferGeometry();
        geometry.setAttribute('position', new THREE.BufferAttribute(place, 3));
        const tail = new THREE.Points(geometry, new THREE.PointsMaterial({ color: 0x9fdcff, size: 2.4, sizeAttenuation: false, transparent: true, opacity: 0.6, blending: THREE.AdditiveBlending, depthWrite: false }));
        tail.frustumCulled = false;
        const seeds = Array.from({ length: count }, () => [random(), random() - 0.5, random() - 0.5, random() - 0.5]);
        group.add(rocks, nucleus, tail);
        let mean = -1.1;
        group.userData.step = (dt) => {
            mean += dt * params.pace * 0.55;
            let E = mean;
            for (let i = 0; i < 9; i++) E -= (E - e * Math.sin(E) - mean) / (1 - e * Math.cos(E));
            const at = spot(E);
            const away = at.clone().sub(home);
            const r = away.length();
            away.normalize();
            nucleus.position.copy(at);
            const length = Math.min(4, 5.5 / (r * r + 0.6));
            seeds.forEach(([t, x, y, z], i) => { const flow = (t + mean * 0.8) % 1; const wide = 0.07 + flow * 0.22 * length; place.set([at.x + away.x * flow * length + x * wide, at.y + y * wide, at.z + away.z * flow * length + z * wide], i * 3); });
            geometry.attributes.position.needsUpdate = true;
            readout('away', `${format(r, 1)} ${labels.units}`);
            readout('speed', `${format(Math.sqrt(Math.max(0, 2 / r - 1 / a)) * 10, 1)} ${labels.units}`);
            readout('tail', `${format(length, 1)} ${labels.units}`);
        };
        group.userData.step(0);
        return group;
    },
}, { only: true, camera: { distance: 12, theta: 0.3, phi: 0.75 } });
