/** To'plamlar ustida amallar: Eyler — Venn doiralari. */
export default function sets({ params, readout, colors, text, circle }) {
    const items = Array.from({ length: 12 }, (_, i) => i + 1);
    const RULE = { even: (n) => n % 2 === 0, three: (n) => n % 3 === 0, prime: (n) => [2, 3, 5, 7, 11].includes(n), small: (n) => n < 6, odd: (n) => n % 2 === 1 };
    const A = (n) => RULE[params.first](n); const B = (n) => RULE[params.second](n);
    const inside = (a, b) => ({ union: a || b, intersection: a && b, difference: a && !b, symmetric: a !== b, complement: !a }[params.operation]);
    const list = (test) => { const found = items.filter(test); return found.length ? `{${found.join('; ')}}` : '∅'; };
    const describe = () => { readout('first', list(A)); readout('second', list(B)); readout('result', list((n) => inside(A(n), B(n)))); readout('count', `n(A) = ${items.filter(A).length}, n(B) = ${items.filter(B).length}, n(A∩B) = ${items.filter((n) => A(n) && B(n)).length}`); };
    describe();
    return {
        change: describe,
        draw(ctx, width, height) {
            const r = Math.min(width * 0.27, height * 0.3); const y = height * 0.44; const [xa, xb] = [width / 2 - r * 0.62, width / 2 + r * 0.62];
            const layer = (a, b) => { ctx.save(); ctx.beginPath(); ctx.rect(8, 8, width - 16, height - 70); ctx.clip(); [[xa, a], [xb, b]].forEach(([x, keep]) => { ctx.beginPath(); if (!keep) ctx.rect(0, 0, width, height); ctx.arc(x, y, r, 0, Math.PI * 2); ctx.clip('evenodd'); }); ctx.fillStyle = inside(a, b) ? 'rgba(95, 211, 141, .45)' : 'rgba(142, 153, 199, .07)'; ctx.fillRect(0, 0, width, height); ctx.restore(); };
            [[true, true], [true, false], [false, true], [false, false]].forEach(([a, b]) => layer(a, b));
            circle(ctx, xa, y, r, null, colors.blue, 3); circle(ctx, xb, y, r, null, colors.orange, 3); text(ctx, 'A', xa - r * 0.75, y - r * 0.95, { size: 18, color: colors.blue }); text(ctx, 'B', xb + r * 0.75, y - r * 0.95, { size: 18, color: colors.orange }); text(ctx, 'U', 22, 22, { size: 14, color: colors.muted });
            const groups = [[], [], [], []]; items.forEach((n) => groups[(A(n) ? 0 : 2) + (B(n) ? 0 : 1)].push(n));
            const centers = [[width / 2, y], [xa - r * 0.42, y], [xb + r * 0.42, y]];
            groups.forEach((group, g) => group.forEach((n, i) => { let p; if (g === 3) p = [width / 2 + (i - (group.length - 1) / 2) * 32, Math.min(height - 78, y + r + 26)]; else { const cols = g === 0 ? 2 : 2; const rows = Math.ceil(group.length / cols); const gap = r * 0.36; const inRow = Math.min(cols, group.length - Math.floor(i / cols) * cols); p = [centers[g][0] + ((i % cols) - (inRow - 1) / 2) * gap, centers[g][1] + (Math.floor(i / cols) - (rows - 1) / 2) * gap * 1.1]; } text(ctx, `${n}`, ...p, { size: 15, color: inside(A(n), B(n)) ? '#fff' : colors.muted, weight: 800 }); }));
            text(ctx, { union: 'A ∪ B', intersection: 'A ∩ B', difference: 'A \\ B', symmetric: 'A △ B', complement: "A′" }[params.operation], 20, height - 30, { align: 'left', size: 19, color: colors.green, weight: 800 });
        },
    };
}
