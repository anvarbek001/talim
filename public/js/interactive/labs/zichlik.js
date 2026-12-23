/** Zichlik: massa, hajm va jismning suyuqlikda suzishi. */
export default function density({ params, labels, readout, format, colors, line, text, rect, beaker }) {
    const BODY = { foam: [30, '#F4F6FF'], wood: [600, '#B98A5A'], ice: [900, '#BFE6FF'], plastic: [1150, '#5FD38D'], stone: [2600, '#8C95AD'], iron: [7800, '#A9B4D0'], gold: [19300, '#FFD15C'] };
    const FLUID = { water: [1000, 'rgba(90, 169, 255, .45)'], oil: [920, 'rgba(255, 209, 92, .45)'], mercury: [13600, 'rgba(214, 222, 240, .7)'] };
    let depth = 0;
    let clock = 0;
    const solve = () => { const rho = BODY[params.body][0]; const fluid = FLUID[params.fluid][0]; return { rho, mass: (rho * params.volume) / 1000, share: rho / fluid }; };
    function describe() { const { rho, mass, share } = solve(); readout('density', `${rho} kg/m³ = ${format(rho / 1000, 2)} g/cm³`); readout('mass', mass < 1000 ? `${format(mass, 0)} g` : `${format(mass / 1000, 2)} kg`); readout('floats', share < 1 ? `${labels.floats}, ${format(share * 100, 0)}% ${labels.under}` : labels.sinks); }
    describe();
    return {
        change() { depth = 0; describe(); },
        step(dt) { clock += dt; depth = Math.min(1, depth + dt * 0.9); },
        draw(ctx, width, height) {
            const { mass, share } = solve();
            const side = Math.cbrt(params.volume) * Math.min(width, height) * 0.03;
            const color = BODY[params.body][1];
            // Tarozi
            const [bx, by] = [width * 0.25, height * 0.66];
            const top = by - 24;
            rect(ctx, bx - width * 0.17, top, width * 0.34, 8, '#C6D0E6', { radius: 3 }); rect(ctx, bx - width * 0.13, top + 8, width * 0.26, 42, '#3B4470', { radius: 6 });
            rect(ctx, bx - 42, top + 17, 84, 24, '#0B1A14', { radius: 4 });
            text(ctx, mass < 1000 ? `${format(mass, 0)} g` : `${format(mass / 1000, 2)} kg`, bx, top + 30, { color: colors.green, size: 14, weight: 800 });
            rect(ctx, bx - side / 2, top - side, side, side, color, { radius: 3 });
            text(ctx, `${params.volume} cm³`, bx, top - side - 13, { size: 12, color: colors.muted });
            // Idish
            const [w, h] = [width * 0.42, height * 0.62];
            const [x, y] = [width * 0.53, height * 0.16];
            const surface = beaker(ctx, x, y, w, h, 0.72, FLUID[params.fluid][1]);
            const floating = share < 1;
            const goal = floating ? surface - side * (1 - share) : y + h - side - 4;
            const start = y - side - 8;
            const ease = 1 - (1 - depth) ** 3;
            const wobble = floating && depth === 1 ? Math.sin(clock * 2) * 1.5 : 0;
            const bodyY = start + (goal - start) * ease + wobble;
            rect(ctx, x + w / 2 - side / 2, bodyY, side, side, color, { radius: 3 });
            ctx.globalAlpha = 0.4; rect(ctx, x + 1, Math.max(surface, bodyY), w - 2, Math.max(0, Math.min(side, bodyY + side - surface)), FLUID[params.fluid][1]); ctx.globalAlpha = 1;
            line(ctx, [[x, surface], [x + w, surface]], colors.cyan, 1.5);
            text(ctx, `ρ = ${FLUID[params.fluid][0]} kg/m³`, x + w / 2, y + h + 16, { size: 12, color: colors.muted });
        },
    };
}
