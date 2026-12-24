/** Harakat predloglari: mushuk har bir predlogga mos yo'ldan yuradi, iz qoldiradi. */
export default function movement({ THREE, scene, room, cat, V, sentence, spell, params, labels, readout, info, onFrame, narrow, solid, metal, dispose, box, wood, brick }) {
    room();
    const hero = cat();
    scene.add(hero);
    /* Tunnel (quvur) va past devorcha. */
    const steel = metal(0x7fa3c9, { side: THREE.DoubleSide, roughness: 0.4 });
    const pipe = new THREE.Group();
    pipe.add(new THREE.Mesh(new THREE.CylinderGeometry(0.62, 0.62, 2, 40, 1, true).rotateZ(Math.PI / 2), steel), ...[-1, 1].map((side) => { const ring = new THREE.Mesh(new THREE.TorusGeometry(0.62, 0.05, 12, 40).rotateY(Math.PI / 2), steel); ring.position.x = side; return ring; }));
    pipe.position.set(-2.6, 0.62, 1.9);
    const fence = box(0.22, 0.75, 1.5, brick('#a8583e', [1, 1]), [0.35, 0.375, 1.9]);
    scene.add(solid(pipe), solid(fence));
    const PATHS = {
        into: [[-0.9, 0, 1], [0, 1.2, 0.4], [0.6, 0.06, -0.4]], outof: [[0.6, 0.06, -0.4], [1.1, 1.3, 0.3], [2, 0, 1.2]], onto: [[-0.6, 0, 1], [-1.6, 1.9, 0.3], [-2.6, 1.36, -0.3]], off: [[-2.6, 1.36, -0.3], [-1.7, 1.8, 0.3], [-0.7, 0, 1]],
        through: [[-4.4, 0, 1.9], [-3.6, 0.03, 1.9], [-1.6, 0.03, 1.9], [-0.7, 0, 1.9]], over: [[-0.9, 0, 1.9], [-0.3, 0, 1.9], [0.35, 1.25, 1.9], [1, 0, 1.9], [1.5, 0, 1.9]], across: [[0.75, 0.03, 1.9], [2, 0.03, 1.9], [3.4, 0, 1.9]], around: [[0.6, 0, 0.75], [1.65, 0, 0.3], [1.65, 0, -1.2], [0.6, 0, -1.6], [-0.5, 0, -1.2], [-0.5, 0, 0.3], [0.6, 0, 0.75]],
    };
    const TEXTS = { into: 'The cat jumps|into|the box.', outof: 'The cat jumps|out of|the box.', onto: 'The cat jumps|onto|the table.', off: 'The cat jumps|off|the table.', through: 'The cat walks|through|the pipe.', over: 'The cat jumps|over|the wall.', across: 'The cat walks|across|the rug.', around: 'The cat walks|around|the box.' };
    const line = sentence({ y: narrow ? 4.5 : 4.6, size: 0.48, limit: narrow ? 6.6 : 13, fit: false });
    const glow = new THREE.MeshBasicMaterial({ color: 0xffd15c, transparent: true, opacity: 0.75, toneMapped: false });
    let curve = null;
    let trail = null;
    let clock = 0;
    const refresh = () => {
        curve = new THREE.CatmullRomCurve3(PATHS[params.way].map((p) => V(...p)), false, 'centripetal');
        if (trail) { trail.geometry.dispose(); trail.removeFromParent(); }
        trail = new THREE.InstancedMesh(new THREE.SphereGeometry(0.035, 10, 8), glow, 40);
        const matrix = new THREE.Matrix4();
        for (let i = 0; i < 40; i++) { const p = curve.getPointAt(i / 39); trail.setMatrixAt(i, matrix.makeTranslation(p.x, p.y + 0.05, p.z)); }
        trail.frustumCulled = false;
        scene.add(trail);
        clock = 0;
        const words = TEXTS[params.way].split('|');
        const items = words.map((word, i) => ({ id: `w${i}`, text: word, color: i === 1 ? 0xc9455e : 0x4b5378 }));
        line.show(items);
        const [meaning, note] = labels.ways[params.way];
        readout('sentence', spell(items));
        readout('meaning', meaning);
        info(words[1], note);
    };
    refresh();
    onFrame((dt) => {
        clock += dt;
        const time = curve.getLength() / 1.7;
        const k = Math.min(1, Math.max(0, ((clock % (time + 1.6)) - 0.5) / time));
        const p = curve.getPointAt(k);
        const ahead = curve.getTangentAt(k);
        const floor = p.y < 0.08;
        hero.position.copy(p);
        if (k > 0 && k < 1) {
            if (floor) hero.position.y += Math.abs(Math.sin(clock * 9)) * 0.06;
            const turn = Math.atan2(ahead.x, ahead.z) - hero.rotation.y;
            if (Math.hypot(ahead.x, ahead.z) > 0.2) hero.rotation.y += Math.atan2(Math.sin(turn), Math.cos(turn)) * Math.min(1, dt * 9);
        }
        trail.count = Math.max(1, Math.floor(k * 40));
    });
    return { change: refresh };
}
