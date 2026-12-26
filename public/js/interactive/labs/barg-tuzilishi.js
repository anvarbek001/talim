/** Bargning ko'ndalang kesimi: to'qimalar, tomir va gaz almashinuvi. */
export default ({ THREE, V, gallery, part, glossy, dice, params, tube }) => {
    const leaf = () => {
        const all = new THREE.Group();
        const random = dice(12);
        const [W, D] = [6.6, 3.2];
        const layer = (y, h, color, columns, rows, options = {}) => {
            const cells = new THREE.InstancedMesh(new THREE.BoxGeometry((W / columns) * 0.94, h, (D / rows) * 0.94), glossy(color, options), columns * rows);
            const pose = new THREE.Matrix4();
            for (let i = 0; i < columns * rows; i++) cells.setMatrixAt(i, pose.makeTranslation(((i % columns) + 0.5 - columns / 2) * (W / columns), y, (Math.floor(i / columns) + 0.5 - rows / 2) * (D / rows)));
            return cells;
        };
        const wax = new THREE.Mesh(new THREE.BoxGeometry(W, 0.07, D), glossy(0xe8f6c8, { transparent: true, opacity: 0.6 }));
        wax.position.y = 1.86;
        part(all, 'cuticle', wax, [-2.4, 2.9, 0], [-2.4, 1.9, 0]);
        part(all, 'upper', layer(1.66, 0.3, 0xcfe8b0, 9, 5, { transparent: true, opacity: 0.8 }), [2.6, 2.7, 0], [2.6, 1.7, 0]);
        /* Ustunsimon to'qima: xloroplastlari ko'p, zich joylashgan. */
        const pillars = new THREE.Group();
        const pose = new THREE.Object3D();
        const posts = new THREE.InstancedMesh(new THREE.CapsuleGeometry(0.17, 0.78, 6, 14), glossy(0x7fc45f, { transparent: true, opacity: 0.55, depthWrite: false }), 16 * 8);
        const grains = new THREE.InstancedMesh(new THREE.SphereGeometry(0.055, 10, 8), glossy(0x1f7a33), 16 * 8 * 7);
        for (let i = 0; i < 128; i++) {
            const at = V(((i % 16) - 7.5) * 0.41, 0.92, (Math.floor(i / 16) - 3.5) * 0.4);
            pose.position.copy(at); pose.scale.setScalar(1); pose.updateMatrix(); posts.setMatrixAt(i, pose.matrix);
            for (let n = 0; n < 7; n++) { const a = random() * 6.28; pose.position.set(at.x + Math.cos(a) * 0.12, at.y - 0.42 + n * 0.14, at.z + Math.sin(a) * 0.12); pose.scale.set(1, 0.6, 1); pose.updateMatrix(); grains.setMatrixAt(i * 7 + n, pose.matrix); }
        }
        pillars.add(posts, grains);
        part(all, 'palisade', pillars, [-4.4, 1.3, 0], [-3.2, 0.95, 0]);
        const sponge = new THREE.Group();
        const VEIN = V(0.9, -0.35, 0);
        for (let i = 0; i < 115; i++) {
            const at = V((random() - 0.5) * (W - 0.5), -0.05 - random() * 1.1, (random() - 0.5) * (D - 0.4));
            if (Math.hypot(at.x - VEIN.x, at.y - VEIN.y) < 0.85 || (Math.hypot(at.x + 1.6, (at.y + 1.2) * 1.2) < 0.7)) continue;
            const cell = new THREE.Mesh(new THREE.SphereGeometry(0.2 + random() * 0.06, 16, 12), i % 2 ? glossy(0x93cf72) : glossy(0x7dbb60));
            cell.scale.set(1 + random() * 0.4, 0.85, 1);
            cell.position.copy(at);
            sponge.add(cell);
        }
        part(all, 'spongy', sponge, [-4.4, -0.7, 0], [-2.9, -0.6, 0]);
        const vein = new THREE.Group();
        const pipes = (count, y, r, color) => { for (let i = 0; i < count; i++) { const pipe = tube(V(VEIN.x + (i - (count - 1) / 2) * r * 2.1, VEIN.y + y, -D / 2 - 0.05), V(VEIN.x + (i - (count - 1) / 2) * r * 2.1, VEIN.y + y, D / 2 + 0.08), r, glossy(color)); pipe.userData.kind = color; vein.add(pipe); } };
        const sheath = new THREE.Mesh(new THREE.CylinderGeometry(0.66, 0.66, D, 40, 1, true).rotateX(Math.PI / 2), glossy(0xb9d68f, { side: THREE.DoubleSide, transparent: true, opacity: 0.5, depthWrite: false }));
        sheath.position.copy(VEIN);
        vein.add(sheath);
        pipes(4, 0.24, 0.13, 0x4f9be8);
        pipes(3, 0.0, 0.11, 0x4f9be8);
        pipes(5, -0.27, 0.085, 0xe8963d);
        part(all, 'vein', vein, [4.4, -0.2, 0], [1.6, -0.35, 0]);
        part(all, 'lower', layer(-1.42, 0.28, 0xcfe8b0, 9, 5, { transparent: true, opacity: 0.8 }), [3.4, -2.5, 0], [2.8, -1.45, 0]);
        const gate = new THREE.Group();
        const guards = [-1, 1].map((side) => { const guard = new THREE.Mesh(new THREE.CapsuleGeometry(0.15, 0.55, 8, 20).rotateX(Math.PI / 2), glossy(0x3f9a4a)); guard.position.set(-1.6 + side * 0.17, -1.44, D / 2 + 0.1); gate.add(guard); return guard; });
        part(all, 'stoma', gate, [-1.6, -2.6, 0], [-1.6, -1.5, D / 2]);
        const gases = [['co2', 0x9aa6c4], ['oxygen', 0xff5f6b], ['steam', 0x7fe3ff]].flatMap(([id, color], n) => Array.from({ length: 12 }, (_, i) => { const dot = new THREE.Mesh(new THREE.SphereGeometry(0.06, 12, 10), new THREE.MeshBasicMaterial({ color })); part(all, id, dot); dot.userData.at = i / 12; dot.userData.way = n; return dot; }));
        let gap = 0;
        all.userData.step = (dt, clock) => {
            gap += ((params.open ? 0.13 : 0) - gap) * Math.min(1, dt * 3);
            guards.forEach((guard, i) => { guard.position.x = -1.6 + (i ? 1 : -1) * (0.15 + gap); });
            gases.forEach((dot, i) => {
                const k = (dot.userData.at + clock * 0.13) % 1;
                const into = dot.userData.way === 0;
                const t = into ? k : 1 - k;
                dot.visible = params.open;
                dot.position.set(-1.6 + Math.sin(i * 9) * (t > 0.45 ? (t - 0.45) * 2.6 : (0.45 - t) * 1.6), -2.6 + t * 2.7, D / 2 + 0.25);
            });
        };
        return all;
    };
    const lab = gallery({ leaf }, { only: true, camera: { distance: 12, theta: 0.35, phi: 1.2, fit: 1.5 } });
    return { ...lab, change(id) { if (id !== 'open') lab.change(id); } };
};
