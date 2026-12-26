/** Meyoz: ikki juft gomologik xromosoma, chalkashuv va to'rtta gaploid hujayra. */
export default ({ THREE, V, scene, view, studio, glossy, params, labels, readout, info, set, solid }) => {
    studio({ light: 2.3 });
    Object.assign(view, { distance: 11, theta: 0.2, phi: 1.35, min: 4, max: 26, fit: 1.3 });
    const [RED, BLUE] = [glossy(0xe0435a), glossy(0x3f7fe8)];
    const skin = glossy(0xffe0b0, { transparent: true, opacity: 0.16, depthWrite: false, side: THREE.DoubleSide });
    /** Xromatida: ikki yelka, uchi chalkashuvdan keyin boshqa rangda bo'lishi mumkin. */
    const chromatid = (own, other, long) => {
        const group = new THREE.Group();
        const piece = (from, to, paint) => { const mesh = new THREE.Mesh(new THREE.CapsuleGeometry(0.11, Math.abs(to - from), 8, 18), paint); mesh.position.y = (from + to) / 2; group.add(mesh); return mesh; };
        piece(0, -long * 0.75, own);
        piece(0, long * 0.45, own);
        const tip = piece(long * 0.45, long * 0.85, own);
        tip.userData.pair = [own, other];
        return group;
    };
    /* 2 ta juft × 2 ta gomolog × 2 ta xromatida */
    const list = [];
    [0.85, 0.5].forEach((long, pair) => [RED, BLUE].forEach((paint, h) => [0, 1].forEach((c) => {
        const mesh = chromatid(paint, paint === RED ? BLUE : RED, long);
        scene.add(solid(mesh));
        list.push({ mesh, pair, h, c, tip: mesh.children[2], goal: V(), tilt: 0 });
    })));
    const cells = Array.from({ length: 4 }, () => { const ball = new THREE.Mesh(new THREE.SphereGeometry(1, 48, 32), skin); ball.userData.goal = V(); ball.userData.size = 0; ball.scale.setScalar(0.001); scene.add(ball); return ball; });
    const spindle = new THREE.Group();
    scene.add(spindle);
    const threads = list.map(() => { const line = new THREE.Line(new THREE.BufferGeometry(), new THREE.LineBasicMaterial({ color: 0xc9d4ff, transparent: true, opacity: 0.55 })); line.frustumCulled = false; spindle.add(line); return line; });
    const layout = (stage) => {
        const pairY = (pair) => (pair ? -0.95 : 0.85);
        list.forEach((item) => {
            const { pair, h, c, goal } = item;
            const [side, twin] = [h ? 1 : -1, c ? 1 : -1];
            /* Mustaqil taqsimlanish: ikkinchi juftda ota-ona xromosomalari teskari tomonga ketishi mumkin. */
            const pole = pair && params.mix ? -side : side;
            item.tilt = twin * 0.16;
            if (stage === 1) { goal.set([-1.1, 1.2, 0.9, -0.8][pair * 2 + h] + twin * 0.12, [0.9, -0.6, 1.1, -1.1][pair * 2 + h], (h ? 0.5 : -0.4)); item.tilt += [0.5, -0.7, 1.1, 0.3][pair * 2 + h]; }
            if (stage === 2) goal.set((pair ? 1 : -1) * 0.8 + side * 0.17 + twin * 0.1, 0, side * 0.05);
            if (stage === 3) goal.set(pole * 0.35 + twin * 0.12, pairY(pair), 0);
            if (stage === 4) goal.set(pole * 1.7 + twin * 0.12, pairY(pair) * 0.7, 0);
            if (stage === 5) goal.set(pole * 2 + twin * 0.12, pairY(pair) * 0.65, 0);
            if (stage === 6) goal.set(pole * 2 + (pair ? 0.45 : -0.45), twin * 0.7, 0);
            if (stage === 7) goal.set(pole * 2 + (pair ? 0.35 : -0.35), twin * 1.45, 0);
            if (stage >= 6) item.tilt = 0;
            item.pole = stage < 3 ? null : stage < 5 ? V(pole * 2.7, 0, 0) : stage === 6 ? V(pole * 2, twin * 1.7, 0) : null;
            item.tip.material = params.cross && stage >= 2 && c === (h ? 0 : 1) && pair === 0 ? item.tip.userData.pair[1] : item.tip.userData.pair[0];
        });
        const spots = stage < 5 ? [[0, 0, stage === 4 ? 2.9 : 2.5]] : stage < 7 ? [[-2, 0, 1.75], [2, 0, 1.75]] : [[-2, 1.45, 1.25], [2, 1.45, 1.25], [-2, -1.45, 1.25], [2, -1.45, 1.25]];
        cells.forEach((ball, i) => { const spot = spots[i] ?? spots[i % spots.length]; ball.userData.goal.set(spot[0], spot[1], 0); ball.userData.size = i < spots.length ? spot[2] : 0; });
    };
    const refresh = () => {
        const stage = params.stage;
        layout(stage);
        const [name, set1, note] = labels.stages[stage - 1];
        readout('phase', name);
        readout('set', set1);
        readout('cells', String(stage < 5 ? 1 : stage < 7 ? 2 : 4));
        info(name, note);
    };
    refresh();
    list.forEach(({ mesh, goal }) => mesh.position.copy(goal));
    return {
        change: refresh,
        action() { set('stage', (params.stage % 7) + 1); refresh(); },
        step(dt) {
            const k = 1 - Math.exp(-dt * 2.6);
            list.forEach(({ mesh, goal, tilt, pole }, i) => {
                mesh.position.lerp(goal, k);
                mesh.rotation.z += (tilt - mesh.rotation.z) * k;
                threads[i].visible = Boolean(pole);
                if (pole) { threads[i].geometry.dispose(); threads[i].geometry = new THREE.BufferGeometry().setFromPoints([pole, mesh.position.clone()]); }
            });
            cells.forEach((ball) => { ball.position.lerp(ball.userData.goal, k); ball.scale.setScalar(Math.max(0.001, ball.scale.x + (ball.userData.size - ball.scale.x) * k)); });
        },
    };
};
