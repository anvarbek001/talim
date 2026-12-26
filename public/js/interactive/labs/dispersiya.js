/** Yorug'lik dispersiyasi: prizma va kamalak. */
export default ({ THREE, V, gallery, glossy, params, readout, format }) => gallery({
    main: () => {
        const group = new THREE.Group();
        const size = 3.4;
        const [A, B, C] = [V(0, size * 0.577, 0), V(-size / 2, -size * 0.289, 0), V(size / 2, -size * 0.289, 0)];
        const shape = new THREE.Shape([A, B, C].map((p) => new THREE.Vector2(p.x, p.y)));
        const prism = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 2, bevelEnabled: true, bevelSize: 0.03, bevelThickness: 0.03 }).translate(0, 0, -1), glossy(0xd6ecff, { transparent: true, opacity: 0.3, roughness: 0.03, depthWrite: false }));
        group.add(prism);
        const [n0, step] = params.glass === 'flint' ? [1.61, 0.05] : [1.513, 0.018];
        const beam = (from, to, color, r) => { const mesh = new THREE.Mesh(new THREE.CylinderGeometry(r, r, from.distanceTo(to), 12, 1, true), new THREE.MeshBasicMaterial({ color, transparent: true, opacity: 0.9, blending: THREE.AdditiveBlending, depthWrite: false })); mesh.position.copy(from).add(to).multiplyScalar(0.5); mesh.quaternion.setFromUnitVectors(V(0, 1, 0), to.clone().sub(from).normalize()); return mesh; };
        /* Snellius qonuni vektor ko'rinishida. */
        const bend = (way, normal, ratio) => { const cos = -normal.dot(way); const k = 1 - ratio * ratio * (1 - cos * cos); return k < 0 ? null : way.clone().multiplyScalar(ratio).addScaledVector(normal, ratio * cos - Math.sqrt(k)); };
        const left = V(-Math.cos(Math.PI / 6), Math.sin(Math.PI / 6), 0);
        const right = V(Math.cos(Math.PI / 6), Math.sin(Math.PI / 6), 0);
        const enter = A.clone().lerp(B, 0.52);
        const incoming = left.clone().negate().applyAxisAngle(V(0, 0, 1), (params.angle * Math.PI) / 180);
        group.add(beam(enter.clone().addScaledVector(incoming, -5), enter, 0xffffff, 0.05));
        const angles = [];
        [0xff2a2a, 0xff8a1f, 0xffe03a, 0x3fe05a, 0x3fc8ff, 0x3f5aff, 0x9a3fff].forEach((color, i) => {
            const n = n0 + (step * i) / 6;
            const inside = bend(incoming, left, 1 / n);
            const t = (A.clone().sub(enter).dot(right)) / inside.dot(right);
            const exit = enter.clone().addScaledVector(inside, t);
            group.add(beam(enter, exit, color, 0.02));
            const out = bend(inside, right.clone().negate(), n);
            if (!out) return;
            angles.push(Math.atan2(out.y, out.x));
            group.add(beam(exit, exit.clone().addScaledVector(out, 5), color, 0.045));
        });
        readout('red', format(n0, 3));
        readout('violet', format(n0 + step, 3));
        readout('spread', angles.length > 1 ? `${format((Math.abs(angles[0] - angles[angles.length - 1]) * 180) / Math.PI, 1)}°` : '—');
        return group;
    },
}, { only: true, camera: { distance: 12, theta: 0.15, phi: 1.4 } });
