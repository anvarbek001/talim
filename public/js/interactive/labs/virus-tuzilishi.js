/** Viruslar: koronavirus, bakteriofag, adenovirus va tamaki mozaikasi virusi modellari. */
export default ({ THREE, V, gallery, part, glossy, tube, metal }) => {
    const even = (count) => Array.from({ length: count }, (_, i) => { const y = 1 - (2 * (i + 0.5)) / count; const a = i * 2.39996; const r = Math.sqrt(1 - y * y); return V(Math.cos(a) * r, y, Math.sin(a) * r); });
    const coil = (radius, turns, tall, thick, paint, start = 0) => new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(Array.from({ length: turns * 14 + 1 }, (_, i) => { const a = (i / 14) * 6.283 + start; return V(Math.cos(a) * radius, (i / (turns * 14) - 0.5) * tall, Math.sin(a) * radius); })), turns * 26, thick, 10), paint);
    const corona = () => {
        const all = new THREE.Group();
        /* Qobiqning chorak qismi ochiq: ichidagi RNK ko'rinadi. */
        part(all, 'envelope', new THREE.Mesh(new THREE.SphereGeometry(1.7, 80, 60, 0, Math.PI * 1.5), glossy(0x8f9ccf, { side: THREE.DoubleSide })), [-2.9, -1.3, 0], [-1.4, -0.8, 0]);
        const spikes = new THREE.Group();
        const paint = glossy(0xe0435a);
        even(70).forEach((way) => {
            /* SphereGeometry'da burchak −x o'qdan +z ga qarab o'sadi: ochiq chorakda tikan bo'lmaydi. */
            if ((Math.atan2(way.z, -way.x) + 2 * Math.PI) % (2 * Math.PI) > Math.PI * 1.5) return;
            const spike = new THREE.Group();
            spike.add(tube(V(0, 0, 0), V(0, 0.42, 0), 0.045, paint, 8), ...[0, 1, 2].map((n) => { const head = new THREE.Mesh(new THREE.SphereGeometry(0.11, 14, 10), paint); head.position.set(Math.cos(n * 2.09) * 0.08, 0.48, Math.sin(n * 2.09) * 0.08); return head; }));
            spike.position.copy(way).multiplyScalar(1.68);
            spike.quaternion.setFromUnitVectors(V(0, 1, 0), way);
            spikes.add(spike);
        });
        part(all, 'spike', spikes, [2.4, 2.1, 0], [1.2, 1.5, 0]);
        part(all, 'genome', coil(0.75, 7, 1.7, 0.09, glossy(0xffd15c)), [3, -0.6, 1.4], [0.6, -0.2, 0.6]);
        return all;
    };
    const phage = () => {
        const all = new THREE.Group();
        const head = new THREE.Mesh(new THREE.IcosahedronGeometry(1.1, 0), glossy(0x7a5cff, { transparent: true, opacity: 0.55, flatShading: true, depthWrite: false }));
        head.scale.y = 1.2;
        head.position.y = 1.6;
        part(all, 'capsid', head, [2.6, 2.3, 0], [0.9, 1.9, 0]);
        const dna = coil(0.45, 6, 1.4, 0.06, glossy(0xffd15c));
        dna.position.y = 1.6;
        part(all, 'genome', dna, [-2.6, 1.9, 0], [-0.4, 1.7, 0]);
        const tail = new THREE.Group();
        for (let i = 0; i < 11; i++) { const ring = new THREE.Mesh(new THREE.TorusGeometry(0.2, 0.085, 12, 28).rotateX(Math.PI / 2), glossy(0x5aa9ff)); ring.position.y = 0.2 - i * 0.15; tail.add(ring); }
        const plate = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.42, 0.13, 6), glossy(0x3f63d8));
        plate.position.y = -1.5;
        tail.add(plate);
        part(all, 'tail', tail, [2.4, -0.4, 0], [0.3, -0.5, 0]);
        const legs = new THREE.Group();
        for (let i = 0; i < 6; i++) { const a = (i * Math.PI) / 3; const at = (r, y) => V(Math.cos(a) * r, y, Math.sin(a) * r); legs.add(tube(at(0.35, -1.5), at(1.35, -0.5), 0.035, metal(0xdfe6ff), 8), tube(at(1.35, -0.5), at(1.9, -2.3), 0.035, metal(0xdfe6ff), 8)); }
        part(all, 'fibres', legs, [-2.7, -0.9, 0], [-1.45, -0.8, 0]);
        const cell = new THREE.Mesh(new THREE.CylinderGeometry(3.2, 3.2, 0.3, 64), glossy(0x5fae7d));
        part(all, 'host', cell);
        cell.position.y = -2.5;
        /* Faol DNK bakteriya ichiga o'tadi. */
        all.userData.step = (dt, clock) => { const k = Math.max(0, Math.sin(clock * 0.6)); dna.position.y = 1.6 - k * 0.4; dna.scale.set(1 - k * 0.5, 1 - k * 0.25, 1 - k * 0.5); tail.scale.y = 1 - k * 0.12; };
        return all;
    };
    const adeno = () => {
        const all = new THREE.Group();
        const shape = new THREE.IcosahedronGeometry(1.8, 0);
        part(all, 'capsid', new THREE.Mesh(shape, glossy(0x3fb8a5, { transparent: true, opacity: 0.4, flatShading: true, depthWrite: false })));
        /* Kapsomerlar: har bir yoq uchburchak to'r bo'lib taqsimlangan. */
        const spots = shape.attributes.position;
        const balls = [];
        const corners = [];
        const keep = (list, p) => { if (!list.some((q) => q.distanceTo(p) < 0.05)) list.push(p); };
        for (let i = 0; i < spots.count; i += 3) {
            const [a, b, c] = [0, 1, 2].map((n) => V().fromBufferAttribute(spots, i + n));
            [a, b, c].forEach((p) => keep(corners, p));
            for (let u = 0; u <= 5; u++) for (let v = 0; v <= 5 - u; v++) keep(balls, a.clone().multiplyScalar(u / 5).addScaledVector(b, v / 5).addScaledVector(c, (5 - u - v) / 5));
        }
        const pose = new THREE.Matrix4();
        const coat = new THREE.InstancedMesh(new THREE.SphereGeometry(0.17, 16, 12), glossy(0x3fb8a5), balls.length);
        balls.forEach((p, i) => coat.setMatrixAt(i, pose.makeTranslation(p)));
        part(all, 'capsid', coat, [-2.8, 1.7, 0], [-1.3, 0.9, 0]);
        const fibres = new THREE.Group();
        corners.forEach((p) => { const tip = p.clone().multiplyScalar(1.5); const knob = new THREE.Mesh(new THREE.SphereGeometry(0.13, 18, 14), glossy(0xffb13d)); knob.position.copy(tip); fibres.add(tube(p, tip, 0.035, metal(0xffd9a0), 8), knob); });
        part(all, 'fibres', fibres, [2.9, 2, 0], corners[1].clone().multiplyScalar(1.5).toArray());
        return all;
    };
    const mosaic = () => {
        const all = new THREE.Group();
        const count = 620;
        const coat = new THREE.InstancedMesh(new THREE.SphereGeometry(0.2, 14, 10), glossy(0xd98a3d), count);
        const pose = new THREE.Object3D();
        for (let i = 0; i < count; i++) { const a = (i / 16.33) * 6.283; pose.position.set(Math.cos(a) * 0.75, -2.7 + i * 0.0072, Math.sin(a) * 0.75); pose.scale.set(1.35, 0.72, 0.8); pose.rotation.y = -a; pose.updateMatrix(); coat.setMatrixAt(i, pose.matrix); }
        part(all, 'capsid', coat, [2.6, -0.5, 0], [0.9, -0.5, 0]);
        const rna = coil(0.42, 14, 5.6, 0.05, glossy(0x5aa9ff));
        rna.position.y = 0.3;
        part(all, 'genome', rna, [-2.4, 2.4, 0], [-0.4, 2.4, 0]);
        all.rotation.z = 0.35;
        return all;
    };
    return gallery({ corona, phage, adeno, mosaic }, { camera: { distance: 10.5, theta: 0.35, phi: 1.3 } });
};
