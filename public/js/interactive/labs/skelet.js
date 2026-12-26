/** Odam skeleti: bosiladigan suyaklar va bo'limlar. O'lchamlar — katta odam nisbatlari (1 birlik ≈ 25 sm). */
export default ({ THREE, V, gallery, part, glossy, tube, params }) => {
    const bone = () => glossy(0xf1e6cf, { roughness: 0.5, clearcoat: 0.35 });
    const lump = (r, scale, at, paint) => { const mesh = new THREE.Mesh(new THREE.SphereGeometry(r, 24, 18), paint); mesh.scale.set(...scale); mesh.position.set(...at); return mesh; };
    const curve = (points, r, paint) => new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points), 28, r, 8), paint);
    /** Uzun suyak: ikki uchi yo'g'onroq. */
    const long = (a, b, r, paint) => { const group = new THREE.Group(); group.add(tube(a, b, r, paint)); [a, b].forEach((p) => group.add(lump(r * 1.7, [1, 0.85, 1], p.toArray(), paint))); return group; };
    const body = () => {
        const all = new THREE.Group();
        const add = (id, meshes, at, from) => { const group = new THREE.Group(); group.add(...meshes); part(all, id, group, at, from); return group; };
        const dark = glossy(0x1a1d2c, { clearcoat: 0 });
        const p = Object.fromEntries(['skull', 'spine', 'ribs', 'shoulder', 'arm', 'hand', 'pelvis', 'thigh', 'shin', 'foot'].map((id) => [id, bone()]));
        const jaw = curve([V(-0.27, 3.02, 0), V(-0.24, 2.78, 0.16), V(0, 2.7, 0.33), V(0.24, 2.78, 0.16), V(0.27, 3.02, 0)], 0.055, p.skull);
        jaw.name = 'jaw';
        const teeth = [2.87, 2.82].flatMap((y) => Array.from({ length: 8 }, (_, i) => { const a = (i / 7 - 0.5) * 1.5; return lump(0.028, [0.9, 1.1, 0.7], [Math.sin(a) * 0.2, y, 0.13 + Math.cos(a) * 0.2], p.skull); }));
        const skull = add('skull', [lump(0.42, [0.86, 1, 1.05], [0, 3.32, 0], p.skull), lump(0.26, [0.9, 0.9, 0.8], [0, 3, 0.16], p.skull), jaw, ...teeth, ...[-1, 1].flatMap((s) => [lump(0.1, [1, 1, 0.5], [s * 0.15, 3.2, 0.36], dark), lump(0.055, [2, 0.6, 0.7], [s * 0.25, 3.05, 0.27], p.skull)]), lump(0.05, [0.7, 1.3, 0.5], [0, 3.02, 0.37], dark)], [1.5, 3.6, 0], [0.35, 3.4, 0]);
        const spot = (i) => V(0, 2.62 - i * 0.123, -0.16 + Math.sin(i * 0.34 + 0.6) * -0.09);
        add('spine', Array.from({ length: 24 }, (_, i) => { const at = spot(i); const size = 0.075 + i * 0.0025; const vertebra = new THREE.Group(); vertebra.add(new THREE.Mesh(new THREE.CylinderGeometry(size, size, 0.085, 18), p.spine), tube(V(0, 0, 0), V(0, -0.05, -0.2), 0.024, p.spine, 8), tube(V(-0.14, 0, -0.06), V(0.14, 0, -0.06), 0.02, p.spine, 8)); vertebra.position.copy(at); return vertebra; }), [-1.9, 0.35, 0], [-0.05, 0.4, -0.1]);
        add('ribs', [...Array.from({ length: 10 }, (_, i) => { const y = 1.95 - i * 0.123; const w = 0.36 + Math.sin((i + 1) * 0.3) * 0.22; const back = spot(6 + i); const front = i < 7; return [-1, 1].map((s) => curve([back, V(s * w * 0.75, y - 0.02, -0.26), V(s * w, y - 0.13, 0.02), V(s * w * 0.72, y - 0.24, 0.3), front ? V(s * 0.06, y - 0.2 + i * 0.03, 0.38) : V(s * w * 0.45, y - 0.22, 0.37)], 0.027, p.ribs)); }).flat(), new THREE.Mesh(new THREE.CapsuleGeometry(0.055, 0.62, 6, 14), p.ribs)], [1.9, 1.7, 0], [0.55, 1.6, 0]).children.at(-1).position.set(0, 1.55, 0.39);
        add('shoulder', [-1, 1].flatMap((s) => { const blade = new THREE.Mesh(new THREE.ConeGeometry(0.24, 0.55, 3), p.shoulder); blade.position.set(s * 0.5, 1.8, -0.32); blade.rotation.set(Math.PI, 0, 0); blade.scale.z = 0.25; return [curve([V(s * 0.05, 1.98, 0.33), V(s * 0.35, 2.06, 0.22), V(s * 0.72, 2.08, -0.02)], 0.035, p.shoulder), blade]; }), [-1.9, 2.35, 0], [-0.5, 2.06, 0.1]);
        const arms = [-1, 1].map((s) => {
            const swing = new THREE.Group();
            swing.position.set(s * 0.78, 2, -0.03);
            swing.add(long(V(0, 0, 0), V(s * 0.1, -1.2, 0), 0.055, p.arm), long(V(s * 0.08, -1.27, 0), V(s * 0.13, -2.2, 0.08), 0.036, p.arm), long(V(s * 0.17, -1.27, 0), V(s * 0.23, -2.2, 0.08), 0.036, p.arm));
            return swing;
        });
        add('arm', arms, [2.1, 0.9, 0], [0.9, 0.9, 0]);
        arms.forEach((swing, i) => {
            const s = i ? 1 : -1;
            const palm = new THREE.Group();
            for (let f = 0; f < 5; f++) {
                const x = s * (0.1 + f * 0.045);
                const size = [0.42, 0.55, 0.6, 0.56, 0.44][f];
                [0, 0.42, 0.72].forEach((k, n) => palm.add(long(V(x + s * f * 0.012, -2.3 - size * k, 0.1), V(x + s * f * 0.02, -2.3 - size * [0.38, 0.68, 1][n], 0.12), 0.015, p.hand)));
            }
            palm.add(...Array.from({ length: 6 }, (_, n) => lump(0.035, [1, 1, 1], [s * (0.12 + (n % 3) * 0.055), -2.24 - Math.floor(n / 3) * 0.05, 0.09], p.hand)));
            palm.traverse((mesh) => { mesh.userData.pick = 'hand'; });
            swing.add(palm);
        });
        add('pelvis', [...[-1, 1].flatMap((s) => { const wing = new THREE.Mesh(new THREE.SphereGeometry(0.42, 28, 18, 0, Math.PI * 2, 0.5, 1.2), p.pelvis); wing.material.side = THREE.DoubleSide; wing.scale.set(0.75, 0.9, 0.4); wing.position.set(s * 0.27, -0.55, -0.08); wing.rotation.set(0.35, 0, s * -0.55); return [wing, curve([V(s * 0.36, -0.62, -0.02), V(s * 0.28, -0.86, 0.12), V(s * 0.04, -0.8, 0.2)], 0.055, p.pelvis), curve([V(s * 0.34, -0.66, -0.06), V(s * 0.24, -1.02, 0), V(s * 0.06, -0.86, 0.17)], 0.05, p.pelvis)]; }), (() => { const wedge = new THREE.Mesh(new THREE.ConeGeometry(0.16, 0.5, 16), p.pelvis); wedge.rotation.x = Math.PI + 0.25; wedge.scale.z = 0.6; wedge.position.set(0, -0.6, -0.22); return wedge; })()], [-1.9, -0.7, 0], [-0.4, -0.6, 0]);
        const legs = [-1, 1].map((s) => {
            const swing = new THREE.Group();
            swing.position.set(s * 0.42, -0.72, -0.02);
            const thigh = long(V(0, -0.06, 0), V(s * -0.1, -1.7, 0.03), 0.075, p.thigh);
            thigh.add(lump(0.11, [1, 1, 1], [s * -0.1, 0, 0], p.thigh));
            const knee = new THREE.Group();
            knee.position.set(s * -0.1, -1.78, 0.03);
            knee.add(lump(0.09, [1, 1, 0.55], [0, 0.03, 0.14], p.thigh), long(V(0, -0.05, 0), V(0, -1.55, -0.02), 0.06, p.shin), long(V(s * 0.12, -0.12, -0.03), V(s * 0.1, -1.55, -0.03), 0.028, p.shin));
            const foot = new THREE.Group();
            foot.add(lump(0.11, [0.8, 0.8, 1.2], [0, -1.68, -0.1], p.foot), lump(0.09, [1.1, 0.7, 1.2], [0, -1.64, 0.08], p.foot));
            for (let f = 0; f < 5; f++) foot.add(long(V((f - 2) * 0.035, -1.68, 0.14), V((f - 2) * 0.06, -1.74, 0.42), 0.018, p.foot), long(V((f - 2) * 0.06, -1.74, 0.45), V((f - 2) * 0.065, -1.76, 0.58 - Math.abs(f - 1) * 0.02), 0.016, p.foot));
            [[thigh, 'thigh'], [foot, 'foot']].forEach(([piece, id]) => piece.traverse((mesh) => { mesh.userData.pick = id; }));
            knee.children.slice(1).forEach((piece) => piece.traverse((mesh) => { mesh.userData.pick = 'shin'; }));
            knee.add(foot);
            swing.add(thigh, knee);
            all.add(swing);
            return { swing, knee };
        });
        [['thigh', [1.8, -1.6, 0], [0.4, -1.6, 0]], ['shin', [-1.8, -3, 0], [-0.32, -3, 0]], ['foot', [1.8, -4.1, 0], [0.35, -4.2, 0.2]], ['hand', [-2.2, -0.3, 0], [-1, -0.5, 0]]].forEach(([id, at, from]) => part(all, id, new THREE.Group(), at, from));
        all.position.y = 0.35;
        all.userData.step = (dt, clock) => {
            const go = params.walk ? 1 : 0;
            legs.forEach(({ swing, knee }, i) => { const t = clock * 3.4 + i * Math.PI; swing.rotation.x = Math.sin(t) * 0.45 * go; knee.rotation.x = Math.max(0, Math.cos(t)) * 0.75 * go; });
            arms.forEach((swing, i) => { swing.rotation.x = -Math.sin(clock * 3.4 + i * Math.PI) * 0.4 * go; });
            skull.rotation.y = Math.sin(clock * 0.6) * 0.06;
        };
        return all;
    };
    const lab = gallery({ body }, { only: true, floor: -4.2, camera: { distance: 13, theta: 0.3, phi: 1.45 } });
    return { ...lab, change(id) { if (id !== 'walk') lab.change(id); } };
};
