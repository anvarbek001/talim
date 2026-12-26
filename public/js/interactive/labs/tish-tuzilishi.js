/** Tish tuzilishi: emal, dentin, pulpa, ildiz; kariyes bosqichlari. */
export default ({ THREE, V, gallery, part, glossy, lathe, params, labels, readout, info }) => {
    const tooth = () => {
        const all = new THREE.Group();
        /* Kesim: aylanma jismlarning old yarmi ochiq. */
        const turn = (profile, paint) => { const mesh = lathe(profile, paint); mesh.geometry.dispose(); mesh.geometry = new THREE.LatheGeometry(profile.map(([x, y]) => new THREE.Vector2(x, y)), 64, Math.PI / 2, Math.PI); return mesh; };
        const crown = [[0.001, 1.75], [0.45, 1.98], [0.95, 1.9], [1.3, 1.45], [1.38, 0.8], [1.15, 0.1]];
        const inner = [[0.001, 1.35], [0.45, 1.55], [0.85, 1.45], [1.08, 1.1], [1.13, 0.7], [1.08, 0.08]];
        const root = [[1.08, 0.08], [0.98, -0.8], [0.72, -1.8], [0.38, -2.6], [0.1, -2.85]];
        const core = [[0.001, 0.75], [0.35, 0.95], [0.5, 0.7], [0.46, 0.1], [0.25, -0.6], [0.13, -1.8], [0.07, -2.85]];
        const face = (points, paint, z) => {
            const shape = new THREE.Shape([...points.map(([x, y]) => new THREE.Vector2(x, y)), ...[...points].reverse().map(([x, y]) => new THREE.Vector2(-x, y))]);
            const mesh = new THREE.Mesh(new THREE.ShapeGeometry(shape), paint);
            mesh.position.z = z;
            return mesh;
        };
        const paints = { enamel: glossy(0xfbfdff, { side: THREE.DoubleSide }), dentine: glossy(0xe9cf94, { side: THREE.DoubleSide, clearcoat: 0.2 }), pulp: glossy(0xd6525e, { side: THREE.DoubleSide }), cement: glossy(0xcdb487, { side: THREE.DoubleSide, clearcoat: 0.1 }) };
        const wrap = (...meshes) => { const group = new THREE.Group(); group.add(...meshes); group.rotation.y = 0; return group; };
        part(all, 'enamel', wrap(turn(crown, paints.enamel), face(crown, paints.enamel, 0)), [2.6, 2.2, 0], [1.2, 1.5, 0]);
        part(all, 'cement', wrap(turn(root.map(([x, y]) => [x * 1.05, y]), paints.cement), face(root.map(([x, y]) => [x * 1.05, y]), paints.cement, 0.004)), [2.7, -2.1, 0], [0.6, -2, 0]);
        part(all, 'dentine', wrap(face([...inner, ...root.map(([x, y]) => [x * 0.9, y])], paints.dentine, 0.012)), [-2.7, 1.3, 0], [-0.9, 0.9, 0.02]);
        part(all, 'pulp', wrap(face(core, paints.pulp, 0.024)), [-2.8, -0.2, 0], [-0.3, 0.2, 0.03]);
        const nerve = new THREE.Group();
        [[-0.09, 0xffd15c], [0, 0x3f7fe8], [0.09, 0xe0303f]].forEach(([x, color]) => nerve.add(new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3([V(x * 2.4, 0.6, 0.06), V(x * 1.6, -0.6, 0.06), V(x * 0.6, -2, 0.06), V(x, -3.4, 0.06)]), 40, 0.025, 8), glossy(color))));
        part(all, 'nerve', nerve, [-2.6, -3, 0], [-0.05, -3, 0.06]);
        const block = (color, top, bottom, gap) => { const shape = new THREE.Shape([[-2.4, top], [-gap(top), top], [-gap((top + bottom) / 2), (top + bottom) / 2], [-gap(bottom), bottom], [gap(bottom), bottom], [gap((top + bottom) / 2), (top + bottom) / 2], [gap(top), top], [2.4, top], [2.4, bottom - 0.02], [-2.4, bottom - 0.02]].map((p) => new THREE.Vector2(...p))); const mesh = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 1.2, bevelEnabled: false }), glossy(color)); mesh.position.z = -1.25; return mesh; };
        const wide = (y) => (y > -0.8 ? 1.14 : y > -2 ? 0.95 : 0.5);
        part(all, 'gum', block(0xe0707c, 0, -0.6, wide), [2.8, 0.1, 0], [1.7, -0.2, 0]);
        part(all, 'jaw', block(0xe6d6b3, -0.6, -3.1, (y) => wide(y) * 0.98), [2.9, -3.2, 0], [1.8, -2.6, 0]);
        const decay = params.decay;
        if (decay > 0) {
            const hole = new THREE.Mesh(new THREE.SphereGeometry([0, 0.24, 0.55, 0.95][decay], 32, 24), glossy(0x2b1b10, { clearcoat: 0 }));
            hole.scale.set(0.75, 1, 0.12);
            hole.position.set(0.45, 1.98 - [0, 0.05, 0.25, 0.5][decay], 0.03);
            all.add(hole);
        }
        readout('stage', labels.stages[decay][0]);
        readout('pain', labels.stages[decay][1]);
        return all;
    };
    const lab = gallery({ tooth }, { only: true, camera: { distance: 11, theta: 0.3, phi: 1.35 } });
    const tell = () => info(labels.stages[params.decay][0], labels.stages[params.decay][2]);
    tell();
    return { ...lab, change(id) { lab.change(id); if (id === 'decay') tell(); } };
};
