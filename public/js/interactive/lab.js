/**
 * Interaktiv laboratoriyalar dvigateli: boshqaruv elementlari, ko'rsatkichlar, 2D/3D sahna va vaqt.
 *
 * Har bir modul default funksiya eksport qiladi: (lab) => ({ step?, draw?, change?, action?, drag?, pick? }).
 *  - step(dt) — vaqt o'tishi (to'xtatilganda chaqirilmaydi); draw(ctx, w, h) — faqat 2D;
 *  - change(id) — boshqaruv o'zgardi; action(id) — tugma bosildi;
 *  - overlay(ctx, w, h) — 3D sahna ustidagi tekis chizma;
 *  - drag(x, y, w, h) — 2D maydonda surish; pick(id) — 3D qism bosildi (mesh.userData.pick).
 */
const config = JSON.parse(document.getElementById('labData').textContent);
const $ = (id) => document.getElementById(id);
const stage = $('labStage');
const canvas = $('labCanvas');
const params = {};
const setters = {};
const readoutCells = {};
let instance = null;
let playing = !matchMedia('(prefers-reduced-motion: reduce)').matches;

const COLORS = { text: '#E8ECFF', muted: '#8E99C7', grid: 'rgba(142, 153, 199, .18)', axis: 'rgba(200, 210, 255, .55)', blue: '#5AA9FF', cyan: '#7FE3FF', red: '#FF6B6B', yellow: '#FFD15C', green: '#5FD38D', purple: '#B79CFF', orange: '#FF9F55' };

/** Materiklarning soddalashtirilgan chegaralari: [uzunlik, kenglik]. */
const LAND = [
    [[-168, 66], [-140, 70], [-95, 72], [-80, 63], [-64, 60], [-56, 52], [-70, 43], [-81, 31], [-81, 25], [-90, 30], [-97, 26], [-97, 20], [-88, 21], [-83, 10], [-78, 8], [-92, 15], [-105, 20], [-115, 31], [-124, 40], [-125, 49], [-135, 58], [-152, 59], [-165, 55]],
    [[-70, 78], [-30, 83], [-20, 72], [-42, 60], [-53, 67]],
    [[-78, 8], [-60, 10], [-50, 0], [-35, -6], [-39, -18], [-48, -27], [-58, -38], [-66, -47], [-69, -55], [-74, -50], [-71, -30], [-70, -18], [-81, -5]],
    [[-6, 35], [10, 37], [32, 31], [43, 12], [51, 11], [40, -5], [40, -16], [33, -27], [26, -34], [18, -34], [12, -17], [9, 2], [-8, 5], [-17, 14], [-16, 24]],
    [[-9, 43], [-9, 37], [0, 38], [4, 43], [14, 40], [18, 40], [22, 37], [27, 41], [36, 36], [34, 30], [43, 13], [58, 20], [50, 29], [60, 25], [67, 24], [73, 18], [77, 8], [80, 15], [88, 22], [95, 16], [98, 8], [103, 2], [105, 10], [109, 20], [121, 30], [122, 39], [128, 35], [130, 43], [141, 53], [156, 51], [163, 60], [180, 65], [180, 70], [140, 73], [105, 77], [70, 72], [45, 68], [28, 71], [12, 65], [5, 61], [10, 57], [4, 52], [-2, 48]],
    [[-5, 50], [1, 52], [-3, 58], [-6, 56]], [[131, 32], [140, 36], [142, 44], [136, 37]], [[44, -25], [50, -15], [47, -25]],
    [[114, -22], [130, -12], [137, -12], [142, -11], [153, -27], [149, -38], [138, -34], [129, -32], [115, -34]],
    [[109, 2], [117, 6], [118, -3], [110, -3]], [[95, 5], [105, -5], [102, -4]], [[131, -1], [147, -6], [150, -10], [138, -8]], [[173, -35], [178, -38], [168, -46]],
];

/* ----- O'lchov birliklari: ruscha sahifada "2 m/s" o'rniga "2 м/с" yoziladi ----- */
const UNITS = {
    'Ω·mm²/m': 'Ом·мм²/м', 'N·m²/kg²': 'Н·м²/кг²', 'J/(kg·°C)': 'Дж/(кг·°C)', 'MW/m²': 'МВт/м²', 'MJ/kg': 'МДж/кг', 'kJ/kg': 'кДж/кг', 'kV/m': 'кВ/м', 'V/cm': 'В/см', 'V/m': 'В/м', 'km/h': 'км/ч', 'mm/s': 'мм/с', 'cm/s': 'см/с', 'l/s': 'л/с', 'rad/s': 'рад/с', 'N/m': 'Н/м', 'mm²': 'мм²',
    MeV: 'МэВ', keV: 'кэВ', eV: 'эВ', MHz: 'МГц', MPa: 'МПа', GPa: 'ГПа', kW: 'кВт', kN: 'кН', mA: 'мА', mH: 'мГн', µF: 'мкФ', µC: 'мкКл', µJ: 'мкДж', µN: 'мкН', nC: 'нКл', nm: 'нм', kΩ: 'кОм', atm: 'атм', rad: 'рад', H: 'Гн', t: 'т', u: 'а.е.м.',
    'kg/m³': 'кг/м³', 'km/s': 'км/с', 'm/s²': 'м/с²', 'm/s': 'м/с', 'kPa/K': 'кПа/К', 'ml/K': 'мл/К', 'cm²': 'см²', 'cm³': 'см³', kPa: 'кПа', Pa: 'Па', mWb: 'мВб', Hz: 'Гц',
    km: 'км', cm: 'см', mm: 'мм', ml: 'мл', kg: 'кг', m: 'м', s: 'с', g: 'г', l: 'л', N: 'Н', J: 'Дж', W: 'Вт', V: 'В', A: 'А', Ω: 'Ом', T: 'Тл', C: 'Кл', K: 'К', M: 'М', L: 'л', 'g/cm³': 'г/см³', 'g/L': 'г/л', mol: 'моль', pm: 'пм', 'mmol/L': 'ммоль/л', 'mol/L': 'моль/л', 'kJ/mol': 'кДж/моль', 'g/mol': 'г/моль', kJ: 'кДж',
};
const unitPattern = new RegExp(`([\\d⁰¹²³⁴-⁹]) (${Object.keys(UNITS).join('|')})(?![A-Za-z²³/₀-₉⁺⁻])`, 'g');
const localize = document.documentElement.lang === 'ru'
    ? (value) => String(value).replace(unitPattern, (_, digit, unit) => `${digit} ${UNITS[unit]}`)
    : (value) => value;

