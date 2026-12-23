/** DNK qo'sh spirali: komplementar juftlar va zanjirlarning ajralishi. */
export default function dna({ THREE, scene, view, params, labels, readout, format, sprite, dispose }) {
    const COUNT = 16;
    const RISE = 0.52;
    const TWIST = (Math.PI * 2) / 10.5;
    const PAIR = { A: 'T', T: 'A', G: 'C', C: 'G' };
    const COLOR = { A: 0xff6b6b, T: 0xffd15c, G: 0x5fd38d, C: 0x5aa9ff };
    const letter = (base) => (base === 'C' ? labels.c : base);
    view.distance = 14;
    view.phi = 1.45;
    view.min = 5;
    view.max = 26;
    scene.add(new THREE.AmbientLight(0xffffff, 1.6));
    const light = new THREE.DirectionalLight(0xffffff, 2.4);
    light.position.set(5, 6, 8);
    scene.add(light);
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
            const direction = new THREE.Vector3(Math.sin(turn), 0, Math.cos(turn));
            const y = (i - (COUNT - 1) / 2) * RISE;
            const matches = names === 'all' || (names === 'at') === (base === 'A' || base === 'T');

            [[base, 1], [PAIR[base], -1]].forEach(([name, side], strand) => {
                const outer = direction.clone().multiplyScalar(side * (1.65 + gap / 2)).setY(y);
                const inner = direction.clone().multiplyScalar(side * (0.09 + gap / 2)).setY(y);
                strands[strand].push(outer);
                const material = new THREE.MeshStandardMaterial({ color: COLOR[name], roughness: 0.45, transparent: !matches, opacity: matches ? 1 : 0.14 });
                const rod = new THREE.Mesh(new THREE.CylinderGeometry(0.13, 0.13, outer.distanceTo(inner), 12), material);
                rod.position.copy(outer).add(inner).multiplyScalar(0.5);
                rod.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), direction);
                model.add(rod);
                if (matches) {
                    const label = sprite(letter(name), { size: 0.42 });
                    label.position.copy(outer).lerp(inner, 0.45);
                    model.add(label);
                }
            });
            if (gap < 0.05) {
                const bonds = base === 'A' || base === 'T' ? 2 : 3;
                for (let k = 0; k < bonds; k++) {
                    const bond = new THREE.Mesh(new THREE.SphereGeometry(0.045, 8, 6), new THREE.MeshBasicMaterial({ color: 0xffffff }));
                    bond.position.set(0, y + (k - (bonds - 1) / 2) * 0.12, 0);
                    model.add(bond);
                }
            }
        });

        strands.forEach((points, i) => {
            model.add(new THREE.Mesh(
                new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points), 160, 0.17, 12),
                new THREE.MeshStandardMaterial({ color: i ? 0x9a7bff : 0xc3cdf5, roughness: 0.35 }),
            ));
        });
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
