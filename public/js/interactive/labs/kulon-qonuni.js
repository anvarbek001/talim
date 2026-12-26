/** Kulon qonuni. */
export default ({ THREE, V, gallery, ball, sprite, pointer, tube, metal, params, labels, readout, format }) => gallery({
    main: () => {
        const group = new THREE.Group();
        const { q1, q2, r } = params;
        const force = (0.009 * Math.abs(q1 * q2)) / (r * r);
        const reach = Math.min(2.6, Math.sqrt(force) * 4);
        const half = r * 1.35;
        [[q1, -half, 1], [q2, half, -1]].forEach(([q, x, inward]) => {
            const orb = ball(0.32 + Math.abs(q) * 0.055, q > 0 ? 0xff5f6b : q < 0 ? 0x5f8bff : 0x9aa3bd, [x, 0, 0]);
            const sign = sprite(q > 0 ? '+' : q < 0 ? '−' : '0', { size: 0.7 });
            sign.position.set(x, 1.1, 0);
            group.add(orb, sign, tube(V(x, 3.6, 0), V(x, 0.3, 0), 0.015, metal()));
            if (!force) return;
            const arrow = pointer(0xffd15c, 0.07);
            const way = q1 * q2 < 0 ? inward : -inward;
            arrow.userData.aim(V(x, 0, 0.75), V(x + way * reach, 0, 0.75));
            group.add(arrow);
        });
        group.add(tube(V(-half, -1.4, 0), V(half, -1.4, 0), 0.025, metal()), tube(V(-half, -1.55, 0), V(-half, -1.25, 0), 0.025, metal()), tube(V(half, -1.55, 0), V(half, -1.25, 0), 0.025, metal()));
        const size = sprite(`r = ${format(r, 1)} m`, { size: 0.45 });
        size.position.set(0, -1.85, 0);
        group.add(size);
        readout('force', `${format(force, 3)} N`);
        readout('kind', !force ? labels.none : q1 * q2 < 0 ? labels.pull : labels.push);
        return group;
    },
}, { only: true, camera: { distance: 12, theta: 0.15, phi: 1.4 } });
