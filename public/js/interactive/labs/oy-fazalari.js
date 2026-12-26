/** Oy fazalari: Oyning Yer atrofidagi o'rni va Yerdan ko'rinishi (o'ng yuqorida). */
export default ({ THREE, V, scene, view, stars, earth, planetMaterial, pointer, params, labels, readout, info, format, set }) => {
    const [R, MONTH] = [4.2, 29.53];
    stars(3000);
    Object.assign(view, { distance: 13, theta: 0.2, phi: 0.75, min: 5, max: 40 });
    const lamp = new THREE.DirectionalLight(0xfff4e0, 3.2);
    lamp.position.set(20, 0, 0);
    scene.add(lamp, new THREE.AmbientLight(0x8fa4d8, 0.12));
    const home = earth(1);
    const moon = new THREE.Mesh(new THREE.SphereGeometry(0.42, 64, 48), planetMaterial('mercury', 2));
    const orbit = new THREE.LineLoop(new THREE.BufferGeometry().setFromPoints(Array.from({ length: 160 }, (_, i) => V(Math.cos((i * Math.PI) / 80) * R, 0, Math.sin((i * Math.PI) / 80) * R))), new THREE.LineBasicMaterial({ color: 0x7f8bb0 }));
    scene.add(home, moon, orbit);
    [-3, -1.5, 0, 1.5, 3].forEach((z) => { const ray = pointer(0xffd15c, 0.03); ray.userData.aim(V(8, 0, z), V(6, 0, z)); scene.add(ray); });
    let shown = -1;
    const refresh = () => {
        const day = params.day;
        const a = (day / MONTH) * Math.PI * 2;
        moon.position.set(Math.cos(a) * R, 0, -Math.sin(a) * R);
        moon.rotation.y = a + Math.PI;
        const lit = (1 - Math.cos(a)) / 2;
        const index = Math.round((day / MONTH) * 8) % 8;
        readout('phase', labels.phases[index][0]);
        readout('lit', `${format(lit * 100, 0)}%`);
        readout('age', format(day, 1));
        if (shown !== index) { shown = index; info(...labels.phases[index]); }
    };
    refresh();
    return {
        change: refresh,
        action() { set('day', Math.round((Math.floor((params.day / MONTH) * 8 + 0.01) + 1) * (MONTH / 8) * 10) / 10 % MONTH); set('auto', false); refresh(); },
        step(dt) {
            home.rotation.y += dt * 0.3;
            if (!params.auto) return;
            set('day', (params.day + dt * 1.6) % MONTH);
            refresh();
        },
        /** Shimoliy yarimshardan ko'rinish: o'sayotgan Oyning o'ng tomoni yorug'. */
        overlay(ctx, w) {
            const [r, a] = [Math.min(62, w * 0.09), (params.day / MONTH) * Math.PI * 2];
            const [x, y] = [w - r - 24, r + 24];
            ctx.fillStyle = 'rgba(8, 12, 30, .75)';
            ctx.beginPath(); ctx.arc(x, y, r + 12, 0, 7); ctx.fill();
            ctx.fillStyle = '#2a2f45';
            ctx.beginPath(); ctx.arc(x, y, r, 0, 7); ctx.fill();
            const waxing = a < Math.PI;
            ctx.fillStyle = '#f2ecd8';
            ctx.beginPath();
            ctx.arc(x, y, r, -Math.PI / 2, Math.PI / 2, !waxing);
            const inner = Math.cos(a) * r;
            ctx.ellipse(x, y, Math.abs(inner), r, 0, Math.PI / 2, -Math.PI / 2, waxing ? inner > 0 : inner < 0);
            ctx.fill();
            ctx.font = '600 13px Inter, system-ui, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillStyle = '#C9D4FF';
            ctx.fillText(labels.seen, x, y + r + 30);
        },
    };
};
