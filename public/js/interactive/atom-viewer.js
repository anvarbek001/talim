/**
 * Atom modeli: 3D (Three.js) va yengil 2D ko'rinish. WebGL ishlamasa yoki
 * Three.js yuklanmasa, avtomatik 2D ga o'tadi.
 */
const MODE_KEY = 'atomViewMode';
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

function savedMode() {
    try { return localStorage.getItem(MODE_KEY) === '2d' ? '2d' : '3d'; } catch { return '3d'; }
}

export function createAtomViewer(container, { threeUrl, onMode }) {
    let mode = savedMode();
    let element = null;
    let color = '#fff';
    let frame = null;
    let last = 0;
    let request = 0;
    const renderers = {};

    async function rendererFor(name) {
        if (!renderers[name]) {
            renderers[name] = name === '3d' ? create3d(await import(threeUrl)) : create2d();
        }
        return renderers[name];
    }

    async function render() {
        const id = ++request;
        cancelAnimationFrame(frame);
        let renderer;
        try {
            renderer = await rendererFor(mode);
        } catch (error) {
            console.warn('3D ochilmadi, 2D ko\'rsatiladi:', error);
            mode = '2d';
            renderer = await rendererFor(mode);
        }
        if (id !== request) return;
        onMode(mode);
        container.replaceChildren(renderer.canvas);
        renderer.load(element, color);
        last = performance.now();
        const tick = (now) => {
            const delta = Math.min((now - last) / 1000, 0.05);
            last = now;
            renderer.draw(reducedMotion ? 0 : delta, container.clientWidth, container.clientHeight);
            frame = requestAnimationFrame(tick);
        };
        frame = requestAnimationFrame(tick);
    }

    return {
        show(nextElement, nextColor) {
            element = nextElement;
            color = nextColor;
            render();
        },
        setMode(nextMode) {
            mode = nextMode;
            try { localStorage.setItem(MODE_KEY, mode); } catch { /* saqlanmasa ham ishlaydi */ }
            if (element) render();
        },
        stop() {
            request++;
            cancelAnimationFrame(frame);
        },
    };
}

/** Ichki qobiqdagi elektronlar tezroq aylanadi. */
const shellSpeed = (index) => 1.1 / (1 + index * 0.35);

function create2d() {
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');
    let element;
    let color;
    let time = 0;

    return {
        canvas,
        load(nextElement, nextColor) { element = nextElement; color = nextColor; },
        draw(delta, width, height) {
            time += delta;
            const ratio = Math.min(devicePixelRatio || 1, 2);
            if (canvas.width !== Math.round(width * ratio) || canvas.height !== Math.round(height * ratio)) {
                canvas.width = Math.round(width * ratio);
                canvas.height = Math.round(height * ratio);
            }
            context.setTransform(ratio, 0, 0, ratio, 0, 0);
            context.clearRect(0, 0, width, height);
            context.translate(width / 2, height / 2);

            const outer = Math.min(width, height) / 2 - 14;
            const nucleus = 24;
            const step = Math.min((outer - nucleus) / element.shells.length, 44);
            element.shells.forEach((count, index) => {
                const radius = nucleus + step * (index + 1);
                context.beginPath();
                context.arc(0, 0, radius, 0, Math.PI * 2);
                context.strokeStyle = 'rgba(160, 180, 255, .35)';
                context.lineWidth = 1;
                context.stroke();
                context.fillStyle = '#7FE3FF';
                for (let i = 0; i < count; i++) {
                    const angle = (i / count) * Math.PI * 2 + time * shellSpeed(index);
                    context.beginPath();
                    context.arc(Math.cos(angle) * radius, Math.sin(angle) * radius, count > 18 ? 3 : 4.5, 0, Math.PI * 2);
                    context.fill();
                }
            });

            context.beginPath();
            context.arc(0, 0, nucleus, 0, Math.PI * 2);
            context.fillStyle = color;
            context.fill();
            context.fillStyle = '#fff';
            context.font = '700 15px sans-serif';
            context.textAlign = 'center';
            context.textBaseline = 'middle';
            context.fillText(`+${element.z}`, 0, 1);
        },
    };
}

