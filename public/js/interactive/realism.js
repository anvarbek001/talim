/**
 * 3D sahnalar uchun realistik yorug'lik, material va sirtlar: studiya yoritilishi, soya,
 * sayyoralar, Quyosh, atmosfera, yulduzlar. Mavzuda haqiqiy surat (photos) bo'lsa o'sha ishlatiladi,
 * bo'lmasa yoki yuklanmay qolsa, tekstura videokartada hisoblanadi.
 */
const NOISE = /* glsl */ `
    uniform highp sampler3D volume;
    vec3 hash3(vec3 p) { return texelFetch(volume, ivec3(mod(p, 64.0)), 0).rgb; }
    float noise(vec3 x) { vec3 i = floor(x); vec3 f = fract(x); return texture(volume, (i + 0.5 + f * f * (3.0 - 2.0 * f)) / 64.0).r; }
    float fbm(vec3 p) { float s = 0.0; float a = 0.5; for (int i = 0; i < 6; i++) { s += a * noise(p); p = p * 2.03 + 7.1; a *= 0.5; } return s; }
    /* Kraterlar: chuqurlik (manfiy) va ko'tarilgan chet (musbat). */
    float craters(vec3 p) {
        vec3 cell = floor(p); float sum = 0.0;
        for (int x = -1; x <= 1; x++) for (int y = -1; y <= 1; y++) for (int z = -1; z <= 1; z++) {
            vec3 c = cell + vec3(x, y, z); vec3 r = hash3(c);
            float size = 0.12 + 0.36 * r.x * r.x; float d = length(p - c - 0.2 - 0.6 * r) / size;
            if (d < 1.5) sum += d < 1.0 ? mix(-0.8, 0.7, smoothstep(0.45, 1.0, d)) : 0.7 * (1.0 - smoothstep(1.0, 1.5, d));
        }
        return sum;
    }
`;

