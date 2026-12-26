/** Ekologik piramida va 10 % qoidasi. */
export default ({ THREE, gallery, part, ball, hose, glossy, dice, params, readout, format }) => {
    return gallery({
        main: () => {
            const group = new THREE.Group();
            const k = params.rate / 100;
            const energy = [0, 1, 2, 3].map((i) => params.base * k ** i);
            /* Eni energiyaga mos, lekin 1000 barobar farq ko'rinishi uchun ildiz shkalasida. */
            const width = (i) => 6.4 * (energy[i] / 20000) ** 0.25;
            ['plant', 'grass', 'frog', 'eagle'].forEach((id, i) => {
                const slab = new THREE.Mesh(new THREE.CylinderGeometry(width(i) * 0.5, width(i) * 0.56, 0.85, 4).rotateY(Math.PI / 4), glossy([0x4f9a4a, 0xc9d04a, 0xe0903a, 0xc9455e][i], { flatShading: true }));
                slab.position.y = -2.4 + i * 1.3;
                part(group, id, slab, [i % 2 ? -3.6 : 3.6, -2.2 + i * 1.3, 0], [(i % 2 ? -1 : 1) * width(i) * 0.38, -2.4 + i * 1.3, 0]);
            });
            const random = dice(4);
            for (let i = 0; i < 90; i++) { const [x, z] = [(random() - 0.5) * width(0) * 0.7, (random() - 0.5) * width(0) * 0.7]; if (Math.max(Math.abs(x), Math.abs(z)) > width(1) * 0.42) group.add(hose([[x, -2, z], [x + 0.05, -1.8, z], [x + 0.12, -1.55, z]], 0.02, 0x7fd05a)); }
            /* Yuqoriga ko'tarilayotgan energiya donalari pog'ona sari siyraklashadi. */
            const sparks = Array.from({ length: 24 }, (_, i) => { const spark = ball(0.07, 0xffe08a, [0, 0, 0], [1, 1, 1], { emissive: 0xffc04d, emissiveIntensity: 1 }); spark.userData.turn = i * 2.4; group.add(spark); return spark; });
            group.userData.step = (dt, time) => sparks.forEach((spark, i) => { const t = (time * 0.12 + i / 24) % 1; const level = i % 8 === 0 ? 3 : i % 3 === 0 ? 2 : 1; const y = t * level * 1.3; spark.visible = y < level * 1.3 - 0.05; const r = width(Math.min(3, Math.floor(y / 1.3) + 1)) * 0.5 + 0.12; spark.position.set(Math.cos(spark.userData.turn) * r, -2.2 + y, Math.sin(spark.userData.turn) * r); });
            ['first', 'second', 'third'].forEach((id, i) => readout(id, `${format(energy[i + 1], 1)} kJ`));
            return group;
        },
    }, { only: true, camera: { distance: 11.5, theta: 0.45, phi: 1.25 } });
};
