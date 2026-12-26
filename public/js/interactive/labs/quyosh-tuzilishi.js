/** Quyosh tuzilishi va energiyasi. */
export default ({ THREE, gallery, part, stars, halo, hose, bake }) => {
    stars(3000);
    return gallery({
        main: () => {
            const group = new THREE.Group();
            /* Old choragi kesilgan ichma-ich sharlar. */
            const layer = (r, color, glow) => { const material = new THREE.MeshStandardMaterial({ color, emissive: color, emissiveIntensity: glow, roughness: 0.8, side: THREE.DoubleSide, map: bake('sand', 0, 512) }); material.emissiveMap = material.map; const mesh = new THREE.Mesh(new THREE.SphereGeometry(r, 72, 54, Math.PI, Math.PI * 1.5), material); [0, Math.PI / 2].forEach((turn) => { const face = new THREE.Mesh(new THREE.CircleGeometry(r, 64, -Math.PI / 2, Math.PI), material); face.rotation.y = turn ? -Math.PI / 2 : 0; mesh.add(face); }); return mesh; };
            const core = new THREE.Mesh(new THREE.SphereGeometry(0.8, 48, 36), new THREE.MeshStandardMaterial({ color: 0xffffff, emissive: 0xfff2c0, emissiveIntensity: 1.4 }));
            part(group, 'foto', layer(3, 0xff9a2a, 0.75), [-3.4, 2.4, 0], [-1.9, 2.1, 0.6]);
            part(group, 'konv', layer(2.94, 0xff6a1a, 0.6), [3.5, 2.5, 0.6], [1.7, 1.9, 0.02]);
            part(group, 'nur', layer(2.1, 0xffc04d, 0.85), [3.7, 0.9, 0.6], [1.3, 0.8, 0.04]);
            group.children.filter((child) => child.isMesh).forEach((mesh, i) => { mesh.position.z += i * 0.012; mesh.position.x += i * 0.012; });
            part(group, 'yadro', core, [3.6, -0.7, 1], [0.6, -0.2, 0.5]);
            const loops = new THREE.Group();
            [[-2.6, 1.6], [-2.95, -0.7], [0.4, 3]].forEach(([x, y]) => { const start = Math.atan2(y, x); loops.add(hose(Array.from({ length: 13 }, (_, i) => { const t = i / 12; const r = 2.96 + Math.sin(t * Math.PI) * 0.95; const a = start - t * 0.34; return [Math.cos(a) * r, Math.sin(a) * r, Math.sin(t * Math.PI) * 0.12]; }), 0.055, 0xff5a2a, { emissive: 0xff4a1a, emissiveIntensity: 1 })); });
            part(group, 'xromo', loops, [-3.7, -1.9, 0], [-3.5, -0.9, 0]);
            const crown = halo(0xffb45a, 15, 0.55);
            crown.position.z = -1.5;
            group.add(crown);
            part(group, 'toj', new THREE.Group(), [1.4, 4, 0], [1, 3.5, 0]);
            group.userData.step = (dt, time) => { core.scale.setScalar(1 + Math.sin(time * 3) * 0.025); crown.material.opacity = 0.5 + Math.sin(time * 1.3) * 0.06; loops.children.forEach((loop, i) => loop.scale.setScalar(1 + Math.sin(time * 0.9 + i * 2) * 0.03)); };
            return group;
        },
    }, { camera: { distance: 12, theta: 0.45, phi: 1.35 }, light: 1 });
};
