/** Molekulyar-kinetik nazariya: porshenli idishdagi molekulalar, ularning tezliklari va broun zarrachasi. */
export default ({ THREE, V, scene, view, studio, glossy, metal, params, labels, readout, info, format, tube }) => {
    const [COUNT, R, SIDE] = [260, 8.314, 4];
    const MASS = { he: 0.004, n2: 0.028, co2: 0.044 };
    studio({ floor: -2.9, light: 2.3 });
    Object.assign(view, { distance: 11, theta: 0.55, phi: 1.25, min: 4, max: 24 });
    const glass = new THREE.Mesh(new THREE.BoxGeometry(SIDE, 5, SIDE), glossy(0xbcd2ff, { transparent: true, opacity: 0.1, side: THREE.DoubleSide, depthWrite: false }));
    const edges = new THREE.LineSegments(new THREE.EdgesGeometry(glass.geometry), new THREE.LineBasicMaterial({ color: 0xc9d4ff, transparent: true, opacity: 0.6 }));
    const piston = new THREE.Group();
    const plate = new THREE.Mesh(new THREE.BoxGeometry(SIDE - 0.05, 0.25, SIDE - 0.05), metal(0xa9b4d0, { transparent: true, opacity: 0.75 }));
    piston.add(plate, tube(V(0, 0.1, 0), V(0, 2, 0), 0.14, metal()));
    scene.add(glass, edges, piston);
    const gas = new THREE.InstancedMesh(new THREE.SphereGeometry(0.075, 14, 10), new THREE.MeshStandardMaterial({ roughness: 0.35 }), COUNT);
    gas.frustumCulled = false;
    scene.add(gas);
    const dust = new THREE.Mesh(new THREE.IcosahedronGeometry(0.42, 3), glossy(0xffd15c));
    const trail = new THREE.Line(new THREE.BufferGeometry(), new THREE.LineBasicMaterial({ color: 0xffd15c, transparent: true, opacity: 0.7 }));
    trail.frustumCulled = false;
    scene.add(dust, trail);
    const path = [];
    const gauss = () => Math.sqrt(-2 * Math.log(1 - Math.random())) * Math.cos(6.283 * Math.random());
    const items = Array.from({ length: COUNT }, () => ({ at: V((Math.random() - 0.5) * 3.8, (Math.random() - 0.5) * 4.6, (Math.random() - 0.5) * 3.8), way: V(gauss(), gauss(), gauss()) }));
    const drift = V();
    const [pose, tint] = [new THREE.Matrix4(), new THREE.Color()];
    let tall = 5;
    const refresh = () => {
        const [T, v] = [params.temperature, params.volume / 1000];
        readout('speed', `${format(Math.sqrt((3 * R * T) / MASS[params.gas]), 0)} m/s`);
        readout('energy', `${format(1.5 * 1.381 * T / 100, 2)}·10⁻²¹ J`);
        readout('pressure', `${format((R * T) / v / 1000, 0)} kPa`);
        dust.visible = trail.visible = params.dust;
        path.length = 0;
        info(labels.title, labels.notes[params.dust ? 'dust' : 'gas']);
    };
    refresh();
    return {
        change: refresh,
        step(dt) {
            tall += ((params.volume / 50) * 5 - tall) * Math.min(1, dt * 3);
            const top = -2.5 + tall;
            piston.position.y = top + 0.12;
            /* Sahnadagi o'rtacha tezlik √(T/M) ga mutanosib. */
            const pace = Math.sqrt(params.temperature / 300 / (MASS[params.gas] / 0.028)) * 0.85;
            items.forEach(({ at, way }, i) => {
                at.addScaledVector(way, dt * pace);
                ['x', 'z'].forEach((axis) => { if (Math.abs(at[axis]) > SIDE / 2 - 0.08) { at[axis] = Math.sign(at[axis]) * (SIDE / 2 - 0.08); way[axis] = -Math.sign(at[axis]) * Math.abs(way[axis]); } });
                if (at.y < -2.42) { at.y = -2.42; way.y = Math.abs(way.y); }
                if (at.y > top - 0.08) { at.y = top - 0.08; way.y = -Math.abs(way.y); }
                if (params.dust) {
                    const away = at.clone().sub(dust.position);
                    if (away.length() < 0.5) { away.normalize(); drift.addScaledVector(away, way.dot(away) * 0.12 * pace); at.copy(dust.position).addScaledVector(away, 0.51); way.reflect(away); if (way.dot(away) < 0) way.negate(); }
                }
                gas.setMatrixAt(i, pose.makeTranslation(at));
                gas.setColorAt(i, tint.setHSL(0.62 - Math.min(1, (way.length() * pace) / 3.6) * 0.62, 0.9, 0.6));
            });
            gas.instanceMatrix.needsUpdate = gas.instanceColor.needsUpdate = true;
            if (!params.dust) return;
            drift.multiplyScalar(1 - dt * 1.5);
            dust.position.addScaledVector(drift, dt);
            dust.position.set(Math.max(-1.5, Math.min(1.5, dust.position.x)), Math.max(-2, Math.min(top - 0.5, dust.position.y)), Math.max(-1.5, Math.min(1.5, dust.position.z)));
            path.push(dust.position.clone());
            if (path.length > 500) path.shift();
            /* Uzunligi o'zgargani uchun chiziq har safar yangidan quriladi. */
            trail.geometry.dispose();
            trail.geometry = new THREE.BufferGeometry().setFromPoints(path);
        },
    };
};
