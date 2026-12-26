/** Shar, segment va sektor. */
export default ({ THREE, gallery, glossy, params, readout, format }) => {
    return gallery({
        main: () => {
            const group = new THREE.Group();
            const { r, piece } = params;
            const h = (r * params.part) / 100;
            const angle = Math.acos(1 - h / r);
            const cut = r * Math.sin(angle);
            const ghost = new THREE.Mesh(new THREE.SphereGeometry(r, 64, 48), glossy(0x9fb8ff, { transparent: true, opacity: piece === 'ball' ? 1 : 0.18, depthWrite: piece === 'ball' }));
            group.add(ghost);
            if (piece !== 'ball') {
                const paint = glossy(0xffa24d, { side: THREE.DoubleSide });
                group.add(new THREE.Mesh(new THREE.SphereGeometry(r * 1.002, 64, 40, 0, Math.PI * 2, 0, angle), paint));
                if (piece === 'segment') {
                    const disc = new THREE.Mesh(new THREE.CircleGeometry(cut, 64).rotateX(Math.PI / 2), glossy(0xffd15c, { side: THREE.DoubleSide }));
                    disc.position.y = r - h;
                    group.add(disc);
                } else {
                    const side = new THREE.Mesh(new THREE.LatheGeometry([new THREE.Vector2(0.001, 0), new THREE.Vector2(cut, r - h)], 64), glossy(0xffd15c, { side: THREE.DoubleSide }));
                    group.add(side);
                }
            }
            group.userData.step = (dt, time) => { group.position.y = Math.sin(time) * 0.06; };
            const V = (4 / 3) * Math.PI * r ** 3;
            readout('volume', format({ ball: V, segment: Math.PI * h * h * (r - h / 3), sector: (2 / 3) * Math.PI * r * r * h }[piece]));
            readout('whole', format(V));
            readout('cut', piece === 'ball' ? '—' : format(cut));
            readout('area', format(4 * Math.PI * r * r));
            return group;
        },
    }, { only: true, camera: { distance: 11, theta: 0.4, phi: 1.1 } });
};
