/**
 * Reaksiyalar ko'rgazmasi: chapda tajribaning ko'rinishi (rang, gaz, cho'kma, alanga), o'ngda molekulalar.
 * Mahsulot aynan o'sha atomlardan yig'iladi, shuning uchun atomlar soni o'zgarmaydi.
 *
 * data.experiments[kalit] = { equation, show?, over?, look }; look — tashqi ko'rinish:
 *  liquid: [boshida, oxirida], solid: [boshida, oxirida, oxirgi o'lchami], air: [boshida, oxirida] — idishdagi gaz rangi,
 *  gas — ajralgan gaz rangi, sediment — cho'kma, fire — alanga, smoke — tutun ranglari, heat — tagidan qizdirish.
 */

/** Molekulalar tuzilishi (SMILES). «!» — vodorod qo'shilmaydi, «~» — polimer bo'lagi: ikki uchi ochiq. */
const SHAPES = {
    H2: 'HH', O2: 'O=O', O3: '!O=OO', N2: 'N#N', Cl2: 'ClCl', Br2: 'BrBr', I2: 'II', F2: 'FF', HCl: 'Cl', HF: 'F', HBr: 'Br', HI: 'I',
    H2O: 'O', H2O2: 'OO', NH3: 'N', H2S: 'S', PH3: 'P', CO: '!C#O', CO2: 'O=C=O', NO: '!N=O', NO2: '!O=NO', N2O: '!N=N=O', N2O4: '!O=N(O)N(=O)O',
    SO2: 'O=S=O', SO3: 'O=S(=O)=O', H2SO3: 'OS(=O)O', H2SO4: 'OS(=O)(=O)O', H2CO3: 'OC(=O)O', HNO2: 'ON=O', HNO3: 'ON(=O)=O', H3PO4: 'OP(=O)(O)O', HClO: 'OCl',
    CH4: 'C', C2H6: 'CC', C3H8: 'CCC', C4H10: 'CCCC', C5H12: 'CCCCC', C6H14: 'CCCCCC', C2H4: 'C=C', C3H6: 'CC=C', C2H2: 'C#C',
    CH3Cl: 'CCl', CH2Cl2: 'ClCCl', C2H5Cl: 'CCCl', C2H5Br: 'CCBr', CH3I: 'CI', CH3NO2: 'CN(=O)=O',
    'CH2=CH2': 'C=C', 'CH≡CH': 'C#C', 'CH3-CH3': 'CC', 'CH3-CH=CH2': 'CC=C', 'CH3-CHBr-CH3': 'CC(Br)C', 'CH2Br-CH2Br': 'BrCCBr', 'CHBr2-CHBr2': 'BrC(Br)C(Br)Br', 'CH3-CH2Cl': 'CCCl',
    'CH2OH-CH2OH': 'OCCO', 'CH2=CH-CH=CH2': 'C=CC=C', 'CH2Br-CH=CH-CH2Br': 'BrCC=CCBr', 'CH2Br-CHBr-CH=CH2': 'BrCC(Br)C=C', 'CH3-CH2-CH2-CH3': 'CCCC', 'CH3-CH=CH-CH3': 'CC=CC',
    'CH2=CHCl': 'C=CCl', '(CH2)3': 'C1CC1', '(CH2)4': 'C1CCC1', '(CH2)6': 'C1CCCCC1', 'CH2Br-CH2-CH2Br': 'BrCCCBr', 'CH2Cl-CH2-CH2-CH2Cl': 'ClCCCCCl',
    CH3OH: 'CO', C2H5OH: 'CCO', 'C2H5-O-C2H5': 'CCOCC', C3H7OH: 'CCCO', HCHO: 'C=O', CH3CHO: 'CC=O', HCOOH: 'OC=O', CH3COOH: 'CC(=O)O', '(CH3)2CO': 'CC(=O)C', '(CH3)2CHOH': 'CC(O)C',
    CH3COOCH3: 'CC(=O)OC', CH3COOC2H5: 'CC(=O)OCC', HCOOC2H5: 'O=COCC', CH2ClCOOH: 'ClCC(=O)O', '(CH3CO)2O': 'CC(=O)OC(=O)C', 'C3H5(OH)3': 'OCC(O)CO', 'C3H5(ONO2)3': 'O=N(=O)OCC(ON(=O)=O)CON(=O)=O',
    C6H6: 'C1=CC=CC=C1', C6H5Cl: 'C1=CC=CC=C1Cl', C6H5Br: 'C1=CC=CC=C1Br', C6H5NO2: 'C1=CC=CC=C1N(=O)=O', C6H5CH3: 'C1=CC=CC=C1C', 'C6H5-C2H5': 'C1=CC=CC=C1CC', C6H5OH: 'C1=CC=CC=C1O', C6H5NH2: 'C1=CC=CC=C1N', C6H5COOH: 'C1=CC=CC=C1C(=O)O',
    'C6H5-CH=CH2': 'C1=CC=CC=C1C=C', 'C6H5-CHBr-CH2Br': 'C1=CC=CC=C1C(Br)CBr', C6H6Cl6: 'C1(Cl)C(Cl)C(Cl)C(Cl)C(Cl)C1Cl', C7H16: 'CCCCCCC', 'C6H2(NO2)3CH3': 'C1=C(N(=O)=O)C=C(N(=O)=O)C(C)=C1N(=O)=O',
    C6H2Br3OH: 'C1=C(Br)C=C(Br)C(O)=C1Br', C6H2Br3NH2: 'C1=C(Br)C=C(Br)C(N)=C1Br', '(NH2)2CO': 'NC(=O)N', 'CH2(NH2)COOH': 'NCC(=O)O', 'CH3CH(NH2)COOH': 'CC(N)C(=O)O', 'NH2CH2CO-NHCH2COOH': 'NCC(=O)NCC(=O)O', 'CH2(NH2)COOCH3': 'NCC(=O)OC',
    CH3NH2: 'CN', '(C2H4)3': '~CCCCCC', '(C4H6)2': '~CC=CCCC=CC', '(CH2CHC6H5)2': '~CC(C1=CC=CC=C1)CC(C2=CC=CC=C2)', C2H5NO2: 'CCN(=O)=O', CH3COCl: 'CC(=O)Cl', '(CH3)3CH': 'CC(C)C', C6H12O6: 'OCC(O)C(O)C(O)C(O)C=O', C5H11COOH: 'CCCCCC(=O)O', CCl4: 'ClC(Cl)(Cl)Cl', CHCl3: 'ClC(Cl)Cl', SiCl4: 'ClSi(Cl)(Cl)Cl', SiH4: 'Si', PCl5: 'ClP(Cl)(Cl)(Cl)Cl', PCl3: 'ClP(Cl)Cl', SF6: 'FS(F)(F)(F)(F)F',
};
const VALENCE = { H: 1, C: 4, N: 3, O: 2, S: 2, P: 3, F: 1, Cl: 1, Br: 1, I: 1, Si: 4 };

