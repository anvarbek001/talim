/**
 * Orol dengizi 1960–2018. Raqamlar: Micklin va boshq., 2020, 4.1-jadval; oradagi yillar chiziqli hisoblangan.
 * Qirg'oq sxematik: har bir havza maydoni jadvaldagi maydonga teng bo'lguncha eng chuqur kataklar suv bilan to'ldiriladi.
 */
export default function aralSea({ params, labels, readout, format, set, colors, line, circle, text }) {
    const DATA = {
        year: [1960, 1971, 1976, 1989, 2009, 2014, 2018],
        area: [67499, 60200, 55700, 39734, 7596, 6689, 9668],
        volume: [1089, 925, 763, 364, 83, 81.7, 78.9],
        level: [53.4, 51.1, 48.3, 39.1, 27, 25, 23],
        salinity: [10, 12, 14, 30, 100, 150, 150],
        small: [10, 12, 14, 30, 12, 8, 7],
        north: [6118, 5457, 5049, 2804, 3200, 3197, 3412],
    };
    const NORTH = [[60.05, 46.1], [60.0, 46.45], [60.35, 46.6], [60.75, 46.5], [61.0, 46.65], [61.5, 46.78], [61.75, 46.55], [61.5, 46.3], [61.3, 46.1], [60.95, 46.02], [60.55, 46.06]];
    const LARGE = [[58.25, 43.95], [58.2, 44.5], [58.35, 45.1], [58.55, 45.6], [58.95, 45.95], [59.3, 45.95], [59.5, 45.75], [59.75, 46.0], [60.25, 45.95], [60.8, 45.92], [61.3, 45.75], [61.75, 45.4], [61.95, 44.95], [61.75, 44.5], [61.3, 44.2], [60.85, 43.95], [60.3, 43.65], [59.75, 43.6], [59.3, 43.82], [58.85, 43.7], [58.5, 43.7]];
    const WEST = [[58.45, 44.1], [58.45, 44.6], [58.6, 45.15], [58.85, 45.65]];
    const EAST = [[60.55, 45.45], [60.6, 44.75]];
    const [W, E, S, N] = [57.7, 62.5, 43.3, 47];
    const COS = Math.cos((45 * Math.PI) / 180);
    const [GX, GY] = [150, 164];
    let shown = 1960;

    const interpolate = (list, year) => {
        const next = Math.max(1, DATA.year.findIndex((value) => value >= year));
        const t = (year - DATA.year[next - 1]) / (DATA.year[next] - DATA.year[next - 1]);
        return list[next - 1] + (list[next] - list[next - 1]) * t;
    };
    const inside = (polygon, x, y) => polygon.reduce((flag, [x1, y1], i) => {
        const [x2, y2] = polygon[(i + 1) % polygon.length];
        return y1 > y !== y2 > y && x < ((x2 - x1) * (y - y1)) / (y2 - y1) + x1 ? !flag : flag;
    }, false);
    /** Nuqtadan siniq chiziqqacha masofa, km. */
    const toPath = (path, x, y) => Math.min(...path.slice(1).map(([bx, by], i) => {
        const [ax, ay] = path[i];
        const [dx, dy, px, py] = [(bx - ax) * COS, by - ay, (x - ax) * COS, y - ay];
        const t = Math.max(0, Math.min(1, (px * dx + py * dy) / (dx * dx + dy * dy)));
        return Math.hypot(px - dx * t, py - dy * t) * 111;
    }));

    const cells = [];
    for (let gy = 0; gy < GY; gy++) {
        for (let gx = 0; gx < GX; gx++) {
            const [x, y] = [W + ((gx + 0.5) / GX) * (E - W), N - ((gy + 0.5) / GY) * (N - S)];
            const index = gy * GX + gx;
            if (inside(NORTH, x, y)) cells.push({ index, basin: 'north', depth: toPath([[60.4, 46.32], [61.1, 46.35]], x, y) });
            else if (inside(LARGE, x, y)) {
                const [west, east] = [toPath(WEST, x, y) * 1.9 - 32, toPath(EAST, x, y)];
                /* Ikki havzani shimoldagi sayoz bo'g'oz bog'lab turadi, u keyinroq quriydi. */
                const strait = toPath([WEST.at(-1), EAST[0]], x, y) * 1.2 + 34;
                cells.push({ index, basin: west < Math.min(east, strait) ? 'west' : 'east', depth: Math.min(west, east, strait) });
            }
        }
    }
    const basins = Object.fromEntries(['north', 'west', 'east'].map((name) => [name, cells.filter((cell) => cell.basin === name).sort((p, q) => p.depth - q.depth)]));
    const large = cells.filter((cell) => cell.basin !== 'north').sort((p, q) => p.depth - q.depth);
    const perCell = (67499 - 6118) / large.length;
    /* 1989-yilgacha Katta Orol yaxlit: g'arbiy va sharqiy qismlar umumiy sath bo'yicha topiladi. */
    const west = [0, 1, 2, 3].map((i) => large.slice(0, Math.round((DATA.area[i] - DATA.north[i]) / perCell)).filter((cell) => cell.basin === 'west').length * perCell);
    DATA.west = [...west, 3880, 3492, 3297];
    DATA.east = [...west.map((value, i) => DATA.area[i] - DATA.north[i] - value), 516, 0, 2959];

    const board = document.createElement('canvas');
    board.width = GX;
    board.height = GY;
    const pen = board.getContext('2d');
    let painted = null;
    function paint(year) {
        if (painted === year) return;
        painted = year;
        const image = pen.createImageData(GX, GY);
        const fill = (cell, r, g, b) => image.data.set([r, g, b, 255], cell.index * 4);
        cells.forEach((cell) => fill(cell, 214, 190, 142));
        Object.entries(basins).forEach(([name, list]) => {
            const size = name === 'north' ? 6118 / list.length : perCell;
            const count = Math.round(interpolate(DATA[name], year) / size);
            list.slice(0, count).forEach((cell, i) => { const deep = 1 - i / list.length; fill(cell, 70 - deep * 40, 160 - deep * 60, 225 - deep * 25); });
        });
        pen.putImageData(image, 0, 0);
    }

    function describe() {
        const { year } = params;
        const area = interpolate(DATA.area, year);
        readout('area', `${format(area / 1000, 1)} ${labels.thousand} ${labels.km2}`);
        readout('share', `${format((area / DATA.area[0]) * 100, 0)}%`);
        readout('volume', `${format(interpolate(DATA.volume, year), 0)} ${labels.km3}`);
        readout('level', `${format(interpolate(DATA.level, year), 1)} ${labels.meter}`);
        readout('salinity', year >= 2009 ? labels.over.replace(':value', year >= 2014 ? '150' : '100') : `${format(interpolate(DATA.salinity, year), 0)} ${labels.gram}`);
        readout('small', `${format(interpolate(DATA.small, year), 0)} ${labels.gram}`);
    }
    describe();
    let stored = 0;

    return {
        change(id) { if (id === 'year') set('move', false); if (id === 'move' && params.move && params.year >= 2018) set('year', 1960); describe(); },
        step(dt) {
            if (!params.move) return;
            stored += dt * 4;
            if (stored < 1) return;
            stored -= 1;
            if (params.year >= 2018) { set('move', false); return; }
            set('year', params.year + 1);
            describe();
        },
        draw(ctx, width, height) {
            shown = params.year;
            paint(shown);
            const wide = width > 620;
            const area = wide ? [10, 8, width * 0.56, height - 16] : [6, 4, width - 12, height * 0.66];
            const ratio = ((E - W) * COS) / (N - S);
            const mapHeight = Math.min(area[3], area[2] / ratio);
            const mapWidth = mapHeight * ratio;
            const [left, top] = [area[0] + (area[2] - mapWidth) / 2, area[1]];
            const at = (x, y) => [left + ((x - W) / (E - W)) * mapWidth, top + ((N - y) / (N - S)) * mapHeight];
            ctx.fillStyle = '#6B6250';
            ctx.fillRect(left, top, mapWidth, mapHeight);
            ctx.imageSmoothingEnabled = true;
            ctx.drawImage(board, left, top, mapWidth, mapHeight);
            [NORTH, LARGE].forEach((shape) => line(ctx, [...shape, shape[0]].map(([x, y]) => at(x, y)), 'rgba(127, 227, 255, .75)', 1.5, [4, 4]));
            line(ctx, [[62.5, 45.6], [61.9, 45.95], [61.4, 46.0], [61.05, 46.08]].map(([x, y]) => at(x, y)), colors.blue, 3);
            line(ctx, [[60.1, 43.3], [59.7, 43.45], [59.55, 43.68]].map(([x, y]) => at(x, y)), colors.blue, 3);
            if (params.names) {
                const tag = (value, x, y, options = {}) => {
                    const style = { size: wide ? 13 : 11, weight: 700, ...options };
                    ctx.lineWidth = 3;
                    ctx.strokeStyle = 'rgba(16, 20, 42, .75)';
                    ctx.font = `${style.weight} ${style.size}px Inter, system-ui, sans-serif`;
                    ctx.textAlign = style.align ?? 'center';
                    ctx.textBaseline = 'middle';
                    ctx.strokeText(value, ...at(x, y));
                    text(ctx, value, ...at(x, y), style);
                };
                tag(labels.smallSea, 59.95, 46.2, { align: 'right' });
                tag(labels.largeSea, shown < 2000 ? 60.2 : 59.2, 44.95);
                if (shown >= 1995) tag(labels.desert, 60.5, 44.2, { color: '#FFE3A8' });
                tag(labels.syr, 62.42, 45.48, { color: colors.cyan, align: 'right' });
                tag(labels.amu, 60.25, 43.42, { color: colors.cyan, align: 'left' });
                [[labels.muynak, 59.02, 43.77, 'right', -0.12, -0.13], [labels.aralsk, 61.67, 46.8, 'left', 0.1, -0.12]].forEach(([name, x, y, align, dx, dy]) => { circle(ctx, ...at(x, y), 4.5, colors.red, '#fff', 1.5); tag(name, x + dx, y + dy, { align }); });
            }
            text(ctx, String(shown), left + 12, top + 22, { align: 'left', size: 24, weight: 800 });

            const plot = wide ? [width * 0.64, 50, width - 20, height - 96] : [40, top + mapHeight + 30, width - 118, height - 24];
            if (plot[3] - plot[1] < 24) return;
            const px = (year, value) => [plot[0] + ((year - 1960) / 58) * (plot[2] - plot[0]), plot[3] - (value / 70000) * (plot[3] - plot[1])];
            line(ctx, [[plot[0], plot[1]], [plot[0], plot[3]], [plot[2], plot[3]]], colors.axis, 1.5);
            (wide ? [20, 40, 60] : [60]).forEach((value) => { line(ctx, [px(1960, value * 1000), px(2018, value * 1000)], colors.grid, 1); text(ctx, String(value), plot[0] - 6, px(1960, value * 1000)[1], { align: 'right', size: 11, color: colors.muted }); });
            [1960, 1989, 2018].forEach((year) => text(ctx, String(year), px(year, 0)[0], plot[3] + 13, { size: 11, color: colors.muted }));
            line(ctx, DATA.year.map((year, i) => px(year, DATA.area[i])), colors.cyan, 3);
            text(ctx, labels.chart, wide ? plot[0] : 12, plot[1] - 14, { align: 'left', size: 11, color: colors.muted });
            text(ctx, `- - ${labels.shore}`, width - 12, wide ? 20 : plot[1] - 14, { align: 'right', size: 11, color: colors.cyan });
            circle(ctx, ...px(shown, interpolate(DATA.area, shown)), 6, colors.yellow, '#fff', 2);
        },
    };
}