/* ----- 2D chizish yordamchilari ----- */
const draw2d = {
    text(ctx, value, x, y, { color = COLORS.text, size = 13, align = 'center', weight = 600, baseline = 'middle' } = {}) {
        ctx.font = `${weight} ${size}px Inter, system-ui, sans-serif`;
        ctx.textAlign = align;
        ctx.textBaseline = baseline;
        ctx.fillStyle = color;
        ctx.fillText(localize(value), x, y);
    },
    line(ctx, points, color, width = 2, dash = []) {
        ctx.beginPath();
        points.forEach(([x, y], i) => (i ? ctx.lineTo(x, y) : ctx.moveTo(x, y)));
        ctx.strokeStyle = color;
        ctx.lineWidth = width;
        ctx.lineJoin = 'round';
        ctx.lineCap = 'round';
        ctx.setLineDash(dash);
        ctx.stroke();
        ctx.setLineDash([]);
    },
    circle(ctx, x, y, radius, fill, stroke = null, width = 1) {
        ctx.beginPath();
        ctx.arc(x, y, Math.max(radius, 0), 0, Math.PI * 2);
        if (fill) { ctx.fillStyle = fill; ctx.fill(); }
        if (stroke) { ctx.strokeStyle = stroke; ctx.lineWidth = width; ctx.stroke(); }
    },
    arrow(ctx, x1, y1, x2, y2, color, width = 2.5) {
        const length = Math.hypot(x2 - x1, y2 - y1);
        if (length < 3) return;
        const angle = Math.atan2(y2 - y1, x2 - x1);
        const head = Math.min(11, length * 0.6);
        draw2d.line(ctx, [[x1, y1], [x2 - Math.cos(angle) * head * 0.7, y2 - Math.sin(angle) * head * 0.7]], color, width);
        ctx.beginPath();
        ctx.moveTo(x2, y2);
        ctx.lineTo(x2 - head * Math.cos(angle - 0.45), y2 - head * Math.sin(angle - 0.45));
        ctx.lineTo(x2 - head * Math.cos(angle + 0.45), y2 - head * Math.sin(angle + 0.45));
        ctx.closePath();
        ctx.fillStyle = color;
        ctx.fill();
    },
};

/* ----- Tayyor chizmalar: bir nechta laboratoriyada takrorlanadigan narsalar ----- */
const ATOMS = {
    H: ['#F4F6FF', 0.62], O: ['#FF5F6B', 1], C: ['#7E8AB0', 1.05], N: ['#6C8BFF', 1], S: ['#FFD15C', 1.2], P: ['#FF9F55', 1.2], Cl: ['#5FD38D', 1.2], Na: ['#C79BFF', 1.2],
    Br: ['#C8643C', 1.3], I: ['#9A5BD0', 1.4], K: ['#B08CFF', 1.35], Ca: ['#9BE0B0', 1.35], Mg: ['#A8E05F', 1.2], Fe: ['#E08A4A', 1.2], Cu: ['#E39A62', 1.2], Zn: ['#A9B4D0', 1.2], Ag: ['#DDE4F2', 1.3], Al: ['#C6D0E6', 1.2], Mn: ['#B58CD6', 1.2],
    F: ['#A6E86A', 0.95], Li: ['#D58CFF', 1.15], Be: ['#B9E37A', 1.1], B: ['#FFB5A8', 1.1], Si: ['#D9B98A', 1.2], Cr: ['#7FA6D9', 1.2], Ba: ['#6FD6A0', 1.4], Pb: ['#8C93A8', 1.35], Hg: ['#C3C9DB', 1.35], Sn: ['#A7B7C9', 1.3], Ni: ['#7CC6A4', 1.2],
};
/** Kaspiy va Qora dengizning soddalashtirilgan chizig'i, [uzunlik, kenglik]. */
const INLAND_SEAS = [
    [[47, 45], [49, 46.3], [51, 47], [53, 46.5], [51, 44.5], [52.8, 41.8], [54, 37], [50.2, 37.4], [49.4, 40], [47.6, 43]],
    [[28, 42], [30.5, 46], [33, 45.8], [34, 44.5], [37, 45.1], [41.5, 42.5], [41, 41.1], [36, 41.6], [31, 41.2], [28.6, 41.3]],
];

