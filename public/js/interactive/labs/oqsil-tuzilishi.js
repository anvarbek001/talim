/** Oqsil molekulasining to'rt darajali tuzilishi: aminokislotalar zanjiri ko'z oldida o'raladi. */
export default ({ THREE, V, scene, view, studio, glossy, params, labels, readout, info, optionLabel, set, dice }) => {
    const COUNT = 72;
    studio({ light: 2.4 });
    Object.assign(view, { distance: 10, theta: 0.4, phi: 1.3, min: 3, max: 28 });
    const random = dice(23);
    const tints = [0xff8a5c, 0x5aa9ff, 0x5fd38d, 0xffd15c, 0xb79cff, 0xff6b9a, 0x7fe3ff].map((color) => new THREE.Color(color));
    const beads = new THREE.InstancedMesh(new THREE.SphereGeometry(0.13, 20, 14), glossy(0xffffff), COUNT);
    for (let i = 0; i < COUNT; i++) beads.setColorAt(i, tints[Math.floor(random() * tints.length)]);
    beads.frustumCulled = false;
    scene.add(beads);
    const thread = new THREE.Mesh(new THREE.BufferGeometry(), glossy(0xc9d4ff));
    scene.add(thread);
    const helix = (i, n, radius, turns, tall) => { const k = i / (n - 1); return V(Math.cos(k * turns * 6.283) * radius, (k - 0.5) * tall, Math.sin(k * turns * 6.283) * radius); };
    /* Uchlamchi tuzilish: uchta spiral bo'lak ixcham sharchaga taxlanadi. */
    const folded = (i) => {
        const [piece, inside] = [Math.floor(i / 24), i % 24];
        const spiral = helix(Math.min(inside, 19), 20, 0.36, 5, 2.1);
        if (piece === 1) spiral.y *= -1;
        spiral.applyAxisAngle(V(0, 0, 1), [0.35, -0.3, 1.2][piece]).add(V(...[[-0.85, 0, 0.3], [0.7, 0.1, 0.45], [0, 0, -0.75]][piece]));
        if (inside > 19 && piece < 2) spiral.lerp(folded((piece + 1) * 24), (inside - 19) / 5);
        return spiral;
    };
    const SHAPES = {
        1: (i) => V((i / (COUNT - 1) - 0.5) * 9, Math.sin(i * 0.55) * 0.35, Math.cos(i * 0.4) * 0.3),
        helix: (i) => helix(i, COUNT, 0.75, 12, 6),
        sheet: (i) => { const [row, k] = [Math.floor(i / 12), i % 12]; return V((row % 2 ? 11 - k : k) * 0.42 - 2.3, (i % 2 ? 0.16 : -0.16), (row - 2.5) * 0.72); },
        3: folded,
        4: (i) => folded(i).add(V(-1.6, 1.6, 0)),
    };
    const spots = Array.from({ length: COUNT }, (_, i) => SHAPES[1](i));
    const others = new THREE.Group();
    [[1.6, 1.6, 0x5fd38d], [-1.6, -1.6, 0xffd15c], [1.6, -1.6, 0xb79cff]].forEach(([x, y, color], n) => {
        const points = Array.from({ length: COUNT }, (_, i) => folded(i).applyAxisAngle(V(0, 1, 0), n + 1).add(V(x, y, 0)));
        others.add(new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points), 260, 0.12, 8), glossy(color)));
    });
    scene.add(others);
    const pose = new THREE.Matrix4();
    let goals = [];
    let moving = 1;
    const refresh = () => {
        const shape = params.level === '2' ? params.fold : params.level;
        goals = spots.map((_, i) => SHAPES[shape](i));
        moving = 1;
        view.distance = params.level === '4' ? 13 : 10;
        const [bond, example] = labels.facts[params.level];
        readout('bond', bond);
        readout('example', example);
        info(optionLabel('level'), labels.notes[params.level]);
    };
    const rebuild = () => {
        spots.forEach((spot, i) => beads.setMatrixAt(i, pose.makeTranslation(spot)));
        beads.instanceMatrix.needsUpdate = true;
        thread.geometry.dispose();
        thread.geometry = new THREE.TubeGeometry(new THREE.CatmullRomCurve3(spots), 220, 0.05, 6);
    };
    refresh();
    rebuild();
    others.scale.setScalar(0.001);
    return {
        change: refresh,
        action() { set('level', String((Number(params.level) % 4) + 1)); refresh(); },
        step(dt) {
            others.scale.setScalar(Math.max(0.001, others.scale.x + ((params.level === '4' ? 1 : 0) - others.scale.x) * Math.min(1, dt * 3)));
            if (moving < 0.004) return;
            const k = 1 - Math.exp(-dt * 2.4);
            moving = 0;
            spots.forEach((spot, i) => { spot.lerp(goals[i], k); moving = Math.max(moving, spot.distanceTo(goals[i])); });
            rebuild();
        },
    };
};
