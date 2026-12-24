/** O'zbekistonning mashhur minoralari bir xil masshtabda (1 birlik = 10 m), odam va 9 qavatli uy bilan taqqoslash. */
export default function minarets({ THREE, scene, view, studio, solid, outdoors, texture, box, person, lathe, stone, sprite, dice, V, params, labels, readout, format, info, set, onFrame, optionLabel, narrow }) {
    const sunlight = studio({ light: 3, environment: 0.45, reach: 13 });
    sunlight.shadow.mapSize.set(2048, 2048);
    outdoors({ ground: 0x7d6a46 });
    Object.assign(view, { distance: 14, theta: 0.12, phi: 1.36, min: 3, max: 40, fit: 1.4 });
    /** Minora sirti: gorizontal belbog'lar. bands: [rang, naqsh rangi] ro'yxati. */
    function skin(bands, columns = 56) {
        const paint = (relief) => (ctx, w, h) => {
            const random = dice(11);
            const tall = h / bands.length;
            bands.forEach(([ground, ink, motif], i) => {
                const y = i * tall;
                ctx.fillStyle = relief ? '#777' : ground;
                ctx.fillRect(0, y, w, tall);
                const cell = w / columns;
                for (let r = 0; r < tall / cell; r++) for (let c = 0; c < columns; c++) {
                    const on = motif === 'check' ? (r + c) % 2 : motif === 'rhomb' ? (r + c) % 4 === 0 || (r - c + 400) % 4 === 0 : motif === 'line' ? r % 3 === 0 : 0;
                    ctx.fillStyle = relief ? (on ? '#fff' : `hsl(0 0% ${38 + random() * 12}%)`) : on ? ink : `rgba(0,0,0,${random() * 0.12})`;
                    ctx.fillRect(c * cell + 1, y + r * cell + 1, cell - 2, cell - 2);
                }
                ctx.fillStyle = relief ? '#fff' : ink;
                ctx.fillRect(0, y, w, 4);
            });
        };
        return new THREE.MeshPhysicalMaterial({ map: texture(1024, 2048, paint(false)), bumpMap: texture(1024, 2048, paint(true), { color: false }), bumpScale: 5, roughness: 0.65, clearcoat: 0.25 });
    }
    const [clay, light, blue, green, white] = ['#c1935b', '#e0b77c', '#2458b0', '#1f8f86', '#eef0e6'];
    const kalonBands = Array.from({ length: 14 }, (_, i) => [clay, i === 3 ? '#2aa3b5' : light, ['check', 'rhomb', 'line'][i % 3]]);
    const lantern = (r, y, h, material) => {
        const group = new THREE.Group();
        const cup = lathe([[r * 0.86, y - h * 0.3], [r * 0.95, y - h * 0.16], [r * 1.18, y], [r * 1.18, y + 0.03], [0.01, y + 0.03]], material);
        group.add(cup);
        for (let k = 0; k < 16; k++) { const a = (k / 16) * Math.PI * 2; group.add(box(0.07, h * 0.62, 0.07, material, [Math.cos(a) * r * 1.02, y + h * 0.33, Math.sin(a) * r * 1.02])); }
        group.add(new THREE.Mesh(new THREE.CylinderGeometry(r * 0.72, r * 0.72, h * 0.6, 24), stone(0x5b4330)));
        group.children[group.children.length - 1].position.y = y + h * 0.32;
        group.add(lathe([[r * 1.12, y + h * 0.63], [r * 1.24, y + h * 0.78], [r * 1.2, y + h * 0.86], [r * 0.5, y + h * 0.92], [0.01, y + h * 1.05]], material));
        return group;
    };
    const plain = stone(0xc99c62, { bumpScale: 2 });
    const TOWERS = {
        jarqorgon: () => { const g = new THREE.Group(); const shape = new THREE.Shape(); for (let i = 0; i <= 128; i++) { const a = (i / 128) * Math.PI * 2; const r = 0.225 + 0.035 * Math.abs(Math.sin(a * 8)); shape.lineTo(Math.cos(a) * r, Math.sin(a) * r); } const body = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 2, steps: 20, bevelEnabled: false }).rotateX(-Math.PI / 2), plain); const p = body.geometry.attributes.position; for (let i = 0; i < p.count; i++) { const k = 1 - 0.16 * (p.getY(i) / 2); p.setX(i, p.getX(i) * k); p.setZ(i, p.getZ(i) * k); } body.geometry.computeVertexNormals(); g.add(body, box(0.62, 0.16, 0.62, plain, [0, 0.08, 0])); return g; },
        kalon: () => { const g = new THREE.Group(); g.add(lathe([[0.45, 0], [0.44, 0.35], [0.39, 2], [0.32, 3.75]], skin(kalonBands), 64), lantern(0.32, 3.78, 0.78, plain)); return g; },
        vobkent: () => { const g = new THREE.Group(); g.add(lathe([[0.31, 0], [0.29, 0.4], [0.2, 2.2], [0.145, 3.25]], skin(kalonBands.slice(0, 9)), 48), lantern(0.15, 3.28, 0.6, plain)); return g; },
        kalta: () => { const g = new THREE.Group(); g.add(lathe([[0.71, 0], [0.69, 0.5], [0.6, 1.8], [0.47, 2.9], [0.01, 2.9]], skin([[blue, white, 'rhomb'], [green, white, 'line'], [white, green, 'check'], [green, blue, 'rhomb'], [blue, white, 'check'], [white, blue, 'line'], [green, white, 'rhomb'], [blue, green, 'check'], [green, white, 'rhomb']], 72), 72)); return g; },
        islomxoja: () => { const g = new THREE.Group(); const m = skin(Array.from({ length: 18 }, (_, i) => (i % 2 ? [clay, light, 'line'] : [[blue, white, 'rhomb'], [green, white, 'check'], [white, blue, 'rhomb']][(i / 2) % 3])), 40); g.add(lathe([[0.475, 0], [0.45, 0.4], [0.32, 3], [0.2, 4.9]], m, 56), lantern(0.2, 4.93, 0.7, skin([[blue, white, 'check']]))); return g; },
    };
    const keys = Object.keys(TOWERS);
    const spots = {};
    keys.forEach((key, i) => {
        const tower = TOWERS[key]();
        const x = (i - 2) * 2.5;
        spots[key] = x;
        tower.position.x = x;
        tower.traverse((o) => { if (o.isMesh) o.userData.pick = key; });
        const label = sprite(`${labels.towers[key][0]} m`, { size: narrow ? 0.6 : 0.42 });
        label.position.set(x, parseFloat(labels.towers[key][0].replace(',', '.')) / 10 + 0.5, 0);
        const man = person({ robe: 0xa33a2e });
        man.scale.multiplyScalar(0.1);
        man.position.set(x + 0.95, 0, 0.6);
        scene.add(solid(tower), label, solid(man));
    });
    /* To'qqiz qavatli uy — taxminan 27 m. */
    const house = new THREE.Group();
    const [panel, pane] = [stone(0xcfd3d8), new THREE.MeshPhysicalMaterial({ color: 0x5c7fa8, roughness: 0.08, metalness: 0.4, clearcoat: 1 })];
    house.add(box(3.6, 2.7, 1.2, panel, [0, 1.35, 0]));
    for (let f = 0; f < 9; f++) for (let k = 0; k < 9; k++) house.add(box(0.22, 0.15, 0.03, pane, [-1.6 + k * 0.4, 0.17 + f * 0.3, 0.605]));
    house.position.set(0, 0, -2.6);
    scene.add(solid(house));

    let moving = params.tower === 'kalon' ? 0 : 1;
    const refresh = (id) => {
        house.visible = params.house;
        const [height, year, city, fact] = labels.towers[params.tower];
        readout('height', `${height} m`);
        readout('year', year);
        readout('city', city);
        readout('floors', `≈ ${format(Math.round(parseFloat(height.replace(',', '.')) / 3), 0)}`);
        info(optionLabel('tower'), fact);
        if (id === 'tower') moving = 1;
    };
    view.target.set(0, 2.6, 0);
    refresh();
    onFrame((dt) => {
        if (moving <= 0) return;
        moving -= dt * 0.7;
        const k = 1 - Math.exp(-dt * 4);
        view.target.lerp(V(spots[params.tower], 2.3, 0), k);
        view.distance += (9.5 - view.distance) * k;
    });
    return { change: refresh, action() { view.target.set(0, 2.6, 0); view.distance = 14; moving = 0; }, pick(id) { set('tower', id); refresh('tower'); } };
}
