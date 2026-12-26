/** Embrional rivojlanish. */
export default ({ THREE, gallery, part, ball }) => {
    const cells = (spots, r, color, options) => { const group = new THREE.Group(); spots.forEach((p) => { group.add(ball(r, color, p, [1, 1, 1], options)); }); return group; };
    const nuclei = (spots, r) => cells(spots, r, 0x7a3fb0);
    const soft = { transparent: true, opacity: 0.6, depthWrite: false };
    /* Fibonachchi shari: hujayralar sirtda tekis taqsimlanadi. */
    const sphere = (count, r) => Array.from({ length: count }, (_, i) => { const y = 1 - (2 * (i + 0.5)) / count; const a = i * 2.39996; const s = Math.sqrt(1 - y * y); return [Math.cos(a) * s * r, y * r, Math.sin(a) * s * r]; });
    const cluster = (spots, r) => { const group = new THREE.Group(); group.add(cells(spots, r, 0xffb38a, soft), nuclei(spots, r * 0.3)); group.userData.step = (dt, time) => group.scale.setScalar(1 + Math.sin(time * 1.5) * 0.02); return group; };
    const corners = [-1, 1].flatMap((x) => [-1, 1].flatMap((y) => [-1, 1].map((z) => [x, y, z])));
    /* Kesilgan sharlar: old tomoni ochiq. */
    const open = (count, r) => sphere(count, r).filter(([x, , z]) => !(z > 0.1 * r && x > -0.15 * r));
    return gallery({
        zygote: () => cluster([[0, 0, 0]], 2.4),
        two: () => cluster([[-1.15, 0, 0], [1.15, 0, 0]], 1.75),
        four: () => cluster([[-1.05, 0, -1.05], [1.05, 0, -1.05], [-1.05, 0, 1.05], [1.05, 0, 1.05]], 1.38),
        eight: () => cluster(corners.map((p) => p.map((v) => v * 0.95)), 1.15),
        morula: () => cluster([...sphere(26, 1.75), ...sphere(8, 0.8)], 0.66),
        blastula: () => { const group = new THREE.Group(); const spots = open(170, 2.4); group.add(cells(spots, 0.31, 0xffb38a), nuclei(spots.map((p) => p.map((v) => v * 1.09)), 0.11)); return group; },
        gastrula: () => {
            const group = new THREE.Group();
            const hole = ([, y]) => y > -1.9;
            part(group, 'ekto', cells(open(190, 2.5).filter(hole), 0.29, 0x6fb1ff), [-3, 1.8, 0], [-2, 1.5, 0]);
            part(group, 'ento', cells(open(110, 1.6).map(([x, y, z]) => [x, y - 0.35, z]).filter(([, y]) => y > -1.6), 0.25, 0xffd15c), [-3, -0.6, 0], [-1.4, -0.4, 0]);
            part(group, 'mezo', cells(open(150, 2.06).filter(([x, y]) => Math.abs(x) > 1.2 && Math.abs(y) < 1.2), 0.16, 0xff6b6b), [2.9, 1, 0], [1.7, 0.5, -0.8]);
            const ring = new THREE.Mesh(new THREE.TorusGeometry(1.25, 0.12, 14, 60).rotateX(Math.PI / 2), new THREE.MeshStandardMaterial({ color: 0x5ff0b0 }));
            ring.position.y = -2.05;
            part(group, 'ogiz', ring, [2.6, -2.7, 0], [1.1, -2.05, 0]);
            return group;
        },
    }, { camera: { distance: 10, theta: 0.3, phi: 1.25 } });
};
