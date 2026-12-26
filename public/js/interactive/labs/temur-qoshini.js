/** Amir Temur qo'shini tuzilishi. */
export default ({ THREE, gallery, part, person, banner, beast, outdoors }) => {
    outdoors({ ground: 0x8a9a5a });
    /* Jangchilar soni ko'p: bitta odamning qismlari InstancedMesh bilan takrorlanadi. */
    const ranks = (columns, rows, robe, gap = 0.42) => {
        const group = new THREE.Group();
        const model = person({ robe, hat: 0xb8bcc6, height: 0.7 });
        model.updateMatrixWorld(true);
        const matrix = new THREE.Matrix4();
        model.traverse((object) => {
            if (!object.isMesh) return;
            const mesh = new THREE.InstancedMesh(object.geometry, object.material, columns * rows);
            for (let i = 0; i < columns * rows; i++) mesh.setMatrixAt(i, matrix.makeTranslation(((i % columns) - (columns - 1) / 2) * gap, 0, (Math.floor(i / columns) - (rows - 1) / 2) * gap).multiply(object.matrixWorld));
            mesh.frustumCulled = false;
            group.add(mesh);
        });
        return group;
    };
    const place = (mesh, x, z) => { mesh.position.set(x, 0, z); return mesh; };
    const flag = (color, x, z, height = 0.75) => { const mesh = banner(color); mesh.scale.setScalar(height); return place(mesh, x, z); };
    const waving = (group, flags) => { group.userData.step = (dt, time) => flags.forEach((f) => f.userData.walk(time * 8)); return group; };
    return gallery({
        seven: () => {
            const group = new THREE.Group();
            const flags = [];
            [['hirovul', 0, 2.9, 6, 0xc9455e], ['barongor', 3.3, 0.9, 6, 0x2f9e6b], ['juvongor', -3.3, 0.9, 6, 0xd9822b], ['qanbul', 5.6, -0.2, 3, 0x1f8fa3], ['qol', 0, 0, 8, 0x2f4d8f], ['zaxira', 0, -2.8, 6, 0x7a6a9a]].forEach(([id, x, z, columns, robe]) => {
                part(group, id, place(ranks(columns, 4, robe), x, z), [x, 1.9, z], [x, 0.7, z]);
                const cloth = flag(robe, x, z);
                flags.push(cloth);
                group.add(cloth);
            });
            group.add(place(ranks(3, 4, 0x1f8fa3), -5.6, -0.2));
            return waving(group, flags);
        },
        ten: () => {
            const group = new THREE.Group();
            const leader = beast({ rider: 0xc9455e });
            leader.rotation.y = -Math.PI / 2;
            leader.scale.setScalar(0.8);
            const cloth = flag(0xc9455e, 0.7, 1.6);
            group.add(place(ranks(9, 1, 0x2f4d8f, 0.7), 0, 0), cloth);
            part(group, 'boshi', place(leader, 0, 1.6), [0, 2.6, 1.6], [0, 1.8, 1.6]);
            return waving(group, [cloth]);
        },
        hundred: () => {
            const group = new THREE.Group();
            const cloth = flag(0xc9455e, 0, 2.9, 1);
            group.add(ranks(10, 10, 0x2f4d8f, 0.55));
            part(group, 'boshi', cloth, [0, 2.8, 2.9]);
            return waving(group, [cloth]);
        },
    }, { camera: { distance: 11, theta: 0.35, phi: 0.95 } });
};
