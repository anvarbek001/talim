/** Umurtqalilar miyasi evolutsiyasi. */
export default ({ THREE, gallery, part, ball, hose }) => {
    /* Po'stloq burmalari: sirt egri ariqchalar bo'ylab ichkariga botiriladi. */
    const wrinkle = (mesh) => {
        const shape = new THREE.SphereGeometry(mesh.geometry.parameters.radius, 160, 120);
        const spots = shape.attributes.position;
        for (let i = 0; i < spots.count; i++) {
            const [x, y, z] = [spots.getX(i), spots.getY(i), spots.getZ(i)];
            const groove = 1 - Math.abs(Math.sin(x * 3.1 + z * 4.2 + 1.9 * Math.sin(y * 3.7 + z * 1.6) + 1.3 * Math.sin(x * 4.4 - y * 2.1)));
            const k = 1 - 0.13 * groove ** 3;
            spots.setXYZ(i, x * k, y * k, z * k);
        }
        shape.computeVertexNormals();
        mesh.geometry.dispose();
        mesh.geometry = shape;
    };
    /* Bo'limlar: oldingi, o'rta, miyacha — [radius, cho'zilish], uzunchoq — qalinligi. */
    const brain = ({ front, middle, back, stem, folds = false }) => {
        const group = new THREE.Group();
        const lobes = new THREE.Group();
        const [f, m, b] = [front, middle, back];
        [-1, 1].forEach((side) => {
            lobes.add(ball(f, 0xf2a7a0, [side * f * 0.55, 0.1, 1.1 + f * 0.6], [0.75, 0.85, 1.25]));
            if (folds) wrinkle(lobes.children[lobes.children.length - 1]);
            else lobes.add(ball(f * 0.3, 0xffd0c0, [side * f * 0.4, 0, 1.1 + f * 2.1]));
        });
        part(group, 'oldingi', lobes, [0, 1.1 + f, 2.6 + f], [0, f * 0.7, 1.4 + f]);
        const optic = new THREE.Group();
        [-1, 1].forEach((side) => optic.add(ball(m, 0x6fb1ff, [side * m * 0.75, 0.1, 0.35])));
        part(group, 'orta', optic, [0, 2.6, 0.6], [m * 0.7, m * 0.7, 0.35]);
        const little = ball(b, 0xffd15c, [0, 0.25, -0.85], [1.15, 0.95, 0.9]);
        part(group, 'miyacha', little, [0, 2, -1.7], [0, b * 0.8, -0.95]);
        part(group, 'uzunchoq', hose([[0, -0.25, 0.4], [0, -0.35, -1], [0, -0.55, -2.4], [0, -0.7, -3.6]], stem, 0xb7e08a), [0, -1.9, -2.4], [0, -0.6, -2.3]);
        return group;
    };
    return gallery({
        fish: () => brain({ front: 0.5, middle: 0.85, back: 0.62, stem: 0.34 }),
        frog: () => brain({ front: 0.72, middle: 0.72, back: 0.24, stem: 0.33 }),
        lizard: () => brain({ front: 0.95, middle: 0.6, back: 0.36, stem: 0.33 }),
        bird: () => brain({ front: 1.3, middle: 0.6, back: 0.88, stem: 0.33 }),
        mammal: () => brain({ front: 1.75, middle: 0.4, back: 0.95, stem: 0.38, folds: true }),
    }, { camera: { distance: 10.5, theta: 1.1, phi: 1.05 } });
};
