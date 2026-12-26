/** Mol: bir xil sondagi zarralar har xil moddada qancha massa va hajm egallaydi. Yonida 1 litrli (10 sm) kub. */
export default ({ THREE, scene, view, studio, glossy, metal, box, sprite, params, labels, readout, info, format, optionLabel }) => {
    /* [molyar massa, zichlik g/sm³ (gazda null), rang, 1 molekuladagi atomlar soni] */
    const DATA = { h2o: [18, 1, 0x4fa8e8, 3], fe: [56, 7.87, 0xa9b0bd, 1], al: [27, 2.7, 0xdfe5ee, 1], nacl: [58.5, 2.16, 0xf6f7ff, 2], s: [32, 2.07, 0xffd640, 1], sugar: [342, 1.59, 0xfff6e2, 45], o2: [32, null, 0x7fb8ff, 2], co2: [44, null, 0xc9a7ff, 3] };
    const UNIT = 0.2;
    studio({ floor: 0, reach: 8, light: 2.5 });
    Object.assign(view, { theta: 0.5, phi: 1.2, min: 2, max: 30 });
    const litre = new THREE.LineSegments(new THREE.EdgesGeometry(new THREE.BoxGeometry(2, 2, 2)), new THREE.LineBasicMaterial({ color: 0xffd15c }));
    litre.position.set(1.7, 1, 0);
    const tag = sprite(labels.litre, { size: 0.32, color: '#FFD15C' });
    tag.position.set(1.7, 2.3, 0);
    scene.add(litre, tag);
    let sample = null;
    let side = 1;
    let shown = 0.2;
    const refresh = () => {
        const [mass, density, color, parts] = DATA[params.substance];
        const volume = density ? (mass * params.amount) / density : 22400 * params.amount;
        side = Math.cbrt(volume) * UNIT;
        if (sample) { scene.remove(sample); sample.geometry.dispose(); sample.material.dispose(); }
        const paint = ['fe', 'al'].includes(params.substance) ? metal(color) : glossy(color, density ? { transparent: params.substance === 'h2o', opacity: params.substance === 'h2o' ? 0.7 : 1 } : { transparent: true, opacity: 0.22, depthWrite: false });
        sample = box(1, 1, 1, paint);
        sample.castShadow = density !== null;
        scene.add(sample);
        view.distance = density ? 7 : 9 + side;
        view.target.set(density ? 0.6 : -side * 0.25, density ? 0.9 : side * 0.4, 0);
        const count = 6.022 * params.amount;
        readout('molar', `${format(mass, 1)} g/mol`);
        readout('mass', `${format(mass * params.amount, 1)} g`);
        readout('volume', density ? `${format(volume, 1)} cm³` : `${format(volume / 1000, 1)} l`);
        readout('count', count >= 10 ? `${format(count / 10, 2)}·10²⁴` : `${format(count, 2)}·10²³`);
        readout('atoms', `${format((count * parts) / 10, 2)}·10²⁴`);
        info(optionLabel('substance'), density ? labels.solid : labels.gas);
    };
    refresh();
    return {
        change: refresh,
        step(dt) {
            shown += (side - shown) * Math.min(1, dt * 5);
            sample.scale.setScalar(shown);
            sample.position.set(-shown / 2 + 0.2, shown / 2 + 0.002, 0);
        },
    };
};
