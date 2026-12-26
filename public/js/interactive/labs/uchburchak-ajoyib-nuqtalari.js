/** Uchburchakning ajoyib nuqtalari. */
export default ({ THREE, V, gallery, tube, ball, glossy, sprite, params, labels, readout }) => {
    return gallery({
        main: () => {
            const group = new THREE.Group();
            const P = [V(-3, -2, 0), V(3, -2, 0), V(params.x, params.y - 2, 0)];
            const mid = (p, q) => p.clone().add(q).multiplyScalar(0.5);
            const foot = (p, q, r) => { const way = r.clone().sub(q).normalize(); return q.clone().addScaledVector(way, p.clone().sub(q).dot(way)); };
            const [A, B, C] = P;
            const [a2, b2, c2] = [B.distanceToSquared(C), A.distanceToSquared(C), A.distanceToSquared(B)];
            const weigh = (w) => { const sum = w[0] + w[1] + w[2]; return V().addScaledVector(A, w[0] / sum).addScaledVector(B, w[1] / sum).addScaledVector(C, w[2] / sum); };
            const outer = weigh([a2 * (b2 + c2 - a2), b2 * (a2 + c2 - b2), c2 * (a2 + b2 - c2)]);
            const center = { median: weigh([1, 1, 1]), bisector: weigh([Math.sqrt(a2), Math.sqrt(b2), Math.sqrt(c2)]), middle: outer, height: A.clone().add(B).add(C).addScaledVector(outer, -2) }[params.kind];
            const paint = glossy(0x6c8bff);
            P.forEach((p, i) => {
                const [q, r] = [P[(i + 1) % 3], P[(i + 2) % 3]];
                group.add(tube(p, q, 0.07, paint));
                const end = { median: mid(q, r), bisector: q.clone().lerp(r, p.distanceTo(q) / (p.distanceTo(q) + p.distanceTo(r))), height: foot(p, q, r), middle: mid(q, r) }[params.kind];
                const start = params.kind === 'middle' ? center : p;
                if (start.distanceTo(end) > 0.02) group.add(tube(start, end, 0.035, glossy(0xffd15c)));
                if (params.kind === 'height' && end.distanceTo(center) > 0.02) group.add(tube(end, center, 0.02, glossy(0xffd15c)));
                const name = sprite('ABC'[i], { size: 0.5 });
                name.position.copy(p).add(V(i === 0 ? -0.4 : i === 1 ? 0.4 : 0, i === 2 ? 0.45 : -0.2, 0));
                group.add(name);
            });
            const face = new THREE.Shape(P.map((p) => new THREE.Vector2(p.x, p.y)));
            const plate = new THREE.Mesh(new THREE.ExtrudeGeometry(face, { depth: 0.12, bevelEnabled: false }), glossy(0x33508f, { transparent: true, opacity: 0.45 }));
            plate.position.z = -0.2;
            group.add(plate, ball(0.16, 0xff6b6b, center.toArray()));
            const radius = params.kind === 'middle' ? center.distanceTo(A) : params.kind === 'bisector' ? center.y + 2 : 0;
            if (radius) { const ring = new THREE.Mesh(new THREE.TorusGeometry(radius, 0.035, 12, 90), glossy(0x5ff0b0)); ring.position.copy(center); group.add(ring); }
            const biggest = Math.max(a2, b2, c2);
            const extra = a2 + b2 + c2 - 2 * biggest;
            readout('type', labels.types[Math.abs(extra) < 0.15 ? 1 : extra > 0 ? 0 : 2]);
            readout('where', params.kind === 'median' || params.kind === 'bisector' || extra >= 0.15 ? labels.in : Math.abs(extra) < 0.15 ? labels.on : labels.out);
            return group;
        },
    }, { only: true, camera: { distance: 11, theta: 0.2, phi: 1.4 } });
};
