/** Fazoda koordinatalar va vektorlar: uzunlik, burchak (3D). */
export default function space({ THREE, scene, view, studio, params, readout, format, sprite, dispose, labels }) {
    view.distance = 15; view.phi = 1.1; view.theta = 0.7; studio({ light: 2 });
    let group = null; const at = (x, y, z) => new THREE.Vector3(y, z, x);
    const line = (points, color, dashed) => { const l = new THREE.Line(new THREE.BufferGeometry().setFromPoints(points), dashed ? new THREE.LineDashedMaterial({ color, dashSize: 0.2, gapSize: 0.14 }) : new THREE.LineBasicMaterial({ color })); if (dashed) l.computeLineDistances(); return l; };
    const arrow = (to, color, size = 0.09) => { const g = new THREE.Group(); const long = to.length(); if (long < 0.05) return g; const material = new THREE.MeshStandardMaterial({ color, roughness: 0.35 }); const shaft = new THREE.Mesh(new THREE.CylinderGeometry(size * 0.55, size * 0.55, Math.max(0.01, long - 0.35), 10), material); shaft.position.y = (long - 0.35) / 2; const head = new THREE.Mesh(new THREE.ConeGeometry(size * 1.9, 0.4, 14), material); head.position.y = long - 0.2; g.add(shaft, head); g.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), to.clone().normalize()); return g; };
    function build() {
        if (group) dispose(group); group = new THREE.Group(); const grid = new THREE.GridHelper(10, 10, 0x56609a, 0x2b3258); group.add(grid);
        [[at(5.4, 0, 0), 0xff6b6b, 'x'], [at(0, 5.4, 0), 0x5fd38d, 'y'], [at(0, 0, 5.4), 0x5aa9ff, 'z']].forEach(([to, color, name]) => { group.add(arrow(to, color, 0.05)); const s = sprite(name, { color: `#${color.toString(16)}`, size: 0.7 }); s.position.copy(to).multiplyScalar(1.08); group.add(s); });
        const a = [params.x, params.y, params.z]; const b = [params.p, params.q, params.r]; const draw = ([x, y, z], color, name) => { group.add(arrow(at(x, y, z), color)); group.add(line([at(x, y, z), at(x, y, 0), at(x, 0, 0)], color, true)); group.add(line([at(x, y, 0), at(0, y, 0)], color, true)); const s = sprite(`${name}(${x}; ${y}; ${z})`, { color: `#${color.toString(16)}`, size: 0.55 }); s.position.copy(at(x, y, z)); s.position.y += 0.5; group.add(s); };
        draw(a, 0xffd15c, 'a'); if (params.second) draw(b, 0x7fe3ff, 'b'); scene.add(group);
        const len = (v) => Math.hypot(...v); const dot = a.reduce((s, v, i) => s + v * b[i], 0); readout('length', `|a| = ${format(len(a))}`); readout('distance', params.second ? format(len(a.map((v, i) => v - b[i]))) : '—'); readout('dot', params.second ? format(dot) : '—'); readout('angle', params.second && len(a) * len(b) ? `${format((Math.acos(Math.max(-1, Math.min(1, dot / len(a) / len(b)))) * 180) / Math.PI, 1)}°${dot === 0 ? ` (${labels.right})` : ''}` : '—');
    }
    build(); return { change: build, step(dt) { if (params.turn) group.rotation.y += dt * 0.2; } };
}
