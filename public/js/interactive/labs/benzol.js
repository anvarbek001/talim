/** Benzol halqasi: Kekule formulasi va umumlashgan pi-bulut, hosilalari bilan. */
export default (tools) => {
    const { THREE, compound, gallery, glossy, params, labels, readout } = tools;
    const ring = (r) => Array.from({ length: 6 }, (_, i) => { const a = (i * Math.PI) / 3 + Math.PI / 2; return [Math.cos(a) * r, Math.sin(a) * r, 0]; });
    const make = (branch) => () => {
        const list = [...ring(1.4).map((p) => ['C', ...p]), ...ring(2.35).slice(1).map((p) => ['H', ...p])];
        const cloud = params.view === 'cloud';
        const bonds = [...Array.from({ length: 6 }, (_, i) => [i, (i + 1) % 6, !cloud && i % 2 === 0 ? 2 : 1]), ...[1, 2, 3, 4, 5].map((i) => [i, i + 5])];
        branch(list, bonds);
        const group = new THREE.Group();
        const molecule = compound(list, bonds, { ball: 0.34, stick: 0.09 });
        group.add(molecule);
        if (cloud) {
            const rings = [-1, 1].map((side) => {
                const mesh = new THREE.Mesh(new THREE.TorusGeometry(1.4, 0.26, 24, 80), glossy(side > 0 ? 0x5aa9ff : 0xff9f55, { transparent: true, opacity: 0.45, depthWrite: false }));
                mesh.position.z = side * 0.55;
                mesh.scale.z = 0.8;
                group.add(mesh);
                return mesh;
            });
            const electrons = Array.from({ length: 6 }, () => { const dot = new THREE.Mesh(new THREE.SphereGeometry(0.08, 16, 12), glossy(0xfff1b8, { emissive: 0xffd15c, emissiveIntensity: 1 })); group.add(dot); return dot; });
            group.userData.step = (dt, clock) => electrons.forEach((dot, i) => { const a = clock * (i % 2 ? 1.6 : -1.6) + (i * Math.PI) / 3; dot.position.set(Math.cos(a) * 1.4, Math.sin(a) * 1.4, rings[i % 2].position.z); });
        }
        readout('bond', labels.bonds[params.view]);
        return group;
    };
    return gallery({
        benzene: make((list, bonds) => { list.push(['H', ...ring(2.35)[0]]); bonds.push([0, list.length - 1]); }),
        toluene: make((list, bonds) => {
            const n = list.length;
            list.push(['C', 0, 2.75, 0], ['H', 0.88, 3.15, 0], ['H', -0.44, 3.15, 0.8], ['H', -0.44, 3.15, -0.8]);
            bonds.push([0, n], [n, n + 1], [n, n + 2], [n, n + 3]);
        }),
        phenol: make((list, bonds) => { const n = list.length; list.push(['O', 0, 2.65, 0], ['H', 0.8, 3.05, 0]); bonds.push([0, n], [n, n + 1]); }),
        aniline: make((list, bonds) => { const n = list.length; list.push(['N', 0, 2.7, 0], ['H', 0.75, 3.15, 0.2], ['H', -0.75, 3.15, 0.2]); bonds.push([0, n], [n, n + 1], [n, n + 2]); }),
    }, { camera: { distance: 9.5, theta: 0.7, phi: 1.2 } });
};