/** Har bir jism sirti: vec4(rang sRGB, balandlik). p — sfera nuqtasi, lat — kenglik (gradus), lon — uzunlik. */
const SURFACES = {
    mercury: `float n = fbm(p * 4.0); float c = craters(p * 5.0) * 0.6 + craters(p * 12.0) * 0.4; float rays = smoothstep(0.62, 0.8, fbm(p * 9.0 + 4.0));
        return vec4(mix(vec3(0.36, 0.33, 0.31), vec3(0.66, 0.61, 0.56), n) + c * 0.07 + rays * 0.12, 0.5 + c * 0.3 + (n - 0.5) * 0.3);`,
    venus: `vec3 q = vec3(p.x, p.y * 2.6, p.z) + fbm(p * 2.0) * 0.9; float n = fbm(q * 2.2 + fbm(q * 3.0)); float v = smoothstep(0.25, 0.75, n);
        return vec4(mix(vec3(0.72, 0.52, 0.27), vec3(0.96, 0.87, 0.67), v), 0.5);`,
    mars: `float n = fbm(p * 2.4 + 3.0); float d = fbm(p * 9.0); float c = craters(p * 8.0); float cap = smoothstep(79.0, 83.0, abs(lat) + d * 5.0);
        float valley = exp(-pow((lat + 9.0 + 5.0 * sin(lon * 0.09)) / 2.2, 2.0)) * smoothstep(-95.0, -85.0, lon) * (1.0 - smoothstep(-42.0, -32.0, lon));
        vec3 col = mix(vec3(0.42, 0.2, 0.12), vec3(0.83, 0.47, 0.27), smoothstep(0.32, 0.62, n)) * (0.82 + d * 0.36) + c * 0.03; col = mix(col, vec3(0.22, 0.09, 0.06), valley * 0.8);
        return vec4(mix(col, vec3(0.94, 0.93, 0.92), cap), 0.5 + (n - 0.5) * 0.5 + c * 0.16 - valley * 0.4 + d * 0.1);`,
    jupiter: `float w = fbm(vec3(p.xz * 5.0, p.y * 18.0)) - 0.5; float w2 = fbm(vec3(p.xz * 11.0, p.y * 40.0) + w * 3.0) - 0.5; float l = lat + w * 7.0 + w2 * 5.0;
        float belts = smoothstep(-0.25, 0.35, sin(l * 0.21 + 0.5) * 0.7 + sin(l * 0.47) * 0.35); vec3 col = mix(vec3(0.62, 0.41, 0.28), vec3(0.93, 0.87, 0.77), belts) + w2 * 0.16;
        col = mix(col, vec3(0.55, 0.5, 0.47), smoothstep(48.0, 75.0, abs(lat)) * 0.7);
        vec2 s = vec2(mod(lon + 40.0 + 180.0, 360.0) - 180.0, lat + 22.0) / vec2(11.0, 6.5); float d = length(s); float swirl = 0.5 + 0.5 * sin(atan(s.y, s.x) * 2.0 + d * 12.0);
        col = mix(col, mix(vec3(0.78, 0.33, 0.2), vec3(0.88, 0.5, 0.35), swirl), 1.0 - smoothstep(0.8, 1.0, d)); col = mix(col, vec3(0.96, 0.92, 0.85), smoothstep(0.85, 1.05, d) * (1.0 - smoothstep(1.1, 1.45, d)) * 0.8);
        return vec4(col, 0.5);`,
    saturn: `float w = fbm(vec3(p.xz * 3.0, p.y * 22.0)) - 0.5; float l = lat + w * 4.0; float b = 0.5 + 0.28 * sin(l * 0.24) + 0.16 * sin(l * 0.61 + 1.0) + w * 0.25;
        return vec4(mix(mix(vec3(0.76, 0.62, 0.42), vec3(0.95, 0.87, 0.68), b), vec3(0.67, 0.62, 0.5), smoothstep(62.0, 85.0, abs(lat)) * 0.6), 0.5);`,
    uranus: `float w = fbm(vec3(p.xz * 2.0, p.y * 9.0)) - 0.5; return vec4(mix(vec3(0.55, 0.8, 0.84), vec3(0.76, 0.92, 0.93), smoothstep(10.0, 80.0, lat + w * 20.0)), 0.5);`,
    neptune: `float w = fbm(vec3(p.xz * 3.0, p.y * 14.0)) - 0.5; vec3 col = mix(vec3(0.17, 0.33, 0.78), vec3(0.4, 0.6, 0.95), 0.5 + 0.3 * sin(lat * 0.16) + w * 0.9);
        float spot = length(vec2(lon - 20.0, lat + 22.0) / vec2(15.0, 7.0)); col = mix(vec3(0.1, 0.19, 0.5), col, smoothstep(0.6, 1.1, spot)); float cirrus = smoothstep(0.64, 0.76, fbm(vec3(p.xz * 3.5, p.y * 26.0) + 9.0));
        return vec4(mix(col, vec3(0.9, 0.95, 1.0), cirrus * 0.55), 0.5);`,
    earth: `vec2 shift = (vec2(fbm(p * 9.0), fbm(p * 9.0 + 31.0)) - 0.49) * vec2(0.018, 0.03); float shore = texture2D(land, vUv + shift).r; float ground = smoothstep(0.47, 0.53, shore);
        float n = fbm(p * 7.0); float d = fbm(p * 26.0); float a = abs(lat) + (n - 0.5) * 16.0;
        float dry = max(max(max(blob(lon, lat, 8.0, 23.0, 26.0, 8.0), blob(lon, lat, 47.0, 23.0, 10.0, 9.0)), max(blob(lon, lat, 62.0, 40.0, 14.0, 6.0), blob(lon, lat, 100.0, 41.0, 16.0, 5.0))),
            max(max(blob(lon, lat, 132.0, -25.0, 14.0, 7.0), blob(lon, lat, -111.0, 32.0, 8.0, 7.0)), max(blob(lon, lat, 20.0, -24.0, 7.0, 6.0), blob(lon, lat, -69.0, -38.0, 4.0, 13.0))));
        float high = max(max(blob(lon, lat, 86.0, 33.0, 13.0, 4.5), blob(lon, lat, -70.0, -18.0, 3.0, 26.0)), max(blob(lon, lat, -113.0, 47.0, 7.0, 13.0), blob(lon, lat, 74.0, 40.0, 6.0, 3.0))) * smoothstep(0.3, 0.6, d + 0.1);
        vec3 col = mix(vec3(0.1, 0.24, 0.08), vec3(0.3, 0.38, 0.16), smoothstep(8.0, 32.0, a)); col = mix(col, vec3(0.15, 0.25, 0.12), smoothstep(42.0, 56.0, a)); col = mix(col, vec3(0.4, 0.38, 0.3), smoothstep(62.0, 70.0, a));
        col = mix(col, mix(vec3(0.68, 0.53, 0.33), vec3(0.84, 0.72, 0.5), n), smoothstep(0.25, 0.7, dry + (n - 0.5) * 0.5)); col *= 0.75 + d * 0.5; col = mix(col, vec3(0.45, 0.38, 0.3), high * 0.7); col = mix(col, vec3(0.93, 0.95, 0.97), smoothstep(0.72, 0.95, high) * 0.8);
        float greenland = blob(lon, lat, -42.0, 73.0, 17.0, 12.0); float ice = max(smoothstep(68.0, 72.0, -lat + (n - 0.5) * 6.0), max(smoothstep(0.35, 0.55, greenland), smoothstep(72.0, 78.0, a))); col = mix(col, vec3(0.94, 0.96, 0.98), ice);
        vec3 sea = mix(vec3(0.05, 0.17, 0.36), vec3(0.12, 0.42, 0.55), smoothstep(0.12, 0.5, shore)) * (0.9 + n * 0.2); sea = mix(sea, vec3(0.88, 0.93, 0.97), max(smoothstep(80.0, 84.0, lat + (n - 0.5) * 8.0), smoothstep(70.0, 74.0, -lat + (n - 0.5) * 6.0)));
        return vec4(mix(sea, col, ground), ground * (0.35 + d * 0.3 + high * 0.35));`,
    clouds: `vec3 q = p * vec3(2.2, 3.4, 2.2); q += 0.9 * (vec3(fbm(q), fbm(q + 11.0), fbm(q + 23.0)) - 0.5) * 2.0; float n = fbm(q * 1.7); float band = 0.05 * cos(lat * 0.105) - 0.05 * exp(-pow((abs(lat) - 23.0) / 9.0, 2.0));
        float c = smoothstep(0.5, 0.74, n + band) * (0.6 + 0.5 * fbm(p * 24.0)); return vec4(vec3(c), c);`,
    fibres: `float n = fbm(vec3(lon * 0.06 + fbm(p * 3.0) * 2.0, lat * 0.5, 1.0)); float m = fbm(vec3(lon * 0.03, lat * 1.4 + n, 4.0)); return vec4(mix(vec3(0.55, 0.16, 0.17), vec3(0.8, 0.36, 0.35), m * 0.7 + n * 0.5), n * 0.6 + m * 0.4);`,
    sand: `float n = fbm(p * 20.0); return vec4(vec3(n), n);`,
};

