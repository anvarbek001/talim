/** O'zgarmas tok motori: magnit maydonidagi ramka, Amper kuchlari va kollektor. */
export default ({ THREE, V, scene, view, studio, solid, glossy, metal, box, tube, sprite, pointer, params, labels, readout, info, format }) => {
    const [ARM, LONG] = [0.9, 2.4];
    studio({ floor: -2.6, light: 2.4 });
    Object.assign(view, { distance: 10, theta: 0.65, phi: 1.15, min: 4, max: 24 });
    const poles = [[-1, 0xd6404a, 'N'], [1, 0x3f63d8, 'S']].map(([side, color, name]) => {
        const magnet = box(1.1, 2.4, 3, glossy(color), [side * 2.2, 0, 0]);
        const mark = sprite(name, { size: 0.7 });
        mark.position.set(side * 2.2, 1.6, 0);
        scene.add(magnet, mark);
        return magnet;
    });
    scene.add(box(5.5, 0.35, 3, metal(0x5b6480), [0, -1.5, 0]));
    const copper = metal(0xe39a62);
    const rotor = new THREE.Group();
    const corners = [V(-ARM, 0, LONG / 2), V(-ARM, 0, -LONG / 2), V(ARM, 0, -LONG / 2), V(ARM, 0, LONG / 2)];
    [[0, 1], [1, 2], [2, 3]].forEach(([a, b]) => rotor.add(tube(corners[a], corners[b], 0.07, copper)));
    rotor.add(tube(corners[0], V(-0.16, 0, 1.5), 0.07, copper), tube(corners[3], V(0.16, 0, 1.5), 0.07, copper), tube(V(0, 0, -2.3), V(0, 0, 2.5), 0.05, metal()));
    [0, 1].forEach((i) => { const half = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.24, 0.55, 32, 1, false, i * Math.PI + 0.12, Math.PI - 0.24).rotateX(Math.PI / 2), copper); half.position.z = 1.8; rotor.add(half); });
    scene.add(solid(rotor));
    const coal = glossy(0x2a2d3a);
    scene.add(box(0.3, 0.25, 0.4, coal, [-0.42, 0, 1.8]), box(0.3, 0.25, 0.4, coal, [0.42, 0, 1.8]), tube(V(-0.55, 0, 1.8), V(-1.6, -1.4, 2.6), 0.05, glossy(0xd6404a)), tube(V(0.55, 0, 1.8), V(1.6, -1.4, 2.6), 0.05, glossy(0x3f63d8)));
    poles.forEach((pole) => { pole.receiveShadow = true; });
    const field = [-0.8, 0, 0.8].map((z) => { const arrow = pointer(0x5fd38d, 0.025); arrow.userData.aim(V(-1.6, 0.9, z), V(1.6, 0.9, z)); scene.add(arrow); return arrow; });
    const forces = [0, 1].map(() => { const arrow = pointer(0xffd15c, 0.06); scene.add(arrow); return arrow; });
    let angle = 0.3;
    let speed = 0;
    const refresh = () => info(labels.title, labels.notes[!params.current ? 'off' : params.commutator ? 'on' : 'none']);
    refresh();
    return {
        change: refresh,
        step(dt) {
            /* Ramka 100 o'ramli, tomoni 10 sm. Kollektorsiz tok yo'nalishi almashmaydi va ramka muvozanatda to'xtaydi. */
            const force = params.current * params.field * 0.1 * 100;
            const flip = params.commutator ? Math.sign(Math.cos(angle)) || 1 : 1;
            const torque = force * 0.1 * Math.cos(angle) * flip;
            speed += (torque * 4 - speed * (params.commutator ? 0.55 : 1.4)) * dt;
            angle += speed * dt * 2;
            rotor.rotation.z = angle;
            forces.forEach((arrow, i) => {
                const spot = V(Math.cos(angle), Math.sin(angle), 0).multiplyScalar(i ? ARM : -ARM);
                arrow.userData.aim(spot, spot.clone().add(V(0, (i ? 1 : -1) * flip * force * 0.28, 0)));
            });
            field.forEach((arrow) => { arrow.visible = params.field > 0; });
            readout('force', `${format(Math.abs(force), 2)} N`);
            readout('torque', `${format(Math.abs(torque), 2)} N·m`);
            readout('speed', format(Math.abs(speed) * 60, 0));
        },
    };
};
