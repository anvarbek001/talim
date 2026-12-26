/** Kosmik tezliklar va orbitalar. */
export default ({ THREE, V, gallery, ball, earth, stars, tube, wood, route, params, labels, readout, format }) => {
    stars(3000);
    const lab = gallery({
    main: () => {
        const group = new THREE.Group();
        const R = 1.5;
        const home = earth(R);
        const height = 0.12;
        group.add(home, new THREE.Mesh(new THREE.ConeGeometry(0.14, height + 0.03, 24).translate(0, R + height / 2, 0), wood()));
        /* Birliklar: R = 6371 km; GM = 398600 km³/s². */
        const scale = 6371 / R;
        const [start, gm] = [(R + height) * scale, 398600];
        const { v } = params;
        const energy = (v * v) / 2 - gm / start;
        const spin = start * v;
        const e = Math.sqrt(Math.max(0, 1 + (2 * energy * spin * spin) / (gm * gm)));
        const p = (spin * spin) / gm;
        const low = v * v < gm / start;
        const points = [];
        let hit = false;
        for (let i = 0; i <= 240; i++) {
            const a = (i / 240) * Math.PI * 2;
            const r = p / (1 + (low ? -e : e) * Math.cos(a)) / scale;
            if (r < 0 || r > 14) break;
            if (r < R) { hit = true; break; }
            points.push(V(Math.sin(a) * r, Math.cos(a) * r, 0));
        }
        const open = energy >= 0;
        const road = route(points, hit ? 0xff6b6b : open ? 0xffa24d : 0x5ff0b0, 0.022, 300);
        const probe = ball(0.09, 0xffffff, [0, 0, 0], [1, 1, 1], { emissive: 0xffffff, emissiveIntensity: 0.6 });
        group.add(road.mesh, probe);
        let way = 0;
        group.userData.step = (dt) => { home.rotation.y += dt * 0.05; way += dt * (hit ? 0.5 : 0.2); if (way > (hit || open ? 1.25 : 1)) way = 0; probe.position.copy(road.progress(Math.min(1, way))); };
        const a = -gm / (2 * energy);
        const minutes = (2 * Math.PI * Math.sqrt(a ** 3 / gm)) / 60;
        readout('kind', hit ? labels.fall : open ? labels.open : e < 0.03 ? labels.circle : labels.ellipse);
        readout('far', hit || open ? '—' : `${format(Math.round((a * (1 + e) - 6371) / 100) * 100, 0)} km`);
        readout('period', hit || open ? '—' : minutes < 180 ? `${format(minutes, 0)} ${labels.min}` : `${format(minutes / 60, 1)} ${labels.hour}`);
        return group;
    },
}, { only: true, camera: { distance: 11, theta: 0.2, phi: 1.35 } });
    return { ...lab, action: () => lab.change() };
};
