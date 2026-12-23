/** Burchak ostida otilgan jism (havo qarshiligisiz). Oldingi izlar solishtirish uchun qoladi. */
export default function projectile({ params, readout, format, colors, line, circle, text, arrow }) {
    const SHOT_COLORS = [colors.yellow, colors.cyan, colors.green, colors.purple];
    let shots = [];
    let time = 0;
    let fired = 0;

    function plan() {
        const g = Number(params.gravity);
        const angle = (params.angle * Math.PI) / 180;
        const vx = params.speed * Math.cos(angle);
        const vy = params.speed * Math.sin(angle);
        const flight = (vy + Math.sqrt(vy * vy + 2 * g * params.height)) / g;
        return { g, vx, vy, y0: params.height, flight, distance: vx * flight, top: params.height + (vy * vy) / (2 * g), angle: params.angle };
    }
    let current = null;

    function showPlan() {
        const next = plan();
        readout('distance', `${format(next.distance, 1)} m`);
        readout('maxHeight', `${format(next.top, 1)} m`);
        readout('time', `${format(next.flight)} s`);
        return next;
    }

    function launch() {
        current = { ...showPlan(), color: SHOT_COLORS[fired++ % SHOT_COLORS.length] };
        shots = [...shots, current].slice(-SHOT_COLORS.length);
        time = 0;
    }
    launch();

    const at = (shot, t) => [shot.vx * t, shot.y0 + shot.vy * t - (shot.g * t * t) / 2];
    const niceStep = (range) => {
        const raw = range / 6;
        const power = 10 ** Math.floor(Math.log10(raw));
        return [1, 2, 5, 10].find((n) => n * power >= raw) * power;
    };

    return {
        change(id) {
            if (id === 'gravity') shots = shots.slice(-1);
            showPlan();
        },
        action(id) {
            if (id === 'launch') launch();
            else { shots = []; current = null; readout('now', '—'); }
        },
        step(dt) {
            if (current) time = Math.min(time + dt * Math.max(1, current.flight / 5), current.flight);
        },
        draw(ctx, width, height) {
            const next = plan();
            const visible = [...shots, next];
            const maxX = Math.max(...visible.map((shot) => shot.distance), 5);
            const maxY = Math.max(...visible.map((shot) => shot.top), 3);
            const left = 46;
            const ground = height - 84;
            const scale = Math.min((width - left - 24) / maxX, (ground - 30) / maxY);
            const px = ([x, y]) => [left + x * scale, ground - y * scale];

            const step = niceStep((width - left) / scale);
            for (let x = 0; x * scale < width - left; x += step) {
                line(ctx, [px([x, 0]), [left + x * scale, 12]], colors.grid, 1);
                text(ctx, format(x), left + x * scale, ground + 16, { color: colors.muted, size: 11 });
            }
            for (let y = step; y * scale < ground - 12; y += step) {
                line(ctx, [px([0, y]), [width, ground - y * scale]], colors.grid, 1);
                text(ctx, format(y), left - 8, ground - y * scale, { color: colors.muted, size: 11, align: 'right' });
            }
            line(ctx, [[0, ground], [width, ground]], colors.green, 3);
            if (next.y0 > 0) {
                ctx.fillStyle = 'rgba(142, 153, 199, .35)';
                ctx.fillRect(left - 16, ground - next.y0 * scale, 20, next.y0 * scale);
            }

            const curve = (shot, end) => Array.from({ length: 61 }, (_, i) => px(at(shot, (end * i) / 60)));
            line(ctx, curve(next, next.flight), 'rgba(232, 236, 255, .3)', 1.5, [5, 6]);
            shots.forEach((shot) => {
                line(ctx, curve(shot, shot === current ? time : shot.flight), shot.color, 2.5);
                if (shot === current && time < shot.flight) return;
                const [x, y] = px([shot.distance, 0]);
                circle(ctx, x, y, 5, shot.color);
                text(ctx, `${format(shot.angle)}°`, Math.min(x, width - 22), y - 16, { color: shot.color, size: 12 });
            });

            const origin = px([0, next.y0]);
            const angle = (params.angle * Math.PI) / 180;
            line(ctx, [origin, [origin[0] + Math.cos(angle) * 34, origin[1] - Math.sin(angle) * 34]], colors.text, 11);
            circle(ctx, ...origin, 10, colors.muted);

            if (current) {
                const [x, y] = px(at(current, time));
                const vy = current.vy - current.g * time;
                if (time < current.flight) {
                    const unit = 46 / Math.max(Math.hypot(current.vx, current.vy), 1);
                    arrow(ctx, x, y, x + current.vx * unit, y, colors.blue);
                    arrow(ctx, x, y, x, y - vy * unit, colors.red);
                }
                circle(ctx, x, y, 8, '#fff');
                readout('now', `${format(Math.hypot(current.vx, vy), 1)} m/s`);
            }
        },
    };
}
