/** Adabiyot javoni: yozuvchilar yashagan davr bo'yicha tizilgan kitoblar; bosilgan kitob javondan chiqadi. */
export default function bookshelf({ THREE, scene, view, studio, solid, box, wood, texture, sprite, stone, metal, tube, V, params, labels, readout, info, set, onFrame, dice, optionLabel }) {
    const AUTHORS = { navoiy: 0x1f4f8f, bobur: 0x7a2f3a, ogahiy: 0x2f6b52, qodiriy: 0x8a5a1f, cholpon: 0x4a3a7a, gafur: 0x1f6f7f, oybek: 0x93402f, hamid: 0x4d6b2a, zulfiya: 0x9a3f6a, vohidov: 0x2a4a8a, oripov: 0x6b2f2f, hoshimov: 0x3a5f6f };
    const keys = Object.keys(AUTHORS);
    const key = studio({ light: 2.2, environment: 0.55, reach: 7 });
    key.position.set(3, 7, 9);
    Object.assign(view, { distance: 9.2, theta: 0.18, phi: 1.42, min: 3.5, max: 22, fit: 1.25 });
    view.target.set(0, 1.75, 0);
    const oak = wood('#6b4122', [2, 1]);
    const shelf = new THREE.Group();
    shelf.add(box(7.4, 4.5, 0.1, wood('#52301a', [2, 2]), [0, 1.95, -0.62]), box(0.16, 4.6, 1.3, oak, [-3.7, 1.95, 0]), box(0.16, 4.6, 1.3, oak, [3.7, 1.95, 0]), ...[-0.3, 1.85, 4.2].map((y) => box(7.5, 0.14, 1.36, oak, [0, y, 0])), box(12, 6.6, 0.1, stone(0x7f8aa8, { bumpScale: 0.5 }), [0, 1.9, -0.75]), box(12, 0.1, 6, wood('#8f6238', [3, 3]), [0, -0.42, 2.3]));
    scene.add(solid(shelf));
    const paper = new THREE.MeshStandardMaterial({ color: 0xefe4c8, roughness: 0.95 });
    const random = dice(21);
    const gilt = metal(0xd9b04a, { roughness: 0.3 });
    const board = (w, h, paint) => texture(w, h, paint);
    const books = keys.map((id, i) => {
        const [name, years, works] = labels.authors[id];
        const [height, thick, deep] = [1.55 + random() * 0.25, 0.42 + random() * 0.12, 1.02];
        const color = `#${new THREE.Color(AUTHORS[id]).getHexString()}`;
        const leather = new THREE.MeshPhysicalMaterial({ color: AUTHORS[id], roughness: 0.55, clearcoat: 0.35 });
        const book = new THREE.Group();
        const spine = new THREE.MeshPhysicalMaterial({ roughness: 0.5, clearcoat: 0.4, map: board(160, 560, (ctx, w, h) => { ctx.fillStyle = color; ctx.fillRect(0, 0, w, h); ctx.fillStyle = '#e6c25a'; [18, 30, h - 34, h - 22].forEach((y) => ctx.fillRect(0, y, w, 5)); ctx.save(); ctx.translate(w / 2, h / 2); ctx.rotate(-Math.PI / 2); ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; let size = 60; do { ctx.font = `700 ${size -= 2}px Georgia, serif`; } while (ctx.measureText(name).width > h - 90); ctx.fillText(name, 0, 4); ctx.restore(); }) });
        const cover = new THREE.MeshPhysicalMaterial({ roughness: 0.5, clearcoat: 0.4, map: board(420, 640, (ctx, w, h) => {
            ctx.fillStyle = color; ctx.fillRect(0, 0, w, h);
            ctx.strokeStyle = '#e6c25a'; ctx.lineWidth = 6; ctx.strokeRect(24, 24, w - 48, h - 48); ctx.lineWidth = 2; ctx.strokeRect(38, 38, w - 76, h - 76);
            ctx.save(); ctx.translate(w / 2, h * 0.36); for (let k = 0; k < 8; k++) { ctx.rotate(Math.PI / 4); ctx.beginPath(); ctx.ellipse(0, 52, 20, 50, 0, 0, 7); ctx.stroke(); } ctx.restore();
            ctx.fillStyle = '#f0d27a'; ctx.textAlign = 'center';
            name.split(' ').forEach((word, n) => { let size = 58; do { ctx.font = `700 ${size -= 2}px Georgia, serif`; } while (ctx.measureText(word).width > w - 100); ctx.fillText(word, w / 2, h * 0.7 + n * 60); });
        }) });
        const body = new THREE.Mesh(new THREE.BoxGeometry(thick, height, deep), [cover, leather, leather, leather, spine, leather]);
        book.add(body, box(thick - 0.08, 0.02, deep - 0.06, paper, [0, height / 2 + 0.002, -0.02]), box(thick - 0.08, height - 0.06, 0.02, paper, [0, 0, -deep / 2 - 0.002]));
        const row = i < 6 ? 1 : 0;
        const home = V(-2.9 + (i % 6) * 1.12, (row ? 1.92 : -0.23) + height / 2, 0.02);
        book.position.copy(home);
        book.traverse((o) => { if (o.isMesh) o.userData.pick = id; });
        scene.add(solid(book));
        const date = sprite(years.split('–')[0], { size: 0.2, color: '#FFE3A0' });
        date.material.depthTest = true;
        date.position.set(home.x, home.y - height / 2 - 0.07, 0.72);
        scene.add(date);
        /* Yonidagi bezak kitoblar javonni to'ldiradi. */
        for (let n = 0; n < 2; n++) { const w = 0.16 + random() * 0.07; const h = 1.1 + random() * 0.45; const filler = box(w, h, 0.9, new THREE.MeshStandardMaterial({ color: new THREE.Color().setHSL(random(), 0.22, 0.24 + random() * 0.14), roughness: 0.8 }), [home.x + 0.36 + n * 0.25, home.y - height / 2 + h / 2, -0.05]); scene.add(solid(filler)); }
        return { id, book, home, out: 0 };
    });
    const refresh = () => {
        const [name, years, works, note] = labels.authors[params.author];
        const [born, died] = years.split('–').map(Number);
        readout('years', years);
        readout('age', String(died - born));
        readout('works', works);
        info(name, note);
    };
    refresh();
    onFrame((dt) => books.forEach((entry) => {
        entry.out += ((entry.id === params.author ? 1 : 0) - entry.out) * (1 - Math.exp(-dt * 4));
        const k = entry.out;
        const slide = Math.min(1, k * 2);
        const turn = Math.max(0, k * 2 - 1);
        entry.book.position.lerpVectors(entry.home, V(0.3, 1.85, 3), turn);
        entry.book.position.z = entry.home.z + slide * 1.15 + turn * 1.9;
        entry.book.rotation.y = -turn * (Math.PI / 2 - 0.35);
    }));
    return { change: refresh, pick(id) { set('author', id); refresh(); } };
}
