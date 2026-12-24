/** Quyosh sistemasi: aylanish davrlari haqiqiy, o'lcham va masofalar qisqartirilgan. */
export default function solarSystem({ THREE, scene, view, stars, sun: makeSun, planetMaterial, earth, atmosphere, saturnRing, photo, params, labels, readout, format, sprite, set, optionLabel }) {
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
    scene.add(new THREE.AmbientLight(0xb8c4ff, 0.4));
    scene.add(new THREE.PointLight(0xfff1d6, 4, 0, 0));
    const sphere = new THREE.SphereGeometry(1, 72, 48);

    const sun = makeSun(1.5);
    sun.children[0].userData.pick = 'none';
    scene.add(sun);
    stars();
    const sunName = sprite(labels.sun, { size: 0.9 });
    sunName.position.y = 2.6;
    scene.add(sunName);

    /** O'z o'qining og'ishi (gradus), havo rangi va relyef kuchi. */
    const LOOK = { mercury: [0, null, 3], venus: [177, 0xffe0a0, 0], earth: [23.4, 0x5fa8ff, 0], mars: [25, 0xe8a27a, 3], jupiter: [3, 0xe8c8a0, 0], saturn: [26.7, 0xf0dca8, 0], uranus: [97.8, 0xa8f0f5, 0], neptune: [28, 0x6a90ff, 0] };

    const origin = new THREE.Vector3();
    const orbitLines = [];
    const bodies = Object.entries(PLANETS).map(([id, data], index) => {
        const orbit = 2.7 + index * 1.75 + (index > 3 ? 0.9 + (index - 4) * 0.55 : 0);
        const [lean, air, relief] = LOOK[id];
        const group = new THREE.Group();
        const tilt = new THREE.Group();
        tilt.rotation.z = -lean * Math.PI / 180;
        const mesh = id === 'earth' ? earth(1) : new THREE.Mesh(sphere, planetMaterial(id, relief));
        mesh.scale.setScalar(data.radius);
        mesh.traverse((part) => { part.userData.pick = id; });
        tilt.add(mesh);
        group.add(tilt);
        if (air) group.add(atmosphere(data.radius, air, origin, id === 'earth' ? 1 : 0.55));
        if (id === 'saturn') {
            const ring = saturnRing(data.radius);
            ring.userData.pick = id;
            tilt.add(ring);
        }
        const name = sprite(optionLabel('planet', id), { size: 0.75 });
        name.position.y = data.radius + 0.65;
        group.add(name);
        scene.add(group);

        const points = Array.from({ length: 129 }, (_, i) => new THREE.Vector3(Math.cos((i / 64) * Math.PI) * orbit, 0, Math.sin((i / 64) * Math.PI) * orbit));
        const path = new THREE.Line(new THREE.BufferGeometry().setFromPoints(points), new THREE.LineBasicMaterial({ color: 0x5b689c }));
        orbitLines.push(path);
        scene.add(path);
        return { id, data, orbit, group, mesh, path, name, size: name.scale.clone(), start: index * 2.4 };
    });

    /* Oy: masofasi qisqartirilgan, davri haqiqiy. Doim bir tomoni bilan Yerga qaraydi. */
    const moon = new THREE.Mesh(sphere, new THREE.MeshStandardMaterial({ color: photo('moon') ? 0xffffff : 0x9a958e, map: photo('moon'), roughness: 1 }));
    moon.scale.setScalar(0.109);
    moon.userData.pick = 'earth';
    bodies.find((body) => body.id === 'earth').group.add(moon);

    let days = 0;
    let followed = null;
    function place() {
        bodies.forEach((body) => {
            const angle = body.start + (days / body.data.year) * Math.PI * 2;
            body.group.position.set(Math.cos(angle) * body.orbit, 0, -Math.sin(angle) * body.orbit);
        });
        const phase = 0.6 + (days / 27.32) * Math.PI * 2;
        moon.position.set(Math.cos(phase) * 0.72, Math.sin(phase) * 0.06, -Math.sin(phase) * 0.72);
        moon.rotation.y = phase + Math.PI;
        const chosen = bodies.find((body) => body.id === params.planet);
        view.target.copy(chosen ? chosen.group.position : origin);
        /* Kamera sayyora bilan birga aylanadi, shunda uning yoritilgan tomoni ko'rinib turadi. */
        const angle = chosen ? (days / chosen.data.year) * Math.PI * 2 : 0;
        if (chosen && followed?.id === chosen.id) view.theta += angle - followed.angle;
        followed = chosen ? { id: chosen.id, angle } : null;
        bodies.forEach((body) => {
            const near = chosen ? Math.min(1, view.distance / 14) : 1;
            body.name.scale.copy(body.size).multiplyScalar(near);
            body.name.position.y = body.data.radius * (chosen ? 1.15 : 1) + 0.65 * near;
        });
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
            view.distance = params.planet === 'none' ? 34 : PLANETS[params.planet].radius * 5.5 + 2;
            place();
            /* Kamera sayyoraning yoritilgan tomoniga o'tadi. */
            const chosen = bodies.find((body) => body.id === params.planet)?.group.position;
            if (chosen) view.theta = Math.atan2(-chosen.x, -chosen.z) + 0.7;
        }
        describe();
        place();
    }
    change('planet');

    return {
        change,
        pick(id) { set('planet', id); change('planet'); },
        step(dt) {
            days += dt * params.speed;
            bodies.forEach((body) => { body.mesh.rotation.y += dt *  (Math.abs(body.data.spin) < 100 ? 0.8 : 0.08); });
            place();
        },
    };
}
