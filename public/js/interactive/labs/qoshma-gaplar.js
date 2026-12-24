/** Qo'shma gap turlari: sodda gaplar bloki va ularni bog'lovchi zanjir. */
export default function compoundSentences({ THREE, scene, wordStage, sentence, spell, metal, V, solid, params, labels, readout, info, onFrame }) {
    const TEXTS = {
        sodda: [['Bahor keldi', 'a']], biriktiruv: [['Bahor keldi', 'a'], ['va', 'link'], ["bog'lar gulladi", 'b']], zidlov: [['Quyosh chiqdi,', 'a'], ['lekin', 'link'], ['havo sovuq', 'b']], ayiruv: [['Goh', 'link'], ["yomg'ir yog'adi,", 'a'], ['goh', 'link2'], ['quyosh chiqadi', 'b']],
        shart: [['Agar', 'link'], ["o'qisang,", 'sub'], ['bilasan', 'main']], sabab: [['Kech qoldim,', 'main'], ['chunki', 'link'], ['avtobus buzildi', 'sub']], payt: [['Qachonki', 'link'], ['qor erisa,', 'sub'], ["dala ko'karadi", 'main']], boglovchisiz: [['Shamol turdi,', 'a'], ["barglar to'kildi", 'b']],
    };
    const COLORS = { a: 0x3f63d8, b: 0x2f9e6b, main: 0x3f63d8, sub: 0x9a55c9, link: 0xd9822b, link2: 0xd9822b };
    wordStage();
    const row = sentence({ size: 0.56, gap: 0.5 });
    /* Bog'lovchi atrofidagi zanjir halqalari. */
    const steel = metal(0xe0b13a, { roughness: 0.25 });
    const rings = Array.from({ length: 6 }, (_, i) => { const ring = new THREE.Mesh(new THREE.TorusGeometry(0.15, 0.04, 12, 32), steel); ring.rotation.y = i % 2 ? Math.PI / 2 : 0; scene.add(ring); return ring; });
    rings.forEach((ring) => solid(ring));
    let links = [];
    const refresh = () => {
        const words = TEXTS[params.kind];
        const items = words.map(([text, role], i) => ({ id: `${params.kind}${i}`, text, color: COLORS[role], note: labels.roles[role === 'link2' ? 'link' : role] }));
        row.show(items);
        links = items.slice(1).map((item, i) => [items[i].id, item.id]);
        const [name, connector, note] = labels.kinds[params.kind];
        readout('sentence', `${spell(items)}.`);
        readout('kind', name);
        readout('connector', connector);
        info(name, note);
    };
    refresh();
    onFrame(() => rings.forEach((ring, i) => {
        const pair = links[Math.floor(i / 2)];
        const [a, b] = pair ? pair.map((id) => row.find(id)) : [];
        ring.visible = Boolean(a && b) && Math.abs(a.position.y - b.position.y) < 0.6;
        if (!ring.visible) return;
        const [left, right] = [a.position.x + a.userData.width / 2, b.position.x - b.userData.width / 2];
        ring.position.set(left + (right - left) * (i % 2 ? 0.68 : 0.32), (a.position.y + b.position.y) / 2, a.position.z);
    }));
    return { change: refresh };
}
