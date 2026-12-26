/** Galton taxtasi: tasodifiy burilishlar yig'indisi qo'ng'iroqsimon (normal) taqsimot beradi. */
export default ({ THREE, V, scene, view, studio, glossy, metal, box, wood, params, labels, readout, info, format }) => {
    const [ROWS, STEP, MOST] = [10, 0.5, 600];
    studio({ light: 2.4, reach: 6 });
    Object.assign(view, { distance: 13, theta: 0.25, phi: 1.4, min: 5, max: 30, fit: 0.9 });
    view.target.set(0, 0, 0);
    const TOP = 4;
    const pegY = (row) => TOP - 0.9 - row * 0.4;
    const FLOOR = -4.4;
    const pegs = new THREE.InstancedMesh(new THREE.CylinderGeometry(0.06, 0.06, 0.5, 16).rotateX(Math.PI / 2), metal(0xffd9a0), (ROWS * (ROWS + 1)) / 2);
    const pose = new THREE.Matrix4();
    let n = 0;
    for (let row = 0; row < ROWS; row++) for (let i = 0; i <= row; i++) pegs.setMatrixAt(n++, pose.makeTranslation((i - row / 2) * STEP, pegY(row), 0));
    const back = box(6.4, 9.2, 0.15, wood('#4d3a2a', [2, 3]), [0, -0.2, -0.35]);
    back.receiveShadow = true;
    scene.add(back, pegs, box(6.4, 0.15, 0.8, wood(), [0, FLOOR - 0.08, 0]));
    for (let i = 0; i <= ROWS + 1; i++) scene.add(box(0.03, 3.3, 0.5, metal(), [(i - (ROWS + 1) / 2) * STEP, FLOOR + 1.65, 0]));
    const balls = new THREE.InstancedMesh(new THREE.SphereGeometry(0.075, 16, 12), glossy(0xffffff), MOST);
    balls.frustumCulled = false;
    const tint = new THREE.Color();
    for (let i = 0; i < MOST; i++) balls.setColorAt(i, tint.setHSL((i * 0.13) % 1, 0.75, 0.6));
    scene.add(balls);
    let curve = null;
    let list = [];
    let bins = [];
    let wait = 0;
    const reset = () => {
        list = [];
        bins = Array(ROWS + 1).fill(0);
        if (curve) { curve.removeFromParent(); curve.geometry.dispose(); }
        const p = params.chance / 100;
        /* Binomial taqsimot: C(n, k)·pᵏ·(1−p)ⁿ⁻ᵏ */
        let ways = 1;
        const share = Array.from({ length: ROWS + 1 }, (_, k) => { const value = ways * p ** k * (1 - p) ** (ROWS - k); ways = (ways * (ROWS - k)) / (k + 1); return value; });
        const points = share.map((value, k) => V((k - ROWS / 2) * STEP, FLOOR + height(value * params.count), 0.32));
        curve = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points), 100, 0.03, 8), new THREE.MeshStandardMaterial({ color: 0xff5f6b, emissive: 0xff3040, emissiveIntensity: 0.6 }));
        scene.add(curve);
        info(labels.title, labels.note);
        show();
    };
    /* Katakdagi sharlar 3 tadan qator bo'lib taxlanadi. */
    const height = (count) => (count / 6) * 0.15;
    function show() {
        const total = bins.reduce((sum, value) => sum + value, 0);
        const mean = total ? bins.reduce((sum, value, k) => sum + value * k, 0) / total : 0;
        readout('fallen', String(total));
        readout('mean', total ? format(mean, 2) : '—');
        readout('expected', format((ROWS * params.chance) / 100, 2));
        readout('spread', total ? format(Math.sqrt(bins.reduce((sum, value, k) => sum + value * (k - mean) ** 2, 0) / total), 2) : '—');
    }
    reset();
    return {
        change: reset,
        action: reset,
        step(dt) {
            wait -= dt;
            while (wait <= 0 && list.length < params.count) { list.push({ row: 0, k: 0, from: 0, to: 0, t: -1, z: 0 }); wait += 0.035; }
            if (wait < 0) wait = 0;
            list.forEach((ball, i) => {
                if (ball.done) return;
                ball.t += dt * 7;
                if (ball.t >= 1 && ball.row < ROWS) {
                    ball.t -= 1;
                    ball.from = ball.k - ball.row / 2;
                    if (Math.random() < params.chance / 100) ball.k++;
                    ball.row++;
                    ball.to = ball.k - ball.row / 2;
                } else if (ball.t >= 1 && ball.goal === undefined) {
                    const place = bins[ball.k]++;
                    ball.goal = FLOOR + 0.08 + Math.floor(place / 6) * 0.15;
                    ball.shift = [((place % 3) - 1) * 0.15, place % 6 < 3 ? -0.08 : 0.08];
                    ball.start = pegY(ROWS - 1) - 0.25;
                    ball.fall = 0;
                    show();
                }
                let [x, y, z] = [0, TOP, 0];
                if (ball.goal !== undefined) {
                    ball.fall += dt;
                    y = Math.max(ball.goal, ball.start - ball.fall ** 2 * 9);
                    const k = Math.min(1, ball.fall * 5);
                    x = ball.to * STEP + ball.shift[0] * k;
                    z = ball.shift[1] * k;
                    ball.done = y === ball.goal && k === 1;
                } else if (ball.row === 0) y = pegY(0) + 0.14 + Math.max(0, -ball.t) * 0.6 + Math.max(0, 1 - ball.t) * 0.05;
                else { x = (ball.from + (ball.to - ball.from) * Math.max(0, ball.t)) * STEP; const t = Math.max(0, ball.t); y = pegY(ball.row - 1) + 0.14 + Math.sin(Math.min(1, t * 1.4) * Math.PI) * 0.06 - t * t * 0.4; }
                balls.setMatrixAt(i, pose.makeTranslation(x, y, z));
            });
            balls.count = list.length;
            balls.instanceMatrix.needsUpdate = true;
        },
    };
};
