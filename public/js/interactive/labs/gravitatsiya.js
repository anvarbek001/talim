/** Butun olam tortishish qonuni: tezlikka qarab sun'iy yo'ldosh orbitasi. */
export default function gravitation({ params, labels, readout, format, colors, circle, line, text, arrow }) {
    /* [GM m³/s², radius m, rang] */
    const BODY = { earth: [3.986e14, 6.371e6, '#2A6FC9'], moon: [4.905e12, 1.7374e6, '#A9B4D0'], mars: [4.283e13, 3.3895e6, '#D9683C'] };
    let s = null;
    let trail = [];
    let ended = '';
    const stars = Array.from({ length: 60 }, () => [Math.random(), Math.random(), Math.random()]);
    const orbit = () => { const [gm, r0] = BODY[params.planet]; const r = r0 + params.altitude * 1000; return { gm, r0, r, first: Math.sqrt(gm / r), second: Math.sqrt((2 * gm) / r) }; };
    function start() { const { r, first } = orbit(); s = { x: 0, y: r, vx: first * params.speed, vy: 0 }; trail = []; ended = ''; describe(); }
    function describe() {
        const { gm, r, first, second } = orbit(); const v = first * params.speed;
        readout('speed', `${format(v / 1000)} km/s`); readout('first', `${format(first / 1000)} km/s`); readout('second', `${format(second / 1000)} km/s`);
        readout('path', labels[params.speed < 0.97 ? 'low' : params.speed < 1.03 ? 'circle' : params.speed < 1.41 ? 'ellipse' : 'escape']);
        const a = 1 / (2 / r - (v * v) / gm); const seconds = 2 * Math.PI * Math.sqrt(a ** 3 / gm);
        readout('period', a > 0 && params.speed >= 0.97 ? `${format(seconds / 3600, 1)} ${labels.hours}` : '—');
    }
    start();
    return {
        change: start, action: start,
        step(dt) {
            if (ended) return;
            const { gm, r0, r } = orbit();
            const unit = Math.sqrt(r ** 3 / gm);
            for (let i = 0; i < 24; i++) { const h = (dt * unit * 1.5) / 24; const d = Math.hypot(s.x, s.y); const g = -gm / d ** 3; s.vx += g * s.x * h; s.vy += g * s.y * h; s.x += s.vx * h; s.y += s.vy * h; const now = Math.hypot(s.x, s.y); if (now < r0) { ended = labels.fell; break; } if (now > r * 14) { ended = labels.gone; break; } }
            trail.push([s.x, s.y]); if (trail.length > 1400) trail.shift();
        },
        draw(ctx, width, height) {
            const { r0, r } = orbit();
            stars.forEach(([a, b, c]) => circle(ctx, a * width, b * height, c * 1.4, 'rgba(255, 255, 255, .5)'));
            const e = params.speed ** 2;
            const far = params.speed >= 1.41 ? r * 7 : Math.max(r, e < 2 ? (r * e) / (2 - e) : r);
            const scale = (Math.min(width, height * 0.88) * 0.44) / Math.min(far, r * 7);
            const [cx, cy] = [width / 2, height * 0.46 + (params.speed > 1.03 ? -Math.min(height * 0.26, (Math.min(far, r * 7) - r) * scale * 0.5) + 10 : 0)];
            const at = (x, y) => [cx + x * scale, cy - y * scale];
            circle(ctx, cx, cy, r0 * scale, BODY[params.planet][2]);
            circle(ctx, cx - r0 * scale * 0.3, cy - r0 * scale * 0.3, r0 * scale * 0.35, 'rgba(255, 255, 255, .16)');
            if (trail.length > 1) line(ctx, trail.map(([x, y]) => at(x, y)), 'rgba(255, 209, 92, .75)', 2);
            const [x, y] = at(s.x, s.y);
            const v = Math.hypot(s.vx, s.vy); const d = Math.hypot(s.x, s.y);
            if (!ended) { arrow(ctx, x, y, x + (s.vx / v) * 34, y - (s.vy / v) * 34, colors.green, 3); arrow(ctx, x, y, x - (s.x / d) * 26, y + (s.y / d) * 26, colors.red, 3); }
            circle(ctx, x, y, 6, '#fff', colors.purple, 2.5);
            if (ended) text(ctx, ended, width / 2, 22, { size: 14, color: colors.orange });
        },
    };
}
