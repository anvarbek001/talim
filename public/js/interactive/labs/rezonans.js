/** Majburiy tebranish va rezonans. */
export default ({ THREE, V, gallery, ball, tube, metal, wood, params, labels, readout, format }) => gallery({
    main: () => {
        const group = new THREE.Group();
        const top = 2.8;
        group.add(tube(V(-4.6, top, 0), V(4.6, top, 0), 0.07, wood()), ...[-4.6, 4.6].map((x) => tube(V(x, top, 0), V(x, -2.8, 0), 0.1, wood())));
        const drive = Math.sqrt(9.8 / params.drive);
        const lengths = [0.5, 1, 1.5, 2, 2.5];
        const swing = (x, length, color, r) => { const arm = new THREE.Group(); arm.position.set(x, top, 0); arm.add(tube(V(0, 0, 0), V(0, -length * 2, 0), 0.018, metal()), ball(r, color, [0, -length * 2, 0])); group.add(arm); return arm; };
        const lead = swing(-3.6, params.drive, 0xff5f6b, 0.34);
        const others = lengths.map((length, i) => {
            const own = Math.sqrt(9.8 / length);
            const c = params.loss * 0.06;
            const size = Math.min(0.75, (0.32 * c * 2.2) / Math.hypot(own * own - drive * drive, c * drive * 2.2) / c);
            return { arm: swing(-2.1 + i * 1.45, length, 0x5fd3ff, 0.22), size, lag: Math.atan2(c * drive * 2.2, own * own - drive * drive), length };
        });
        group.userData.step = (dt, time) => { lead.rotation.x = Math.sin(drive * time) * 0.45; others.forEach(({ arm, size, lag }) => { arm.rotation.x = Math.sin(drive * time - lag) * size; }); };
        const best = others.reduce((a, b) => (b.size > a.size ? b : a));
        readout('freq', `${format(drive / (2 * Math.PI))} Hz`);
        readout('match', `${labels.len} ${format(best.length, 1)} m`);
        return group;
    },
}, { only: true, camera: { distance: 12, theta: 0.6, phi: 1.3 } });
