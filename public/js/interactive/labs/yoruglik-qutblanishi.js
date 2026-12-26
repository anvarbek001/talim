/** Yorug'likning qutblanishi: polyarizator va analizatordan o'tgan to'lqin, Malyus qonuni. */
export default ({ THREE, V, scene, view, studio, glossy, metal, halo, sprite, params, labels, readout, info, format }) => {
    const [FROM, FIRST, SECOND, TO] = [-6, -2, 2, 5.6];
    studio({ light: 1.8 });
    Object.assign(view, { distance: 13, theta: 0.55, phi: 1.15, min: 5, max: 30, fit: 1.4 });
    const board = document.createElement('canvas');
    board.width = board.height = 256;
    const ctx = board.getContext('2d');
    ctx.fillStyle = 'rgba(120, 140, 200, .35)';
    ctx.fillRect(0, 0, 256, 256);
    ctx.fillStyle = 'rgba(20, 26, 60, .8)';
    for (let i = 0; i < 16; i++) ctx.fillRect(i * 16, 0, 8, 256);
    const grate = new THREE.CanvasTexture(board);
    const filter = (x, name) => {
        const group = new THREE.Group();
        group.add(new THREE.Mesh(new THREE.CircleGeometry(1.5, 64).rotateY(Math.PI / 2), new THREE.MeshBasicMaterial({ map: grate, transparent: true, side: THREE.DoubleSide, depthWrite: false })), new THREE.Mesh(new THREE.TorusGeometry(1.55, 0.09, 16, 80).rotateY(Math.PI / 2), metal(0xb8bcc6)));
        group.position.x = x;
        const mark = sprite(name, { size: 0.42 });
        mark.position.set(x, 2.15, 0);
        scene.add(group, mark);
        return group;
    };
    const filters = [filter(FIRST, labels.first), filter(SECOND, labels.second)];
    const lamp = new THREE.Mesh(new THREE.SphereGeometry(0.3, 32, 24), new THREE.MeshBasicMaterial({ color: 0xfff1b8 }));
    lamp.position.x = FROM;
    const shine = halo(0xffd780, 3, 0.8);
    shine.position.x = FROM;
    const screen = new THREE.Mesh(new THREE.CylinderGeometry(1.5, 1.5, 0.1, 64).rotateZ(Math.PI / 2), glossy(0xffffff, { emissive: 0xffd780, clearcoat: 0 }));
    screen.position.x = TO;
    scene.add(lamp, shine, screen);
    const wave = (color) => { const line = new THREE.Line(new THREE.BufferGeometry(), new THREE.LineBasicMaterial({ color })); line.frustumCulled = false; scene.add(line); return line; };
    /* Tabiiy yorug'lik — hamma yo'nalishdagi tebranishlar aralashmasi. */
    const natural = [0, 1, 2, 3].map((i) => [wave([0xffd15c, 0xff9f55, 0xffe9a8, 0xffb37a][i]), (i * Math.PI) / 4]);
    const [middle, last] = [wave(0x5aa9ff), wave(0x5fd38d)];
    let clock = 0;
    const trace = (line, from, to, angle, size) => {
        line.visible = size > 0.01;
        line.geometry.dispose();
        line.geometry = new THREE.BufferGeometry().setFromPoints(Array.from({ length: 140 }, (_, i) => { const x = from + ((to - from) * i) / 139; const h = Math.sin(x * 5 - clock * 5) * size; return V(x, Math.cos(angle) * h, Math.sin(angle) * h); }));
    };
    const refresh = () => {
        const [a, b] = [params.first, params.second].map((value) => (value * Math.PI) / 180);
        filters[0].rotation.x = a;
        filters[1].rotation.x = b;
        const pass = Math.cos(b - a) ** 2;
        readout('angle', `${format(Math.abs(params.second - params.first), 0)}°`);
        readout('after', '50%');
        readout('result', `${format(pass * 50, 1)}%`);
        screen.material.emissiveIntensity = pass * 1.3;
        screen.material.color.setScalar(0.12 + pass * 0.8);
        info(labels.title, labels.notes[pass > 0.97 ? 'open' : pass < 0.03 ? 'closed' : 'part']);
    };
    refresh();
    const draw = () => {
        const [a, b] = [params.first, params.second].map((value) => (value * Math.PI) / 180);
        natural.forEach(([line, angle]) => trace(line, FROM + 0.3, FIRST, angle, 0.9));
        trace(middle, FIRST, SECOND, a, 0.9);
        trace(last, SECOND, TO, b, 0.9 * Math.abs(Math.cos(b - a)));
    };
    draw();
    return { change() { refresh(); draw(); }, step(dt) { clock += dt; draw(); } };
};
