/** O'tkazgich qarshiligi: R = ρ l / S, reostat shu uzunlikni o'zgartiradi. */
const RHO = { copper: [0.017, '#E39A62'], aluminium: [0.028, '#D3DBEC'], iron: [0.1, '#9AA0B4'], nichrome: [1.1, '#C9A15A'] };
export default ({ params, labels, readout, info, format, text, line, circle, arrow, rect, colors }) => {
    let [clock, flow] = [0, 0]; const resistance = () => (RHO[params.material][0] * params.length) / params.area; const current = () => 12 / (resistance() + 2);
    const refresh = () => { readout('resistance', `${format(resistance(), 3)} Ω`); readout('rho', `${RHO[params.material][0]} Ω·mm²/m`); readout('current', `${format(current())} A`); info(`R = ρ · l / S = ${RHO[params.material][0]} · ${params.length} / ${format(params.area, 1)}`, labels.note); };
    refresh();
    return {
        change: refresh,
        step(dt) { clock += dt; flow += dt * current() * 0.05; },
        draw(ctx, w, h) {
            const tint = RHO[params.material][1]; const [l, full, y] = [w * 0.09, w * 0.82, h * 0.3]; const long = full * (0.12 + 0.88 * (params.length / 100)); const thick = 16 + params.area * 13; rect(ctx, l, y - thick / 2, long, thick, tint, { radius: thick / 2 }); circle(ctx, l + long, y, thick / 2, '#FFFFFF44', '#FFFFFF', 2);
            for (let i = 0; i < long / 24; i++) { const x = l + (((i * 24) / long + flow) % 1) * long; const side = (((i * 0.5698) % 1) - 0.5) * (thick - 10); circle(ctx, x, y + side + Math.sin(clock * 12 + i) * 1.5, 3.5, '#1B4B9A'); } arrow(ctx, l, y + thick / 2 + 20, l + long, y + thick / 2 + 20, colors.cyan, 2.5); text(ctx, `l = ${params.length} m`, l + long / 2, y + thick / 2 + 40, { size: 15, color: colors.cyan }); text(ctx, `S = ${format(params.area, 1)} mm²`, l, y - thick / 2 - 18, { size: 15, align: 'left', color: colors.yellow });
            const by = h * 0.76; const glow = current() / 6; line(ctx, [[l, by], [w * 0.8, by]], '#DCE6FF', 3); const zig = Math.min(w * 0.36, 40 + Math.log10(1 + resistance() * 30) * 70); line(ctx, Array.from({ length: 17 }, (_, i) => [w * 0.16 + (zig * i) / 16, by + (i === 0 || i === 16 ? 0 : i % 2 ? -13 : 13)]), colors.orange, 4); text(ctx, `R = ${format(resistance(), 2)} Ω`, w * 0.16 + zig / 2, by + 32, { size: 16, weight: 800, color: colors.orange }); circle(ctx, w * 0.7, by, 24 + glow * 36, `rgba(255, 220, 120, ${glow * 0.35})`); circle(ctx, w * 0.7, by, 21, `hsl(45, ${15 + glow * 80}%, ${26 + glow * 48}%)`, '#DCE6FF', 3); text(ctx, '12 V', w * 0.7, by - 52 , { size: 14, color: colors.muted });
        },
    };
};
