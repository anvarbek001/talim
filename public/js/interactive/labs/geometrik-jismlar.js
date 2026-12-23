/** Geometrik jismlar: 3D ko'rinish, hajm va to'la sirt. O'lchamlar santimetrda. */
export default function solids({ THREE, scene, view, params, readout, format, sprite, dispose, colors }) {
    view.distance = 13;
    view.phi = 1.2;
    scene.add(new THREE.AmbientLight(0xffffff, 1.5));
    const light = new THREE.DirectionalLight(0xffffff, 2.4);
    light.position.set(5, 9, 7);
    scene.add(light);
    let group = null;

    const PI = Math.PI;
    const shapes = {
        cube: ({ a }) => ({ geometry: new THREE.BoxGeometry(a, a, a), height: a, base: a, volume: a ** 3, area: 6 * a * a, formulas: ['V = a³', 'S = 6a²'], names: [['a', 0, -a / 2, a / 2], ['a', a / 2, 0, a / 2]] }),
        box: ({ a, b, h }) => ({ geometry: new THREE.BoxGeometry(a, h, b), height: h, volume: a * b * h, area: 2 * (a * b + a * h + b * h), formulas: ['V = a · b · h', 'S = 2(ab + ah + bh)'], names: [['a', 0, -h / 2, b / 2], ['b', a / 2, -h / 2, 0], ['h', a / 2, 0, b / 2]] }),
        cylinder: ({ r, h }) => ({ geometry: new THREE.CylinderGeometry(r, r, h, 64), height: h, volume: PI * r * r * h, area: 2 * PI * r * (r + h), formulas: ['V = πr²h', 'S = 2πr(r + h)'], names: [['r', r / 2, -h / 2, 0], ['h', 0, 0, 0]], radius: r, axis: true }),
        cone: ({ r, h }) => ({ geometry: new THREE.ConeGeometry(r, h, 64), height: h, volume: (PI * r * r * h) / 3, area: PI * r * (r + Math.hypot(r, h)), formulas: ['V = πr²h / 3', 'S = πr(r + l)'], names: [['r', r / 2, -h / 2, 0], ['h', 0, 0, 0], ['l', -r / 2, 0, 0]], radius: r, axis: true }),
        sphere: ({ r }) => ({ geometry: new THREE.SphereGeometry(r, 48, 32), height: 2 * r, volume: (4 / 3) * PI * r ** 3, area: 4 * PI * r * r, formulas: ['V = 4πr³ / 3', 'S = 4πr²'], names: [['r', r / 2, 0, 0]], radius: r, centered: true }),
        pyramid: ({ a, h }) => {
            const geometry = new THREE.ConeGeometry(a / Math.SQRT2, h, 4, 1);
            geometry.rotateY(PI / 4);
            return { geometry, height: h, volume: (a * a * h) / 3, area: a * a + 2 * a * Math.hypot(a / 2, h), formulas: ['V = a²h / 3', 'S = a² + 2al'], names: [['a', 0, -h / 2, a / 2], ['h', 0, 0, 0]], axis: true };
        },
    };

    const segment = (from, to, color) => new THREE.Line(new THREE.BufferGeometry().setFromPoints([from, to].map((p) => new THREE.Vector3(...p))), new THREE.LineBasicMaterial({ color, depthTest: false, transparent: true }));

    function build() {
        const angle = group?.rotation.y ?? 0;
        if (group) dispose(group);
        const shape = shapes[params.shape](params);
        group = new THREE.Group();
        group.rotation.y = angle;
        group.add(new THREE.Mesh(shape.geometry, new THREE.MeshStandardMaterial({
            color: 0x6f7dff, roughness: 0.4, side: THREE.DoubleSide, flatShading: params.shape === 'pyramid',
            transparent: params.transparent, opacity: params.transparent ? 0.42 : 1, depthWrite: !params.transparent,
        })));
        group.add(new THREE.LineSegments(new THREE.EdgesGeometry(shape.geometry, 25), new THREE.LineBasicMaterial({ color: 0xe8ecff })));
        const y = shape.centered ? 0 : -shape.height / 2;
        if (shape.radius) group.add(segment([0, y, 0], [shape.radius, y, 0], colors.yellow));
        if (shape.axis) group.add(segment([0, -shape.height / 2, 0], [0, shape.height / 2, 0], colors.yellow));
        if (params.shape === 'sphere') {
            const ring = new THREE.Mesh(new THREE.TorusGeometry(shape.radius, 0.015, 6, 96), new THREE.MeshBasicMaterial({ color: 0xe8ecff }));
            ring.rotation.x = PI / 2;
            group.add(ring);
        }
        shape.names.forEach(([name, ...position]) => {
            const label = sprite(`${name} = ${format({ l: Math.hypot(params.r, params.h) }[name] ?? params[name])}`, { color: colors.yellow, size: 0.6 });
            label.position.set(...position).multiplyScalar(1.08);
            label.position.y += 0.3;
            group.add(label);
        });
        scene.add(group);
        readout('volumeFormula', shape.formulas[0]);
        readout('volume', `${format(shape.volume)} cm³`);
        readout('areaFormula', shape.formulas[1]);
        readout('area', `${format(shape.area)} cm²`);
    }
    build();

    return { change: build, step(dt) { group.rotation.y += dt * 0.25; } };
}
