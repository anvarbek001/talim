/**
 * Interaktiv laboratoriyalar dvigateli: boshqaruv elementlari, ko'rsatkichlar, 2D/3D sahna va vaqt.
 *
 * Har bir modul default funksiya eksport qiladi: (lab) => ({ step?, draw?, change?, action?, drag?, pick? }).
 *  - step(dt) — vaqt o'tishi (to'xtatilganda chaqirilmaydi); draw(ctx, w, h) — faqat 2D;
 *  - change(id) — boshqaruv o'zgardi; action(id) — tugma bosildi;
 *  - drag(x, y, w, h) — 2D maydonda surish; pick(id) — 3D qism bosildi (mesh.userData.pick).
 */
const config = JSON.parse(document.getElementById('labData').textContent);
const $ = (id) => document.getElementById(id);
const stage = $('labStage');
const canvas = $('labCanvas');
const params = {};
const setters = {};
const readoutCells = {};
let instance = null;
let playing = !matchMedia('(prefers-reduced-motion: reduce)').matches;

const COLORS = { text: '#E8ECFF', muted: '#8E99C7', grid: 'rgba(142, 153, 199, .18)', axis: 'rgba(200, 210, 255, .55)', blue: '#5AA9FF', cyan: '#7FE3FF', red: '#FF6B6B', yellow: '#FFD15C', green: '#5FD38D', purple: '#B79CFF', orange: '#FF9F55' };

/** Materiklarning soddalashtirilgan chegaralari: [uzunlik, kenglik]. */
const LAND = [
    [[-168, 66], [-140, 70], [-95, 72], [-80, 63], [-64, 60], [-56, 52], [-70, 43], [-81, 31], [-81, 25], [-90, 30], [-97, 26], [-97, 20], [-88, 21], [-83, 10], [-78, 8], [-92, 15], [-105, 20], [-115, 31], [-124, 40], [-125, 49], [-135, 58], [-152, 59], [-165, 55]],
    [[-70, 78], [-30, 83], [-20, 72], [-42, 60], [-53, 67]],
    [[-78, 8], [-60, 10], [-50, 0], [-35, -6], [-39, -18], [-48, -27], [-58, -38], [-66, -47], [-69, -55], [-74, -50], [-71, -30], [-70, -18], [-81, -5]],
    [[-6, 35], [10, 37], [32, 31], [43, 12], [51, 11], [40, -5], [40, -16], [33, -27], [26, -34], [18, -34], [12, -17], [9, 2], [-8, 5], [-17, 14], [-16, 24]],
    [[-9, 43], [-9, 37], [0, 38], [4, 43], [14, 40], [18, 40], [22, 37], [27, 41], [36, 36], [34, 30], [43, 13], [58, 20], [50, 29], [60, 25], [67, 24], [73, 18], [77, 8], [80, 15], [88, 22], [95, 16], [98, 8], [103, 2], [105, 10], [109, 20], [121, 30], [122, 39], [128, 35], [130, 43], [141, 53], [156, 51], [163, 60], [180, 65], [180, 70], [140, 73], [105, 77], [70, 72], [45, 68], [28, 71], [12, 65], [5, 61], [10, 57], [4, 52], [-2, 48]],
    [[-5, 50], [1, 52], [-3, 58], [-6, 56]], [[131, 32], [140, 36], [142, 44], [136, 37]], [[44, -25], [50, -15], [47, -25]],
    [[114, -22], [130, -12], [137, -12], [142, -11], [153, -27], [149, -38], [138, -34], [129, -32], [115, -34]],
    [[109, 2], [117, 6], [118, -3], [110, -3]], [[95, 5], [105, -5], [102, -4]], [[131, -1], [147, -6], [150, -10], [138, -8]], [[173, -35], [178, -38], [168, -46]],
];

/* ----- O'lchov birliklari: ruscha sahifada "2 m/s" o'rniga "2 м/с" yoziladi ----- */
const UNITS = {
    'kg/m³': 'кг/м³', 'km/s': 'км/с', 'm/s²': 'м/с²', 'm/s': 'м/с', 'kPa/K': 'кПа/К', 'ml/K': 'мл/К', 'cm²': 'см²', 'cm³': 'см³', kPa: 'кПа', Pa: 'Па', mWb: 'мВб', Hz: 'Гц',
    km: 'км', cm: 'см', mm: 'мм', ml: 'мл', kg: 'кг', m: 'м', s: 'с', g: 'г', l: 'л', N: 'Н', J: 'Дж', W: 'Вт', V: 'В', A: 'А', Ω: 'Ом', T: 'Тл', C: 'Кл', K: 'К', M: 'М',
};
const unitPattern = new RegExp(`([\\d⁰¹²³⁴-⁹]) (${Object.keys(UNITS).join('|')})(?![A-Za-z²³/])`, 'g');
const localize = document.documentElement.lang === 'ru'
    ? (value) => String(value).replace(unitPattern, (_, digit, unit) => `${digit} ${UNITS[unit]}`)
    : (value) => value;

