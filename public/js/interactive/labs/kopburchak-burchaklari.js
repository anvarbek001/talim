/** Ko'pburchak burchaklari yig'indisi. */
export default ({ THREE, V, gallery, tube, glossy, params, readout, format }) => {
    return gallery({
        main: () => {
            const group = new THREE.Group();
            const { n } = params;
            const spot = (i, r = 3) => V(Math.cos(Math.PI / 2 + (i * 2 * Math.PI) / n) * r, Math.sin(Math.PI / 2 + (i * 2 * Math.PI) / n) * r, 0);
            for (let i = 1; i < n - 1; i++) {
                const [a, b, c] = [spot(0), spot(i), spot(i + 1)];
                const middle = a.clone().add(b).add(c).divideScalar(3);
                const shape = new THREE.Shape([a, b, c].map((p) => { const q = p.clone().lerp(middle, 0.03); return new THREE.Vector2(q.x, q.y); }));
                const slab = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 0.35, bevelEnabled: true, bevelSize: 0.02, bevelThickness: 0.02 }), glossy(new THREE.Color().setHSL((i * 0.13 + 0.55) % 1, 0.6, 0.55)));
                slab.position.z = -0.17;
                slab.userData.phase = i;
                group.add(slab);
            }
            if (params.outer) for (let i = 0; i < n; i++) {
                const [p, q] = [spot(i - 1), spot(i)];
                const way = q.clone().sub(p).normalize();
                group.add(tube(q, q.clone().addScaledVector(way, 1), 0.03, glossy(0xe6ebff)));
                const start = Math.atan2(way.y, way.x);
                const shape = new THREE.Shape();
                shape.moveTo(0, 0);
            shape.lineTo(Math.cos(start) * 0.7, Math.sin(start) * 0.7);
                shape.absarc(0, 0, 0.7, start, start + (2 * Math.PI) / n, false);
                const wedge = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 0.12, bevelEnabled: false }), glossy(0xff6b6b));
                wedge.position.copy(q);
                group.add(wedge);
            }
            group.userData.step = (dt, time) => group.children.forEach((slab) => { if (slab.userData.phase) slab.position.z = -0.17 + Math.max(0, Math.sin(time * 1.2 - slab.userData.phase * 0.5)) * 0.35; });
            readout('parts', String(n - 2));
            readout('inner', `180° · ${n - 2} = ${180 * (n - 2)}°`);
            readout('one', `${format((180 * (n - 2)) / n, 1)}°`);
            readout('outerSum', '360°');
            return group;
        },
    }, { only: true, camera: { distance: 11, theta: 0.35, phi: 1.3 } });
};
