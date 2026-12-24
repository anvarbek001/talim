/** Aniq va majhul nisbat: to'ldiruvchi egaga aylanib, bloklar joy almashadi. */
export default function passive({ wordStage, sentence, spell, params, labels, readout, info, set }) {
    const TEXTS = { house: ['The builders', 'the house', ['build', 'built', 'built', 'building']], cake: ['The chefs', 'the cake', ['bake', 'baked', 'baked', 'baking']], letter: ['The students', 'the letter', ['write', 'wrote', 'written', 'writing']] };
    const FORMS = {
        presentSimple: ([base, , done]) => [[[], base], [['is'], done]], pastSimple: ([, past, done]) => [[[], past], [['was'], done]], futureSimple: ([base, , done]) => [[['will'], base], [['will', 'be'], done]],
        presentContinuous: ([, , done, ing]) => [[['are'], ing], [['is', 'being'], done]], pastContinuous: ([, , done, ing]) => [[['were'], ing], [['was', 'being'], done]], presentPerfect: ([, , done]) => [[['have'], done], [['has', 'been'], done]], modal: ([base, , done]) => [[['can'], base], [['can', 'be'], done]],
    };
    const upper = (text) => text[0].toUpperCase() + text.slice(1);
    wordStage();
    const row = sentence({ size: 0.56 });
    const refresh = () => {
        const [agent, patient, forms] = TEXTS[params.text];
        const passiveVoice = params.voice === 'passive';
        const [helpers, verb] = FORMS[params.tense](forms)[passiveVoice ? 1 : 0];
        const doer = { id: 'agent', text: agent, color: 0x3f63d8, note: labels.parts.agent };
        const object = { id: 'patient', text: patient, color: 0x2f9e6b, note: labels.parts.patient };
        const middle = [...helpers.map((text, i) => ({ id: `help${i}`, text, color: 0xd9822b })), { id: 'verb', text: verb, color: 0xc9455e, note: labels.parts.verb }];
        const items = passiveVoice ? [{ ...object, text: upper(patient) }, ...middle, ...(params.agent ? [{ id: 'by', text: 'by', color: 0x59607f }, { ...doer, text: agent.toLowerCase() }] : [])] : [doer, ...middle, object];
        row.show(items);
        readout('sentence', `${spell(items)}.`);
        readout('voice', passiveVoice ? 'Passive Voice' : 'Active Voice');
        readout('formula', labels.formulas[params.tense][passiveVoice ? 1 : 0]);
        info(passiveVoice ? 'Passive Voice' : 'Active Voice', labels.notes[params.voice]);
    };
    refresh();
    return { change: refresh, action() { set('voice', params.voice === 'passive' ? 'active' : 'passive'); refresh(); } };
}
