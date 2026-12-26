/** Sayyoralar yaqindan. */
export default ({ THREE, gallery, stars, planetMaterial, earth, saturnRing }) => {
    stars();
    const globe = (name, tilt, speed, extra) => () => {
        const group = new THREE.Group();
        const axis = new THREE.Group();
        axis.rotation.z = (-tilt * Math.PI) / 180;
        const ball = name === 'earth' ? earth(2.3) : new THREE.Mesh(new THREE.SphereGeometry(2.3, 96, 64), planetMaterial(name, name === 'mercury' || name === 'mars' ? 2 : 0));
        axis.add(ball);
        extra?.(axis, ball);
        group.add(axis);
        group.userData.step = (dt) => { ball.rotation.y += dt * speed; };
        return group;
    };
    return gallery({
        mercury: globe('mercury', 0, 0.06),
        venus: globe('venus', 177, 0.05),
        earth: globe('earth', 23.4, 0.2),
        mars: globe('mars', 25, 0.2),
        jupiter: globe('jupiter', 3, 0.45, (axis, ball) => ball.scale.set(1, 0.935, 1)),
        saturn: globe('saturn', 26.7, 0.42, (axis, ball) => { ball.scale.set(1, 0.9, 1); axis.add(saturnRing(2.3)); axis.scale.setScalar(0.78); }),
        uranus: globe('uranus', 98, 0.3),
        neptune: globe('neptune', 28, 0.3),
    }, { camera: { distance: 9, theta: 0.6, phi: 1.35 }, light: 3 });
};
