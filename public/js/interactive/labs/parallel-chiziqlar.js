/** Parallel to'g'ri chiziqlar va kesuvchi. */
export default ({ THREE, V, gallery, tube, glossy, sprite, params, labels, readout }) => {
    return gallery({
        main: () => {
            const group = new THREE.Group();
            const [a, t] = [params.angle, params.tilt].map((d) => (d * Math.PI) / 180);
            const along = V(Math.cos(a), Math.sin(a), 0);
            const colors = [0xffd15c, 0x5fd3ff];
            /* Burchak sektorlari: kesishish nuqtasi atrofida to'rttadan. */
            [[1.5, 0], [-1.5, t]].forEach(([y, lean], n) => {
                const base = V(Math.cos(lean), Math.sin(lean), 0);
                const x = y / Math.tan(a);
                const spot = V(x, y, 0);
                group.add(tube(spot.clone().addScaledVector(base, -5 - x), spot.clone().addScaledVector(base, 5 - x), 0.07, glossy(0x6c8bff)));
                const open = a - lean;
                [[lean, open], [a, Math.PI - open], [lean + Math.PI, open], [a + Math.PI, Math.PI - open]].forEach(([from, size], i) => {
                    const shape = new THREE.Shape();
                    shape.moveTo(0, 0);
                shape.lineTo(Math.cos(from) * 0.85, Math.sin(from) * 0.85);
                    shape.absarc(0, 0, 0.85, from, from + size, false);
                    const wedge = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 0.14, bevelEnabled: false, curveSegments: 24 }), glossy(colors[i % 2], { transparent: true, opacity: 0.85 }));
                    wedge.position.copy(spot).add(V(0, 0, -0.07));
                    const label = sprite(String(i + 1 + n * 4), { size: 0.42 });
                    label.position.copy(spot).add(V(Math.cos(from + size / 2) * 1.2, Math.sin(from + size / 2) * 1.2, 0.2));
                    group.add(wedge, label);
                });
            });
            group.add(tube(along.clone().multiplyScalar(-4.4), along.clone().multiplyScalar(4.4), 0.07, glossy(0xff6b6b)));
            readout('first', `${params.angle}°`);
            readout('second', `${params.angle - params.tilt}°`);
            readout('sum', `${180 - params.angle + params.angle - params.tilt}°`);
            readout('state', params.tilt ? labels.no : labels.yes);
            return group;
        },
    }, { only: true, camera: { distance: 11, theta: 0.25, phi: 1.4 } });
};
