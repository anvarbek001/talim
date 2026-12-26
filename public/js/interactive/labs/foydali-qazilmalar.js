/** Foydali qazilma konlari: neft va gaz tuzog'i, ko'mir qatlami, ruda tomiri. Burg'i chuqurligi boshqariladi. */
export default ({ THREE, V, scene, view, studio, solid, dispose, glossy, stone, metal, box, tube, tree, sprite, params, labels, readout, info, format, optionLabel }) => {
    const [W, D, UNIT] = [9, 4, 1 / 700];
    studio({ light: 2.6, reach: 8 });
    Object.assign(view, { distance: 13, theta: 0.35, phi: 1.2, min: 5, max: 30, fit: 1.3 });
    view.target.set(0, -1.2, 0);
    /* Har kon: qatlamlar pastdan yuqoriga — [id, rang, ustki chegara funksiyasi (m)] */
    const fold = (x) => Math.exp(-x * x * 0.32) * 900;
    const SITES = {
        oil: { x: 0, top: 2600, layers: [['granite', 0x8a5a55, (x) => 3400 - fold(x) * 0.8], ['water', 0x3f7fc8, () => 2550], ['oil', 0x2a1d14, (x) => Math.max(2100, 2500 - fold(x))], ['gas', 0xe8c95a, (x) => 2500 - fold(x)], ['clay', 0x6f7f8a, (x) => 2100 - fold(x)], ['lime', 0xd9d2b8, (x) => 1300 - fold(x) * 0.6], ['sand', 0xd8b070, () => 60]] },
        coal: { x: 0.8, top: 900, layers: [['granite', 0x8a5a55, () => 2700], ['clay', 0x6f7f8a, (x) => 1500 + x * 60], ['coal', 0x17171c, (x) => 1050 + x * 60], ['clay', 0x7b8b95, (x) => 760 + x * 60], ['coal', 0x17171c, (x) => 560 + x * 60], ['sand', 0xd8b070, () => 60]] },
        ore: { x: 1.2, top: 1200, layers: [['granite', 0x8a5a55, (x) => 1900 - Math.exp(-((x - 1.2) ** 2) * 0.5) * 1100], ['lime', 0xd9d2b8, () => 700], ['clay', 0x6f7f8a, () => 420], ['sand', 0xd8b070, () => 60]] },
    };
    const LOW = 3700;
    let model = null;
    let drill = null;
    let shown = 0;
    let last = '';
    const build = () => {
        if (model) dispose(model);
        const { x: at, layers } = SITES[params.site];
        model = new THREE.Group();
        const N = 90;
        const xs = Array.from({ length: N + 1 }, (_, i) => (i / N - 0.5) * W);
        layers.forEach(([id, color, top], i) => {
            const below = i ? layers[i - 1][2] : () => LOW;
            const [upper, lower] = [xs.map((x) => Math.min(top(x), below(x))), xs.map((x) => below(x))];
            const paint = ['oil', 'coal'].includes(id) ? glossy(color) : id === 'gas' ? glossy(color, { emissive: color, emissiveIntensity: 0.15 }) : stone(color);
            /* Qalinligi bor bo'laklar alohida shakllarga ajratiladi. */
            let run = [];
            const flush = () => {
                if (run.length > 1) {
                    const shape = new THREE.Shape([...run.map((n) => new THREE.Vector2(xs[n], -upper[n] * UNIT)), ...run.slice().reverse().map((n) => new THREE.Vector2(xs[n], -lower[n] * UNIT))]);
                    const mesh = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: D, bevelEnabled: false }), paint);
                    mesh.position.z = -D / 2;
                    mesh.userData.pick = id;
                    model.add(mesh);
                }
                run = [];
            };
            xs.forEach((_, n) => { if (lower[n] - upper[n] > 4) run.push(n); else flush(); });
            flush();
        });
        if (params.site === 'ore') {
            const gold = metal(0xe0a030, { roughness: 0.35 });
            [[1.2, 1900, 1.1, 640], [1.4, 1500, 2.4, 760], [1, 1400, -0.4, 720]].forEach(([x1, d1, x2, d2]) => { const vein = tube(V(x1, -d1 * UNIT, D / 2 + 0.02), V(x2, -d2 * UNIT, D / 2 + 0.02), 0.09, gold); vein.userData.pick = 'ore'; model.add(vein); });
        }
        const grass = box(W, 0.09, D, stone(0x7fa85a), [0, 0, 0]);
        model.add(grass, tree(-3.4, -0.8, 1.2, 3), tree(-2.7, 0.9, 0.9, 5), tree(3.8, -1, 1.1, 8));
        const steel = metal(0xc9455e);
        const rig = new THREE.Group();
        [[-1, -1], [1, -1], [1, 1], [-1, 1]].forEach(([a, b]) => rig.add(tube(V(a * 0.36, 0, b * 0.36), V(a * 0.08, 2, b * 0.08), 0.03, steel, 8)));
        [0.5, 1, 1.5].forEach((y) => { const s = 0.36 - y * 0.14; [[-1, -1, 1, -1], [1, -1, 1, 1], [1, 1, -1, 1], [-1, 1, -1, -1]].forEach(([a, b, c, d]) => rig.add(tube(V(a * s, y, b * s), V(c * s, y, d * s), 0.018, steel, 6))); });
        rig.position.set(at, 0.04, D / 2 - 0.42);
        model.add(rig);
        drill = new THREE.Group();
        const pipe = new THREE.Mesh(new THREE.CylinderGeometry(0.045, 0.045, 1, 16).translate(0, -0.5, 0), metal(0xf4f6ff));
        const bit = new THREE.Mesh(new THREE.ConeGeometry(0.13, 0.26, 12).rotateX(Math.PI), glossy(0xffd15c, { emissive: 0xffa000, emissiveIntensity: 0.4 }));
        drill.add(pipe, bit);
        /* Burg'i old yuzada ko'rinib turadi. */
        drill.position.set(at, 0, D / 2 + 0.06);
        model.add(drill);
        [...new Set(layers.map(([id]) => id))].forEach((id) => {
            const i = layers.findIndex((layer) => layer[0] === id);
            const x = ['oil', 'gas'].includes(id) ? -0.5 : -W / 2 + 0.9;
            const [a, b] = [Math.min(layers[i][2](x), i ? layers[i - 1][2](x) : LOW), i ? layers[i - 1][2](x) : LOW];
            if (b - a < 60) return;
            const mark = sprite(labels.layers[id][0], { size: 0.3 });
            mark.position.set(x - (['oil', 'gas'].includes(id) ? 0.3 : 0), (-(a + b) / 2) * UNIT, D / 2 + 0.12);
            mark.userData.pick = id;
            model.add(mark);
        });
        scene.add(solid(model));
        last = '';
    };
    build();
    return {
        change(id) { if (id === 'site') build(); },
        pick(id) { if (labels.layers[id]) info(...labels.layers[id]); },
        step(dt) {
            shown += (params.depth - shown) * Math.min(1, dt * 2);
            const tall = Math.max(0.01, shown * UNIT);
            drill.children[0].scale.y = tall;
            drill.children[1].position.y = -tall - 0.1;
            drill.rotation.y += dt * 9;
            const { x, layers } = SITES[params.site];
            let id = null;
            for (let i = layers.length - 1; i >= 0; i--) { const [a, b] = [layers[i][2](x), i ? layers[i - 1][2](x) : LOW]; if (shown >= a && shown < b) id = layers[i][0]; }
            if (params.site === 'ore' && shown > 850 && shown < 1700) id = 'ore';
            readout('depth', `${format(shown, 0)} m`);
            readout('rock', id ? labels.layers[id][0] : '—');
            /* Geotermik gradiyent: har 100 m da o'rtacha 3 °C. */
            readout('heat', `${format(15 + shown * 0.03, 0)} °C`);
            readout('site', optionLabel('site'));
            if (id && id !== last) { last = id; info(...labels.layers[id]); }
        },
    };
};
