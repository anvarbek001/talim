/** Ko'pyoqning tekislik bilan kesimi: kesim ko'pburchagi qirralar bilan kesishish nuqtalaridan quriladi. */
export default ({ THREE, V, scene, view, studio, glossy, tube, metal, params, labels, readout, info, format, dispose, optionLabel }) => {
    const ring = (n, r, y, turn = 0) => Array.from({ length: n }, (_, i) => V(Math.cos((i * 2 * Math.PI) / n + turn) * r, y, Math.sin((i * 2 * Math.PI) / n + turn) * r));
    const prism = (n, r, h, turn) => ({ points: [...ring(n, r, -h, turn), ...ring(n, r, h, turn)], edges: Array.from({ length: n }, (_, i) => [[i, (i + 1) % n], [i + n, ((i + 1) % n) + n], [i, i + n]]).flat() });
    const pyramid = (n, r, h, turn) => ({ points: [...ring(n, r, -h * 0.4, turn), V(0, h * 0.6, 0)], edges: Array.from({ length: n }, (_, i) => [[i, (i + 1) % n], [i, n]]).flat() });
    const SOLIDS = { cube: prism(4, 2 * Math.SQRT2, 2, Math.PI / 4), tetrahedron: pyramid(3, 2.4, 2.4 * Math.SQRT2, 0), pyramid: pyramid(4, 2.7, 4, Math.PI / 4), prism: prism(6, 2, 1.8, 0) };
    studio({ light: 2.3 });
    Object.assign(view, { distance: 11, theta: 0.6, phi: 1.15, min: 4, max: 26 });
    const cut = new THREE.Plane();
    let model = null;
    const build = () => {
        if (model) dispose(model);
        const { points, edges } = SOLIDS[params.solid];
        model = new THREE.Group();
        edges.forEach(([a, b]) => model.add(tube(points[a], points[b], 0.04, metal(0xdfe6ff, { metalness: 0.3 }), 10)));
        const [turn, tilt] = [params.turn, params.tilt].map((value) => (value * Math.PI) / 180);
        cut.normal.set(Math.sin(tilt) * Math.cos(turn), Math.cos(tilt), Math.sin(tilt) * Math.sin(turn));
        cut.constant = -params.shift;
        /* Tekislikning ostidagi bo'lak to'liqroq, ustidagisi shaffof ko'rinadi. */
        const hull = new THREE.BufferGeometry();
        const middle = points.reduce((sum, p) => sum.add(p), V()).divideScalar(points.length);
        const triangles = [];
        for (let i = 0; i < points.length; i++) for (let j = i + 1; j < points.length; j++) for (let k = j + 1; k < points.length; k++) {
            const n = points[j].clone().sub(points[i]).cross(points[k].clone().sub(points[i]));
            if (n.length() < 1e-6) continue;
            if (n.dot(points[i].clone().sub(middle)) < 0) n.negate();
            if (points.every((p) => n.dot(p.clone().sub(points[i])) < 1e-6)) triangles.push(points[i], points[j], points[k]);
        }
        hull.setFromPoints(triangles);
        hull.computeVertexNormals();
        [[cut.clone().negate(), 0.42], [cut.clone(), 0.08]].forEach(([plane, opacity]) => model.add(new THREE.Mesh(hull, glossy(0x5aa9ff, { transparent: true, opacity, side: THREE.DoubleSide, depthWrite: false, clippingPlanes: [plane] }))));
        const found = [];
        const keep = (p) => { if (!found.some((q) => q.distanceTo(p) < 1e-3)) found.push(p); };
        edges.forEach(([a, b]) => {
            const [da, db] = [cut.distanceToPoint(points[a]), cut.distanceToPoint(points[b])];
            if (Math.abs(da) < 1e-6) keep(points[a].clone());
            if (Math.abs(db) < 1e-6) keep(points[b].clone());
            if (da * db < -1e-9) keep(points[a].clone().lerp(points[b], da / (da - db)));
        });
        let area = 0;
        if (found.length > 2) {
            const heart = found.reduce((sum, p) => sum.add(p), V()).divideScalar(found.length);
            const u = found[0].clone().sub(heart).normalize();
            const w = cut.normal.clone().cross(u);
            const turnOf = (p) => { const d = p.clone().sub(heart); return Math.atan2(d.dot(w), d.dot(u)); };
            found.sort((a, b) => turnOf(a) - turnOf(b));
            const face = new THREE.BufferGeometry().setFromPoints(found);
            face.setIndex(found.slice(2).flatMap((_, i) => [0, i + 1, i + 2]));
            face.computeVertexNormals();
            model.add(new THREE.Mesh(face, new THREE.MeshStandardMaterial({ color: 0xffd15c, emissive: 0xffb020, emissiveIntensity: 0.35, side: THREE.DoubleSide })));
            found.forEach((p, i) => {
                const next = found[(i + 1) % found.length];
                model.add(tube(p, next, 0.055, glossy(0xff5f6b), 10));
                const dot = new THREE.Mesh(new THREE.SphereGeometry(0.11, 20, 14), glossy(0xffffff));
                dot.position.copy(p);
                model.add(dot);
                area += p.clone().sub(heart).cross(next.clone().sub(heart)).length() / 2;
            });
        }
        scene.add(model);
        const sides = found.length > 2 ? found.length : 0;
        readout('shape', labels.shapes[sides] ?? labels.shapes[0]);
        readout('sides', String(sides));
        readout('area', format(area, 2));
        info(optionLabel('solid'), labels.notes[params.solid]);
    };
    build();
    return { change: build };
};
