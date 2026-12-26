/** Neyron: nerv impulsi akson bo'ylab va sinaps orqali o'tishi. */
export default ({ THREE, V, gallery, part, glossy, halo, params, labels, readout, info, format, dice }) => {
    const branch = (points, r, paint) => new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points), 24, r, 10), paint);
    let send = () => {};
    const neuron = () => {
        const all = new THREE.Group();
        const random = dice(17);
        const flesh = glossy(0xe0a24a);
        const soma = new THREE.Mesh(new THREE.IcosahedronGeometry(0.75, 5), glossy(0xe0a24a, { transparent: true, opacity: 0.6, depthWrite: false }));
        soma.position.x = -4;
        part(all, 'soma', soma, [-4.6, -2.1, 0], [-4.2, -0.6, 0]);
        const nucleus = new THREE.Mesh(new THREE.SphereGeometry(0.3, 32, 24), glossy(0x7a4fd0));
        nucleus.position.x = -4;
        part(all, 'nucleus', nucleus, [-2.7, -1.6, 0]);
        const dendrites = new THREE.Group();
        for (let i = 0; i < 9; i++) {
            const a = 0.75 + (i / 8) * 4.8;
            const way = V(Math.cos(a), Math.sin(a), (random() - 0.5) * 1.3).normalize();
            const [start, middle] = [V(-4, 0, 0).addScaledVector(way, 0.6), V(-4, 0, 0).addScaledVector(way, 1.5)];
            dendrites.add(branch([start, V(-4, 0, 0).addScaledVector(way, 1.05).add(V(0, 0.08, 0.05)), middle], 0.09, flesh));
            [-0.5, 0.4].forEach((turn) => { const twig = way.clone().applyAxisAngle(V(0, 0, 1), turn); dendrites.add(branch([middle, middle.clone().addScaledVector(twig, 0.5).add(V(0, 0, 0.1)), middle.clone().addScaledVector(twig, 0.95)], 0.045, flesh)); });
        }
        part(all, 'dendrite', dendrites, [-4.6, 2.9, 0], [-4.2, 1.6, 0]);
        const line = new THREE.CatmullRomCurve3([V(-3.4, 0, 0), V(-2, 0.18, 0), V(0, -0.15, 0), V(2, 0.12, 0), V(3.4, 0, 0)]);
        part(all, 'axon', new THREE.Mesh(new THREE.TubeGeometry(line, 120, 0.09, 14), flesh), [0.1, -1.6, 0], [0.1, -0.1, 0]);
        if (params.myelin) {
            const sheath = new THREE.Group();
            for (let i = 0; i < 6; i++) {
                const piece = new THREE.CatmullRomCurve3(Array.from({ length: 6 }, (_, n) => line.getPointAt(0.08 + i * 0.145 + (n / 5) * 0.12)));
                sheath.add(new THREE.Mesh(new THREE.TubeGeometry(piece, 20, 0.23, 20), glossy(0x7fb8e8, { transparent: true, opacity: 0.75 })));
                [0, 1].forEach((k) => { const cap = new THREE.Mesh(new THREE.SphereGeometry(0.23, 20, 14), glossy(0x7fb8e8)); cap.scale.x = 0.4; cap.position.copy(piece.getPointAt(k)); sheath.add(cap); });
            }
            part(all, 'myelin', sheath, [-0.9, 1.5, 0], [-0.9, 0.2, 0]);
        }
        const ends = new THREE.Group();
        const bulb = new THREE.Mesh(new THREE.SphereGeometry(0.62, 40, 28), glossy(0xe0a24a, { transparent: true, opacity: 0.45, depthWrite: false }));
        bulb.scale.set(0.8, 1.2, 1.1);
        bulb.position.x = 3.75;
        ends.add(bulb);
        part(all, 'synapse', ends, [3.6, 1.9, 0], [3.8, 0.7, 0]);
        const target = new THREE.Mesh(new THREE.CapsuleGeometry(0.5, 2.6, 12, 32), glossy(0xc9576a));
        target.position.x = 5.1;
        part(all, 'target', target, [5.6, -2.5, 0], [5.1, -1.5, 0]);
        const vesicles = Array.from({ length: 34 }, () => { const dot = new THREE.Mesh(new THREE.SphereGeometry(0.055, 12, 10), glossy(0x5fd38d, { emissive: 0x2fbf6b, emissiveIntensity: 0.6 })); dot.userData.home = V(3.75 + (random() - 0.5) * 0.6, (random() - 0.5) * 1.1, (random() - 0.5) * 0.9); all.add(dot); return dot; });
        const spark = halo(0x7fe3ff, 1.7, 1);
        all.add(spark);
        let k = 0;
        send = () => { k = 0; };
        all.userData.step = (dt) => {
            /* Miyelinsiz aksonda impuls sekin, to'xtovsiz; miyelinli aksonda Ranvye bo'g'imlaridan sakrab o'tadi. */
            k += dt * (params.myelin ? 0.55 : 0.13);
            if (k > 1.9 + (params.myelin ? 0.6 : 0)) k = 0;
            const shown = Math.min(1, k);
            spark.visible = k < 1;
            const hop = params.myelin ? Math.min(1, Math.round((shown - 0.07) / 0.145) * 0.145 + 0.07) : shown;
            spark.position.copy(line.getPointAt(Math.max(0, hop)));
            const cross = Math.min(1, Math.max(0, (k - 1) / (params.myelin ? 0.7 : 0.35)));
            vesicles.forEach((dot, i) => { const own = Math.min(1, Math.max(0, cross * 1.6 - (i % 7) * 0.08)); dot.position.copy(dot.userData.home); dot.position.x += (4.58 - dot.userData.home.x) * own; });
            target.material.emissive?.setHex(cross > 0.8 ? 0x7a1f30 : 0x000000);
        };
        readout('speed', `${params.myelin ? '100' : '1'} m/s`);
        readout('time', `${format(params.myelin ? 10 : 1000, 0)} ms`);
        return all;
    };
    const lab = gallery({ neuron }, { only: true, camera: { distance: 13, theta: 0.15, phi: 1.35, fit: 1.6 } });
    const tell = () => info(labels.title, labels.speeds[params.myelin ? 'fast' : 'slow']);
    tell();
    return { ...lab, change(id) { lab.change(id); tell(); }, action() { send(); } };
};
