/** Kesik piramida va kesik konus. */
export default ({ THREE, gallery, glossy, params, readout, format }) => {
    return gallery({
        main: () => {
            const group = new THREE.Group();
            const { n, low, top, h } = params;
            const round = n === 24;
            const sides = round ? 72 : n;
            const body = new THREE.Mesh(new THREE.CylinderGeometry(Math.max(0.001, top), low, h, sides), glossy(0x5fd3ff, { flatShading: !round }));
            group.add(body);
            if (low - top > 0.15 && top > 0.05) {
                const rest = (h * top) / (low - top);
                if (rest < 12) {
                    const tip = new THREE.Mesh(new THREE.ConeGeometry(top, rest, sides), glossy(0xffd15c, { transparent: true, opacity: 0.35, flatShading: !round }));
                    tip.position.y = h / 2 + rest / 2 + 0.02;
                    tip.userData.base = tip.position.y;
                    group.add(tip);
                    group.userData.step = (dt, time) => { tip.position.y = tip.userData.base + (1 - Math.cos(time)) * 0.25; };
                }
            }
            const area = (r) => (round ? Math.PI * r * r : (n / 2) * r * r * Math.sin((2 * Math.PI) / n));
            const k = round ? 1 : Math.cos(Math.PI / n);
            const slant = Math.hypot(h, (low - top) * k);
            const edge = (r) => (round ? 2 * Math.PI * r : 2 * n * r * Math.sin(Math.PI / n));
            readout('volume', format((h / 3) * (area(low) + Math.sqrt(area(low) * area(top)) + area(top))));
            readout('slant', format(slant));
            readout('side', format(((edge(low) + edge(top)) / 2) * slant));
            return group;
        },
    }, { only: true, camera: { distance: 15, theta: 0.5, phi: 1.15 } });
};
