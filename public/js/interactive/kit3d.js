/**
 * 3D mavzular uchun tayyor qismlar: me'moriy materiallar, ochiq havo,
 * relyefli xarita, so'z bloklari, odam va nutq a'zolari kesimi.
 */
const RIVERS = [
    [[73.5, 37.2], [71.5, 36.7], [71, 38], [69.5, 37.4], [68, 37], [66, 37.4], [64.5, 38.6], [62.5, 40], [61, 41.2], [60, 42.2], [59.2, 43.3], [58.9, 43.9]],
    [[76.5, 41.6], [74, 41.2], [72, 41], [70.5, 40.5], [69.2, 40.3], [68.6, 41.2], [67.9, 42.9], [66.5, 44.2], [64.5, 45], [62.5, 45.8], [61.2, 46.2]],
    [[70, 39.4], [68, 39.5], [66.8, 39.75], [65.4, 40.1], [64, 39.6]],
    [[35, 57], [40, 57.5], [44, 56.2], [49, 55.8], [49.4, 53.3], [47, 51.8], [45, 49.5], [44.6, 48.6], [46.5, 47.3], [48, 45.9]],
    [[81, 31], [77, 34], [74.5, 35.4], [72.3, 33.9], [71, 31.5], [69, 28], [67.8, 24.6]],
    [[38.6, 39.8], [38.4, 37.8], [40, 35.4], [42.5, 34], [44.6, 32.4], [47.6, 30.6]],
    [[40, 38.4], [42.8, 36.8], [43.8, 35], [44.4, 33.3], [46.2, 32.2], [47.6, 30.6]],
    [[96, 34], [101.5, 35.8], [104, 36.8], [107, 40.6], [111, 40.2], [110.5, 35], [114, 34.9], [118, 37.6]],
    [[8.2, 47.6], [7.6, 48.8], [8.3, 50], [6.8, 51.3], [4.5, 51.9]],
    [[9, 48], [13, 48.6], [16.5, 48.2], [19, 47.4], [19, 45.3], [22.5, 44.5], [26, 43.9], [29, 45.2]],
    [[33, 55], [30.6, 53.5], [30.6, 50.4], [34, 49], [35.2, 47.8], [32.6, 46.6]],
    [[78, 30], [80, 26.5], [83, 25.3], [87, 25.3], [89.5, 23.5]],
];
const ARAL = [[58.4, 44.2], [59.2, 43.7], [60.6, 43.9], [61.4, 44.9], [61.6, 45.9], [61, 46.6], [59.6, 46.4], [58.8, 45.7], [58.3, 45]];

