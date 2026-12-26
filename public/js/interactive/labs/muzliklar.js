/** Tog' muzligi: to'yinish va erish mintaqalari, muz oqimi, til uchi, morena. Qor chizig'i haroratga bog'liq. */
export default ({ THREE, V, gallery, part, glossy, stone, dice, params, labels, readout, info, format }) => {
    const [L, W] = [9, 5];
    const random = dice(6);
    const ground = (x, z) => { const k = x / L + 0.5; const bed = 3.2 * (1 - k) ** 1.5 - 1.6; const side = Math.abs(z) / (W / 2); return bed + side ** 2.4 * (1.5 + Math.sin(x * 1.7 + (z > 0 ? 1 : 3)) * 0.4) + Math.max(0, 0.13 - k) * 16 * (1 + Math.sin(z * 2.3) * 0.25) + Math.sin(x * 5 + z * 7) * 0.035; };
    /** Til uchining o'rni (0–1): iliqroq bo'lsa, muzlik chekinadi. */
    const tongue = () => Math.min(0.97, Math.max(0.22, 0.72 - params.warming * 0.115));
    let flow = null;
    const glacier = () => {
        const all = new THREE.Group();
        const land = new THREE.PlaneGeometry(L, W, 150, 90).rotateX(-Math.PI / 2);
        const spots = land.attributes.position;
        const colors = new Float32Array(spots.count * 3);
        const paint = new THREE.Color();
        const snow = 0.55 + params.warming * 0.28;
        for (let i = 0; i < spots.count; i++) { const [x, z] = [spots.getX(i), spots.getZ(i)]; const y = ground(x, z); spots.setY(i, y); paint.set(y > snow + 0.5 + Math.sin(x * 6 + z * 4) * 0.12 ? 0xf4f8fd : y > 0 ? 0x8a7a6c : 0x7f8f5a).offsetHSL(0, 0, Math.sin(x * 11 + z * 13) * 0.02).toArray(colors, i * 3); }
        land.setAttribute('color', new THREE.BufferAttribute(colors, 3));
        land.computeVertexNormals();
        all.add(new THREE.Mesh(land, new THREE.MeshStandardMaterial({ vertexColors: true, roughness: 0.95, side: THREE.DoubleSide })));
        const end = tongue();
        const from = 0.1;
        const ice = (a, b, color) => {
            const mesh = new THREE.PlaneGeometry(1, 1, 90, 40);
            const p = mesh.attributes.position;
            for (let i = 0; i < p.count; i++) {
                const k = a + (p.getX(i) + 0.5) * (b - a);
                const s = p.getY(i) * 2;
                const x = (k - 0.5) * L;
                const thin = Math.sqrt(Math.max(0, 1 - (k / end) ** 5));
                const z = s * W * 0.34 * (0.6 + 0.4 * thin);
                const crack = params.warming < 9 && k > 0.35 ? Math.max(0, Math.sin(k * 130 + s * s * 5) - 0.75) * 0.22 : 0;
                p.setXYZ(i, x, ground(x, 0) + 0.02 + (0.62 * (1 - s ** 4) * thin - crack * thin) + s * s * 0.12, z);
            }
            mesh.computeVertexNormals();
            return new THREE.Mesh(mesh, glossy(color, { roughness: 0.3, side: THREE.DoubleSide }));
        };
        const line = Math.min(end - 0.03, Math.max(from + 0.05, 0.42 - params.warming * 0.05));
        part(all, 'feed', ice(from, line, 0xf6faff), [-3.4, 3.7, 0], [-2.6, 1.6, 0]);
        part(all, 'melt', ice(line, end, 0x8fc6ea), [0.4, 2.2, 0], [(((line + end) / 2) - 0.5) * L, ground((((line + end) / 2) - 0.5) * L, 0) + 0.5, 0]);
        const rocks = new THREE.InstancedMesh(new THREE.DodecahedronGeometry(0.1), stone(0x6a6058), 230);
        const pose = new THREE.Object3D();
        for (let i = 0; i < rocks.count; i++) {
            const front = i % 2;
            const a = (random() - 0.5) * 2;
            const k = front ? end + 0.03 - a * a * 0.05 + random() * 0.03 : from + 0.15 + random() * (end - from - 0.15);
            const x = (k - 0.5) * L;
            const z = front ? a * W * 0.27 : (i % 4 > 1 ? 1 : -1) * W * (0.33 + random() * 0.02);
            pose.position.set(x, ground(x, z) + 0.05 + random() * 0.1, z);
            pose.scale.setScalar(0.6 + random() * 1.5);
            pose.rotation.set(random() * 6, random() * 6, 0);
            pose.updateMatrix();
            rocks.setMatrixAt(i, pose.matrix);
        }
        part(all, 'moraine', rocks, [(end - 0.5) * L + 0.4, 1.5, 1.8], [(end - 0.5) * L + 0.3, ground((end - 0.5) * L, 0) + 0.2, 0.8]);
        const stream = new THREE.CatmullRomCurve3(Array.from({ length: 9 }, (_, i) => { const x = (end + 0.01 + (i / 8) * (1 - end - 0.01) - 0.5) * L; return V(x, ground(x, 0) + 0.05, Math.sin(i * 1.3) * 0.22); }));
        part(all, 'river', new THREE.Mesh(new THREE.TubeGeometry(stream, 60, 0.05 + Math.max(0, params.warming) * 0.018, 10), glossy(0x3f9fe8)), [4.6, 0.2, -1.4], [4, -1.5, 0]);
        const flags = Array.from({ length: 5 }, (_, i) => { const flag = new THREE.Mesh(new THREE.SphereGeometry(0.08, 18, 14), glossy(0xff5f6b)); flag.userData.k = from + 0.06 + (i / 5) * (end - from - 0.08); all.add(flag); return flag; });
        flow = (dt) => flags.forEach((flag) => { flag.userData.k += dt * 0.022; if (flag.userData.k > end - 0.03) flag.userData.k = from + 0.06; const x = (flag.userData.k - 0.5) * L; flag.position.set(x, ground(x, 0) + 0.02 + 0.62 * Math.sqrt(Math.max(0, 1 - (flag.userData.k / end) ** 5)) + 0.06, 0); });
        all.userData.step = (dt) => flow(dt);
        readout('line', `${format(3600 + params.warming * 150, 0)} m`);
        readout('length', `${format(((end - from) / (0.72 - from)) * 100, 0)}%`);
        readout('state', labels.states[params.warming < 0 ? 'grow' : params.warming === 0 ? 'still' : 'shrink']);
        return all;
    };
    const lab = gallery({ glacier }, { only: true, light: 2.9, camera: { distance: 15, theta: 0.5, phi: 1.1, fit: 1.4 } });
    const tell = () => info(labels.title, labels.notes[params.warming < 0 ? 'grow' : params.warming === 0 ? 'still' : 'shrink']);
    tell();
    return { ...lab, change(id) { lab.change(id); tell(); } };
};