/** O'zbekiston chegarasining soddalashtirilgan chizig'i, [uzunlik, kenglik]. */
const UZBEKISTAN = [[55.97,41.31],[55.93,45],[58.5,45.59],[58.69,45.5],[60.24,44.78],[61.06,44.41],[62.01,43.5],[63.19,43.65],[64.9,43.73],[66.1,43],[66.02,41.99],[66.51,41.99],[66.71,41.17],[67.99,41.14],[68.26,40.66],[68.63,40.67],[69.07,41.38],[70.39,42.08],[70.96,42.27],[71.26,42.17],[70.42,41.52],[71.16,41.14],[71.87,41.39],[73.06,40.87],[71.77,40.15],[71.01,40.24],[70.6,40.22],[70.46,40.5],[70.67,40.96],[69.33,40.73],[69.01,40.09],[68.54,39.53],[67.7,39.58],[67.44,39.14],[68.18,38.9],[68.39,38.16],[67.83,37.14],[67.08,37.36],[66.52,37.36],[66.55,37.97],[65.22,38.4],[64.17,38.89],[63.52,39.36],[62.37,40.05],[61.88,41.08],[61.55,41.27],[60.47,41.22],[60.08,41.43],[59.98,42.22],[58.63,42.75],[57.79,42.17],[56.93,41.83],[57.1,41.32]];

