/** Radian: burchakning yoy o'lchovi. */
export default ({ THREE, V, gallery, tube, glossy, params, readout, format }) => {
    return gallery({
        main: () => {
            const group = new THREE.Group();
            const { r } = params;
            const a = (params.angle * Math.PI) / 180;
            const rim = new THREE.Mesh(new THREE.TorusGeometry(r, 0.03, 12, 120), glossy(0x7f8bb0));
            const shape = new THREE.Shape();
            shape.moveTo(0, 0);
        shape.lineTo(r, 0);
            shape.absarc(0, 0, r, 0, a, false);
            const slice = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 0.15, bevelEnabled: false, curveSegments: 90 }), glossy(0x4a6bd8, { transparent: true, opacity: 0.6 }));
            slice.position.z = -0.08;
            group.add(rim, slice, tube(V(0, 0, 0), V(r, 0, 0), 0.06, glossy(0xff6b6b)), tube(V(0, 0, 0), V(Math.cos(a) * r, Math.sin(a) * r, 0), 0.06, glossy(0xff6b6b)));
            for (let i = 0; i < a; i++) {
                const piece = new THREE.Mesh(new THREE.TorusGeometry(r, 0.11, 16, 40, Math.min(1, a - i) - 0.02), glossy(new THREE.Color().setHSL(i / 7, 0.75, 0.58)));
                piece.rotation.z = i + 0.01;
                group.add(piece);
            }
            const gcd = (p, q) => (q ? gcd(q, p % q) : p);
            const g = gcd(params.angle, 180);
            const [p, q] = [params.angle / g, 180 / g];
            readout('rad', format(a, 3));
            readout('pi', `${p === 1 ? '' : p}π${q === 1 ? '' : ` / ${q}`}`);
            readout('arc', format(r * a));
            readout('area', format((r * r * a) / 2));
            return group;
        },
    }, { only: true, camera: { distance: 9.5, theta: 0.3, phi: 1.3 } });
};
