/** Quyosh sistemasi: aylanish davrlari haqiqiy, o'lcham va masofalar qisqartirilgan. */
export default function solarSystem({ THREE, scene, view, params, labels, readout, format, sprite, set, optionLabel }) {
    /** Diametr (km), masofa (mln km), yil (kun), o'z o'qi atrofida aylanish (soat, manfiy — teskari), harorat (°C). */
    const PLANETS = {
        mercury: { color: 0xb0a295, diameter: 4879, distance: 57.9, year: 88, spin: 1407.6, temperature: 167, radius: 0.24 },
        venus: { color: 0xe8c27a, diameter: 12104, distance: 108.2, year: 224.7, spin: -5832.5, temperature: 464, radius: 0.38 },
        earth: { color: 0x4d8fe8, diameter: 12756, distance: 149.6, year: 365.25, spin: 23.93, temperature: 15, radius: 0.4 },
        mars: { color: 0xd8653a, diameter: 6792, distance: 228, year: 687, spin: 24.62, temperature: -65, radius: 0.3 },
        jupiter: { color: 0xd9a878, diameter: 142984, distance: 778.5, year: 4331, spin: 9.93, temperature: -110, radius: 1.05 },
        saturn: { color: 0xe6cf95, diameter: 120536, distance: 1432, year: 10747, spin: 10.66, temperature: -140, radius: 0.9 },
        uranus: { color: 0x8fdbe0, diameter: 51118, distance: 2867, year: 30589, spin: -17.24, temperature: -195, radius: 0.65 },
        neptune: { color: 0x4a6df0, diameter: 49528, distance: 4515, year: 59800, spin: 16.11, temperature: -200, radius: 0.62 },
    };
    view.distance = 34;
    view.phi = 1.0;
    view.min = 2.5;
    view.max = 60;
    view.fit = 1.6;
    scene.add(new THREE.AmbientLight(0xffffff, 1.1));
    scene.add(new THREE.PointLight(0xfff1d6, 3.2, 0, 0));
    const sphere = new THREE.SphereGeometry(1, 40, 28);

    const sun = new THREE.Mesh(sphere, new THREE.MeshBasicMaterial({ color: 0xffc93c }));
    sun.scale.setScalar(1.5);
    sun.userData.pick = 'none';
    scene.add(sun);
    [1.75, 2.1].forEach((size, i) => {
        const glow = new THREE.Mesh(sphere, new THREE.MeshBasicMaterial({ color: 0xff9d2e, transparent: true, opacity: 0.2 - i * 0.1, depthWrite: false }));
        glow.scale.setScalar(size);
        scene.add(glow);
    });
    const sunName = sprite(labels.sun, { size: 0.9 });
    sunName.position.y = 2.6;
    scene.add(sunName);

    const stars = new Float32Array(1500);
    for (let i = 0; i < stars.length; i += 3) {
        const direction = new THREE.Vector3().randomDirection().multiplyScalar(150);
        stars.set([direction.x, direction.y, direction.z], i);
    }
    const sky = new THREE.BufferGeometry();
    sky.setAttribute('position', new THREE.BufferAttribute(stars, 3));
    scene.add(new THREE.Points(sky, new THREE.PointsMaterial({ color: 0xaab6e8, size: 0.5 })));

    /** Gaz gigantlari uchun yo'l-yo'l sirt. */
    function stripes(color, strength) {
        const board = document.createElement('canvas');
        board.width = 8;
        board.height = 128;
        const context = board.getContext('2d');
        for (let y = 0; y < 128; y++) {
            const shade = Math.sin(y * 0.33) * 0.6 + Math.sin(y * 0.12 + 1) * 0.4;
            context.fillStyle = `#${new THREE.Color(color).offsetHSL(0, 0, shade * strength).getHexString()}`;
            context.fillRect(0, y, 8, 1);
        }
        const texture = new THREE.CanvasTexture(board);
        texture.colorSpace = THREE.SRGBColorSpace;
        return texture;
    }

    const orbitLines = [];
    const bodies = Object.entries(PLANETS).map(([id, data], index) => {
        const orbit = 2.7 + index * 1.75 + (index > 3 ? 0.9 + (index - 4) * 0.55 : 0);
        const giant = index > 3;
        const material = new THREE.MeshStandardMaterial(giant ? { map: stripes(data.color, index < 6 ? 0.08 : 0.02), roughness: 0.8 } : { color: data.color, roughness: 0.85 });
        const group = new THREE.Group();
        const mesh = new THREE.Mesh(sphere, material);
        mesh.scale.setScalar(data.radius);
        mesh.userData.pick = id;
        group.add(mesh);
        if (id === 'saturn') {
            const ring = new THREE.Mesh(new THREE.RingGeometry(1.2, 1.95, 72), new THREE.MeshBasicMaterial({ color: 0xcdb987, side: THREE.DoubleSide, transparent: true, opacity: 0.75 }));
            ring.rotation.set(Math.PI / 2 - 0.45, 0, 0);
            ring.userData.pick = id;
            group.add(ring);
        }
        const name = sprite(optionLabel('planet', id), { size: 0.75 });
        name.position.y = data.radius + 0.65;
        group.add(name);
        scene.add(group);

        const points = Array.from({ length: 129 }, (_, i) => new THREE.Vector3(Math.cos((i / 64) * Math.PI) * orbit, 0, Math.sin((i / 64) * Math.PI) * orbit));
        const path = new THREE.Line(new THREE.BufferGeometry().setFromPoints(points), new THREE.LineBasicMaterial({ color: 0x5b689c }));
        orbitLines.push(path);
        scene.add(path);
        return { id, data, orbit, group, mesh, path, start: index * 2.4 };
    });

    let days = 0;
    const origin = new THREE.Vector3();

    function place() {
        bodies.forEach((body) => {
            const angle = body.start + (days / body.data.year) * Math.PI * 2;
            body.group.position.set(Math.cos(angle) * body.orbit, 0, -Math.sin(angle) * body.orbit);
        });
        const chosen = bodies.find((body) => body.id === params.planet);
        view.target.lerp(chosen ? chosen.group.position : origin, 1);
        readout('elapsed', days < 730 ? `${format(days, 0)} ${labels.days}` : `${format(days / 365.25, 1)} ${labels.years}`);
    }

    function describe() {
        const planet = PLANETS[params.planet];
        const number = (value) => value.toLocaleString('ru-RU').replace(/,/g, '.');
        readout('diameter', planet ? `${number(planet.diameter)} ${labels.km}` : '—');
        readout('distance', planet ? `${number(planet.distance)} ${labels.mln}` : '—');
        readout('year', planet ? (planet.year < 700 ? `${format(planet.year, 0)} ${labels.days}` : `${format(planet.year / 365.25, 1)} ${labels.years}`) : '—');
        const spin = planet && Math.abs(planet.spin);
        readout('day', planet ? (spin < 100 ? `${format(spin, 1)} ${labels.hours}` : `${format(spin / 24, 0)} ${labels.days}`) : '—');
        readout('temperature', planet ? `${format(planet.temperature, 0)} °C` : '—');
        bodies.forEach((body) => body.path.material.color.set(body.id === params.planet ? 0xffd15c : 0x5b689c));
    }

    function change(id) {
        orbitLines.forEach((path) => { path.visible = params.orbits; });
        if (id === 'planet') {
            view.distance = params.planet === 'none' ? 34 : PLANETS[params.planet].radius * 7 + 4;
        }
        describe();
        place();
    }
    change();

    return {
        change,
        pick(id) { set('planet', id); change('planet'); },
        step(dt) {
            days += dt * params.speed;
            bodies.forEach((body) => { body.mesh.rotation.y += dt * Math.sign(body.data.spin) * (Math.abs(body.data.spin) < 100 ? 0.8 : 0.08); });
            place();
        },
    };
}