export default function kit3d({ THREE, scene, view, bake, solid, sprite, onFrame, studio, stars, earth, dispose, params, labels, readout, format, info, set, optionLabel, glossy, atoms }) {
    const narrow = document.getElementById('labStage').clientWidth < 560;
    const V = (...p) => new THREE.Vector3(...p);
    const cache = {};

    function texture(width, height, paint, { repeat = null, color = true } = {}) {
        const board = document.createElement('canvas');
        [board.width, board.height] = [width, height];
        paint(board.getContext('2d'), width, height);
        const map = new THREE.CanvasTexture(board);
        if (color) map.colorSpace = THREE.SRGBColorSpace;
        map.anisotropy = 8;
        if (repeat) { map.wrapS = map.wrapT = THREE.RepeatWrapping; map.repeat.set(...repeat); }
        return map;
    }
    /** Bir xil natija beruvchi tasodifiy sonlar. */
    const dice = (seed = 5) => () => { seed = (seed * 16807) % 2147483647; return seed / 2147483647; };

    /** Pishiq g'isht: har bir g'isht rangi va chuqurligi biroz boshqacha. */
    function brick(tint = '#c79a63', repeat = [4, 4]) {
        const paint = (relief) => (ctx, w, h) => {
            const random = dice(9);
            ctx.fillStyle = relief ? '#555' : '#8d6b45';
            ctx.fillRect(0, 0, w, h);
            const base = new THREE.Color(tint);
            for (let row = 0; row < 16; row++) {
                for (let k = -1; k < 8; k++) {
                    const shade = random();
                    ctx.fillStyle = relief ? `hsl(0 0% ${70 + shade * 25}%)` : `#${base.clone().offsetHSL(0, 0, (shade - 0.5) * 0.11).getHexString()}`;
                    ctx.fillRect((k + (row % 2) / 2) * (w / 8) + 2, row * (h / 16) + 2, w / 8 - 4, h / 16 - 4);
                }
            }
        };
        return new THREE.MeshStandardMaterial({ map: texture(512, 512, paint(false), { repeat }), bumpMap: texture(512, 512, paint(true), { repeat, color: false }), bumpScale: 2, roughness: 0.92 });
    }

    /** Sirlangan koshin: girih yulduzlari, feruza va lojuvard. */
    function glaze(repeat = [2, 2], ground = '#1d4fa3') {
        const paint = (ctx, w) => {
            ctx.fillStyle = ground;
            ctx.fillRect(0, 0, w, w);
            const star = (x, y, r, fill) => {
                ctx.beginPath();
                for (let i = 0; i < 16; i++) { const [a, k] = [(i * Math.PI) / 8, i % 2 ? r * 0.62 : r]; ctx.lineTo(x + Math.cos(a) * k, y + Math.sin(a) * k); }
                ctx.closePath();
                ctx.fillStyle = fill;
                ctx.fill();
                ctx.strokeStyle = '#f2ead2';
                ctx.lineWidth = w * 0.012;
                ctx.stroke();
            };
            [[0, 0], [1, 0], [0, 1], [1, 1], [0.5, 0.5]].forEach(([x, y]) => { star(x * w, y * w, w * 0.34, '#22a7b8'); star(x * w, y * w, w * 0.17, '#f0c04a'); star(x * w, y * w, w * 0.08, '#1d4fa3'); });
            [[0.5, 0], [0, 0.5], [1, 0.5], [0.5, 1]].forEach(([x, y]) => star(x * w, y * w, w * 0.12, '#e8efe9'));
        };
        return new THREE.MeshPhysicalMaterial({ map: texture(256, 256, paint, { repeat }), roughness: 0.25, clearcoat: 1, clearcoatRoughness: 0.15 });
    }
    const dome = (color = 0x1fa0b4) => new THREE.MeshPhysicalMaterial({ color, roughness: 0.28, clearcoat: 1, clearcoatRoughness: 0.2, bumpMap: bake('sand', 1, 512), bumpScale: 1 });

    function wood(tint = '#8a5a30', repeat = [1, 1]) {
        const paint = (ctx, w, h) => {
            const random = dice(3);
            ctx.fillStyle = tint;
            ctx.fillRect(0, 0, w, h);
            for (let i = 0; i < 150; i++) {
                const y = random() * h;
                ctx.strokeStyle = `rgba(${random() < 0.5 ? '40,20,5' : '230,180,120'},${0.05 + random() * 0.16})`;
                ctx.lineWidth = 0.6 + random() * 2.4;
                ctx.beginPath();
                ctx.moveTo(0, y);
                ctx.bezierCurveTo(w * 0.3, y + random() * 14 - 7, w * 0.6, y + random() * 14 - 7, w, y);
                ctx.stroke();
            }
        };
        return new THREE.MeshPhysicalMaterial({ map: texture(512, 256, paint, { repeat }), roughness: 0.5, clearcoat: 0.35 });
    }
    /** Tosh yoki tuproq. userData.tile — tekstura bir marta sig'adigan o'lcham (box uni jism o'lchamiga moslaydi). */
    function stone(color = 0xd9d2c2, options = {}) {
        const material = new THREE.MeshStandardMaterial({ color, roughness: 0.8, bumpMap: bake('sand', 1, 512), bumpScale: 1.5, ...options });
        material.bumpMap.wrapS = material.bumpMap.wrapT = THREE.RepeatWrapping;
        material.userData.tile = 3;
        return material;
    }
    const metal = (color = 0xb8bcc6, options = {}) => new THREE.MeshStandardMaterial({ color, metalness: 0.9, roughness: 0.32, ...options });

    /** Ochiq havo: osmon, quyosh (soya bilan) va yer. studio() dan keyin chaqiriladi. */
    function outdoors({ ground = 0xb89b6c, size = 150, sky = [0x2f6fb8, 0xc3d5e2] } = {}) {
        const ball = new THREE.Mesh(new THREE.SphereGeometry(190, 32, 20), new THREE.ShaderMaterial({
            uniforms: { high: { value: new THREE.Color(sky[0]) }, low: { value: new THREE.Color(sky[1]) } }, side: THREE.BackSide, depthWrite: false,
            vertexShader: 'varying vec3 p; void main() { p = normalize(position); gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0); }',
            fragmentShader: 'varying vec3 p; uniform vec3 high; uniform vec3 low; void main() { gl_FragColor = vec4(mix(low, high, pow(max(p.y, 0.0), 0.55)), 1.0);\n#include <colorspace_fragment>\n}',
        }));
        ball.raycast = () => {};
        const floor = new THREE.Mesh(new THREE.CircleGeometry(size, 64).rotateX(-Math.PI / 2), new THREE.MeshStandardMaterial({ color: ground, roughness: 1, bumpMap: bake('sand', 1), bumpScale: 3 }));
        floor.receiveShadow = true;
        scene.add(ball, floor, new THREE.HemisphereLight(0xcfe2ff, ground, 0.35));
        scene.fog = new THREE.Fog(sky[1], 28, 130);
        return floor;
    }

    function box(w, h, d, material, at = [0, 0, 0]) {
        const geometry = new THREE.BoxGeometry(w, h, d);
        const tile = material.userData.tile;
        if (tile) {
            const uv = geometry.attributes.uv;
            [[d, h], [d, h], [w, d], [w, d], [w, h], [w, h]].forEach(([a, b], side) => { for (let i = side * 4; i < side * 4 + 4; i++) uv.setXY(i, (uv.getX(i) * a) / tile, (uv.getY(i) * b) / tile); });
        }
        const mesh = new THREE.Mesh(geometry, material);
        mesh.position.set(...at);
        return mesh;
    }
    const tube = (from, to, radius, material, sides = 16) => {
        const way = to.clone().sub(from);
        const mesh = new THREE.Mesh(new THREE.CylinderGeometry(radius, radius, way.length(), sides), material);
        mesh.position.copy(from).addScaledVector(way, 0.5);
        mesh.quaternion.setFromUnitVectors(V(0, 1, 0), way.normalize());
        return mesh;
    };
    const lathe = (profile, material, sides = 48) => new THREE.Mesh(new THREE.LatheGeometry(profile.map(([x, y]) => new THREE.Vector2(x, y)), sides), material);
    /** Nayzasimon (sharqona) ravoq konturi: pastki o'rtasi (x, y) nuqtada. */
    function arch(path, x, y, w, h) {
        const [half, spring] = [w / 2, h - w * 0.62];
        path.moveTo(x - half, y);
        path.lineTo(x - half, y + spring);
        path.bezierCurveTo(x - half, y + spring + w * 0.36, x - half * 0.55, y + h - w * 0.1, x, y + h);
        path.bezierCurveTo(x + half * 0.55, y + h - w * 0.1, x + half, y + spring + w * 0.36, x + half, y + spring);
        path.lineTo(x + half, y);
        path.closePath();
        return path;
    }

    /** Odam: chopon yoki kostyumdagi oddiy qomat. Bo'yi — height. */
    function person({ height = 1.75, robe = 0x2f4d8f, skin = 0xd9a27c, hat = null, legs = 0x2a2d3a } = {}) {
        const group = new THREE.Group();
        const cloth = new THREE.MeshStandardMaterial({ color: robe, roughness: 0.85 });
        const flesh = new THREE.MeshStandardMaterial({ color: skin, roughness: 0.6 });
        const pants = new THREE.MeshStandardMaterial({ color: legs, roughness: 0.9 });
        [-1, 1].forEach((side) => {
            group.add(tube(V(side * 0.1, 0.05, 0), V(side * 0.09, 0.85, 0), 0.075, pants), box(0.11, 0.07, 0.25, pants, [side * 0.1, 0.035, 0.05]));
            const shoulder = V(side * 0.21, 1.4, 0);
            const elbow = V(side * 0.29, 1.12, 0.03);
            const wrist = V(side * 0.27, 0.86, 0.12);
            group.add(tube(shoulder, elbow, 0.055, cloth), tube(elbow, wrist, 0.047, cloth));
            [[shoulder, 0.062, cloth], [elbow, 0.055, cloth], [wrist, 0.048, flesh]].forEach(([at, r, material]) => { const joint = new THREE.Mesh(new THREE.SphereGeometry(r, 14, 10), material); joint.position.copy(at); group.add(joint); });
        });
        const body = lathe([[0.01, 0.62], [0.2, 0.62], [0.19, 0.85], [0.17, 1.05], [0.2, 1.28], [0.21, 1.38], [0.14, 1.47], [0.06, 1.5], [0.01, 1.5]], cloth, 28);
        body.scale.z = 0.66;
        const head = new THREE.Mesh(new THREE.SphereGeometry(0.115, 24, 18), flesh);
        head.scale.set(0.88, 1.12, 0.98);
        head.position.y = 1.64;
        const nose = new THREE.Mesh(new THREE.ConeGeometry(0.018, 0.045, 8), flesh);
        nose.position.set(0, 1.63, 0.115);
        nose.rotation.x = 0.5;
        const hair = new THREE.Mesh(new THREE.SphereGeometry(0.122, 24, 14, 0, Math.PI * 2, 0, Math.PI * 0.46), new THREE.MeshStandardMaterial({ color: hat ?? 0x241a14, roughness: 0.9 }));
        hair.scale.set(0.9, 1.1, 1);
        hair.position.set(0, 1.655, -0.012);
        group.add(body, head, nose, hair, tube(V(0, 1.46, 0), V(0, 1.56, 0), 0.05, flesh));
        group.scale.setScalar(height / 1.78);
        return group;
    }

    /** Relyefli xarita taxtasi. at(uzunlik, kenglik) — sirt ustidagi nuqta. */
    function relief([west, south, east, north], width = 14) {
        const region = [west, south, east, north];
        const height = (width * (north - south)) / ((east - west) * Math.cos((((north + south) / 2) * Math.PI) / 180));
        const material = new THREE.MeshStandardMaterial({ map: bake('earth', 0, 2048, region), displacementMap: bake('earth', 1, 1024, region), displacementScale: 0.42, bumpMap: bake('earth', 1, 1024, region), bumpScale: 5, roughnessMap: bake('earth', 2, 1024, region), roughness: 1 });
        const board = new THREE.Mesh(new THREE.PlaneGeometry(width, height, 260, 160).rotateX(-Math.PI / 2), material);
        board.receiveShadow = true;
        const frame = box(width + 0.7, 0.5, height + 0.7, wood('#6b4222', [3, 1]), [0, -0.27, 0]);
        frame.receiveShadow = true;
        scene.add(board, frame);
        const at = (lon, lat, up = 0.3) => V(((lon - west) / (east - west) - 0.5) * width, up, (0.5 - (lat - south) / (north - south)) * height);
        /* Daryolar va Orol dengizining tarixiy qirg'og'i: relyefga yopishgan shaffof qatlam. */
        const rivers = texture(2048, Math.round((2048 * height) / width), (ctx, w, h) => {
            const trace = (points) => { ctx.beginPath(); points.forEach(([lon, lat]) => ctx.lineTo(((lon - west) / (east - west)) * w, ((north - lat) / (north - south)) * h)); };
            Object.assign(ctx, { lineJoin: 'round', lineCap: 'round', strokeStyle: '#2f7fc8', fillStyle: '#2f7fc8', lineWidth: Math.min(11, 4 + 90 / (east - west)) });
            /* Burchaklar silliqlanadi (Chaykin usuli). */
            const smooth = (line) => { let points = line; for (let n = 0; n < 3; n++) points = points.flatMap((p, i) => { const q = points[i + 1]; return q ? [[p[0] * 0.75 + q[0] * 0.25, p[1] * 0.75 + q[1] * 0.25], [p[0] * 0.25 + q[0] * 0.75, p[1] * 0.25 + q[1] * 0.75]] : [p]; }); return [line[0], ...points]; };
            RIVERS.forEach((river) => { trace(smooth(river)); ctx.stroke(); });
            trace(smooth([...ARAL, ARAL[0]]));
            ctx.fill();
        });
        const water = new THREE.Mesh(board.geometry, new THREE.MeshPhysicalMaterial({ map: rivers, transparent: true, depthWrite: false, displacementMap: material.displacementMap, displacementScale: 0.42, displacementBias: 0.012, roughness: 0.15, clearcoat: 1 }));
        scene.add(water);
        return { at };
    }

    /** Barg-barg qilib to'ldirilgan daraxt: shoxlar va minglab mayda barglar. */
    function tree(x, z, height = 3, seed = 7, tint = 0x4f7f33) {
        const random = dice(seed * 131 + 17);
        const group = new THREE.Group();
        const bark = wood('#5a4128', [1, 2]);
        const crown = height * 0.62;
        const trunk = lathe([[height * 0.06, 0], [height * 0.042, height * 0.08], [height * 0.034, height * 0.45], [0.01, height * 0.8]], bark, 14);
        group.add(trunk);
        const clumps = Array.from({ length: 9 }, () => { const a = random() * 6.28; const r = Math.sqrt(random()) * height * 0.24; return V(Math.cos(a) * r, crown + (random() - 0.35) * height * 0.36, Math.sin(a) * r); });
        clumps.forEach((clump) => group.add(tube(V(0, height * 0.36, 0), clump, height * 0.012, bark, 8)));
        const leaves = new THREE.InstancedMesh(new THREE.CircleGeometry(height * 0.03, 5), new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.75, side: THREE.DoubleSide }), 1500);
        const pose = new THREE.Object3D();
        const shade = new THREE.Color();
        for (let i = 0; i < leaves.count; i++) {
            const way = V(random() - 0.5, random() - 0.5, random() - 0.5).normalize();
            pose.position.copy(clumps[i % clumps.length]).addScaledVector(way, height * 0.16 * (0.55 + random() * 0.45));
            pose.rotation.set(random() * 6, random() * 6, random() * 6);
            pose.scale.setScalar(0.8 + random() * 0.8);
            pose.updateMatrix();
            leaves.setMatrixAt(i, pose.matrix);
            leaves.setColorAt(i, shade.set(tint).offsetHSL((random() - 0.5) * 0.05, 0, (random() - 0.5) * 0.12 + way.y * 0.05));
        }
        leaves.frustumCulled = false;
        group.add(leaves);
        group.position.set(x, 0, z);
        return solid(group);
    }

    /** Asta chiziladigan yo'l. progress(0–1) — bosib o'tilgan qismi; nuqtani qaytaradi. */
    function route(points, color, radius = 0.05, segments = 220) {
        const curve = new THREE.CatmullRomCurve3(points, false, 'centripetal');
        const mesh = new THREE.Mesh(new THREE.TubeGeometry(curve, segments, radius, 8), new THREE.MeshStandardMaterial({ color, emissive: color, emissiveIntensity: 0.45, roughness: 0.4 }));
        return { mesh, curve, progress(k) { mesh.geometry.setDrawRange(0, Math.floor(segments * Math.min(1, Math.max(0, k))) * 48); return curve.getPointAt(Math.min(1, Math.max(0, k))); } };
    }

    /** Shahar belgisi: ustuncha, shar va nom. */
    function pin(name, at, { color = 0xffd15c, size = 0.42, up = 0.5 } = {}) {
        const group = new THREE.Group();
        const ball = new THREE.Mesh(new THREE.SphereGeometry(0.09, 20, 14), new THREE.MeshStandardMaterial({ color, emissive: color, emissiveIntensity: 0.35, roughness: 0.3 }));
        ball.position.y = up;
        group.add(tube(V(0, 0, 0), V(0, up, 0), 0.02, metal()), ball);
        if (name) { const label = sprite(name, { size }); label.position.y = up + 0.32; group.add(label); }
        group.position.copy(at);
        scene.add(group);
        return group;
    }

    /** So'z bloki: matni o'yilgan, qirralari yumaloq taxtacha. */
    function tile(text, color = 0x3f63d8, { height = 1, size = 0.52, depth = 0.34, ink = '#ffffff' } = {}) {
        const measure = (cache.measure ??= document.createElement('canvas').getContext('2d'));
        const font = '700 100px Inter, system-ui, sans-serif';
        measure.font = font;
        const width = Math.max(height * 0.9, (measure.measureText(text).width / 100) * size + 0.5);
        const [w, h, r] = [width / 2 - 0.05, height / 2 - 0.05, 0.12];
        const shape = new THREE.Shape();
        shape.moveTo(-w + r, -h);
        shape.lineTo(w - r, -h).quadraticCurveTo(w, -h, w, -h + r).lineTo(w, h - r).quadraticCurveTo(w, h, w - r, h).lineTo(-w + r, h).quadraticCurveTo(-w, h, -w, h - r).lineTo(-w, -h + r).quadraticCurveTo(-w, -h, -w + r, -h);
        const material = new THREE.MeshPhysicalMaterial({ color, roughness: 0.38, clearcoat: 0.7, clearcoatRoughness: 0.2 });
        const body = new THREE.Mesh(new THREE.ExtrudeGeometry(shape, { depth: depth - 0.1, bevelEnabled: true, bevelSize: 0.05, bevelThickness: 0.05, bevelSegments: 4, curveSegments: 8 }), material);
        body.position.z = -depth / 2 + 0.05;
        const board = texture(Math.ceil(width * 130), Math.ceil(height * 130), (ctx, bw, bh) => { ctx.font = `700 ${size * 130}px Inter, system-ui, sans-serif`; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillStyle = ink; ctx.fillText(text, bw / 2, bh / 2 + size * 6); });
        const group = new THREE.Group();
        [1, -1].forEach((side) => {
            const face = new THREE.Mesh(new THREE.PlaneGeometry(width, height), new THREE.MeshBasicMaterial({ map: board, transparent: true, depthWrite: false, toneMapped: false }));
            face.position.z = side * (depth / 2 + 0.006);
            if (side < 0) face.rotation.y = Math.PI;
            group.add(face);
        });
        group.add(body);
        Object.assign(group.userData, { width, text, material });
        return solid(group);
    }

    /**
     * So'z bloklari qatori. show(items) — [{ id, text, color, note?, up? }]: id bir xil bo'lsa, blok yangi joyiga
     * uchib o'tadi, yangilari yuqoridan tushadi, keraksizlari yo'qoladi.
     */
    function sentence({ y = 0, gap = 0.16, size = 0.52, limit = narrow ? 6.5 : 13, fit = true, closest = 8, rise = false } = {}) {
        const base = view.target.y;
        const alive = new Map();
        const group = new THREE.Group();
        scene.add(group);
        const remove = (entry) => { dispose(entry.tile); };
        function show(items) {
            const next = new Set(items.map((item) => item.id));
            [...alive].forEach(([id, entry]) => { if (!next.has(id)) { remove(entry); alive.delete(id); } });
            items.forEach((item) => {
                const known = alive.get(item.id);
                if (known && known.key === `${item.text}|${item.color}|${item.note ?? ''}`) return;
                const block = tile(item.text, item.color, { size });
                if (known) { block.position.copy(known.tile.position); remove(known); } else { block.position.set(0, y + 5, 0); block.rotation.x = -1.2; }
                if (item.note) { const label = sprite(item.note, { size: 0.36, color: '#DCE4FF' }); label.scale.multiplyScalar(Math.min(1, Math.max(0.62, (block.userData.width + 0.1) / label.scale.x))); label.position.set(0, -0.86, 0.2); block.add(label); }
                group.add(block);
                alive.set(item.id, { tile: block, key: `${item.text}|${item.color}|${item.note ?? ''}`, goal: V() });
            });
            /* Uzun gap bir necha qatorga bo'linadi: telefonda qatorlar qisqaroq. */
            const rows = [];
            items.forEach((item) => {
                const width = alive.get(item.id).tile.userData.width + (item.join ? 0.03 : gap);
                let row = rows[rows.length - 1];
                if (!row || (row.width + width > (fit ? limit : 9.5) && !item.join)) rows.push(row = { width: -gap, items: [] });
                row.items.push(item);
                row.width += width;
            });
            rows.forEach((row, line) => {
                let x = -row.width / 2 - gap;
                row.items.forEach((item) => {
                    const entry = alive.get(item.id);
                    x += item.join ? 0.03 : gap;
                    entry.goal.set(x + entry.tile.userData.width / 2, y + ((rows.length - 1) * (rise || !fit ? 1 : 0.5) - line) * (fit ? 2 : 1.2) + (item.up ?? 0), 0);
                    x += entry.tile.userData.width;
                });
            });
            const widest = Math.max(...rows.map((row) => row.width));
            if (!fit) { group.scale.setScalar(Math.min(1, (narrow ? 6 : 9.5) / widest)); group.position.y = y * (1 - group.scale.x); }
            if (rise) view.target.y = base + (rows.length - 1) * 0.95;
            if (fit) view.distance = Math.max(rise ? closest + (rows.length - 1) * 1.7 : closest, rows.length * 2 + 5, (widest + 1.4) * 0.92);
        }
        onFrame((dt) => alive.forEach((entry) => {
            const k = 1 - Math.exp(-dt * 4.5);
            const far = entry.tile.position.distanceTo(entry.goal);
            entry.tile.position.lerp(entry.goal, k);
            entry.tile.position.z = Math.sin(Math.min(1, far / 3) * Math.PI) * 0.9;
            entry.tile.rotation.x += (0 - entry.tile.rotation.x) * k;
        }));
        return { show, group, find: (id) => alive.get(id)?.tile, goal: (id) => alive.get(id)?.goal };
    }

    /** Nutq a'zolari: boshning o'rtadan kesimi. pose(sound) — til, lab, yumshoq tanglay va un paychalari holati. */
    function speech() {
        const flesh = (color, options = {}) => new THREE.MeshPhysicalMaterial({ color, roughness: 0.5, clearcoat: 0.45, bumpMap: bake('sand', 1, 512), bumpScale: 1.5, ...options });
        const spline = (points) => { const shape = new THREE.Shape(); shape.moveTo(...points[0]); shape.splineThru(points.slice(1).concat([points[0]]).map((p) => new THREE.Vector2(...p))); return shape; };
        const head = spline([[-2, 2.3], [-2.12, 1.35], [-2.5, 0.75], [-2.95, 0.22], [-2.72, 0.02], [-2.38, -0.12], [-2.34, -0.4], [-2.3, -0.62], [-2.32, -0.95], [-2.2, -1.2], [-2.36, -1.6], [-2.1, -2], [-1.2, -2.2], [-0.62, -2.6], [-0.6, -4.1], [1.5, -4.1], [1.45, -2.4], [2.2, -1], [2.75, 1], [2.1, 3], [0, 3.95], [-1.45, 3.35]]);
        const cavity = new THREE.Path([[-2.5, 0.1], [-2.15, 0.5], [-1.75, 0.92], [-0.6, 1.08], [0.45, 0.85], [0.82, 0.3], [0.84, -2.4], [0.62, -4.02], [0.16, -4.02], [0.1, -2.7], [-0.3, -1.95], [-1.3, -1.62], [-2, -1.18], [-2.42, -0.8], [-2.42, -0.52], [-2.02, -0.32], [-1.78, -0.12], [-1.3, 0.06], [-0.42, 0.14], [-0.42, 0.3], [-1.7, 0.22]].map((p) => new THREE.Vector2(...p)));
        const outer = head.clone();
        head.holes.push(cavity);
        const skin = new THREE.Mesh(new THREE.ExtrudeGeometry(outer, { depth: 0.35, bevelEnabled: true, bevelSize: -0.001, bevelThickness: 0.001, curveSegments: 10 }), flesh(0xd9a27c, { bumpScale: 0 }));
        skin.position.z = -1.5;
        const layer = new THREE.Mesh(new THREE.ExtrudeGeometry(head, { depth: 1.15, bevelEnabled: false, curveSegments: 10 }), [flesh(0xc77a6c, { bumpScale: 0, roughness: 0.62, clearcoat: 0.2 }), flesh(0xd9a27c, { bumpScale: 0 })]);
        layer.position.z = -1.15;
        const back = new THREE.Mesh(new THREE.ShapeGeometry(new THREE.Shape(cavity.getPoints())), flesh(0x7a2c36, { clearcoat: 0.8 }));
        back.position.z = -0.75;
        const brain = new THREE.Mesh(new THREE.SphereGeometry(1, 64, 48), flesh(0xd99a90, { bumpScale: 9, bumpMap: texture(1024, 512, (ctx, w, h) => {
            const random = dice(13);
            ctx.fillStyle = '#fff';
            ctx.fillRect(0, 0, w, h);
            Object.assign(ctx, { lineCap: 'round', lineJoin: 'round' });
            [['#999', 15], ['#333', 7]].forEach(([ink, width], pass) => { const again = dice(13); Object.assign(ctx, { strokeStyle: ink, lineWidth: width }); for (let i = 0; i < 150; i++) { let [x, y, a] = [again() * w, again() * h, again() * 6.28]; ctx.beginPath(); ctx.moveTo(x, y); for (let n = 0; n < 9; n++) { a += (again() - 0.5) * 2.6; ctx.lineTo(x += Math.cos(a) * 15, y += Math.sin(a) * 15); } ctx.stroke(); } return pass + random(); });
        }, { color: false }) }));
        brain.scale.set(1.75, 1.1, 0.4);
        brain.position.set(0.35, 2.35, -0.12);
        const bone = flesh(0xf3ead6, { bumpScale: 0.4 });
        const palate = new THREE.Mesh(new THREE.CapsuleGeometry(0.045, 1.15, 6, 14), bone);
        palate.rotation.z = Math.PI / 2 - 0.02;
        palate.position.set(-1.12, 0.16, 0.0);
        const teeth = [[-2.03, -0.5, 0.36], [-1.98, -1.0, 0.36]].map(([x, y, h]) => { const tooth = new THREE.Mesh(new THREE.CapsuleGeometry(0.085, h - 0.14, 6, 14), flesh(0xfffaf0, { bumpScale: 0, clearcoat: 1 })); tooth.position.set(x, y, -0.12); return tooth; });
        const group = new THREE.Group();
        group.add(skin, layer, back, brain, palate, ...teeth);

        const lipMaterial = flesh(0xc4525a, { clearcoat: 0.9 });
        const lips = [0, 1].map(() => { const lip = new THREE.Mesh(new THREE.SphereGeometry(1, 28, 20), lipMaterial); lip.scale.set(0.2, 0.17, 0.5); group.add(lip); return lip; });
        const tongue = new THREE.Mesh(new THREE.BufferGeometry(), flesh(0xdc6470, { bumpScale: 4, clearcoat: 0.9 }));
        tongue.position.z = -0.62;
        const velum = new THREE.Mesh(new THREE.BufferGeometry(), flesh(0xd4606a));
        const cords = [-1, 1].map((side) => { const cord = new THREE.Mesh(new THREE.CapsuleGeometry(0.06, 0.24, 6, 12), flesh(0xf4e3d2)); cord.rotation.z = Math.PI / 2; cord.position.set(0.38 + side * 0.13, -3.1, -0.15); group.add(cord); return cord; });
        group.add(tongue, velum);
        solid(group);
        [tongue, velum].forEach((mesh) => { mesh.castShadow = mesh.receiveShadow = true; });
        scene.add(group);

        const REST = { tongue: [[-0.02, -0.95], [-0.65, -0.72], [-1.3, -0.82], [-1.78, -0.98]], lips: [0.05, 0], nasal: false, voiced: true, stream: 1 };
        const state = { tongue: REST.tongue.map((p) => [...p]), lips: [...REST.lips], velum: 0 };
        let goal = REST;
        let clock = 0;
        const air = new THREE.InstancedMesh(new THREE.SphereGeometry(0.035, 10, 8), new THREE.MeshBasicMaterial({ color: 0x9fe8ff, transparent: true, opacity: 0.85 }), 60);
        air.frustumCulled = false;
        scene.add(air);
        const matrix = new THREE.Matrix4();

        function rebuild() {
            const [root, dorsum, blade, tip] = state.tongue;
            const shape = spline([[0.02, -2.6], root, dorsum, blade, tip, [tip[0] + 0.1, tip[1] - 0.16], [-1.5, -1.38], [-0.75, -1.66], [-0.28, -2.05]]);
            tongue.geometry.dispose();
            tongue.geometry = new THREE.ExtrudeGeometry(shape, { depth: 0.55, bevelEnabled: true, bevelSize: 0.03, bevelThickness: 0.06, bevelSegments: 3, curveSegments: 6 });
            const end = V(0.22 + state.velum * 0.52, -0.42 + state.velum * 0.6, -0.2);
            velum.geometry.dispose();
            velum.geometry = new THREE.TubeGeometry(new THREE.QuadraticBezierCurve3(V(-0.5, 0.2, -0.2), V(0.05, 0.26, -0.2), end), 16, 0.11, 12);
            const [gap, round] = state.lips;
            lips[0].position.set(-2.4 - round * 0.24, -0.5 + gap * 0.6, -0.25);
            lips[1].position.set(-2.38 - round * 0.24, -0.82 - gap * 0.6, -0.25);
            lips.forEach((lip) => { lip.scale.z = 0.52 - round * 0.2; });
        }
        rebuild();
        onFrame((dt) => {
            clock += dt;
            const k = 1 - Math.exp(-dt * 6);
            const still = Math.abs((goal.nasal ? 0 : 1) - state.velum) + goal.tongue.flat().reduce((sum, value, i) => sum + Math.abs(value - state.tongue[i >> 1][i % 2]), 0) + goal.lips.reduce((sum, value, i) => sum + Math.abs(value - state.lips[i]), 0) < 0.004;
            goal.tongue.forEach((p, i) => p.forEach((value, axis) => { state.tongue[i][axis] += (value - state.tongue[i][axis]) * k; }));
            goal.lips.forEach((value, i) => { state.lips[i] += (value - state.lips[i]) * k; });
            state.velum += ((goal.nasal ? 0 : 1) - state.velum) * k;
            if (!still) rebuild();
            cords.forEach((cord, i) => { cord.position.x = 0.38 + (i ? 1 : -1) * (goal.voiced ? 0.125 + Math.sin(clock * 60) * 0.022 : 0.19); });
            /* Havo: o'pkadan tomoqqa, so'ng og'iz yoki burun orqali tashqariga. */
            const up = [V(0.4, -4, 0), V(0.42, -2.6, 0), V(0.55, -1.2, 0)];
            const ways = [];
            if (!goal.nasal && goal.stream > 0) ways.push(new THREE.CatmullRomCurve3([...up, V(0.4, -0.35, 0), V(state.tongue[1][0], Math.min(0, state.tongue[1][1] + 0.3), 0), V(state.tongue[2][0], Math.min(-0.05, state.tongue[2][1] + 0.3), 0), V(state.tongue[3][0], Math.min(-0.4, state.tongue[3][1] + 0.22), 0), V(-2.5, -0.66, 0.1), V(-3.6, -0.7, 0.1)]));
            if (!goal.nasal && !goal.stream) ways.push(new THREE.CatmullRomCurve3([...up, V(0.4, -0.35, 0)]));
            if (goal.nasal) ways.push(new THREE.CatmullRomCurve3([...up, V(0.62, -0.2, 0), V(0.4, 0.6, 0), V(-0.8, 0.7, 0), V(-1.9, 0.5, 0), V(-2.5, 0.05, 0.1), V(-2.9, -0.7, 0.2)]));
            for (let i = 0; i < air.count; i++) {
                const p = ways[i % ways.length].getPoint((i / air.count + clock * 0.16) % 1);
                air.setMatrixAt(i, matrix.makeTranslation(p.x + Math.sin(i * 7) * 0.05, p.y + Math.cos(i * 5) * 0.05, p.z + 0.02));
            }
            air.instanceMatrix.needsUpdate = true;
        });
        return { pose(sound) { goal = { ...REST, ...sound }; }, group };
    }

    /** So'zlar sahnasi: yoritilgan zamin va o'rtaga qaragan kamera. */
    function wordStage({ floor = narrow ? -4.3 : -1.6, target = 0 } = {}) {
        studio({ floor, reach: 10, light: 2.3 });
        Object.assign(view, { theta: 0.16, phi: 1.36, min: 5, max: 40, fit: 1.5 });
        view.target.set(0, target, 0);
    }
    /** Qatordagi so'zlarni o'qiladigan gapga aylantiradi. */
    const spell = (items) => items.reduce((line, item) => line + (item.join || !line ? '' : ' ') + item.text, '');

    /** Vaqt o'qi. show({ points, span, link }) — nuqta: bir martalik ish, span: davom etgan ish, link: natijaning hozirga bog'lanishi. x: −5…5, 0 — hozir. */
    function timeline([past, now, future], y = -2.4) {
        const rail = metal(0x7f8bb0, { roughness: 0.4 });
        const group = new THREE.Group();
        const head = new THREE.Mesh(new THREE.ConeGeometry(0.17, 0.5, 24).rotateZ(-Math.PI / 2), rail);
        head.position.x = 6;
        const gate = new THREE.Mesh(new THREE.TorusGeometry(0.5, 0.05, 16, 60).rotateY(Math.PI / 2), new THREE.MeshStandardMaterial({ color: 0xffd15c, emissive: 0xffb020, emissiveIntensity: 0.7 }));
        group.add(tube(V(-6, 0, 0), V(6, 0, 0), 0.06, rail), head, gate);
        [[past, -4], [now, 0], [future, 4]].forEach(([text, x]) => { const label = sprite(text, { size: narrow ? 0.62 : 0.42, color: '#B9C6F5' }); label.position.set(x, -0.85, 0); group.add(label); });
        group.position.y = y;
        scene.add(solid(group));
        let marks = null;
        return {
            group,
            show({ points = [], span = null, link = null }) {
                if (marks) dispose(marks);
                marks = new THREE.Group();
                const glowing = (color) => new THREE.MeshPhysicalMaterial({ color, emissive: color, emissiveIntensity: 0.35, roughness: 0.25, clearcoat: 1 });
                points.forEach((x) => { const ball = new THREE.Mesh(new THREE.SphereGeometry(0.21, 32, 24), glowing(0xff6b6b)); ball.position.x = x; marks.add(ball); });
                if (span) { const bar = new THREE.Mesh(new THREE.CapsuleGeometry(0.17, span[1] - span[0], 10, 24).rotateZ(Math.PI / 2), glowing(0x3fd08a)); bar.position.x = (span[0] + span[1]) / 2; marks.add(bar); }
                if (link) marks.add(new THREE.Mesh(new THREE.TubeGeometry(new THREE.QuadraticBezierCurve3(V(link[0], 0.1, 0), V((link[0] + link[1]) / 2, 1.3, 0), V(link[1], 0.1, 0)), 40, 0.035, 10), glowing(0xffd15c)));
                group.add(solid(marks));
            },
        };
    }

    /** To'rt oyoqli jonivor: tuya yoki ot (chavandoz bilan). walk(t) — qadam. */
    function beast({ camel = false, rider = null } = {}) {
        const coat = new THREE.MeshStandardMaterial({ color: camel ? 0xb98a52 : 0x5b3a22, roughness: 0.9 });
        const dark = new THREE.MeshStandardMaterial({ color: 0x2b1b10, roughness: 0.9 });
        const group = new THREE.Group();
        const lump = (r, scale, at) => { const mesh = new THREE.Mesh(new THREE.SphereGeometry(r, 24, 16), coat); mesh.scale.set(...scale); mesh.position.set(...at); group.add(mesh); };
        lump(0.36, [1.9, 1, 0.85], [0, 1.25, 0]);
        if (camel) { lump(0.2, [1, 1.35, 0.8], [0.26, 1.62, 0]); lump(0.2, [1, 1.35, 0.8], [-0.26, 1.62, 0]); }
        group.add(tube(V(0.55, 1.3, 0), V(0.85, 1.3, 0), 0.12, coat), tube(V(0.6, 1.3, 0), V(1.02, camel ? 1.95 : 1.9, 0), 0.11, coat), tube(V(-0.66, 1.3, 0), V(-0.82, 0.85, 0), 0.03, dark));
        lump(0.14, [1.7, 0.85, 0.8], [1.16, camel ? 1.98 : 1.92, 0]);
        const legs = [[0.45, 0.17], [0.45, -0.17], [-0.45, 0.17], [-0.45, -0.17]].map(([x, z]) => { const leg = new THREE.Group(); leg.position.set(x, 1.15, z); leg.add(tube(V(0, 0, 0), V(0, -1.1, 0), 0.06, coat), box(0.14, 0.08, 0.13, dark, [0.02, -1.11, 0])); group.add(leg); return leg; });
        if (rider !== null) { const man = person({ robe: rider, hat: 0xb8bcc6, height: 1.5 }); man.rotation.y = Math.PI / 2; man.position.set(-0.05, 0.85, 0); group.add(man); }
        else if (camel) [-1, 1].forEach((side) => group.add(box(0.6, 0.42, 0.22, new THREE.MeshStandardMaterial({ color: side > 0 ? 0xa33a2e : 0x2d5c8f, roughness: 0.95 }), [0, 1.2, side * 0.42])));
        group.userData.walk = (t) => legs.forEach((leg, i) => { leg.rotation.z = Math.sin(t + (i === 0 || i === 3 ? 0 : Math.PI)) * 0.42; });
        return solid(group);
    }
    function ship() {
        const hull = new THREE.Shape();
        hull.moveTo(-1.1, 0.55); hull.quadraticCurveTo(-1, -0.1, -0.5, -0.12); hull.lineTo(0.6, -0.12); hull.quadraticCurveTo(1.1, 0, 1.35, 0.6); hull.lineTo(0.7, 0.3); hull.lineTo(-0.6, 0.3); hull.closePath();
        const timber = wood('#6d4524');
        const body = new THREE.Mesh(new THREE.ExtrudeGeometry(hull, { depth: 0.4, bevelEnabled: true, bevelSize: 0.08, bevelThickness: 0.14, bevelSegments: 4 }), timber);
        body.position.z = -0.2;
        const group = new THREE.Group();
        group.add(body);
        const sail = new THREE.MeshStandardMaterial({ color: 0xf6efdc, roughness: 0.9, side: THREE.DoubleSide });
        [[-0.65, 1.5, 0.7], [0.02, 2, 0.95], [0.68, 1.5, 0.7]].forEach(([x, h, w]) => {
            group.add(tube(V(x, 0.2, 0), V(x, h, 0), 0.03, timber));
            const cloth = new THREE.Mesh(new THREE.CylinderGeometry(0.75, 0.75, h * 0.55, 16, 1, true, Math.PI / 2 - w / 1.5, w / 0.75), sail);
            cloth.position.set(x - 0.62, h * 0.66, 0);
            group.add(cloth);
        });
        group.userData.walk = (t) => { group.children[0].parent.rotation.x = Math.sin(t * 0.25) * 0.07; };
        return solid(group);
    }
    function banner(color = 0xd63d3d) {
        const group = new THREE.Group();
        const cloth = new THREE.Mesh(new THREE.PlaneGeometry(1.3, 0.8, 24, 6), new THREE.MeshStandardMaterial({ color, side: THREE.DoubleSide, roughness: 0.8 }));
        cloth.position.set(0.66, 1.75, 0);
        group.add(tube(V(0, 0, 0), V(0, 2.2, 0), 0.05, metal()), cloth);
        const base = cloth.geometry.attributes.position.clone();
        group.userData.walk = (t) => { const now = cloth.geometry.attributes.position; for (let i = 0; i < now.count; i++) now.setZ(i, Math.sin(base.getX(i) * 5 - t * 0.6) * 0.09 * (base.getX(i) + 0.65)); now.needsUpdate = true; cloth.geometry.computeVertexNormals(); };
        return solid(group);
    }

    /** Yaqin shaharlar nomi ustma-ust tushmasligi uchun belgilarning ustuni uzaytiriladi. */
    function untangle(list, phi = 0.72) {
        const taken = [];
        list.sort((a, b) => a.position.z - b.position.z).forEach((mark) => {
            const [stem, ball, label] = mark.children;
            const [w, h] = [label.scale.x / 2, label.scale.y];
            let rise = 0.42;
            const screen = () => (rise + 0.32) * Math.sin(phi) - mark.position.z * Math.cos(phi);
            while (rise < 3 && taken.some((t) => Math.abs(t.x - mark.position.x) < (t.w + w) * 1.08 && Math.abs(t.y - screen()) < h * 1.45)) rise += 0.08;
            taken.push({ x: mark.position.x, y: screen(), w });
            stem.scale.y = rise / 0.42;
            [stem.position.y, ball.position.y, label.position.y] = [rise / 2, rise, rise + 0.32];
        });
    }

    /**
     * Xarita yoki globus bo'ylab bosqichma-bosqich yurish. places: { id: [uzunlik, kenglik] }; tracks: { kalit: { stops } },
     * stops — joy id'si (bosqich) yoki [uzunlik, kenglik] (oraliq nuqta). Matnlar: labels.places, labels.stages[kalit] = [[sana, izoh]…].
     * Boshqaruvlar: track (ixtiyoriy), stage, next; ko'rsatkichlar: date, place, distance.
     */
    function journey({ frame = null, places, tracks, figure, size = 0.42, tint = 0xffd15c, camera = {} }) {
        const RADIUS = 3;
        const globe = !frame;
        let at;
        if (globe) {
            stars();
            scene.add(earth(RADIUS));
            scene.add(new THREE.AmbientLight(0xffffff, 0.9));
            const lamp = new THREE.DirectionalLight(0xffffff, 2.2);
            scene.add(lamp);
            onFrame(() => lamp.position.setFromSphericalCoords(10, view.phi - 0.4, view.theta + 0.4));
            at = (lon, lat, up = 0) => { const [a, b] = [(lon * Math.PI) / 180, (lat * Math.PI) / 180]; return V(Math.cos(b) * Math.cos(a), Math.sin(b), -Math.cos(b) * Math.sin(a)).multiplyScalar(RADIUS + up); };
            Object.assign(view, { distance: 10, min: 4.5, max: 20, phi: 1.1 }, camera);
        } else {
            studio({ light: 2.3, reach: 9.5 });
            at = relief(frame).at;
            Object.assign(view, { distance: 13, theta: 0, phi: 0.68, min: 4, max: 34, fit: 1.5 }, camera);
        }
        const up = globe ? 0.04 : 0.36;
        const pins = {};
        const marks = {};
        Object.entries(places).forEach(([id, [lon, lat]]) => {
            const mark = pin(labels.places[id], at(lon, lat, globe ? 0 : 0.12), { size: globe ? 0.24 : narrow ? 0.56 : 0.42, up: globe ? 0.14 : 0.42, color: 0xb9c6f5 });
            if (globe) { mark.quaternion.setFromUnitVectors(V(0, 1, 0), at(lon, lat).normalize()); mark.traverse((o) => { if (o.isSprite) o.material.depthTest = true; if (o.isMesh) o.scale.multiplyScalar(0.6); }); }
            mark.traverse((o) => { if (o.isMesh) o.userData.pick = id; });
            pins[id] = mark.children[1].material;
            marks[id] = mark;
        });
        const walker = figure();
        walker.scale.setScalar(size);
        scene.add(walker);
        let road = null;
        let done = 0;
        let clock = 0;
        let arrived = -1;
        const stage = () => Math.min(road.ids.length, Math.round(params.stage)) - 1;

        function build() {
            if (road) dispose(road.mesh);
            const key = params.track ?? Object.keys(tracks)[0];
            const points = [];
            const turns = [];
            const ids = [];
            let previous = null;
            tracks[key].stops.forEach((stop) => {
                const spot = Array.isArray(stop) ? stop : places[stop];
                if (previous) {
                    const [a, b] = [at(...previous), at(...spot)];
                    const steps = globe ? Math.max(2, Math.ceil(a.angleTo(b) / 0.09)) : 2;
                    for (let i = 1; i < steps; i++) points.push(globe ? a.clone().lerp(b, i / steps).setLength(RADIUS + up) : at(previous[0] + ((spot[0] - previous[0]) * i) / steps, previous[1] + ((spot[1] - previous[1]) * i) / steps, up + 0.06));
                }
                points.push(at(...spot, up));
                if (!Array.isArray(stop)) { ids.push(stop); turns.push(points.length - 1); }
                previous = spot;
            });
            road = route(points, tint, globe ? 0.022 : 0.05, 400);
            const pieces = 12 * (points.length - 1);
            const lengths = road.curve.getLengths(pieces);
            const turn = (i) => (points.length > 1 ? lengths[i * 12] / lengths[pieces] : 0);
            Object.assign(road, { key, ids, marks: turns.map(turn), km: [0] });
            let sum = 0;
            previous = null;
            road.km = [];
            tracks[key].stops.forEach((stop) => {
                const spot = Array.isArray(stop) ? stop : places[stop];
                if (previous) { const [p, q, w] = [previous[1], spot[1], spot[0] - previous[0]].map((v) => (v * Math.PI) / 180); sum += 6371 * Math.acos(Math.min(1, Math.sin(p) * Math.sin(q) + Math.cos(p) * Math.cos(q) * Math.cos(w))); }
                if (!Array.isArray(stop)) road.km.push(sum);
                previous = spot;
            });
            scene.add(road.mesh);
            Object.entries(marks).forEach(([id, mark]) => { mark.visible = ids.includes(id); });
            if (!globe) untangle(ids.map((id) => marks[id]));
            [done, arrived] = [0, -1];
        }
        function arrive(index) {
            arrived = index;
            Object.entries(pins).forEach(([id, material]) => { const reached = road.ids.slice(0, index + 1).includes(id); material.color.set(reached ? 0xff7a4d : 0xb9c6f5); material.emissive.copy(material.color); material.emissiveIntensity = road.ids[index] === id ? 1 : 0.35; });
            const [date, note] = labels.stages[road.key][index];
            readout('date', date);
            readout('place', labels.places[road.ids[index]]);
            readout('distance', `${format(Math.round(road.km[index] / 10) * 10, 0)} km`);
            info(`${date} — ${labels.places[road.ids[index]]}`, note);
        }
        build();
        onFrame((dt) => {
            clock += dt;
            const goal = road.marks[stage()];
            const way = goal - done;
            const pace = Math.max(0.05, Math.abs(way) * 0.9) * dt;
            done = Math.abs(way) <= pace ? goal : done + Math.sign(way) * pace;
            const here = road.progress(done);
            const ahead = road.curve.getPointAt(Math.min(1, done + 0.004)).sub(road.curve.getPointAt(Math.max(0, done - 0.004)));
            const top = globe ? here.clone().normalize() : V(0, 1, 0);
            ahead.addScaledVector(top, -ahead.dot(top)).normalize();
            walker.position.copy(here);
            walker.quaternion.setFromRotationMatrix(new THREE.Matrix4().makeBasis(ahead, top, ahead.clone().cross(top)));
            walker.userData.walk?.(done === goal ? (walker.userData.idle ? clock * 9 : 0) : clock * 9);
            if (globe && done !== goal) {
                const turn = Math.atan2(here.x, here.z) - view.theta;
                view.theta += Math.atan2(Math.sin(turn), Math.cos(turn)) * Math.min(1, dt * 2);
            }
            if (done === goal && arrived !== stage()) arrive(stage());
        });
        return {
            change(id) { if (id === 'track') { build(); if (params.stage > 1) set('stage', 1); } },
            action() { set('stage', stage() + 1 >= road.ids.length ? 1 : stage() + 2); },
            pick(id) { const index = road.ids.indexOf(id); if (index >= 0) set('stage', index + 1); },
        };
    }

    /** Tovush va nutq a'zolari: poses[kalit] — a'zolar holati, labels.sounds[kalit] = [turi, hosil bo'lish o'rni, usuli, izoh, misol]. */
    function soundLab(poses) {
        studio({ light: 2.4, reach: 6 });
        Object.assign(view, { distance: 11, theta: 0.12, phi: 1.5, min: 4, max: 22, fit: 1.05 });
        view.target.set(-0.4, -0.1, 0);
        const mouth = speech();
        const show = () => {
            const pose = poses[params.sound];
            const [kind, place, manner, note, word] = labels.sounds[params.sound];
            mouth.pose(pose);
            readout('kind', kind);
            readout('place', place);
            readout('manner', manner);
            readout('voice', labels[pose.voiced === false ? 'silent' : 'voiced']);
            info(`[${optionLabel('sound')}] — ${word}`, note);
        };
        show();
        return { change: show };
    }

    /** Mushuk: xona sahnalari qahramoni. */
    function cat(color = 0xd98a3d) {
        const fur = new THREE.MeshStandardMaterial({ color, roughness: 0.95, bumpMap: bake('fibres', 1, 512), bumpScale: 6 });
        const pale = new THREE.MeshStandardMaterial({ color: 0xfff1dc, roughness: 0.95 });
        const eye = new THREE.MeshPhysicalMaterial({ color: 0x2c6b3a, roughness: 0.1, clearcoat: 1 });
        const ball = (r, scale, at, material = fur) => { const mesh = new THREE.Mesh(new THREE.SphereGeometry(r, 28, 20), material); mesh.scale.set(...scale); mesh.position.set(...at); return mesh; };
        const group = new THREE.Group();
        group.add(ball(0.25, [0.85, 1.25, 0.95], [0, 0.3, 0]), ball(0.17, [0.8, 1.2, 0.6], [0, 0.3, 0.14], pale), ball(0.2, [1.05, 0.92, 0.95], [0, 0.72, 0.06]), ball(0.08, [1.2, 0.8, 0.8], [0, 0.66, 0.22], pale), ball(0.022, [1.2, 1, 1], [0, 0.69, 0.285], new THREE.MeshStandardMaterial({ color: 0xc4525a })));
        [-1, 1].forEach((side) => {
            const ear = new THREE.Mesh(new THREE.ConeGeometry(0.075, 0.17, 4), fur);
            ear.position.set(side * 0.12, 0.92, 0.04);
            ear.rotation.z = -side * 0.22;
            group.add(ear, ball(0.034, [1, 1.2, 0.6], [side * 0.08, 0.76, 0.222], eye), ball(0.07, [0.8, 0.6, 1.4], [side * 0.11, 0.045, 0.2], pale), tube(V(side * 0.1, 0.05, 0.16), V(side * 0.1, 0.4, 0.13), 0.05, fur));
        });
        const tail = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3([V(0, 0.1, -0.2), V(0.2, 0.06, -0.36), V(0.42, 0.14, -0.26), V(0.46, 0.4, -0.18)]), 24, 0.045, 10), fur);
        group.add(tail);
        return solid(group);
    }

    /** Uy xonasi: stol, ikki ochiq quti, chiroq, gilamcha. Joylar kat'iy, prepozitsiyalar shularga nisbatan ko'rsatiladi. */
    function room() {
        const key = studio({ light: 2.2, reach: 7 });
        key.position.set(4, 9, 6);
        const plank = wood('#a8754a', [4, 4]);
        const wall = stone(0x9fb4cf, { bumpScale: 0.6 });
        const group = new THREE.Group();
        group.add(box(11, 0.2, 7, plank, [0, -0.1, 0]), box(11, 5, 0.2, wall, [0, 2.5, -3.5]), box(11, 0.25, 0.08, stone(0xf4f1ea), [0, 0.12, -3.36]));
        const sky = new THREE.Mesh(new THREE.PlaneGeometry(1.9, 1.5), new THREE.MeshBasicMaterial({ color: 0xa9d4f5 }));
        sky.position.set(-3.4, 3.1, -3.38);
        group.add(sky, ...[[-3.4, 3.1, 0.08, 1.6], [-3.4, 3.1, 2, 0.08], [-3.4, 2.32, 2.1, 0.1], [-3.4, 3.88, 2.1, 0.1], [-4.4, 3.1, 0.1, 1.6], [-2.4, 3.1, 0.1, 1.6]].map(([x, y, w, h]) => box(w, h, 0.12, stone(0xf4f1ea), [x, y, -3.33])));
        const timber = wood('#6d4424');
        group.add(box(2.6, 0.12, 1.4, timber, [-2.6, 1.3, -0.4]), ...[[-1.18, -0.58], [1.18, -0.58], [-1.18, 0.58], [1.18, 0.58]].map(([x, z]) => box(0.12, 1.24, 0.12, timber, [-2.6 + x, 0.62, -0.4 + z])));
        const card = wood('#c79a63');
        const crate = (x) => { const at = [x, 0, -0.4]; return [box(1.2, 0.05, 1.1, card, [x, 0.04, at[2]]), box(1.2, 0.7, 0.06, card, [x, 0.37, at[2] - 0.55]), box(1.2, 0.5, 0.06, card, [x, 0.27, at[2] + 0.55]), box(0.06, 0.7, 1.1, card, [x - 0.6, 0.37, at[2]]), box(0.06, 0.7, 1.1, card, [x + 0.6, 0.37, at[2]])]; };
        group.add(...crate(0.6), ...crate(3.4));
        const rug = new THREE.Mesh(new THREE.CylinderGeometry(1.25, 1.25, 0.03, 48), new THREE.MeshStandardMaterial({ color: 0xa33a4e, roughness: 1, bumpMap: bake('fibres', 1, 512), bumpScale: 8 }));
        rug.position.set(2, 0.016, 1.9);
        const lamp = lathe([[0.01, 0.42], [0.1, 0.42], [0.14, 0.32], [0.42, 0], [0.4, 0]], metal(0xd9a441, { side: THREE.DoubleSide }));
        lamp.position.set(-2.6, 3, -0.4);
        const bulb = new THREE.Mesh(new THREE.SphereGeometry(0.13, 20, 14), new THREE.MeshStandardMaterial({ color: 0xfff2c8, emissive: 0xffd780, emissiveIntensity: 1.6 }));
        bulb.position.set(-2.6, 3.04, -0.4);
        const shine = new THREE.PointLight(0xffd9a0, 5, 5);
        shine.position.set(-2.6, 2.85, -0.4);
        group.add(rug, lamp, bulb, tube(V(-2.6, 3.4, -0.4), V(-2.6, 5, -0.4), 0.015, metal(0x333333)), shine);
        scene.add(solid(group));
        Object.assign(view, { distance: 11.5, theta: 0.28, phi: 1.2, min: 5, max: 26, fit: 1.35 });
        view.target.set(0, 1.9, 0);
        return { group, lamp };
    }

    /** Strelka: kuch, maydon yoki yo'nalish. aim(qayerdan, qayerga) bilan joylanadi. */
    function pointer(color, radius = 0.05) {
        const material = new THREE.MeshStandardMaterial({ color, emissive: color, emissiveIntensity: 0.45, roughness: 0.4 });
        const shaft = new THREE.Mesh(new THREE.CylinderGeometry(radius, radius, 1, 14).translate(0, 0.5, 0), material);
        const head = new THREE.Mesh(new THREE.ConeGeometry(radius * 2.8, radius * 7, 18).translate(0, -radius * 3.5, 0), material);
        const group = new THREE.Group();
        group.add(shaft, head);
        group.userData.aim = (from, to) => {
            const way = to.clone().sub(from);
            const length = way.length();
            group.visible = length > radius * 2;
            if (!group.visible) return group;
            group.position.copy(from);
            group.quaternion.setFromUnitVectors(V(0, 1, 0), way.normalize());
            shaft.scale.y = Math.max(0.01, length - radius * 6);
            head.position.y = length;
            return group;
        };
        return group;
    }

    /** Bosiladigan qism: matni labels.parts[id] = [nomi, izohi]; at berilsa, nomi shu nuqtada chiziqcha bilan yoziladi. */
    function part(group, id, mesh, at = null, from = null) {
        mesh.traverse((object) => { object.userData.pick = id; });
        group.add(mesh);
        if (at) {
            const start = V(...(from ?? mesh.position.toArray()));
            const label = sprite(labels.parts[id][0], { size: narrow ? 0.44 : 0.34 });
            label.position.set(...at);
            const line = new THREE.Line(new THREE.BufferGeometry().setFromPoints([start, V(...at)]), new THREE.LineBasicMaterial({ color: 0xc9d4ff, transparent: true, opacity: 0.6 }));
            line.raycast = () => {};
            label.userData.name = line.userData.name = true;
            label.userData.pick = id;
            group.add(line, label);
        }
        return mesh;
    }

    /**
     * Modellar ko'rgazmasi. models[params[key]]() — THREE.Group; userData.step(dt, vaqt) bo'lsa, har kadrda chaqiriladi.
     * Matnlar: labels.notes[model] — izoh, labels.facts[model] — ko'rsatkichlar, labels.parts — bosiladigan qismlar.
     * params.names — qism nomlarini ko'rsatish, params.spin — sekin aylantirish (ikkalasi ixtiyoriy).
     */
    function gallery(models, { key = 'model', floor = null, camera = {}, light = 2.4, only = false } = {}) {
        studio({ floor, reach: 7, light });
        Object.assign(view, { distance: 10, theta: 0.5, phi: 1.25, min: 2.5, max: 30 }, camera);
        const pick = () => (only ? Object.keys(models)[0] : params[key]);
        let current = null;
        let clock = 0;
        const names = () => current.traverse((object) => { if (object.userData.name) object.visible = params.names !== false; });
        const build = () => {
            if (current) dispose(current);
            current = solid(models[pick()]());
            scene.add(current);
            names();
            Object.entries(labels.facts?.[pick()] ?? {}).forEach(([id, value]) => readout(id, value));
            if (labels.notes?.[pick()]) info(only ? labels.title ?? '' : optionLabel(key), labels.notes[pick()]);
        };
        build();
        onFrame((dt) => {
            clock += dt;
            if (params.spin) current.rotation.y += dt * 0.25;
            current.userData.step?.(dt, clock);
        });
        return {
            change(id) { if (id === 'names') names(); else if (id !== 'spin') build(); },
            pick(id) { if (labels.parts?.[id]) info(...labels.parts[id]); },
        };
    }

    /** Molekula modeli: atoms — [belgi, x, y, z], bonds — [i, j, karra]. */
    const TINTS = { ...atoms, B: ['#FFB5A8', 1.1], Be: ['#B9E37A', 1.1], F: ['#A6E86A', 0.95], Xe: ['#5FC6D8', 1.4] };
    function compound(list, bonds, { ball = 0.3, stick = 0.085 } = {}) {
        const group = new THREE.Group();
        const paints = {};
        const gray = glossy(0xaab4d4);
        const spots = list.map(([, x, y, z]) => V(x, y, z));
        list.forEach(([symbol], i) => {
            const mesh = new THREE.Mesh(new THREE.SphereGeometry(ball * (TINTS[symbol]?.[1] ?? 1), 32, 24), (paints[symbol] ??= glossy(TINTS[symbol]?.[0] ?? '#ffffff')));
            mesh.position.copy(spots[i]);
            group.add(mesh);
        });
        bonds.forEach(([i, j, order = 1]) => {
            const way = spots[j].clone().sub(spots[i]).normalize();
            const side = way.clone().cross(Math.abs(way.z) > 0.9 ? V(0, 1, 0) : V(0, 0, 1)).normalize().multiplyScalar(stick * 1.7);
            for (let n = 0; n < order; n++) {
                const shift = side.clone().multiplyScalar(n - (order - 1) / 2);
                group.add(tube(spots[i].clone().add(shift), spots[j].clone().add(shift), order > 1 ? stick * 0.62 : stick, gray));
            }
        });
        return group;
    }

    /** Idish ichida tartibsiz uchadigan narsalar: size — idishning [eni, bo'yi, chuqurligi], y — markazi. */
    function flock(meshes, size, y = 0) {
        const items = meshes.map((mesh) => {
            mesh.position.set(...size.map((s) => (Math.random() - 0.5) * s));
            mesh.position.y += y;
            return { mesh, way: V().randomDirection(), turn: V().randomDirection(), pace: 0.6 + Math.random() * 0.8 };
        });
        return {
            items,
            step(dt, speed = 1, box = size) {
                items.forEach(({ mesh, way, turn, pace }) => {
                    mesh.position.addScaledVector(way, dt * speed * pace);
                    mesh.rotateOnAxis(turn, dt * speed);
                    ['x', 'y', 'z'].forEach((axis, i) => {
                        const middle = i === 1 ? y : 0;
                        const off = mesh.position[axis] - middle;
                        if (Math.abs(off) > box[i] / 2) { way[axis] = -Math.sign(off) * Math.abs(way[axis]); mesh.position[axis] = middle + (Math.sign(off) * box[i]) / 2; }
                    });
                });
            },
        };
    }

    /**
     * Gap tahlili: samples[kalit] = [[matn, turi, qo'shilib yoziladimi]…]. Tur nomlari — labels.kinds, izohlar — labels.notes.
     * Boshqaruvlar: sample, names (turlarni ko'rsatish), next. extra(kalit) — qo'shimcha ko'rsatkichlar.
     */
    const KIND_COLORS = [0x3f63d8, 0xc9455e, 0x2f9e6b, 0xd9822b, 0x9a55c9, 0x1f8fa3, 0xa8742a, 0x7a8f2a];
    function phrases(samples, { size = 0.56, key = 'sample' } = {}) {
        wordStage();
        const row = sentence({ size });
        const order = Object.keys(labels.kinds);
        const refresh = () => {
            const seen = {};
            const items = samples[params[key]].map(([text, kind = '', join = false]) => {
                seen[text] = (seen[text] ?? 0) + 1;
                return { id: `${text}#${seen[text]}`, text, join, color: kind ? KIND_COLORS[order.indexOf(kind) % KIND_COLORS.length] : 0x59607f, note: kind ? (params.names === false ? '?' : labels.kinds[kind]) : undefined };
            });
            row.show(items);
            readout('sentence', spell(items));
            Object.entries(labels.facts?.[params[key]] ?? {}).forEach(([id, value]) => readout(id, value));
            info(optionLabel(key), labels.notes[params[key]]);
        };
        refresh();
        return {
            change: refresh,
            action() { const keys = Object.keys(samples); set(key, keys[(keys.indexOf(params[key]) + 1) % keys.length]); refresh(); },
        };
    }

    /** Yillar yo'li: labels.events = [[yil, nomi, izohi]…]; yo'lovchi stage boshqaruvidagi voqeagacha yuradi. */
    function chronicle({ tint = 0xffd15c, robe = 0x2f4d8f } = {}) {
        studio({ light: 2.4, reach: 12 });
        outdoors({ ground: 0x3c5a2c });
        const events = labels.events;
        const spot = (i) => V(i * 3.4, 0, Math.sin(i * 1.1) * 1.8);
        const road = route(Array.from({ length: events.length * 4 - 3 }, (_, i) => spot(i / 4).setY(0.03)), tint, 0.06, 300);
        scene.add(road.mesh);
        const titles = [];
        const stones = events.map(([year, name], i) => {
            const group = new THREE.Group();
            const slab = tile(year, 0x59607f, { height: 1.1, size: 0.6 });
            slab.position.y = 2.15;
            const title = sprite(name, { size: 0.42, color: '#FFF3C4' });
            title.position.y = 3.05;
            titles.push(title);
            group.add(slab, title, box(0.5, 1.6, 0.4, stone(0xd9d2c2), [0, 0.8, 0]), box(1.3, 0.16, 0.8, stone(0xbfb7a6), [0, 0.08, 0]));
            group.position.copy(spot(i)).add(V(0, 0, -1.3));
            group.traverse((object) => { object.userData.pick = i + 1; });
            scene.add(solid(group));
            return slab.userData.material;
        });
        for (let i = 0; i < events.length; i += 2) { const at = spot(i + 0.5); scene.add(solid(tree(at.x, at.z - 5 - (i % 3), 3 + (i % 3) * 0.6, i + 1))); }
        const walker = person({ robe, height: 1.5 });
        scene.add(solid(walker));
        Object.assign(view, { distance: 8.5, theta: 0.2, phi: 1.3, min: 3, max: 40, fit: 1.3 });
        view.target.set(0, 1, 0);
        const stage = () => Math.min(events.length, Math.round(params.stage)) - 1;
        let now = 0;
        const arrive = () => {
            const [year, name, note] = events[stage()];
            stones.forEach((material, i) => material.color.set(i === stage() ? 0xc9455e : i < stage() ? 0x2f9e6b : 0x59607f));
            titles.forEach((title, i) => { title.visible = i === stage(); });
            readout('year', year);
            readout('event', name);
            info(`${year} — ${name}`, note);
        };
        arrive();
        onFrame((dt) => {
            const way = stage() - now;
            now = Math.abs(way) < 0.004 ? stage() : now + Math.sign(way) * Math.min(Math.abs(way), dt * Math.max(0.5, Math.abs(way) * 1.4));
            walker.position.copy(spot(now)).setY(way ? Math.abs(Math.sin(now * 14)) * 0.05 : 0);
            walker.rotation.y += ((way ? Math.sign(way) * 1.4 : 0.3) - walker.rotation.y) * Math.min(1, dt * 5);
            view.target.set(walker.position.x, 1.5, 0);
            road.progress(now / (events.length - 1));
        });
        return {
            change: arrive,
            action() { set('stage', stage() + 1 >= events.length ? 1 : stage() + 2); arrive(); },
            pick(id) { set('stage', id); arrive(); },
        };
    }

    /** Silliq shar yoki cho'zilgan ellipsoid. */
    const ball = (r, color, at = [0, 0, 0], scale = [1, 1, 1], options = {}) => { const mesh = new THREE.Mesh(new THREE.SphereGeometry(r, 36, 26), glossy(color, options)); mesh.position.set(...at); mesh.scale.set(...scale); return mesh; };
    /** Nuqtalar orqali o'tgan silliq naycha. */
    const hose = (points, radius, color, options = {}) => new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points.map((p) => V(...p))), points.length * 14, radius, 14), glossy(color, options));

    /**
     * Relyefli xarita yoki globus (frame berilmasa) ustidagi joylar. places: { id: [uzunlik, kenglik] }, rivers — ko'k chiziqlar.
     * Matnlar: labels.places[id] = [nomi, izohi], labels.facts[id]; boshqaruvlar: place, next.
     */
    function atlas({ frame = null, places, rivers = [], tint = 0xff7a4d }) {
        const RADIUS = 3;
        let at;
        if (frame) {
            studio({ light: 2.3, reach: 9.5 });
            const [west, south, east, north] = frame;
            /* Bo'yi cho'zilgan xarita (masalan, Janubiy Amerika) ham sahnaga sig'adi. */
            at = relief(frame, Math.min(14, (10.5 * (east - west) * Math.cos((((north + south) / 2) * Math.PI) / 180)) / (north - south))).at;
            Object.assign(view, { distance: 13, theta: 0, phi: 0.62, min: 4, max: 34, fit: 1.5 });
        } else {
            stars();
            scene.add(earth(RADIUS), new THREE.AmbientLight(0xffffff, 1));
            const lamp = new THREE.DirectionalLight(0xffffff, 2);
            scene.add(lamp);
            onFrame(() => lamp.position.setFromSphericalCoords(10, Math.max(0.1, view.phi - 0.4), view.theta + 0.4));
            at = (lon, lat, up = 0) => { const [a, b] = [(lon * Math.PI) / 180, (lat * Math.PI) / 180]; return V(Math.cos(b) * Math.cos(a), Math.sin(b), -Math.cos(b) * Math.sin(a)).multiplyScalar(RADIUS + up); };
            Object.assign(view, { distance: 9.5, min: 4.5, max: 20 });
        }
        rivers.forEach((river) => scene.add(new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(river.map(([lon, lat]) => at(lon, lat, frame ? 0.2 : 0.02))), 90, frame ? 0.045 : 0.015, 8), new THREE.MeshStandardMaterial({ color: 0x2f8fe0, emissive: 0x1c5fae, emissiveIntensity: 0.4, roughness: 0.2 }))));
        const marks = {};
        Object.entries(places).forEach(([id, [lon, lat]]) => {
            const mark = pin(labels.places[id][0], at(lon, lat, frame ? 0.12 : 0), { size: frame ? (narrow ? 0.56 : 0.42) * (labels.places[id][0].length > 13 ? 0.76 : 1) : 0.24, up: frame ? 0.42 : 0.14, color: 0xb9c6f5 });
            if (!frame) { mark.quaternion.setFromUnitVectors(V(0, 1, 0), at(lon, lat).normalize()); mark.traverse((o) => { if (o.isSprite) o.material.depthTest = true; if (o.isMesh) o.scale.multiplyScalar(0.6); }); }
            mark.traverse((o) => { o.userData.pick = id; });
            marks[id] = mark;
        });
        if (frame) untangle(Object.values(marks), view.phi);
        const ring = new THREE.Mesh(new THREE.TorusGeometry(frame ? 0.3 : 0.14, frame ? 0.035 : 0.014, 12, 48).rotateX(Math.PI / 2), new THREE.MeshBasicMaterial({ color: tint, transparent: true }));
        scene.add(ring);
        let [moving, clock] = [false, 0];
        const show = () => {
            const id = params.place;
            Object.entries(marks).forEach(([key, mark]) => { const paint = mark.children[1].material; paint.color.set(key === id ? tint : 0xb9c6f5); paint.emissive.copy(paint.color); paint.emissiveIntensity = key === id ? 1 : 0.35; });
            ring.position.copy(marks[id].position).addScaledVector(frame ? V(0, 1, 0) : marks[id].position.clone().normalize(), frame ? 0.1 : 0.03);
            ring.quaternion.copy(marks[id].quaternion);
            Object.entries(labels.facts?.[id] ?? {}).forEach(([key, value]) => readout(key, value));
            info(...labels.places[id]);
            moving = true;
        };
        show();
        onFrame((dt) => {
            clock += dt;
            const beat = (clock * 0.7) % 1;
            ring.scale.setScalar(0.5 + beat * 1.3);
            ring.material.opacity = 1 - beat;
            if (!moving) return;
            const k = Math.min(1, dt * 2.6);
            const goal = marks[params.place].position;
            if (frame) {
                const aim = V(goal.x * 0.55, 0, goal.z * 0.55);
                view.target.lerp(aim, k);
                moving = view.target.distanceTo(aim) > 0.02;
            } else {
                const turn = Math.atan2(goal.x, goal.z) - view.theta;
                const way = Math.atan2(Math.sin(turn), Math.cos(turn));
                const rise = Math.min(2.75, Math.max(0.4, Math.acos(goal.y / goal.length()))) - view.phi;
                view.theta += way * k;
                view.phi += rise * k;
                moving = Math.abs(way) + Math.abs(rise) > 0.01;
            }
        });
        const go = (id) => { set('place', id); show(); };
        return {
            change: show,
            action() { const keys = Object.keys(places); go(keys[(keys.indexOf(params.place) + 1) % keys.length]); },
            pick(id) { if (marks[id]) go(id); },
        };
    }

    /**
     * Hajmli koordinata taxtasi. plan(params) — { curves: [{ f, color }], points: [[x, y, nomi]], zones: [[a, b]], lines: [[[x,y],[x,y]]], read, note }.
     * zones — x o'qidagi oraliqlar (yechim), read — ko'rsatkichlar, note — [sarlavha, izoh]. Sharcha birinchi egri chiziq bo'ylab yuradi.
     */
    function graph(plan, { x: [left, right] = [-6, 6], y: [low, high] = [-4.5, 4.5], sx = 1, sy = 1, ticks = [1, 1], runner = true } = {}) {
        studio({ light: 2.4, reach: 8 });
        Object.assign(view, { distance: 13, theta: 0.32, phi: 1.32, min: 5, max: 34, fit: 1.35 });
        const [w, h] = [(right - left) * sx, (high - low) * sy];
        const spot = (x, y, z = 0) => V((x - (left + right) / 2) * sx, (y - (low + high) / 2) * sy, z);
        const board = new THREE.Group();
        board.add(box(w + 0.5, h + 0.5, 0.18, new THREE.MeshPhysicalMaterial({ color: 0x18213d, roughness: 0.45, clearcoat: 0.5 }), [0, 0, -0.32]));
        const grid = [];
        for (let x = Math.ceil(left / ticks[0]) * ticks[0]; x <= right + 1e-6; x += ticks[0]) grid.push(spot(x, low, -0.21), spot(x, high, -0.21));
        for (let y = Math.ceil(low / ticks[1]) * ticks[1]; y <= high + 1e-6; y += ticks[1]) grid.push(spot(left, y, -0.21), spot(right, y, -0.21));
        board.add(new THREE.LineSegments(new THREE.BufferGeometry().setFromPoints(grid), new THREE.LineBasicMaterial({ color: 0x50609a, transparent: true, opacity: 0.55 })));
        const white = new THREE.MeshStandardMaterial({ color: 0xe6ebff, roughness: 0.4 });
        const [ox, oy] = [Math.min(right, Math.max(left, 0)), Math.min(high, Math.max(low, 0))];
        const axes = [pointer(0xe6ebff, 0.03), pointer(0xe6ebff, 0.03)];
        axes[0].userData.aim(spot(left, oy), spot(right, oy).add(V(0.5, 0, 0)));
        axes[1].userData.aim(spot(ox, low), spot(ox, high).add(V(0, 0.5, 0)));
        const word = (text, position, size = 0.4, color = '#FFFFFF') => { const label = sprite(text, { size, color }); label.position.copy(position); return label; };
        board.add(...axes, word('x', spot(right, oy).add(V(0.75, 0, 0))), word('y', spot(ox, high).add(V(0.3, 0.55, 0))), word(format(ticks[0], 2), spot(ox + ticks[0], oy).add(V(0, -0.3, 0)), 0.3, '#B9C6F5'), word(format(ticks[1], 2), spot(ox, oy + ticks[1]).add(V(-0.32, 0, 0)), 0.3, '#B9C6F5'));
        scene.add(solid(board));
        const runnerBall = new THREE.Mesh(new THREE.SphereGeometry(0.17, 32, 24), glossy(0xffffff, { emissive: 0xffffff, emissiveIntensity: 0.25 }));
        runnerBall.visible = false;
        scene.add(runnerBall);
        let drawn = null;
        let path = null;
        let clock = 0;
        const draw = () => {
            if (drawn) dispose(drawn);
            drawn = new THREE.Group();
            path = null;
            const { curves = [], points = [], zones = [], lines = [], read = {}, note } = plan(params);
            curves.forEach(({ f, color = 0xffd15c, from = left, to = right }) => {
                const paint = glossy(color, { emissive: color, emissiveIntensity: 0.25 });
                const veil = new THREE.MeshStandardMaterial({ color, transparent: true, opacity: 0.35, side: THREE.DoubleSide, roughness: 0.4 });
                const pieces = [[]];
                const steps = 480;
                for (let i = 0; i <= steps; i++) {
                    const x = from + ((to - from) * i) / steps;
                    const y = f(x);
                    const last = pieces[pieces.length - 1];
                    if (!Number.isFinite(y) || y < low || y > high) { if (last.length) pieces.push([]); } else last.push(spot(x, y, 0.1));
                }
                pieces.filter((piece) => piece.length > 2).forEach((piece) => {
                    const curve = new THREE.CatmullRomCurve3(piece);
                    path ??= curve;
                    drawn.add(new THREE.Mesh(new THREE.TubeGeometry(curve, piece.length, 0.065, 10), paint));
                    const strip = new THREE.PlaneGeometry(1, 1, piece.length - 1, 1);
                    const place = strip.attributes.position;
                    piece.forEach((p, i) => { place.setXYZ(i, p.x, p.y, 0.1); place.setXYZ(i + piece.length, p.x, p.y, -0.2); });
                    strip.computeVertexNormals();
                    drawn.add(new THREE.Mesh(strip, veil));
                });
            });
            zones.forEach(([a, b]) => { const [p, q] = [Math.max(left, a), Math.min(right, b)]; if (q > p) { const bar = new THREE.Mesh(new THREE.CapsuleGeometry(0.1, Math.max(0.01, (q - p) * sx - 0.2), 8, 16).rotateZ(Math.PI / 2), glossy(0x3fd08a, { emissive: 0x3fd08a, emissiveIntensity: 0.5 })); bar.position.copy(spot((p + q) / 2, oy, 0.05)); drawn.add(bar); } });
            lines.forEach(([a, b]) => drawn.add(tube(spot(...a, 0.05), spot(...b, 0.05), 0.022, white, 8)));
            points.forEach(([x, y, name]) => {
                if (!(x >= left && x <= right && y >= low && y <= high)) return;
                const dot = new THREE.Mesh(new THREE.SphereGeometry(0.13, 28, 20), glossy(0xff6b6b, { emissive: 0xff6b6b, emissiveIntensity: 0.4 }));
                dot.position.copy(spot(x, y, 0.15));
                drawn.add(dot);
                if (name) drawn.add(word(name, spot(x, y, 0.5).add(V(0, 0.42, 0)), narrow ? 0.46 : 0.36));
            });
            scene.add(solid(drawn));
            Object.entries(read).forEach(([id, value]) => readout(id, value));
            if (note) info(...note);
        };
        draw();
        onFrame((dt) => {
            clock += dt;
            runnerBall.visible = runner && Boolean(path);
            if (runnerBall.visible) runnerBall.position.copy(path.getPointAt(0.5 - Math.cos(clock * 0.5) / 2)).add(V(0, 0, 0.1));
        });
        return { change: draw };
    }

    /** SMILES yozuvidan fazoviy molekula: vodorodlar valentlikka qarab qo'shiladi, burchaklar elektron juftlar soniga mos keladi. */
    const VALENCE = { H: [1, 1], C: [4, 4], N: [3, 5], O: [2, 6], S: [2, 6], P: [3, 5], F: [1, 7], Cl: [1, 7], Br: [1, 7], I: [1, 7], Na: [1, 1], K: [1, 1], Ca: [2, 2] };
    function layout(smiles) {
        const list = [];
        const bonds = [];
        const [stack, open] = [[], {}];
        let [previous, order] = [-1, 1];
        for (const [token] of smiles.matchAll(/Cl|Br|Na|Ca|[A-Z]|[()=#\d]/g)) {
            if (token === '(') stack.push(previous);
            else if (token === ')') previous = stack.pop();
            else if (token === '=' || token === '#') order = token === '=' ? 2 : 3;
            else if (/\d/.test(token)) { if (token in open) { bonds.push([open[token], previous, order]); delete open[token]; order = 1; } else open[token] = previous; } else {
                list.push(token);
                if (previous >= 0) bonds.push([previous, list.length - 1, order]);
                [previous, order] = [list.length - 1, 1];
            }
        }
        const heavy = list.length;
        const sum = (i) => bonds.reduce((total, [a, b, n]) => total + (a === i || b === i ? n : 0), 0);
        for (let i = 0; i < heavy; i++) for (let left = (list[i] === 'H' ? 0 : VALENCE[list[i]][0]) - sum(i); left > 0; left--) { list.push('H'); bonds.push([i, list.length - 1, 1]); }
        const count = list.length;
        const near = list.map((_, i) => bonds.filter(([a, b]) => a === i || b === i).map(([a, b]) => (a === i ? b : a)));
        const reach = ([a, b, n]) => (list[a] === 'H' || list[b] === 'H' ? 1.02 : n === 3 ? 1.25 : n === 2 ? 1.36 : 1.5) * (/Cl|Br|I|S|P|Na|K|Ca/.test(list[a] + list[b]) ? 1.12 : 1);
        const goals = new Map();
        const key = (a, b) => (a < b ? a * 1000 + b : b * 1000 + a);
        const put = (a, b, value, force) => { if (!goals.has(key(a, b))) goals.set(key(a, b), [a, b, value, force]); };
        bonds.forEach((bond) => put(bond[0], bond[1], reach(bond), 0.5));
        const long = (a, b) => goals.get(key(a, b))[2];
        near.forEach((around, i) => {
            const pairs = Math.ceil(Math.max(0, VALENCE[list[i]][1] - sum(i)) / 2);
            const steric = around.length + pairs;
            const angle = steric <= 2 ? Math.PI : steric === 3 ? 2.094 : 1.911;
            around.forEach((a, m) => around.slice(m + 1).forEach((b) => put(a, b, Math.sqrt(long(i, a) ** 2 + long(i, b) ** 2 - 2 * long(i, a) * long(i, b) * Math.cos(angle)), 0.22)));
        });
        /* Qo'shbog' atrofi tekis: bir halqadagi qo'shnilar bir tomonda, boshqalari qarama-qarshi tomonda. */
        const linked = (a, b, skip) => { let front = [a]; const seen = new Set([a, ...skip]); for (let n = 0; n < 4; n++) { front = front.flatMap((x) => near[x]).filter((x) => !seen.has(x) && seen.add(x)); if (front.includes(b)) return true; } return false; };
        bonds.filter(([, , n]) => n === 2).forEach(([i, j]) => {
            const [one, two] = [near[i].filter((x) => x !== j), near[j].filter((x) => x !== i)];
            if (!one.length || !two.length) return;
            const ring = one.flatMap((a) => two.map((b) => [a, b])).find(([a, b]) => linked(a, b, [i, j]));
            const [a, b] = ring ?? [one[0], two[two.length - 1]];
            const same = (p, q) => Boolean(ring) === ((p === a) === (q === b));
            one.forEach((p) => two.forEach((q) => { const [l, r, c] = [long(i, p), long(j, q), long(i, j)]; const flat = c + (l + r) / 2; put(p, q, same(p, q) ? Math.hypot(flat, (l - r) * 0.866) : Math.hypot(flat, (l + r) * 0.866), 0.15); }));
        });
        const random = dice(11);
        const spots = list.map((_, i) => V((i < heavy ? i : near[i][0]) * 0.75 + random(), random() * 2, random() * 2));
        const rules = [...goals.values()];
        const way = V();
        for (let round = 0; round < 900; round++) {
            const calm = 1 - round / 900;
            for (let a = 0; a < count; a++) for (let b = a + 1; b < count; b++) {
                if (goals.has(key(a, b))) continue;
                way.copy(spots[a]).sub(spots[b]);
                const d = Math.max(0.2, way.length());
                if (d > 7) continue;
                way.multiplyScalar(((0.05 + 0.1 * calm) * (a < heavy && b < heavy ? 1 : 0.45)) / (d * d * d));
                spots[a].add(way);
                spots[b].sub(way);
            }
            rules.forEach(([a, b, length, force]) => { way.copy(spots[a]).sub(spots[b]); const d = Math.max(0.01, way.length()); way.multiplyScalar(((length - d) / d) * force); spots[a].add(way); spots[b].sub(way); });
        }
        const middle = spots.reduce((total, p) => total.add(p), V()).divideScalar(count);
        spots.forEach((p) => p.sub(middle));
        return { list, bonds, spots, size: Math.max(...spots.map((p) => p.length())) };
    }

    const MASSES = { H: 1, C: 12, N: 14, O: 16, S: 32, P: 31, F: 19, Cl: 35.5, Br: 80, I: 127, Na: 23, K: 39, Ca: 40 };
    const small = (n) => (n > 1 ? String(n).replace(/\d/g, (digit) => '₀₁₂₃₄₅₆₇₈₉'[digit]) : '');
    /** Molekulalar ko'rgazmasi: items[model] — SMILES; formula va molyar massa atomlardan hisoblanadi (labels.formulas — odatdagi yozuv). */
    function molecules(items) {
        const models = Object.fromEntries(Object.entries(items).map(([id, smiles]) => [id, () => {
            const { list, bonds, spots, size } = layout(smiles);
            const amount = {};
            list.forEach((symbol) => { amount[symbol] = (amount[symbol] ?? 0) + 1; });
            readout('formula', labels.formulas?.[id] ?? ['C', 'H', 'N', 'O', 'S', 'P', 'F', 'Cl', 'Br', 'I', 'Na', 'K', 'Ca'].filter((symbol) => amount[symbol]).map((symbol) => symbol + small(amount[symbol])).join(''));
            readout('mass', `${format(list.reduce((total, symbol) => total + MASSES[symbol], 0), 1)} g/mol`);
            const inner = compound(list.map((symbol, i) => [symbol, ...spots[i].toArray()]), bonds);
            inner.scale.setScalar(Math.min(1.25, 3.1 / size));
            const group = new THREE.Group();
            group.add(inner);
            return group;
        }]));
        return gallery(models, { camera: { distance: 9.5, theta: 0.35, phi: 1.2 } });
    }

    return { narrow, tree, V, texture, brick, glaze, dome, wood, stone, metal, outdoors, box, tube, lathe, arch, person, relief, route, pin, tile, sentence, speech, dice, wordStage, spell, timeline, beast, ship, banner, journey, soundLab, cat, room, pointer, part, gallery, compound, flock, phrases, chronicle, ball, hose, atlas, graph, molecules, layout };
}