const kit = {
    /**
     * Alohida qatlam: rasm chetdagi kichik canvas'da bir marta chiziladi va tayyor holda ko'chiriladi. key o'zgarmasa,
     * qayta chizilmaydi (null — har kadrda yangilanadi). blur butun rasmga bir marta qo'llanadi, shakllarga emas.
     */
    layer() {
        const boards = [0, 1].map(() => document.createElement('canvas').getContext('2d'));
        let drawn = null;
        return (ctx, x, y, width, height, { key = null, blur = 0 }, paint) => {
            const scale = ctx.getTransform().a / (1 + blur * 0.35);
            const mark = `${key}|${width}|${height}|${scale}|${blur}`;
            if (key === null || mark !== drawn) {
                drawn = mark;
                const [sharp, soft] = boards;
                boards.forEach(({ canvas: board }) => { board.width = Math.ceil(width * scale); board.height = Math.ceil(height * scale); });
                sharp.setTransform(scale, 0, 0, scale, -x * scale, -y * scale);
                paint(sharp);
                if (blur) {
                    soft.filter = `blur(${blur * scale}px)`;
                    soft.drawImage(sharp.canvas, 0, 0);
                }
            }
            ctx.drawImage(boards[blur ? 1 : 0].canvas, x, y, width, height);
        };
    },
    /** Dunyo xaritasi (teng oraliqli proyeksiya). (uzunlik, kenglik) → ekran nuqtasi funksiyasini qaytaradi. */
    world(ctx, [left, top, right, bottom], { land = '#3F6B57', sea = '#17305A', south = -58, north = 80 } = {}) {
        const at = (lon, lat) => [left + ((lon + 180) / 360) * (right - left), top + ((north - lat) / (north - south)) * (bottom - top)];
        ctx.save();
        ctx.beginPath();
        ctx.rect(left, top, right - left, bottom - top);
        ctx.clip();
        ctx.fillStyle = sea;
        ctx.fillRect(left, top, right - left, bottom - top);
        LAND.forEach((points) => kit.shape(ctx, points.map(([lon, lat]) => at(lon, lat)), land));
        INLAND_SEAS.forEach((points) => kit.shape(ctx, points.map(([lon, lat]) => at(lon, lat)), sea));
        ctx.restore();
        return at;
    },
    /** O'zbekiston xaritasi berilgan to'rtburchak ichida. (uzunlik, kenglik) → ekran nuqtasi funksiyasini qaytaradi. */
    uzbekistan(ctx, [left, top, right, bottom], fill = '#3F6B57', stroke = '#DCE6FF') {
        const scale = Math.min((right - left) / (17.3 * 0.75), (bottom - top) / 8.6);
        const [x, y] = [(left + right) / 2, (top + bottom) / 2];
        const at = (lon, lat) => [x + (lon - 64.5) * 0.75 * scale, y - (lat - 41.4) * scale];
        kit.shape(ctx, UZBEKISTAN.map(([lon, lat]) => at(lon, lat)), fill, stroke, 2);
        return at;
    },
    atoms: ATOMS,
    rect(ctx, x, y, width, height, fill, { radius = 0, stroke = null, lineWidth = 2 } = {}) {
        ctx.beginPath();
        ctx.roundRect(x, y, Math.max(width, 0), Math.max(height, 0), radius);
        if (fill) { ctx.fillStyle = fill; ctx.fill(); }
        if (stroke) { ctx.strokeStyle = stroke; ctx.lineWidth = lineWidth; ctx.stroke(); }
    },
    shape(ctx, points, fill, stroke = null, width = 2) {
        ctx.beginPath();
        points.forEach(([x, y], i) => (i ? ctx.lineTo(x, y) : ctx.moveTo(x, y)));
        ctx.closePath();
        if (fill) { ctx.fillStyle = fill; ctx.fill(); }
        if (stroke) { ctx.strokeStyle = stroke; ctx.lineWidth = width; ctx.lineJoin = 'round'; ctx.stroke(); }
    },
    /** Matnni berilgan enga sig'dirib, qatorlarga bo'lib yozadi; oxirgi qatorning pastini qaytaradi. */
    note(ctx, value, x, y, maxWidth, { size = 12.5, color = COLORS.muted, align = 'center', weight = 600 } = {}) {
        ctx.font = `${weight} ${size}px Inter, system-ui, sans-serif`;
        const lines = [''];
        String(localize(value)).split(' ').forEach((word) => {
            const longer = `${lines[lines.length - 1]} ${word}`.trim();
            if (lines[lines.length - 1] && ctx.measureText(longer).width > maxWidth) lines.push(word);
            else lines[lines.length - 1] = longer;
        });
        lines.forEach((part, i) => draw2d.text(ctx, part, x, y + i * size * 1.35, { size, color, align, weight }));
        return y + lines.length * size * 1.35;
    },
    /** Kasr yozuvi: surat, chiziq, maxraj; markazi (x, y). */
    fraction(ctx, top, bottom, x, y, { size = 22, color = COLORS.text, weight = 800 } = {}) {
        const half = Math.max(String(top).length, String(bottom).length) * size * 0.32 + 4;
        draw2d.text(ctx, top, x, y - size * 0.68, { size, color, weight });
        draw2d.line(ctx, [[x - half, y], [x + half, y]], color, Math.max(2, size * 0.09));
        draw2d.text(ctx, bottom, x, y + size * 0.74, { size, color, weight });
    },
    /** Fazoviy nuqtani (x, y — asos, z — balandlik) tekislikka proyeksiyalovchi funksiya. */
    space(x, y, unit, turn = 0.6, tilt = 0.42) {
        const [cos, sin, rise, flat] = [Math.cos(turn), Math.sin(turn), Math.cos(tilt), Math.sin(tilt)];
        return ([a, b, c = 0]) => [x + (a * cos - b * sin) * unit, y + (a * sin + b * cos) * flat * unit - c * rise * unit];
    },
    /** Og'zi ochiq idish: level (0–1) balandlikda suyuqlik. Suyuqlik sathining y koordinatasini qaytaradi. */
    beaker(ctx, x, y, width, height, level, liquid) {
        const surface = y + height * (1 - level);
        if (level > 0) kit.rect(ctx, x, surface, width, y + height - surface, liquid, { radius: [0, 0, 8, 8] });
        draw2d.line(ctx, [[x - 4, y], [x, y + 4], [x, y + height - 6], [x + 6, y + height], [x + width - 6, y + height], [x + width, y + height - 6], [x + width, y + 4], [x + width + 4, y]], 'rgba(214, 224, 255, .75)', 2.5);
        return surface;
    },
    flame(ctx, x, y, size, clock, color = COLORS.orange) {
        const sway = Math.sin(clock * 9 + x) * size * 0.08;
        [[1, color, 0.85], [0.55, '#FFF1B8', 0.9]].forEach(([scale, fill, alpha]) => {
            const [w, h] = [size * 0.32 * scale, size * scale * (0.94 + Math.sin(clock * 13 + x) * 0.06)];
            ctx.globalAlpha = alpha;
            ctx.beginPath();
            ctx.moveTo(x + sway, y - h);
            ctx.bezierCurveTo(x + w * 0.5, y - h * 0.6, x + w * 1.5, y - h * 0.25, x, y);
            ctx.bezierCurveTo(x - w * 1.5, y - h * 0.25, x - w * 0.5, y - h * 0.6, x + sway, y - h);
            ctx.fillStyle = fill;
            ctx.fill();
        });
        ctx.globalAlpha = 1;
    },
    /** Koordinata o'qlari; qiymatni piksel nuqtaga aylantiruvchi funksiya qaytaradi. */
    axes(ctx, [left, top, right, bottom], { x = '', y = '', minX = 0, maxX = 1, minY = 0, maxY = 1 } = {}) {
        const at = (vx, vy) => [left + ((vx - minX) / (maxX - minX)) * (right - left), bottom - ((vy - minY) / (maxY - minY)) * (bottom - top)];
        const zeroY = minY < 0 ? at(0, 0)[1] : bottom;
        draw2d.line(ctx, [[left, top - 6], [left, bottom]], COLORS.axis, 1.5);
        draw2d.line(ctx, [[left, zeroY], [right + 4, zeroY]], COLORS.axis, 1.5);
        draw2d.text(ctx, y, left + 7, top - 12, { align: 'left', size: 11.5, color: COLORS.muted });
        draw2d.text(ctx, x, right + 4, bottom + 13, { align: 'right', size: 11.5, color: COLORS.muted });
        return at;
    },
    curve(ctx, at, f, from, to, color, width = 2.5, steps = 80) {
        if (to <= from) return;
        draw2d.line(ctx, Array.from({ length: steps + 1 }, (_, i) => { const x = from + ((to - from) * i) / steps; return at(x, f(x)); }), color, width);
    },
    /** Sharcha ko'rinishidagi zarracha, ichida belgisi bilan. */
    ball(ctx, x, y, radius, color, label = '') {
        draw2d.circle(ctx, x, y, radius, color);
        draw2d.circle(ctx, x - radius * 0.3, y - radius * 0.32, radius * 0.26, 'rgba(255, 255, 255, .45)');
        if (label && radius > 6) draw2d.text(ctx, label, x, y + 0.5, { size: Math.max(8, radius * 0.95), color: '#10142A', weight: 800 });
    },
    /** Molekula: atoms — [belgi, dx, dy], birlik — radius. */
    molecule(ctx, x, y, radius, atoms, { turn = 0, labels = true } = {}) {
        atoms.forEach(([symbol, dx, dy]) => kit.ball(ctx, x + (dx * Math.cos(turn) - dy * Math.sin(turn)) * radius, y + (dx * Math.sin(turn) + dy * Math.cos(turn)) * radius, radius * ATOMS[symbol][1], ATOMS[symbol][0], labels ? symbol : ''));
    },
    /** To'rtburchak ichida tartibsiz uchuvchi zarrachalar (koordinatalari 0–1 oralig'ida). */
    swarm(count, make = () => ({})) {
        const items = Array.from({ length: count }, (_, i) => {
            const angle = Math.random() * Math.PI * 2;
            return { x: Math.random(), y: Math.random(), dx: Math.cos(angle), dy: Math.sin(angle), turn: angle, ...make(i) };
        });
        return {
            items,
            step(dt, speed = 0.3) {
                items.forEach((item) => {
                    item.x += item.dx * speed * dt;
                    item.y += item.dy * speed * dt;
                    item.turn += dt * speed * 2;
                    if (item.x < 0 || item.x > 1) { item.dx = item.x < 0 ? Math.abs(item.dx) : -Math.abs(item.dx); item.x = Math.min(1, Math.max(0, item.x)); }
                    if (item.y < 0 || item.y > 1) { item.dy = item.y < 0 ? Math.abs(item.dy) : -Math.abs(item.dy); item.y = Math.min(1, Math.max(0, item.y)); }
                });
            },
            each([left, top, width, height], visit) { items.forEach((item, i) => visit(item, left + item.x * width, top + item.y * height, i)); },
        };
    },
    /** Ustunli diagramma: items — { label, value, color, shown? }. */
    bars(ctx, [left, top, right, bottom], items, max) {
        const step = (right - left) / items.length;
        draw2d.line(ctx, [[left, bottom], [right, bottom]], COLORS.axis, 1.5);
        items.forEach(({ label, value, color, shown }, i) => {
            const x = left + step * (i + 0.5);
            const tall = Math.max(0, Math.min(1, value / max)) * (bottom - top);
            kit.rect(ctx, x - step * 0.32, bottom - tall, step * 0.64, tall, color, { radius: [4, 4, 0, 0] });
            draw2d.text(ctx, label, x, bottom + 13, { size: Math.min(12, step * 0.3 + 3), color: COLORS.muted });
            if (shown) draw2d.text(ctx, shown, x, bottom - tall - 9, { size: Math.min(12, step * 0.24 + 3) });
        });
    },
};
/* ----- Tayyor chizmalar tugadi ----- */

