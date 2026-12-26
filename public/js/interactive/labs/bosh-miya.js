/** Bosh miya: katta yarimsharlar bo'laklari, miyacha va miya ustuni. */
export default ({ THREE, V, gallery, part, glossy, texture, dice, params, labels, info }) => {
    const folds = texture(1024, 512, (ctx, w, h) => {
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, w, h);
        Object.assign(ctx, { lineCap: 'round', lineJoin: 'round' });
        [['#a5a5a5', 17], ['#3a3a3a', 7]].forEach(([ink, width]) => {
            const random = dice(31);
            Object.assign(ctx, { strokeStyle: ink, lineWidth: width });
            for (let i = 0; i < 170; i++) { let [x, y, a] = [random() * w, random() * h, random() * 6.28]; ctx.beginPath(); ctx.moveTo(x, y); for (let n = 0; n < 9; n++) { a += (random() - 0.5) * 2.4; ctx.lineTo(x += Math.cos(a) * 15, y += Math.sin(a) * 15); } ctx.stroke(); }
        });
    }, { color: false });
    const COLORS = { frontal: 0xe58f86, parietal: 0xe8b56a, temporal: 0x7fc493, occipital: 0x86a8e8, cerebellum: 0xc794d8, stem: 0xd9c08f };
    const paint = (id) => glossy(params.colors ? COLORS[id] : 0xe0a298, { bumpMap: folds, bumpScale: 9, roughness: 0.45, clearcoat: 0.5 });
    /** Yarimshar sirti: sagittal tekislikka yaqin tomoni yassi, pastki qismi ichkariga tortilgan. */
    const lobeOf = (x, y, z) => (y < -0.12 && z > -1.15 && z < 1.1 ? 'temporal' : z > 0.25 ? 'frontal' : z < -1.25 ? 'occipital' : 'parietal');
    const brain = () => {
        const all = new THREE.Group();
        const halves = [-1, 1].map((side) => {
            const half = new THREE.Group();
            const base = new THREE.SphereGeometry(1, 160, 110);
            const spots = base.attributes.position;
            const p = V();
            const random = dice(8);
            const waves = Array.from({ length: 7 }, () => [V(random() - 0.5, random() - 0.5, random() - 0.5).normalize().multiplyScalar(7 + random() * 8), random() * 6]);
            for (let i = 0; i < spots.count; i++) {
                p.fromBufferAttribute(spots, i);
                const ridge = waves.reduce((sum, [way, phase]) => sum + Math.sin(p.dot(way) + phase + Math.sin(p.dot(way) * 0.6) * 2), 0);
                p.multiplyScalar(1 + Math.abs(ridge) * 0.017);
                p.set(p.x * 0.98, p.y * 1.22, p.z * 1.95);
                if (p.x * side < 0) p.x *= 0.22;
                if (p.y < -0.45) p.y = -0.45 + (p.y + 0.45) * 0.55;
                if (p.y < 0 && p.z > 1) p.y *= 0.6;
                spots.setXYZ(i, p.x + side * 0.24, p.y, p.z);
            }
            base.computeVertexNormals();
            /* Uchburchaklar joylashuviga qarab bo'laklarga taqsimlanadi. */
            const groups = {};
            const index = base.index.array;
            for (let i = 0; i < index.length; i += 3) { p.set(0, 0, 0); for (let n = 0; n < 3; n++) p.add(V().fromBufferAttribute(spots, index[i + n])); p.divideScalar(3); (groups[lobeOf(p.x, p.y, p.z)] ??= []).push(index[i], index[i + 1], index[i + 2]); }
            Object.entries(groups).forEach(([id, list]) => { const geometry = base.clone(); geometry.setIndex(list); part(half, id, new THREE.Mesh(geometry, paint(id))); });
            all.add(half);
            return half;
        });
        const small = new THREE.Group();
        [-1, 1].forEach((side) => { const lobe = new THREE.Mesh(new THREE.SphereGeometry(0.62, 64, 40), paint('cerebellum')); lobe.material.bumpMap = null; const spots = lobe.geometry.attributes.position; for (let i = 0; i < spots.count; i++) { const k = 1 + Math.sin(spots.getY(i) * 60) * 0.022; spots.setXYZ(i, spots.getX(i) * k, spots.getY(i), spots.getZ(i) * k); } lobe.geometry.computeVertexNormals(); lobe.scale.set(1.15, 0.72, 0.9); lobe.position.set(side * 0.45, -0.95, -1.3); small.add(lobe); });
        part(all, 'cerebellum', small, [0, -1.9, -2.6], [0.3, -1.1, -1.7]);
        const stem = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3([V(0, -0.3, -0.25), V(0, -0.95, -0.45), V(0, -1.5, -0.7), V(0, -2.3, -0.85)]), 30, 0.24, 20), paint('stem'));
        stem.material.bumpMap = null;
        part(all, 'stem', stem, [0, -2.3, 0.9], [0, -1.6, -0.5]);
        [['frontal', [0, 1.5, 2.6], [0.5, 0.8, 1.2]], ['parietal', [0, 2.1, -0.5], [0.5, 1.2, -0.5]], ['occipital', [0, 1.2, -3], [0.5, 0.3, -1.8]], ['temporal', [2.1, -0.8, 1], [1.1, -0.35, 0.3]]].forEach(([id, at, from]) => part(all, id, new THREE.Group(), at, from));
        let open = 0;
        all.position.y = 0.4;
        all.userData.step = (dt) => { open += ((params.open ? 0.75 : 0) - open) * Math.min(1, dt * 4); halves.forEach((half, i) => { half.position.x = (i ? 1 : -1) * open; }); };
        return all;
    };
    const lab = gallery({ brain }, { only: true, camera: { distance: 9, theta: 1.2, phi: 1.25 } });
    return { ...lab, change(id) { if (id === 'task') info(...labels.parts[params.task]); else if (id !== 'open') lab.change(id); } };
};
