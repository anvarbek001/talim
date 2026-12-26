/** Yadro reaktori: boshqaruvchi sterjenlar neytronlarni yutib, zanjir reaksiyasi tezligini belgilaydi. */
export default ({ THREE, V, scene, view, studio, glossy, metal, halo, params, labels, readout, info, format, set }) => {
    studio({ floor: -3, light: 1.8 });
    Object.assign(view, { distance: 11, theta: 0.5, phi: 1.2, min: 4, max: 24 });
    const vessel = new THREE.Mesh(new THREE.CylinderGeometry(2.9, 2.9, 5.2, 64, 1, true), metal(0x9aa6c4, { side: THREE.BackSide }));
    const pool = new THREE.Mesh(new THREE.CylinderGeometry(2.8, 2.8, 4.6, 64), glossy(0x2f8fe0, { transparent: true, opacity: 0.2, depthWrite: false }));
    const base = new THREE.Mesh(new THREE.CylinderGeometry(2.95, 2.95, 0.25, 64), metal(0x59607f));
    base.position.y = -2.7;
    pool.position.y = -0.25;
    const glow = halo(0x4fb4ff, 9, 0.5);
    scene.add(vessel, pool, base, glow);
    const fuel = [];
    const rods = new THREE.Group();
    const fuelPaint = glossy(0x5fd38d, { emissive: 0x2fbf6b });
    const rodPaint = metal(0x3a4058);
    for (let i = -2; i <= 2; i++) for (let j = -2; j <= 2; j++) {
        if (Math.hypot(i, j) > 2.5) continue;
        const control = (i + j) % 2 !== 0;
        const rod = new THREE.Mesh(new THREE.CylinderGeometry(control ? 0.13 : 0.19, control ? 0.13 : 0.19, control ? 4.2 : 3.6, 24), control ? rodPaint : fuelPaint);
        rod.position.set(i * 0.95, control ? 0 : -0.5, j * 0.95);
        if (control) rods.add(rod); else { fuel.push(rod); scene.add(rod); }
    }
    const lid = new THREE.Mesh(new THREE.TorusGeometry(2.2, 0.08, 12, 60).rotateX(Math.PI / 2), rodPaint);
    lid.position.y = 2.1;
    rods.add(lid);
    scene.add(rods);
    const neutrons = Array.from({ length: 130 }, () => { const dot = new THREE.Mesh(new THREE.SphereGeometry(0.055, 10, 8), new THREE.MeshBasicMaterial({ color: 0xfff1b8 })); dot.userData.life = 0; scene.add(dot); return dot; });
    let power = 40;
    let depth = params.depth;
    let warned = '';
    const say = (key) => { if (warned !== key) { warned = key; info(labels.states[key], labels.notes[key]); } };
    return {
        action() { set('depth', 100); },
        step(dt) {
            depth += (params.depth - depth) * Math.min(1, dt * 3);
            rods.position.y = 3.1 - depth * 0.035;
            /* Sterjen 50% da: k = 1. Chuqurroq tushsa reaksiya so'nadi, ko'tarilsa kuchayadi. */
            const k = 1 + (50 - depth) / 500;
            power = Math.min(120, Math.max(0.5, power * Math.exp((k - 1) * dt * 6)));
            if (power > 110 && params.guard) set('depth', 100);
            const state = power > 105 ? 'danger' : Math.abs(params.depth - 50) < 1 ? 'steady' : params.depth < 50 ? 'growing' : 'fading';
            say(state);
            readout('factor', format(k, 3));
            readout('power', `${format(power, 0)}%`);
            readout('state', labels.states[state]);
            fuelPaint.emissiveIntensity = power / 70;
            glow.material.opacity = Math.min(1, power / 110);
            neutrons.forEach((dot, i) => {
                dot.userData.life -= dt;
                dot.visible = i < power * 1.1;
                if (dot.userData.life <= 0) {
                    dot.position.copy(fuel[Math.floor(Math.random() * fuel.length)].position).add(V(0, (Math.random() - 0.5) * 3.2, 0));
                    dot.userData.way = V().randomDirection().multiplyScalar(2.4);
                    dot.userData.life = 0.4 + Math.random() * 0.8;
                }
                dot.position.addScaledVector(dot.userData.way, dt);
            });
        },
    };
};