/** Sonni ortiqcha nollarsiz, haqiqiy minus belgisi bilan yozadi. */
const format = (value, digits = 2) => {
    const text = Number(value.toFixed(digits)).toString();
    return (text === '-0' ? '0' : text).replace('-', '−');
};

/* ----- Boshqaruv elementlari ----- */
const isVisible = (condition) => !condition || Object.entries(condition).every(([id, values]) => values.includes(params[id]));
const visibility = [];

function refreshVisibility() {
    visibility.forEach(({ node, condition }) => { node.hidden = !isVisible(condition); });
    config.controls.filter((control) => control.type === 'choice').forEach((control) => {
        const current = control.options.find((option) => option.value === params[control.id]);
        if (!isVisible(current.showIf)) setters[control.id](control.options.find((option) => isVisible(option.showIf)).value);
    });
}

/* Sahna faqat kerak bo'lganda chiziladi: harakat bor payt yoki o'zgarishdan keyingi bir necha kadrda. */
let awake = 0;
let hurry = () => {};
const wake = () => { awake = 30; };

function changed(id) {
    wake();
    hurry();
    refreshVisibility();
    instance?.change?.(id);
}

function element(tag, properties = {}, ...children) {
    const node = Object.assign(document.createElement(tag), properties);
    node.append(...children);
    return node;
}

const builders = {
    range(control) {
        const output = element('output');
        const input = element('input', { type: 'range', id: `lab-${control.id}`, min: control.min, max: control.max, step: control.step });
        setters[control.id] = (value) => {
            params[control.id] = Math.min(control.max, Math.max(control.min, Number(value)));
            input.value = params[control.id];
            output.textContent = localize(`${format(params[control.id], Number.isInteger(control.step) ? 0 : 2)}${control.unit && control.unit !== '°' && control.unit !== '%' ? ' ' : ''}${control.unit}`);
        };
        input.addEventListener('input', () => { setters[control.id](input.value); changed(control.id); });
        const label = element('label', { htmlFor: input.id }, element('span', { textContent: control.label }), output);
        return element('div', {}, label, input);
    },
    choice(control) {
        const buttons = control.options.map((option) => {
            const button = element('button', { type: 'button', textContent: option.label });
            button.addEventListener('click', () => { setters[control.id](option.value); changed(control.id); });
            if (option.showIf) visibility.push({ node: button, condition: option.showIf });
            return button;
        });
        setters[control.id] = (value) => {
            params[control.id] = value;
            buttons.forEach((button, i) => button.setAttribute('aria-pressed', String(control.options[i].value === value)));
        };
        const group = element('div', { className: 'lab-options' }, ...buttons);
        group.setAttribute('role', 'group');
        group.setAttribute('aria-label', control.label);
        return element('div', {}, element('span', { className: 'lab-name', textContent: control.label }), group);
    },
    toggle(control) {
        const input = element('input', { type: 'checkbox' });
        setters[control.id] = (value) => { params[control.id] = value; input.checked = value; };
        input.addEventListener('change', () => { params[control.id] = input.checked; changed(control.id); });
        return element('div', {}, element('label', { className: 'lab-toggle' }, input, element('span', { textContent: control.label })));
    },
    button(control) {
        const button = element('button', { type: 'button', className: 'btn-primary', textContent: control.label });
        button.addEventListener('click', () => { setPlaying(true); wake(); hurry(); instance?.action?.(control.id); });
        return element('div', {}, button);
    },
};

