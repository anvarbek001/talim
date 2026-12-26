/** Teleskoplar: refraktor, reflektor, radio. */
export default ({ THREE, V, gallery, part, lathe, tube, glossy, metal, ball }) => {
    const glass = () => glossy(0xbfe4ff, { transparent: true, opacity: 0.55, depthWrite: false });
    const wall = () => glossy(0x5a6a9a, { transparent: true, opacity: 0.2, side: THREE.DoubleSide, depthWrite: false });
    const lens = (r, thick, x) => { const mesh = new THREE.Mesh(new THREE.SphereGeometry(r, 48, 32), glass()); mesh.scale.set(thick / r, 1, 1); mesh.position.x = x; return mesh; };
    const pipe = (r, x, length) => { const mesh = new THREE.Mesh(new THREE.CylinderGeometry(r, r, length, 48, 1, true).rotateZ(Math.PI / 2), wall()); mesh.position.x = x; return mesh; };
    /* Nur yo'li bo'ylab yuradigan donalar. */
    const rays = (group, paths, color) => {
        const curves = paths.map((points) => { const path = new THREE.CurvePath(); points.slice(1).forEach((p, i) => { path.add(new THREE.LineCurve3(V(...points[i]), V(...p))); group.add(tube(V(...points[i]), V(...p), 0.018, new THREE.MeshBasicMaterial({ color, transparent: true, opacity: 0.6 }), 8)); }); return path; });
        const dots = curves.flatMap((curve) => [0, 0.25, 0.5, 0.75].map((phase) => { const dot = ball(0.055, color, [0, 0, 0], [1, 1, 1], { emissive: color, emissiveIntensity: 0.8 }); group.add(dot); return { curve, phase, dot }; }));
        group.userData.step = (dt, time) => dots.forEach(({ curve, phase, dot }) => dot.position.copy(curve.getPointAt((time * 0.18 + phase) % 1)));
    };
    return gallery({
        refractor: () => {
            const group = new THREE.Group();
            group.add(pipe(1.15, -1.2, 5.2), pipe(0.45, 2.6, 2.4));
            part(group, 'obyektiv', lens(1.1, 0.24, -3.4), [-3.4, 2.2, 0], [-3.4, 1, 0]);
            part(group, 'okulyar', lens(0.42, 0.16, 3.3), [3.3, 1.6, 0], [3.3, 0.35, 0]);
            rays(group, [0.9, 0.45, -0.45, -0.9].map((y) => [[-6, y, 0], [-3.4, y, 0], [2.2, 0, 0], [3.3, -y * 0.196, 0], [5, -y * 0.196, 0]]), 0xffd15c);
            return group;
        },
        reflector: () => {
            const group = new THREE.Group();
            group.add(pipe(1.4, 0.2, 6.6));
            const mirror = lathe(Array.from({ length: 20 }, (_, i) => [(i / 19) * 1.3 + 0.001, ((i / 19) * 1.3) ** 2 * 0.05]), metal(0xdfe8f6, { roughness: 0.06, side: THREE.DoubleSide }), 64);
            mirror.rotation.z = Math.PI / 2;
            mirror.position.x = 3.3;
            part(group, 'kozgu', mirror, [3.6, 2.4, 0], [3.3, 1.1, 0]);
            const flat = new THREE.Mesh(new THREE.CylinderGeometry(0.34, 0.34, 0.05, 40), metal(0xdfe8f6, { roughness: 0.06 }));
            flat.rotation.z = Math.PI / 4;
            flat.position.set(-1.5, 0, 0);
            part(group, 'yassi', flat, [-2.4, -2.3, 0], [-1.5, -0.1, 0]);
            const eye = lens(0.3, 0.13, 0);
            eye.rotation.z = Math.PI / 2;
            eye.position.set(-1.5, 2, 0);
            part(group, 'okulyar', eye, [-3.2, 2.5, 0], [-1.6, 2, 0]);
            rays(group, [1.1, 0.7, -0.7, -1.1].map((y) => [[-5.4, y, 0], [3.25 - y * y * 0.05, y, 0], [-1.5 + y * 0.18, y * 0.2, 0], [-1.5, 1.4, 0], [-1.5 - y * 0.12, 2, 0], [-1.5 - y * 0.12, 3.6, 0]]), 0xffd15c);
            return group;
        },
        radio: () => {
            const group = new THREE.Group();
            const dish = new THREE.Group();
            const bowl = lathe(Array.from({ length: 24 }, (_, i) => [(i / 23) * 2.6 + 0.001, ((i / 23) * 2.6) ** 2 * 0.13]), metal(0xe6ebf6, { roughness: 0.45, side: THREE.DoubleSide }), 72);
            part(dish, 'kozgu', bowl, [3.4, 0.6, 0], [2.3, 0.7, 0]);
            const focus = 1 / (4 * 0.13);
            part(dish, 'qabul', ball(0.2, 0xff6b6b, [0, focus, 0]), [-2.4, 2.6, 0], [-0.1, focus, 0]);
            [0, 2.09, 4.19].forEach((a) => dish.add(tube(V(Math.cos(a) * 1.9, 0.47, Math.sin(a) * 1.9), V(0, focus, 0), 0.03, metal())));
            const waves = new THREE.Group();
            rays(waves, [-2.2, -1.3, 1.3, 2.2].map((x) => [[x, 4.6, 0], [x, x * x * 0.13, 0], [0, focus, 0]]), 0x5fd3ff);
            dish.add(waves);
            dish.rotation.z = -0.35;
            group.add(dish, tube(V(0, -3, 0), V(0, -0.1, 0), 0.22, metal(0x8a93ab)), new THREE.Mesh(new THREE.CylinderGeometry(1, 1.3, 0.4, 40).translate(0, -3, 0), metal(0x6d7690)));
            group.userData.step = (dt, time) => { waves.userData.step(dt, time); dish.rotation.y = Math.sin(time * 0.25) * 0.6; };
            return group;
        },
    }, { camera: { distance: 11.5, theta: 0.25, phi: 1.3 } });
};
