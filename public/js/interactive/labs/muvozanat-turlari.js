/** Muvozanat turlari va og'irlik markazi. */
export default ({ THREE, V, gallery, ball, tube, box, glossy, stone, params, labels, readout, format }) => gallery({
    main: () => {
        const group = new THREE.Group();
        const { tilt, height, base } = params;
        const limit = (Math.atan(base / 2 / height) * 180) / Math.PI;
        group.add(box(9, 0.3, 4, stone(0x8a8f9f), [0, -2.65, 0]));
        const pivot = new THREE.Group();
        pivot.position.set(base / 2, -2.5, 0);
        const tower = new THREE.Group();
        tower.position.x = -base / 2;
        for (let i = 0; i < 6; i++) tower.add(box(base * (1 - i * 0.05), 0.66, base * 0.8, glossy(i % 2 ? 0xd9a441 : 0xb8622f), [0, 0.34 + i * 0.68, 0]));
        const heart = ball(0.17, 0xff3b4e, [0, height, base * 0.4 + 0.15]);
        tower.add(heart);
        pivot.add(tower);
        group.add(pivot);
        const plumb = tube(V(0, 0, 0), V(0, -1, 0), 0.03, glossy(0xff3b4e, { emissive: 0xff3b4e, emissiveIntensity: 0.5 }));
        const holder = new THREE.Group();
        holder.add(plumb);
        group.add(holder);
        const spot = V();
        const pose = (a) => {
            pivot.rotation.z = -a;
            spot.set(-base / 2, height, 0).applyAxisAngle(V(0, 0, 1), -a).add(pivot.position);
            holder.position.set(spot.x, spot.y, base * 0.4 + 0.15);
            holder.scale.y = Math.max(0.01, spot.y + 2.5);
        };
        const start = (tilt * Math.PI) / 180;
        const falls = tilt > limit;
        group.userData.step = (dt, time) => {
            const t = time % 4;
            pose(t < 1.2 ? start : falls ? Math.min(Math.PI / 2, start + (t - 1.2) ** 2 * 1.2) : start * Math.max(0, 1 - (t - 1.2) ** 2 * 1.4));
        };
        pose(start);
        readout('limit', `${format(limit, 1)}°`);
        readout('state', Math.abs(tilt - limit) < 0.5 ? labels.edge : falls ? labels.fall : labels.ok);
        return group;
    },
}, { only: true, camera: { distance: 12, theta: 0.3, phi: 1.35 } });
