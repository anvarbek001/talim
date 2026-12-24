/** Fe'l shakllari: o'zak + inkor + zamon + shaxs-son, pastda vaqt o'qi. */
export default function verbTenses({ wordStage, sentence, spell, timeline, params, labels, readout, info, narrow }) {
    wordStage({ floor: -3.6, target: -0.7 });
    const row = sentence({ y: narrow ? 1.4 : 0.6, size: 0.58, limit: narrow ? 7 : 13, closest: 12.5 });
    const axis = timeline([labels.past, labels.now, labels.future], -1.9);
    const PRONOUNS = ['Men', 'Sen', 'U', 'Biz', 'Siz', 'Ular'];
    const LONG = { yap: ['man', 'san', 'ti', 'miz', 'siz', 'tilar'], kelasi: ['man', 'san', 'di', 'miz', 'siz', 'dilar'], other: ['man', 'san', '', 'miz', 'siz', 'lar'], di: ['m', 'ng', '', 'k', 'ngiz', 'lar'] };
    const MARKS = { di: { points: [-2] }, gan: { points: [-4] }, yap: { span: [-0.6, 0.6] }, kelasi: { points: [-1.2, 0, 1.2, 2.4, 3.6] }, ar: { points: [3.6] }, moqchi: { points: [3], link: [0, 3] } };
    const refresh = () => {
        const [base, tense, who, no] = [params.verb === 'oqi' ? "o'qi" : params.verb, params.tense, Number(params.person), params.negative];
        const vowel = !no && /[aeiou]$/.test(base);
        const items = [{ id: 'who', text: PRONOUNS[who], color: 0x4b5378 }, { id: 'root', text: base, color: 0x3f63d8, note: labels.parts.root }];
        const add = (id, text, color, note, join = true) => text && items.push({ id, text, color, note, join });
        if (no && tense !== 'moqchi') add('no', 'ma', 0x59607f, labels.parts.no);
        add('tense', { di: 'di', gan: 'gan', yap: 'yap', kelasi: vowel || no ? 'y' : 'a', ar: no ? 's' : vowel ? 'r' : 'ar', moqchi: 'moqchi' }[tense], 0xd9822b, labels.parts.tense);
        if (no && tense === 'moqchi') add('no', 'emas', 0x59607f, labels.parts.no, false);
        add('person', (LONG[tense] ?? LONG.other)[who], 0x9a55c9, labels.parts.person);
        row.show(items);
        axis.show(MARKS[tense]);
        readout('form', spell(items));
        readout('tense', labels.tenses[tense][0]);
        info(labels.tenses[tense][0], labels.tenses[tense][1]);
    };
    refresh();
    return { change: refresh };
}
