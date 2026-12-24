/** Aruz va barmoq vazni: hijolar — ustunchalar, balandligi cho'ziqlikni bildiradi, shar misra ohangi bilan sakraydi. */
export default function meter({ THREE, scene, view, studio, solid, box, glossy, sprite, V, params, labels, readout, info, onFrame, narrow, wood }) {
    const VERSES = {
        ramal: { feet: ['– V – –', '– V – –', '– V – –', '– V –'], lines: ["Ke cha kel gum dur de bon ul sar vi gul ro' kel ma di", "Ko'z la rim ga ke cha tong ot qun cha uy qu kel ma di"] },
        hazaj: { feet: ['V – – –', 'V – – –', 'V – – –', 'V – – –'], lines: ["Me ni men is ta gan o'z suh ba ti g'a ar ju mand et mas", "Me ni is tar ki shi ning suh ba tin ko'ng lum pi sand et mas"] },
        barmoq: { feet: ['• • • •', '• • • • •'], lines: ['Vo diy lar ni ya yov kez gan da', 'Bir a jib his bor e di man da'] },
    };
    studio({ floor: -0.32, reach: 10, light: 2.4 });
    Object.assign(view, { distance: 14.5, theta: 0.1, phi: 1.12, min: 5, max: 34, fit: 1.6 });
    view.target.set(0, 0.9, 0);
    scene.add(solid(box(16.4, 0.3, 4.6, wood('#4e3320', [4, 1]), [0, -0.16, 0.2])));
    const [long, short, plain] = [glossy(0x3f63d8, { emissive: 0x6f95ff, emissiveIntensity: 0 }), glossy(0xe09a2b, { emissive: 0xffc060, emissiveIntensity: 0 }), glossy(0x2f9e6b, { emissive: 0x6fe0a5, emissiveIntensity: 0 })];
    const ball = new THREE.Mesh(new THREE.SphereGeometry(0.2, 32, 24), glossy(0xff5b5b, { emissive: 0xff3030, emissiveIntensity: 0.3 }));
    scene.add(solid(ball));
    let group = null;
    let beats = [];
    let clock = 0;
    const build = () => {
        if (group) { group.traverse((o) => { o.geometry?.dispose(); o.material?.map?.dispose(); }); group.removeFromParent(); }
        group = new THREE.Group();
        const { feet, lines } = VERSES[params.meter];
        const syllables = lines[Number(params.line)].split(' ');
        const signs = feet.flatMap((foot, f) => foot.split(' ').map((sign) => [sign, f]));
        const step = Math.min(1.05, 15.4 / (signs.length + feet.length * 0.4));
        const total = signs.length * step + (feet.length - 1) * step * 0.4;
        let start = 0;
        beats = signs.map(([sign, foot], i) => {
            const isLong = sign === '–';
            const height = sign === '•' ? 0.8 : isLong ? 1.5 : 0.6;
            const x = -total / 2 + (i + 0.5) * step + foot * step * 0.4;
            const column = box(step * 0.82, height, 1.1, (sign === '•' ? plain : isLong ? long : short).clone(), [x, height / 2, 0]);
            group.add(solid(column));
            const label = sprite(syllables[i], { size: narrow ? 0.62 : 0.42 });
            label.position.set(x, narrow && i % 2 ? -0.05 : 0.28, narrow && i % 2 ? 1.9 : 1.15);
            const mark = sprite(sign, { size: 0.42, color: '#FFD98A' });
            mark.position.set(x, height * 0.75, 0.6);
            group.add(label, mark);
            const beat = { x, height, column, start, length: isLong ? 0.62 : 0.34 };
            start += beat.length;
            return beat;
        });
        feet.forEach((foot, f) => {
            const own = beats.filter((_, i) => signs[i][1] === f);
            const label = sprite(labels.feet[params.meter][f], { size: narrow ? 0.62 : 0.44, color: '#C5D0F5' });
            label.position.set((own[0].x + own[own.length - 1].x) / 2, 2.75, 0);
            group.add(label);
        });
        scene.add(group);
        clock = 0;
        const [name, note] = labels.meters[params.meter];
        readout('name', name);
        readout('scheme', feet.join(' / '));
        readout('syllables', String(signs.length));
        info(`“${labels.verses[params.meter][Number(params.line)]}”`, note);
    };
    build();
    onFrame((dt) => {
        clock += dt * params.speed;
        const last = beats[beats.length - 1];
        const time = clock % (last.start + last.length + 0.8);
        let i = beats.findIndex((beat) => time < beat.start + beat.length);
        if (i < 0) i = beats.length - 1;
        const now = beats[i];
        const next = beats[i + 1] ?? now;
        const k = Math.min(1, (time - now.start) / now.length);
        ball.position.set(now.x + (next.x - now.x) * k, now.height + (next.height - now.height) * k + 0.2 + Math.sin(k * Math.PI) * (0.35 + now.length), 0);
        beats.forEach((beat, n) => { const goal = n === i && time < last.start + last.length ? 0.8 : 0; beat.column.material.emissiveIntensity += (goal - beat.column.material.emissiveIntensity) * Math.min(1, dt * 10); });
    });
    return { change(id) { if (id !== 'speed') build(); } };
}
