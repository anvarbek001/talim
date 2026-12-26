/** Ikki yoqli burchak va uning chiziqli burchagi: kitob varaqlaridek ochiladigan ikki yarim tekislik. */
export default ({ THREE, V, scene, view, studio, glossy, metal, tube, sprite, params, labels, readout, info, format, dispose }) => {
    studio({ light: 2.3 });
    Object.assign(view, { distance: 11, theta: 0.55, phi: 1.1, min: 4, max: 26 });
    view.target.set(0, 0.8, 0);
    const half = (color) => {
        const group = new THREE.Group();
        group.add(new THREE.Mesh(new THREE.BoxGeometry(3.6, 0.05, 5).translate(1.8, 0, 0), glossy(color, { transparent: true, opacity: 0.5, side: THREE.DoubleSide, depthWrite: false })));
        scene.add(group);
        return group;
    };
    const [fixed, turning] = [half(0x5aa9ff), half(0xff9f55)];
    fixed.rotation.z = 0;
    scene.add(tube(V(0, 0, -2.9), V(0, 0, 2.9), 0.06, metal(0xf4f6ff)));
    let marks = null;
    let angle = 0;
    const draw = () => {
        turning.rotation.z = angle;
        if (marks) dispose(marks);
        marks = new THREE.Group();
        const z = params.place;
        const P = V(0, 0, z);
        const [A, B] = [V(2.6, 0, z), V(Math.cos(angle) * 2.6, Math.sin(angle) * 2.6, z)];
        const red = glossy(0xff5f6b, { emissive: 0xff3040, emissiveIntensity: 0.4 });
        marks.add(tube(P, A, 0.045, red), tube(P, B, 0.045, red));
        const arc = Array.from({ length: 33 }, (_, i) => V(Math.cos((angle * i) / 32) * 0.9, Math.sin((angle * i) / 32) * 0.9, z));
        if (angle > 0.05) marks.add(new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(arc), 32, 0.03, 8), glossy(0xffd15c, { emissive: 0xffd15c, emissiveIntensity: 0.5 })));
        [['A', A], ['B', B], ['P', P.clone().add(V(-0.3, -0.3, 0))]].forEach(([text, at]) => { const mark = sprite(text, { size: 0.46 }); mark.position.copy(at).add(V(0, 0.3, 0)); marks.add(mark); });
        const degrees = sprite(`${Math.round((angle * 180) / Math.PI)}°`, { size: 0.55, color: '#FFD15C' });
        degrees.position.set(Math.cos(angle / 2) * 1.5, Math.sin(angle / 2) * 1.5, z);
        marks.add(degrees);
        scene.add(marks);
    };
    const refresh = () => {
        const a = (params.angle * Math.PI) / 180;
        readout('linear', `${format(params.angle, 0)}°`);
        readout('kind', labels.kinds[params.angle < 90 ? 'sharp' : params.angle === 90 ? 'right' : params.angle < 180 ? 'blunt' : 'flat']);
        readout('shadow', format(params.angle === 90 ? 0 : 10 * Math.abs(Math.cos(a)), 2));
        info(labels.title, labels.note);
        angle = a;
        draw();
    };
    refresh();
    return { change: refresh };
};
