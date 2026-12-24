/** Sifatlar tartibi: tanlangan sifatlar ot oldida qat'iy tartibda joylashadi, quti ham shunga qarab o'zgaradi. */
export default function adjectives({ THREE, scene, wordStage, sentence, spell, solid, lathe, box, wood, metal, glossy, texture, params, labels, readout, info, onFrame, narrow }) {
    const WORDS = [['opinion', 'lovely', 0xc9455e], ['size', 'small', 0xd9822b], ['age', 'old', 0xb58a2a], ['shape', 'round', 0x2f9e6b], ['colour', 'blue', 0x3f63d8], ['origin', 'Uzbek', 0x3aa3c4], ['material', 'wooden', 0x8a5a30]];
    wordStage({ floor: -3.3, target: -0.5 });
    const row = sentence({ rise: true, y: 0, size: 0.52, limit: narrow ? 7 : 12, closest: narrow ? 9.5 : 12 });
    const stage = new THREE.Group();
    stage.position.set(0, -3.3, 0.6);
    scene.add(stage);
    let chest = null;
    const build = () => {
        if (chest) { chest.traverse((o) => { o.geometry?.dispose(); }); chest.removeFromParent(); }
        chest = new THREE.Group();
        const timber = wood('#8f5e34', [2, 1]);
        const surface = params.colour ? glossy(0x2458c4) : params.material ? timber : new THREE.MeshStandardMaterial({ color: 0xc3c7d0, roughness: 0.6 });
        const trim = params.origin ? metal(0xe0b13a, { roughness: params.age ? 0.5 : 0.25 }) : metal(0x9aa1ae, { roughness: params.age ? 0.65 : 0.3 });
        if (params.shape) {
            chest.add(lathe([[0.01, 0], [0.95, 0], [1.05, 0.12], [1.05, 0.72], [1, 0.78], [0.01, 0.78]], surface, 72), lathe([[1.08, 0.8], [1.1, 0.95], [0.9, 1.16], [0.4, 1.3], [0.01, 1.32]], surface, 72));
            [0.14, 0.78].forEach((y) => { const band = new THREE.Mesh(new THREE.TorusGeometry(1.06, 0.04, 12, 72).rotateX(Math.PI / 2), trim); band.position.y = y; chest.add(band); });
        } else {
            chest.add(box(2, 0.85, 1.4, surface, [0, 0.43, 0]), box(2.1, 0.3, 1.5, surface, [0, 1.02, 0]), box(2.12, 0.06, 1.52, trim, [0, 0.86, 0]), ...[-0.7, 0.7].map((x) => box(0.12, 1.19, 1.53, trim, [x, 0.6, 0])));
        }
        const knob = new THREE.Mesh(new THREE.SphereGeometry(0.1, 24, 18), trim);
        knob.position.y = params.shape ? 1.4 : 1.24;
        chest.add(knob);
        /* O'zbek naqshi: islimiy gullar halqasi. */
        if (params.origin) for (let i = 0; i < 12; i++) { const a = (i / 12) * Math.PI * 2; const flower = new THREE.Group(); for (let k = 0; k < 6; k++) { const petal = new THREE.Mesh(new THREE.SphereGeometry(0.05, 12, 8), glossy(k % 2 ? 0xf4e6c0 : 0xd9443f)); petal.scale.set(1, 1, 0.35); petal.position.set(Math.cos((k * Math.PI) / 3) * 0.075, Math.sin((k * Math.PI) / 3) * 0.075, 0); flower.add(petal); } if (params.shape) { flower.position.set(Math.sin(a) * 1.07, 0.45, Math.cos(a) * 1.07); flower.rotation.y = a; } else { if (i > 5) break; flower.position.set(-0.45 + (i % 6) * 0.18, 0.45, 0.71); flower.scale.setScalar(0.9); } chest.add(flower); }
        if (params.opinion) { const jewel = new THREE.Mesh(new THREE.OctahedronGeometry(0.16), new THREE.MeshPhysicalMaterial({ color: 0xff4f7a, roughness: 0.02, clearcoat: 1, emissive: 0xff2f60, emissiveIntensity: 0.35 })); jewel.position.y = knob.position.y + 0.22; chest.add(jewel); }
        chest.scale.setScalar(params.size ? 0.75 : 1.25);
        stage.add(solid(chest));
    };
    const refresh = () => {
        build();
        const chosen = WORDS.filter(([id]) => params[id]);
        const first = chosen[0]?.[1] ?? 'box';
        const article = /^[aeio]/.test(first) ? 'an' : 'a';
        const items = [{ id: 'article', text: article, color: 0x59607f }, ...chosen.map(([id, text, color]) => ({ id, text, color, note: labels.parts[id] })), { id: 'noun', text: 'box', color: 0x4b5378 }];
        row.show(items);
        readout('phrase', spell(items));
        readout('count', String(chosen.length));
        info(spell(items), chosen.length ? `${chosen.map(([id]) => labels.parts[id]).join(' → ')}` : labels.empty);
    };
    refresh();
    onFrame((dt) => { stage.rotation.y += dt * 0.35; });
    return { change: refresh };
}
