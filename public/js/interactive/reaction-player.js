/**
 * Reaksiya animatsiyasi: reagent molekulalari yaqinlashadi, bog'lar uziladi va
 * xuddi shu atomlar qayta birikib mahsulotlarni hosil qiladi (atomlar soni saqlanadi).
 */
const COLORS = { H: '#F2F4FA', C: '#596073', N: '#4C6FFF', O: '#F0484E', S: '#EBC42E', P: '#F58A3C', F: '#7BD88F', Cl: '#3FBF5F', Br: '#B5532F', I: '#9152D9', Na: '#A779F0', K: '#C06BE8', Ca: '#6CCB8A', Fe: '#D9793D', Cu: '#D98B5F', Ag: '#C5CBD8', Au: '#F2C230' };
const LIGHT = new Set(['H', 'S', 'Ag', 'Au', 'F', 'Ca']);
/** Uch atomli molekulalar: H2O, SO2, NO2, O3 burchakli; CO2, BeCl2 chiziqli. */
const BENT_CENTERS = new Set(['O', 'S', 'N']);
const PHASES = { hold: 1.6, merge: 3, split: 4.4, end: 7 };
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
const ease = (t) => (t < 0.5 ? 4 * t ** 3 : 1 - (-2 * t + 2) ** 3 / 2);
const clamp = (t) => Math.max(0, Math.min(1, t));
const mix = (a, b, t) => a + (b - a) * t;
const atomSize = (symbol) => (symbol === 'H' ? 0.72 : 1);

/** Molekuladagi atomlarning markazga nisbatan joylashuvi (atom radiusi birligida). */
function moleculeShape(atoms) {
    const entries = Object.entries(atoms);
    const total = entries.reduce((sum, [, count]) => sum + count, 0);
    if (total === 1) return { radius: 1, atoms: [{ symbol: entries[0][0], x: 0, y: 0 }] };
    if (total === 2) {
        const symbols = entries.flatMap(([symbol, count]) => Array(count).fill(symbol));
        const offset = (atomSize(symbols[0]) + atomSize(symbols[1])) * 0.43;
        return { radius: offset + 1, atoms: symbols.map((symbol, i) => ({ symbol, x: i ? offset : -offset, y: 0 })) };
    }

    const heavy = entries.filter(([symbol]) => symbol !== 'H');
    const fewest = Math.min(...heavy.map(([, count]) => count));
    const center = heavy.filter(([, count]) => count === fewest).at(-1)[0];
    const outer = entries.flatMap(([symbol, count]) => Array(count - (symbol === center ? 1 : 0)).fill(symbol))
        .sort((a, b) => (a === 'H') - (b === 'H'));
    const placed = [{ symbol: center, x: 0, y: 0 }];
    let ring = 1;
    while (outer.length) {
        const batch = outer.splice(0, ring * 6);
        batch.forEach((symbol, i) => {
            const angle = total === 3
                ? Math.PI / 2 + (i ? 1 : -1) * (BENT_CENTERS.has(center) ? 0.91 : Math.PI / 2)
                : (i / batch.length) * Math.PI * 2 + ring * 0.4;
            placed.push({ symbol, x: Math.cos(angle) * ring * 1.65, y: Math.sin(angle) * ring * 1.65 });
        });
        ring++;
    }
    return { radius: (ring - 1) * 1.65 + 1, atoms: placed };
}

/** Molekulalarni qatorlarga terib, maydonga sig'adigan eng katta masshtabni tanlaydi. */
function layoutSide(terms, width, height) {
    const molecules = terms.flatMap((term) => Array.from({ length: term.count }, () => ({ mark: term.mark, ...moleculeShape(term.atoms) })));
    const gap = 0.7;
    let best = null;
    for (let rows = 1; rows <= molecules.length; rows++) {
        const perRow = Math.ceil(molecules.length / rows);
        const lines = [];
        for (let i = 0; i < molecules.length; i += perRow) lines.push(molecules.slice(i, i + perRow));
        const lineWidths = lines.map((line) => line.reduce((sum, molecule) => sum + molecule.radius * 2 + gap, gap));
        const lineHeights = lines.map((line) => Math.max(...line.map((molecule) => molecule.radius)) * 2 + gap);
        const totalHeight = lineHeights.reduce((sum, value) => sum + value, gap);
        const scale = Math.min(width / Math.max(...lineWidths), height / totalHeight, 19);
        if (!best || scale > best.scale) best = { lines, lineWidths, lineHeights, totalHeight, scale };
    }

    const atoms = [];
    let y = -best.totalHeight / 2 + gap / 2;
    best.lines.forEach((line, index) => {
        let x = -best.lineWidths[index] / 2 + gap;
        line.forEach((molecule) => {
            const centerY = y + best.lineHeights[index] / 2;
            molecule.atoms.forEach((atom) => atoms.push({
                symbol: atom.symbol,
                mark: molecule.mark,
                x: (x + molecule.radius + atom.x) * best.scale,
                y: (centerY + atom.y) * best.scale,
            }));
            x += molecule.radius * 2 + gap;
        });
        y += best.lineHeights[index];
    });
    return { atoms, scale: best.scale };
}

