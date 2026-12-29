/** Eratosfen g'alviri: karralilar o'chiriladi, qolgani — tub sonlar. */
export default ({ params, labels, readout, info, text, line, rect, colors }) => {
    let clock = 0; const primes = [2, 3, 5, 7]; const least = (n) => { for (let d = 2; d * d <= n; d++) if (n % d === 0) return d; return n; }; const refresh = () => { const n = params.number; const d = Array.from({ length: n }, (_, i) => i + 1).filter((k) => n % k === 0); readout('kind', n === 1 ? labels.one : d.length === 2 ? labels.prime : labels.composite); readout('divisors', d.join(', ')); readout('count', Array.from({ length: n }, (_, i) => i + 1).filter((k) => k > 1 && least(k) === k).length); info(String(n), labels.note); }; refresh();
    return {
        change: refresh,
        action() { clock = 0; },
        step(dt) { clock += dt; if (clock > 20) clock = 0; },
        draw(ctx, w, h) {
            const u = Math.min((w * 0.94) / 10, (h * 0.84) / 10); const [x, y] = [w / 2 - u * 5, h * 0.03]; const tints = { 2: '#5AA9FF', 3: '#FF9F55', 5: '#B79CFF', 7: '#FF6B6B' }; const order = []; primes.forEach((p) => { for (let k = p * p; k <= 100; k += p) if (least(k) === p) order.push(k); }); const gone = new Set(order.slice(0, Math.floor(clock * 9))); const now = order[Math.min(order.length - 1, Math.floor(clock * 9))]; const p = clock * 9 < order.length ? least(now) : null; const done = clock * 9 >= order.length;
            for (let n = 1; n <= 100; n++) { const [px, py] = [x + ((n - 1) % 10) * u, y + Math.floor((n - 1) / 10) * u]; const out = gone.has(n); const prime = n > 1 && least(n) === n; const fill = n === 1 ? 'rgba(142, 153, 199, .08)' : out ? `${tints[least(n)]}33` : prime && (done || n === p) ? colors.green : 'rgba(142, 153, 199, .22)'; rect(ctx, px + 1.5, py + 1.5, u - 3, u - 3, fill, { radius: 6, stroke: n === params.number ? colors.yellow : null, lineWidth: 3 }); text(ctx, n, px + u / 2, py + u / 2, { size: u * 0.36, weight: 800, color: out || n === 1 ? 'rgba(200, 210, 255, .35)' : prime && (done || n === p) ? '#10142A' : colors.text }); if (out) line(ctx, [[px + u * 0.2, py + u * 0.8], [px + u * 0.8, py + u * 0.2]], tints[least(n)], 2); } if (p) text(ctx, `× ${p}`, w * 0.42, h * 0.93, { size: 21, weight: 800, color: tints[p] }); else text(ctx, `25 ${labels.found}`, w * 0.42, h * 0.93, { size: 18, weight: 800, color: colors.green });
        },
    };
};
