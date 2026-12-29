/**
 * Elementlar bilan ishlaydigan mavzular. data.mode:
 *  group — bitta guruh elementlari yonma-yon; table — davriy jadvalda xossa; law — xossaning tartib raqamiga bog'liqligi;
 *  boxes — orbitallarni elektronlar bilan to'ldirish; shells — energetik pog'onalar.
 */
const SYMBOLS = 'H He Li Be B C N O F Ne Na Mg Al Si P S Cl Ar K Ca Sc Ti V Cr Mn Fe Co Ni Cu Zn Ga Ge As Se Br Kr Rb Sr Y Zr Nb Mo Tc Ru Rh Pd Ag Cd In Sn Sb Te I Xe'.split(' ');
const RADIUS = [31, 28, 128, 96, 84, 76, 71, 66, 57, 58, 166, 141, 121, 111, 107, 105, 102, 106, 203, 176, 170, 160, 153, 139, 139, 132, 126, 124, 132, 122, 122, 120, 119, 120, 120, 116, 220, 195, 190, 175, 164, 154, 147, 146, 142, 139, 145, 144, 142, 139, 139, 138, 139, 140];
const IONIZATION = [1312, 2372, 520, 900, 801, 1086, 1402, 1314, 1681, 2081, 496, 738, 578, 786, 1012, 1000, 1251, 1521, 419, 590, 633, 659, 651, 653, 717, 762, 760, 737, 745, 906, 579, 762, 947, 941, 1140, 1351, 403, 549, 600, 640, 652, 684, 702, 710, 720, 804, 731, 868, 558, 709, 834, 869, 1008, 1170];
const NEGATIVITY = [2.2, 0, 0.98, 1.57, 2.04, 2.55, 3.04, 3.44, 3.98, 0, 0.93, 1.31, 1.61, 1.9, 2.19, 2.58, 3.16, 0, 0.82, 1, 1.36, 1.54, 1.63, 1.66, 1.55, 1.83, 1.88, 1.91, 1.9, 1.65, 1.81, 2.01, 2.18, 2.55, 2.96, 3, 0.82, 0.95, 1.22, 1.33, 1.6, 2.16, 1.9, 2.2, 2.28, 2.2, 1.93, 1.69, 1.78, 1.96, 2.05, 2.1, 2.66, 2.6];
/** Guruh sahifalari uchun og'ir elementlar: [Z, qobiqlar, radius, elektrmanfiylik, suyuqlanish harorati °C]. */
const GROUP = {
    F: [9, [2, 7], 57, 3.98, -220], Cl: [17, [2, 8, 7], 102, 3.16, -101], Br: [35, [2, 8, 18, 7], 120, 2.96, -7], I: [53, [2, 8, 18, 18, 7], 139, 2.66, 114],
    O: [8, [2, 6], 66, 3.44, -219], S: [16, [2, 8, 6], 105, 2.58, 115], Se: [34, [2, 8, 18, 6], 120, 2.55, 221], Te: [52, [2, 8, 18, 18, 6], 138, 2.1, 450],
    N: [7, [2, 5], 71, 3.04, -210], P: [15, [2, 8, 5], 107, 2.19, 44], As: [33, [2, 8, 18, 5], 119, 2.18, 817], Sb: [51, [2, 8, 18, 18, 5], 139, 2.05, 631], Bi: [83, [2, 8, 18, 32, 18, 5], 148, 2.02, 271],
    C: [6, [2, 4], 76, 2.55, 3550], Si: [14, [2, 8, 4], 111, 1.9, 1414], Ge: [32, [2, 8, 18, 4], 120, 2.01, 938], Sn: [50, [2, 8, 18, 18, 4], 139, 1.96, 232], Pb: [82, [2, 8, 18, 32, 18, 4], 146, 2.33, 327],
    Be: [4, [2, 2], 96, 1.57, 1287], Mg: [12, [2, 8, 2], 141, 1.31, 650], Ca: [20, [2, 8, 8, 2], 176, 1, 842], Sr: [38, [2, 8, 18, 8, 2], 195, 0.95, 777], Ba: [56, [2, 8, 18, 18, 8, 2], 215, 0.89, 727],
};
const ORDER = [['1s', 2], ['2s', 2], ['2p', 6], ['3s', 2], ['3p', 6], ['4s', 2], ['3d', 10], ['4p', 6], ['5s', 2], ['4d', 10], ['5p', 6]];
const ODD = { 24: 's', 29: 's', 41: 's', 42: 's', 44: 's', 45: 's', 47: 's', 46: 'ss' };
const SHELL_COLORS = ['#7FE3FF', '#5FD38D', '#FFD15C', '#FF9F55', '#FF6B6B', '#B79CFF'];
const UP = '⁰¹²³⁴⁵⁶⁷⁸⁹';
const power = (n) => String(n).replace(/\d/g, (digit) => UP[digit]);