config.controls.forEach((control) => {
    const node = builders[control.type](control);
    node.classList.add('lab-control');
    if (control.showIf) visibility.push({ node, condition: control.showIf });
    $('labControls').append(node);
    setters[control.id]?.(control.value);
});
Object.entries(config.readouts).forEach(([id, label]) => {
    readoutCells[id] = element('dd', { textContent: '—' });
    $('labReadouts').append(element('div', {}, element('dt', { textContent: label }), readoutCells[id]));
});
refreshVisibility();

/* ----- Sahna tugmalari ----- */
function setPlaying(value) {
    playing = value;
    wake();
    $('labPlay').firstElementChild.className = playing ? 'bi bi-pause-fill' : 'bi bi-play-fill';
}
setPlaying(playing);
$('labPlay').addEventListener('click', () => setPlaying(!playing));
$('labFull').hidden = !document.fullscreenEnabled;
$('labFull').addEventListener('click', () => (document.fullscreenElement ? document.exitFullscreen() : stage.requestFullscreen()));

function fail(message, error) {
    stage.classList.remove('is-loading');
    console.error(error);
    $('labMessage').textContent = message;
    $('labMessage').hidden = false;
}

/** Oddiy yozuvdagi formulani indeks va zaryadli yozuvga aylantiradi: SO4^2- → SO₄²⁻. */
const formula = (value) => String(value)
    .replace(/\^(\d*)([+-])/g, (_, digits, sign) => digits.replace(/\d/g, (digit) => '⁰¹²³⁴⁵⁶⁷⁸⁹'[digit]) + (sign === '+' ? '⁺' : '⁻'))
    .replace(/(?<=[A-Za-z)\]])\d+/g, (digits) => digits.replace(/\d/g, (digit) => '₀₁₂₃₄₅₆₇₈₉'[digit]));

const lab = {
    params,
    labels: config.labels,
    data: config.data,
    formula,
    colors: COLORS,
    format,
    ...draw2d,
    ...kit,
    /** Boshqaruv qiymatini koddan o'zgartiradi (masalan, sahnada surilganda). */
    set(id, value) { setters[id](value); refreshVisibility(); wake(); },
    readout(id, value) {
        const shown = localize(value);
        if (readoutCells[id].textContent !== shown) readoutCells[id].textContent = shown;
    },
    info(title, text) {
        $('labInfo').hidden = !title;
        if (title) $('labInfo').replaceChildren(element('strong', { textContent: title }), text);
    },
    optionLabel: (id, value = params[id]) => config.controls.find((control) => control.id === id).options.find((option) => option.value === value).label,
};

/**
 * Aniqlikni qurilma tezligiga moslaydi: kadrlar ulgurmasa, bosqichma-bosqich pasaytiradi. Tanlangan daraja eslab qolinadi,
 * keyingi mavzu qotmasdan ochiladi. Pasaytirish foyda bermasa (masalan, ekran o'zi 30 kadrli), avvalgi aniqlik qaytadi.
 */
function createQuality(most) {
    const KEY = 'labSharpness';
    const least = Math.min(most, 0.7);
    let sharpness = most;
    try { sharpness = Math.min(most, Math.max(least, Number(localStorage.getItem(KEY)) * 1.15 || most)); } catch { /* saqlanmasa ham ishlaydi */ }
    let [total, frames, before, settled] = [0, -20, null, false];
    return {
        get sharpness() { return sharpness; },
        get slow() { return sharpness < most * 0.85; },
        track(delta) {
            if (settled || delta > 0.25 || ++frames <= 0) return;
            total += delta;
            if (frames < 40) return;
            const pace = total / frames;
            [total, frames] = [0, -10];
            if (before && pace > before.pace * 0.94) {
                [sharpness, settled] = [before.sharpness, true];
            } else if (pace > 1 / 48 && sharpness > least) {
                before = { pace, sharpness };
                sharpness = Math.max(least, sharpness * (pace > 1 / 28 ? 0.65 : 0.82));
            } else {
                before = null;
            }
            try { localStorage.setItem(KEY, sharpness); } catch { /* saqlanmasa ham ishlaydi */ }
        },
    };
}