/** Formuladagi atomlar soni: Ca(OH)2 → { Ca: 1, O: 2, H: 2 }. */
export function count(formula) {
    const stack = [{}];
    const clean = formula.replace(/\^\d*[+-]/g, '');
    for (const [, symbol, number, open, close] of clean.matchAll(/([A-Z][a-z]?)(\d*)|([([])|[)\]](\d*)/g)) {
        if (symbol) stack[stack.length - 1][symbol] = (stack[stack.length - 1][symbol] ?? 0) + Number(number || 1);
        else if (open) stack.push({});
        else {
            const inner = stack.pop();
            Object.entries(inner).forEach(([key, value]) => { stack[stack.length - 1][key] = (stack[stack.length - 1][key] ?? 0) + value * Number(close || 1); });
        }
    }
    return stack[0];
}

export function parse(equation) {
    return equation.split(/→|⇄/).map((side) => side.split(' + ').map((term) => {
        const [, number, formula] = term.trim().match(/^(\d*)(.+)$/);
        return { number: Number(number || 1), formula: formula.replace(/[↑↓]/g, '') };
    }));
}

function skeleton(smiles) {
    const [list, bonds, stack, open] = [[], [], [], {}];
    let [previous, order] = [-1, 1];
    for (const [token] of smiles.matchAll(/Cl|Br|Si|[A-Z]|[()=#\d]/g)) {
        if (token === '(') stack.push(previous);
        else if (token === ')') previous = stack.pop();
        else if (token === '=' || token === '#') order = token === '=' ? 2 : 3;
        else if (/\d/.test(token)) {
            if (token in open) { bonds.push([open[token], previous, order]); delete open[token]; order = 1; } else open[token] = previous;
        } else {
            list.push(token);
            if (previous >= 0) bonds.push([previous, list.length - 1, order]);
            [previous, order] = [list.length - 1, 1];
        }
    }
    const heavy = list.length;
    if (smiles[0] !== '!') {
        for (let i = 0; i < heavy; i++) {
            const used = bonds.reduce((total, [a, b, n]) => total + (a === i || b === i ? n : 0), 0);
            const ends = smiles[0] === '~' && (i === 0 || i === (smiles.includes('1') ? heavy - 7 : heavy - 1)) ? 1 : 0;
            for (let left = VALENCE[list[i]] - used - ends; left > 0; left--) { list.push('H'); bonds.push([i, list.length - 1, 1]); }
        }
    }
    return { list, bonds, heavy };
}

const size = (symbol) => (symbol === 'H' ? 0.62 : 1);

/** Molekulaning tekis tasviri: bog'lar tortadi, qolgan atomlar bir-birini itaradi. */
function shape(formula) {
    const amount = count(formula);
    let { list, bonds, heavy } = SHAPES[formula] ? skeleton(SHAPES[formula]) : { list: [], bonds: [], heavy: 0 };
    const found = {};
    list.forEach((symbol) => { found[symbol] = (found[symbol] ?? 0) + 1; });
    const matches = Object.keys(amount).every((key) => amount[key] === found[key]) && Object.keys(found).length === Object.keys(amount).length;
    let spots;
    if (matches) {
        const parent = (i) => (i < heavy ? i : bonds.find(([, b]) => b === i)[0]);
        spots = list.map((_, i) => { const p = parent(i); const turn = i * 2.4; return i < heavy ? [i * 1.25, (i % 2) * 1.1 + Math.sin(i * 1.7) * 0.4] : [p * 1.25 + Math.cos(turn), (p % 2) * 1.1 + Math.sin(turn)]; });
        const linked = new Set(bonds.flatMap(([a, b]) => [`${a},${b}`, `${b},${a}`]));
        for (let round = 0; round < 500; round++) {
            const heat = 1 - round / 560;
            for (let a = 0; a < list.length; a++) for (let b = a + 1; b < list.length; b++) {
                const [dx, dy] = [spots[a][0] - spots[b][0], spots[a][1] - spots[b][1]];
                const d = Math.max(0.15, Math.hypot(dx, dy));
                const near = linked.has(`${a},${b}`);
                const goal = (size(list[a]) + size(list[b])) * 0.92;
                const push = near ? (goal - d) * 0.35 : Math.min(0.5, (0.55 * heat * size(list[a]) * size(list[b])) / (d * d)) + Math.max(0, goal * 1.05 - d) * 0.2;
                const [ux, uy] = [(dx / d) * push * 0.5, (dy / d) * push * 0.5];
                spots[a][0] += ux; spots[a][1] += uy; spots[b][0] -= ux; spots[b][1] -= uy;
            }
        }
    } else {
        /* Ion birikma yoki metall: atomlar markaz atrofida zich to'planadi. */
        if (SHAPES[formula]) console.warn('Tuzilishi formulaga mos emas:', formula);
        list = Object.entries(amount).flatMap(([symbol, n]) => Array(n).fill(symbol));
        const rare = Object.entries(amount).filter(([s]) => s !== 'H').sort((a, b) => a[1] - b[1])[0]?.[0];
        list.sort((a, b) => (b === rare) - (a === rare) || (a === 'H') - (b === 'H'));
        spots = list.map((symbol, i) => {
            if (list.length === 2) return [i ? 0.8 : -0.8, 0];
            if (i === 0) return [0, 0];
            const ring = i <= 6 ? [Math.min(6, list.length - 1), 1.65, i - 1] : [Math.min(12, list.length - 7), 3, i - 7];
            const turn = (ring[2] / ring[0]) * Math.PI * 2 - 0.5;
            return [Math.cos(turn) * ring[1], Math.sin(turn) * ring[1]];
        });
        bonds = list.length === 1 ? [] : list.slice(1).map((_, i) => [i < 6 ? 0 : ((i - 6) % 6) + 1, i + 1, 1]);
    }
    const [xs, ys] = [0, 1].map((k) => spots.map((p) => p[k]));
    const [left, right, top, bottom] = [Math.min(...xs) - 1, Math.max(...xs) + 1, Math.min(...ys) - 1, Math.max(...ys) + 1];
    /* Uzun molekula yotiq turgani qulay. */
    const upright = bottom - top > (right - left) * 1.15;
    const place = ([x, y]) => (upright ? [y - (top + bottom) / 2, x - (left + right) / 2] : [x - (left + right) / 2, y - (top + bottom) / 2]);
    return { formula, list, bonds, spots: spots.map(place), width: upright ? bottom - top : right - left, height: upright ? right - left : bottom - top };
}

const noise = (i) => Math.abs(Math.sin((i + 1) * 12.9898) * 43758.5453) % 1;
const clamp = (value) => Math.min(1, Math.max(0, value));
const smooth = (value) => { const t = clamp(value); return t * t * (3 - 2 * t); };
const rgb = (hex) => [1, 3, 5].map((i) => parseInt(hex.slice(i, i + 2), 16));
export const mix = (a, b, t) => { const [p, q] = [rgb(a), rgb(b)]; return `rgb(${p.map((v, i) => Math.round(v + (q[i] - v) * t)).join(', ')})`; };

const GASES = new Set(['H2', 'O2', 'N2', 'CO', 'CO2', 'SO2', 'NO', 'NO2', 'NH3', 'Cl2', 'H2S', 'SiF4', 'CH4', 'C2H6', 'C3H8', 'C3H6', '(CH2)3', 'C2H2', 'CH2=CH2', 'CH2=CH-CH=CH2']);

export default ({ params, data, labels, set, readout, info, optionLabel, formula, atoms, circle, line, text, rect, flame, colors }) => {
    let [clock, hold, plan, planned] = [0, 0, null, ''];
    let current = null;
    let escapes = false;
    const shapes = {};
    const shapeOf = (name) => (shapes[name] ??= shape(name));

    /** Molekulalarni qatorlarga joylaydi: eng katta sig'adigan o'lcham tanlanadi. */
    function pack(side, [left, top, width, height]) {
        const all = side.flatMap(({ number, formula: name }) => Array.from({ length: number }, () => shapeOf(name)));
        for (let r = Math.min(20, width / 11); r > 1.5; r *= 0.94) {
            const rows = [[]];
            let used = 0;
            all.forEach((item) => {
                const wide = item.width * r + r;
                if (used && used + wide > width) { rows.push([]); used = 0; }
                rows[rows.length - 1].push(item);
                used += wide;
            });
            const heights = rows.map((row) => Math.max(...row.map((item) => item.height)) * r + 20);
            const total = heights.reduce((a, b) => a + b, 0);
            const widest = Math.max(...rows.map((row) => row.reduce((sum, item) => sum + item.width * r + r, 0)));
            if ((total > height || widest > width) && r > 1.7) continue;
            const places = [];
            const gap = (height - total) / (rows.length + 1);
            let y = top + gap;
            rows.forEach((row, i) => {
                const sum = row.reduce((s, item) => s + item.width * r + r, 0);
                const free = (width - sum) / (row.length + 1);
                let x = left + free;
                row.forEach((item) => { places.push({ item, x: x + (item.width * r + r) / 2, y: y + (heights[i] - 20) / 2, r }); x += item.width * r + r + free; });
                y += heights[i] + gap;
            });
            return { places, r };
        }
        return { places: [], r: 1 };
    }

    function prepare(area) {
        const sides = parse(current.equation);
        const packed = sides.map((side) => pack(side, area));
        const r = Math.min(packed[0].r, packed[1].r);
        const [from, to] = packed.map(({ places }) => places.flatMap(({ item, x, y }, m) => item.list.map((symbol, i) => ({ symbol, x: x + item.spots[i][0] * r, y: y + item.spots[i][1] * r, m, i }))));
        const moves = from.map(() => null);
        const free = new Set(to.keys());
        from.forEach((atom, a) => {
            let best = null;
            free.forEach((b) => { if (to[b].symbol === atom.symbol) { const d = Math.hypot(to[b].x - atom.x, to[b].y - atom.y); if (!best || d < best[1]) best = [b, d]; } });
            if (best) { moves[a] = best[0]; free.delete(best[0]); }
        });
        const back = {};
        moves.forEach((b, a) => { back[b] = a; });
        const bondsOf = (places, find) => places.flatMap(({ item }, m) => item.bonds.map(([a, b, n]) => [find(m, a), find(m, b), n]));
        const index = (all) => { const map = {}; all.forEach((atom, i) => { map[`${atom.m}.${atom.i}`] = i; }); return (m, i) => map[`${m}.${i}`]; };
        const [indexFrom, indexTo] = [index(from), index(to)];
        plan = { r, from, to, moves, before: bondsOf(packed[0].places, indexFrom), after: bondsOf(packed[1].places, (m, i) => back[indexTo(m, i)]), places: packed.map(({ places }) => places) };
    }

    function micro(ctx, area, p) {
        const { r, from, to, moves, before, after, places } = plan;
        const spots = from.map((atom, i) => {
            const goal = to[moves[i]] ?? atom;
            const t = smooth((p - 0.3 - (i % 7) * 0.012) / 0.4);
            const lift = Math.sin(t * Math.PI) * r * (i % 2 ? 1.6 : -1.6);
            const shake = Math.sin(clock * 5 + i * 1.9) * r * 0.05;
            return [atom.x + (goal.x - atom.x) * t + shake, atom.y + (goal.y - atom.y) * t + lift + Math.cos(clock * 4 + i) * r * 0.05];
        });
        const bonds = (list, alpha) => {
            if (alpha <= 0) return;
            ctx.globalAlpha = alpha;
            list.forEach(([a, b, n]) => {
                const [[x1, y1], [x2, y2]] = [spots[a], spots[b]];
                const length = Math.hypot(x2 - x1, y2 - y1) || 1;
                const [nx, ny] = [-(y2 - y1) / length, (x2 - x1) / length];
                for (let k = 0; k < n; k++) { const s = (k - (n - 1) / 2) * r * 0.42; line(ctx, [[x1 + nx * s, y1 + ny * s], [x2 + nx * s, y2 + ny * s]], '#C9D3F5', Math.max(1.2, r * (n > 1 ? 0.2 : 0.32))); }
            });
            ctx.globalAlpha = 1;
        };
        bonds(before, 1 - smooth((p - 0.24) / 0.1));
        bonds(after, smooth((p - 0.7) / 0.1));
        from.forEach(({ symbol }, i) => {
            const [color] = atoms[symbol] ?? ['#B9C2DD'];
            const radius = r * size(symbol) * 0.86;
            const [x, y] = spots[i];
            circle(ctx, x, y, radius, color, 'rgba(10, 14, 34, .55)', 1);
            circle(ctx, x - radius * 0.3, y - radius * 0.34, radius * 0.3, 'rgba(255, 255, 255, .5)');
            if (radius > 7) text(ctx, symbol, x, y + 0.5, { size: radius * (symbol.length > 1 ? 0.9 : 1.1), color: '#10142A', weight: 800 });
        });
        [[places[0], 1 - smooth((p - 0.2) / 0.1)], [places[1], smooth((p - 0.76) / 0.1)]].forEach(([list, alpha]) => {
            if (alpha <= 0) return;
            ctx.globalAlpha = alpha;
            list.forEach(({ item, x, y }) => text(ctx, formula(item.formula), x, y + (item.height * r) / 2 + 9, { size: Math.min(12, Math.max(8, r * 1.1 + 2)), color: colors.muted }));
            ctx.globalAlpha = 1;
        });
    }

    /** Idish devorlari: suyuqlik bo'lsa — konussimon kolba, bo'lmasa — keng og'izli banka. */
    function glass(ctx, x, y, w, h, wet) {
        ctx.beginPath();
        const neck = wet ? w * 0.16 : w * 0.34;
        const shoulder = wet ? y + h * 0.3 : y + h * 0.14;
        ctx.moveTo(x - neck, y);
        ctx.lineTo(x - neck, shoulder);
        if (wet) ctx.lineTo(x - w * 0.46, y + h * 0.88);
        else { ctx.quadraticCurveTo(x - w * 0.46, shoulder, x - w * 0.46, y + h * 0.3); ctx.lineTo(x - w * 0.46, y + h * 0.9); }
        ctx.quadraticCurveTo(x - w * 0.48, y + h, x - w * 0.36, y + h);
        ctx.lineTo(x + w * 0.36, y + h);
        ctx.quadraticCurveTo(x + w * 0.48, y + h, x + w * 0.46, y + h * (wet ? 0.88 : 0.9));
        if (!wet) { ctx.lineTo(x + w * 0.46, y + h * 0.3); ctx.quadraticCurveTo(x + w * 0.46, shoulder, x + neck, shoulder); }
        ctx.lineTo(x + neck, shoulder);
        ctx.lineTo(x + neck, y);
    }

    function vessel(ctx, [left, top, width, height], p) {
        const { look } = current;
        const wet = Boolean(look.liquid);
        const run = smooth((p - 0.28) / 0.5);
        const busy = clamp((p - 0.22) / 0.1) * (1 - clamp((p - 0.86) / 0.12));
        const w = Math.min(width * 0.92, height * 0.72, 210);
        const h = w * 1.22;
        const x = left + width / 2;
        const y = top + (height - h) / 2 - (look.heat ? 12 : 0);
        const floor = y + h;
        const level = y + h * 0.52;
        if (look.heat) {
            flame(ctx, x, floor + 34, 34, clock, colors.blue);
            line(ctx, [[x - w * 0.55, floor + 3], [x + w * 0.55, floor + 3]], '#7F8AB0', 4);
        }
        ctx.save();
        glass(ctx, x, y, w, h, wet);
        ctx.clip();
        ctx.fillStyle = 'rgba(190, 210, 255, .07)';
        ctx.fillRect(x - w, y, w * 2, h);
        if (look.air) {
            ctx.globalAlpha = 0.5;
            ctx.fillStyle = mix(look.air[0], look.air[1], run);
            ctx.fillRect(x - w, y, w * 2, h);
            ctx.globalAlpha = 1;
        }
        if (wet) {
            const wave = (dx) => level + Math.sin(dx * 0.06 + clock * 2) * (1 + busy * 2.5);
            ctx.beginPath();
            ctx.moveTo(x - w, floor);
            for (let dx = -w; dx <= w; dx += 6) ctx.lineTo(x + dx, wave(dx));
            ctx.lineTo(x + w, floor);
            ctx.closePath();
            ctx.globalAlpha = 0.8;
            ctx.fillStyle = mix(look.liquid[0], look.liquid[1], run);
            ctx.fill();
            ctx.globalAlpha = 1;
            const shade = ctx.createLinearGradient(x - w / 2, 0, x + w / 2, 0);
            shade.addColorStop(0, 'rgba(0, 0, 0, .28)');
            shade.addColorStop(0.35, 'rgba(255, 255, 255, .16)');
            shade.addColorStop(1, 'rgba(0, 0, 0, .3)');
            ctx.fillStyle = shade;
            ctx.fillRect(x - w, level, w * 2, h);
        }
        if (look.sediment) {
            for (let i = 0; i < 90; i++) {
                const spread = ((i * 0.7549) % 1) * 2 - 1;
                const born = (i / 90) * 0.75;
                if (run < born) continue;
                const fall = clamp((run - born) * 5);
                const rest = floor - 4 - ((i * 7) % 13) * (1 - Math.abs(spread) * 0.5);
                circle(ctx, x + spread * w * 0.42 * (0.72 + fall * 0.28) + Math.sin(clock * 2 + i) * 2 * (1 - fall), level + 12 + (rest - level - 12) * fall, 3.4 + (i % 3), look.sediment);
            }
        }
        if (look.solid) {
            const [from, to, end = 1] = look.solid;
            const scale = 1 + (end - 1) * run;
            const lump = w * 0.17 * Math.sqrt(Math.max(0, scale));
            if (lump > 1) {
                const base = floor - (wet ? 3 : h * 0.12);
                ctx.fillStyle = mix(from, to, run);
                ctx.beginPath();
                [[-1, 0], [-0.86, -0.62], [-0.3, -0.98], [0.34, -0.86], [0.92, -0.5], [1, 0]].forEach(([a, b], i) => (i ? ctx.lineTo(x + a * lump, base + b * lump) : ctx.moveTo(x + a * lump, base)));
                ctx.closePath();
                ctx.fill();
                line(ctx, [[x - lump * 0.5, base - lump * 0.62], [x - lump * 0.1, base - lump * 0.35], [x + lump * 0.4, base - lump * 0.55]], 'rgba(255, 255, 255, .28)', 2);
                if (!wet) line(ctx, [[x - w * 0.27, base - 3], [x - w * 0.2, base + 5], [x + w * 0.2, base + 5], [x + w * 0.27, base - 3]], '#AEB8D6', 4);
            }
        }
        if (look.gas && wet) {
            for (let i = 0; i < 26; i++) {
                const life = (clock * (0.45 + (i % 5) * 0.06) + i * 0.5698) % 1;
                const sway = Math.sin(clock * 3 + i * 2) * 4;
                ctx.globalAlpha = busy * 0.85;
                circle(ctx, x + (noise(i) - 0.5) * w * 0.62 + sway, floor - 8 - life * (floor - level - 10), 2 + (i % 4) + life * 2, 'rgba(255, 255, 255, .22)', '#FFFFFF', 1);
            }
            ctx.globalAlpha = 1;
        }
        ctx.restore();
        if (look.gas && escapes) {
            for (let i = 0; i < 20; i++) {
                const life = (clock * 0.32 + i * 0.29) % 1;
                ctx.globalAlpha = Math.max(busy, run * 0.35) * 0.5 * (1 - life);
                circle(ctx, x + Math.sin(i * 2.3 + clock) * w * (0.08 + life * 0.14), y + h * 0.3 - life * h * 0.52, 6 + life * 15, look.gas);
            }
            ctx.globalAlpha = 1;
        }
        if (look.fire && busy > 0.02) {
            const base = wet ? level + 2 : floor - h * 0.2;
            ctx.globalAlpha = 0.22 * busy;
            circle(ctx, x, base - h * 0.14, h * (0.34 + Math.sin(clock * 9) * 0.015), look.fire);
            ctx.globalAlpha = 1;
            [-0.09, 0.08, 0].forEach((shift, i) => flame(ctx, x + shift * w, base, h * (0.3 + i * 0.09) * busy, clock + i * 1.7, look.fire));
        }
        if (look.smoke) {
            for (let i = 0; i < 26; i++) {
                const life = (clock * 0.22 + i * 0.21) % 1;
                ctx.globalAlpha = Math.max(busy, run * 0.5) * 0.3 * Math.sin(life * Math.PI);
                circle(ctx, x + Math.sin(i * 1.9 + clock * 0.7) * w * 0.3, floor - h * 0.24 - life * h * 0.62, 8 + life * 16, look.smoke);
            }
            ctx.globalAlpha = 1;
        }
        glass(ctx, x, y, w, h, wet);
        ctx.strokeStyle = 'rgba(214, 226, 255, .8)';
        ctx.lineWidth = 2.5;
        ctx.stroke();
        line(ctx, [[x - w * (wet ? 0.2 : 0.38), y], [x + w * (wet ? 0.2 : 0.38), y]], 'rgba(214, 226, 255, .9)', 4);
        line(ctx, [[x - w * 0.33, y + h * (wet ? 0.68 : 0.4)], [x - w * 0.39, y + h * 0.84]], 'rgba(255, 255, 255, .45)', 4);
    }

    function title(ctx, w, p) {
        const [before, after] = (current.show ?? current.equation).split(/→|⇄/).map((side) => formula(side.trim()));
        const arrow = current.equation.includes('⇄') ? ' ⇄ ' : ' → ';
        const done = p > 0.72;
        const font = (value) => `800 ${value}px Inter, system-ui, sans-serif`;
        let fit = 19;
        const wide = () => { ctx.font = font(fit); return [before, arrow, after].map((part) => ctx.measureText(part).width); };
        let sizes = wide();
        while (sizes[0] + sizes[1] + sizes[2] > w - 28 && fit > 12) { fit--; sizes = wide(); }
        const total = sizes[0] + sizes[1] + sizes[2];
        const options = { size: fit, align: 'left', weight: 800 };
        if (total > w - 28) {
            text(ctx, before + arrow, w / 2, 20, { size: fit, weight: 800, color: done ? colors.text : colors.cyan });
            text(ctx, after, w / 2, 39, { size: fit, weight: 800, color: done ? colors.green : colors.text });
            return;
        }
        const x = (w - total) / 2;
        text(ctx, before, x, 28, { ...options, color: done ? colors.text : colors.cyan });
        text(ctx, arrow, x + sizes[0], 28, { ...options, color: colors.yellow });
        text(ctx, after, x + sizes[0] + sizes[1], 28, { ...options, color: done ? colors.green : colors.text });
    }

    /** Xira loyqalanish rang o'zgarishi emas: ranglar farqi ko'zga tashlanadigan bo'lishi kerak. */
    const recolored = ([from, to]) => {
        const [a, b] = [from, to].map((color) => [1, 3, 5].map((i) => parseInt(color.slice(i, i + 2), 16)));
        return Math.hypot(...a.map((part, i) => part - b[i])) >= 95;
    };
    /** Pufakcha yutilayotgan gazniki ham bo'lishi mumkin; "gaz ajraldi" belgisi faqat mahsuloti gaz bo'lgan reaksiyada. */
    const releasesGas = () => {
        const [reactants, products] = parse(current.equation).map((side) => side.map(({ formula: name }) => name));
        return products.some((name) => GASES.has(name) || (['HCl', 'HBr'].includes(name) && !reactants.includes('H2O') && !reactants.includes('H2S')));
    };

    const load = (restart) => {
        current = data.experiments[params.experiment];
        planned = '';
        if (restart) { set('progress', 0); hold = 0; }
        const { look } = current;
        escapes = releasesGas();
        const signs = [look.liquid && recolored(look.liquid) && 'color', look.gas && escapes && 'gas', look.sediment && 'sediment', look.fire && 'fire', look.smoke && 'smoke', !look.liquid && look.solid && look.solid[0] !== look.solid[1] && 'solid'].filter(Boolean);
        readout('sign', (signs.length ? signs : ['none']).map((sign) => labels.signs[sign]).join(', '));
        readout('over', current.over ? formula(current.over) : labels.plain);
        const total = parse(current.equation)[0].reduce((sum, { number, formula: name }) => sum + number * Object.values(count(name)).reduce((a, b) => a + b, 0), 0);
        readout('atoms', `${total} = ${total}`);
        info(optionLabel('experiment'), labels.notes[params.experiment]);
    };
    load(true);
    return {
        change(id) { if (id === 'experiment') load(true); else hold = 0; },
        action() { set('progress', 0); hold = 0; },
        step(dt) {
            clock += dt;
            if (params.progress < 100) set('progress', params.progress + dt * 11);
            else if ((hold += dt) > 3) { hold = 0; set('progress', 0); }
        },
        draw(ctx, w, h) {
            const p = params.progress / 100;
            const split = Math.round(w * (w > 620 ? 0.36 : 0.34));
            const area = [split + 6, 50, w - split - 16, h - 104];
            const key = `${params.experiment}|${w}|${h}`;
            if (planned !== key) { prepare(area); planned = key; }
            rect(ctx, split, 48, w - split - 10, h - 100, 'rgba(120, 140, 220, .08)', { radius: 14 });
            title(ctx, w, p);
            vessel(ctx, [8, 56, split - 14, h - 116], p);
            micro(ctx, area, p);
            const stage = p < 0.26 ? 0 : p < 0.74 ? 1 : 2;
            text(ctx, labels.stages[stage], split + (w - split) / 2 - 40, h - 30, { size: w > 620 ? 14 : 12, color: [colors.cyan, colors.yellow, colors.green][stage] });
        },
    };
};