/* ----- 2D chizish yordamchilari ----- */
const draw2d = {
    text(ctx, value, x, y, { color = COLORS.text, size = 13, align = 'center', weight = 600, baseline = 'middle' } = {}) {
        ctx.font = `${weight} ${size}px Inter, system-ui, sans-serif`;
        ctx.textAlign = align;
        ctx.textBaseline = baseline;
        ctx.fillStyle = color;
        ctx.fillText(localize(value), x, y);
    },
    line(ctx, points, color, width = 2, dash = []) {
        ctx.beginPath();
        points.forEach(([x, y], i) => (i ? ctx.lineTo(x, y) : ctx.moveTo(x, y)));
        ctx.strokeStyle = color;
        ctx.lineWidth = width;
        ctx.lineJoin = 'round';
        ctx.lineCap = 'round';
        ctx.setLineDash(dash);
        ctx.stroke();
        ctx.setLineDash([]);
    },
    circle(ctx, x, y, radius, fill, stroke = null, width = 1) {
        ctx.beginPath();
        ctx.arc(x, y, Math.max(radius, 0), 0, Math.PI * 2);
        if (fill) { ctx.fillStyle = fill; ctx.fill(); }
        if (stroke) { ctx.strokeStyle = stroke; ctx.lineWidth = width; ctx.stroke(); }
    },
    arrow(ctx, x1, y1, x2, y2, color, width = 2.5) {
        const length = Math.hypot(x2 - x1, y2 - y1);
        if (length < 3) return;
        const angle = Math.atan2(y2 - y1, x2 - x1);
        const head = Math.min(11, length * 0.6);
        draw2d.line(ctx, [[x1, y1], [x2 - Math.cos(angle) * head * 0.7, y2 - Math.sin(angle) * head * 0.7]], color, width);
        ctx.beginPath();
        ctx.moveTo(x2, y2);
        ctx.lineTo(x2 - head * Math.cos(angle - 0.45), y2 - head * Math.sin(angle - 0.45));
        ctx.lineTo(x2 - head * Math.cos(angle + 0.45), y2 - head * Math.sin(angle + 0.45));
        ctx.closePath();
        ctx.fillStyle = color;
        ctx.fill();
    },
};

/** Sonni ortiqcha nollarsiz, haqiqiy minus belgisi bilan yozadi. */
const format = (value, digits = 2) => {
    const text = Number(value.toFixed(digits)).toString();
    return (text === '-0' ? '0' : text).replace('-', '−');
};

/* ----- Boshqaruv elementlari ----- */
const isVisible = (condition) => !condition || Object.entries(condition).every(([id, values]) => values.includes(params[id]));
const visibility = [];

function refreshVisibility() {
    visibility.forEach(({ node, condition }) => { node.hidden = !isVisible(condition); });
    config.controls.filter((control) => control.type === 'choice').forEach((control) => {
        const current = control.options.find((option) => option.value === params[control.id]);
        if (!isVisible(current.showIf)) setters[control.id](control.options.find((option) => isVisible(option.showIf)).value);
    });
}

function changed(id) {
    refreshVisibility();
    instance?.change?.(id);
}

function element(tag, properties = {}, ...children) {
    const node = Object.assign(document.createElement(tag), properties);
    node.append(...children);
    return node;
}

const builders = {
    range(control) {
        const output = element('output');
        const input = element('input', { type: 'range', id: `lab-${control.id}`, min: control.min, max: control.max, step: control.step });
        setters[control.id] = (value) => {
            params[control.id] = Math.min(control.max, Math.max(control.min, Number(value)));
            input.value = params[control.id];
            output.textContent = localize(`${format(params[control.id])}${control.unit && control.unit !== '°' && control.unit !== '%' ? ' ' : ''}${control.unit}`);
        };
        input.addEventListener('input', () => { setters[control.id](input.value); changed(control.id); });
        const label = element('label', { htmlFor: input.id }, element('span', { textContent: control.label }), output);
        return element('div', {}, label, input);
    },
    choice(control) {
        const buttons = control.options.map((option) => {
            const button = element('button', { type: 'button', textContent: option.label });
            button.addEventListener('click', () => { setters[control.id](option.value); changed(control.id); });
            if (option.showIf) visibility.push({ node: button, condition: option.showIf });
            return button;
        });
        setters[control.id] = (value) => {
            params[control.id] = value;
            buttons.forEach((button, i) => button.setAttribute('aria-pressed', String(control.options[i].value === value)));
        };
        const group = element('div', { className: 'lab-options' }, ...buttons);
        group.setAttribute('role', 'group');
        group.setAttribute('aria-label', control.label);
        return element('div', {}, element('span', { className: 'lab-name', textContent: control.label }), group);
    },
    toggle(control) {
        const input = element('input', { type: 'checkbox' });
        setters[control.id] = (value) => { params[control.id] = value; input.checked = value; };
        input.addEventListener('change', () => { params[control.id] = input.checked; changed(control.id); });
        return element('div', {}, element('label', { className: 'lab-toggle' }, input, element('span', { textContent: control.label })));
    },
    button(control) {
        const button = element('button', { type: 'button', className: 'btn-primary', textContent: control.label });
        button.addEventListener('click', () => { setPlaying(true); instance?.action?.(control.id); });
        return element('div', {}, button);
    },
};

