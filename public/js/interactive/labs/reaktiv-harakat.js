/** Raketa parvozi: Siolkovskiy formulasi. Vaqt 6 marta tezlashtirilgan, yonish 60 soniya davom etadi. */
export default ({ THREE, scene, view, studio, solid, stone, metal, glossy, lathe, box, halo, stars, dice, params, labels, readout, info, format }) => {
    const [BURN, DRY, G] = [60, 10, 9.81];
    studio({ light: 2.5, reach: 8 });
    const sky = stars(2500);
    const colors = [new THREE.Color(0x5f9bd6), new THREE.Color(0x03040b)];
    scene.background = colors[0].clone();
    Object.assign(view, { distance: 12, theta: 0.4, phi: 1.45, min: 4, max: 40 });
    const white = glossy(0xf4f6ff);
    const rocket = new THREE.Group();
    rocket.add(lathe([[0.01, -2], [0.5, -2], [0.5, 1.2], [0.42, 1.8], [0.24, 2.35], [0.01, 2.7]], white), lathe([[0.16, -2], [0.36, -2.5], [0.33, -2.5]], metal(0x59607f, { side: THREE.DoubleSide })));
    const band = new THREE.Mesh(new THREE.CylinderGeometry(0.505, 0.505, 0.3, 48), glossy(0x3f63d8));
    band.position.y = 0.9;
    rocket.add(band);
    for (let i = 0; i < 4; i++) { const fin = box(0.55, 0.8, 0.06, glossy(0xd6404a)); fin.position.set(Math.cos((i * Math.PI) / 2) * 0.72, -1.7, Math.sin((i * Math.PI) / 2) * 0.72); fin.rotation.y = (-i * Math.PI) / 2; rocket.add(fin); }
    scene.add(solid(rocket));
    const ground = new THREE.Group();
    const lawn = new THREE.Mesh(new THREE.CircleGeometry(90, 48).rotateX(-Math.PI / 2), stone(0x6f8a5a));
    lawn.receiveShadow = true;
    ground.add(lawn, box(4, 0.3, 4, stone(0x9aa0ad), [0, 0.1, 0]));
    for (let k = 0; k < 9; k++) ground.add(box(0.7, 0.08, 0.7, metal(0xc9455e), [-1.6, 0.6 + k * 0.6, 0]));
    ground.add(box(0.14, 5.8, 0.14, metal(), [-1.85, 3, 0.25]), box(0.14, 5.8, 0.14, metal(), [-1.35, 3, -0.25]));
    scene.add(solid(ground));
    const random = dice(4);
    const clouds = Array.from({ length: 26 }, () => { const puff = halo(0xffffff, 5 + random() * 8, 0.32); puff.position.set((random() - 0.5) * 34, random() * 40, -6 - random() * 14); scene.add(puff); return puff; });
    const fire = Array.from({ length: 46 }, (_, i) => { const spark = halo(i % 3 ? 0xff9f3a : 0xfff1b8, 1, 0.9); spark.userData.age = i / 46; rocket.add(spark); return spark; });
    let time = 0;
    let flying = false;
    let speed = 0;
    let height = 0;
    const reset = () => { [time, speed, height, flying] = [0, 0, 0, false]; info(labels.title, labels.notes.ready); };
    const show = () => {
        const fuel = params.fuel * Math.max(0, 1 - time / BURN);
        readout('speed', `${format(speed, 0)} m/s`);
        readout('height', `${format(height / 1000, 1)} km`);
        readout('mass', `${format(DRY + fuel, 1)} t`);
        readout('ideal', `${format(params.exhaust * Math.log((DRY + params.fuel) / DRY), 0)} m/s`);
    };
    reset();
    show();
    return {
        change() { reset(); show(); },
        action() { reset(); flying = true; info(labels.title, labels.notes.flight); },
        step(dt) {
            const burning = flying && time < BURN;
            if (flying) {
                const pace = dt * 6;
                const mass = DRY + params.fuel * Math.max(0, 1 - time / BURN);
                const push = burning ? (params.exhaust * params.fuel) / BURN / mass : 0;
                const pull = G * (6371 / (6371 + height / 1000)) ** 2;
                speed += (push - pull) * pace;
                height += speed * pace;
                const wasBurning = burning;
                time += pace;
                if (wasBurning && time >= BURN) info(labels.title, labels.notes.empty);
                if (height <= 0) { if (time > BURN) { reset(); info(labels.title, labels.notes.fell); } else { speed = Math.max(0, speed); height = 0; } }
            }
            /* Raketa kadr o'rtasida qoladi, yer va bulutlar pastga ketadi. */
            ground.position.y = -2.75 - Math.min(height / 40, 90);
            ground.visible = height < 3500;
            const thin = Math.min(1, height / 45000);
            scene.background.lerpColors(colors[0], colors[1], thin);
            sky.visible = thin > 0.5;
            clouds.forEach((puff) => { puff.position.y -= (speed * dt) / 60; if (puff.position.y < -20) puff.position.y += 40; if (puff.position.y > 20) puff.position.y -= 40; puff.visible = height > 200 && height < 14000; });
            fire.forEach((spark) => {
                spark.userData.age = (spark.userData.age + dt * 1.9) % 1;
                const age = spark.userData.age;
                spark.visible = burning;
                spark.position.set(Math.sin(age * 40) * age * 0.3, -2.5 - age * 3.2, Math.cos(age * 33) * age * 0.3);
                spark.scale.setScalar(0.7 + age * 1.3);
                spark.material.opacity = (1 - age) * 0.8;
            });
            rocket.position.x = burning ? Math.sin(time * 9) * 0.012 : 0;
            show();
        },
    };
};
