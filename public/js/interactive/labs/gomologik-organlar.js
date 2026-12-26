/** Gomologik organlar: evolutsiya dalili. */
export default ({ THREE, V, gallery, part, ball, glossy }) => {
    const bone = (from, to, r, color) => { const group = new THREE.Group(); const [a, b] = [V(...from), V(...to)]; const shaft = new THREE.Mesh(new THREE.CylinderGeometry(r * 0.7, r * 0.7, a.distanceTo(b), 18), glossy(color)); shaft.position.copy(a).add(b).multiplyScalar(0.5); shaft.quaternion.setFromUnitVectors(V(0, 1, 0), b.clone().sub(a).normalize()); group.add(shaft, ball(r, color, from), ball(r, color, to)); return group; };
    /* limb: yelka va bilak uzunligi, barmoqlar — [og'ish, uzunlik, bo'g'im soni]. */
    const limb = ({ upper, fore, thick, palm, fingers, web = false, hoof = false }) => {
        const group = new THREE.Group();
        const total = upper + fore + palm + Math.max(...fingers.map((f) => f[1]));
        let y = total / 2;
        part(group, 'yelka', bone([0, y, 0], [0, y - upper, 0], thick * 1.25, 0xff8a6b), [-2.6, y - upper * 0.4, 0], [-0.1, y - upper * 0.5, 0]);
        y -= upper + thick;
        const pair = new THREE.Group();
        pair.add(bone([-thick, y, 0], [-thick, y - fore, 0], thick, 0x6fb1ff), bone([thick, y, 0], [thick, y - fore, 0], thick * 0.75, 0x9fd0ff));
        part(group, 'bilak', pair, [2.6, y - fore * 0.4, 0], [thick, y - fore * 0.5, 0]);
        y -= fore + thick * 0.8;
        const wrist = new THREE.Group();
        for (let i = 0; i < 8; i++) wrist.add(ball(thick * 0.62, 0xffd15c, [((i % 4) - 1.5) * thick * 0.95, y - Math.floor(i / 4) * thick * 0.95, 0]));
        y -= thick * 1.6;
        const tips = [];
        const digits = new THREE.Group();
        fingers.forEach(([lean, length, joints], i) => {
            const way = V(Math.sin(lean), -Math.cos(lean), 0);
            const start = V((i - (fingers.length - 1) / 2) * thick * 0.85, y, 0);
            const knuckle = start.clone().addScaledVector(way, palm);
            wrist.add(bone(start.toArray(), knuckle.toArray(), thick * 0.42, 0xffd15c));
            let from = knuckle;
            for (let n = 0; n < joints; n++) { const to = from.clone().addScaledVector(way, length / joints); digits.add(bone(from.toArray(), to.toArray(), thick * 0.38 * (1 - n * 0.05), 0x5fd38d)); from = to; }
            tips.push(from);
        });
        part(group, 'kaft', wrist, [-2.6, y - palm * 0.3, 0], [-thick, y, 0]);
        part(group, 'barmoq', digits, [2.8, tips[tips.length - 1].y + 0.5, 0], [tips[tips.length - 1].x * 0.8, tips[tips.length - 1].y + 0.4, 0]);
        if (hoof) { const shoe = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.42, 0.5, 30), glossy(0x3a2a20)); shoe.position.copy(tips[0]); digits.add(shoe); }
        if (web) { const skin = new THREE.Shape([[0, total / 2 - 0.3], ...tips.map((p) => [p.x, p.y])].map((p) => new THREE.Vector2(...p))); const sheet = new THREE.Mesh(new THREE.ShapeGeometry(skin), glossy(0x7a5a6a, { side: THREE.DoubleSide, transparent: true, opacity: 0.45, depthWrite: false })); sheet.position.z = -0.1; group.add(sheet); }
        return group;
    };
    return gallery({
        human: () => limb({ upper: 1.9, fore: 1.7, thick: 0.24, palm: 0.7, fingers: [[-0.75, 0.75, 2], [-0.18, 1.15, 3], [0, 1.25, 3], [0.14, 1.15, 3], [0.3, 0.9, 3]] }),
        bat: () => limb({ upper: 1.1, fore: 1.7, thick: 0.15, palm: 0.9, fingers: [[-1.2, 0.35, 2], [0.1, 2.3, 3], [0.42, 2.6, 3], [0.78, 2.3, 3], [1.15, 2, 3]], web: true }),
        whale: () => limb({ upper: 0.7, fore: 0.8, thick: 0.4, palm: 0.6, fingers: [[-0.35, 1.2, 3], [-0.14, 2.6, 8], [0.03, 2.4, 7], [0.22, 1.7, 5], [0.42, 1.1, 3]] }),
        horse: () => limb({ upper: 1.3, fore: 1.9, thick: 0.28, palm: 1.6, fingers: [[0, 0.9, 3]], hoof: true }),
    }, { camera: { distance: 11, theta: 0.15, phi: 1.45 } });
};