export function createReactionPlayer(canvas, fallbackColor) {
    const context = canvas.getContext('2d');
    let reaction = null;
    let scene = null;
    let frame = null;
    let startedAt = 0;

    function build(width, height) {
        const from = layoutSide(reaction.reactants, width - 16, height - 34);
        const to = layoutSide(reaction.products, width - 16, height - 34);
        const targets = [...to.atoms];
        scene = {
            width,
            height,
            from: from.scale,
            to: to.scale,
            atoms: from.atoms.map((atom, index) => {
                const target = targets.splice(targets.findIndex((candidate) => candidate.symbol === atom.symbol), 1)[0];
                const angle = index * 2.39996;
                const spread = Math.sqrt(index + 0.5) * Math.min(from.scale, to.scale) * 0.8;
                return { symbol: atom.symbol, start: atom, target, mixX: Math.cos(angle) * spread, mixY: Math.sin(angle) * spread };
            }),
        };
    }

    function draw(time) {
        const width = canvas.clientWidth;
        const height = canvas.clientHeight;
        if (!width || !height) return;
        const ratio = Math.min(devicePixelRatio || 1, 2);
        if (!scene || scene.width !== width || scene.height !== height) {
            canvas.width = Math.round(width * ratio);
            canvas.height = Math.round(height * ratio);
            build(width, height);
        }
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        context.clearRect(0, 0, width, height);
        context.translate(width / 2, height / 2);

        const merge = ease(clamp((time - PHASES.hold) / (PHASES.merge - PHASES.hold)));
        const split = ease(clamp((time - PHASES.merge) / (PHASES.split - PHASES.merge)));
        const drift = clamp((time - PHASES.split) / (PHASES.end - PHASES.split)) * 9;
        const flash = Math.max(0, 1 - Math.abs(time - PHASES.merge) / 0.55);
        if (flash > 0) {
            const radius = Math.min(width, height) * 0.62;
            const glow = context.createRadialGradient(0, 0, 0, 0, 0, radius);
            glow.addColorStop(0, `rgba(255, 214, 120, ${flash * 0.75})`);
            glow.addColorStop(1, 'rgba(255, 140, 60, 0)');
            context.fillStyle = glow;
            context.fillRect(-width / 2, -height / 2, width, height);
        }

        const base = mix(scene.from, scene.to, split);
        scene.atoms.forEach((atom, index) => {
            const wobble = reducedMotion ? 0 : Math.sin(time * 3 + index) * 0.7;
            const direction = { gas: -1, precipitate: 1 }[atom.target.mark] ?? 0;
            const x = mix(mix(atom.start.x, atom.mixX, merge), atom.target.x, split);
            const y = mix(mix(atom.start.y, atom.mixY, merge), atom.target.y, split) + wobble + direction * drift;
            const radius = base * atomSize(atom.symbol);
            context.beginPath();
            context.arc(x, y, radius, 0, Math.PI * 2);
            context.fillStyle = COLORS[atom.symbol] ?? fallbackColor(atom.symbol);
            context.fill();
            context.strokeStyle = 'rgba(8, 10, 24, .55)';
            context.lineWidth = 1;
            context.stroke();
            if (radius >= 6) {
                context.fillStyle = LIGHT.has(atom.symbol) ? '#161A2E' : '#fff';
                context.font = `700 ${Math.round(radius * 0.95)}px sans-serif`;
                context.textAlign = 'center';
                context.textBaseline = 'middle';
                context.fillText(atom.symbol, x, y + 0.5);
            }
        });
    }

    function run() {
        cancelAnimationFrame(frame);
        scene = null;
        startedAt = performance.now();
        const tick = (now) => {
            const time = Math.max(0, now - startedAt) / 1000;
            draw(reducedMotion ? PHASES.end : Math.min(time, PHASES.end));
            if (!reducedMotion || !scene) frame = requestAnimationFrame(tick);
        };
        frame = requestAnimationFrame(tick);
    }

    return {
        play(nextReaction) { reaction = nextReaction; run(); },
        replay() { if (reaction) run(); },
        stop() { cancelAnimationFrame(frame); },
    };
}