function loop(render, quality, isMoving = () => false) {
    let last = performance.now();
    let size = '';
    let inView = true;
    new IntersectionObserver(([entry]) => { inView = entry.isIntersecting; }).observe(stage);
    document.fonts?.ready.then(wake);
    const tick = (now) => {
        requestAnimationFrame(tick);
        const passed = now - last;
        /* 120–144 Hz ekranlarda har ikkinchi kadr yetarli. */
        if (passed < 9.5) return;
        last = now;
        const width = stage.clientWidth;
        const height = stage.clientHeight;
        if (size !== `${width}x${height}`) {
            size = `${width}x${height}`;
            wake();
        }
        if (!inView || !width || !height || !(playing || awake > 0 || isMoving())) return;
        awake--;
        const delta = Math.min(Math.max(passed, 0) / 1000, 0.05);
        if (playing) {
            instance.step?.(delta);
            quality.track(passed / 1000);
        }
        render(width, height, delta);
    };
    requestAnimationFrame(tick);
}

function start2d(create) {
    const ctx = canvas.getContext('2d');
    instance = create(lab);
    if (instance.drag) {
        let active = false;
        const move = (event) => {
            const box = canvas.getBoundingClientRect();
            wake();
            instance.drag(event.clientX - box.left, event.clientY - box.top, box.width, box.height);
        };
        canvas.style.cursor = 'grab';
        canvas.style.touchAction = instance.freeDrag ? 'none' : 'pan-y';
        canvas.addEventListener('pointerdown', (event) => { active = true; canvas.setPointerCapture(event.pointerId); move(event); });
        canvas.addEventListener('pointermove', (event) => { if (active || instance.hover) move(event); });
        ['pointerup', 'pointercancel'].forEach((name) => canvas.addEventListener(name, () => { active = false; wake(); instance.drop?.(); }));
    }
    stage.classList.remove('is-loading');
    const quality = createQuality(Math.min(devicePixelRatio || 1, 2));
    loop((width, height) => {
        const ratio = quality.sharpness;
        const pixelWidth = Math.round(width * ratio);
        const pixelHeight = Math.round(height * ratio);
        if (canvas.width !== pixelWidth || canvas.height !== pixelHeight) {
            canvas.width = pixelWidth;
            canvas.height = pixelHeight;
        }
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        ctx.clearRect(0, 0, width, height);
        instance.draw(ctx, width, height);
    }, quality);
}

/** Haqiqiy suratlar. Yuklanmagani yoki 6 soniyada kelmagani tashlab ketiladi: sahna o'rniga chizilgan sirtni qo'yadi. */
async function loadPhotos(files) {
    const photos = {};
    let late = false;
    const all = Promise.all(Object.entries(files).map(async ([name, url]) => {
        const image = new Image();
        image.src = url;
        try {
            await image.decode();
            if (!late) photos[name] = image;
        } catch {
            console.warn('Surat yuklanmadi:', name);
        }
    }));
    await Promise.race([all, new Promise((resolve) => { setTimeout(resolve, 6000); })]);
    late = true;
    return photos;
}

