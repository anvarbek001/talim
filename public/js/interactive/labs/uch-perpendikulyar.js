/** Uch perpendikulyar teoremasi: perpendikulyar, og'ma va uning proyeksiyasi. */
export default ({ THREE, V, scene, view, studio, glossy, tube, sprite, params, labels, readout, info, format, dispose }) => {
    studio({ light: 2.3 });
    Object.assign(view, { distance: 11, theta: 0.7, phi: 1.1, min: 4, max: 26 });
    view.target.set(0, 0.8, 0);
    const floor = new THREE.Mesh(new THREE.PlaneGeometry(8, 7).rotateX(-Math.PI / 2), glossy(0x3f63d8, { transparent: true, opacity: 0.35, side: THREE.DoubleSide, depthWrite: false }));
    scene.add(floor);
    let model = null;
    const refresh = () => {
        if (model) dispose(model);
        model = new THREE.Group();
        const [H, d, angle] = [params.height, params.distance, (params.turn * Math.PI) / 180];
        /* a to'g'ri chiziq B nuqtadan o'tadi; turn = 0 bo'lsa, proyeksiyaga perpendikulyar. */
        const [A, O, B] = [V(-d / 2, H, 0), V(-d / 2, 0, 0), V(d / 2, 0, 0)];
        const way = V(Math.sin(angle), 0, Math.cos(angle));
        const line = (a, b, color, r = 0.045) => model.add(tube(a, b, r, glossy(color, { emissive: color, emissiveIntensity: 0.25 })));
        line(A, O, 0x5fd38d);
        line(O, B, 0xffd15c);
        line(A, B, 0xff5f6b);
        line(B.clone().addScaledVector(way, -3), B.clone().addScaledVector(way, 3), 0x7fe3ff);
        [['A', A, V(0, 0.35, 0)], ['O', O, V(-0.3, -0.25, 0)], ['B', B, V(0.35, -0.25, 0)], ['a', B.clone().addScaledVector(way, 3), V(0, 0.35, 0)]].forEach(([text, at, shift]) => { const mark = sprite(text, { size: 0.5 }); mark.position.copy(at).add(shift); model.add(mark); });
        const corner = (at, p, q) => {
            const [u, w] = [p.clone().sub(at).normalize().multiplyScalar(0.35), q.clone().sub(at).normalize().multiplyScalar(0.35)];
            model.add(new THREE.Line(new THREE.BufferGeometry().setFromPoints([at.clone().add(u), at.clone().add(u).add(w), at.clone().add(w)]), new THREE.LineBasicMaterial({ color: 0xffffff })));
        };
        corner(O, A, B);
        const right = params.turn === 0;
        if (right) { corner(B, O, B.clone().add(way)); corner(B, A, B.clone().sub(way)); }
        scene.add(model);
        const toDegrees = (a, b) => (Math.acos(Math.min(1, Math.abs(a.clone().normalize().dot(b)))) * 180) / Math.PI;
        readout('slant', format(Math.hypot(H, d), 2));
        readout('projection', format(d, 2));
        readout('flat', `${format(toDegrees(O.clone().sub(B), way), 1)}°`);
        readout('steep', `${format(toDegrees(A.clone().sub(B), way), 1)}°`);
        info(labels.title, labels.notes[right ? 'right' : 'other']);
    };
    refresh();
    return { change: refresh };
};
