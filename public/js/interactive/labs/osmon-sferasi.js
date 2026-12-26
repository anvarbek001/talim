/** Osmon sferasi va geografik kenglik. */
export default ({ THREE, V, gallery, part, ball, tube, person, metal, glossy, params, labels, readout, format }) => gallery({
    main: () => {
        const group = new THREE.Group();
        const R = 3;
        const [lat, decl] = [params.lat, params.decl].map((d) => (d * Math.PI) / 180);
        group.add(new THREE.Mesh(new THREE.SphereGeometry(R, 64, 48), glossy(0x4a6bd8, { transparent: true, opacity: 0.13, depthWrite: false })));
        const ground = new THREE.Mesh(new THREE.CylinderGeometry(R, R, 0.06, 72), glossy(0x4f7f33, { transparent: true, opacity: 0.75 }));
        part(group, 'ufq', ground, [-3.6, -0.7, 1.4], [-2.4, 0, 1.4]);
        const watcher = person({ height: 0.6 });
        watcher.position.y = 0.03;
        group.add(watcher);
        /* Shimol +x tomonda: olam o'qi ufqqa kenglik burchagi ostida og'gan. */
        const sky = new THREE.Group();
        sky.rotation.z = lat - Math.PI / 2;
        const pole = V(0, 1, 0).applyAxisAngle(V(0, 0, 1), lat - Math.PI / 2);
        part(group, 'qutb', ball(0.11, 0xffd15c, pole.clone().multiplyScalar(R).toArray(), [1, 1, 1], { emissive: 0xffd15c, emissiveIntensity: 0.8 }), pole.clone().multiplyScalar(R + 0.9).toArray());
        part(group, 'zenit', ball(0.08, 0xffffff, [0, R, 0]), [-1.4, R + 0.6, 0]);
        const ring = (d, color, width) => { const mesh = new THREE.Mesh(new THREE.TorusGeometry(R * Math.cos(d), width, 10, 120).rotateX(Math.PI / 2), glossy(color, { emissive: color, emissiveIntensity: 0.35 })); mesh.position.y = R * Math.sin(d); return mesh; };
        sky.add(tube(V(0, -R * 1.12, 0), V(0, R * 1.12, 0), 0.03, metal()), ring(decl, 0xff6b6b, 0.03));
        group.add(sky);
        const belt = ring(0, 0x5fd3ff, 0.022);
        belt.rotation.z = lat - Math.PI / 2;
        part(group, 'ekv', belt, [0, -1.8, 3], [0, 0, R]);
        const star = ball(0.13, 0xffffff, [0, 0, 0], [1, 1, 1], { emissive: 0xffffff, emissiveIntensity: 1 });
        sky.add(star);
        group.userData.step = (dt, time) => { star.position.set(Math.cos(time * 0.6) * R * Math.cos(decl), R * Math.sin(decl), Math.sin(time * 0.6) * R * Math.cos(decl)); };
        group.userData.step(0, 0);
        const height = 90 - Math.abs(params.lat - params.decl);
        readout('pole', `${params.lat}°`);
        readout('top', `${format(height, 0)}°`);
        readout('kind', labels.kinds[params.decl >= 90 - params.lat ? 1 : params.decl <= params.lat - 90 ? 2 : 0]);
        return group;
    },
}, { only: true, camera: { distance: 10.5, theta: 0.35, phi: 1.2 } });
