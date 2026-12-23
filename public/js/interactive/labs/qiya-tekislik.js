/** Qiya tekislikdagi jism: og'irlik, tayanch reaksiya va ishqalanish kuchlari. */
export default function inclinedPlane({ params, labels, readout, format, colors, line, circle, text, arrow }) {
    const G = 9.81;
    const LENGTH = 5;
    let position = 0;
    let velocity = 0;
    let wait = 0;
    let forces = null;

    function solve() {
        const angle = (params.angle * Math.PI) / 180;
        const weight = params.mass * G;
        const normal = weight * Math.cos(angle);
        const pull = weight * Math.sin(angle);
        const limit = params.friction * normal;
        const slides = pull > limit + 1e-9;
        forces = { angle, weight, normal, pull, friction: slides ? limit : pull, slides, acceleration: slides ? (pull - limit) / params.mass : 0 };
        readout('state', slides ? labels.slides : labels.rest);
        readout('normal', `${format(normal, 1)} N`);
        readout('frictionForce', `${format(forces.friction, 1)} N`);
        readout('acceleration', `${format(forces.acceleration)} m/s²`);
        readout('critical', `${format((Math.atan(params.friction) * 180) / Math.PI, 1)}°`);
    }
    function restart() { position = 0; velocity = 0; wait = 0; }
    solve();

    return {
        change(id) { solve(); if (id !== 'components' && !forces.slides) velocity = 0; },
        action: restart,
        step(dt) {
            if (position >= LENGTH) { wait += dt; if (wait > 1) restart(); return; }
            if (!forces.slides) { velocity = 0; return; }
            velocity += forces.acceleration * dt;
            position = Math.min(LENGTH, position + velocity * dt);
        },
        draw(ctx, width, height) {
            const { angle, weight, normal, pull, friction } = forces;
            const base = Math.min(width * 0.78, (height - 130) / Math.max(Math.tan(angle), 0.01));
            const run = Math.min(base, width * 0.78);
            const ground = height - 70;
            const left = width / 2 - run / 2;
            const top = [left, ground - Math.tan(angle) * run];
            const foot = [left + run, ground];
            ctx.beginPath();
            [top, foot, [left, ground]].forEach((point) => ctx.lineTo(...point));
            ctx.closePath();
            ctx.fillStyle = 'rgba(122, 150, 255, .18)';
            ctx.fill();
            line(ctx, [top, foot], colors.text, 3);
            line(ctx, [[10, ground], [width - 10, ground]], colors.muted, 3);
            if (params.angle > 0) {
                ctx.beginPath();
                ctx.arc(...foot, 44, Math.PI, Math.PI + angle);
                ctx.strokeStyle = colors.yellow;
                ctx.lineWidth = 2;
                ctx.stroke();
                text(ctx, `α = ${params.angle}°`, foot[0] - 66, ground + 18, { color: colors.yellow });
            }

            const slope = Math.hypot(foot[0] - top[0], foot[1] - top[1]);
            const size = 26 + Math.cbrt(params.mass) * 9;
            const along = [Math.cos(angle), Math.sin(angle)];
            const up = [Math.sin(angle), -Math.cos(angle)];
            const t = 0.22 + (position / LENGTH) * 0.5;
            const contact = [top[0] + along[0] * slope * t, top[1] + along[1] * slope * t];
            const center = [contact[0] + up[0] * size * 0.5, contact[1] + up[1] * size * 0.5];
            ctx.save();
            ctx.translate(...center);
            ctx.rotate(angle);
            ctx.fillStyle = colors.blue;
            ctx.fillRect(-size / 2, -size / 2, size, size);
            ctx.strokeStyle = '#fff';
            ctx.lineWidth = 1.5;
            ctx.strokeRect(-size / 2, -size / 2, size, size);
            ctx.restore();

            const unit = Math.min(height * 0.26, 105) / weight;
            const force = (direction, value, color, name, from = center) => {
                if (value * unit < 5) return;
                const end = [from[0] + direction[0] * value * unit, from[1] + direction[1] * value * unit];
                arrow(ctx, ...from, ...end, color, 3);
                text(ctx, name, end[0] + direction[0] * 13 + 4, end[1] + direction[1] * 13, { color, size: 13 });
            };
            if (params.components) {
                force(along, pull, colors.orange, 'mg·sin α');
                force([-up[0], -up[1]], normal, 'rgba(255, 159, 85, .75)', 'mg·cos α');
            }
            force([0, 1], weight, colors.red, 'mg');
            force(up, normal, colors.green, 'N');
            force([-along[0], -along[1]], friction, colors.purple, 'F', contact);
            circle(ctx, ...center, 3.5, '#fff');
        },
    };
}
