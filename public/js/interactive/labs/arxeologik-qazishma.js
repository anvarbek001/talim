/** Arxeologik qazishma: chuqurlashgan sari madaniy qatlamlar qadimiylashadi. */
export default function excavation({ THREE, scene, view, studio, solid, outdoors, bake, box, lathe, tube, person, stone, metal, wood, glossy, sprite, V, params, labels, readout, format, info, set, onFrame, narrow, dice }) {
    studio({ light: 2.8, environment: 0.5, reach: 6 });
    outdoors({ ground: 0x86704a }).position.y = -3.1;
    Object.assign(view, { distance: 9.5, theta: 0.42, phi: 1.12, min: 3.5, max: 24 });
    view.target.set(0, -0.8, 0);
    /* Qatlam chegaralari, metr; sahnada 1 m = 0.5 birlik. */
    const LAYERS = [['modern', 0, 0.5, 0x6d5738], ['temurid', 0.5, 1.8, 0xa07a49], ['early', 1.8, 3, 0x7d5a3a], ['antique', 3, 4.4, 0xb3905c], ['bronze', 4.4, 6, 0x5a4634]];
    const K = 0.5;
    const random = dice(17);
    const blocks = LAYERS.map(([id, top, bottom, color]) => {
        const [h, y] = [(bottom - top) * K, (-(top + bottom) / 2) * K];
        const soil = stone(color, { roughness: 1, bumpMap: bake('sand', 1, 1024), bumpScale: 9 });
        const wall = new THREE.Group();
        wall.add(box(7, h, 1.6, soil, [0, y, -2]), box(1.6, h, 2.6, soil, [-2.7, y, 0.1]), box(1.6, h, 2.6, soil, [2.7, y, 0.1]));
        for (let i = 0; i < 26; i++) { const pebble = new THREE.Mesh(new THREE.DodecahedronGeometry(0.03 + random() * 0.05, 0), stone(0x8f8878)); pebble.position.set(-1.8 + random() * 3.6, -(top + random() * (bottom - top)) * K, -1.2); pebble.rotation.set(random() * 3, random() * 3, 0); wall.add(pebble); }
        const fill = box(3.8, h, 2.58, soil, [0, y, 0.1]);
        scene.add(solid(wall), solid(fill));
        const label = sprite(labels.layers[id][0], { size: narrow ? 0.42 : 0.3 });
        label.position.set(-3.5, y, 1.55);
        scene.add(label);
        return { id, top, bottom, fill, h };
    });
    const floor = box(7, 0.3, 4.2, stone(0x3f3328, { bumpScale: 6 }), [0, -3.15, -0.7]);
    scene.add(solid(floor));

    const clay = stone(0xb5653a, { bumpScale: 0.8 });
    const glazed = glossy(0x1f8fa3, { side: THREE.DoubleSide });
    const bronze = metal(0x8a6a3a, { roughness: 0.5 });
    const jar = (material, k = 1) => { const mesh = lathe([[0.01, 0], [0.16, 0], [0.3, 0.2], [0.33, 0.38], [0.22, 0.58], [0.12, 0.66], [0.13, 0.78], [0.17, 0.82], [0.15, 0.82], [0.1, 0.74]], material); mesh.material.side = THREE.DoubleSide; mesh.scale.setScalar(k); return mesh; };
    const FINDS = {
        modern: () => { const g = new THREE.Group(); const glass = new THREE.MeshPhysicalMaterial({ color: 0x3b7a4a, roughness: 0.08, transmission: 0, clearcoat: 1 }); g.add(lathe([[0.01, 0], [0.12, 0], [0.12, 0.38], [0.045, 0.52], [0.045, 0.68], [0.055, 0.68]], glass)); g.rotation.z = 1.35; return g; },
        temurid: () => { const g = new THREE.Group(); g.add(lathe([[0.01, 0.03], [0.14, 0.03], [0.2, 0.05], [0.42, 0.2], [0.46, 0.22], [0.4, 0.2], [0.15, 0.07], [0.01, 0.06]], glazed)); for (let k = 0; k < 6; k++) { const a = (k / 6) * Math.PI * 2; const petal = new THREE.Mesh(new THREE.SphereGeometry(0.05, 12, 8), glossy(0xf4f1e6)); petal.scale.set(1.6, 0.25, 0.8); petal.position.set(Math.cos(a) * 0.2, 0.1, Math.sin(a) * 0.2); petal.rotation.y = -a; g.add(petal); } g.rotation.x = 0.5; return g; },
        early: () => { const g = new THREE.Group(); for (let i = 0; i < 9; i++) { const coin = new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.1, 0.016, 32), metal(0xc9ccd2, { roughness: 0.38 })); const rim = new THREE.Mesh(new THREE.TorusGeometry(0.085, 0.008, 8, 32).rotateX(Math.PI / 2), coin.material); rim.position.y = 0.01; coin.add(rim); coin.position.set((random() - 0.5) * 0.5, 0.03 + i * 0.012, (random() - 0.5) * 0.35); coin.rotation.set(random() * 0.5, 0, random() * 0.5); g.add(coin); } return g; },
        antique: () => { const g = new THREE.Group(); const one = jar(clay); const two = jar(clay, 0.62); two.position.set(0.55, 0.08, 0.1); two.rotation.z = -1.2; g.add(one, two); return g; },
        bronze: () => { const g = new THREE.Group(); const blade = new THREE.Shape(); blade.moveTo(0, 0.62); blade.quadraticCurveTo(0.09, 0.4, 0.065, 0); blade.lineTo(-0.065, 0); blade.quadraticCurveTo(-0.09, 0.4, 0, 0.62); const dagger = new THREE.Mesh(new THREE.ExtrudeGeometry(blade, { depth: 0.015, bevelEnabled: true, bevelSize: 0.012, bevelThickness: 0.012, bevelSegments: 2 }), bronze); g.add(dagger, box(0.24, 0.05, 0.06, bronze, [0, -0.02, 0]), tube(V(0, -0.03, 0), V(0, -0.27, 0), 0.032, wood('#5a3a20'))); g.rotation.set(-1.45, 0, 0.7); const wrap = new THREE.Group(); const bead = jar(stone(0x6b5a4a), 0.5); bead.position.set(-0.6, 0, 0.1); wrap.add(g, bead); g.position.y = 0.05; return wrap; },
    };
    const finds = blocks.map(({ id, bottom, top }, i) => {
        const item = FINDS[id]();
        item.position.set([-0.9, 0.9, -0.3, 0.7, 0.1][i], (-(top + (bottom - top) * 0.72)) * K, [0.4, 0.2, 0.5, 0, 0.5][i]);
        item.scale.multiplyScalar(0.95);
        item.traverse((o) => { if (o.isMesh) o.userData.pick = id; });
        scene.add(solid(item));
        return item;
    });
    const digger = person({ robe: 0xc7b48a, hat: 0xe8dcb8 });
    digger.scale.multiplyScalar(0.62);
    const helper = person({ robe: 0x5b7a9c, hat: 0xe8dcb8 });
    helper.scale.multiplyScalar(0.62);
    helper.position.set(-2.7, 0, 0.4);
    helper.rotation.y = 1.2;
    const ladder = new THREE.Group();
    const pole = wood('#8a6238');
    ladder.add(tube(V(-0.18, -3, 0), V(-0.18, 0.5, 0), 0.03, pole), tube(V(0.18, -3, 0), V(0.18, 0.5, 0), 0.03, pole));
    for (let y = -2.8; y < 0.4; y += 0.28) ladder.add(tube(V(-0.18, y, 0), V(0.18, y, 0), 0.022, pole));
    ladder.position.set(1.55, 0, -0.85);
    ladder.rotation.x = -0.08;
    const staff = new THREE.Group();
    for (let i = 0; i < 12; i++) staff.add(box(0.06, 0.25, 0.06, new THREE.MeshStandardMaterial({ color: i % 2 ? 0xd63d3d : 0xf6f6f6 }), [-1.8, -0.125 - i * 0.25, -1.1]));
    scene.add(solid(digger), solid(helper), solid(ladder), solid(staff));
    let depth = params.depth;
    const refresh = () => {
        const here = blocks.find((block) => params.depth <= block.bottom);
        const [name, age, find] = labels.layers[here.id];
        readout('depth', `${format(params.depth, 1)} m`);
        readout('layer', name);
        readout('age', age);
        readout('finds', String(blocks.filter((block) => params.depth >= block.top + (block.bottom - block.top) * 0.75).length));
        info(name, find);
    };
    const dig = () => {
        blocks.forEach((block, i) => {
            const left = Math.min(1, Math.max(0, (block.bottom - depth) / (block.bottom - block.top)));
            block.fill.visible = left > 0.01;
            block.fill.scale.y = Math.max(left, 0.01);
            block.fill.position.y = -block.bottom * K + (block.h * left) / 2;
            finds[i].visible = depth >= block.top + (block.bottom - block.top) * 0.7;
        });
        digger.position.set(-0.95, -depth * K, -0.55);
    };
    refresh();
    dig();
    onFrame((dt) => { if (Math.abs(depth - params.depth) > 0.002) { depth += (params.depth - depth) * (1 - Math.exp(-dt * 5)); dig(); } });
    return {
        change: refresh,
        action() { set('depth', params.depth >= 6 ? 0 : Math.min(6, blocks.find((block) => params.depth < block.bottom).bottom)); refresh(); },
        pick(id) { info(labels.layers[id][0], labels.layers[id][2]); },
    };
}
