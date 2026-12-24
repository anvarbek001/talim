/** Shart ergash gaplar (Conditionals): shart bloki tushsa, natija bloki harakatga keladi — domino. */
export default function conditionals({ THREE, scene, wordStage, sentence, spell, solid, glossy, params, labels, readout, info, onFrame, narrow }) {
    const TEXTS = {
        zero: [['you', 'heat', 'ice'], ['it', 'melts']], first: [['it', 'rains', 'tomorrow'], ['we', 'will stay', 'at home']], second: [['I', 'were', 'a bird'], ['I', 'would fly', 'to the mountains']], third: [['she', 'had studied'], ['she', 'would have passed', 'the exam']], mixed: [['he', 'had saved', 'money'], ['he', 'would have', 'a car now']],
    };
    wordStage({ floor: -3.4, target: -0.6 });
    const row = sentence({ rise: true, y: -0.4, size: 0.52, limit: narrow ? 7 : 12, closest: narrow ? 9.5 : 12 });
    /* Domino: sabab — oqibat zanjiri. */
    const COUNT = 13;
    const dominoes = Array.from({ length: COUNT }, (_, i) => {
        const holder = new THREE.Group();
        const mesh = new THREE.Mesh(new THREE.BoxGeometry(0.16, 1.1, 0.56), glossy(new THREE.Color().lerpColors(new THREE.Color(0x8b5bd0), new THREE.Color(0x2f9e6b), i / (COUNT - 1))));
        mesh.position.set(-0.08, 0.55, 0);
        holder.add(mesh);
        holder.position.set(-4.2 + i * 0.68, -3.4, 0.6);
        scene.add(solid(holder));
        return holder;
    });
    const goal = new THREE.Mesh(new THREE.SphereGeometry(0.34, 40, 28), glossy(0xffc94a, { emissive: 0xffa820, emissiveIntensity: 0 }));
    goal.position.set(4.95, -3.06, 0.6);
    scene.add(solid(goal));
    let clock = 0;
    /* Haqiqatda bo'lishi ehtimoli: domino zanjiri qayergacha yetadi. */
    const REACH = { zero: 1, first: 0.999, second: 0.45, third: 0, mixed: 0 };
    const refresh = () => {
        const [cause, effect] = TEXTS[params.type];
        const colors = [0x3f63d8, 0xc9455e, 0x4b5378];
        const part = (words, name) => words.map((text, i) => ({ id: `${name}${i}`, text, color: colors[i], note: i === 1 ? labels.parts[name] : undefined }));
        const [a, b] = [part(cause, 'cause'), part(effect, 'effect')];
        const link = { id: 'if', text: 'if', color: 0xd9822b };
        const items = params.order === 'first' ? [{ ...link, text: 'If' }, ...a, ...b] : [...b, link, ...a];
        if (params.order === 'first') a[a.length - 1].text += ',';
        const start = items[0];
        start.text = start.text[0].toUpperCase() + start.text.slice(1);
        row.show(items);
        const [formula, chance, note] = labels.types[params.type];
        readout('sentence', `${spell(items)}.`);
        readout('formula', formula);
        readout('chance', chance);
        info(`${{ zero: 'Zero', first: 'First', second: 'Second', third: 'Third', mixed: 'Mixed' }[params.type]} Conditional`, note);
        clock = 0;
    };
    refresh();
    onFrame((dt) => {
        clock = (clock + dt) % 7;
        const last = REACH[params.type] * COUNT;
        dominoes.forEach((domino, i) => {
            const k = i < last ? Math.min(1, Math.max(0, (clock - 1 - i * 0.16) / 0.42)) : 0;
            const lean = i === COUNT - 1 ? 1.35 : i + 1 >= last ? 0.52 : 1.02;
            domino.rotation.z = clock > 6.4 ? domino.rotation.z * 0.8 : -lean * k * k;
        });
        const hit = last >= COUNT ? Math.min(1, Math.max(0, clock - 3.3)) : last > COUNT - 0.5 ? Math.min(1, Math.max(0, clock - 3.3)) : 0;
        goal.material.emissiveIntensity = clock > 6.4 ? 0 : hit * 0.9;
        goal.position.y = -3.06 + Math.abs(Math.sin(hit * Math.PI * 2)) * 0.6 * (1 - hit);
    });
    return { change: refresh };
}
