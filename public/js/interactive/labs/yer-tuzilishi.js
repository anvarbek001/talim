/** Yerning ichki tuzilishi: choragi kesib olingan 3D Yer, oqayotgan mantiya va cho'g'langan yadro. */
export default function earthInside({ THREE, scene, view, planetMaterial, atmosphere, stars, halo, photo, onFrame, NOISE, volume, params, labels, readout, format, info, sprite }) {
    const RADIUS = 3;
    /** Qobiqlar chegarasi, km. Yer po'sti haqiqiy masshtabda juda yupqa, shuning uchun qalinroq ko'rsatiladi. */
    const LAYERS = [[0, 35], [35, 2890], [2890, 5150], [5150, 6371]];
    const CURVE = [[0, 15], [35, 700], [100, 1300], [670, 1600], [2890, 3700], [5150, 5400], [6371, 5700]];
    const PRESSURE = [[0, 0], [35, 1], [670, 24], [2890, 136], [5150, 329], [6371, 364]];
    const CRUST = 0.045;
    const at = () => LAYERS.findIndex(([, end]) => params.depth <= end);
    const value = (table, depth) => {
        const i = Math.max(1, table.findIndex(([x]) => x >= depth));
        const [[a, b], [c, e]] = [table[i - 1], table[i]];
        return b + ((e - b) * (depth - a)) / (c - a);
    };
    const inner = 1 - 5150 / 6371;
    Object.assign(view, { distance: 10.5, theta: 0.78, phi: 1.22, min: 4.5, max: 20 });
    stars();
    scene.add(new THREE.AmbientLight(0xffffff, 0.5));
    const lamp = new THREE.DirectionalLight(0xfff4e4, 3);
    lamp.position.set(6, 6, 9);
    scene.add(lamp);
    const glow = new THREE.PointLight(0xffa040, 14, 9, 1.6);
    glow.position.set(1.2, 0.7, 1.2);
    scene.add(glow);

    /* Kesik +x va +z orasida: u = 0 da x = −cos, demak kesik u = 0.25…0.5 oralig'i. */
    const [from, length] = [Math.PI / 2, Math.PI / 2];
    const open = new THREE.SphereGeometry(RADIUS, 128, 80, from + length - Math.PI * 2, Math.PI * 1.5);
    const uv = open.attributes.uv;
    for (let i = 0; i < uv.count; i++) uv.setX(i, uv.getX(i) * 0.75 + (from + length - Math.PI * 2) / (Math.PI * 2));
    scene.add(new THREE.Mesh(open, planetMaterial('earth', 2.5)), atmosphere(RADIUS, 0x5fa8ff, null, 0.7));
    /* Bulutlar kesikka kirib ketmasligi uchun shar emas, surat siljiydi. */
    const sky = photo('clouds', { color: false });
    if (sky) {
        const cover = new THREE.Mesh(open, new THREE.MeshStandardMaterial({ alphaMap: sky, transparent: true, depthWrite: false, roughness: 1, opacity: 0.85 }));
        cover.scale.setScalar(1.006);
        scene.add(cover);
        onFrame((dt) => { sky.offset.x -= dt * 0.0012; });
    }

    const uniforms = { volume, time: { value: 0 }, chosenLayer: { value: 0 } };
    const face = new THREE.ShaderMaterial({
        uniforms, side: THREE.DoubleSide,
        vertexShader: 'varying vec3 p; void main() { p = position; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0); }',
        fragmentShader: `varying vec3 p; uniform float time; uniform float chosenLayer; ${NOISE}
            void main() {
                float r = length(p) / ${RADIUS.toFixed(1)}; float a = atan(p.y, p.x); float edge = (noise(vec3(a * 22.0, 1.0, 1.0)) - 0.5) * 0.012;
                float outer = ${(1 - 2890 / 6371).toFixed(4)}; float core = ${inner.toFixed(4)}; float crust = ${(1 - CRUST).toFixed(3)} + edge;
                vec3 col; float layer;
                if (r > crust) { layer = 0.0; float strata = noise(vec3(r * 260.0, a * 6.0, 2.0)); col = mix(vec3(0.17, 0.1, 0.06), vec3(0.42, 0.29, 0.18), strata); }
                else if (r > outer) {
                    layer = 1.0; float t = (r - outer) / (crust - outer);
                    /* Konveksiya: issiq modda ko'tariladi, sovigani cho'kadi. */
                    float cell = sin(a * 8.0); vec3 q = vec3(cos(a) * r, sin(a) * r, 0.0) * 5.0; q.xy += vec2(cos(a), sin(a)) * -sign(cell) * time * 0.12;
                    float n = fbm(q + fbm(q * 1.4 + time * 0.03) * 1.6); float plume = smoothstep(0.35, 1.0, cell) * (1.0 - t * 0.65);
                    col = mix(vec3(0.95, 0.27, 0.03), vec3(0.3, 0.05, 0.02), t * 0.85 + (n - 0.5) * 0.9 - plume * 0.45); col += vec3(1.0, 0.45, 0.08) * smoothstep(0.56, 0.72, n) * (1.0 - t) * 0.6;
                    col = mix(col, vec3(0.5, 0.16, 0.05), smoothstep(0.012, 0.0, abs(r - 0.895)) * 0.5);
                } else if (r > core) {
                    layer = 2.0; float t = (r - core) / (outer - core); vec3 q = vec3(p.xy * 2.2, time * 0.16); float n = fbm(q + 2.2 * vec3(fbm(q + 3.0), fbm(q + 9.0), 0.0));
                    col = mix(vec3(1.0, 0.72, 0.2), vec3(1.0, 0.35, 0.03), clamp(t * 0.6 + (n - 0.45) * 1.6, 0.0, 1.0)); col += vec3(0.5, 0.35, 0.1) * smoothstep(0.55, 0.7, n);
                } else { layer = 3.0; col = vec3(1.0, 0.9, 0.62); }
                float chosen = 1.0 - step(0.5, abs(layer - chosenLayer)); col = pow(max(col, 0.0), vec3(2.2)) * mix(0.6, 1.25, chosen);
                gl_FragColor = vec4(col, 1.0);
                #include <colorspace_fragment>
            }`,
    });
    /* Ikkita yarim doira: biri xy tekisligida (+x tomonda), ikkinchisi yz tekisligida (+z tomonda). */
    const half = new THREE.CircleGeometry(RADIUS * 0.999, 96, -Math.PI / 2, Math.PI);
    const first = new THREE.Mesh(half, face);
    const second = new THREE.Mesh(half, face);
    second.rotation.y = -Math.PI / 2;
    scene.add(first, second);

    const core = new THREE.Mesh(new THREE.SphereGeometry(RADIUS * inner, 64, 48), new THREE.ShaderMaterial({
        uniforms,
        vertexShader: 'varying vec3 p; varying vec3 n; varying vec3 v; void main() { p = normalize(position); n = normalize(normalMatrix * normal); vec4 m = modelViewMatrix * vec4(position, 1.0); v = normalize(-m.xyz); gl_Position = projectionMatrix * m; }',
        fragmentShader: `varying vec3 p; varying vec3 n; varying vec3 v; uniform float time; uniform float chosenLayer; ${NOISE}
            void main() { float edge = clamp(dot(normalize(n), normalize(v)), 0.0, 1.0); float g = fbm(p * 6.0 + time * 0.02); vec3 col = mix(vec3(1.0, 0.6, 0.16), vec3(1.0, 0.95, 0.76), edge * 0.8 + (g - 0.5) * 0.7);
                gl_FragColor = vec4(pow(col, vec3(2.2)) * mix(0.8, 1.2, step(2.5, chosenLayer)), 1.0);
                #include <colorspace_fragment>
            }`,
    }));
    const shine = halo(0xff9a30, RADIUS * 0.75, 0.22);
    scene.add(core, shine);
    onFrame((dt) => { uniforms.time.value += dt; });

    /* Chuqurlik o'lchagichi: burg'i va belgi birinchi kesim yuzasida. */
    const slope = 0.62;
    const direction = new THREE.Vector3(Math.cos(slope), Math.sin(slope), 0);
    const drill = new THREE.Mesh(new THREE.CylinderGeometry(0.022, 0.022, 1, 12), new THREE.MeshBasicMaterial({ color: 0xffffff }));
    drill.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), direction);
    const pin = new THREE.Mesh(new THREE.SphereGeometry(0.075, 24, 18), new THREE.MeshBasicMaterial({ color: 0xffffff }));
    scene.add(drill, pin);
    let tag = null;
    [[0, 1.06], [1, 0.76], [2, 0.4], [3, 0.1]].forEach(([i, r]) => {
        const label = sprite(labels.layers[i][0], { size: 0.27 });
        label.position.set(0.03, -Math.sin(0.5) * r * RADIUS, Math.cos(0.5) * r * RADIUS);
        if (i === 3) label.position.set(0.5, -0.1, 0.5);
        scene.add(label);
    });

    function describe() {
        const layer = labels.layers[at()];
        readout('layer', layer[0]);
        readout('temperature', `≈ ${format(value(CURVE, params.depth), 0)} °C`);
        readout('pressure', `≈ ${format(value(PRESSURE, params.depth), 0)} GPa`);
        readout('state', layer[2]);
        readout('thickness', layer[3]);
        info(layer[0], layer[1]);
        uniforms.chosenLayer.value = at();
        /* Yer po'sti qalinroq chizilgani uchun chuqurlik ham shunga moslanadi. */
        const r = RADIUS * (params.depth <= 35 ? 1 - (params.depth / 35) * CRUST : 1 - CRUST - ((params.depth - 35) / (6371 - 35)) * (1 - CRUST));
        const top = RADIUS * 1.12;
        const lift = new THREE.Vector3(0, 0, 0.05);
        pin.position.copy(direction).multiplyScalar(r).add(lift);
        /* Ichki yadro shar bo'lib turtib chiqadi: belgi uning sirtida ko'rinsin. */
        if (r < RADIUS * inner) pin.position.z = Math.sqrt((RADIUS * inner) ** 2 - r * r) + 0.03;
        drill.scale.y = Math.max(0.01, top - r);
        drill.position.copy(direction).multiplyScalar((top + r) / 2).add(lift);
        if (tag) { tag.material.map.dispose(); tag.material.dispose(); tag.removeFromParent(); }
        tag = sprite(`${format(params.depth, 0)} km`, { size: 0.34, color: '#FFFFFF' });
        tag.position.copy(direction).multiplyScalar(top + 0.35).add(lift);
        scene.add(tag);
    }
    describe();

    return { change: describe };
}
