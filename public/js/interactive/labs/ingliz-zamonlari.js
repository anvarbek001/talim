/** Ingliz tilining 12 zamoni: gap bloklardan yig'iladi, ma'nosi vaqt o'qida ko'rinadi. */
export default function tenses({ wordStage, sentence, spell, timeline, params, labels, readout, info, narrow }) {
    const VERBS = { write: ['write', 'writes', 'wrote', 'written', 'writing', 'a letter'], play: ['play', 'plays', 'played', 'played', 'playing', 'chess'], read: ['read', 'reads', 'read', 'read', 'reading', 'a book'], build: ['build', 'builds', 'built', 'built', 'building', 'a house'] };
    const X = { past: -3.4, present: 0, future: 3.4 };
    wordStage({ floor: -4, target: -0.9 });
    const row = sentence({ y: narrow ? 1.6 : 0.7, size: 0.56, limit: narrow ? 7.5 : 14, closest: 13 });
    const axis = timeline([labels.past, labels.now, labels.future], -2.3);
    const refresh = () => {
        const [base, third, past, participle, ing, object] = VERBS[params.verb];
        const { subject, time, aspect, form } = params;
        const he = subject === 'She';
        const be = { past: subject === 'They' ? 'were' : 'was', present: { I: 'am', She: 'is', They: 'are' }[subject] }[time];
        const have = time === 'past' ? 'had' : he ? 'has' : 'have';
        let helpers = [];
        let verb = base;
        if (aspect === 'simple') {
            if (time === 'future') helpers = ['will'];
            else if (form === 'yes') verb = time === 'past' ? past : he ? third : base;
            else helpers = [time === 'past' ? 'did' : he ? 'does' : 'do'];
        } else if (aspect === 'continuous') [helpers, verb] = [time === 'future' ? ['will', 'be'] : [be], ing];
        else if (aspect === 'perfect') [helpers, verb] = [time === 'future' ? ['will', 'have'] : [have], participle];
        else [helpers, verb] = [time === 'future' ? ['will', 'have', 'been'] : [have, 'been'], ing];
        const who = { id: 'who', text: subject, color: 0x3f63d8, note: labels.parts.subject };
        const [first, ...rest] = helpers.map((text, i) => ({ id: `help${i}`, text, color: 0xd9822b, note: i ? undefined : labels.parts.helper }));
        const items = form === 'question'
            ? [{ ...first, text: first.text[0].toUpperCase() + first.text.slice(1) }, { ...who, text: subject === 'I' ? 'I' : subject.toLowerCase() }]
            : [who, ...(first ? [first] : [])];
        if (form === 'no') items.push({ id: 'not', text: 'not', color: 0x59607f });
        items.push(...rest, { id: 'verb', text: verb, color: 0xc9455e, note: labels.parts.verb }, { id: 'object', text: `${object}${form === 'question' ? '?' : '.'}`, color: 0x4b5378 });
        row.show(items);
        const x = X[time];
        axis.show({
            simple: time === 'present' ? { points: [-4.2, -2.8, -1.4, 0, 1.4, 2.8, 4.2] } : { points: [x] },
            continuous: { span: [x - 0.8, x + 0.8] },
            perfect: { points: [x - 1.7], link: [x - 1.7, x] },
            perfectContinuous: { span: [x - 2.3, x - 0.1], link: [x - 2.3, x] },
        }[aspect]);
        const [formula, note] = labels.tenses[`${time}_${aspect}`];
        const name = `${{ past: 'Past', present: 'Present', future: 'Future' }[time]} ${{ simple: 'Simple', continuous: 'Continuous', perfect: 'Perfect', perfectContinuous: 'Perfect Continuous' }[aspect]}`;
        readout('tense', name);
        readout('formula', formula);
        readout('sentence', spell(items));
        info(name, note);
    };
    refresh();
    return { change: refresh };
}
