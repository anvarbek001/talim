/** Registon ansambli: uch madrasa, haqiqiy joylashuvi bilan. Masshtab: 1 birlik = 10 m. */
export default function registan({ THREE, scene, view, studio, solid, surfacePhoto, outdoors, brick, glaze, dome, box, arch, person, lathe, stone, V, params, labels, readout, info, set, onFrame, optionLabel }) {
    const sunlight = studio({ light: 3, environment: 0.4, reach: 13 });
    sunlight.shadow.mapSize.set(2048, 2048);
    const field = outdoors({ ground: 0x7f7050 });
    field.material = surfacePhoto('ground', [90, 90], 1, 0xa9adb4) ?? field.material;
    Object.assign(view, { distance: 21, theta: 0.32, phi: 1.27, min: 6, max: 48, fit: 1.4 });
    const wall = surfacePhoto('wall', [3, 3], 1.4, 0xdcdcdc) ?? brick('#bd9259', [3, 3]);
    wall.userData.tile = 1 / 0.35;
    const dark = new THREE.MeshStandardMaterial({ color: 0x4a3524, roughness: 1 });
    const turquoise = dome();

    /** Tekis devor: ravoqli tokchalar o'yilgan. */
    function facade(width, height, holes, depth, material) {
        const shape = new THREE.Shape();
        shape.moveTo(-width / 2, 0); shape.lineTo(width / 2, 0); shape.lineTo(width / 2, height); shape.lineTo(-width / 2, height); shape.closePath();
        holes.forEach(([x, y, w, h]) => shape.holes.push(arch(new THREE.Path(), x, y + 0.001, w, h)));
        const geometry = new THREE.ExtrudeGeometry(shape, { depth, bevelEnabled: false, curveSegments: 10 });
        const uv = geometry.attributes.uv;
        for (let i = 0; i < uv.count; i++) uv.setXY(i, uv.getX(i) * 0.35, uv.getY(i) * 0.35);
        return new THREE.Mesh(geometry, material);
    }
    function madrasa({ width, portal, wings, minaret, domes, tile, id }) {
        const group = new THREE.Group();
        const mosaic = glaze([4.5, 4.5], tile);
        const [pw, ph] = portal;
        const front = facade(pw, ph, [[0, 0, pw * 0.62, ph * 0.82]], 0.9, mosaic);
        front.position.z = -0.45;
        const niche = new THREE.Mesh(new THREE.CylinderGeometry(pw * 0.31, pw * 0.31, ph * 0.7, 24, 1, true, Math.PI / 2, Math.PI), glaze([7, 5], '#24408f'));
        niche.material.side = THREE.DoubleSide;
        niche.position.set(0, ph * 0.35, -0.4);
        const cap = new THREE.Mesh(new THREE.SphereGeometry(pw * 0.312, 32, 16, 0, Math.PI * 2, 0, Math.PI / 2), niche.material);
        cap.position.set(0, ph * 0.68, -0.42);
        cap.scale.y = 0.6;
        const door = facade(0.62, 0.95, [], 0.05, dark);
        door.position.set(0, 0, -0.4 - pw * 0.3);
        group.add(front, niche, cap, door, box(pw, ph, 0.35, wall, [0, ph / 2, -0.75 - pw * 0.31]));
        const side = (width - pw) / 2;
        [-1, 1].forEach((sign) => {
            const holes = [];
            const count = Math.round(side / 0.75);
            for (let floor = 0; floor < 2; floor++) for (let k = 0; k < count; k++) holes.push([(k + 0.5) * (side / count) - side / 2, 0.12 + floor * wings * 0.48, 0.46, wings * 0.4]);
            const wing = facade(side, wings, holes, 0.35, wall);
            wing.position.set(sign * (pw / 2 + side / 2), 0, -0.6);
            const trim = box(side, 0.18, 0.4, mosaic, [sign * (pw / 2 + side / 2), wings + 0.06, -0.43]);
            const inner = box(side, wings, 0.05, glaze([3, 1], '#2a7f8f'), [sign * (pw / 2 + side / 2), wings / 2, -0.62]);
            group.add(wing, trim, inner);
            if (minaret) {
                const tower = lathe([[0.46, 0], [0.44, 0.2], [0.3, minaret * 0.93], [0.42, minaret * 0.965], [0.44, minaret], [0.01, minaret]], glaze([8, 14], '#c79a55'), 36);
                tower.position.set(sign * (width / 2 + 0.3), 0, -0.4);
                group.add(tower);
            }
        });
        /* Hovli atrofidagi hujralar. */
        const deep = width * 0.95;
        group.add(box(0.6, wings, deep, wall, [-width / 2 + 0.3, wings / 2, -deep / 2 - 0.6]), box(0.6, wings, deep, wall, [width / 2 - 0.3, wings / 2, -deep / 2 - 0.6]), box(width, wings, 0.6, wall, [0, wings / 2, -deep - 0.6]));
        domes.forEach(([x, z, r, h]) => {
            const drum = new THREE.Mesh(new THREE.CylinderGeometry(r * 0.95, r * 0.95, h, 40), glaze([14, 2], tile));
            drum.position.set(x, wings + h / 2, z);
            const top = lathe([[r, 0], [r * 1.06, r * 0.25], [r * 0.98, r * 0.62], [r * 0.7, r * 1], [r * 0.3, r * 1.24], [0.01, r * 1.36]], turquoise);
            top.position.set(x, wings + h, z);
            group.add(drum, top);
            for (let k = 0; k < 24; k++) { const rib = new THREE.Mesh(new THREE.CapsuleGeometry(r * 0.045, r * 0.55, 4, 8), turquoise); const a = (k / 24) * Math.PI * 2; rib.position.set(x + Math.cos(a) * r * 1.02, wings + h + r * 0.35, z + Math.sin(a) * r * 1.02); group.add(rib); }
        });
        group.traverse((o) => { if (o.isMesh) o.userData.pick = id; });
        scene.add(solid(group));
        return group;
    }
    /* G'arbda Ulug'bek, sharqda Sherdor, shimolda Tillakori madrasasi; maydon janubga ochiq. */
    madrasa({ id: 'ulugbek', width: 5.6, portal: [3, 3.4], wings: 1.5, minaret: 3.3, domes: [[-2.1, -5.2, 0.6, 0.4], [2.1, -5.2, 0.6, 0.4]], tile: '#1d4fa3' }).position.set(-6.2, 0, 0);
    madrasa({ id: 'sherdor', width: 5.6, portal: [3, 3.4], wings: 1.5, minaret: 3.1, domes: [[-2, -1.6, 0.72, 0.7], [2, -1.6, 0.72, 0.7]], tile: '#b8862f' }).position.set(6.2, 0, 0);
    madrasa({ id: 'tillakori', width: 8.4, portal: [2.6, 3], wings: 1.5, minaret: 0, domes: [[-3, -3.4, 1.05, 0.9]], tile: '#1f6f9c' }).position.set(0, 0, -5.6);
    scene.children.filter((child) => child.isGroup).slice(-3).forEach((group, i) => { group.rotation.y = [Math.PI / 2, -Math.PI / 2, 0][i]; });
    /* Sherdor peshtoqidagi mashhur "sher va quyosh" ramzi: ikki zarhal quyosh. */
    const gold = new THREE.MeshStandardMaterial({ color: 0xf0b93a, emissive: 0xc98a1a, emissiveIntensity: 0.35, metalness: 0.7, roughness: 0.35 });
    [-1, 1].forEach((side) => { const disc = new THREE.Mesh(new THREE.CylinderGeometry(0.2, 0.2, 0.04, 32).rotateZ(Math.PI / 2), gold); disc.position.set(5.73, 3.02, side * 1.08); scene.add(disc); });
    const paving = surfacePhoto('paving', [7, 7], 1, 0xc4c8d0) ?? brick('#a98d63', [16, 16]);
    const square = box(11, 0.06, 11, paving, [0, 0.03, 0.3]);
    square.receiveShadow = true;
    scene.add(square);
    [[1, 3], [1.4, 3.2], [-2, 1.4], [-1.2, -1.5], [2.4, -0.6], [0.2, 4.6], [-3, 3.4]].forEach(([x, z], i) => { const man = person({ robe: [0x2f4d8f, 0x8f3b2f, 0x3b7a4a, 0xb08a2e][i % 4], hat: i % 2 ? 0xf2efe4 : 0x20242e }); man.scale.multiplyScalar(0.12); man.position.set(x, 0.06, z); man.rotation.y = i * 1.7; scene.add(solid(man)); });

    const FOCUS = { all: [0, 1.4, 0, 21, 0.32], ulugbek: [-6, 1.6, 0, 12, 1.25], sherdor: [6, 1.6, 0, 12, -1.25], tillakori: [0, 1.6, -5.6, 13, 0.15] };
    let goal = FOCUS[params.building];
    let moving = params.building === 'all' ? 0 : 1;
    const light = () => {
        const a = ((params.hour - 6) / 12) * Math.PI;
        sunlight.position.set(Math.cos(a) * 15, 2 + Math.sin(a) * 11, 8);
        sunlight.color.setHSL(0.09, 0.75, 0.96 - 0.28 * (1 - Math.sin(a)));
        readout('hour', `${String(Math.floor(params.hour)).padStart(2, '0')}:${params.hour % 1 ? '30' : '00'}`);
    };
    const refresh = (id) => {
        light();
        const [years, founder, fact] = labels.buildings[params.building];
        readout('years', years);
        readout('founder', founder);
        info(optionLabel('building'), fact);
        if (id === 'building') { goal = FOCUS[params.building]; moving = 1; }
    };
    view.target.set(0, 1.4, 0);
    refresh();
    onFrame((dt) => {
        if (moving <= 0) return;
        moving -= dt * 0.7;
        const k = 1 - Math.exp(-dt * 4);
        view.target.lerp(V(...goal.slice(0, 3)), k);
        view.distance += (goal[3] - view.distance) * k;
        view.theta += (goal[4] - view.theta) * k;
    });
    return { change: refresh, pick: (id) => set('building', id) || refresh('building') };
}
