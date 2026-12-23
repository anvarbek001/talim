/** Hujayra tuzilishi: kesilgan 3D model. Qism bosilganda ajralib ko'rinadi. */
export default function cell({ THREE, scene, view, params, labels, info, optionLabel, dispose, set }) {
    view.distance = 10.5;
    view.theta = 0.35;
    view.phi = 1.12;
    view.min = 4;
    view.max = 20;
    scene.add(new THREE.AmbientLight(0xffffff, 1.7));
    const light = new THREE.DirectionalLight(0xffffff, 2.3);
    light.position.set(4, 7, 8);
    scene.add(light);
    let model = null;
    let parts = {};
    let clock = 0;

    /** Bir xil natija uchun oddiy tasodifiy sonlar generatori. */
    let seed = 1;
    const random = () => { seed = (seed * 16807) % 2147483647; return seed / 2147483647; };
    const sphere = new THREE.SphereGeometry(1, 28, 20);

    function add(name, geometry, color, position = [0, 0, 0], scale = [1, 1, 1], options = {}) {
        const mesh = new THREE.Mesh(geometry, new THREE.MeshStandardMaterial({ color, roughness: 0.55, ...options }));
        mesh.position.set(...position);
        mesh.scale.set(...scale);
        mesh.userData.pick = name;
        mesh.userData.opacity = options.opacity ?? 1;
        (parts[name] ??= []).push(mesh);
        model.add(mesh);
        return mesh;
    }

    /** Oldingi-yuqori choragi ochiq sfera: hujayraning ichi ko'rinadi. */
    const shell = (radius) => new THREE.SphereGeometry(radius, 48, 32, Math.PI * 0.78, Math.PI * 1.42);
    const tube = (points, radius) => new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points.map((p) => new THREE.Vector3(...p))), 40, radius, 8);

    function mitochondrion(position, turn) {
        const body = add('mitochondria', new THREE.CapsuleGeometry(0.26, 0.55, 8, 18), 0xff8a4c, position, [1, 1, 1], { transparent: true, opacity: 0.62 });
        const crista = add('mitochondria', tube(Array.from({ length: 9 }, (_, i) => [i % 2 ? 0.17 : -0.17, -0.36 + i * 0.09, 0]), 0.035), 0xffe0b0, position);
        [body, crista].forEach((mesh) => mesh.rotation.set(turn, turn * 1.7, turn * 0.8));
    }

    function build() {
        if (model) dispose(model);
        model = new THREE.Group();
        parts = {};
        seed = 7;
        const plant = params.kind === 'plant';
        const shift = plant ? [1.35, 0.75, -0.5] : [0, 0, 0];
        const at = (x, y, z) => [x + shift[0], y + shift[1], z + shift[2]];

        if (plant) {
            const wall = add('wall', new THREE.BoxGeometry(6.6, 5.2, 4.6), 0x79c753, [0, 0, 0], [1, 1, 1], { transparent: true, opacity: 0.2, side: THREE.BackSide, depthWrite: false });
            const frame = new THREE.LineSegments(new THREE.EdgesGeometry(wall.geometry), new THREE.LineBasicMaterial({ color: 0x9be36f }));
            model.add(frame);
            add('membrane', new THREE.BoxGeometry(6.25, 4.85, 4.25), 0xffc36b, [0, 0, 0], [1, 1, 1], { transparent: true, opacity: 0.16, side: THREE.BackSide, depthWrite: false });
            add('vacuole', sphere, 0x6cc4ff, [-1.25, -0.35, 0], [1.6, 1.75, 1.35], { transparent: true, opacity: 0.5 });
            [[2.2, -1.5, 1.1], [0.7, -1.75, 1.2], [-2.3, 1.85, 0.9], [-0.7, 1.9, 1.1], [2.5, -0.6, -1.1], [-2.5, -1.85, 1.1]].forEach((position, i) => {
                const body = add('chloroplast', sphere, 0x3fae49, position, [0.55, 0.28, 0.36]);
                body.rotation.set(i * 0.5, i, i * 0.4);
            });
        } else {
            add('membrane', shell(3.05), 0xffa67a, [0, 0, 0], [1, 1, 1], { side: THREE.DoubleSide, transparent: true, opacity: 0.55 });
            [[-1.7, 1.45, 0.5], [1.75, -1.3, 0.8], [-0.6, -2.1, 1]].forEach((position) => add('lysosome', sphere, 0xb06be0, position, [0.27, 0.27, 0.27]));
        }

        add('nucleus', shell(1.05), 0x6f63e8, at(0, 0, 0), [1, 1, 1], { side: THREE.DoubleSide });
        add('nucleus', sphere, 0xffb3d1, at(0.1, 0.05, 0.1), [0.4, 0.4, 0.4]);
        for (let i = 0; i < 3; i++) {
            const radius = 1.32 + i * 0.24;
            const points = Array.from({ length: 14 }, (_, k) => {
                const angle = Math.PI * (0.72 + (k / 13) * 0.85);
                return at(Math.cos(angle) * radius, Math.sin(k * 1.4) * 0.16 - 0.1, Math.sin(angle) * radius * 0.9 + 0.35);
            });
            [-0.34, 0, 0.34].forEach((lift) => add('er', tube(points.map(([x, y, z]) => [x, y + lift, z]), 0.075), 0x3aa8c9));
            points.filter((_, k) => k % 2).forEach(([x, y, z]) => add('ribosome', sphere, 0xffe066, [x, y + 0.12, z + 0.08], [0.065, 0.065, 0.065]));
        }
        const golgi = plant ? [2.35, -0.55, 1.15] : [1.75, 0.55, 0.9];
        for (let i = 0; i < 5; i++) {
            const layer = add('golgi', new THREE.TorusGeometry(0.55 - i * 0.05, 0.075, 10, 30, Math.PI), 0xf5c542, [golgi[0], golgi[1] + i * 0.17 - 0.3, golgi[2]], [1, 1, 1.4]);
            layer.rotation.set(Math.PI / 2, 0, -0.6);
        }
        [[0.5, 0.25, 0.2], [0.62, -0.2, 0.1], [0.45, -0.42, 0.35]].forEach(([x, y, z]) => add('golgi', sphere, 0xf5c542, [golgi[0] + x, golgi[1] + y, golgi[2] + z], [0.1, 0.1, 0.1]));

        (plant ? [[2.45, 1.7, 0.9], [0.55, 1.75, 0.6], [1.35, -1.05, 1.3]] : [[-1.85, -0.9, 0.9], [0.75, -1.65, 1.1], [0.9, 1.8, 0.5], [-0.6, 1.95, 0.7]])
            .forEach((position, i) => mitochondrion(position, i * 0.9 + 0.5));
        for (let i = 0; i < 40; i++) {
            const angle = random() * Math.PI * 2;
            const radius = 1.9 + random() * 0.8;
            const position = plant ? [0.4 + random() * 2.5, -2 + random() * 4, 0.6 + random() * 1.2] : [Math.cos(angle) * radius, Math.sin(angle) * radius, 0.3 + random() * 0.8];
            add('ribosome', sphere, 0xffe066, position, [0.06, 0.06, 0.06]);
        }
        scene.add(model);
        highlight();
    }

    function highlight() {
        Object.entries(parts).forEach(([name, meshes]) => meshes.forEach((mesh) => {
            const active = name === params.part;
            const seeThrough = mesh.userData.opacity < 1;
            mesh.material.emissive.set(active ? mesh.material.color : 0x000000);
            mesh.material.emissiveIntensity = active ? 0.55 : 0;
            mesh.material.transparent = !active || seeThrough;
            mesh.material.opacity = active ? Math.max(mesh.userData.opacity, seeThrough ? 0.45 : 1) : mesh.userData.opacity * (seeThrough ? 0.8 : 0.5);
        }));
        info(optionLabel('part'), labels.info[params.part]);
    }
    build();

    return {
        change(id) { (id === 'kind' ? build : highlight)(); },
        pick(name) { set('part', name); highlight(); },
        step(dt) {
            clock += dt;
            model.rotation.y = Math.sin(clock * 0.35) * 0.28;
            const pulse = 0.45 + Math.sin(clock * 3.5) * 0.2;
            parts[params.part]?.forEach((mesh) => { mesh.material.emissiveIntensity = pulse; });
        },
    };
}
