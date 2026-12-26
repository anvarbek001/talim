/** Galaktikalar turlari. */
export default ({ THREE, gallery, stars, halo, dice }) => {
    stars(2500);
    const cloud = (count, place, size = 1.6) => {
        const random = dice(33);
        const spots = new Float32Array(count * 3);
        const tints = new Float32Array(count * 3);
        const color = new THREE.Color();
        const gauss = () => (random() + random() + random() + random() - 2) / 2;
        for (let i = 0; i < count; i++) { const [x, y, z, hue, light] = place(random, gauss); spots.set([x, y, z], i * 3); color.setHSL(hue, 0.75, light).toArray(tints, i * 3); }
        const geometry = new THREE.BufferGeometry();
        geometry.setAttribute('position', new THREE.BufferAttribute(spots, 3));
        geometry.setAttribute('color', new THREE.BufferAttribute(tints, 3));
        return new THREE.Points(geometry, new THREE.PointsMaterial({ size, sizeAttenuation: false, vertexColors: true, transparent: true, opacity: 0.38, blending: THREE.AdditiveBlending, depthWrite: false }));
    };
    const build = (points, glow, speed) => () => {
        const group = new THREE.Group();
        const disc = new THREE.Group();
        disc.add(points(), ...glow);
        group.add(disc);
        group.rotation.x = 0.35;
        group.userData.step = (dt) => { disc.rotation.y += dt * speed; };
        return group;
    };
    /* Yenglar logarifmik spiral bo'ylab, markazda yo'g'on bo'rtma. */
    const arms = (count, bar) => () => cloud(26000, (random, gauss) => {
        if (random() < 0.22) { const r = Math.abs(gauss()) * 1.1; const a = random() * 6.28; return bar && random() < 0.6 ? [gauss() * 2.4, gauss() * 0.3, gauss() * 0.45, 0.09, 0.5] : [Math.cos(a) * r, gauss() * 0.55, Math.sin(a) * r, 0.1, 0.5]; }
        const r = 0.9 + random() ** 0.8 * 3.6;
        const a = Math.log(r / 0.7) * 2.3 + (Math.floor(random() * count) * 6.28) / count + (gauss() * 1.7) / Math.sqrt(r);
        const young = random() < 0.16;
        return [Math.cos(a) * r, gauss() * 0.13, Math.sin(a) * r, young ? 0.93 : 0.6 - (1 - r / 4.5) * 0.12, young ? 0.55 : 0.28 + random() * 0.3];
    });
    return gallery({
        barred: build(arms(2, true), [halo(0xffd9a0, 3.4, 0.8)], -0.12),
        spiral: build(arms(4, false), [halo(0xffe0b0, 3.8, 0.9)], -0.12),
        elliptic: build(() => cloud(22000, (random, gauss) => { const k = random() ** 0.7; return [gauss() * 4.6 * k, gauss() * 2.9 * k, gauss() * 3.2 * k, 0.07 + random() * 0.03, 0.25 + random() * 0.3]; }), [halo(0xffc890, 5, 0.7)], 0.03),
        irregular: build(() => { const lumps = [[0, 0, 0, 1.6], [1.9, 0.4, 0.8, 0.9], [-1.7, -0.3, 1, 1], [0.8, 0.2, -1.8, 0.8], [-1.1, 0.5, -1.2, 0.6]]; return cloud(16000, (random, gauss) => { const [x, y, z, r] = lumps[Math.floor(random() * lumps.length)]; return [x + gauss() * r * 1.8, y + gauss() * r * 0.8, z + gauss() * r * 1.8, random() < 0.2 ? 0.93 : 0.58, 0.25 + random() * 0.35]; }); }, [halo(0x9fc4ff, 2.6, 0.45)], 0.04),
    }, { camera: { distance: 11.5, theta: 0.4, phi: 0.95 }, light: 1 });
};
