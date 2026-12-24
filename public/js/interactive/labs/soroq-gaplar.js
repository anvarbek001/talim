/** So'roq gap tuzish: javob bo'lgan so'z tushib qoladi, so'roq so'z va yordamchi fe'l oldinga chiqadi. */
export default function questions({ wordStage, sentence, spell, params, labels, readout, info }) {
    const TEXTS = {
        past: { who: ['Ali', 'he'], verb: ['bought', 'buy'], help: 'did', what: 'a book', where: 'in the shop', when: 'yesterday' },
        present: { who: ['Laylo', 'she'], verb: ['reads', 'read'], help: 'does', what: 'stories', where: 'at home', when: 'every day' },
        future: { who: ['Our team', 'they'], verb: ['will play', 'play'], help: 'will', what: 'football', where: 'in Tashkent', when: 'on Sunday' },
    };
    const WORDS = { who: 'Who', what: 'What', where: 'Where', when: 'When' };
    wordStage();
    const row = sentence({ size: 0.54 });
    const refresh = () => {
        const { who, verb, help, ...rest } = TEXTS[params.text];
        const COLORS = { what: 0x2f9e6b, where: 0x8b5bd0, when: 0x3aa3c4 };
        const { ask } = params;
        const tail = (skip) => Object.keys(COLORS).filter((key) => key !== skip).map((key) => ({ id: key, text: rest[key], color: COLORS[key] }));
        const subject = { id: 'who', text: who[0], color: 0x3f63d8 };
        let items;
        if (ask === 'none') items = [subject, { id: 'verb', text: verb[0], color: 0xc9455e }, ...tail()];
        else if (ask === 'who') items = [{ id: 'who', text: 'Who', color: 0xe0a92b }, { id: 'verb', text: verb[0], color: 0xc9455e }, ...tail()];
        else {
            const first = ask === 'yes' ? [] : [{ id: ask, text: WORDS[ask], color: 0xe0a92b, note: labels.parts.question }];
            const helper = { id: 'help', text: first.length ? help : help[0].toUpperCase() + help.slice(1), color: 0xd9822b, note: labels.parts.helper };
            items = [...first, helper, { ...subject, text: who[0] === 'Our team' ? 'our team' : who[0] }, { id: 'verb', text: verb[1], color: 0xc9455e, note: labels.parts.base }, ...tail(ask)];
        }
        const last = items[items.length - 1];
        last.text += ask === 'none' ? '.' : '?';
        row.show(items);
        const [order, note] = labels.asks[ask];
        readout('sentence', spell(items));
        readout('answer', ask === 'none' ? '—' : ask === 'yes' ? `Yes, ${who[1]} ${help}.` : ask === 'who' ? who[0] : rest[ask]);
        readout('order', order);
        info(spell(items), note);
    };
    refresh();
    return { change: refresh };
}
