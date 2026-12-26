/** Nega piramida hajmi prizmaning uchdan biri: prizma uchta teng hajmli piramidaga ajraladi. */
export default ({ THREE, V, scene, view, studio, glossy, metal, tube, sprite, params, labels, readout, info, format, set, dispose, optionLabel }) => {
    studio({ light: 2.3 });
    Object.assign(view, { distance: 12, theta: 0.6, phi: 1.15, min: 4, max: 30 });
    /** Kub: umumiy uchi (0,0,0) da bo'lgan uchta teng piramida. Prizma: uchburchak asosli uchta tetraedr. */
    const parts = () => {
        const [a, h] = [params.base, params.model === 'cube' ? params.base : params.height];
        const shift = V(-a / 2, -h / 2, -a / 2);
        const at = (x, y, z) => V(x * a, y * h, z * a).add(shift);
        if (params.model === 'cube') {
            const top = at(0, 0, 0);
            return [[[1, 0, 0], [1, 1, 0], [1, 1, 1], [1, 0, 1]], [[0, 1, 0], [1, 1, 0], [1, 1, 1], [0, 1, 1]], [[0, 0, 1], [1, 0, 1], [1, 1, 1], [0, 1, 1]]].map((base) => ({ base: base.map((p) => at(...p)), top }));
        }
        const [A, B, C, D, E, F] = [at(0, 0, 0), at(1, 0, 0), at(0, 0, 1), at(0, 1, 0), at(1, 1, 0), at(0, 1, 1)];
        return [{ base: [A, B, C], top: D }, { base: [D, E, F], top: C }, { base: [B, E, D], top: C }];
    };
    const COLORS = [0x5aa9ff, 0xffd15c, 0xff8a7a];
    let pieces = [];
    let open = 0;
    const build = () => {
        pieces.forEach(({ group }) => dispose(group));
        const list = parts();
        const heart = V();
        pieces = list.map(({ base, top }, n) => {
            const group = new THREE.Group();
            const points = [...base, top];
            const index = [...base.slice(2).flatMap((_, i) => [0, i + 1, i + 2]), ...base.flatMap((_, i) => [i, (i + 1) % base.length, base.length])];
            const geometry = new THREE.BufferGeometry().setFromPoints(index.map((i) => points[i]));
            geometry.computeVertexNormals();
            group.add(new THREE.Mesh(geometry, glossy(COLORS[n], { side: THREE.DoubleSide })));
            base.forEach((p, i) => { group.add(tube(p, base[(i + 1) % base.length], 0.025, metal(0xf4f6ff, { metalness: 0.2 }), 8), tube(p, top, 0.025, metal(0xf4f6ff, { metalness: 0.2 }), 8)); });
            const middle = points.reduce((sum, p) => sum.add(p), V()).divideScalar(points.length);
            const mark = sprite('V/3', { size: 0.45 });
            mark.position.copy(middle).multiplyScalar(1.9);
            group.add(mark);
            scene.add(group);
            return { group, way: middle.sub(heart).normalize(), mark };
        });
        const [a, h] = [params.base, params.model === 'cube' ? params.base : params.height];
        const area = params.model === 'cube' ? a * a : (a * a) / 2;
        readout('area', format(area, 2));
        readout('prism', format(area * h, 2));
        readout('pyramid', format((area * h) / 3, 2));
        info(optionLabel('model'), labels.notes[params.model]);
    };
    build();
    return {
        change(id) { if (id !== 'open') build(); },
        action() { set('open', params.open > 50 ? 0 : 100); },
        step(dt) {
            open += (params.open / 100 - open) * Math.min(1, dt * 3);
            pieces.forEach(({ group, way, mark }) => { group.position.copy(way).multiplyScalar(open * 1.8); mark.visible = open > 0.3; });
        },
    };
};
