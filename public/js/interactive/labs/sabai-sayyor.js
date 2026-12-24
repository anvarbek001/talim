/** Alisher Navoiy "Sab'ai sayyor": Bahrom uchun qurilgan yetti rangdagi yetti qasr. */
export default function sevenPalaces({ THREE, scene, view, studio, outdoors, solid, lathe, arch, box, brick, glaze, person, beast, metal, sprite, V, params, labels, readout, info, set, onFrame, narrow, dice, tube, wood }) {
    const DAYS = [['shanba', 0x22242c], ['yakshanba', 0xe0ae2c], ['dushanba', 0x2f8f4a], ['seshanba', 0xb52f2f], ['chorshanba', 0x2f6fc4], ['payshanba', 0xc08a55], ['juma', 0xf1efe8]];
    const sun = studio({ light: 2.8, environment: 0.5, reach: 10 });
    sun.shadow.mapSize.set(2048, 2048);
    outdoors({ ground: 0x3b5727, sky: [0x2c5fa8, 0xe3c9a8] });
    Object.assign(view, { distance: 17, theta: 0, phi: 1.2, min: 5, max: 34, fit: 1.4 });
    view.target.set(0, 1.4, 0);
    const gold = metal(0xe6b93f, { roughness: 0.22 });
    const palaces = DAYS.map(([id, color], i) => {
        const tone = new THREE.MeshPhysicalMaterial({ color, roughness: 0.35, clearcoat: 0.9, emissive: color, emissiveIntensity: 0 });
        const pale = new THREE.MeshPhysicalMaterial({ color: new THREE.Color(color).lerp(new THREE.Color(0xf2e6d0), 0.55), roughness: 0.6 });
        const palace = new THREE.Group();
        const octagon = (r, h, y, material) => { const mesh = new THREE.Mesh(new THREE.CylinderGeometry(r, r, h, 8).rotateY(Math.PI / 8), material); mesh.position.y = y; mesh.material.flatShading = false; return mesh; };
        palace.add(octagon(1.45, 0.16, 0.08, new THREE.MeshStandardMaterial({ color: 0xcfc4ae, roughness: 0.8 })), octagon(1.28, 0.14, 0.22, pale));
        for (let k = 0; k < 8; k++) {
            const shape = new THREE.Shape();
            shape.moveTo(-0.42, 0); shape.lineTo(0.42, 0); shape.lineTo(0.42, 1.35); shape.lineTo(-0.42, 1.35); shape.closePath();
            shape.holes.push(arch(new THREE.Path(), 0, 0.001, 0.5, 1.02));
            const wall = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 0.1, bevelEnabled: false }), pale);
            const holder = new THREE.Group();
            wall.position.set(0, 0.29, 0.93);
            holder.add(wall);
            holder.rotation.y = (k * Math.PI) / 4;
            const column = lathe([[0.07, 0], [0.09, 0.06], [0.05, 0.14], [0.045, 1.1], [0.08, 1.24], [0.1, 1.35]], tone, 16);
            column.position.set(Math.sin((k + 0.5) * (Math.PI / 4)) * 1.12, 0.29, Math.cos((k + 0.5) * (Math.PI / 4)) * 1.12);
            palace.add(holder, column);
        }
        palace.add(octagon(1.2, 0.14, 1.71, tone), octagon(0.8, 0.32, 1.92, pale));
        const cap = lathe([[0.76, 0], [0.84, 0.18], [0.82, 0.42], [0.64, 0.74], [0.32, 1], [0.08, 1.14], [0.02, 1.2]], tone);
        cap.position.y = 2.07;
        const spire = lathe([[0.03, 0], [0.07, 0.07], [0.03, 0.14], [0.05, 0.2], [0.012, 0.28], [0.005, 0.5]], gold, 16);
        spire.position.y = 3.22;
        palace.add(cap, spire);
        const angle = ((i - 3) / 6) * Math.PI * 1.02;
        palace.position.set(Math.sin(angle) * 6.2, 0, -Math.cos(angle) * 4.4 + 1.4);
        palace.lookAt(0, 0, 1.4);
        palace.traverse((o) => { if (o.isMesh) o.userData.pick = id; });
        const lamp = new THREE.PointLight(0xffd9a0, 0, 5);
        lamp.position.set(0, 1, 0);
        palace.add(lamp);
        scene.add(solid(palace));
        const label = sprite(labels.days[id][0], { size: narrow ? 0.6 : 0.4 });
        label.position.copy(palace.position).setY(4.05);
        scene.add(label);
        return { id, palace, tone, lamp, lit: 0 };
    });
    /* Hovuz va favvora — o'rtada. */
    const pool = new THREE.Mesh(new THREE.CylinderGeometry(1.35, 1.35, 0.06, 8), new THREE.MeshPhysicalMaterial({ color: 0x2a86a8, roughness: 0.05, clearcoat: 1 }));
    pool.position.set(0, 0.17, 1.8);
    const rim = new THREE.Mesh(new THREE.TorusGeometry(1.42, 0.12, 12, 8).rotateX(Math.PI / 2).rotateY(Math.PI / 8), new THREE.MeshStandardMaterial({ color: 0xd9ccb0, roughness: 0.7 }));
    rim.position.set(0, 0.14, 1.8);
    pool.rotation.y = 0;
    const drops = new THREE.InstancedMesh(new THREE.SphereGeometry(0.03, 8, 6), new THREE.MeshPhysicalMaterial({ color: 0xbfe6f5, roughness: 0.05, clearcoat: 1 }), 120);
    drops.frustumCulled = false;
    const random = dice(8);
    const leaf = new THREE.MeshStandardMaterial({ color: 0x2f5f2c, roughness: 0.95 });
    const trees = new THREE.Group();
    for (let i = 0; i < 16; i++) { const a = ((i - 7.5) / 15) * Math.PI * 1.15; const cypress = lathe([[0.05, 0], [0.32, 0.4], [0.36, 1], [0.24, 2], [0.02, 3.1]], leaf, 12); cypress.position.set(Math.sin(a) * 9, 0, -Math.cos(a) * 7 + 1.4); cypress.scale.setScalar(0.8 + random() * 0.4); trees.add(cypress); }
    scene.add(solid(pool), solid(rim), drops, solid(trees));
    const bahrom = beast({ rider: 0x8f2f2f });
    bahrom.scale.setScalar(0.62);
    scene.add(bahrom);
    let clock = 0;
    const seat = bahrom.position;
    seat.set(0, 0, 4.6);
    const matrix = new THREE.Matrix4();
    const refresh = () => {
        const [name, colour, note] = labels.days[params.day];
        readout('day', name);
        readout('colour', colour);
        readout('order', `${DAYS.findIndex(([id]) => id === params.day) + 1} / 7`);
        info(`${name} — ${colour}`, note);
    };
    refresh();
    onFrame((dt) => {
        clock += dt;
        const chosen = palaces.find(({ id }) => id === params.day);
        palaces.forEach((entry) => { entry.lit += ((entry === chosen ? 1 : 0) - entry.lit) * Math.min(1, dt * 4); entry.tone.emissiveIntensity = entry.lit * 0.35; entry.lamp.intensity = entry.lit * 6; entry.palace.scale.setScalar(1 + entry.lit * 0.12); });
        const goal = chosen.palace.position.clone().lerp(V(0, 0, 1.4), 0.32);
        /* Hovuzni aylanib o'tish: maqsadga burchak bo'ylab yuradi. */
        const way = goal.sub(seat).setY(0);
        const far = way.length();
        if (far > 0.05) {
            const step = Math.min(far, dt * 1.6);
            seat.addScaledVector(way.normalize(), step);
            const off = seat.clone().sub(V(0, 0, 1.8));
            if (off.length() < 2) seat.copy(V(0, 0, 1.8).add(off.setLength(2)));
            const turn = Math.atan2(-way.z, way.x) - bahrom.rotation.y;
            bahrom.rotation.y += Math.atan2(Math.sin(turn), Math.cos(turn)) * Math.min(1, dt * 6);
        }
        bahrom.userData.walk(far > 0.05 ? clock * 9 : 0);
        for (let i = 0; i < drops.count; i++) { const [t, a] = [(clock * 0.7 + i / 120) % 1, i * 2.4]; drops.setMatrixAt(i, matrix.makeTranslation(Math.cos(a) * t * 0.7, 0.25 + 4.6 * t * (1 - t) * 1.1, 1.8 + Math.sin(a) * t * 0.7)); }
        drops.instanceMatrix.needsUpdate = true;
    });
    return { change: refresh, pick(id) { set('day', id); refresh(); }, action() { const i = DAYS.findIndex(([id]) => id === params.day); set('day', DAYS[(i + 1) % 7][0]); refresh(); } };
}
