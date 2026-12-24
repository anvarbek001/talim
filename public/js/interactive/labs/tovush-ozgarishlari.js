/** So'zga qo'shimcha qo'shilganda tovush o'zgarishi: harf bloklari almashadi, tushadi yoki orttiriladi. */
export default function soundChanges({ wordStage, sentence, params, labels, readout, info, set, onFrame }) {
    const WORDS = { qishloq: ["q i sh l o q", 'i', "q i sh l o g' i"], yurak: ['y u r a k', 'i m', 'y u r a g i m'], singil: ['s i ng i l', 'i m', 's i ng l i m'], orin: ["o' r i n", 'i', "o' r n i"], ong: ['o ng', 'l a', 'a ng l a'], son: ['s o n', 'a', 's a n a'], past: ['p a s t', 'a y', 'p a s a y'], ikki: ['i k k i', 'o v', 'i k k o v'], u: ['u', 'g a', 'u n g a'], shu: ['sh u', 'd a', 'sh u n d a'], men: ['m e n', 'n i ng', 'm e n i ng'], sariq: ['s a r i q', 'a y', "s a r g' a y"] };
    wordStage();
    const row = sentence({ size: 0.62, gap: 0.5 });
    let joined = false;
    /** Harflarni umumiy eng uzun ketma-ketlik bo'yicha moslaydi: [eski indeks | -1, holat]. */
    function align(from, to) {
        const table = Array.from({ length: from.length + 1 }, () => Array(to.length + 1).fill(0));
        for (let i = from.length - 1; i >= 0; i--) for (let j = to.length - 1; j >= 0; j--) table[i][j] = from[i] === to[j] ? table[i + 1][j + 1] + 1 : Math.max(table[i + 1][j], table[i][j + 1]);
        const result = [];
        let [i, j] = [0, 0];
        while (j < to.length) {
            if (i < from.length && from[i] === to[j]) { result.push([i++, 'same']); j++; }
            else if (i < from.length && table[i + 1][j + 1] === table[i][j]) { result.push([i++, 'changed']); j++; }
            else if (i < from.length && table[i + 1][j] >= table[i][j + 1]) i++;
            else { result.push([-1, 'added']); j++; }
        }
        return result;
    }
    const refresh = (id) => {
        if (id === 'word') joined = false;
        const [root, suffix, result] = WORDS[params.word].map((part) => part.split(' '));
        const [kind, rule] = labels.words[params.word];
        const source = [...root, ...suffix];
        const items = joined
            ? align(source, result).map(([from, state], i) => ({ id: from < 0 ? `new${i}` : `${params.word}${from}`, text: result[i], join: i > 0, color: { same: from < root.length ? 0x3f63d8 : 0xd9822b, changed: 0xc9455e, added: 0x2f9e6b }[state], up: state === 'same' ? 0 : 0.3 }))
            : source.map((text, i) => ({ id: `${params.word}${i}`, text, join: i > 0 && i !== root.length, color: i < root.length ? 0x3f63d8 : 0xd9822b }));
        row.show(items);
        readout('formula', `${root.join('')} + ${suffix.join('')}`);
        readout('result', joined ? result.join('') : '?');
        readout('kind', joined ? labels.kinds[kind] : '?');
        info(joined ? result.join('') : labels.guess, joined ? rule : labels.hint);
    };
    refresh();
    return { change: refresh, action() { joined = !joined; refresh(); } };
}
