/** Joy predloglari: mushuk xonada stol va qutilarga nisbatan joyini o'zgartiradi. */
export default function places({ THREE, scene, room, cat, V, sentence, spell, params, labels, readout, info, set, onFrame, narrow, sprite }) {
    const { lamp } = room();
    const hero = cat();
    scene.add(hero);
    /* [joy, burilish, gap] */
    const SPOTS = {
        in: [[0.6, 0.06, -0.4], 0.1, 'The cat is|in|the box.'], on: [[-2.6, 1.36, -0.3], 0.2, 'The cat is|on|the table.'], under: [[-2.6, 0, -0.2], 0.3, 'The cat is|under|the table.'], behind: [[0.6, 0, -1.6], 0, 'The cat is|behind|the box.'],
        infront: [[0.6, 0, 0.95], 0.1, 'The cat is|in front of|the box.'], nextto: [[-0.55, 0, 0], 0.3, 'The cat is|next to|the box.'], between: [[2, 0, -0.2], 0, 'The cat is|between|the boxes.'], above: [[-2.6, 0, 1.2], Math.PI, 'The lamp is|above|the table.'],
    };
    const line = sentence({ y: narrow ? 4.5 : 4.6, size: 0.48, limit: narrow ? 6.6 : 13, fit: false });
    const goal = V();
    const from = V();
    let k = 1;
    let turn = 0;
    let clock = 0;
    const refresh = (id) => {
        const [at, angle, text] = SPOTS[params.place];
        from.copy(hero.position);
        goal.set(...at);
        turn = angle;
        k = id ? 0 : 1;
        if (!id) hero.position.copy(goal);
        const words = text.split('|');
        const items = words.map((word, i) => ({ id: `w${i}`, text: word, color: i === 1 ? 0xc9455e : 0x4b5378 }));
        line.show(items);
        const [meaning, note] = labels.places[params.place];
        readout('sentence', spell(items));
        readout('meaning', meaning);
        info(words[1], note);
    };
    refresh();
    onFrame((dt) => {
        clock += dt;
        if (k < 1) {
            k = Math.min(1, k + dt * 1.15);
            hero.position.lerpVectors(from, goal, k);
            hero.position.y += Math.sin(k * Math.PI) * 1.9;
        }
        hero.rotation.y += (turn - hero.rotation.y) * Math.min(1, dt * 5);
        hero.scale.y = 1 + Math.sin(clock * 2.2) * 0.012;
        lamp.material.emissive.set(0xffa040);
        lamp.material.emissiveIntensity = params.place === 'above' ? 0.5 + Math.sin(clock * 4) * 0.25 : 0;
    });
    return { change: refresh, action() { const keys = Object.keys(SPOTS); set('place', keys[(keys.indexOf(params.place) + 1) % keys.length]); refresh('place'); } };
}
