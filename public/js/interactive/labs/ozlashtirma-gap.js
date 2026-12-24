/** Ko'chirma gapni o'zlashtirma gapga aylantirish: olmosh, zamon va payt so'zlari bir qadam orqaga siljiydi. */
export default function reported({ wordStage, sentence, spell, params, labels, readout, info, set }) {
    /* [id, ko'chirma, o'zlashtirma, turi]; bo'sh matn — blok yo'q. */
    const TEXTS = {
        tired: [['s', 'Aziz said,', 'Aziz said'], ['that', '', 'that', 'link'], ['p', 'I', 'he', 'pronoun'], ['v', 'am', 'was', 'tense'], ['r', 'tired', 'tired'], ['t', 'today', 'that day', 'time']],
        live: [['s', 'Laylo said,', 'Laylo said'], ['that', '', 'that', 'link'], ['p', 'I', 'she', 'pronoun'], ['v', 'live', 'lived', 'tense'], ['r', 'in', 'in'], ['t', 'Bukhara', 'Bukhara']],
        saw: [['s', 'Karim said,', 'Karim said'], ['that', '', 'that', 'link'], ['p', 'I', 'he', 'pronoun'], ['v', 'saw', 'had seen', 'tense'], ['r', 'the film', 'the film'], ['t', 'yesterday', 'the day before', 'time']],
        will: [['s', 'They said,', 'They said'], ['that', '', 'that', 'link'], ['p', 'We', 'they', 'pronoun'], ['v', 'will', 'would', 'tense'], ['r', 'come', 'come'], ['t', 'tomorrow', 'the next day', 'time']],
        where: [['s', 'She asked,', 'She asked'], ['q', 'Where', 'where'], ['v', 'do', '', 'tense'], ['p', 'you', 'I', 'pronoun'], ['r', 'work?', 'worked', 'tense']],
        yesno: [['s', 'He asked,', 'He asked'], ['q', '', 'if', 'link'], ['v', 'Do', '', 'tense'], ['p', 'you', 'I', 'pronoun'], ['r', 'like', 'liked', 'tense'], ['t', 'tea?', 'tea']],
        open: [['s', 'Mum said,', 'Mum told me'], ['q', '', 'to', 'link'], ['r', 'Open', 'open'], ['t', 'the window!', 'the window']],
    };
    const COLORS = { pronoun: 0x3f63d8, tense: 0xc9455e, time: 0x8b5bd0, link: 0xd9822b };
    wordStage();
    const row = sentence({ size: 0.54 });
    const refresh = () => {
        const indirect = params.mode === 'reported';
        const items = TEXTS[params.text].map(([id, direct, report, kind]) => ({ id, text: indirect ? report : direct, color: COLORS[kind] ?? 0x4b5378, note: indirect && kind ? labels.parts[kind] : undefined })).filter(({ text }) => text);
        row.show(items);
        const [first, ...rest] = items.map(({ text }) => text);
        readout('sentence', indirect ? `${spell(items)}.` : `${first} “${rest.join(' ')}${/[?!]$/.test(rest[rest.length - 1]) ? '' : '.'}”`);
        readout('mode', indirect ? 'Reported speech' : 'Direct speech');
        info(indirect ? 'Reported speech' : 'Direct speech', labels.notes[params.text]);
    };
    refresh();
    return { change: refresh, action() { set('mode', params.mode === 'reported' ? 'direct' : 'reported'); refresh(); } };
}
