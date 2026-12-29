/** Mineral o'g'itlar: azot barg va bo'yga, fosfor ildiz va mevaga, kaliy poyaning mustahkamligiga ta'sir qiladi. */
export default ({ params, labels, readout, info, circle, line, rect, text, shape, colors }) => {
    let [clock, age] = [0, 0];
    const good = (v) => (v <= 60 ? v / 60 : Math.max(0.35, 1 - (v - 60) / 70));
    const refresh = () => {
        const [n, p, k] = ['nitrogen', 'phosphorus', 'potassium'].map((id) => params[id]);
        const yieldNow = Math.round(100 * Math.min(good(n), good(p), good(k)) * 0.7 + 10 * (good(n) + good(p) + good(k)));
        readout('yield', `${yieldNow}%`);
        const worst = Math.max(n, p, k) > 85 ? 'much' : n < 30 ? 'nitrogen' : p < 30 ? 'phosphorus' : k < 30 ? 'potassium' : 'good';
        readout('state', labels.states[worst]);
        info(labels.states[worst], labels.notes[worst]);
    };
    refresh();
    return {
        change: refresh,
        action() { age = 0; },
        step(dt) { clock += dt; age = Math.min(1, age + dt * 0.2); },
        draw(ctx, w, h) {
            const [n, p, k] = ['nitrogen', 'phosphorus', 'potassium'].map((id) => good(params[id]));
            const soil = h * 0.68;
            const x = w * 0.46;
            rect(ctx, 0, soil, w, h - soil, '#4A3324');
            for (let i = 0; i < 60; i++) { const kind = i % 3; if (((i * 0.5698) % 1) * 100 > params[['nitrogen', 'phosphorus', 'potassium'][kind]]) continue; circle(ctx, ((i * 0.7549) % 1) * w, soil + 14 + ((i * 0.77) % 1) * (h - soil - 30), 4, [colors.blue, colors.orange, colors.purple][kind]); }
            const tall = soil * 0.86 * (0.3 + 0.7 * n) * age;
            const lean = (1 - k) * 0.55;
            const spot = (t) => [x + Math.sin(t * 1.5) * lean * tall * 0.6 + Math.sin(clock * 1.2 + t * 2) * 5 * t, soil - tall * t * (1 - lean * 0.25 * t)];
            const roots = 0.35 + 0.65 * p;
            for (let i = 0; i < 7; i++) { const a = -0.9 + i * 0.3; line(ctx, [[x, soil], [x + a * 40 * roots * age, soil + 30 * roots * age], [x + a * 105 * roots * age, soil + (h - soil - 18) * roots * age * (1 - Math.abs(a) * 0.35)]], '#D9C2A0', 3); }
            line(ctx, Array.from({ length: 16 }, (_, i) => spot(i / 15)), '#5E9E45', 4 + k * 6);
            const green = `hsl(${62 + n * 50}, ${50 + n * 12}%, ${50 - n * 13}%)`;
            for (let i = 1; i <= 7; i++) {
                if (age < i / 9) continue;
                const [lx, ly] = spot(i / 8);
                const side = i % 2 ? 1 : -1;
                const s = tall * 0.24 * (0.55 + n * 0.45) * (1.15 - i / 12);
                shape(ctx, [[lx, ly], [lx + side * s * 0.5, ly - s * 0.36], [lx + side * s * 1.1, ly - s * 0.16], [lx + side * s * 0.55, ly + s * 0.08]], green);
                if (params.potassium < 30) line(ctx, [[lx + side * s * 0.5, ly - s * 0.36], [lx + side * s * 1.1, ly - s * 0.16], [lx + side * s * 0.55, ly + s * 0.08]], '#A5722F', 3);
            }
            if (age > 0.85) for (let i = 0; i < Math.round(p * 6); i++) { const [fx, fy] = spot(0.45 + i * 0.09); circle(ctx, fx + (i % 2 ? 17 : -17), fy + 12, 6 + p * 6, '#E5484D', '#8E1E22'); }
            circle(ctx, w - 60, 50, 24 + Math.sin(clock) * 1.5, colors.yellow);
            [['N', colors.blue, params.nitrogen], ['P', colors.orange, params.phosphorus], ['K', colors.purple, params.potassium]].forEach(([name, tint, v], i) => { rect(ctx, 16, 22 + i * 25, 82, 13, 'rgba(255, 255, 255, .1)', { radius: 6 }); rect(ctx, 16, 22 + i * 25, 82 * (v / 100), 13, tint, { radius: 6 }); text(ctx, name, 112, 29 + i * 25, { size: 14, weight: 800, color: tint }); });
        },
    };
};