async function start3d(create) {
    const [THREE, { createRealism }, photos] = await Promise.all([import(config.three), import(config.realism), loadPhotos(config.photos)]);
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'high-performance' });
    } catch (error) {
        fail(config.noWebgl, error);
        return;
    }
    const quality = createQuality(Math.min(devicePixelRatio || 1, 1.75));
    let sharpness = quality.sharpness;
    renderer.setPixelRatio(sharpness);
    renderer.toneMapping = THREE.NeutralToneMapping;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.shadowMap.autoUpdate = false;
    renderer.localClippingEnabled = true;
    stage.classList.add('is-3d');
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, 1, 0.05, 400);
    /** Kamera nuqta atrofida aylanadi: theta — gorizontal, phi — vertikal burchak; ekran `fit` nisbatidan tor bo'lsa, kamera uzoqlashadi. */
    const view = { target: new THREE.Vector3(), distance: 12, theta: 0.5, phi: 1.15, min: 2, max: 80, fit: 1.15 };

    /** 3D ustidagi tekis chizmalar (masalan, EKG) uchun qatlam. */
    const overlay = document.createElement('canvas');
    overlay.className = 'lab-overlay';

    lab.sprite = (text, { color = COLORS.text, size = 0.5 } = {}) => {
        const board = document.createElement('canvas');
        const context = board.getContext('2d');
        const font = '600 44px Inter, system-ui, sans-serif';
        context.font = font;
        board.width = Math.ceil(context.measureText(text).width) + 20;
        board.height = 60;
        context.font = font;
        context.textBaseline = 'middle';
        context.lineWidth = 8;
        context.strokeStyle = 'rgba(16, 20, 42, .85)';
        context.strokeText(text, 10, 32);
        context.fillStyle = color;
        context.fillText(text, 10, 32);
        const texture = new THREE.CanvasTexture(board);
        texture.colorSpace = THREE.SRGBColorSpace;
        const sprite = new THREE.Sprite(new THREE.SpriteMaterial({ map: texture, depthTest: false, transparent: true, toneMapped: false }));
        sprite.scale.set((size * board.width) / board.height, size, 1);
        sprite.renderOrder = 10;
        return sprite;
    };
    /* Eski materiallar darhol emas, bir necha kadrdan keyin o'chiriladi: shunda yangi shakl tayyor sheyderdan foydalanadi va sahna qotmaydi. */
    const discarded = [];
    lab.discard = (material) => discarded.push({ material, left: 4 });
    const sweep = () => {
        while (discarded.length && --discarded[0].left < 0) {
            const { material } = discarded.shift();
            material.map?.dispose();
            material.dispose();
        }
        discarded.forEach((entry, i) => { if (i) entry.left--; });
    };
    lab.dispose = (root) => {
        root.traverse((object) => {
            object.geometry?.dispose();
            [object.material].flat().filter(Boolean).forEach(lab.discard);
        });
        root.removeFromParent();
    };
    const realism = createRealism(THREE, renderer, scene, { land: LAND, seas: INLAND_SEAS }, photos);
    const tools = { ...lab, ...realism, THREE, scene, camera, view };
    if (config.kit) Object.assign(tools, (await import(config.kit)).default(tools));
    instance = create(tools);
    if (instance.overlay) stage.insertBefore(overlay, stage.children[1]);

    const zoom = (factor) => { wake(); view.distance = Math.min(view.max, Math.max(view.min, view.distance * factor)); };
    [['labZoomIn', 0.8], ['labZoomOut', 1.25]].forEach(([id, factor]) => {
        $(id).hidden = false;
        $(id).addEventListener('click', () => zoom(factor));
    });

    /* Qo'yib yuborilgandan keyin ham model inersiya bilan biroz aylanadi. */
    const spin = { theta: 0, phi: 0 };
    const turn = () => {
        view.theta += spin.theta;
        view.phi = Math.min(2.9, Math.max(0.15, view.phi + spin.phi));
    };
    const raycaster = new THREE.Raycaster();
    let pointer = null;
    canvas.style.cursor = 'grab';
    canvas.addEventListener('pointerdown', (event) => {
        pointer = { x: event.clientX, y: event.clientY, moved: 0 };
        canvas.setPointerCapture(event.pointerId);
    });
    canvas.addEventListener('pointermove', (event) => {
        if (!pointer) return;
        const dx = event.clientX - pointer.x;
        const dy = event.clientY - pointer.y;
        Object.assign(spin, { theta: -dx * 0.008, phi: -dy * 0.008 });
        turn();
        pointer = { x: event.clientX, y: event.clientY, moved: pointer.moved + Math.abs(dx) + Math.abs(dy) };
    });
    canvas.addEventListener('pointercancel', () => { pointer = null; });
    canvas.addEventListener('pointerup', (event) => {
        const clicked = pointer && pointer.moved < 6;
        pointer = null;
        if (!clicked || !instance.pick) return;
        const box = canvas.getBoundingClientRect();
        raycaster.setFromCamera(new THREE.Vector2(((event.clientX - box.left) / box.width) * 2 - 1, 1 - ((event.clientY - box.top) / box.height) * 2), camera);
        const hit = raycaster.intersectObjects(scene.children, true).find(({ object }) => object.visible && object.userData.pick);
        if (hit) { wake(); instance.pick(hit.object.userData.pick); }
    });

    /* Sheyderlar fonda tayyorlanadi. Shu payt boshqaruv o'zgarsa, tayyorlash uzilib qolishi mumkin — unda kutilmaydi. */
    await Promise.race([renderer.compileAsync(scene, camera), new Promise((resolve) => { hurry = resolve; setTimeout(resolve, 6000); })]);
    /* Teksturalar videokartaga bo'lib-bo'lib yuklanadi: birinchi kadr sahifani qotirmaydi. */
    const textures = new Set();
    scene.traverse(({ material }) => [material].flat().filter(Boolean).forEach((entry) => Object.values(entry).forEach((value) => { if (value?.isTexture && value.image && !value.isRenderTargetTexture) textures.add(value); })));
    let started = performance.now();
    for (const texture of textures) {
        renderer.initTexture(texture);
        if (performance.now() - started > 10) {
            await new Promise((resolve) => { setTimeout(resolve); });
            started = performance.now();
        }
    }

    let size = '';
    let frames = 0;
    loop((width, height, delta) => {
        if (sharpness !== quality.sharpness) {
            sharpness = quality.sharpness;
            renderer.setPixelRatio(sharpness);
            size = '';
        }
        if (size !== `${width}x${height}`) {
            size = `${width}x${height}`;
            renderer.setSize(width, height, false);
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
        }
        /* Soya har kadrda emas, oralatib yangilanadi — ko'zga bilinmaydi, sahna esa ancha yengillashadi. */
        renderer.shadowMap.needsUpdate = frames++ % (quality.slow ? 4 : 2) === 0;
        if (playing) realism.animate(delta);
        spin.theta *= 0.92;
        spin.phi *= 0.92;
        if (!pointer) turn();
        const distance = view.distance * Math.max(1, view.fit / camera.aspect);
        camera.position.setFromSphericalCoords(distance, view.phi, view.theta).add(view.target);
        camera.lookAt(view.target);
        renderer.render(scene, camera);
        sweep();
        if (instance.overlay) {
            const ratio = Math.min(devicePixelRatio || 1, 2);
            overlay.width = Math.round(width * ratio);
            overlay.height = Math.round(height * ratio);
            const ctx = overlay.getContext('2d');
            ctx.scale(ratio, ratio);
            instance.overlay(ctx, width, height);
        }
        stage.classList.remove('is-loading');
    }, quality, () => Boolean(pointer) || Math.abs(spin.theta) + Math.abs(spin.phi) > 0.0004);
}

try {
    const { default: create } = await import(config.module);
    await (config.is3d ? start3d(create) : start2d(create));
} catch (error) {
    fail(config.failed, error);
}
