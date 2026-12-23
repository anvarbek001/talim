/** Ko'ndalang va bo'ylama to'lqinlar. Maydon uzunligi 8 metr. */
export default function waves({ params, labels, readout, format, colors, line, circle, text, arrow }) {
    const LENGTH = 8;
    let phase = 0;

    function describe() {
        readout('wavelength', `${format(params.speed / params.frequency)} m`);
        readout('period', `${format(1 / params.frequency)} s`);
    }
    describe();
    const shift = (x) => params.amplitude * Math.sin(phase - (2 * Math.PI * params.frequency * x) / params.speed);

    return {
        change: describe,
        step(dt) { phase += 2 * Math.PI * params.frequency * dt; },
        draw(ctx, width, height) {
            const left = 20;
            const unit = (width - 40) / LENGTH;
            const middle = height * 0.42;
            const wavelength = params.speed / params.frequency;
            const watched = 4;
            const long = params.kind === 'longitudinal';
            const lift = Math.min(unit * 1.6, height * 0.5);
            const columns = Math.min(96, Math.floor((width - 40) / 7));

            if (long) {
                const rows = 9;
                const half = height * 0.23;
                for (let i = 0; i <= columns; i++) {
                    const x = (i / columns) * LENGTH;
                    for (let row = 0; row < rows; row++) circle(ctx, left + (x + shift(x)) * unit, middle - half + (row / (rows - 1)) * half * 2, 2.6, colors.cyan);
                }
                line(ctx, [[left + watched * unit, middle - half - 12], [left + watched * unit, middle + half + 12]], colors.grid, 2, [5, 5]);
                circle(ctx, left + (watched + shift(watched)) * unit, middle, 8, colors.red, '#fff', 2);
                /* Zichlik siljish hosilasining teskari ishorasiga mutanosib: maksimum cos(faza) = 1 da. */
                const k = (2 * Math.PI) / wavelength;
                const firstDense = ((phase / k) % wavelength + wavelength) % wavelength;
                [[firstDense, labels.dense, colors.yellow], [firstDense + wavelength / 2, labels.rare, colors.muted]].forEach(([x, name, color]) => {
                    if (x < LENGTH - 0.6 && x > 0.6) text(ctx, name, left + x * unit, middle + half + 26, { size: 12, color });
                });
            } else {
                line(ctx, [[left, middle], [width - left, middle]], colors.grid, 2, [6, 6]);
                line(ctx, Array.from({ length: 201 }, (_, i) => { const x = (i / 200) * LENGTH; return [left + x * unit, middle - shift(x) * lift]; }), 'rgba(127, 227, 255, .35)', 2);
                for (let i = 0; i <= columns / 2; i++) { const x = (i / (columns / 2)) * LENGTH; circle(ctx, left + x * unit, middle - shift(x) * lift, 4, colors.cyan); }
                line(ctx, [[left + watched * unit, middle - params.amplitude * lift], [left + watched * unit, middle + params.amplitude * lift]], colors.red, 1.5, [4, 4]);
                circle(ctx, left + watched * unit, middle - shift(watched) * lift, 8, colors.red, '#fff', 2);
            }
            const y = height * 0.79;
            const shown = Math.min(wavelength, LENGTH);
            arrow(ctx, left + (shown * unit) / 2, y, left + shown * unit, y, colors.yellow, 2);
            if (wavelength <= LENGTH) arrow(ctx, left + (shown * unit) / 2, y, left, y, colors.yellow, 2);
            text(ctx, `λ = ${format(wavelength)} m`, left + (shown * unit) / 2, long ? y + 16 : y - 14, { color: colors.yellow });
            arrow(ctx, left, 26, left + 60, 26, colors.green, 3);
            text(ctx, `v = ${format(params.speed)} m/s`, left + 70, 26, { align: 'left', color: colors.green });
            readout('displacement', `${format(shift(watched))} m`);
        },
    };
}
