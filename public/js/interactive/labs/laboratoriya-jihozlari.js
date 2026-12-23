/** Kimyo xonasidagi idish va jihozlar: vazifasi va xavfsizlik qoidasi. */
export default function equipment({ params, labels, readout, info, colors, line, circle, rect, shape, text, flame, beaker }) {
    let clock = 0;
    const GLASS = 'rgba(214, 224, 255, .85)';
    const describe = () => { const [name, use, rule, size] = labels.items[params.item]; readout('use', use); readout('size', size); info(name, rule); };
    describe();
    const views = {
        tube(ctx, s) { ctx.beginPath(); ctx.moveTo(-s * 0.08, -s * 0.4); ctx.lineTo(-s * 0.08, s * 0.3); ctx.arc(0, s * 0.3, s * 0.08, Math.PI, 0, true); ctx.lineTo(s * 0.08, -s * 0.4); ctx.save(); ctx.clip(); rect(ctx, -s * 0.1, s * (0.12 + Math.sin(clock * 2) * 0.006), s * 0.2, s * 0.4, 'rgba(95, 211, 141, .6)'); ctx.restore(); ctx.strokeStyle = GLASS; ctx.lineWidth = 3; ctx.stroke(); },
        beaker(ctx, s) { beaker(ctx, -s * 0.26, -s * 0.3, s * 0.52, s * 0.64, 0.5, 'rgba(90, 169, 255, .5)'); [0.2, 0.35, 0.5, 0.65].forEach((k, i) => { line(ctx, [[-s * 0.26, s * (0.34 - k * 0.64)], [-s * 0.14, s * (0.34 - k * 0.64)]], GLASS, 1.5); text(ctx, `${(i + 1) * 50}`, -s * 0.08, s * (0.34 - k * 0.64), { size: 11, color: colors.muted }); }); },
        flask(ctx, s) { const body = [[-s * 0.07, -s * 0.38], [-s * 0.07, -s * 0.14], [-s * 0.3, s * 0.34], [s * 0.3, s * 0.34], [s * 0.07, -s * 0.14], [s * 0.07, -s * 0.38]]; shape(ctx, [[-s * 0.195, s * 0.12], [-s * 0.3, s * 0.34], [s * 0.3, s * 0.34], [s * 0.195, s * 0.12]], 'rgba(255, 107, 107, .5)'); line(ctx, [...body], GLASS, 3); line(ctx, [body[2], body[3]], GLASS, 3); },
        cylinder(ctx, s) { rect(ctx, -s * 0.1, s * (0.36 - 0.42), s * 0.2, s * 0.42, 'rgba(90, 169, 255, .5)'); rect(ctx, -s * 0.1, -s * 0.42, s * 0.2, s * 0.78, null, { stroke: GLASS }); rect(ctx, -s * 0.2, s * 0.36, s * 0.4, s * 0.04, '#8E99C7', { radius: 4 }); for (let i = 1; i <= 10; i++) { const y = s * (0.36 - i * 0.07); line(ctx, [[-s * 0.1, y], [-s * (i % 5 ? 0.04 : -0.01), y]], GLASS, 1.5); if (i % 5 === 0) text(ctx, `${i * 10}`, s * 0.16, y, { size: 11, color: colors.muted }); } line(ctx, [[s * 0.42, -s * 0.06], [s * 0.12, -s * 0.06]], colors.yellow, 2, [5, 5]); circle(ctx, s * 0.42, -s * 0.06, 9, '#fff'); circle(ctx, s * 0.4, -s * 0.06, 4.5, '#1B2142'); },
        funnel(ctx, s) { shape(ctx, [[-s * 0.3, -s * 0.28], [s * 0.3, -s * 0.28], [s * 0.035, s * 0.04], [s * 0.035, s * 0.34], [-s * 0.035, s * 0.38], [-s * 0.035, s * 0.04]], 'rgba(214, 224, 255, .12)', GLASS, 3); },
        burner(ctx, s) { shape(ctx, [[-s * 0.1, 0], [s * 0.1, 0], [s * 0.26, s * 0.2], [s * 0.2, s * 0.36], [-s * 0.2, s * 0.36], [-s * 0.26, s * 0.2]], 'rgba(127, 227, 255, .25)', GLASS, 3); shape(ctx, [[-s * 0.22, s * 0.14], [s * 0.22, s * 0.14], [s * 0.26, s * 0.2], [s * 0.2, s * 0.35], [-s * 0.2, s * 0.35], [-s * 0.26, s * 0.2]], 'rgba(183, 156, 255, .45)'); rect(ctx, -s * 0.06, -s * 0.07, s * 0.12, s * 0.08, '#C6D0E6', { radius: 3 }); flame(ctx, 0, -s * 0.06, s * 0.34, clock); },
        stand(ctx, s) { rect(ctx, -s * 0.3, s * 0.34, s * 0.6, s * 0.05, '#8E99C7', { radius: 4 }); line(ctx, [[-s * 0.2, s * 0.34], [-s * 0.2, -s * 0.42]], '#C6D0E6', 7); line(ctx, [[-s * 0.2, -s * 0.18], [s * 0.1, -s * 0.18]], '#8E99C7', 6); line(ctx, [[-s * 0.2, s * 0.08], [s * 0.05, s * 0.08]], '#8E99C7', 6); ctx.beginPath(); ctx.ellipse(s * 0.17, s * 0.08, s * 0.13, s * 0.03, 0, 0, Math.PI * 2); ctx.strokeStyle = '#8E99C7'; ctx.lineWidth = 5; ctx.stroke(); rect(ctx, s * 0.1, -s * 0.34, s * 0.09, s * 0.36, 'rgba(214, 224, 255, .15)', { radius: [0, 0, s * 0.045, s * 0.045], stroke: GLASS }); },
        mortar(ctx, s) { ctx.beginPath(); ctx.ellipse(0, -s * 0.02, s * 0.3, s * 0.07, 0, 0, Math.PI * 2); ctx.fillStyle = '#C6D0E6'; ctx.fill(); ctx.beginPath(); ctx.moveTo(-s * 0.3, 0); ctx.quadraticCurveTo(-s * 0.24, s * 0.32, 0, s * 0.32); ctx.quadraticCurveTo(s * 0.24, s * 0.32, s * 0.3, 0); ctx.fillStyle = '#F4F6FF'; ctx.fill(); const a = clock * 2; line(ctx, [[Math.cos(a) * s * 0.1, s * 0.02], [s * 0.2 + Math.cos(a) * s * 0.16, -s * 0.36]], '#DDE4F2', s * 0.06); },
    };
    return {
        change: describe,
        step(dt) { clock += dt; },
        draw(ctx, width, height) {
            const s = Math.min(width, height) * 0.92;
            ctx.save(); ctx.translate(width / 2, height * 0.5); views[params.item](ctx, s); ctx.restore();
            text(ctx, labels.items[params.item][0], width / 2, 20, { size: 15 });
        },
    };
}
