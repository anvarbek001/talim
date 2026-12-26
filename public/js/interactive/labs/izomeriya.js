/** Izomeriya: tarkibi bir xil, tuzilishi har xil molekulalar yonma-yon. Vodorodlar yo'nalishi hisoblab qo'yiladi. */
export default ({ THREE, V, compound, gallery, sprite, labels }) => {
    /** atoms — [belgi, x, y, z, vodorodlar soni]; bitta qo'shnili atomda birinchi vodorod shu tekislikda yotadi. */
    function saturate(atoms, bonds) {
        const all = atoms.map(([symbol, x, y, z = 0]) => [symbol, x, y, z]);
        const links = [...bonds];
        atoms.forEach(([, x, y, z = 0, count = 0, flip = 1], i) => {
            const here = V(x, y, z);
            const near = bonds.filter(([a, b]) => a === i || b === i).map(([a, b]) => { const [, p, q, r = 0] = atoms[a === i ? b : a]; return V(p, q, r).sub(here).normalize(); });
            const away = near.reduce((sum, way) => sum.sub(way), V()).normalize();
            const ways = [];
            if (near.length === 1) {
                const side = V(0, 0, 1).cross(near[0]).normalize().multiplyScalar(flip);
                const up = side.clone().cross(away);
                for (let n = 0; n < count; n++) { const a = (n * 2 * Math.PI) / (count === 2 ? 2 : 3); ways.push(away.clone().multiplyScalar(count === 2 ? 0.5 : 0.36).addScaledVector(side, Math.cos(a) * 0.9).addScaledVector(up, Math.sin(a) * 0.9)); }
            } else if (count === 2) {
                const up = near[0].clone().cross(near[1]).normalize();
                [-1, 1].forEach((k) => ways.push(away.clone().multiplyScalar(0.58).addScaledVector(up, k * 0.82)));
            } else if (count === 1) ways.push(away);
            ways.forEach((way) => { all.push(['H', ...here.clone().addScaledVector(way.normalize(), 0.78).toArray()]); links.push([i, all.length - 1]); });
        });
        return compound(all, links, { ball: 0.27, stick: 0.075 });
    }
    const pair = (id, left, right, gap = 2.2) => () => {
        const group = new THREE.Group();
        [left(), right()].forEach((model, i) => {
            model.position.x = (i ? 1 : -1) * gap;
            const name = sprite(labels.names[id][i], { size: 0.4 });
            name.position.set((i ? 1 : -1) * gap, -2.1, 0);
            name.userData.name = true;
            group.add(model, name);
        });
        group.userData.step = (dt, clock) => [0, 2].forEach((i) => { group.children[i].rotation.y = Math.sin(clock * 0.5) * 0.7; });
        return group;
    };
    const [a, b] = [0.88, 0.5];
    const chiral = (mirror) => () => {
        const m = mirror ? -1 : 1;
        const list = [['C', 0, 0, 0], ['H', 0, 0.8, 0], ['C', -1.05 * m, -0.4, 0], ['C', 0.5 * m, -0.4, 0.95], ['O', 0.5 * m, -0.4, -0.85], ['O', -1.4 * m, -1.35, 0], ['O', -1.85 * m, 0.35, 0], ['H', -2.5 * m, 0, 0], ['H', 1.2 * m, -0.75, -0.95],
            ['H', 1.25 * m, -0.75, 0.9], ['H', 0.55 * m, 0.25, 1.5], ['H', 0.0, -1.0, 1.35]];
        return compound(list, [[0, 1], [0, 2], [0, 3], [0, 4], [2, 5, 2], [2, 6], [6, 7], [4, 8], [3, 9], [3, 10], [3, 11]], { ball: 0.27, stick: 0.075 });
    };
    return gallery({
        chain: pair('chain',
            () => saturate([['C', -1.5 * a, -b / 2, 0, 3], ['C', -0.5 * a, b / 2, 0, 2], ['C', 0.5 * a, -b / 2, 0, 2], ['C', 1.5 * a, b / 2, 0, 3, -1]], [[0, 1], [1, 2], [2, 3]]),
            () => saturate([['C', 0, 0.2, 0, 1], ['C', 0.95, -0.15, 0, 3], ['C', -0.47, -0.15, 0.82, 3], ['C', -0.47, -0.15, -0.82, 3]], [[0, 1], [0, 2], [0, 3]])),
        position: pair('position',
            () => saturate([['C', -1.2, -b / 2, 0, 3], ['C', -0.35, b / 2, 0, 2], ['C', 0.5, -b / 2, 0, 2], ['O', 1.3, b / 2, 0, 1, -1]], [[0, 1], [1, 2], [2, 3]]),
            () => saturate([['C', -0.88, -0.35, 0, 3], ['C', 0, 0.12, 0, 1], ['C', 0.88, -0.35, 0, 3, -1], ['O', 0, 0.75, -0.75, 1]], [[0, 1], [1, 2], [1, 3]])),
        group: pair('group',
            () => saturate([['C', -0.85, -b / 2, 0, 3], ['C', 0, b / 2, 0, 2], ['O', 0.85, -b / 2, 0, 1]], [[0, 1], [1, 2]]),
            () => saturate([['C', -0.85, -b / 2, 0, 3], ['O', 0, b / 2, 0], ['C', 0.85, -b / 2, 0, 3, -1]], [[0, 1], [1, 2]])),
        cistrans: pair('cistrans',
            () => saturate([['C', -1.25, 0.8, 0, 3, -1], ['C', -0.45, 0, 0, 1], ['C', 0.45, 0, 0, 1], ['C', 1.25, 0.8, 0, 3]], [[0, 1], [1, 2, 2], [2, 3]]),
            () => saturate([['C', -1.25, 0.8, 0, 3, -1], ['C', -0.45, 0, 0, 1], ['C', 0.45, 0, 0, 1], ['C', 1.25, -0.8, 0, 3, -1]], [[0, 1], [1, 2, 2], [2, 3]])),
        optical: pair('optical', chiral(false), chiral(true), 1.9),
    }, { camera: { distance: 9.5, theta: 0, phi: 1.35, fit: 1.4 } });
};
