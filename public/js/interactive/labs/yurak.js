/** Yurak sikli: 3D yurak, to'rt bo'lma, klapanlar, qon yo'li va EKG. Bemor tomoshabinga qarab turibdi. */
export default function heart({ THREE, scene, view, studio, solid, bake, params, labels, readout, format, sprite, colors, line, circle, text }) {
    /** Sikl ulushlari: bo'lmachalar qisqarishi 0–0.13, qorinchalar 0.13–0.5, bo'shashish 0.5–1. */
    const ATRIA_END = 0.13;
    const VENTRICLES_END = 0.5;
    const BLUE = 0x3f63d8;
    const RED = 0xd8283a;
    let phase = 0;
    Object.assign(view, { distance: 13, theta: 0.18, phi: 1.42, min: 5, max: 24, fit: 1.25 });
    view.target.set(0.1, 0.35, 0);
    studio({ light: 2.5, reach: 6 });
    const V = (...p) => new THREE.Vector3(...p);
    const bump = (from, to) => (phase < from || phase > to ? 0 : Math.sin(((phase - from) / (to - from)) * Math.PI));

    /* Bo'shliqlar: markaz, yarim o'qlar, z o'qi atrofida og'ish, devor qalinligi. Chap qorincha devori eng qalin. */
    const CHAMBERS = {
        ra: { at: [-1.6, 1.62], size: [0.9, 0.86, 0.85], tilt: 0, wall: 0.15, color: 0x5a3560 },
        la: { at: [1.12, 1.68], size: [0.86, 0.7, 0.8], tilt: 0, wall: 0.15, color: 0xa02a38 },
        rv: { at: [-1.02, -0.62], size: [0.82, 1.4, 0.9], tilt: 0.24, wall: 0.24, color: 0x5a3560 },
        lv: { at: [1.02, -0.8], size: [0.74, 1.62, 0.8], tilt: 0.24, wall: 0.56, color: 0xa02a38 },
    };
    const inside = (chamber, x, y, z, grow) => {
        const [dx, dy] = [x - chamber.at[0], y - chamber.at[1]];
        const [cos, sin] = [Math.cos(chamber.tilt), Math.sin(chamber.tilt)];
        const [a, b, c] = chamber.size.map((size) => size + grow);
        return (Math.hypot((dx * cos + dy * sin) / a, (-dx * sin + dy * cos) / b, z / c) - 1) * Math.min(a, b, c);
    };
    /** Yurakning tashqi sirti — bo'shliqlar devorlarining silliq qo'shilmasi. */
    const field = (x, y, z) => {
        const k = 4;
        return -Math.log(Object.values(CHAMBERS).reduce((sum, chamber) => sum + Math.exp(-k * inside(chamber, x, y, z, chamber.wall)), 0)) / k;
    };
    const CENTER = V(-0.15, 0.75, 0);
    function surface(direction) {
        let [near, far] = [0, 5];
        for (let i = 0; i < 18; i++) {
            const middle = (near + far) / 2;
            const p = direction.clone().multiplyScalar(middle).add(CENTER);
            if (field(p.x, p.y, p.z) < 0) near = middle; else far = middle;
        }
        return direction.clone().multiplyScalar(near).add(CENTER);
    }
    const squeeze = { atria: 0, ventricles: 0 };
    /** Qisqarish: nuqta qaysi bo'lma tomonda bo'lsa, o'sha markazga tortiladi. */
    const pulse = (p, amount) => {
        const low = Math.min(1, Math.max(0, (1 - p.y) / 0.9));
        const k = 1 - amount * (squeeze.ventricles * low + squeeze.atria * (1 - low));
        return [p.x * k, 1 + (p.y - 1) * k, p.z * k];
    };

    const cutPlane = new THREE.Plane(V(0, 0, -1), 0);
    const flesh = (color, options = {}) => new THREE.MeshPhysicalMaterial({ color, roughness: 0.42, clearcoat: 0.85, clearcoatRoughness: 0.22, bumpMap: bake('sand', 1, 1024), bumpScale: 2.5, ...options });

    /* Tashqi mushak: yog' qatlami egatlarda sarg'ayadi. */
    const muscleGeometry = new THREE.SphereGeometry(1, 96, 72);
    const base = [];
    const tints = [];
    const fat = new THREE.Color(0xe2b368);
    for (let i = 0; i < muscleGeometry.attributes.position.count; i++) {
        const p = surface(V().fromBufferAttribute(muscleGeometry.attributes.position, i).normalize());
        base.push(p);
        const wave = Math.sin(p.x * 7 + p.y * 3) * Math.sin(p.y * 9 - p.z * 4) * 0.5 + Math.sin(p.x * 17 - p.y * 13 + p.z * 11) * 0.25;
        const groove = Math.exp(-(((p.y - 0.92 + p.x * 0.05) / 0.2) ** 2)) + 0.8 * Math.exp(-(((p.x + 0.12 - (0.6 - p.y) * 0.2) / 0.16) ** 2)) * (p.y < 1 ? 1 : 0);
        const tint = new THREE.Color(p.y > 1 ? 0x8a3038 : 0x8e2a2c).lerp(fat, Math.min(0.85, Math.max(0, groove * (0.55 + wave * 0.6)))).multiplyScalar(1 + wave * 0.12);
        tints.push(tint.r, tint.g, tint.b);
    }
    base.forEach((p, i) => p.toArray(muscleGeometry.attributes.position.array, i * 3));
    muscleGeometry.setAttribute('color', new THREE.Float32BufferAttribute(tints, 3));
    muscleGeometry.computeVertexNormals();
    const muscle = new THREE.Mesh(muscleGeometry, flesh(0xffffff, { vertexColors: true }));
    scene.add(muscle);

    /* Toj arteriyalari va venalari: sirt bo'ylab shoxlangan. */
    const coronary = new THREE.Group();
    const branch = (points, radius, color) => coronary.add(new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points.map(([x, y, z]) => { const direction = V(x, y, z).sub(CENTER).normalize(); return surface(direction).addScaledVector(direction, radius * 0.4); })), 60, radius, 10), flesh(color, { bumpScale: 0 })));
    [[-0.05, 0.9, 2], [0, 0.4, 2], [0.12, -0.2, 2], [0.28, -0.9, 2], [0.5, -1.6, 1.6], [0.9, -2.4, 1]].every((_, i, all) => (i ? true : (branch(all, 0.065, 0xc21f2c), branch(all.map(([x, y, z]) => [x + 0.17, y, z]), 0.05, 0x43508f), true)));
    [[[0.12, -0.2, 2], [0.6, -0.5, 1.8], [1.1, -1, 1.4], [1.6, -1.5, 0.8]], [[0.03, 0.3, 2], [0.7, 0.2, 1.7], [1.3, -0.2, 1.3], [1.9, -0.7, 0.6]], [[0.28, -0.9, 2], [-0.2, -1.3, 1.7], [-0.6, -1.5, 1.3]]].forEach((points) => branch(points, 0.04, 0xc21f2c));
    branch([[-0.3, 1, 2], [-0.9, 0.85, 1.6], [-1.6, 0.7, 1], [-2.1, 0.4, 0.2]], 0.06, 0xc21f2c);
    [[[-0.9, 0.85, 1.6], [-0.8, 0.2, 1.8], [-0.9, -0.5, 1.7]], [[-1.6, 0.7, 1], [-1.7, 0, 1], [-1.5, -0.8, 1]]].forEach((points) => branch(points, 0.038, 0xc21f2c));
    scene.add(coronary);

    /* Kesim yuzasi: tashqi chiziq ichida to'rtta teshik. */
    const outline = Array.from({ length: 140 }, (_, i) => surface(V(Math.cos((i / 70) * Math.PI), Math.sin((i / 70) * Math.PI), 0)));
    const cap = new THREE.Mesh(new THREE.BufferGeometry(), flesh(0xffffff, { map: bake('fibres', 0, 512), bumpScale: 0, roughness: 0.55, clearcoat: 0.45 }));
    scene.add(cap);
    const cavities = Object.fromEntries(Object.entries(CHAMBERS).map(([id, chamber]) => {
        const mesh = new THREE.Mesh(new THREE.SphereGeometry(1, 56, 40), flesh(chamber.color, { side: THREE.BackSide, clippingPlanes: [cutPlane], bumpMap: bake('fibres', 1, 512), bumpScale: 9, clearcoat: 0.25, roughness: 0.6 }));
        mesh.position.set(...chamber.at, 0);
        mesh.rotation.z = chamber.tilt;
        scene.add(mesh);
        return [id, mesh];
    }));
    const cavityScale = (id) => 1 - (id === 'ra' || id === 'la' ? squeeze.atria * 0.2 : squeeze.ventricles * 0.24);

    function slice() {
        const shape = new THREE.Shape(outline.map((p) => new THREE.Vector2(...pulse(p, 0.05))));
        Object.entries(CHAMBERS).forEach(([id, { at, size, tilt }]) => {
            const k = cavityScale(id);
            shape.holes.push(new THREE.Path().absellipse(...at, size[0] * k, size[1] * k, 0, Math.PI * 2, true, tilt));
        });
        cap.geometry.dispose();
        cap.geometry = new THREE.ShapeGeometry(shape, 28);
        const { uv } = cap.geometry.attributes;
        for (let i = 0; i < uv.count; i++) uv.setXY(i, uv.getX(i) * 0.3, 0.5 + uv.getY(i) * 0.12);
    }

    /* Katta tomirlar. */
    const vessels = [];
    const vessel = (points, radius, color) => {
        const mesh = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points.map((p) => V(...p))), 90, radius, 28), flesh(color, { side: THREE.DoubleSide, bumpScale: 1 }));
        vessels.push(mesh);
        scene.add(mesh);
    };
    const AORTA = [[0.5, 0.5, 0.05], [0.12, 1.3, 0.1], [-0.35, 2.3, 0.05], [-0.25, 3.35, -0.1], [0.55, 3.85, -0.45], [1.2, 3.3, -0.95], [1.3, 2.2, -1.25], [1.25, 0, -1.35], [1.2, -3.1, -1.3]];
    const TRUNK = [[-0.55, 0.45, 0.25], [-0.2, 1.2, 0.62], [0.2, 2, 0.62], [0.6, 2.65, 0.25]];
    vessel(AORTA, 0.36, 0xc93a42);
    [[[-0.2, 3.5, -0.1], [-0.5, 4, -0.1], [-0.7, 4.7, -0.1]], [[0.25, 3.85, -0.3], [0.2, 4.3, -0.3], [0.2, 4.8, -0.3]], [[0.65, 3.85, -0.5], [0.85, 4.3, -0.5], [1, 4.75, -0.5]]].forEach((points) => vessel(points, 0.15, 0xc93a42));
    vessel(TRUNK, 0.36, 0x4c66c8);
    vessel([[0.5, 2.5, 0.35], [1.2, 2.85, 0.05], [2.1, 2.8, -0.2], [3, 2.95, -0.3]], 0.24, 0x4c66c8);
    vessel([[0.45, 2.45, 0.3], [-0.2, 2.75, -0.45], [-1.2, 2.75, -0.6], [-2.9, 2.85, -0.5]], 0.24, 0x4c66c8);
    vessel([[-1.65, 4.7, -0.15], [-1.62, 3.6, -0.15], [-1.6, 2.3, -0.15]], 0.33, 0x3f56b0);
    vessel([[-1.75, -3.1, -0.75], [-1.85, -1.4, -0.95], [-1.8, 0.4, -0.75], [-1.65, 1.1, -0.35]], 0.35, 0x3f56b0);
    [[1.95, 0], [1.4, -0.25]].forEach(([y, z]) => vessel([[3.1, y + 0.05, z - 0.4], [2.4, y, z - 0.25], [1.7, y - 0.05, z - 0.15]], 0.19, 0xd0505a));

    /* Klapanlar: halqa va tabaqalar. */
    const valves = [];
    const valve = (at, radius, down, sheets) => {
        const group = new THREE.Group();
        group.position.set(...at);
        group.quaternion.setFromUnitVectors(V(0, -1, 0), V(...down).normalize());
        const ring = new THREE.Mesh(new THREE.TorusGeometry(radius, 0.045, 10, 36), flesh(0xf0dcc0, { bumpScale: 0 }));
        ring.rotation.x = Math.PI / 2;
        const lumen = new THREE.Mesh(new THREE.CylinderGeometry(radius, radius, 0.42, 28, 1, true), flesh(0x7a2430, { side: THREE.DoubleSide, bumpScale: 0 }));
        group.add(ring, lumen);
        const leaves = Array.from({ length: sheets }, (_, i) => {
            const hinge = new THREE.Group();
            hinge.rotation.y = (i / sheets) * Math.PI * 2 + Math.PI / 2;
            const shape = new THREE.CircleGeometry(radius, 20, -Math.PI / sheets, (Math.PI * 2) / sheets);
            shape.rotateX(Math.PI / 2).translate(-radius, 0, 0);
            const leaf = new THREE.Mesh(shape, flesh(0xf7ead2, { side: THREE.DoubleSide, bumpScale: 0 }));
            const pivot = new THREE.Group();
            pivot.position.x = radius;
            pivot.add(leaf);
            hinge.add(pivot);
            group.add(hinge);
            return pivot;
        });
        const entry = { group, leaves, open: 0 };
        valves.push(entry);
        scene.add(group);
        return entry;
    };
    const tricuspid = valve([-1.36, 0.8, -0.05], 0.36, [0.1, -1, 0], 3);
    const mitral = valve([0.86, 0.93, -0.05], 0.36, [0, -1, 0], 2);
    const aortic = valve([0.4, 0.72, 0.06], 0.27, [-0.35, 1, 0], 3);
    const pulmonary = valve([-0.5, 0.55, 0.28], 0.27, [0.35, 1, 0.35], 3);

    /* Qon: har bir yo'l bo'lma → qorincha → arteriya. av va out — klapanlar turgan nuqta tartibi. */
    const through = (points) => points.map((p) => V(...p));
    const routes = [
        { color: BLUE, points: through([[-1.65, 4.6, -0.1], [-1.6, 2.8, -0.1], [-1.55, 1.6, 0], [-1.36, 0.8, 0], [-1, -0.9, 0], [-0.75, -0.2, 0.1], ...TRUNK.slice(0, 4), [1.2, 2.85, 0.05], [2.9, 2.93, -0.3]]), av: 3, out: 6 },
        { color: BLUE, points: through([[-1.75, -3, -0.75], [-1.85, -1.4, -0.95], [-1.8, 0.4, -0.75], [-1.5, 1.4, -0.1], [-1.36, 0.8, 0], [-0.85, -1.3, 0], [-0.7, -0.2, 0.1], ...TRUNK.slice(0, 3), [-0.2, 2.75, -0.45], [-2.8, 2.85, -0.5]]), av: 4, out: 7 },
        ...[[1.95, 0], [1.4, -0.25]].map(([y, z], i) => ({ color: RED, points: through([[3, y + 0.05, z - 0.4], [2.2, y, z - 0.2], [1.2, 1.7, 0], [0.86, 0.93, 0], [i ? 1.25 : 1, -1.5 + i * 0.4, 0], [0.8, -0.3, 0], ...AORTA]), av: 3, out: 6 })),
    ].map((route) => {
        const lengths = [0];
        for (let i = 1; i < route.points.length; i++) lengths.push(lengths[i - 1] + route.points[i].distanceTo(route.points[i - 1]));
        return { ...route, lengths, total: lengths.at(-1), curve: new THREE.CatmullRomCurve3(route.points) };
    });
    const PER_ROUTE = 46;
    const cells = routes.flatMap((route) => Array.from({ length: PER_ROUTE }, (_, i) => ({ route, position: (route.total * i) / PER_ROUTE, shift: ((i * 37) % 11) / 11 - 0.5, turn: i * 1.7, offset: V(Math.sin(i * 2.4), Math.cos(i * 3.1), Math.sin(i * 1.3) * 0.6) })));
    /* Eritrotsit: ikki tomoni botiq disk. */
    const disc = new THREE.LatheGeometry([[0, 0.028], [0.03, 0.032], [0.065, 0.05], [0.09, 0.04], [0.1, 0], [0.09, -0.04], [0.065, -0.05], [0.03, -0.032], [0, -0.028]].map(([x, y]) => new THREE.Vector2(x, y)), 20);
    disc.computeVertexNormals();
    const blood = new THREE.InstancedMesh(disc, new THREE.MeshPhysicalMaterial({ roughness: 0.35, clearcoat: 0.6, side: THREE.DoubleSide }), cells.length);
    blood.frustumCulled = false;
    cells.forEach((cell, i) => blood.setColorAt(i, new THREE.Color(cell.route.color)));
    scene.add(blood);

    /** Yo'l bo'yicha masofani egri chiziqdagi nuqtaga aylantiradi. */
    function locate({ route, position, offset }) {
        const index = Math.max(1, route.lengths.findIndex((length) => length >= position));
        const t = (position - route.lengths[index - 1]) / (route.lengths[index] - route.lengths[index - 1]);
        const chamber = Math.max(0, 1 - Math.abs(position - (route.lengths[route.av] + route.lengths[route.out]) / 2) / 1.7);
        return route.curve.getPoint((index - 1 + t) / (route.points.length - 1)).addScaledVector(offset, 0.13 + chamber * 0.3);
    }

    const cycle = () => 60 / params.rate;
    function describe() {
        readout('cycle', `${format(cycle())} ${labels.second}`);
        readout('output', `${format((params.rate * 70) / 1000, 1)} ${labels.litre}`);
    }

    function moveBlood(dt) {
        const ejecting = phase > ATRIA_END && phase < VENTRICLES_END;
        cells.forEach((cell) => {
            const { route } = cell;
            const av = route.lengths[route.av];
            const out = route.lengths[route.out];
            const inVentricle = cell.position >= av && cell.position < out;
            const speed = (cell.position < av ? (ejecting ? 22 : 40) : inVentricle ? (ejecting ? 95 : 26) : (ejecting ? 80 : 22)) / 14;
            let next = cell.position + speed * dt * (0.85 + Math.abs(cell.shift) * 0.5);
            if (cell.position < av && next >= av && ejecting) next = av - 0.03 - Math.abs(cell.shift) * 0.4;
            if (cell.position < out && next >= out && !ejecting) next = out - 0.03 - Math.abs(cell.shift) * 0.7;
            cell.position = next % route.total;
        });
    }

    const names = [
        ['ra', [-1.6, 1.7, 0.5]], ['la', [1.2, 1.75, 0.5]], ['rv', [-1.05, -0.6, 0.6]], ['lv', [1.1, -1, 0.6]],
        ['cava', [-2.7, 3.9, 0], '#A9BEFF'], ['pulmonary', [2.9, 3.35, 0], '#A9BEFF'], ['aorta', [1.7, 4.2, 0], '#FFB0B7'], ['vein', [3.3, 1, 0], '#FFB0B7'],
    ].map(([id, at, color = '#FFFFFF']) => {
        const label = sprite(labels[id], { size: 0.34, color });
        label.position.set(...at);
        scene.add(label);
        return label;
    });

    const [matrix, quaternion, one] = [new THREE.Matrix4(), new THREE.Quaternion(), V(1, 1, 1)];
    function pose() {
        squeeze.atria = bump(0, ATRIA_END + 0.05);
        squeeze.ventricles = bump(ATRIA_END, VENTRICLES_END + 0.04);
        const positions = muscleGeometry.attributes.position;
        base.forEach((p, i) => positions.setXYZ(i, ...pulse(p, 0.05)));
        positions.needsUpdate = true;
        const k = 1 - squeeze.ventricles * 0.05;
        coronary.scale.setScalar(k);
        coronary.position.y = 1 - k;
        if (params.cut) slice();
        Object.entries(cavities).forEach(([id, mesh]) => mesh.scale.set(...CHAMBERS[id].size).multiplyScalar(cavityScale(id)));

        const ejecting = phase > ATRIA_END && phase < VENTRICLES_END;
        [[tricuspid, !ejecting], [mitral, !ejecting], [aortic, ejecting], [pulmonary, ejecting]].forEach(([entry, open]) => {
            entry.open += ((open ? 1 : 0) - entry.open) * 0.3;
            entry.leaves.forEach((leaf) => { leaf.rotation.z = 0.18 + entry.open * 1.15; });
        });
        cells.forEach((cell, i) => {
            quaternion.setFromEuler(new THREE.Euler(cell.turn + cell.position * 1.3, cell.turn * 2, cell.position));
            blood.setMatrixAt(i, matrix.compose(locate(cell), quaternion, one));
        });
        blood.instanceMatrix.needsUpdate = true;
    }

    function change() {
        describe();
        const { cut } = params;
        muscle.material.clippingPlanes = cut ? [cutPlane] : null;
        muscle.material.needsUpdate = true;
        cap.visible = cut;
        blood.visible = cut;
        coronary.visible = !cut;
        Object.values(cavities).forEach((mesh) => { mesh.visible = cut; });
        valves.forEach(({ group }) => { group.visible = cut; });
        vessels.forEach(({ material }) => {
            Object.assign(material, { transparent: cut, opacity: cut ? 0.42 : 1, depthWrite: !cut });
            material.needsUpdate = true;
        });
        solid(scene);
        names.forEach((label, i) => { label.visible = params.names && (cut || i > 3); });
        pose();
    }
    change();

    const ecg = (p) => {
        const wave = (center, spread, size) => size * Math.exp(-(((p - center) / spread) ** 2));
        return wave(0.04, 0.022, 0.16) - wave(0.115, 0.008, 0.12) + wave(0.135, 0.01, 1) - wave(0.158, 0.009, 0.24) + wave(0.4, 0.045, 0.28);
    };

    return {
        change,
        step(dt) {
            const scaled = dt * (params.slow / 100);
            phase = (phase + scaled / cycle()) % 1;
            moveBlood(scaled * (0.8 / cycle()));
            readout('phase', phase < ATRIA_END ? labels.atria : phase < VENTRICLES_END ? labels.ventricles : labels.rest);
            pose();
        },
        overlay(ctx, width, height) {
            const baseline = height - 22;
            const span = Math.max(width - 210, width * 0.36);
            const trace = Array.from({ length: Math.floor(span / 1.5) }, (_, i) => {
                const p = (((phase + (i * 1.5 - span) / 190) % 1) + 1) % 1;
                return [16 + i * 1.5, baseline - ecg(p) * 34];
            });
            line(ctx, trace, colors.green, 2);
            circle(ctx, 16 + span, baseline - ecg(phase) * 34, 4, '#fff');
            text(ctx, labels.ecg, 16, baseline - 32, { align: 'left', size: 12, color: colors.green });
        },
    };
}
