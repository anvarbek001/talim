/** Relyef shakllari va gorizontallar: 3D sirt hamda undan hosil bo'ladigan topografik chiziqlar. */
export default ({ THREE, scene, view, studio, box, stone, sprite, params, labels, readout, info, format, optionLabel }) => {
    const [N, SIDE] = [170, 9];
    studio({ light: 2.8, reach: 7 });
    Object.assign(view, { distance: 13, theta: 0.5, phi: 0.95, min: 5, max: 30 });
    const wave = (x, y) => Math.sin(x * 1.7 + Math.sin(y * 1.3) * 1.4) * Math.cos(y * 1.9 + Math.sin(x * 1.1)) * 0.5 + Math.sin(x * 4.1 + y * 2.3) * Math.cos(y * 3.7 - x * 1.9) * 0.22 + Math.sin(x * 8.3 - y * 6.1) * Math.sin(y * 7.9 + x * 5.3) * 0.08;
    const bump = (x, y, a, b, r) => Math.exp(-((x - a) ** 2 + (y - b) ** 2) / r);
    /* Balandlik 0–1 oralig'ida; [eng past, eng baland] — metr. */
    const FORMS = {
        mountain: [[900, 4600], (x, y) => { const ridge = 1 - Math.abs(Math.sin(x * 0.75 + wave(x, y) * 0.5 + y * 0.25)); return Math.max(0, (ridge * 0.55 + wave(x, y) * 0.22 + 0.15) * (0.55 + bump(x, y, 0.4, -0.3, 9) * 0.75)); }],
        hill: [[300, 480], (x, y) => 0.12 + bump(x, y, -1.8, 0.8, 2.4) * 0.6 + bump(x, y, 1.6, -1.2, 2) * 0.8 + bump(x, y, 2, 2.4, 1.6) * 0.45 + wave(x, y) * 0.03],
        plain: [[60, 180], (x, y) => 0.12 + wave(x * 0.5, y * 0.5) * 0.07],
        plateau: [[400, 1100], (x, y) => { const d = Math.hypot(x, y * 1.15) + wave(x, y) * 0.8; return 0.1 + 0.62 / (1 + Math.exp((d - 2.6) * 6)) + wave(x, y) * 0.03; }],
        valley: [[500, 1900], (x, y) => { const d = Math.abs(x - Math.sin(y * 0.8) * 0.9); return Math.min(0.95, 0.05 + d * d * 0.11 + Math.max(0, d - 0.6) * wave(x, y) * 0.22); }],
        canyon: [[700, 2200], (x, y) => { const d = Math.abs(x - Math.sin(y * 0.9) * 1) + wave(x, y) * 0.25; const step = Math.floor(Math.min(4, Math.max(0, d * 2.2))) / 4; return 0.04 + step * 0.7 + wave(x, y) * 0.02; }],
        basin: [[-130, 500], (x, y) => 0.75 - bump(x, y, 0, 0, 5) * 0.7 + wave(x, y) * 0.07],
    };
    const geometry = new THREE.PlaneGeometry(SIDE, SIDE, N, N).rotateX(-Math.PI / 2);
    geometry.setAttribute('color', new THREE.BufferAttribute(new Float32Array(geometry.attributes.position.count * 3), 3));
    const material = new THREE.MeshStandardMaterial({ vertexColors: true, roughness: 0.95 });
    const [step, showLines] = [{ value: 0.1 }, { value: 1 }];
    material.onBeforeCompile = (shader) => {
        Object.assign(shader.uniforms, { gap: step, showLines });
        shader.vertexShader = shader.vertexShader.replace('#include <common>', '#include <common>\nvarying float high;').replace('#include <begin_vertex>', '#include <begin_vertex>\nhigh = position.y;');
        shader.fragmentShader = shader.fragmentShader.replace('#include <common>', '#include <common>\nvarying float high; uniform float gap; uniform float showLines;').replace('#include <color_fragment>', '#include <color_fragment>\nfloat level = high / gap; float near = abs(fract(level - 0.5) - 0.5) / max(fwidth(level), 0.0001); diffuseColor.rgb = mix(diffuseColor.rgb, vec3(0.28, 0.1, 0.02), (1.0 - clamp(near - 0.4, 0.0, 1.0)) * showLines);');
    };
    const land = new THREE.Mesh(geometry, material);
    land.castShadow = land.receiveShadow = true;
    land.position.y = -1;
    scene.add(land, box(SIDE + 0.3, 0.5, SIDE + 0.3, stone(0x7a5f42), [0, -1.32, 0]));
    const peak = sprite('▲', { size: 0.5, color: '#FFD15C' });
    scene.add(peak);
    const goal = new Float32Array(geometry.attributes.position.count);
    let moving = true;
    const RAMP = [[0, 0x4f8f4a], [0.25, 0x9fbf5f], [0.45, 0xe0c878], [0.65, 0xb98a52], [0.82, 0x8a6a55], [1, 0xf6f8fb]].map(([k, color]) => [k, new THREE.Color(color)]);
    const paint = new THREE.Color();
    const tint = (k) => { const i = Math.max(1, RAMP.findIndex(([at]) => at >= k)); const [[a, from], [b, to]] = [RAMP[i - 1], RAMP[i]]; return paint.lerpColors(from, to, Math.min(1, Math.max(0, (k - a) / (b - a)))); };
    const refresh = () => {
        const [[low, high], shape] = FORMS[params.form];
        const spots = geometry.attributes.position;
        let [top, bottom] = [0, 9];
        for (let i = 0; i < goal.length; i++) { goal[i] = shape(spots.getX(i), spots.getZ(i)); if (goal[i] > top) { top = goal[i]; peak.position.set(spots.getX(i), goal[i] * 3 - 0.7, spots.getZ(i)); } bottom = Math.min(bottom, goal[i]); }
        const range = high - low;
        const snowy = Math.min(1, high / 4600);
        for (let i = 0; i < goal.length; i++) { const k = (goal[i] - bottom) / (top - bottom); const metres = (low + k * range) / 4600; const color = tint(Math.min(1, k * 0.35 + metres * 0.65 * snowy + metres * 0.2)); geometry.attributes.color.setXYZ(i, color.r, color.g, color.b); goal[i] *= 3; }
        geometry.attributes.color.needsUpdate = true;
        step.value = ((top - bottom) * 3) / params.lines;
        showLines.value = params.contours ? 1 : 0;
        moving = true;
        readout('height', `${format(low, 0)}…${format(high, 0)} m`);
        readout('relative', `${format(range, 0)} m`);
        readout('step', `${format(range / params.lines, 0)} m`);
        info(optionLabel('form'), labels.notes[params.form]);
    };
    refresh();
    return {
        change: refresh,
        step(dt) {
            if (!moving) return;
            const spots = geometry.attributes.position;
            const k = 1 - Math.exp(-dt * 4);
            moving = false;
            for (let i = 0; i < goal.length; i++) { const y = spots.getY(i); if (Math.abs(goal[i] - y) > 0.003) { moving = true; spots.setY(i, y + (goal[i] - y) * k); } }
            spots.needsUpdate = true;
            geometry.computeVertexNormals();
        },
    };
};