function create3d(THREE) {
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 2));
    const canvas = renderer.domElement;
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
    scene.add(new THREE.AmbientLight(0xffffff, 1.3));
    const light = new THREE.DirectionalLight(0xffffff, 2.6);
    light.position.set(4, 6, 8);
    scene.add(light);

    const sphere = new THREE.SphereGeometry(1, 28, 20);
    const materials = {
        proton: new THREE.MeshPhysicalMaterial({ color: 0xe8323a, roughness: 0.3, clearcoat: 1 }),
        neutron: new THREE.MeshPhysicalMaterial({ color: 0x8c9ab8, roughness: 0.3, clearcoat: 1 }),
        electron: new THREE.MeshStandardMaterial({ color: 0x7fe3ff, emissive: 0x2a9fd0, emissiveIntensity: 0.9 }),
        ring: new THREE.MeshBasicMaterial({ color: 0x8ea2ff, transparent: true, opacity: 0.38 }),
    };
    let atom = null;
    let shells = [];
    let size = '';
    let outerRadius = 3;

    function instanced(material, positions, scale) {
        const mesh = new THREE.InstancedMesh(sphere, material, positions.length);
        const matrix = new THREE.Matrix4();
        positions.forEach((position, index) => {
            matrix.makeScale(scale, scale, scale).setPosition(position);
            mesh.setMatrixAt(index, matrix);
        });
        return mesh;
    }

    function clear() {
        if (!atom) return;
        atom.traverse((object) => {
            if (object.isInstancedMesh) object.dispose();
            else if (object.isMesh) object.geometry.dispose();
        });
        scene.remove(atom);
    }

    function buildNucleus(element) {
        const mass = Math.round(parseFloat(element.mass.replace(/[[\]]/g, '')));
        const total = Math.min(mass, 110);
        const protons = Math.max(1, Math.round((element.z / mass) * total));
        const radius = total === 1 ? 0 : 0.17 * Math.cbrt(total);
        const groups = { proton: [], neutron: [] };
        let placedProtons = 0;
        for (let i = 0; i < total; i++) {
            const y = 1 - (2 * (i + 0.5)) / total;
            const ring = Math.sqrt(1 - y * y);
            const angle = i * 2.39996;
            const distance = radius * Math.cbrt(((i * 7) % total + 1) / total);
            const position = new THREE.Vector3(Math.cos(angle) * ring, y, Math.sin(angle) * ring).multiplyScalar(distance);
            const isProton = Math.floor(((i + 1) * protons) / total) > placedProtons;
            placedProtons += isProton ? 1 : 0;
            groups[isProton ? 'proton' : 'neutron'].push(position);
        }
        Object.entries(groups).forEach(([name, positions]) => {
            if (positions.length) atom.add(instanced(materials[name], positions, 0.19));
        });
        return radius + 0.19;
    }

    let dragging = null;
    canvas.addEventListener('pointerdown', (event) => {
        dragging = { x: event.clientX, y: event.clientY };
        canvas.setPointerCapture(event.pointerId);
    });
    canvas.addEventListener('pointermove', (event) => {
        if (!dragging || !atom) return;
        atom.rotation.y += (event.clientX - dragging.x) * 0.01;
        atom.rotation.x += (event.clientY - dragging.y) * 0.01;
        dragging = { x: event.clientX, y: event.clientY };
    });
    ['pointerup', 'pointercancel'].forEach((name) => canvas.addEventListener(name, () => { dragging = null; }));

    return {
        canvas,
        load(element) {
            clear();
            atom = new THREE.Group();
            const nucleusRadius = buildNucleus(element);
            shells = element.shells.map((count, index) => {
                const radius = nucleusRadius + 0.65 * (index + 1);
                const plane = new THREE.Group();
                plane.rotation.set(Math.PI / 2 + Math.sin(index * 2.1) * 0.55, Math.cos(index * 1.7) * 0.55, 0);
                plane.add(new THREE.Mesh(new THREE.TorusGeometry(radius, 0.012, 6, 96), materials.ring));
                const positions = Array.from({ length: count }, (_, i) => {
                    const angle = (i / count) * Math.PI * 2;
                    return new THREE.Vector3(Math.cos(angle) * radius, Math.sin(angle) * radius, 0);
                });
                const electrons = instanced(materials.electron, positions, 0.1);
                plane.add(electrons);
                atom.add(plane);
                outerRadius = radius;
                return electrons;
            });
            atom.rotation.set(0.35, 0, 0);
            scene.add(atom);
            size = '';
        },
        draw(delta, width, height) {
            if (!width || !height) return;
            if (size !== `${width}x${height}`) {
                size = `${width}x${height}`;
                renderer.setSize(width, height, false);
                camera.aspect = width / height;
                const halfAngle = Math.atan(Math.tan((camera.fov * Math.PI) / 360) * Math.min(1, camera.aspect));
                camera.position.z = (outerRadius + 0.25) / Math.sin(halfAngle);
                camera.updateProjectionMatrix();
            }
            shells.forEach((electrons, index) => { electrons.rotation.z += delta * shellSpeed(index); });
            if (!dragging) atom.rotation.y += delta * 0.18;
            renderer.render(scene, camera);
        },
    };
}
