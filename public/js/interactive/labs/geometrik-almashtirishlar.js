/** Simmetriya, burish, ko'chirish, gomotetiya. */
export default ({ THREE, V, gallery, tube, ball, glossy, params, labels, readout, format }) => {
    return gallery({
        main: () => {
            const group = new THREE.Group();
            const { kind, amount } = params;
            const k = amount / 100;
            const letter = () => new THREE.Shape([[0, 0], [0, 2.4], [1.5, 2.4], [1.5, 1.9], [0.5, 1.9], [0.5, 1.4], [1.2, 1.4], [1.2, 0.95], [0.5, 0.95], [0.5, 0]].map((p) => new THREE.Vector2(...p)));
            const figure = (color, options) => { const mesh = new THREE.Mesh(new THREE.ExtrudeGeometry(letter(), { depth: 0.35, bevelEnabled: true, bevelSize: 0.04, bevelThickness: 0.04 }).translate(0.8, -0.2, -0.17), glossy(color, options)); return mesh; };
            group.add(figure(0x4a6bd8, { transparent: true, opacity: 0.6 }));
            const moved = new THREE.Group();
            moved.add(figure(0xffc04d));
            group.add(moved);
            const pose = (s) => {
                if (kind === 'shift') moved.position.set(-4 * s, -1.4 * s, 0);
                if (kind === 'turn') moved.rotation.z = s * Math.PI * 2;
                if (kind === 'axis') moved.rotation.y = s * Math.PI;
                if (kind === 'point') moved.rotation.z = s * Math.PI;
                if (kind === 'scale') moved.scale.setScalar(0.4 + s * 1.4);
            };
            pose(k);
            if (kind === 'axis') group.add(tube(V(0, -3.2, 0), V(0, 3.4, 0), 0.035, glossy(0xff6b6b)));
            else if (kind !== 'shift') group.add(ball(0.13, 0xff6b6b));
            const ratio = 0.4 + k * 1.4;
            readout('rule', { shift: `a = (${format(-4 * k, 1)}; ${format(-1.4 * k, 1)})`, turn: `${format(k * 360, 0)}°`, axis: '(x; y) → (−x; y)', point: '(x; y) → (−x; −y)', scale: `k = ${format(ratio)}` }[kind]);
            readout('same', kind === 'scale' ? labels.no : labels.yes);
            readout('facing', kind === 'axis' ? labels.flip : labels.keep);
            return group;
        },
    }, { only: true, camera: { distance: 11, theta: 0.25, phi: 1.35 } });
};
