/** Xarita proyeksiyalari: globus sirti ko'z oldida silindr, konus yoki tekislikka yoyiladi. */
export default ({ THREE, V, scene, view, studio, planetMaterial, params, labels, readout, info, format, optionLabel, set }) => {
    const [COLUMNS, ROWS, R] = [120, 80, 2];
    const rad = Math.PI / 180;
    studio({ light: 1.6, environment: 1 });
    Object.assign(view, { distance: 12, theta: 0, phi: 1.5, min: 4, max: 30, fit: 1.7 });
    const paint = planetMaterial('earth');
    Object.assign(paint, { side: THREE.DoubleSide, roughnessMap: null, roughness: 0.8 });
    const count = (COLUMNS + 1) * (ROWS + 1);
    const geometry = new THREE.PlaneGeometry(1, 1, COLUMNS, ROWS);
    const sheet = new THREE.Mesh(geometry, paint);
    sheet.frustumCulled = false;
    scene.add(sheet);
    /* Meridian va parallellar har 30° da; Tisso doiralari buzilishni ko'rsatadi. */
    const trace = (color) => { const line = new THREE.LineSegments(new THREE.BufferGeometry(), new THREE.LineBasicMaterial({ color, transparent: true, opacity: 0.8 })); line.frustumCulled = false; scene.add(line); return line; };
    const [net, rings] = [trace(0xffffff), trace(0xff5f6b)];
    const lines = [];
    for (let lon = -180; lon <= 180; lon += 30) for (let lat = -84; lat < 84; lat += 4) lines.push([lon, lat], [lon, lat + 4]);
    for (let lat = -60; lat <= 60; lat += 30) for (let lon = -180; lon < 180; lon += 4) lines.push([lon, lat], [lon + 4, lat]);
    const circles = [];
    for (let lon = -150; lon <= 150; lon += 60) for (let lat = -60; lat <= 60; lat += 30) for (let i = 0; i < 24; i++) [i, i + 1].forEach((n) => { const a = (n * Math.PI) / 12; const y = lat + Math.sin(a) * 7; circles.push([lon + (Math.cos(a) * 7) / Math.cos(y * rad), y]); });
    const globe = (lon, lat) => V(Math.cos(lat * rad) * Math.sin(lon * rad), Math.sin(lat * rad), Math.cos(lat * rad) * Math.cos(lon * rad)).multiplyScalar(R);
    const FLAT = {
        mercator: (lon, lat) => { const y = Math.max(-80, Math.min(80, lat)); return [lon * rad * 1.35, Math.log(Math.tan(Math.PI / 4 + (y * rad) / 2)) * 1.35]; },
        cylinder: (lon, lat) => [lon * rad * 1.5, lat * rad * 1.5],
        conic: (lon, lat) => { const n = Math.sin(45 * rad); const y = Math.max(-35, lat); const r = 1 / Math.tan(45 * rad) + (45 - y) * rad; return [r * Math.sin(n * lon * rad) * 1.7, 1.4 - r * Math.cos(n * lon * rad) * 1.7 + 0.6]; },
        azimuthal: (lon, lat) => { const r = (90 - lat) * rad; return [r * Math.sin(lon * rad) * 1.05, -r * Math.cos(lon * rad) * 1.05]; },
    };
    let shown = 0;
    let last = '';
    const rebuild = () => {
        const flat = FLAT[params.kind];
        /* Yoyilish: shar nuqtasi bilan tekis xarita nuqtasi orasida; o'rtada sirt biroz oldinga bo'rtadi. */
        const at = (lon, lat, up = 0) => {
            const [x, y] = flat(lon, lat);
            const p = globe(lon, lat).multiplyScalar(1 + up).multiplyScalar(1 - shown);
            return p.addScaledVector(V(x, y, up * 2), shown).add(V(0, 0, Math.sin(shown * Math.PI) * 0.6));
        };
        const spots = geometry.attributes.position;
        for (let i = 0; i < count; i++) { const p = at(((i % (COLUMNS + 1)) / COLUMNS) * 360 - 180, 90 - (Math.floor(i / (COLUMNS + 1)) / ROWS) * 180); spots.setXYZ(i, p.x, p.y, p.z); }
        spots.needsUpdate = true;
        geometry.computeVertexNormals();
        [[net, lines, 0.006], [rings, circles, 0.012]].forEach(([mesh, list, up]) => { mesh.geometry.dispose(); mesh.geometry = new THREE.BufferGeometry().setFromPoints(list.map(([lon, lat]) => at(lon, lat, up))); });
    };
    const refresh = () => {
        rings.visible = params.circles;
        /* 60° kenglikda yuza necha marta kattalashadi (ekvator yoki asosiy parallelga nisbatan). */
        const k = 1 / Math.cos(60 * rad);
        const area = { mercator: k * k, cylinder: k, conic: (1 - 15 * rad) * Math.sin(45 * rad) * k, azimuthal: (30 * rad) / Math.sin(30 * rad) }[params.kind];
        readout('best', labels.best[params.kind]);
        readout('keeps', labels.keeps[params.kind]);
        readout('area', `×${format(area, 2)}`);
        info(optionLabel('kind'), labels.notes[params.kind]);
    };
    refresh();
    rebuild();
    return {
        change() { refresh(); last = ''; },
        action() { set('open', params.open > 50 ? 0 : 100); },
        step(dt) {
            shown += (params.open / 100 - shown) * Math.min(1, dt * 2.5);
            const mark = `${params.kind}${shown.toFixed(3)}`;
            if (mark !== last) { last = mark; rebuild(); }
        },
    };
};