export function createRealism(THREE, renderer, scene, map, photos = {}) {
    /** Yuklangan surat teksturasi yoki null. color: false — rang emas, o'lchov xaritasi (relyef, g'adir-budirlik). */
    function photo(name, { color = true, repeat = null } = {}) {
        if (!photos[name]) return null;
        const texture = new THREE.Texture(photos[name]);
        Object.assign(texture, { wrapS: THREE.RepeatWrapping, wrapT: repeat ? THREE.RepeatWrapping : THREE.ClampToEdgeWrapping, anisotropy: 8, colorSpace: color ? THREE.SRGBColorSpace : THREE.NoColorSpace, needsUpdate: true });
        if (repeat) texture.repeat.set(...repeat);
        return texture;
    }
    /** Suratga olingan sirt (g'isht, tuproq): rang, relyef va g'adir-budirlik. Suratlar bo'lmasa null. */
    function surfacePhoto(name, repeat = [1, 1], relief = 1, color = 0xffffff) {
        const [map, normalMap, arm] = [photo(name, { repeat }), photo(`${name}-normal`, { repeat, color: false }), photo(`${name}-arm`, { repeat, color: false })];
        if (!map) return null;
        const material = new THREE.MeshStandardMaterial({ color, map, normalMap, roughnessMap: arm, aoMap: arm });
        material.normalScale.setScalar(relief);
        return material;
    }
    const animated = [];
    /* Tasodifiy sonlar hajmi: shovqin formulasi o'rniga bitta tekstura o'qiladi, zaif qurilmada ham tez. */
    const numbers = new Uint8Array(64 ** 3 * 4);
    let seed = 7;
    for (let i = 0; i < numbers.length; i++) { seed = (Math.imul(seed, 1664525) + 1013904223) >>> 0; numbers[i] = seed >>> 24; }
    const grid = new THREE.Data3DTexture(numbers, 64, 64, 64);
    Object.assign(grid, { minFilter: THREE.LinearFilter, magFilter: THREE.LinearFilter, wrapS: THREE.RepeatWrapping, wrapT: THREE.RepeatWrapping, wrapR: THREE.RepeatWrapping, needsUpdate: true });
    const volume = { value: grid };
    let landMask = null;
    const baked = {};

    function land() {
        if (landMask) return landMask;
        const board = document.createElement('canvas');
        [board.width, board.height] = [1024, 512];
        const context = board.getContext('2d');
        context.fillRect(0, 0, 1024, 512);
        context.filter = 'blur(5px)';
        context.fillStyle = '#fff';
        const fill = (shape) => {
            context.beginPath();
            shape.forEach(([lon, lat]) => context.lineTo(((lon + 180) / 360) * 1024, ((90 - lat) / 180) * 512));
            context.fill();
        };
        map.land.forEach(fill);
        context.filter = 'blur(2px)';
        context.fillStyle = '#000';
        map.seas.forEach(fill);
        context.fillStyle = '#fff';
        context.fillRect(-20, ((90 + 72) / 180) * 512, 1064, 80);
        landMask = new THREE.CanvasTexture(board);
        landMask.wrapS = THREE.RepeatWrapping;
        return landMask;
    }

    /** Sirtni bir marta teksturaga chizadi. mode: 0 — rang, 1 — balandlik, 2 — g'adir-budirlik (suv silliq). region — [g'arb, janub, sharq, shimol] gradusda: faqat shu hudud. */
    function bake(name, mode = 0, width = name === 'earth' || name === 'clouds' ? 2048 : 1024, region = null) {
        const key = `${name}:${mode}:${region ?? ''}`;
        if (baked[key]) return baked[key];
        const [west, south, east, north] = region ?? [-180, -90, 180, 90];
        const target = new THREE.WebGLRenderTarget(width, Math.round((width * (north - south)) / (east - west)), { depthBuffer: false, generateMipmaps: true, minFilter: THREE.LinearMipmapLinearFilter, wrapS: THREE.RepeatWrapping, anisotropy: 8, colorSpace: mode ? THREE.NoColorSpace : THREE.SRGBColorSpace });
        const material = new THREE.ShaderMaterial({
            uniforms: { volume, frame: { value: new THREE.Vector4((west + 180) / 360, (south + 90) / 180, (east + 180) / 360, (north + 90) / 180) }, land: { value: name === 'earth' ? land() : null } },
            depthTest: false,
            toneMapped: false,
            vertexShader: 'varying vec2 vUv; uniform vec4 frame; void main() { vUv = mix(frame.xy, frame.zw, uv); gl_Position = vec4(position.xy, 0.0, 1.0); }',
            fragmentShader: `precision highp float; varying vec2 vUv; uniform sampler2D land; ${NOISE}
                float blob(float lon, float lat, float x, float y, float w, float h) { vec2 d = vec2(lon - x, lat - y) / vec2(w, h); return exp(-dot(d, d) * 0.7); }
                vec4 surface(vec3 p, float lat, float lon) { ${SURFACES[name]} }
                void main() {
                    float t = (1.0 - vUv.y) * 3.14159265; float f = vUv.x * 6.2831853;
                    vec4 s = surface(vec3(-cos(f) * sin(t), cos(t), sin(f) * sin(t)), 90.0 - degrees(t), degrees(f) - 180.0);
                    ${mode === 0 ? 'gl_FragColor = vec4(pow(max(s.rgb, 0.0), vec3(2.2)), 1.0);' : mode === 1 ? 'gl_FragColor = vec4(vec3(s.a), 1.0);' : 'gl_FragColor = vec4(vec3(s.a > 0.02 ? 0.95 : 0.42), 1.0);'}
                }`,
        });
        const quad = new THREE.Mesh(new THREE.PlaneGeometry(2, 2), material);
        quad.frustumCulled = false;
        const room = new THREE.Scene();
        room.add(quad);
        renderer.setRenderTarget(target);
        renderer.render(room, new THREE.Camera());
        renderer.setRenderTarget(null);
        quad.geometry.dispose();
        material.dispose();
        return (baked[key] = target.texture);
    }

    /** Studiya: yumshoq akslanish, soyali asosiy chiroq va orqadan yorituvchi chiroq. floor — soya tushadigan pol balandligi. */
    function studio({ light = 2.6, environment = 0.75, floor = null, reach = 7 } = {}) {
        const room = new THREE.Scene();
        const box = new THREE.BoxGeometry(1, 1, 1);
        const panel = (color, power, scale, position) => {
            const mesh = new THREE.Mesh(box, new THREE.MeshBasicMaterial({ color: new THREE.Color(color).multiplyScalar(power), side: THREE.DoubleSide }));
            mesh.scale.set(...scale);
            mesh.position.set(...position);
            room.add(mesh);
        };
        panel(0x3a4468, 1, [30, 20, 30], [0, 0, 0]);
        panel(0xffffff, 16, [10, 0.2, 7], [0, 9.5, 2]);
        panel(0xfff0dc, 9, [0.2, 8, 7], [-13, 3, 3]);
        panel(0xbcd2ff, 8, [0.2, 9, 5], [13, 2, -3]);
        panel(0xffffff, 5, [7, 3, 0.2], [3, 4, 13]);
        panel(0x20263c, 1, [28, 0.2, 28], [0, -9, 0]);
        const generator = new THREE.PMREMGenerator(renderer);
        scene.environment = generator.fromScene(room, 0.03).texture;
        scene.environmentIntensity = environment;
        generator.dispose();
        room.traverse((object) => object.material?.dispose());
        box.dispose();

        renderer.shadowMap.enabled = true;
        const key = new THREE.DirectionalLight(0xfff6ea, light);
        key.position.set(5, 10, 7);
        key.castShadow = true;
        key.shadow.mapSize.set(1024, 1024);
        key.shadow.radius = 4;
        key.shadow.normalBias = 0.03;
        Object.assign(key.shadow.camera, { left: -reach, right: reach, top: reach, bottom: -reach, near: 0.5, far: 40 });
        const rim = new THREE.DirectionalLight(0x9db8ff, light * 0.45);
        rim.position.set(-6, 3, -8);
        scene.add(key, rim);
        if (floor !== null) {
            const ground = new THREE.Mesh(new THREE.PlaneGeometry(60, 60), new THREE.ShadowMaterial({ opacity: 0.42 }));
            ground.rotation.x = -Math.PI / 2;
            ground.position.y = floor;
            ground.receiveShadow = true;
            scene.add(ground);
        }
        return key;
    }

    /** Qattiq jismlar bir-biriga soya tashlaydi; shaffoflari tashlamaydi. */
    function solid(root) {
        root.traverse((object) => {
            if (!object.isMesh || !object.material.isMeshStandardMaterial) return;
            object.castShadow = !object.material.transparent;
            object.receiveShadow = !object.material.transparent;
        });
        return root;
    }

    /** Laklangan, akslanadigan material (molekula modellari, a'zolar). */
    const glossy = (color, options = {}) => new THREE.MeshPhysicalMaterial({ color, roughness: 0.32, clearcoat: 1, clearcoatRoughness: 0.12, ...options });

    /** Yulduzli osmon: turli yorqinlik va rang, Somon yo'li tasmasi. */
    function stars(count = 5000) {
        const [positions, tints] = [new Float32Array(count * 3), new Float32Array(count * 3)];
        const pole = new THREE.Vector3(0.45, 0.8, 0.35).normalize();
        const tint = new THREE.Color();
        for (let i = 0; i < count; i++) {
            const direction = new THREE.Vector3().randomDirection();
            if (i % 2) direction.addScaledVector(pole, -direction.dot(pole) * (0.75 + Math.random() * 0.25)).normalize();
            direction.multiplyScalar(180).toArray(positions, i * 3);
            tint.setHSL(Math.random() < 0.3 ? 0.08 : 0.6, 0.55, 0.75).multiplyScalar(0.12 + Math.random() ** 6 * 1.6).toArray(tints, i * 3);
        }
        const geometry = new THREE.BufferGeometry();
        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        geometry.setAttribute('color', new THREE.BufferAttribute(tints, 3));
        const sky = new THREE.Points(geometry, new THREE.PointsMaterial({ size: 1.7, sizeAttenuation: false, vertexColors: true, depthWrite: false }));
        sky.frustumCulled = false;
        scene.background = new THREE.Color(0x03040b);
        scene.add(sky);
        const galaxy = photo('milky-way');
        if (galaxy) {
            const dome = new THREE.Mesh(new THREE.SphereGeometry(190, 48, 32), new THREE.MeshBasicMaterial({ map: galaxy, side: THREE.BackSide, depthWrite: false, toneMapped: false }));
            dome.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), pole);
            dome.renderOrder = -1;
            dome.raycast = () => {};
            scene.add(dome);
        }
        return sky;
    }

    /** Yumshoq nurlanish doirasi (Quyosh toji, cho'g'). */
    function halo(color, size, opacity = 1) {
        const board = document.createElement('canvas');
        board.width = board.height = 256;
        const context = board.getContext('2d');
        const gradient = context.createRadialGradient(128, 128, 0, 128, 128, 128);
        [[0, 1], [0.2, 0.75], [0.32, 0.3], [0.55, 0.09], [1, 0]].forEach(([stop, alpha]) => gradient.addColorStop(stop, `rgba(255,255,255,${alpha})`));
        context.fillStyle = gradient;
        context.fillRect(0, 0, 256, 256);
        const sprite = new THREE.Sprite(new THREE.SpriteMaterial({ map: new THREE.CanvasTexture(board), color, opacity, blending: THREE.AdditiveBlending, depthWrite: false, transparent: true }));
        sprite.scale.setScalar(size);
        sprite.raycast = () => {};
        return sprite;
    }

    /** Quyosh: qaynayotgan granulalar, dog'lar, chetga qarab qorayish va toj. */
    function sun(radius) {
        const picture = photo('sun');
        const uniforms = { volume, time: { value: 0 }, picture: { value: picture } };
        const ball = new THREE.Mesh(new THREE.SphereGeometry(radius, 64, 48), new THREE.ShaderMaterial({
            uniforms,
            vertexShader: 'varying vec2 vUv; varying vec3 p; varying vec3 n; varying vec3 v; void main() { vUv = uv; p = normalize(position); n = normalize(normalMatrix * normal); vec4 m = modelViewMatrix * vec4(position, 1.0); v = normalize(-m.xyz); gl_Position = projectionMatrix * m; }',
            fragmentShader: `varying vec2 vUv; varying vec3 p; varying vec3 n; varying vec3 v; uniform float time; uniform sampler2D picture; ${NOISE}
                void main() {
                    float grain = fbm(p * 14.0 + vec3(0.0, time * 0.25, time * 0.1)); float flow = fbm(p * 4.0 + grain * 0.8 - time * 0.06);
                    float spots = smoothstep(0.31, 0.24, fbm(p * 3.2 + 5.0)); float edge = clamp(dot(normalize(n), normalize(v)), 0.0, 1.0);
                    vec3 col = mix(vec3(1.0, 0.27, 0.02), vec3(1.0, 0.82, 0.36), smoothstep(0.25, 0.7, flow * 0.6 + grain * 0.45)); col = mix(col, vec3(0.35, 0.07, 0.01), spots * 0.8);
                    ${picture ? 'col = pow(texture2D(picture, vUv + (vec2(flow, grain) - 0.48) * 0.02).rgb, vec3(0.55)) * (0.72 + grain * 0.55);' : ''}
                    gl_FragColor = vec4(pow(col, vec3(1.7)) * (0.55 + 0.9 * pow(edge, 0.5)), 1.0);
                    #include <colorspace_fragment>
                }`,
        }));
        const group = new THREE.Group();
        group.add(ball, halo(0xffa03a, radius * 6.2, 0.85));
        animated.push((dt) => { uniforms.time.value += dt; });
        return group;
    }

    /** Atmosfera: chekkada havo yupqa ko'k hoshiya bo'lib ko'rinadi, faqat yoritilgan tomonda. sunAt — Quyosh turgan nuqta. */
    function atmosphere(radius, color, sunAt = null, strength = 1) {
        const group = new THREE.Group();
        [[1.012, THREE.FrontSide, 'pow(1.0 - abs(d), 3.0) * 0.9'], [1.07, THREE.BackSide, 'pow(clamp(abs(d) * 2.3, 0.0, 1.0), 2.4) * 0.6']].forEach(([scale, side, shape]) => {
            const mesh = new THREE.Mesh(new THREE.SphereGeometry(radius * scale, 64, 48), new THREE.ShaderMaterial({
                uniforms: { color: { value: new THREE.Color(color) }, sunAt: { value: sunAt ?? new THREE.Vector3() }, strength: { value: strength } },
                side, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending,
                vertexShader: 'varying vec3 n; varying vec3 w; varying vec3 c; void main() { n = normalize(mat3(modelMatrix) * normal); w = (modelMatrix * vec4(position, 1.0)).xyz; c = modelMatrix[3].xyz; gl_Position = projectionMatrix * viewMatrix * vec4(w, 1.0); }',
                fragmentShader: `varying vec3 n; varying vec3 w; varying vec3 c; uniform vec3 color; uniform vec3 sunAt; uniform float strength;
                    void main() { float d = dot(normalize(n), normalize(cameraPosition - w)); float lit = ${sunAt ? 'smoothstep(-0.3, 0.35, dot(normalize(n), normalize(sunAt - c)))' : '1.0'};
                    gl_FragColor = vec4(color, ${shape} * lit * strength); #include <colorspace_fragment>
                    }`.replace('#include', '\n#include'),
            }));
            mesh.raycast = () => {};
            group.add(mesh);
        });
        return group;
    }

    /** Sayyora sirti materiali (rang va relyef). */
    function planetMaterial(name, bump = 0) {
        const picture = photo(name);
        if (picture) {
            const gloss = photo(`${name}-gloss`, { color: false });
            return new THREE.MeshStandardMaterial({ map: picture, bumpMap: bump ? picture : null, bumpScale: bump * 0.5, roughnessMap: gloss, roughness: gloss ? 1 : 0.95 });
        }
        const material = new THREE.MeshStandardMaterial({ map: bake(name), roughness: 0.95 });
        if (bump) { material.bumpMap = bake(name, 1); material.bumpScale = bump; }
        if (name === 'earth') { material.roughnessMap = bake(name, 2); material.roughness = 1; }
        return material;
    }

    /** Yer shari: sirt va alohida suzadigan bulutlar. 0° meridian +x tomonda, sharq −z tomonga. */
    function earth(radius, { clouds = true } = {}) {
        const group = new THREE.Group();
        const globe = new THREE.Mesh(new THREE.SphereGeometry(radius, 96, 64), planetMaterial('earth', 2.5));
        group.add(globe);
        if (clouds) {
            const cover = new THREE.Mesh(new THREE.SphereGeometry(radius * 1.008, 96, 64), new THREE.MeshStandardMaterial({ alphaMap: photo('clouds', { color: false }) ?? bake('clouds', 1), transparent: true, depthWrite: false, roughness: 1, opacity: 0.9 }));
            cover.raycast = () => {};
            group.add(cover);
            animated.push((dt) => { cover.rotation.y += dt * 0.012; });
        }
        return group;
    }

    /** Saturn halqalari: C, B, A halqalar, Kassini va Enke oraliqlari; sayyora soyasi halqaga tushadi. */
    function saturnRing(radius) {
        const picture = photo('saturn-ring');
        const mesh = new THREE.Mesh(new THREE.RingGeometry(radius * 1.24, radius * 2.27, 160, 1), new THREE.ShaderMaterial({
            uniforms: { volume, size: { value: radius }, picture: { value: picture } }, side: THREE.DoubleSide, transparent: true, depthWrite: false,
            vertexShader: 'varying float r; varying vec3 w; varying vec3 c; void main() { r = length(position.xy); w = (modelMatrix * vec4(position, 1.0)).xyz; c = modelMatrix[3].xyz; gl_Position = projectionMatrix * viewMatrix * vec4(w, 1.0); }',
            fragmentShader: `varying float r; varying vec3 w; varying vec3 c; uniform float size; uniform sampler2D picture; ${NOISE}
                float band(float x, float a, float b) { return smoothstep(a - 0.006, a + 0.006, x) * (1.0 - smoothstep(b - 0.006, b + 0.006, x)); }
                void main() {
                    float x = r / size; float fine = 0.6 * noise(vec3(x * 70.0, 1.0, 2.0)) + 0.4 * noise(vec3(x * 210.0, 3.0, 4.0)); fine = mix(fine, 0.5, clamp(fwidth(x) * 60.0, 0.0, 1.0));
                    float a = band(x, 1.24, 1.525) * 0.28 + band(x, 1.525, 1.95) * 0.95 + band(x, 2.025, 2.27) * 0.72; a *= 0.65 + fine * 0.45; a *= 1.0 - band(x, 2.21, 2.222) * 0.9;
                    vec3 toSun = normalize(-w); vec3 o = w - c; float along = dot(o, toSun); float shade = along < 0.0 && length(o - toSun * along) < size ? 0.12 : 1.0;
                    vec3 col = pow(mix(vec3(0.5, 0.41, 0.3), vec3(0.88, 0.79, 0.64), fine), vec3(2.2));
                    ${picture ? '/* Suratda C halqa 1.239, A halqa cheti 2.269 radiusda. */ vec4 real = texture2D(picture, vec2((x - 1.174) / 1.163, 0.5)); col = real.rgb * vec3(2.1, 1.9, 1.6); a = real.a;' : ''}
                    gl_FragColor = vec4(col * shade, a);
                    #include <colorspace_fragment>
                }`,
        }));
        mesh.rotation.x = Math.PI / 2;
        return mesh;
    }

    return { NOISE, volume, photo, surfacePhoto, studio, solid, glossy, bake, stars, halo, sun, atmosphere, planetMaterial, earth, saturnRing, animate: (dt) => animated.forEach((step) => step(dt)), onFrame: (step) => animated.push(step) };
}
