/** Kelishiklar: "uy" so'zi va odamning uyga nisbatan harakati. */
export default function cases({ THREE, scene, view, studio, outdoors, solid, box, person, brick, stone, wood, metal, tube, V, sentence, params, labels, readout, info, onFrame, narrow, tree }) {
    studio({ light: 2.7, environment: 0.5, reach: 7 });
    outdoors({ ground: 0x34501f });
    Object.assign(view, { distance: 11.5, theta: 0.42, phi: 1.28, min: 5, max: 26, fit: 1.35 });
    view.target.set(0.4, 2.3, 0);
    const house = new THREE.Group();
    const plaster = stone(0xe9dcc4);
    const clay = new THREE.MeshPhysicalMaterial({ color: 0xa8402f, roughness: 0.6, clearcoat: 0.2, emissive: 0xff5533, emissiveIntensity: 0 });
    const glass = new THREE.MeshPhysicalMaterial({ color: 0x9cc7e8, roughness: 0.05, metalness: 0.3, clearcoat: 1, emissive: 0xffd98a, emissiveIntensity: 0.15 });
    const timber = wood('#7a4d2a');
    /* Uy old devorsiz ko'rinadigan ayvon bilan: ichkarida odam ko'rinib turadi. */
    house.add(box(3.4, 0.2, 2.8, stone(0x9a9488), [0, 0.1, 0]), box(3.2, 2, 0.14, plaster, [0, 1.2, -1.2]), box(0.14, 2, 2.4, plaster, [-1.53, 1.2, 0]), box(0.14, 2, 2.4, plaster, [1.53, 1.2, 0]), box(0.9, 2, 0.14, plaster, [-1.15, 1.2, 1.13]), box(0.9, 2, 0.14, plaster, [1.15, 1.2, 1.13]), box(1.5, 0.3, 0.14, plaster, [0, 2.05, 1.13]));
    house.add(box(0.5, 0.6, 0.05, glass, [-1.15, 1.35, 1.21]), box(0.5, 0.6, 0.05, glass, [1.15, 1.35, 1.21]), box(0.6, 0.06, 0.12, timber, [-1.15, 1.02, 1.22]), box(0.6, 0.06, 0.12, timber, [1.15, 1.02, 1.22]));
    const gable = new THREE.Shape();
    gable.moveTo(-1.95, 0); gable.lineTo(0, 1.15); gable.lineTo(1.95, 0); gable.closePath();
    const attic = new THREE.Mesh(new THREE.ExtrudeGeometry(gable, { depth: 2.5, bevelEnabled: false }), plaster);
    attic.position.set(0, 2.18, -1.25);
    house.add(attic);
    [-1, 1].forEach((side) => {
        const slope = new THREE.Group();
        slope.add(box(2.45, 0.08, 3, clay));
        for (let k = 0; k < 13; k++) { const ridge = tube(V(-1.2, 0.07, -1.44 + k * 0.24), V(1.2, 0.07, -1.44 + k * 0.24), 0.05, clay, 10); slope.add(ridge); }
        slope.position.set(side * 1.02, 2.82, 0);
        slope.rotation.z = -side * 0.532;
        house.add(slope);
    });
    house.add(box(0.36, 0.9, 0.36, brick('#a8583e', [1, 1]), [0.9, 3.35, -0.5]));
    house.position.set(1.7, 0, -0.6);
    const path = box(1.1, 0.03, 6, stone(0xb9ab90), [1.7, 0.015, 3.6]);
    scene.add(solid(house), solid(path), tree(4.6, -2, 3.6, 3), tree(-4.6, -2.6, 4, 5), tree(-2.8, -4.6, 3.4, 8));
    const man = person({ robe: 0x2f6fb0, legs: 0x3a3f55 });
    man.scale.multiplyScalar(0.85);
    scene.add(solid(man));
    const line = sentence({ y: narrow ? 5 : 4.75, size: 0.5, limit: narrow ? 6 : 13, fit: false });
    const spots = { out: V(1.7, 0, 4), near: V(-1.6, 0, 1.6), door: V(1.7, 0.2, 0.9), in: V(1.7, 0.2, -0.5) };
    /* [boshlanish, oxiri, gap] */
    const SCENES = { bosh: ['near', 'near', ['Uy', '', 'katta.']], qaratqich: ['near', 'near', ['Uy', 'ning', 'tomi', 'qizil.']], tushum: ['out', 'out', ['Uy', 'ni', "ko'rdim."]], jonalish: ['out', 'in', ['Uy', 'ga', 'kirdim.']], orin: ['in', 'in', ['Uy', 'da', "o'tirdim."]], chiqish: ['in', 'out', ['Uy', 'dan', 'chiqdim.']] };
    let clock = 0;
    const refresh = (id) => {
        const [, , words] = SCENES[params.case];
        const items = [{ id: 'noun', text: words[0], color: 0x3f63d8 }];
        if (words[1]) items.push({ id: `case${params.case}`, text: words[1], color: 0xc9455e, join: true });
        words.slice(2).forEach((text, i) => items.push({ id: `rest${i}${text}`, text, color: 0x4b5378 }));
        line.show(items);
        const [name, question, note] = labels.cases[params.case];
        readout('case', name);
        readout('suffix', words[1] ? `-${words[1]}` : labels.zero);
        readout('question', question);
        info(name, note);
        clay.emissiveIntensity = params.case === 'qaratqich' ? 0.55 : 0;
        clock = 0;
    };
    refresh();
    onFrame((dt) => {
        clock += dt;
        const [from, to] = SCENES[params.case].map((key) => spots[key]);
        const moving = from !== to;
        const k = moving ? Math.min(1, Math.max(0, ((clock % 5) - 0.5) / 3)) : 0;
        man.position.lerpVectors(from, to, k);
        if (moving) man.position.y = man.position.z < 1.1 ? 0.2 : 0;
        const walking = moving && k > 0 && k < 1;
        const face = moving ? Math.atan2(to.x - from.x, to.z - from.z) : params.case === 'tushum' ? Math.PI : params.case === 'orin' ? 0 : 1.1;
        man.rotation.y += (face - man.rotation.y) * Math.min(1, dt * 8);
        man.position.y += walking ? Math.abs(Math.sin(clock * 8)) * 0.05 : 0;
        man.rotation.z = walking ? Math.sin(clock * 8) * 0.04 : 0;
    });
    return { change: refresh };
}
