/** Difraksion panjara. */
export default ({ THREE, V, gallery, box, glossy, params, readout, format }) => gallery({
    main: () => {
        const group = new THREE.Group();
        /* To'lqin uzunligi → rang tusi: tayanch nuqtalar orasida chiziqli. */
        const hues = [[400, 0.77], [440, 0.68], [490, 0.5], [530, 0.33], [580, 0.16], [620, 0.03], [700, 0]];
        const tint = (nm) => { const i = Math.max(1, hues.findIndex(([edge]) => edge >= nm)); const [[a, from], [b, to]] = [hues[i - 1], hues[i]]; return new THREE.Color().setHSL(from + ((to - from) * (nm - a)) / (b - a), 1, 0.55); };
        const d = 1e6 / params.lines;
        const plate = new THREE.Group();
        for (let i = -14; i <= 14; i++) plate.add(box(0.05, 2, 0.06, glossy(0x3a4468), [i * 0.09, 0, 2.6]));
        group.add(plate, box(9.5, 2.6, 0.1, glossy(0x1a2036, { roughness: 0.9, clearcoat: 0 }), [0, 0, -2.8]));
        const waves = params.white ? Array.from({ length: 13 }, (_, i) => 410 + i * 23) : [params.wave];
        const light = (color, opacity) => new THREE.MeshBasicMaterial({ color, transparent: true, opacity, blending: THREE.AdditiveBlending, depthWrite: false, side: THREE.DoubleSide });
        const beam = (from, to, color, opacity) => { const [a, b] = [V(...from), V(...to)]; const mesh = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.07, a.distanceTo(b), 12, 1, true), light(color, opacity)); mesh.position.copy(a).add(b).multiplyScalar(0.5); mesh.quaternion.setFromUnitVectors(V(0, 1, 0), b.sub(a).normalize()); return mesh; };
        group.add(beam([0, 0, 6], [0, 0, 2.6], params.white ? 0xffffff : tint(params.wave), 0.8));
        waves.forEach((nm) => {
            for (let k = -Math.floor(d / nm); k <= d / nm; k++) {
                if (params.white && !k && nm !== waves[0]) continue;
                const angle = Math.asin((k * nm) / d);
                const x = Math.tan(angle) * 5.35;
                if (Math.abs(x) > 4.7) continue;
                const color = params.white && !k ? 0xffffff : tint(nm);
                const line = new THREE.Mesh(new THREE.PlaneGeometry(params.white && k ? 0.1 * Math.abs(k) + 0.04 : 0.14, 2), light(color, 0.95));
                line.position.set(x, 0, -2.72);
                group.add(line, beam([0, 0, 2.6], [x, 0, -2.74], color, params.white ? 0.22 : 0.6));
            }
        });
        const nm = params.white ? 550 : params.wave;
        readout('period', `${format(d / 1000, 2)} µm`);
        readout('first', nm < d ? `${format((Math.asin(nm / d) * 180) / Math.PI, 1)}°` : '—');
        readout('orders', String(Math.floor(d / nm)));
        return group;
    },
}, { only: true, camera: { distance: 12, theta: 0.5, phi: 1.05 } });
