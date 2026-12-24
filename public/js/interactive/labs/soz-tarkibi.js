/** So'z tarkibi: o'zakka yasovchi, lug'aviy va sintaktik shakl yasovchi qo'shimchalar bitta-bitta ulanadi. */
export default function wordParts({ wordStage, sentence, spell, params, labels, readout, info }) {
    wordStage();
    const row = sentence({ size: 0.62 });
    const refresh = () => {
        const items = [{ id: 'root', text: params.root, color: 0x3f63d8, note: labels.parts.root }];
        const add = (id, text, color) => items.push({ id, text, color, note: labels.parts[id], join: true });
        if (params.maker !== '-') add('maker', params.maker, 0xd9822b);
        if (params.plural) add('plural', 'lar', 0x2f9e6b);
        const vowel = /[aeiou]$/.test(spell(items));
        if (params.owner !== '-') add('owner', { 1: vowel ? 'm' : 'im', 2: vowel ? 'ng' : 'ing', 3: vowel ? 'si' : 'i' }[params.owner], 0x9a55c9);
        if (params.case !== '-') add('case', params.case, 0xc9455e);
        row.show(items);
        const word = spell(items);
        readout('word', word);
        readout('stem', params.root + (params.maker === '-' ? '' : params.maker));
        readout('count', String(items.length - 1));
        readout('kind', labels.kinds[params.maker === '-' ? 'simple' : 'derived']);
        info(word, items.length === 1 ? labels.hint : items.map(({ text, note }) => `${text} — ${note}`).join('; '));
    };
    refresh();
    return { change: refresh };
}
