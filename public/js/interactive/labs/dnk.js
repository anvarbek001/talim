/** DNK qo'sh spirali: komplementar juftlar va zanjirlarning ajralishi. */
export default function dna({ THREE, scene, view, studio, solid, glossy, params, labels, readout, format, sprite, dispose }) {
    const COUNT = 16;
    const RISE = 0.52;
    const TWIST = (Math.PI * 2) / 10.5;
    const PAIR = { A: 'T', T: 'A', G: 'C', C: 'G' };
    const COLOR = { A: 0xe8433f, T: 0xf2b632, G: 0x35b36a, C: 0x3b86f0 };
    const letter = (base) => (base === 'C' ? labels.c : base);
    view.distance = 14;
    view.phi = 1.45;
    view.min = 5;
    view.max = 26;
    studio({ light: 2.4, reach: 7 });
    /** Asos plastinkasi: purin (A, G) — ikki halqali va uzun, pirimidin (T, C) — bitta halqali. x o'qi bo'ylab 0…uzunlik. */
    const plate = (purine) => {
        const hexagon = [[0, 0.16], [0.14, 0.3], [0.4, 0.3], [0.54, 0.16], [0.54, -0.16], [0.4, -0.3], [0.14, -0.3], [0, -0.16]];
        const outline = purine ? [[0, 0.15], [0.14, 0.3], [0.4, 0.3], [0.56, 0.17], [0.8, 0.26], [1, 0], [0.8, -0.26], [0.56, -0.17], [0.4, -0.3], [0.14, -0.3], [0, -0.15]] : hexagon;
        const shape = new THREE.Shape(outline.map(([x, y]) => new THREE.Vector2(x, y)));
        const geometry = new THREE.ExtrudeGeometry(shape, { depth: 0.09, bevelEnabled: true, bevelSize: 0.035, bevelThickness: 0.035, bevelSegments: 3 });
        geometry.translate(0, 0, -0.045).rotateX(Math.PI / 2);
        return geometry;
    };
    /** Zanjirlar qarama-qarshi emas, 150° burchakda: katta va kichik egatlar shundan hosil bo'ladi. */
    const GROOVE = (150 * Math.PI) / 180;
    const RADIUS = 1.7;
    let sequence = [...'ATGCGTACCTGAATCG'];
    let model = null;

    function describe() {
        const gc = sequence.filter((base) => base === 'G' || base === 'C').length;
        const at = COUNT - gc;
        readout('strand1', sequence.map(letter).join(''));
        readout('strand2', sequence.map((base) => letter(PAIR[base])).join(''));
        readout('pairs', `A–T: ${at}, G–${labels.c}: ${gc}`);
        readout('bonds', `${at} × 2 + ${gc} × 3 = ${at * 2 + gc * 3}`);
    }

    function build() {
        const angle = model?.rotation.y ?? 0;
        if (model) dispose(model);
        model = new THREE.Group();
        model.rotation.y = angle;
        const opened = (params.unzip / 100) * (COUNT + 3);
        const strands = [[], []];
        const names = params.focus;

        sequence.forEach((base, i) => {
            const fromTop = COUNT - 1 - i;
            const gap = Math.min(Math.max(opened - fromTop, 0) * 0.28, 2.1);
            const turn = i * TWIST * (1 - Math.min(gap / 2.1, 1) * 0.25);
            const y = (i - (COUNT - 1) / 2) * RISE;
            const matches = names === 'all' || (names === 'at') === (base === 'A' || base === 'T');
            const ends = [turn, turn + GROOVE].map((angle) => new THREE.Vector3(Math.sin(angle) * RADIUS, y, Math.cos(angle) * RADIUS));
            const chord = ends[1].clone().sub(ends[0]).normalize();
            ends[0].addScaledVector(chord, -gap / 2);
            ends[1].addScaledVector(chord, gap / 2);
            const outward = new THREE.Vector3(ends[0].x + ends[1].x, 0, ends[0].z + ends[1].z).normalize();

            [[base, 1], [PAIR[base], -1]].forEach(([name, side], strand) => {
                const outer = ends[strand];
                strands[strand].push(outer.clone().addScaledVector(outward, 0.12));
                const purine = name === 'A' || name === 'G';
                const length = purine ? 1 : 0.54;
                const look = { transparent: !matches, opacity: matches ? 1 : 0.14 };
                /* Asosning ichki uchi: purin markazdan o'tib turadi, juft doim purin + pirimidin. */
                const inner = outer.clone().addScaledVector(chord, side * (purine ? 1.86 : 1.28));
                const body = new THREE.Mesh(plate(purine), glossy(COLOR[name], look));
                body.position.copy(inner);
                body.quaternion.setFromRotationMatrix(new THREE.Matrix4().makeBasis(chord.clone().multiplyScalar(-side), new THREE.Vector3(0, 1, 0), new THREE.Vector3().crossVectors(chord.clone().multiplyScalar(-side), new THREE.Vector3(0, 1, 0))));
                model.add(body);
                const root = inner.clone().addScaledVector(chord, -side * length);
                const sugar = outer.clone().addScaledVector(chord, side * 0.28);
                const ring = new THREE.Mesh(new THREE.CylinderGeometry(0.2, 0.2, 0.1, 5), glossy(0xe9d9bd, look));
                ring.position.copy(sugar);
                ring.rotation.set(0.5, turn, 0.4);
                const link = new THREE.Mesh(new THREE.CylinderGeometry(0.055, 0.055, sugar.distanceTo(root), 10), glossy(0xd8dbe6, look));
                link.position.copy(sugar).add(root).multiplyScalar(0.5);
                link.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), chord);
                const phosphate = new THREE.Mesh(new THREE.SphereGeometry(0.23, 24, 18), glossy(0xf08a24));
                phosphate.position.copy(strands[strand].at(-1)).y += side * 0.2;
                model.add(ring, link, phosphate);
                if (matches) {
                    const label = sprite(letter(name), { size: 0.4 });
                    label.position.copy(inner).addScaledVector(chord, (-side * length) / 2);
                    model.add(label);
                }
            });
            if (gap < 0.05) {
                const bonds = base === 'A' || base === 'T' ? 2 : 3;
                const purineFirst = base === 'A' || base === 'G';
                const span = ends[0].distanceTo(ends[1]);
                const middle = ends[0].clone().addScaledVector(chord, ((purineFirst ? 1.86 : 1.28) + span - (purineFirst ? 1.28 : 1.86)) / 2);
                const across = new THREE.Vector3().crossVectors(chord, new THREE.Vector3(0, 1, 0));
                for (let k = 0; k < bonds; k++) {
                    for (let dot = -1; dot <= 1; dot++) {
                        const bond = new THREE.Mesh(new THREE.SphereGeometry(0.026, 8, 6), new THREE.MeshBasicMaterial({ color: 0xffffff }));
                        bond.position.copy(middle).addScaledVector(across, (k - (bonds - 1) / 2) * 0.17).addScaledVector(chord, dot * 0.05);
                        model.add(bond);
                    }
                }
            }
        });

        strands.forEach((points, i) => {
            model.add(new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points), 200, 0.115, 14), glossy(i ? 0x7a5cf0 : 0xaeb9dc)));
        });
        solid(model);
        scene.add(model);
    }
    describe();
    build();

    return {
        change: build,
        action() {
            sequence = Array.from({ length: COUNT }, () => 'ATGC'[Math.floor(Math.random() * 4)]);
            describe();
            build();
        },
        step(dt) { model.rotation.y += dt * 0.35; },
    };
}
