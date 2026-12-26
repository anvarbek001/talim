/** (a + b)³: katta kub 8 ta bo'lakka ajraladi — a³, uchta a²b, uchta ab² va b³. */
export default ({ THREE, V, scene, view, studio, glossy, sprite, box, params, labels, readout, info, format, set, dispose }) => {
    const COLORS = [0x3f7fe8, 0x5fd38d, 0xffb13d, 0xff5f6b];
    const NAMES = ['a³', 'a²b', 'ab²', 'b³'];
    studio({ floor: -2.6, light: 2.4 });
    Object.assign(view, { distance: 12, theta: 0.65, phi: 1.1, min: 4, max: 30 });
    let model = null;
    let open = 0;
    const build = () => {
        if (model) dispose(model);
        model = new THREE.Group();
        const [a, b] = [params.a, params.b];
        const unit = 3.6 / (a + b);
        for (let n = 0; n < 8; n++) {
            const bits = [n & 1, (n >> 1) & 1, (n >> 2) & 1];
            const kind = bits[0] + bits[1] + bits[2];
            const size = bits.map((bit) => (bit ? b : a) * unit);
            const block = box(...size.map((s) => s - 0.03), glossy(COLORS[kind]));
            block.userData.home = V(...bits.map((bit) => (bit ? a : -b) * unit * 0.5));
            block.userData.way = V(...bits.map((bit) => (bit ? 1 : -1)));
            block.castShadow = true;
            const mark = sprite(NAMES[kind], { size: 0.42 });
            block.add(mark);
            model.add(block);
        }
        scene.add(model);
        const values = [a ** 3, 3 * a * a * b, 3 * a * b * b, b ** 3];
        ['cube', 'first', 'second', 'last'].forEach((id, i) => readout(id, format(values[i], 1)));
        readout('sum', `${format((a + b) ** 3, 1)}`);
        info('(a + b)³ = a³ + 3a²b + 3ab² + b³', labels.note);
    };
    build();
    return {
        change(id) { if (id !== 'open') build(); },
        action() { set('open', params.open > 50 ? 0 : 100); },
        step(dt) {
            open += (params.open / 100 - open) * Math.min(1, dt * 3);
            model.children.forEach((block) => { block.position.copy(block.userData.home).addScaledVector(block.userData.way, open * 0.85); block.children[0].visible = open > 0.25; });
        },
    };
};
