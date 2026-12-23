/** Davriy jadval sahifasi: qidiruv, turkum filtri va element oynasi. */
const { elements, categories, urls, labels } = JSON.parse(document.getElementById('ptData').textContent);
const $ = (id) => document.getElementById(id);
const byNumber = new Map(elements.map((element) => [element.z, element]));
const cells = [...document.querySelectorAll('.pt-cell')];
const legend = [...document.querySelectorAll('.pt-legend button')];
const dialog = $('ptDialog');

let activeCategory = null;
let current = null;
let atomViewer = null;
let reactionPlayer = null;

/* ----- Qidiruv va filtr ----- */
const normalize = (text) => text.toLowerCase().replace(/[‘’ʻʼ`']/g, '').replace(/ё/g, 'е');

function matches(element, query) {
    const inCategory = !activeCategory
        || (activeCategory === 'reactions' ? element.reactions.length > 0 : element.category === activeCategory);

    return inCategory && (!query
        || String(element.z) === query
        || element.symbol.toLowerCase() === query
        || (query.length > 1 && normalize(element.name).includes(query)));
}

function applyFilter() {
    const query = normalize($('ptSearch').value.trim());
    let found = 0;
    cells.forEach((cell) => {
        const visible = matches(byNumber.get(Number(cell.dataset.z)), query);
        cell.classList.toggle('is-dim', !visible);
        found += visible ? 1 : 0;
    });
    $('ptEmpty').hidden = found > 0;
}

$('ptSearch').addEventListener('input', applyFilter);
$('ptSearch').addEventListener('keydown', (event) => {
    if (event.key !== 'Enter' || !event.target.value.trim()) return;
    const first = cells.find((cell) => !cell.classList.contains('is-dim'));
    if (first) open(Number(first.dataset.z));
});
legend.forEach((button) => button.addEventListener('click', () => {
    activeCategory = activeCategory === button.dataset.category ? null : button.dataset.category;
    legend.forEach((item) => item.setAttribute('aria-pressed', String(item.dataset.category === activeCategory)));
    applyFilter();
}));

/* ----- Element oynasi ----- */
const number = (value) => String(value).replace('-', '−');
const degrees = (value) => (value === null ? labels.unknown : `${number(value)} °C`);

function renderProps(element) {
    const rows = [
        [labels.mass, element.mass],
        [labels.particles, `${element.z} / ${element.z}`],
        [labels.position, `${element.period} / ${element.group ?? '—'}`],
        [labels.phase, labels.phases[element.phase]],
        ...(element.sublimes
            ? [[labels.sublimation, degrees(element.boiling)]]
            : [[labels.melting, degrees(element.melting)], [labels.boiling, degrees(element.boiling)]]),
        [labels.electronegativity, element.electronegativity ?? '—'],
        [labels.oxidation, element.oxidation ? element.oxidation.replaceAll('-', '−') : labels.unknown],
    ];
    $('ptProps').replaceChildren(...rows.map(([label, value]) => {
        const row = document.createElement('div');
        const term = document.createElement('dt');
        const detail = document.createElement('dd');
        term.textContent = label;
        detail.textContent = value;
        row.append(term, detail);
        return row;
    }));
}

/** Formulalar serverdagi o'zgarmas ro'yxatdan keladi va faqat harf, raqam, qavsdan iborat. */
const formulaHtml = (formula) => formula.replace(/\d+/g, '<sub>$&</sub>');
const sideHtml = (side) => side.map((term) => (term.count > 1 ? term.count : '')
    + formulaHtml(term.formula)
    + ({ gas: '↑', precipitate: '↓' }[term.mark] ?? '')).join(' + ');

function renderReactions(element) {
    $('ptReactions').hidden = element.reactions.length === 0;
    $('ptEquations').replaceChildren(...element.reactions.map((reaction, index) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.innerHTML = `${sideHtml(reaction.reactants)} → ${sideHtml(reaction.products)}`;
        button.addEventListener('click', () => {
            selectReaction(element, index);
            $('ptReaction').scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        });
        return button;
    }));
    if (element.reactions.length) selectReaction(element, 0);
    else reactionPlayer?.stop();
}

async function selectReaction(element, index) {
    [...$('ptEquations').children].forEach((button, i) => button.setAttribute('aria-pressed', String(i === index)));
    $('ptReactionNote').textContent = element.reactions[index].note;
    const { createReactionPlayer } = await import(urls.reaction);
    reactionPlayer ??= createReactionPlayer($('ptReaction'), colorOf);
    if (dialog.open && current === element) reactionPlayer.play(element.reactions[index]);
}

/* Animatsiya ekranga chiqqanda boshidan boshlanadi — o'quvchi boshini o'tkazib yubormaydi. */
new IntersectionObserver(([entry]) => {
    if (entry.isIntersecting && dialog.open) reactionPlayer?.replay();
}, { threshold: 0.6 }).observe($('ptReaction'));

const symbolColors = new Map(elements.map((element) => [element.symbol, categories[element.category].color]));
const colorOf = (symbol) => symbolColors.get(symbol);

async function showAtom(element) {
    const { createAtomViewer } = await import(urls.atom);
    atomViewer ??= createAtomViewer($('ptAtom'), {
        threeUrl: urls.three,
        onMode: (mode) => document.querySelectorAll('.pt-switch button')
            .forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.mode === mode))),
    });
    if (dialog.open && current === element) atomViewer.show(element, categories[element.category].color);
}

function open(z) {
    const element = byNumber.get(z);
    if (!element) return;
    current = element;
    dialog.style.setProperty('--c', categories[element.category].color);
    $('ptNumber').textContent = element.z;
    $('ptSymbol').textContent = element.symbol;
    $('ptName').textContent = element.name;
    $('ptCategory').textContent = categories[element.category].label;
    $('ptShells').textContent = `${labels.shells}: ${element.shells.join(' · ')}`;
    $('ptUses').textContent = element.uses;
    $('ptPrev').disabled = z === 1;
    $('ptNext').disabled = z === elements.length;
    renderProps(element);
    if (!dialog.open) dialog.showModal();
    dialog.querySelector('.pt-body').scrollTop = 0;
    renderReactions(element);
    showAtom(element);
    history.replaceState(null, '', `#${element.symbol}`);
}

cells.forEach((cell) => cell.addEventListener('click', () => open(Number(cell.dataset.z))));
$('ptPrev').addEventListener('click', () => open(current.z - 1));
$('ptNext').addEventListener('click', () => open(current.z + 1));
$('ptClose').addEventListener('click', () => dialog.close());
$('ptReplay').addEventListener('click', () => reactionPlayer?.replay());
document.querySelectorAll('.pt-switch button').forEach((button) => button.addEventListener('click', () => atomViewer?.setMode(button.dataset.mode)));
dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
dialog.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') open(current.z - 1);
    if (event.key === 'ArrowRight') open(current.z + 1);
});
dialog.addEventListener('close', () => {
    atomViewer?.stop();
    reactionPlayer?.stop();
    history.replaceState(null, '', location.pathname + location.search);
});

const linked = elements.find((element) => `#${element.symbol}` === location.hash);
if (linked) open(linked.z);