/** Pog'onachalar bo'yicha elektronlar: [['1s', 2], …], Cr va Cu kabi istisnolar bilan. */
function fill(z) {
    let left = z;
    const levels = [];
    ORDER.forEach(([name, room]) => { if (left > 0) { const n = Math.min(room, left); levels.push([name, n]); left -= n; } });
    (ODD[z] ?? '').split('').forEach(() => { const last = levels[levels.length - 1]; const before = levels[levels.length - 2]; if (last[0].endsWith('d')) { before[1]--; last[1]++; } });
    return levels.filter(([, n]) => n);
}
const shellsOf = (z) => fill(z).reduce((list, [name, n]) => { const i = Number(name[0]) - 1; list[i] = (list[i] ?? 0) + n; return list; }, []);
const outer = (z) => { const shells = shellsOf(z); return shells[shells.length - 1]; };
const place = (z) => {
    if (z === 1) return [0, 0];
    if (z === 2) return [0, 17];
    const [row, start] = z <= 10 ? [1, 3] : z <= 18 ? [2, 11] : z <= 36 ? [3, 19] : [4, 37];
    const i = z - start;
    return [row, row < 3 && i > 1 ? i + 10 : i];
};
const block = (z) => (z === 2 ? 's' : fill(z).at(-1)[0].endsWith('d') || (place(z)[1] >= 2 && place(z)[1] <= 11) ? 'd' : place(z)[1] < 2 ? 's' : 'p');
const METALLOIDS = new Set([5, 14, 32, 33, 51, 52]);
const NONMETALS = new Set([1, 2, 6, 7, 8, 9, 10, 15, 16, 17, 18, 34, 35, 36, 53, 54]);
const kindOf = (z) => (NONMETALS.has(z) ? 'nonmetal' : METALLOIDS.has(z) ? 'metalloid' : 'metal');
const heat = (t) => `hsl(${215 - 205 * Math.min(1, Math.max(0, t))}, 78%, 58%)`;

