/** Organik molekulalarning 3D modellari. Uzunliklar angstremga yaqin. */
export default function organicMolecules({ THREE, scene, view, params, labels, readout, dispose }) {
    view.distance = 7.5;
    view.min = 4;
    view.max = 20;
    scene.add(new THREE.AmbientLight(0xffffff, 1.5));
    const light = new THREE.DirectionalLight(0xffffff, 2.5);
    light.position.set(5, 8, 7);
    scene.add(light);
    const COLOR = { C: 0x6b7490, H: 0xf4f6ff, O: 0xff5f6b };
    const BALL = { C: 0.36, H: 0.24, O: 0.35 };
    const FULL = { C: 1.05, H: 0.72, O: 0.95 };
    let group = null;
    const V = (...p) => new THREE.Vector3(...p);

    /** Tetraedr burchagi bo'yicha: bitta bog' yo'nalishi ma'lum bo'lsa, qolgan uchtasi. */
    function others(axis, reference) {
        const back = axis.clone().normalize();
        const side = reference.clone().sub(back.clone().multiplyScalar(reference.dot(back))).normalize();
        const third = new THREE.Vector3().crossVectors(back, side);
        return [0, 1, 2].map((k) => {
            const angle = (k * 2 * Math.PI) / 3;
            return back.clone().multiplyScalar(-1 / 3).add(side.clone().multiplyScalar(Math.cos(angle) * 0.943)).add(third.clone().multiplyScalar(Math.sin(angle) * 0.943));
        });
    }

    function molecule(name) {
        const atoms = [];
        const bonds = [];
        const add = (kind, position, parent = null, order = 1) => {
            atoms.push({ kind, position });
            if (parent !== null) bonds.push([parent, atoms.length - 1, order]);
            return atoms.length - 1;
        };
        const grow = (kind, parent, direction, order = 1) => add(kind, atoms[parent].position.clone().add(direction.clone().multiplyScalar(kind === 'H' ? 1.09 : 1.5)), parent, order);
        /** Metil guruhi: `child` atomiga yana uchta vodorod qo'shadi. */
        const methyl = (child, parent, reference) => others(atoms[parent].position.clone().sub(atoms[child].position), reference).forEach((direction) => grow('H', child, direction));
        const up = V(0, 1, 0);

        if (name === 'methane') {
            add('C', V(0, 0, 0));
            grow('H', 0, up);
            others(up, V(1, 0, 0)).forEach((direction) => grow('H', 0, direction));
        } else if (name === 'ethane') {
            add('C', V(-0.77, 0, 0));
            add('C', V(0.77, 0, 0), 0);
            methyl(0, 1, up);
            methyl(1, 0, V(0, -1, 0));
        } else if (name === 'ethylene') {
            add('C', V(-0.67, 0, 0));
            add('C', V(0.67, 0, 0), 0, 2);
            [[0, -1], [1, 1]].forEach(([index, side]) => [1, -1].forEach((y) => grow('H', index, V(side * 0.52, y * 0.854, 0))));
        } else if (name === 'acetylene') {
            add('C', V(-0.6, 0, 0));
            add('C', V(0.6, 0, 0), 0, 3);
            grow('H', 0, V(-1, 0, 0));
            grow('H', 1, V(1, 0, 0));
        } else if (name === 'benzene') {
            for (let i = 0; i < 6; i++) add('C', V(Math.cos((i * Math.PI) / 3) * 1.39, Math.sin((i * Math.PI) / 3) * 1.39, 0), i ? i - 1 : null, 1.5);
            bonds.push([5, 0, 1.5]);
            for (let i = 0; i < 6; i++) grow('H', i, atoms[i].position.clone().normalize());
        } else if (name === 'isobutane') {
            add('C', V(0, 0, 0));
            grow('H', 0, up);
            others(up, V(1, 0, 0)).forEach((direction) => methyl(grow('C', 0, direction), 0, up));
        } else {
            /* Zigzag zanjir: etanol C–C–O, butan C–C–C–C. */
            const chain = name === 'ethanol' ? ['C', 'C', 'O'] : ['C', 'C', 'C', 'C'];
            chain.forEach((kind, i) => add(kind, V((i - (chain.length - 1) / 2) * 1.25, (i % 2 ? 1 : -1) * 0.43, 0), i ? i - 1 : null));
            chain.forEach((kind, i) => {
                const own = atoms[i].position;
                if (kind === 'O') { grow('H', i, V(0.94, 0.33, 0)); return; }
                if (i === 0 || i === chain.length - 1) { methyl(i, i ? i - 1 : 1, V(0, i % 2 ? 1 : -1, 0)); return; }
                [1, -1].forEach((z) => grow('H', i, V(0, Math.sign(own.y) * 0.577, z * 0.816)));
            });
        }
        return { atoms, bonds };
    }

    function build() {
        const angle = group?.rotation.y ?? 0;
        if (group) dispose(group);
        group = new THREE.Group();
        group.rotation.y = angle;
        const { atoms, bonds } = molecule(params.molecule);
        const center = new THREE.Box3().setFromPoints(atoms.map((atom) => atom.position)).getCenter(V());
        atoms.forEach(({ kind, position }) => {
            const mesh = new THREE.Mesh(new THREE.SphereGeometry((params.dense ? FULL : BALL)[kind], 32, 22), new THREE.MeshStandardMaterial({ color: COLOR[kind], roughness: 0.35 }));
            mesh.position.copy(position).sub(center);
            group.add(mesh);
        });
        if (!params.dense) {
            bonds.forEach(([a, b, order]) => {
                const [from, to] = [a, b].map((i) => atoms[i].position.clone().sub(center));
                const direction = to.clone().sub(from);
                const side = new THREE.Vector3().crossVectors(direction, V(0, 0, 1));
                (side.lengthSq() < 0.01 ? side.set(1, 0, 0) : side).normalize();
                const lines = { 1: [0], 1.5: [-1, 1], 2: [-1, 1], 3: [-1.6, 0, 1.6] }[order];
                lines.forEach((shift, k) => {
                    const thin = order === 1.5 && k === 1;
                    const rod = new THREE.Mesh(new THREE.CylinderGeometry(order === 1 ? 0.09 : 0.06, order === 1 ? 0.09 : 0.06, direction.length() * (thin ? 0.7 : 1), 12), new THREE.MeshStandardMaterial({ color: thin ? 0x7fe3ff : 0xc3cdf5, roughness: 0.5 }));
                    rod.position.copy(from).add(to).multiplyScalar(0.5).add(side.clone().multiplyScalar(shift * 0.1));
                    rod.quaternion.setFromUnitVectors(V(0, 1, 0), direction.clone().normalize());
                    group.add(rod);
                });
            });
        }
        scene.add(group);
        ['formula', 'group', 'bond', 'angle', 'use'].forEach((id, i) => readout(id, labels[params.molecule][i]));
    }
    build();

    return {
        change(id) { if (id !== 'spin') build(); },
        step(dt) { if (params.spin) group.rotation.y += dt * 0.45; },
    };
}
