/** Yil fasllari: Yer o'qining qiyaligi, Quyosh nurlari va Toshkentdagi kun uzunligi. */
const RAD = Math.PI / 180;

export default function seasons({ THREE, scene, view, earth: makeEarth, atmosphere, stars, sun: makeSun, params, labels, readout, format, set, sprite, colors }) {
    const TASHKENT = { lat: 41.3, lon: 69.3 };
    const ORBIT = 6.5;
    const RADIUS = 1.05;
    view.distance = 19;
    view.phi = 1.05;
    view.theta = 0.25;
    view.min = 3;
    view.max = 34;
    view.fit = 2;
    scene.add(new THREE.AmbientLight(0x9fb4ff, 0.4));
    scene.add(new THREE.PointLight(0xfff4de, 3.4, 0, 0));

    stars();
    scene.add(makeSun(1.15));

    const earth = new THREE.Group();
    const spinning = new THREE.Group();
    const globe = makeEarth(RADIUS);
    const axis = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, RADIUS * 3.1, 8), new THREE.MeshBasicMaterial({ color: 0xff6b6b }));
    const city = new THREE.Mesh(new THREE.SphereGeometry(0.055, 12, 10), new THREE.MeshBasicMaterial({ color: 0xffe14d }));
    const [phi, lambda] = [TASHKENT.lat * RAD, TASHKENT.lon * RAD];
    city.position.set(Math.cos(phi) * Math.cos(lambda), Math.sin(phi), -Math.cos(phi) * Math.sin(lambda)).multiplyScalar(RADIUS * 1.01);
    const cityName = sprite(labels.tashkent, { size: 0.3, color: colors.yellow });
    cityName.position.copy(city.position).multiplyScalar(1.3);
    spinning.add(globe, city, cityName);
    const equator = new THREE.Mesh(new THREE.TorusGeometry(RADIUS * 1.004, 0.007, 6, 96), new THREE.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.7 }));
    equator.rotation.x = Math.PI / 2;
    earth.add(spinning, axis, equator, atmosphere(RADIUS, 0x5fa8ff, new THREE.Vector3()));
    scene.add(earth);

    scene.add(new THREE.Line(
        new THREE.BufferGeometry().setFromPoints(Array.from({ length: 129 }, (_, i) => new THREE.Vector3(Math.cos((i / 64) * Math.PI) * ORBIT, 0, Math.sin((i / 64) * Math.PI) * ORBIT))),
        new THREE.LineBasicMaterial({ color: 0x5b689c }),
    ));

    /** 21-iyunda Yer −x tomonda, o'qi esa +x (Quyosh) tomonga og'gan. */
    const longitude = (day) => ((day - 172) / 365.25) * 2 * Math.PI;
    const position = (day) => new THREE.Vector3(-Math.cos(longitude(day)) * ORBIT, 0, Math.sin(longitude(day)) * ORBIT);
    const marks = [80, 172, 266, 355].map((day, i) => {
        const mark = sprite(`${[21, 21, 23, 21][i]}-${labels.months[[2, 5, 8, 11][i]]}`, { size: 0.55, color: colors.muted });
        mark.position.copy(position(day)).multiplyScalar(1.32);
        scene.add(mark);
        return mark;
    });

    let day = params.day;
    /* Yerga yaqindan qaralganda kamera u bilan birga aylanadi va yoritilgan tomonda qoladi. */
    const sunward = () => { const { x, z } = position(day); return Math.atan2(-x, -z); };
    let facing = sunward();

    function update() {
        const current = Math.min(365, Math.max(1, Math.round(day)));
        earth.position.copy(position(day));
        earth.rotation.z = -params.tilt * RAD;
        if (params.view === 'earth') {
            view.target.copy(earth.position);
            view.theta += sunward() - facing;
        } else {
            view.target.set(0, 0, 0);
        }
        facing = sunward();

        const declination = Math.asin(Math.sin(params.tilt * RAD) * Math.cos(longitude(day)));
        const cosine = -Math.tan(phi) * Math.tan(declination);
        const minutes = Math.round((Math.acos(Math.min(1, Math.max(-1, cosine))) / Math.PI) * 24 * 60);
        const altitude = 90 - Math.abs(TASHKENT.lat - declination / RAD);
        const date = new Date(Date.UTC(2025, 0, current));
        /* Astronomik fasllar: 0 — bahor, 1 — yoz, 2 — kuz, 3 — qish. */
        const season = current >= 80 && current < 172 ? 0 : current >= 172 && current < 266 ? 1 : current >= 266 && current < 355 ? 2 : 3;
        const steady = params.tilt === 0;
        readout('date', `${date.getUTCDate()}-${labels.months[date.getUTCMonth()]}`);
        readout('season', steady ? labels.same : labels.seasons[season]);
        readout('south', steady ? labels.same : labels.seasons[(season + 2) % 4]);
        readout('daylight', `${Math.floor(minutes / 60)} ${labels.hour} ${minutes % 60} ${labels.minute}`);
        readout('altitude', `${format(altitude, 0)}°`);
    }

    function change(id) {
        if (id === 'day') { set('move', false); day = params.day; }
        if (id === 'view') {
            view.distance = params.view === 'earth' ? 5.5 : 19;
            view.phi = params.view === 'earth' ? 1.35 : 1.05;
            view.theta = params.view === 'earth' ? sunward() + 0.8 : 0.25;
            marks.forEach((mark) => { mark.visible = params.view !== 'earth'; });
        }
        update();
    }
    change('view');

    return {
        change,
        step(dt) {
            spinning.rotation.y += dt * 0.9;
            if (!params.move) return;
            day += dt * 12;
            if (day > 365) day -= 364;
            set('day', Math.round(day));
            update();
        },
    };
}
