/** Yupqa linza: uchta asosiy nur va tasvir. Masofalar santimetrda. */
export default function lens({ params, labels, readout, format, set, colors, line, circle, text, arrow }) {
    let image = null;

    function solve() {
        const f = params.type === 'converging' ? params.focus : -params.focus;
        const inverse = 1 / f - 1 / params.distance;
        image = Math.abs(inverse) < 1e-6 ? null : { distance: 1 / inverse, scale: -1 / (inverse * params.distance) };
        if (!image) {
            ['image', 'zoom'].forEach((id) => readout(id, '∞'));
            readout('kind', labels.none);
            return;
        }
        const size = Math.abs(image.scale);
        readout('image', `${format(Math.abs(image.distance), 1)} cm`);
        readout('zoom', `×${format(size)}`);
        readout('kind', [
            image.distance > 0 ? labels.real : labels.virtual,
            image.scale > 0 ? labels.upright : labels.inverted,
            Math.abs(size - 1) < 0.01 ? labels.equal : size > 1 ? labels.bigger : labels.smaller,
        ].join(', '));
    }
    solve();

    const unit = (width) => (width / 2 - 14) / 64;

    return {
        change: solve,
        drag(x, y, width) {
            set('distance', Math.round((width / 2 - x) / unit(width)));
            solve();
        },
        draw(ctx, width, height) {
            const s = unit(width);
            const vertical = Math.max(s, Math.min(height / 62, s * 1.5));
            const px = (x, y) => [width / 2 + x * s, height / 2 - y * vertical];
            const f = params.type === 'converging' ? params.focus : -params.focus;
            const { distance: d, size: h } = params;
            const half = 24;

            line(ctx, [[0, height / 2], [width, height / 2]], colors.axis, 1.5);
            [[-1, 'F'], [1, 'F'], [-2, '2F'], [2, '2F']].forEach(([n, name]) => {
                if (Math.abs(n * f) > 63) return;
                const [x, y] = px(n * Math.abs(f), 0);
                circle(ctx, x, y, 4, colors.yellow);
                text(ctx, name, x, y + 16, { color: colors.yellow, size: 12 });
            });

            const [lensX, lensTop] = px(0, half);
            const lensBottom = height - lensTop;
            const bulge = params.type === 'converging' ? 14 : 5;
            const edge = params.type === 'converging' ? 0 : 12;
            const waist = params.type === 'converging' ? bulge * 2 : -bulge;
            ctx.beginPath();
            ctx.moveTo(lensX - edge, lensTop);
            ctx.lineTo(lensX + edge, lensTop);
            ctx.quadraticCurveTo(lensX + edge + (params.type === 'converging' ? waist : -14), height / 2, lensX + edge, lensBottom);
            ctx.lineTo(lensX - edge, lensBottom);
            ctx.quadraticCurveTo(lensX - edge - (params.type === 'converging' ? waist : -14), height / 2, lensX - edge, lensTop);
            ctx.fillStyle = 'rgba(127, 227, 255, .28)';
            ctx.fill();
            ctx.strokeStyle = colors.cyan;
            ctx.lineWidth = 2;
            ctx.stroke();

            /* Nur linzaga y balandlikda tushsa, og'maligi y/f ga kamayadi. */
            const focal = Math.abs(d - f) < 0.01 ? null : (-h * f) / (d - f);
            [[h, colors.red], [0, colors.green], [focal, colors.purple]].forEach(([y, color]) => {
                if (y === null || Math.abs(y) > half * 1.6) return;
                const slope = (y - h) / d - y / f;
                line(ctx, [px(-d, h), px(0, y), px(66, y + slope * 66)], color, 2);
                if (image && image.distance < 0) line(ctx, [px(0, y), px(image.distance, h * image.scale)], color, 1.5, [5, 6]);
            });

            const [objectX, objectTop] = px(-d, h);
            arrow(ctx, objectX, height / 2, objectX, objectTop, colors.orange, 4);
            text(ctx, labels.object, objectX, height / 2 + 34, { color: colors.orange });
            if (image && Math.abs(image.distance) < 64) {
                const [imageX, imageTop] = px(image.distance, h * image.scale);
                ctx.globalAlpha = image.distance > 0 ? 1 : 0.6;
                arrow(ctx, imageX, height / 2, imageX, imageTop, colors.blue, 4);
                ctx.globalAlpha = 1;
                text(ctx, labels.image, imageX, height / 2 + (image.scale > 0 ? 52 : Math.min(-18, -h * vertical - 14)), { color: colors.blue });
            }
        },
    };
}
