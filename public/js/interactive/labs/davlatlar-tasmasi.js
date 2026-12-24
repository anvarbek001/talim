/** Vatanimiz hududidagi davlatlar: umumiy vaqt o'qi bo'ylab joylashgan 3D ustunlar. */
export default function states({ THREE, scene, view, studio, solid, box, sprite, wood, metal, tube, V, params, labels, readout, info, set, onFrame, narrow }) {
    const STATES = { somoniylar: [819, 999, 0], qoraxoniylar: [999, 1212, 1], gaznaviylar: [962, 1186, 2], xorazmshohlar: [1097, 1231, 0], chigatoy: [1227, 1370, 1], temuriylar: [1370, 1507, 0], shayboniylar: [1500, 1601, 1], ashtarxoniylar: [1601, 1756, 1], xiva: [1511, 1920, 2], qoqon: [1709, 1876, 0], mangitlar: [1756, 1920, 1] };
    const COLORS = [0x3f74d8, 0x2fa58a, 0xd9823a, 0xb0508f, 0x7f63d6, 0xe0b13a, 0x3aa3c4, 0xd05a5a, 0x5fae4e, 0xc77a2e, 0x6c86b8];
    const [from, to] = [800, 1930];
    const x = (year) => ((year - from) / (to - from) - 0.5) * 15;
    studio({ floor: -0.02, reach: 10, light: 2.4 });
    Object.assign(view, { distance: 14, theta: 0.12, phi: 0.95, min: 5, max: 34, fit: 1.6 });
    const table = box(15.8, 0.3, 5.4, wood('#5a3a22', [4, 1]), [0, -0.18, 0.1]);
    scene.add(solid(table));
    for (let year = 800; year <= 1900; year += 100) {
        const label = sprite(String(year), { size: narrow ? 0.46 : 0.32, color: '#C5D0F5' });
        label.position.set(x(year), 0.2, 2.45);
        if (!narrow || year % 200 === 0) scene.add(label);
        scene.add(box(0.02, 0.012, 4.4, metal(0xc9a55a), [x(year), -0.02, 0]));
    }
    const slabs = Object.entries(STATES).map(([id, [start, end, row]], i) => {
        const width = x(end) - x(start) - 0.05;
        const mesh = box(width, 0.5, 1.05, new THREE.MeshPhysicalMaterial({ color: COLORS[i], emissive: COLORS[i], emissiveIntensity: 0, roughness: 0.35, clearcoat: 0.8 }), [x(start) + width / 2, 0.25, 1.4 - row * 1.4]);
        mesh.userData.pick = id;
        const label = sprite(labels.states[id][0].split(' (')[0], { size: narrow ? 0.42 : 0.29 });
        mesh.add(label);
        label.position.set(0, 0.62, 0);
        scene.add(solid(mesh));
        return { id, start, end, mesh, label, up: 0, lift: row === 1 && ['chigatoy', 'ashtarxoniylar'].includes(id) ? 0.95 : 0.6 };
    });
    const pane = new THREE.Mesh(new THREE.PlaneGeometry(4.9, 1.9).rotateY(Math.PI / 2), new THREE.MeshBasicMaterial({ color: 0xffd15c, transparent: true, opacity: 0.2, side: THREE.DoubleSide, depthWrite: false }));
    const edge = tube(V(0, 0, 2.45), V(0, 1.9, 2.45), 0.03, new THREE.MeshStandardMaterial({ color: 0xffd15c, emissive: 0xffb020, emissiveIntensity: 0.8 }));
    const hand = new THREE.Group().add(pane, edge);
    pane.position.y = 0.95;
    scene.add(hand);
    let auto = false;
    let year = params.year;
    let chosen = null;
    const now = () => slabs.filter(({ start, end }) => params.year >= start && params.year < end);
    const refresh = () => {
        const alive = now();
        readout('year', String(Math.round(params.year)));
        readout('century', labels.century.replace(':n', ['VIII', 'IX', 'X', 'XI', 'XII', 'XIII', 'XIV', 'XV', 'XVI', 'XVII', 'XVIII', 'XIX', 'XX'][Math.ceil(params.year / 100) - 8]));
        readout('states', alive.length ? alive.map(({ id }) => labels.states[id][0]).join(', ') : '—');
        const shown = alive.find(({ id }) => id === chosen) ?? alive[alive.length - 1];
        if (shown) info(`${labels.states[shown.id][0]} (${labels.states[shown.id][1]})`, labels.states[shown.id][2]);
    };
    refresh();
    onFrame((dt) => {
        if (auto) { const next = params.year + dt * 45; if (next >= 1920) auto = false; set('year', Math.min(1920, Math.round(next * 10) / 10)); refresh(); }
        year += (params.year - year) * (1 - Math.exp(-dt * 9));
        hand.position.x = x(year);
        slabs.forEach((slab) => {
            const goal = year >= slab.start && year < slab.end ? 1 : 0;
            slab.up += (goal - slab.up) * (1 - Math.exp(-dt * 6));
            slab.mesh.scale.y = 1 + slab.up * 0.7;
            slab.mesh.position.y = 0.25 * slab.mesh.scale.y;
            slab.mesh.material.emissiveIntensity = slab.up * 0.4;
            slab.label.position.y = 0.25 + (slab.lift - 0.25) / slab.mesh.scale.y;
            slab.label.scale.y = (narrow ? 0.42 : 0.29) / slab.mesh.scale.y;
        });
    });
    return { change() { chosen = null; refresh(); }, action() { auto = !auto; if (auto && params.year >= 1920) set('year', 800); }, pick(id) { chosen = id; auto = false; set('year', Math.round((STATES[id][0] + STATES[id][1]) / 2)); refresh(); } };
}
