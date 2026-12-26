/** Yulduzlar diagrammasi (Gersshprung–Rassel). */
export default ({ THREE, V, gallery, part, sprite, halo, pointer, dice, labels }) => gallery({
    main: () => {
        const group = new THREE.Group();
        /* x — harorat logarifmi (issiq chapda), y — yorqinlik logarifmi. */
        const spot = (t, l, z = 0) => V(-6 * (Math.log10(t) - 3.98), Math.log10(l) * 0.62 - 0.4, z);
        const tint = (t) => (t > 15000 ? 0x8fb4ff : t > 9000 ? 0xcfe0ff : t > 6500 ? 0xfff6ea : t > 5000 ? 0xffe08a : t > 3700 ? 0xffa95a : 0xff6b4a);
        const random = dice(17);
        const star = (t, l, r, z = 0) => { const paint = new THREE.MeshStandardMaterial({ color: tint(t), emissive: tint(t), emissiveIntensity: 0.9 }); const mesh = new THREE.Mesh(new THREE.SphereGeometry(r, 24, 18), paint); mesh.position.copy(spot(t, l, z)); return mesh; };
        for (let i = 0; i < 260; i++) { const t = 10 ** (3.45 + random() * 1.02); const l = (t / 5800) ** 6.2 * 10 ** ((random() - 0.5) * 0.7); group.add(star(t, l, 0.03 + Math.max(0, Math.log10(l) + 3) * 0.012, (random() - 0.5) * 0.8)); }
        for (let i = 0; i < 60; i++) group.add(star(3400 + random() * 1700, 10 ** (1.4 + random() * 1.4), 0.05 + random() * 0.04, (random() - 0.5) * 0.8), star(7000 + random() * 18000, 10 ** (-3.6 + random() * 1.4), 0.025, (random() - 0.5) * 0.8));
        [['quyosh', 5800, 1, 0.13, [0.8, -1]], ['sirius', 9900, 25, 0.17, [-1.2, -0.9]], ['rigel', 12000, 120000, 0.34, [-1, 0.8]], ['betel', 3500, 100000, 0.6, [0.2, 1.1]], ['aldeb', 3900, 440, 0.3, [1.4, -0.4]], ['proksima', 3000, 0.0017, 0.08, [-1.1, -0.6]], ['mitti', 25000, 0.056, 0.05, [0.4, -1]]].forEach(([id, t, l, r, [dx, dy]]) => {
            const mesh = star(t, l, r, 0.6);
            const glow = halo(tint(t), r * 6, 0.7);
            mesh.add(glow);
            part(group, id, mesh, mesh.position.clone().add(V(dx, dy, 0.2)).toArray());
        });
        const axes = [pointer(0x7f8bb0, 0.025), pointer(0x7f8bb0, 0.025)];
        axes[0].userData.aim(V(-3.6, -3, 0), V(4, -3, 0));
        axes[1].userData.aim(V(-3.6, -3, 0), V(-3.6, 3.6, 0));
        const word = (text, x, y) => { const label = sprite(text, { size: 0.36, color: '#B9C6F5' }); label.position.set(x, y, 0); return label; };
        group.add(...axes, word(labels.hot, -2.9, -3.4), word(labels.cold, 3.1, -3.4), word(labels.axis, -3.6, 3.95));
        return group;
    },
}, { only: true, camera: { distance: 11.5, theta: 0.2, phi: 1.4 } });
