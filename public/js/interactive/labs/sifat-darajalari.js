/** Sifat darajalari: uch osmono'par bino o'lchami, yorug'ligi va narxi bo'yicha solishtiriladi. */
export default function comparison({ THREE, scene, view, studio, outdoors, solid, box, texture, metal, sprite, sentence, spell, dice, params, labels, readout, info, onFrame, narrow, tree }) {
    const WORDS = { tall: ['tall', 'taller', 'the tallest'], wide: ['wide', 'wider', 'the widest'], bright: ['bright', 'brighter', 'the brightest'], expensive: ['expensive', 'more expensive', 'the most expensive'] };
    studio({ light: 2, environment: 0.7, reach: 9 });
    outdoors({ ground: 0x2f353d, sky: [0x101c3f, 0x7f93b8] });
    Object.assign(view, { distance: 14.5, theta: 0.3, phi: 1.33, min: 5, max: 30, fit: 1.35 });
    view.target.set(0, 3.9, 0);
    const random = dice(31);
    const facade = (light) => texture(256, 512, (ctx, w, h) => {
        const again = dice(12);
        ctx.fillStyle = light ? '#000' : '#8fa7c2';
        ctx.fillRect(0, 0, w, h);
        for (let y = 0; y < 16; y++) for (let x = 0; x < 8; x++) { const on = again(); ctx.fillStyle = light ? (on > 0.3 ? `rgb(255,${205 + on * 30},${130 + on * 60})` : '#241c10') : `hsl(211 38% ${18 + on * 16}%)`; ctx.fillRect(x * 32 + 4, y * 32 + 5, 24, 22); }
    });
    const [skin, lights] = [facade(false), facade(true)];
    const gold = metal(0xf0bf3f, { roughness: 0.25 });
    const towers = ['a', 'b', 'c'].map((id, i) => {
        const group = new THREE.Group();
        const material = new THREE.MeshPhysicalMaterial({ map: skin, emissiveMap: lights, emissive: 0xffffff, emissiveIntensity: 0.15, roughness: 0.18, metalness: 0.35, clearcoat: 1 });
        const body = new THREE.Mesh(new THREE.BoxGeometry(1, 1, 1), material);
        body.position.y = 0.5;
        const trunk = new THREE.Group();
        trunk.add(body);
        const top = box(0.72, 0.16, 0.72, metal(0x8c99ad), [0, 0.08, 0]);
        const mast = box(0.04, 0.6, 0.04, metal(0xd8dee8), [0, 0.4, 0]);
        const cap = new THREE.Group().add(top, mast);
        const base = box(2.3, 0.1, 2, new THREE.MeshStandardMaterial({ color: 0xa9adb5, roughness: 0.8 }), [0, 0.05, 0]);
        const coins = Array.from({ length: 30 }, (_, n) => { const coin = new THREE.Mesh(new THREE.CylinderGeometry(0.17, 0.17, 0.055, 28), gold); coin.position.set(-0.55 + Math.floor(n / 10) * 0.42 + (random() - 0.5) * 0.02, 0.13 + (n % 10) * 0.058, 1.25); group.add(coin); return coin; });
        const label = sprite(id.toUpperCase(), { size: 0.6, color: '#FFE3A0' });
        group.add(trunk, cap, base, label);
        group.position.x = (i - 1) * 3;
        scene.add(solid(group));
        return { id, trunk, cap, label, material, coins, h: 3, w: 1.3 };
    });
    [[-5.8, -2.5], [5.9, -2.8], [-5.2, 1.6], [5.4, 1.8]].forEach(([x, z], i) => scene.add(tree(x, z, 1.7, i + 2)));
    const line = sentence({ y: 6.9, size: 0.5, limit: narrow ? 7 : 13, fit: false });
    const refresh = () => {
        const [base, more, most] = WORDS[params.adjective];
        const { a, b, c } = params;
        const values = { a, b, c };
        const T = (id) => `Tower ${id.toUpperCase()}`;
        let items;
        let rule;
        if (params.mode === 'super') {
            const best = Object.keys(values).filter((id) => values[id] === Math.max(a, b, c));
            rule = best.length === 1 ? 'super' : 'equal';
            items = best.length === 1 ? [[T(best[0]), 0x3f63d8], ['is', 0x4b5378], [most, 0xc9455e], ['of the three.', 0x4b5378]] : best.length === 3 ? [['All the towers', 0x3f63d8], ['are equally', 0xd9822b], [`${base}.`, 0xc9455e]] : [[T(best[0]), 0x3f63d8], ['is', 0x4b5378], [`as ${base} as`, 0xc9455e], [`${T(best[1])}.`, 0x2f9e6b]];
        } else {
            rule = a === b ? 'equal' : 'more';
            const [x, y] = a >= b ? ['a', 'b'] : ['b', 'a'];
            items = a === b ? [[T('a'), 0x3f63d8], ['is', 0x4b5378], [`as ${base} as`, 0xc9455e], [`${T('b')}.`, 0x2f9e6b]] : [[T(x), 0x3f63d8], ['is', 0x4b5378], [more, 0xc9455e], ['than', 0xd9822b], [`${T(y)}.`, 0x2f9e6b]];
        }
        items = items.map(([text, color], i) => ({ id: `w${i}`, text, color }));
        line.show(items);
        readout('sentence', spell(items));
        readout('forms', `${base} → ${more} → ${most}`);
        info(`${base} → ${more} → ${most}`, labels.rules[params.adjective === 'expensive' && rule !== 'equal' ? 'long' : rule]);
    };
    refresh();
    onFrame((dt) => towers.forEach((tower) => {
        const value = params[tower.id];
        const k = 1 - Math.exp(-dt * 5);
        const { adjective } = params;
        tower.h += ((adjective === 'tall' ? 0.6 + value * 0.5 : 3.4) - tower.h) * k;
        tower.w += ((adjective === 'wide' ? 0.45 + value * 0.17 : 1.25) - tower.w) * k;
        tower.trunk.scale.set(tower.w, tower.h, 1.25);
        tower.cap.position.y = tower.h;
        tower.cap.scale.x = tower.w;
        tower.label.position.y = tower.h + 1.05;
        tower.material.emissiveIntensity += ((adjective === 'bright' ? value * 0.16 : 0.12) - tower.material.emissiveIntensity) * k;
        tower.coins.forEach((coin, n) => { coin.visible = adjective === 'expensive' && n < value * 3; });
    }));
    return { change: refresh };
}
