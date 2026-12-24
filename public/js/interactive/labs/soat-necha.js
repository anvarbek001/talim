/** What time is it? — 3D devor soati va vaqtning inglizcha aytilishi. */
export default function clockLab({ THREE, scene, view, studio, solid, box, wood, metal, texture, tube, lathe, V, params, labels, readout, info, set, sentence, onFrame, narrow, stone }) {
    const NUMBERS = ['twelve', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty'];
    const say = (n) => (n <= 20 ? NUMBERS[n || 0] : n < 30 ? `twenty-${NUMBERS[n - 20]}` : 'thirty');
    const key = studio({ light: 2.3, environment: 0.7, reach: 6 });
    key.position.set(4, 6, 9);
    Object.assign(view, { distance: 10.5, theta: 0.22, phi: 1.46, min: 4, max: 22, fit: 1.15 });
    view.target.set(0, 0.75, 0);
    const wall = box(26, 16, 0.2, stone(0x5f6f92, { bumpScale: 0.6 }), [0, 0, -0.35]);
    scene.add(solid(wall));
    const clock = new THREE.Group();
    const rim = lathe([[2.05, -0.22], [2.42, -0.22], [2.5, 0], [2.42, 0.2], [2.2, 0.26], [2.05, 0.1]], wood('#5d3a1f', [4, 1]), 96);
    rim.rotation.x = Math.PI / 2;
    const face = new THREE.Mesh(new THREE.CircleGeometry(2.1, 96), new THREE.MeshStandardMaterial({ roughness: 0.75, map: texture(1024, 1024, (ctx, w) => {
        ctx.fillStyle = '#f7f1e2'; ctx.fillRect(0, 0, w, w); ctx.translate(w / 2, w / 2); ctx.fillStyle = '#20242e'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        for (let i = 0; i < 60; i++) { ctx.save(); ctx.rotate((i * Math.PI) / 30); ctx.fillRect(i % 5 ? -2 : -5, -488, i % 5 ? 4 : 10, i % 5 ? 22 : 42); ctx.restore(); }
        ctx.font = '700 92px Georgia, serif';
        for (let i = 1; i <= 12; i++) ctx.fillText(String(i), Math.sin((i * Math.PI) / 6) * 380, -Math.cos((i * Math.PI) / 6) * 380);
    }) }));
    const half = (color, start) => { const sector = new THREE.Mesh(new THREE.CircleGeometry(1.32, 48, start, Math.PI), new THREE.MeshBasicMaterial({ color, transparent: true, opacity: 0.13, depthWrite: false })); sector.position.z = 0.01; return sector; };
    const black = metal(0x1b1f2a, { roughness: 0.35, metalness: 0.6 });
    const hand = (length, width, z, material) => { const shape = new THREE.Shape(); shape.moveTo(-width / 2, -0.3); shape.lineTo(width / 2, -0.3); shape.lineTo(width * 0.65, length * 0.55); shape.lineTo(0, length); shape.lineTo(-width * 0.65, length * 0.55); shape.closePath(); const mesh = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: 0.03, bevelEnabled: true, bevelSize: 0.012, bevelThickness: 0.012, bevelSegments: 2 }), material); mesh.position.z = z; return mesh; };
    const hours = hand(1.1, 0.13, 0.05, black);
    const minutes = hand(1.68, 0.09, 0.11, black);
    const pin = new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.1, 0.22, 32).rotateX(Math.PI / 2), metal(0xd9a441));
    pin.position.z = 0.1;
    const glass = new THREE.Mesh(new THREE.SphereGeometry(6, 48, 16, 0, Math.PI * 2, 0, 0.36).rotateX(Math.PI / 2), new THREE.MeshPhysicalMaterial({ color: 0xffffff, transparent: true, opacity: 0.09, roughness: 0.02, clearcoat: 1, depthWrite: false }));
    glass.position.z = -5.4;
    clock.add(rim, face, half(0x3f8f5f, -Math.PI / 2), half(0xd9632b, Math.PI / 2), hours, minutes, pin, glass);
    clock.position.y = -0.1;
    scene.add(solid(clock));
    const line = sentence({ y: narrow ? 3.1 : 3.3, size: 0.5, limit: narrow ? 6 : 13, fit: false });
    line.group.position.z = 0.5;
    let shown = params.hour + params.minute / 60;
    const refresh = () => {
        const { hour, minute } = params;
        const past = minute <= 30;
        const near = say((past ? hour : hour + 1) % 12);
        const amount = past ? minute : 60 - minute;
        const words = minute === 0 ? [say(hour % 12), "o'clock"] : [amount === 15 ? 'a quarter' : amount === 30 ? 'half' : `${say(amount)}${amount % 5 ? ` minute${amount === 1 ? '' : 's'}` : ''}`, past ? 'past' : 'to', near];
        const items = ['It is', ...words].map((text, i, all) => ({ id: `w${i}`, text: i === all.length - 1 ? `${text}.` : text, color: minute && i === 2 ? 0xc9455e : minute && i === 1 ? 0x2f9e6b : i ? 0x3f63d8 : 0x4b5378 }));
        line.show(items);
        const part = hour < 5 ? 'night' : hour < 12 ? 'morning' : hour < 17 ? 'afternoon' : hour < 21 ? 'evening' : 'night';
        readout('digital', `${String(hour).padStart(2, '0')}:${String(minute).padStart(2, '0')}`);
        readout('english', `It is ${words.join(' ')}.`);
        readout('twelve', `${hour % 12 || 12}:${String(minute).padStart(2, '0')} ${hour < 12 ? 'a.m.' : 'p.m.'}`);
        readout('part', { morning: 'in the morning', afternoon: 'in the afternoon', evening: 'in the evening', night: 'at night' }[part]);
        info(labels.rules[minute === 0 ? 'exact' : past ? 'past' : 'to'][0], labels.rules[minute === 0 ? 'exact' : past ? 'past' : 'to'][1]);
    };
    refresh();
    onFrame((dt) => {
        const goal = params.hour + params.minute / 60;
        let way = goal - shown;
        if (Math.abs(way) > 12) way -= Math.sign(way) * 24;
        shown += way * (1 - Math.exp(-dt * 5));
        hours.rotation.z = -(shown / 12) * Math.PI * 2;
        minutes.rotation.z = -shown * Math.PI * 2;
    });
    return { change: refresh, action() { set('hour', Math.floor(Math.random() * 24)); set('minute', Math.floor(Math.random() * 12) * 5); refresh(); } };
}