config.controls.forEach((control) => {
    const node = builders[control.type](control);
    node.classList.add('lab-control');
    if (control.showIf) visibility.push({ node, condition: control.showIf });
    $('labControls').append(node);
    setters[control.id]?.(control.value);
});
Object.entries(config.readouts).forEach(([id, label]) => {
    readoutCells[id] = element('dd', { textContent: '—' });
    $('labReadouts').append(element('div', {}, element('dt', { textContent: label }), readoutCells[id]));
});
refreshVisibility();

/* ----- Sahna tugmalari ----- */
function setPlaying(value) {
    playing = value;
    $('labPlay').firstElementChild.className = playing ? 'bi bi-pause-fill' : 'bi bi-play-fill';
}
setPlaying(playing);
$('labPlay').addEventListener('click', () => setPlaying(!playing));
$('labFull').hidden = !document.fullscreenEnabled;
$('labFull').addEventListener('click', () => (document.fullscreenElement ? document.exitFullscreen() : stage.requestFullscreen()));

function fail(message, error) {
    console.error(error);
    $('labMessage').textContent = message;
    $('labMessage').hidden = false;
}

const lab = {
    params,
    labels: config.labels,
    colors: COLORS,
    format,
    ...draw2d,
    /** Boshqaruv qiymatini koddan o'zgartiradi (masalan, sahnada surilganda). */
    set(id, value) { setters[id](value); refreshVisibility(); },
    readout(id, value) {
        const shown = localize(value);
        if (readoutCells[id].textContent !== shown) readoutCells[id].textContent = shown;
    },
    info(title, text) {
        $('labInfo').hidden = !title;
        if (title) $('labInfo').replaceChildren(element('strong', { textContent: title }), text);
    },
    optionLabel: (id, value = params[id]) => config.controls.find((control) => control.id === id).options.find((option) => option.value === value).label,
};

