/** Yulduz hayoti: massasiga qarab oq mitti, neytron yulduz yoki qora o'ra bilan tugaydi. */
export default ({ THREE, V, scene, view, stars, halo, NOISE, volume, params, labels, readout, info, set, dispose, onFrame }) => {
    stars(4000);
    Object.assign(view, { distance: 11, theta: 0.4, phi: 1.25, min: 3, max: 40 });
    /** Qaynoq yulduz sirti: rang harorat bilan belgilanadi. */
    const star = (radius, cool, hot) => {
        const uniforms = { volume, time: { value: 0 }, cool: { value: new THREE.Color(cool) }, hot: { value: new THREE.Color(hot) } };
        const ball = new THREE.Mesh(new THREE.SphereGeometry(radius, 64, 48), new THREE.ShaderMaterial({
            uniforms,
            vertexShader: 'varying vec3 p; varying vec3 n; varying vec3 v; void main() { p = normalize(position); n = normalize(normalMatrix * normal); vec4 m = modelViewMatrix * vec4(position, 1.0); v = normalize(-m.xyz); gl_Position = projectionMatrix * m; }',
            fragmentShader: `varying vec3 p; varying vec3 n; varying vec3 v; uniform float time; uniform vec3 cool; uniform vec3 hot; ${NOISE}
                void main() { float g = fbm(p * 7.0 + vec3(0.0, time * 0.2, 0.0)); float e = clamp(dot(normalize(n), normalize(v)), 0.0, 1.0); gl_FragColor = vec4(mix(cool, hot, smoothstep(0.3, 0.65, g)) * (0.5 + 0.8 * sqrt(e)), 1.0);
                #include <colorspace_fragment>
                }`,
        }));
        const group = new THREE.Group();
        group.add(ball, halo(cool, radius * 5.5, 0.8));
        group.userData.step = (dt, clock) => { uniforms.time.value = clock; group.scale.setScalar(1 + Math.sin(clock * 1.5) * 0.012); };
        return group;
    };
    const dust = (count, spread, colors, flat = 0.7) => {
        const group = new THREE.Group();
        for (let i = 0; i < count; i++) { const puff = halo(colors[i % colors.length], 2 + Math.random() * 3.5, 0.16); puff.position.randomDirection().multiplyScalar(spread * (0.3 + Math.random() * 0.7)); puff.position.y *= flat; group.add(puff); }
        return group;
    };
    const shell = (colors, inner) => {
        const group = new THREE.Group();
        for (let i = 0; i < 90; i++) { const puff = halo(colors[i % colors.length], 1.5 + Math.random() * 1.4, 0.3); puff.position.randomDirection().multiplyScalar(2.6 + Math.random() * 0.8); group.add(puff); }
        const core = inner();
        group.add(core);
        group.userData.step = (dt, clock) => { core.userData.step?.(dt, clock); group.children.slice(0, 90).forEach((puff) => { puff.position.multiplyScalar(1 + dt * 0.03 * Math.max(0, 5 - puff.position.length())); }); };
        return group;
    };
    const jets = () => {
        const group = star(0.32, 0x9fd0ff, 0xffffff);
        [-1, 1].forEach((side) => { const beam = new THREE.Mesh(new THREE.ConeGeometry(0.55, 5, 32, 1, true).translate(0, -2.5, 0), new THREE.MeshBasicMaterial({ color: 0x8fd0ff, transparent: true, opacity: 0.25, side: THREE.DoubleSide, depthWrite: false, blending: THREE.AdditiveBlending })); beam.rotation.z = side > 0 ? 0.5 : 0.5 + Math.PI; group.add(beam); });
        group.userData.step = (dt) => { group.rotation.y += dt * 5; };
        return group;
    };
    const hole = () => {
        const group = new THREE.Group();
        group.add(new THREE.Mesh(new THREE.SphereGeometry(0.95, 64, 48), new THREE.MeshBasicMaterial({ color: 0x000000 })));
        const uniforms = { volume, time: { value: 0 } };
        const disk = new THREE.Mesh(new THREE.RingGeometry(1.35, 4, 160, 1).rotateX(-Math.PI / 2), new THREE.ShaderMaterial({
            uniforms, side: THREE.DoubleSide, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending,
            vertexShader: 'varying vec3 p; void main() { p = position; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0); }',
            fragmentShader: `varying vec3 p; uniform float time; ${NOISE}
                void main() { float r = length(p.xz); float a = atan(p.z, p.x) + time * 2.2 / pow(r, 1.5); float g = fbm(vec3(cos(a) * r, sin(a) * r, r * 3.0) * 1.6); float heat = 1.0 - (r - 1.35) / 2.65;
                gl_FragColor = vec4(mix(vec3(0.9, 0.2, 0.02), vec3(1.0, 0.9, 0.7), heat * heat) * (0.4 + g * 1.5), smoothstep(0.0, 0.3, heat) * (0.3 + g)); }`,
        }));
        const ring = new THREE.Mesh(new THREE.TorusGeometry(1.08, 0.045, 16, 100), new THREE.MeshBasicMaterial({ color: 0xffd9a0 }));
        group.add(disk, ring);
        group.userData.step = (dt, clock) => { uniforms.time.value = clock; ring.position.set(0, 0, 0); ring.rotation.set(view.phi - Math.PI / 2, view.theta, 0, 'YXZ'); };
        return group;
    };
    const cloud = () => { const group = dust(70, 4.5, [0x7a5cff, 0xff6b9a, 0x5aa9ff]); group.userData.step = (dt) => { group.rotation.y += dt * 0.05; }; return group; };
    const young = () => { const group = dust(46, 3.8, [0xff9f55, 0xc86bff], 0.14); const core = star(0.8, 0xff6a2a, 0xffc070); group.add(core); group.userData.step = (dt, clock) => { group.rotation.y += dt * 0.5; core.userData.step(dt, clock); }; return group; };
    const PATHS = {
        small: [cloud, young, () => star(1.2, 0xffa526, 0xfff0b0), () => star(3.1, 0xd9380f, 0xff9a45), () => shell([0x3fd0c0, 0xff6b9a, 0x7fe3ff], () => star(0.24, 0xcfe4ff, 0xffffff)), () => star(0.32, 0xcfe4ff, 0xffffff)],
        medium: [cloud, young, () => star(1.7, 0x6fa8ff, 0xe6f1ff), () => star(3.7, 0xc92a0a, 0xff8a3a), () => shell([0xfff1b8, 0xff8a3a, 0x8fb6ff], () => star(0.5, 0xffffff, 0xffffff)), jets],
        large: [cloud, young, () => star(2.1, 0x4f86ff, 0xd9e6ff), () => star(3.9, 0xb81f08, 0xff7a30), () => shell([0xffffff, 0xff8a3a, 0x8fb6ff], () => star(0.7, 0xffffff, 0xffffff)), hole],
    };
    let current = null;
    let clock = 0;
    const build = () => {
        if (current) dispose(current);
        const index = params.stage - 1;
        current = PATHS[params.mass][index]();
        scene.add(current);
        const [name, time, heat, note] = labels.stages[params.mass][index];
        readout('stage', name);
        readout('time', time);
        readout('heat', heat);
        info(name, note);
    };
    build();
    onFrame((dt) => { clock += dt; current.userData.step?.(dt, clock); });
    view.target.copy(V());
    return { change: build, action() { set('stage', (params.stage % 6) + 1); build(); } };
};
