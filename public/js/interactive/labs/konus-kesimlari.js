/** Konus kesimlari: tekislik qiyaligiga qarab aylana, ellips, parabola yoki giperbola hosil bo'ladi. */
export default ({ THREE, V, scene, view, studio, glossy, params, labels, readout, info, format }) => {
    /* Konus yasovchisi asosga 55° qiya. */
    const [STEEP, TALL] = [55, 3];
    const K = 1 / Math.tan((STEEP * Math.PI) / 180);
    studio({ light: 2.3 });
    Object.assign(view, { distance: 11.5, theta: -0.9, phi: 0.85, min: 4, max: 26 });
    [1, -1].forEach((side) => {
        const cone = new THREE.Mesh(new THREE.ConeGeometry(TALL * K, TALL, 96, 1, true).translate(0, -TALL / 2, 0), glossy(0x5aa9ff, { transparent: true, opacity: 0.32, side: THREE.DoubleSide, depthWrite: false }));
        if (side > 0) cone.rotation.x = Math.PI;
        scene.add(cone);
    });
    const plane = new THREE.Mesh(new THREE.PlaneGeometry(5.6, 6.4).rotateX(-Math.PI / 2), glossy(0xffd15c, { transparent: true, opacity: 0.22, side: THREE.DoubleSide, depthWrite: false }));
    scene.add(plane);
    const paint = new THREE.MeshStandardMaterial({ color: 0xff5f6b, emissive: 0xff3040, emissiveIntensity: 0.6 });
    let curves = [];
    const refresh = () => {
        curves.forEach((mesh) => { mesh.removeFromParent(); mesh.geometry.dispose(); });
        curves = [];
        const [angle, h] = [(params.tilt * Math.PI) / 180, params.height];
        plane.rotation.z = angle;
        plane.position.set(0, h, 0);
        /* Tikroq tekisliklar uchun qiyalik o'rniga normal bilan ishlanadi: n·p = d. */
        const [nx, ny] = [-Math.sin(angle), Math.cos(angle)];
        let piece = [];
        const flush = () => {
            if (piece.length > 2) { const mesh = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(piece), piece.length * 2, 0.05, 10), paint); scene.add(mesh); curves.push(mesh); }
            piece = [];
        };
        let sign = 0;
        for (let i = 0; i <= 720; i++) {
            const t = (i * Math.PI) / 360;
            const s = (h * ny) / (ny + nx * K * Math.cos(t));
            if (!Number.isFinite(s) || Math.abs(s) > TALL || (sign && Math.sign(s) !== sign)) flush();
            if (Number.isFinite(s) && Math.abs(s) <= TALL) { sign = Math.sign(s); piece.push(V(s * K * Math.cos(t), s, s * K * Math.sin(t))); }
        }
        flush();
        const e = Math.sin(angle) / Math.sin((STEEP * Math.PI) / 180);
        const kind = Math.abs(h) < 0.05 ? 'point' : params.tilt === 0 ? 'circle' : params.tilt < STEEP ? 'ellipse' : params.tilt === STEEP ? 'parabola' : 'hyperbola';
        readout('kind', labels.kinds[kind]);
        readout('eccentricity', kind === 'point' ? '—' : format(e, 2));
        readout('equation', { circle: 'x² + y² = r²', ellipse: 'x²/a² + y²/b² = 1', parabola: 'y² = 2px', hyperbola: 'x²/a² − y²/b² = 1', point: '—' }[kind]);
        info(labels.kinds[kind], labels.notes[kind]);
    };
    refresh();
    return { change: refresh };
};
