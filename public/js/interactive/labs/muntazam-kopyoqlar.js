/** Muntazam ko'pyoqlar (Platon jismlari): yoqlari ochilib, uchlari, qirralari va yoqlari sanaladi. */
export default ({ THREE, V, gallery, glossy, params, metal, tube, format, readout }) => {
    const f = (1 + Math.sqrt(5)) / 2;
    const COLORS = [0x5aa9ff, 0xffd15c, 0x5fd38d, 0xff8a7a, 0xb79cff, 0x7fe3ff];
    const signs = (list) => list.flatMap(([x, y, z]) => [1, -1].flatMap((a) => (x ? [a] : a > 0 ? [1] : []).flatMap((i) => [1, -1].flatMap((b) => (y ? [b] : b > 0 ? [1] : []).flatMap((j) => (z ? [1, -1] : [1]).map((k) => V(x * i, y * j, z * k)))))));
    const POINTS = {
        tetrahedron: [V(1, 1, 1), V(-1, -1, 1), V(-1, 1, -1), V(1, -1, -1)],
        cube: signs([[1, 1, 1]]),
        octahedron: signs([[1, 0, 0], [0, 1, 0], [0, 0, 1]]),
        dodecahedron: signs([[1, 1, 1], [0, 1 / f, f], [1 / f, f, 0], [f, 0, 1 / f]]),
        icosahedron: signs([[0, 1, f], [1, f, 0], [f, 0, 1]]),
    };
    /** Qavariq jismning yoqlari: hamma uchlar bir tomonida yotadigan tekisliklar. */
    const facesOf = (points) => {
        const faces = new Map();
        for (let i = 0; i < points.length; i++) for (let j = i + 1; j < points.length; j++) for (let k = j + 1; k < points.length; k++) {
            const normal = points[j].clone().sub(points[i]).cross(points[k].clone().sub(points[i])).normalize();
            if (normal.dot(points[i]) < 0) normal.negate();
            const level = normal.dot(points[i]);
            if (points.some((p) => normal.dot(p) > level + 1e-4)) continue;
            const key = normal.toArray().map((n) => Math.round(n * 100) + 0).join();
            if (faces.has(key)) continue;
            const ring = points.filter((p) => Math.abs(normal.dot(p) - level) < 1e-4);
            const middle = ring.reduce((sum, p) => sum.add(p), V()).divideScalar(ring.length);
            const [u, w] = [ring[0].clone().sub(middle).normalize(), V()];
            w.crossVectors(normal, u);
            faces.set(key, { normal, ring: ring.sort((a, b) => Math.atan2(a.clone().sub(middle).dot(w), a.clone().sub(middle).dot(u)) - Math.atan2(b.clone().sub(middle).dot(w), b.clone().sub(middle).dot(u))) });
        }
        return [...faces.values()];
    };
    const make = (id) => () => {
        const points = POINTS[id].map((p) => p.clone().normalize().multiplyScalar(2.3));
        const faces = facesOf(points);
        const group = new THREE.Group();
        const plates = faces.map(({ normal, ring }, n) => {
            const geometry = new THREE.BufferGeometry().setFromPoints(ring);
            geometry.setIndex(ring.slice(2).flatMap((_, i) => [0, i + 1, i + 2]));
            geometry.computeVertexNormals();
            const plate = new THREE.Group();
            plate.add(new THREE.Mesh(geometry, glossy(COLORS[n % COLORS.length], { side: THREE.DoubleSide })));
            ring.forEach((p, i) => plate.add(tube(p, ring[(i + 1) % ring.length], 0.035, metal(0xf4f6ff, { metalness: 0.2 }), 8)));
            group.add(plate);
            return { plate, normal };
        });
        const edges = faces.reduce((sum, { ring }) => sum + ring.length, 0) / 2;
        readout('vertices', String(points.length));
        readout('edges', String(edges));
        readout('faces', String(faces.length));
        readout('euler', `${points.length} − ${edges} + ${faces.length} = ${format(points.length - edges + faces.length)}`);
        let open = params.open / 100;
        group.userData.step = (dt) => { open += (params.open / 100 - open) * Math.min(1, dt * 5); plates.forEach(({ plate, normal }) => plate.position.copy(normal).multiplyScalar(open * 1.6)); };
        group.userData.step(0);
        return group;
    };
    const lab = gallery(Object.fromEntries(Object.keys(POINTS).map((id) => [id, make(id)])), { camera: { distance: 9.5 } });
    return { change(id) { if (id === 'model') lab.change(id); } };
};
