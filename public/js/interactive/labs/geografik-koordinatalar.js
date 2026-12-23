/** Globusda kenglik va uzunlik, quyosh vaqti. 0° meridian +x tomonda, sharq −z tomonga. */
export default function coordinates({ THREE, scene, view, params, labels, readout, format, set, sprite, colors, earthTexture }) {
    const RAD = Math.PI / 180;
    const RADIUS = 2;
    const PLACES = { tashkent: [41.3, 69.3], nukus: [42.5, 59.6], termez: [37.2, 67.3], london: [51.5, -0.1], cairo: [30, 31.2], tokyo: [35.7, 139.7], newyork: [40.7, -74], rio: [-22.9, -43.2], sydney: [-33.9, 151.2] };
    view.distance = 7;
    view.min = 3.2;
    view.max = 14;
    scene.add(new THREE.AmbientLight(0xffffff, 2.6));
    const at = (latitude, longitude, radius = RADIUS) => new THREE.Vector3(Math.cos(latitude * RAD) * Math.cos(longitude * RAD), Math.sin(latitude * RAD), -Math.cos(latitude * RAD) * Math.sin(longitude * RAD)).multiplyScalar(radius);
    const path = (points, color, opacity = 1) => new THREE.Line(new THREE.BufferGeometry().setFromPoints(points), new THREE.LineBasicMaterial({ color, transparent: opacity < 1, opacity }));
    const parallel = (latitude, radius) => Array.from({ length: 121 }, (_, i) => at(latitude, i * 3, radius));
    const meridian = (longitude, radius) => Array.from({ length: 61 }, (_, i) => at(-90 + i * 3, longitude, radius));

    scene.add(new THREE.Mesh(new THREE.SphereGeometry(RADIUS, 64, 48), new THREE.MeshStandardMaterial({ map: earthTexture(), roughness: 1 })));
    const grid = new THREE.Group();
    for (let latitude = -75; latitude <= 75; latitude += 15) if (latitude) grid.add(path(parallel(latitude, RADIUS * 1.003), 0xffffff, 0.28));
    for (let longitude = -180; longitude < 180; longitude += 15) if (longitude) grid.add(path(meridian(longitude, RADIUS * 1.003), 0xffffff, 0.28));
    scene.add(grid);
    scene.add(path(parallel(0, RADIUS * 1.006), 0xff6b6b), path(meridian(0, RADIUS * 1.006), 0x5fd38d));
    /** Yozuv globusning orqa tomoniga o'tganda asta yo'qoladi. */
    const tag = (value, position, color, size = 0.22) => { const label = sprite(value, { size, color }); label.position.copy(position); label.onBeforeRender = (renderer, world, camera) => { label.material.opacity = Math.min(1, Math.max(0, (position.dot(camera.position) / position.length() / camera.position.length() - 0.25) * 5)); }; scene.add(label); };
    [0, 120, 240].forEach((longitude) => tag(labels.equator, at(-4, longitude + 20, RADIUS * 1.12), colors.red));
    tag(labels.greenwich, at(20, 0, RADIUS * 1.14), colors.green);
    [['N', 90], ['S', -90]].forEach(([name, latitude]) => {
        const label = sprite(name, { size: 0.3, color: colors.text });
        label.material.depthTest = true;
        label.position.copy(at(latitude, 0, RADIUS * 1.14));
        scene.add(label);
    });

    const pin = new THREE.Mesh(new THREE.SphereGeometry(0.055, 18, 14), new THREE.MeshBasicMaterial({ color: 0xffe14d }));
    scene.add(pin);
    const [row, column] = [path(parallel(0), 0xffe14d), path(meridian(0), 0xffe14d)];
    scene.add(row, column);
    let turning = true;

    const aim = () => [((90 - params.latitude) * RAD - Math.PI / 2) * 0.85 + Math.PI / 2, (params.longitude + 90) * RAD];
    function update() {
        const { latitude, longitude } = params;
        pin.position.copy(at(latitude, longitude, RADIUS * 1.02));
        row.geometry.setFromPoints(parallel(latitude, RADIUS * 1.009));
        column.geometry.setFromPoints(meridian(longitude, RADIUS * 1.009));
        grid.visible = params.grid;
        const north = latitude === 0 ? '' : ` ${latitude > 0 ? labels.north : labels.south}`;
        const east = longitude === 0 || Math.abs(longitude) === 180 ? '' : ` ${longitude > 0 ? labels.east : labels.west}`;
        readout('position', `${format(Math.abs(latitude), 1)}°${north}, ${format(Math.abs(longitude), 1)}°${east}`);
        readout('hemisphere', [latitude === 0 ? labels.equator : latitude > 0 ? labels.northern : labels.southern, longitude === 0 || Math.abs(longitude) === 180 ? null : longitude > 0 ? labels.eastern : labels.western].filter(Boolean).join(', '));
        readout('equator', `${format(Math.abs(latitude) * 111.2, 0)} ${labels.km}`);
        const minutes = (Math.round(12 * 60 + longitude * 4) + 1440) % 1440;
        readout('time', `${String(Math.floor(minutes / 60)).padStart(2, '0')}:${String(minutes % 60).padStart(2, '0')}`);
    }
    if (PLACES[params.place]) { set('latitude', PLACES[params.place][0]); set('longitude', PLACES[params.place][1]); }
    [view.phi, view.theta] = aim();
    update();

    return {
        change(id) {
            if (id === 'place' && PLACES[params.place]) { set('latitude', PLACES[params.place][0]); set('longitude', PLACES[params.place][1]); }
            if (id === 'latitude' || id === 'longitude') set('place', 'custom');
            if (id !== 'grid') turning = true;
            update();
        },
        step(dt) {
            pin.scale.setScalar(1 + 0.25 * Math.sin(performance.now() / 220));
            if (!turning) return;
            const [phi, theta] = aim();
            const turn = Math.atan2(Math.sin(theta - view.theta), Math.cos(theta - view.theta));
            const k = Math.min(1, dt * 4);
            view.phi += (phi - view.phi) * k;
            view.theta += turn * k;
            if (Math.abs(turn) + Math.abs(phi - view.phi) < 0.01) turning = false;
        },
    };
}