function loop(render) {
    let last = performance.now();
    const tick = (now) => {
        const delta = Math.min((now - last) / 1000, 0.05);
        last = now;
        const width = stage.clientWidth;
        const height = stage.clientHeight;
        if (playing) instance.step?.(delta);
        if (width && height) render(width, height);
        requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
}

function start2d(create) {
    const ctx = canvas.getContext('2d');
    instance = create(lab);
    if (instance.drag) {
        let active = false;
        const move = (event) => {
            const box = canvas.getBoundingClientRect();
            instance.drag(event.clientX - box.left, event.clientY - box.top, box.width, box.height);
        };
        canvas.style.cursor = 'grab';
        canvas.style.touchAction = instance.freeDrag ? 'none' : 'pan-y';
        canvas.addEventListener('pointerdown', (event) => { active = true; canvas.setPointerCapture(event.pointerId); move(event); });
        canvas.addEventListener('pointermove', (event) => { if (active || instance.hover) move(event); });
        ['pointerup', 'pointercancel'].forEach((name) => canvas.addEventListener(name, () => { active = false; instance.drop?.(); }));
    }
    loop((width, height) => {
        const ratio = Math.min(devicePixelRatio || 1, 2);
        const pixelWidth = Math.round(width * ratio);
        const pixelHeight = Math.round(height * ratio);
        if (canvas.width !== pixelWidth || canvas.height !== pixelHeight) {
            canvas.width = pixelWidth;
            canvas.height = pixelHeight;
        }
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        ctx.clearRect(0, 0, width, height);
        instance.draw(ctx, width, height);
    });
}

async function start3d(create) {
    const THREE = await import(config.three);
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    } catch (error) {
        fail(config.noWebgl, error);
        return;
    }
    renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 2));
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, 1, 0.05, 400);
    /** Kamera nuqta atrofida aylanadi: theta — gorizontal, phi — vertikal burchak; ekran `fit` nisbatidan tor bo'lsa, kamera uzoqlashadi. */
    const view = { target: new THREE.Vector3(), distance: 12, theta: 0.5, phi: 1.15, min: 2, max: 80, fit: 1.15 };

    lab.sprite = (text, { color = COLORS.text, size = 0.5 } = {}) => {
        const board = document.createElement('canvas');
        const context = board.getContext('2d');
        const font = '600 44px Inter, system-ui, sans-serif';
        context.font = font;
        board.width = Math.ceil(context.measureText(text).width) + 20;
        board.height = 60;
        context.font = font;
        context.textBaseline = 'middle';
        context.lineWidth = 8;
        context.strokeStyle = 'rgba(16, 20, 42, .85)';
        context.strokeText(text, 10, 32);
        context.fillStyle = color;
        context.fillText(text, 10, 32);
        const texture = new THREE.CanvasTexture(board);
        texture.colorSpace = THREE.SRGBColorSpace;
        const sprite = new THREE.Sprite(new THREE.SpriteMaterial({ map: texture, depthTest: false, transparent: true }));
        sprite.scale.set((size * board.width) / board.height, size, 1);
        sprite.renderOrder = 10;
        return sprite;
    };
    /** Yer sharining sxematik xaritasi: 0° meridian +x tomonda, sharq −z tomonga. */
    lab.earthTexture = () => {
        const board = document.createElement('canvas');
        board.width = 1024;
        board.height = 512;
        const context = board.getContext('2d');
        const at = (lon, lat) => [((lon + 180) / 360) * 1024, ((90 - lat) / 180) * 512];
        context.fillStyle = '#2A6FC9';
        context.fillRect(0, 0, 1024, 512);
        context.fillStyle = '#4FA35A';
        LAND.forEach((shape) => {
            context.beginPath();
            shape.forEach(([lon, lat]) => context.lineTo(...at(lon, lat)));
            context.fill();
        });
        context.fillStyle = '#F0F5FF';
        context.fillRect(0, at(0, -71)[1], 1024, 120);
        context.fillRect(0, 0, 1024, at(0, 82)[1]);
        context.fillStyle = 'rgba(255, 255, 255, .55)';
        context.fillRect(0, 254, 1024, 3);
        const texture = new THREE.CanvasTexture(board);
        texture.colorSpace = THREE.SRGBColorSpace;
        return texture;
    };
    lab.dispose = (root) => {
        root.traverse((object) => {
            object.geometry?.dispose();
            [object.material].flat().filter(Boolean).forEach((material) => { material.map?.dispose(); material.dispose(); });
        });
        root.removeFromParent();
    };
    instance = create({ ...lab, THREE, scene, camera, view });

    const zoom = (factor) => { view.distance = Math.min(view.max, Math.max(view.min, view.distance * factor)); };
    [['labZoomIn', 0.8], ['labZoomOut', 1.25]].forEach(([id, factor]) => {
        $(id).hidden = false;
        $(id).addEventListener('click', () => zoom(factor));
    });

    const raycaster = new THREE.Raycaster();
    let pointer = null;
    canvas.style.cursor = 'grab';
    canvas.addEventListener('pointerdown', (event) => {
        pointer = { x: event.clientX, y: event.clientY, moved: 0 };
        canvas.setPointerCapture(event.pointerId);
    });
    canvas.addEventListener('pointermove', (event) => {
        if (!pointer) return;
        const dx = event.clientX - pointer.x;
        const dy = event.clientY - pointer.y;
        view.theta -= dx * 0.008;
        view.phi = Math.min(2.9, Math.max(0.15, view.phi - dy * 0.008));
        pointer = { x: event.clientX, y: event.clientY, moved: pointer.moved + Math.abs(dx) + Math.abs(dy) };
    });
    canvas.addEventListener('pointercancel', () => { pointer = null; });
    canvas.addEventListener('pointerup', (event) => {
        const clicked = pointer && pointer.moved < 6;
        pointer = null;
        if (!clicked || !instance.pick) return;
        const box = canvas.getBoundingClientRect();
        raycaster.setFromCamera(new THREE.Vector2(((event.clientX - box.left) / box.width) * 2 - 1, 1 - ((event.clientY - box.top) / box.height) * 2), camera);
        const hit = raycaster.intersectObjects(scene.children, true).find(({ object }) => object.visible && object.userData.pick);
        if (hit) instance.pick(hit.object.userData.pick);
    });

    let size = '';
    loop((width, height) => {
        if (size !== `${width}x${height}`) {
            size = `${width}x${height}`;
            renderer.setSize(width, height, false);
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
        }
        const distance = view.distance * Math.max(1, view.fit / camera.aspect);
        camera.position.setFromSphericalCoords(distance, view.phi, view.theta).add(view.target);
        camera.lookAt(view.target);
        renderer.render(scene, camera);
    });
}

try {
    const { default: create } = await import(config.module);
    await (config.is3d ? start3d(create) : start2d(create));
} catch (error) {
    fail(config.failed, error);
}
