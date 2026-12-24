/** Beruniy usuli: tog' balandligi va ufqning pasayish burchagidan Yer radiusini topish. Tog' va odam ko'rinishi uchun kattalashtirilgan. */
export default function biruni({ THREE, scene, view, atmosphere, planetMaterial, stars, bake, person, solid, metal, tube, sprite, V, params, readout, format, onFrame }) {
    const TRUE = 6371;
    const R = 3;
    stars();
    scene.add(new THREE.HemisphereLight(0xdfe9ff, 0x30384f, 1));
    const sun = new THREE.DirectionalLight(0xfff2dc, 2.8);
    sun.position.set(5, 8, 9);
    scene.add(sun);
    Object.assign(view, { distance: 6.2, theta: 0.12, phi: 1.42, min: 2.5, max: 18, fit: 1.3 });
    view.target.set(0.9, 2.3, 0);
    const globe = new THREE.Mesh(new THREE.SphereGeometry(R, 128, 80), planetMaterial('earth', 2.5));
    globe.rotation.set(0.7, 2.6, 0);
    scene.add(globe, atmosphere(R, 0x5fa8ff, null, 0.8));
    const peak = new THREE.ConeGeometry(0.62, 1, 90, 40, true);
    const p = peak.attributes.position;
    for (let i = 0; i < p.count; i++) { const [x, y, z] = [p.getX(i), p.getY(i), p.getZ(i)]; const a = Math.atan2(z, x); const down = 0.5 - y; const k = 1 + down * (0.22 * Math.sin(a * 5 + y * 3) + 0.14 * Math.sin(a * 11 + y * 7) + 0.07 * Math.sin(a * 23)); p.setXYZ(i, x * k, y - 0.03 * Math.sin(a * 9) * down, z * k); }
    peak.computeVertexNormals();
    const shades = new Float32Array(p.count * 3);
    for (let i = 0; i < p.count; i++) { const c = new THREE.Color(p.getY(i) > 0.18 + 0.06 * Math.sin(p.getX(i) * 40) ? 0xf4f7fb : p.getY(i) > -0.2 ? 0x7c6a58 : 0x5f7044); c.toArray(shades, i * 3); }
    peak.setAttribute('color', new THREE.BufferAttribute(shades, 3));
    const mountain = new THREE.Mesh(peak, new THREE.MeshStandardMaterial({ vertexColors: true, roughness: 0.95, bumpMap: bake('sand', 1, 1024), bumpScale: 5 }));
    const scholar = person({ robe: 0x2f6b8f, hat: 0xf5f1e6 });
    scholar.scale.multiplyScalar(0.24);
    scholar.rotation.y = Math.PI / 2;
    const brass = metal(0xd9a441);
    const astrolabe = new THREE.Group();
    astrolabe.add(new THREE.Mesh(new THREE.TorusGeometry(0.075, 0.011, 12, 40), brass), new THREE.Mesh(new THREE.CylinderGeometry(0.066, 0.066, 0.008, 40).rotateX(Math.PI / 2), brass));
    const pointer = tube(V(-0.1, 0, 0.012), V(0.1, 0, 0.012), 0.005, metal(0x3a2c1a));
    astrolabe.add(pointer);
    scene.add(solid(new THREE.Group().add(mountain, scholar, astrolabe)));

    const lines = {};
    const beam = (color) => { const mesh = new THREE.Mesh(new THREE.CylinderGeometry(0.014, 0.014, 1, 10), new THREE.MeshBasicMaterial({ color, toneMapped: false })); scene.add(mesh); return mesh; };
    Object.assign(lines, { level: beam(0x7fe3ff), sight: beam(0xffd15c), centre: beam(0xff7a7a), radius: beam(0xff7a7a) });
    const stretch = (mesh, a, b) => { mesh.position.copy(a).add(b).multiplyScalar(0.5); mesh.scale.y = a.distanceTo(b); mesh.quaternion.setFromUnitVectors(V(0, 1, 0), b.clone().sub(a).normalize()); };
    lines.centre.material.depthTest = lines.radius.material.depthTest = false;
    lines.centre.renderOrder = lines.radius.renderOrder = 5;
    const names = [['α', '#FFD15C'], ['h', '#FFFFFF'], ['R', '#FF9C9C'], ['90°', '#FF9C9C']].map(([text, color]) => { const label = sprite(text, { size: 0.3, color }); scene.add(label); return label; });
    const dot = new THREE.Mesh(new THREE.SphereGeometry(0.05, 20, 14), new THREE.MeshBasicMaterial({ color: 0xffd15c, toneMapped: false }));
    scene.add(dot);
    let tall = 0.5;
    const refresh = () => {
        const h = params.height / 1000;
        const dip = (Math.acos(TRUE / (TRUE + h)) * 180) / Math.PI;
        const measured = Math.max(1, dip * 60 + params.error);
        const cos = Math.cos((measured / 60) * (Math.PI / 180));
        const found = (h * cos) / (1 - cos);
        readout('dip', `${format(measured, 1)}′`);
        readout('horizon', `${format(Math.sqrt(2 * TRUE * h + h * h), 0)} km`);
        readout('radius', `${format(Math.round(found), 0)} km`);
        readout('miss', `${format(((found - TRUE) / TRUE) * 100, 1)} %`);
    };
    refresh();
    onFrame((dt) => {
        tall += (0.35 + (params.height / 3000) * 0.75 - tall) * (1 - Math.exp(-dt * 5));
        mountain.scale.set(0.8 + tall * 0.4, tall, 0.8 + tall * 0.4);
        mountain.position.y = R - 0.09 + tall / 2;
        const eye = V(0, R + tall + 0.26, 0);
        scholar.position.set(-0.02, R + tall - 0.12, 0);
        astrolabe.position.set(0.13, eye.y, 0.06);
        const angle = Math.acos(R / eye.y);
        const touch = V(Math.sin(angle) * R, Math.cos(angle) * R, 0);
        pointer.rotation.z = -angle;
        stretch(lines.level, eye, eye.clone().add(V(3.2, 0, 0)));
        stretch(lines.sight, eye, eye.clone().lerp(touch, 1.25));
        stretch(lines.centre, V(0, 0, 0), eye);
        stretch(lines.radius, V(0, 0, 0), touch);
        dot.position.copy(touch);
        names[0].position.copy(eye).add(V(1.05, -Math.tan(angle / 2) * 1.05, 0.1));
        names[1].position.set(-0.75, R + tall / 2, 0.3);
        names[2].position.copy(touch).multiplyScalar(0.72).add(V(0.25, 0, 0.2));
        names[3].position.copy(touch).multiplyScalar(0.93).add(V(-0.12, -0.05, 0.3));
    });
    return { change: refresh };
}