export default ({ data, params, labels, set, readout, info, format, circle, line, text, rect, ball, arrow, axes, colors, optionLabel }) => {
    let clock = 0;
    let seen = 0;

    function atom(ctx, x, y, reach, z, shells, excited = null) {
        const step = reach / (shells.length + 0.8);
        ball(ctx, x, y, Math.max(9, step * 0.72), '#FF7A6B', `+${z}`);
        shells.forEach((n, s) => {
            const orbit = step * (s + 1.6);
            circle(ctx, x, y, orbit, null, 'rgba(160, 180, 240, .35)', 1.2);
            for (let i = 0; i < n; i++) {
                if (excited && excited.shell === s && i === 0) continue;
                const angle = (i / n) * Math.PI * 2 + clock * (0.9 / (s + 1)) * (s % 2 ? -1 : 1);
                circle(ctx, x + Math.cos(angle) * orbit, y + Math.sin(angle) * orbit, Math.max(2.2, Math.min(5, step * 0.16)), SHELL_COLORS[s]);
            }
        });
        return step;
    }

    const modes = {
        group() {
            const list = data.elements;
            const values = { radius: (s) => GROUP[s][2], negativity: (s) => GROUP[s][3], melting: (s) => GROUP[s][4] };
            const refresh = () => {
                const [z, shells, radius, negativity, melting] = GROUP[params.element];
                readout('shells', shells.join(', '));
                readout('radius', `${radius} pm`);
                readout('negativity', format(negativity));
                readout('melting', `${format(melting, 0)} °C`);
                info(`${labels.names[params.element]} (${params.element}, Z = ${z})`, labels.notes[params.element]);
            };
            refresh();
            return {
                change: refresh,
                draw(ctx, w, h) {
                    const [z, shells] = GROUP[params.element];
                    const wide = w > 560;
                    const reach = Math.min(wide ? w * 0.24 : w * 0.3, h * 0.42) * (0.55 + (GROUP[params.element][2] / GROUP[list[list.length - 1]][2]) * 0.45);
                    const x = wide ? w * 0.27 : w * 0.32;
                    atom(ctx, x, h * 0.45, reach, z, shells);
                    text(ctx, params.element, x, h - 26, { size: 24, weight: 800, color: colors.yellow });
                    const [left, right, top, bottom] = [wide ? w * 0.58 : w * 0.66, w - 18, 52, h - 74];
                    const get = values[params.property];
                    const all = list.map(get);
                    const low = Math.min(0, ...all);
                    const y = (value) => bottom - ((value - low) / (Math.max(...all) - low)) * (bottom - top);
                    const step = (right - left) / list.length;
                    text(ctx, optionLabel('property'), (left + right) / 2, 24, { size: w > 560 ? 13 : 10.5, color: colors.muted });
                    line(ctx, [[left, y(0)], [right, y(0)]], colors.axis, 1.5);
                    list.forEach((symbol, i) => {
                        const grown = Math.min(1, Math.max(0, seen * 1.6 - i * 0.18));
                        const top2 = y(get(symbol) * grown);
                        const zero = y(0);
                        const on = symbol === params.element;
                        rect(ctx, left + step * (i + 0.18), Math.min(top2, zero), step * 0.64, Math.abs(zero - top2), on ? colors.yellow : '#5C74C9', { radius: 5 });
                        text(ctx, symbol, left + step * (i + 0.5), bottom + 16, { size: 14, weight: 800, color: on ? colors.yellow : colors.text });
                        text(ctx, format(get(symbol)), left + step * (i + 0.5), Math.min(top2, zero) - 10, { size: 11 });
                    });
                },
            };
        },
        table() {
            const values = { radius: RADIUS, ionization: IONIZATION, negativity: NEGATIVITY };
            const units = { radius: 'pm', ionization: 'kJ/mol', negativity: '' };
            const refresh = () => {
                const z = params.z;
                readout('element', `${SYMBOLS[z - 1]} (${z})`);
                const list = values[params.property];
                readout('value', list ? (list[z - 1] ? `${format(list[z - 1])} ${units[params.property]}`.trim() : '—') : params.property === 'block' ? `${block(z)}` : labels.kinds[kindOf(z)]);
                readout('config', fill(z).slice(-2).map(([name, n]) => name + power(n)).join(' '));
                info(optionLabel('property'), labels.notes[params.property]);
            };
            refresh();
            return {
                change: refresh,
                drag(x, y, w, h) {
                    const cell = Math.min((w - 16) / 18, (h - 120) / 5);
                    const [left, top] = [(w - cell * 18) / 2, 62];
                    const hit = SYMBOLS.findIndex((_, i) => { const [r, c] = place(i + 1); return x > left + c * cell && x < left + (c + 1) * cell && y > top + r * cell && y < top + (r + 1) * cell; });
                    if (hit >= 0) { set('z', hit + 1); refresh(); }
                },
                draw(ctx, w, h) {
                    const cell = Math.min((w - 16) / 18, (h - 120) / 5);
                    const [left, top] = [(w - cell * 18) / 2, 62];
                    const list = values[params.property];
                    const [low, high] = list ? [Math.min(...list.filter(Boolean)), Math.max(...list)] : [0, 1];
                    text(ctx, `${optionLabel('property')}: ${labels.hint}`, w / 2, 26, { size: w > 560 ? 14 : 11, color: colors.muted });
                    SYMBOLS.forEach((symbol, i) => {
                        const z = i + 1;
                        const [r, c] = place(z);
                        const [x, y] = [left + c * cell, top + r * cell];
                        const shown = Math.min(1, Math.max(0, seen * 2 - (r + c) * 0.08));
                        const on = z === params.z;
                        const color = list ? (list[i] ? heat((list[i] - low) / (high - low)) : '#39425F') : params.property === 'block' ? { s: '#FF7A6B', p: '#FFD15C', d: '#5AA9FF' }[block(z)] : { metal: '#6E9BE8', nonmetal: '#FFB454', metalloid: '#5FD38D' }[kindOf(z)];
                        ctx.globalAlpha = shown;
                        if (params.property === 'radius') {
                            rect(ctx, x + 1, y + 1, cell - 2, cell - 2, 'rgba(140, 160, 230, .1)', { radius: 5 });
                            circle(ctx, x + cell / 2, y + cell / 2, (list[i] / high) * cell * 0.49, color);
                        } else rect(ctx, x + 1, y + 1, cell - 2, cell - 2, color, { radius: 5 });
                        text(ctx, symbol, x + cell / 2, y + cell / 2, { size: Math.max(8, cell * 0.36), weight: 800, color: '#10142A' });
                        if (on) rect(ctx, x, y, cell, cell, null, { radius: 6, stroke: '#FFFFFF', lineWidth: 2.5 + Math.sin(clock * 5) });
                        ctx.globalAlpha = 1;
                    });
                    const base = top + cell * 5 + 22;
                    arrow(ctx, left + 6, base, left + cell * 11, base, colors.cyan, 3);
                    text(ctx, labels.across[params.property] ?? '', left + 6, base + 18, { size: w > 560 ? 13 : 10.5, align: 'left', color: colors.cyan });
                },
            };
        },
        law() {
            const lists = { outer: SYMBOLS.map((_, i) => outer(i + 1)), radius: RADIUS, ionization: IONIZATION };
            const last = 38;
            const refresh = () => {
                const z = params.z;
                readout('element', `${SYMBOLS[z - 1]} (${z})`);
                readout('shells', shellsOf(z).join(', '));
                readout('value', `${lists[params.property][z - 1]} ${{ outer: '', radius: 'pm', ionization: 'kJ/mol' }[params.property]}`.trim());
                info(optionLabel('property'), labels.notes[params.property]);
            };
            refresh();
            return {
                change(id) { if (id === 'property') seen = 0; refresh(); },
                draw(ctx, w, h) {
                    const list = lists[params.property].slice(0, last);
                    const at = axes(ctx, [46, 44, w - 20, h - (w > 560 ? 60 : 66)], { x: labels.x, y: optionLabel('property'), minX: 0, maxX: last, minY: 0, maxY: Math.max(...list) * 1.12 });
                    const until = Math.min(last, seen * 9);
                    [[3, 10], [11, 18], [19, 36]].forEach(([a, b], i) => { const [x1] = at(a - 0.5, 0); const [x2] = at(b + 0.5, 0); rect(ctx, x1, 44, x2 - x1, h - 104, i % 2 ? 'rgba(127, 227, 255, .07)' : 'rgba(183, 156, 255, .1)', { radius: 6 }); text(ctx, `${i + 2}`, (x1 + x2) / 2, 56, { size: 12, color: colors.muted }); });
                    line(ctx, list.slice(0, Math.max(1, Math.floor(until))).map((v, i) => at(i + 1, v)), colors.blue, 2.5);
                    list.forEach((value, i) => {
                        if (i + 1 > until) return;
                        const [x, y] = at(i + 1, value);
                        const alkali = [3, 11, 19, 37].includes(i + 1);
                        const noble = [2, 10, 18, 36].includes(i + 1);
                        const on = i + 1 === params.z;
                        circle(ctx, x, y, on ? 7 + Math.sin(clock * 5) : 4, on ? colors.yellow : alkali ? colors.red : noble ? colors.green : colors.blue);
                        if (alkali || noble || on) text(ctx, SYMBOLS[i], x, y - 14, { size: 12, weight: 800, color: on ? colors.yellow : colors.text });
                    });
                },
            };
        },
        boxes() {
            const refresh = () => {
                const z = params.z;
                const levels = fill(z);
                const boxes = levels.flatMap(([name, n]) => { const room = { s: 1, p: 3, d: 5 }[name[1]]; return Array.from({ length: room }, (_, i) => (n > i ? 1 : 0) + (n > room + i ? 1 : 0)); });
                readout('element', `${SYMBOLS[z - 1]} (${z})`);
                readout('config', levels.map(([name, n]) => name + power(n)).join(' '));
                readout('single', String(boxes.filter((n) => n === 1).length));
                info(optionLabel('rule'), labels.notes[params.rule]);
            };
            refresh();
            return {
                change(id) { if (id === 'z') seen = 1; refresh(); },
                draw(ctx, w, h) {
                    const levels = Object.fromEntries(fill(params.z));
                    const list = ORDER.filter(([name]) => params.z > 36 || !['5s', '4d', '5p'].includes(name));
                    const rowH = (h - 60) / list.length;
                    const cell = Math.min(34, rowH * 0.8, (w - 120) / 8.5);
                    const columns = { s: 62, p: 62 + cell * 1.7, d: 62 + cell * 5.4 };
                    let order = 0;
                    arrow(ctx, 22, h - 20, 22, 26, colors.axis, 2);
                    text(ctx, 'E', 34, 24, { size: 14, color: colors.muted });
                    list.forEach(([name], level) => {
                        const kind = name[1];
                        const room = { s: 1, p: 3, d: 5 }[kind];
                        const n = levels[name] ?? 0;
                        const y = h - 30 - rowH * (level + 0.5);
                        const x = columns[kind];
                        text(ctx, name, x - 15, y, { size: 13, weight: 800, color: n ? colors.text : '#56618C' });
                        for (let i = 0; i < room; i++) {
                            rect(ctx, x + i * cell, y - cell / 2, cell - 3, cell - 3, n ? 'rgba(127, 227, 255, .12)' : 'transparent', { radius: 5, stroke: n ? '#7FE3FF' : '#3D4870', lineWidth: 1.5 });
                            const inside = (n > i ? 1 : 0) + (n > room + i ? 1 : 0);
                            for (let e = 0; e < inside; e++) {
                                const born = Math.min(1, Math.max(0, (seen - (order + (e ? room : 0) + i) * 0.03) * 4));
                                const cx = x + i * cell + (cell - 3) * (e ? 0.68 : 0.32);
                                const lift = (1 - born) * -30;
                                ctx.globalAlpha = born;
                                if (e) arrow(ctx, cx, y - cell * 0.34 + lift, cx, y + cell * 0.26 + lift, colors.orange, 2.5);
                                else arrow(ctx, cx, y + cell * 0.26 + lift, cx, y - cell * 0.36 + lift, colors.yellow, 2.5);
                                ctx.globalAlpha = 1;
                            }
                        }
                        order += n;
                    });
                    const hint = { pauli: '↑↓', hund: '↑ ↑ ↑', order: '4s → 3d' }[params.rule];
                    text(ctx, SYMBOLS[params.z - 1], w - 46, h - 92, { size: 40, weight: 800, color: colors.yellow });
                    if (hint) text(ctx, hint, w - 50, 34, { size: 17, weight: 800, color: colors.orange });
                },
            };
        },
        shells() {
            let jump = 0;
            let photons = [];
            const refresh = () => {
                const shells = shellsOf(params.z);
                readout('element', `${SYMBOLS[params.z - 1]} (${params.z})`);
                readout('shells', shells.join(', '));
                readout('levels', String(shells.length));
                readout('outer', String(shells[shells.length - 1]));
                info(labels.title, jump > 0 ? labels.excited : labels.calm);
            };
            refresh();
            return {
                change() { jump = 0; refresh(); },
                action() { jump = 3; photons.push({ way: -1, age: 0 }); refresh(); },
                step(dt) {
                    if (jump > 0) { jump -= dt; if (jump <= 0) { photons.push({ way: 1, age: 0 }); refresh(); } }
                    photons.forEach((photon) => { photon.age += dt; });
                    photons = photons.filter((photon) => photon.age < 1.4);
                },
                draw(ctx, w, h) {
                    const shells = shellsOf(params.z);
                    const wide = w > 560;
                    const [x, y, reach] = [wide ? w * 0.33 : w * 0.4, h * 0.48, Math.min(h * 0.42, wide ? w * 0.29 : w * 0.36)];
                    const more = [...shells, 0];
                    const top = shells.length - 1;
                    const step = atom(ctx, x, y, reach, params.z, more, jump > 0 ? { shell: top } : null);
                    if (jump > 0) { const angle = clock * 1.2; const orbit = step * (top + 2.6); circle(ctx, x + Math.cos(angle) * orbit, y + Math.sin(angle) * orbit, 6, '#FFFFFF', colors.yellow, 2); }
                    photons.forEach(({ way, age }) => {
                        const far = reach + 20;
                        const s = way < 0 ? 1 - age / 1.4 : age / 1.4;
                        line(ctx, Array.from({ length: 24 }, (_, i) => [x + step * 2 + s * far + i * 2, y - s * far * 0.4 + Math.sin(i * 0.9 + clock * 20) * 5]), way < 0 ? colors.cyan : colors.yellow, 2.5);
                    });
                    const left = wide ? w * 0.7 : w * 0.8;
                    more.forEach((n, i) => {
                        const ly = h - 74 - (1 - 1 / (i + 1.2) ** 1.1) * (h - 130) * 1.05;
                        line(ctx, [[left, ly], [w - 16, ly]], SHELL_COLORS[i], 3);
                        const max = 2 * (i + 1) ** 2;
                        text(ctx, wide ? `n = ${i + 1}:  ${n} / ${max}` : `${n}/${max}`, wide || i % 2 ? w - 18 : left, ly - 10, { size: 12, align: wide || i % 2 ? 'right' : 'left', color: SHELL_COLORS[i] });
                    });
                },
            };
        },
    };
    const mode = modes[data.mode]();
    return {
        ...mode,
        step(dt) { clock += dt; seen += dt; mode.step?.(dt); },
    };
};
