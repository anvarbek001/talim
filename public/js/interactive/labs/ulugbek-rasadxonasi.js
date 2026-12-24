/** Ulug'bek rasadxonasi: meridian bo'ylab qurilgan ulkan yoy (radiusi 40 m) va tushdagi Quyosh nuri. Masshtab: 1 birlik = 10 m. */
export default function observatory({ THREE, scene, view, studio, solid, outdoors, brick, glaze, stone, box, tube, person, halo, V, params, labels, readout, format, onFrame }) {
    const LATITUDE = 39.68;
    const R = 4;
    const CENTRE = V(-2, 2.9, 0);
    const rad = Math.PI / 180;
    const sunlight = studio({ light: 3, environment: 0.45, reach: 7 });
    const lawn = outdoors({ ground: 0x8f7a50 });
    lawn.position.y = -1.85;
    Object.assign(view, { distance: 10.5, theta: 0.42, phi: 1.24, min: 4, max: 32 });
    view.target.set(0, 0.7, 0);

    /* Yer kesimi: yoyning pastki qismi 11 m chuqurlikdagi handaqda. */
    const soil = new THREE.Shape();
    soil.moveTo(-7, 0); soil.lineTo(-2.25, 0); soil.lineTo(-2.25, -1.18);
    for (let h = 90; h >= 46.2; h -= 2) soil.lineTo(CENTRE.x + (R + 0.08) * Math.cos(h * rad), CENTRE.y - (R + 0.08) * Math.sin(h * rad));
    soil.lineTo(0.8, 0); soil.lineTo(7, 0); soil.lineTo(7, -1.85); soil.lineTo(-7, -1.85); soil.closePath();
    const earth = stone(0x9a7446, { roughness: 1, bumpScale: 5 });
    const cutFace = stone(0x9a7446, { roughness: 1, bumpScale: 5 });
    const trench = new THREE.Mesh(new THREE.ExtrudeGeometry(soil, { depth: 0.7, bevelEnabled: false }), cutFace);
    trench.geometry.attributes.uv.array.forEach((value, i, all) => { all[i] = value / 3; });
    trench.position.z = -0.35;
    const behind = box(14, 1.85, 5, earth, [0, -0.925, -2.85]);
    const front = box(14, 1.85, 5, earth, [0, -0.925, 2.85]);

    const masonry = brick('#c99c66', [14, 5]);
    masonry.side = THREE.DoubleSide;
    const tiles = glaze([26, 1]);
    tiles.side = THREE.DoubleSide;
    const pale = stone(0xe6dcc6);
    const half = (sign) => {
        const group = new THREE.Group();
        const start = sign > 0 ? -Math.PI / 2 : Math.PI / 2;
        const shell = (r, h, y, material) => { const mesh = new THREE.Mesh(new THREE.CylinderGeometry(r, r, h, 72, 1, true, start, Math.PI), material); mesh.position.y = y; return mesh; };
        group.add(shell(2.4, 3, 1.5, masonry), shell(2.22, 3, 1.5, masonry), shell(2.43, 0.22, 2.86, tiles), shell(2.43, 0.12, 1.98, tiles), shell(2.43, 0.12, 1.02, tiles));
        [0.02, 1, 1.95, 3].forEach((y) => { const slab = new THREE.Mesh(new THREE.RingGeometry(y === 3 ? 1.9 : 1.5, 2.42, 60, 1, sign > 0 ? Math.PI : 0, Math.PI).rotateX(-Math.PI / 2), new THREE.MeshStandardMaterial({ color: 0xd9c7a2, side: THREE.DoubleSide, roughness: 0.9 })); slab.position.y = y; group.add(slab); });
        for (let k = 0; k < 9; k++) {
            const a = ((k + 0.5) / 9) * Math.PI * -sign;
            [0.45, 1.42, 2.36].forEach((y) => {
                const niche = new THREE.Shape();
                niche.moveTo(-0.17, -0.3); niche.lineTo(-0.17, 0.06); niche.quadraticCurveTo(-0.14, 0.24, 0, 0.32); niche.quadraticCurveTo(0.14, 0.24, 0.17, 0.06); niche.lineTo(0.17, -0.3);
                const window = new THREE.Mesh(new THREE.ShapeGeometry(niche), new THREE.MeshStandardMaterial({ color: 0x3a2a1c, roughness: 1, side: THREE.DoubleSide }));
                window.position.set(Math.cos(a) * 2.412, y, -Math.sin(a) * 2.412);
                window.rotation.y = a + Math.PI / 2;
                group.add(window);
            });
        }
        return group;
    };
    const far = half(-1);
    const near = half(1);

    /* Yoy: ikki marmar panjara va ular orasidagi zinapoya. */
    const arc = (from, to, r, thickness, depth, z, material) => {
        const shape = new THREE.Shape();
        for (let h = from; h <= to; h += 1) shape.lineTo(CENTRE.x + r * Math.cos(h * rad), CENTRE.y - r * Math.sin(h * rad));
        for (let h = to; h >= from; h -= 1) shape.lineTo(CENTRE.x + (r + thickness) * Math.cos(h * rad), CENTRE.y - (r + thickness) * Math.sin(h * rad));
        const mesh = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth, bevelEnabled: false }), material);
        mesh.position.z = z;
        return mesh;
    };
    const marble = new THREE.MeshPhysicalMaterial({ color: 0xf3efe6, roughness: 0.25, clearcoat: 0.6 });
    const rails = new THREE.Group();
    rails.add(arc(21, 90, R, 0.12, 0.09, 0.07, marble), arc(21, 90, R, 0.12, 0.09, -0.16, marble), arc(21, 90, R + 0.06, 0.1, 0.16, -0.08, pale), arc(21, 46, R + 0.12, 0.22, 0.34, -0.17, masonry));
    for (let h = 22; h <= 90; h += 2) {
        const mark = box(0.02, 0.012, h % 10 ? 0.09 : 0.3, new THREE.MeshStandardMaterial({ color: h % 10 ? 0x40505f : 0xb03030 }), [CENTRE.x + (R - 0.006) * Math.cos(h * rad), CENTRE.y - (R - 0.006) * Math.sin(h * rad), h % 10 ? 0.115 : 0]);
        mark.rotation.z = (90 - h) * rad;
        rails.add(mark);
    }
    const slit = box(0.2, 0.34, 0.5, stone(0x2a2018), [CENTRE.x - 0.02, CENTRE.y, 0]);
    const people = [[3.2, 0, -0.6, 0x2f6b8f], [3.5, 0, -0.9, 0x8f3b2f], [-0.4, 0, -0.9, 0x3b7a4a]].map(([x, y, z, robe]) => { const man = person({ robe, hat: 0xf2efe4 }); man.scale.multiplyScalar(0.13); man.position.set(x, y, z); return man; });
    scene.add(solid(new THREE.Group().add(trench, behind, front, far, near, rails, slit, ...people)));

    const sun = new THREE.Mesh(new THREE.SphereGeometry(0.5, 32, 20), new THREE.MeshBasicMaterial({ color: 0xfff3c4, toneMapped: false }));
    const shine = halo(0xffd27a, 4.5, 0.9);
    const glow = new THREE.MeshBasicMaterial({ color: 0xffe08a, transparent: true, opacity: 0.55, depthWrite: false, toneMapped: false });
    const ray = new THREE.Mesh(new THREE.CylinderGeometry(0.022, 0.03, 1, 12), glow);
    const spot = new THREE.Mesh(new THREE.SphereGeometry(0.07, 20, 14), new THREE.MeshBasicMaterial({ color: 0xffffff, toneMapped: false }));
    const flare = halo(0xffd27a, 0.8, 1);
    scene.add(sun, shine, ray, spot, flare);
    let altitude = 50;
    const place = () => {
        const way = V(-Math.cos(altitude * rad), Math.sin(altitude * rad), 0);
        sun.position.copy(CENTRE).addScaledVector(way, 11);
        shine.position.copy(sun.position);
        spot.position.copy(CENTRE).addScaledVector(way, -R + 0.02);
        flare.position.copy(spot.position);
        const from = CENTRE.clone().addScaledVector(way, 10.5);
        ray.position.copy(from).add(spot.position).multiplyScalar(0.5);
        ray.scale.y = from.distanceTo(spot.position);
        ray.quaternion.setFromUnitVectors(V(0, 1, 0), way);
        sunlight.position.copy(way).multiplyScalar(14).add(V(0, 0, 5));
    };
    const goal = () => 90 - LATITUDE + 23.5 * Math.sin(((params.day - 81) / 365.25) * 2 * Math.PI);
    const refresh = () => {
        front.visible = near.visible = !params.cut;
        const date = new Date(Date.UTC(2023, 0, params.day));
        readout('date', `${date.getUTCDate()} ${labels.months[date.getUTCMonth()]}`);
        readout('altitude', `${format(goal(), 1)}°`);
        readout('arc', `${format((90 - goal()) * rad * 40, 1)} m`);
        readout('degree', '≈ 70 cm');
    };
    refresh();
    altitude = goal();
    place();
    onFrame((dt) => { altitude += (goal() - altitude) * (1 - Math.exp(-dt * 5)); place(); });
    return { change: refresh };
}
