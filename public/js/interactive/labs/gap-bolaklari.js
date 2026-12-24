/** Gap bo'laklari: har bir so'z — blok, tanlangan bo'lak ko'tarilib, so'rog'i ko'rinadi. */
export default function sentenceParts({ THREE, wordStage, sentence, spell, scene, tube, V, params, labels, readout, info, onFrame }) {
    const TEXTS = {
        ustoz: [['Kecha', 'hol', 'qachon?'], ['talabchan', 'aniqlovchi', 'qanday?'], ['ustoz', 'ega', 'kim?'], ['sinfda', 'hol', 'qayerda?'], ['yangi', 'aniqlovchi', 'qanday?'], ['mavzuni', 'toldiruvchi', 'nimani?'], ['tushuntirdi', 'kesim', 'nima qildi?']],
        sovga: [['Dildora', 'ega', 'kim?'], ["do'stiga", 'toldiruvchi', 'kimga?'], ['chiroyli', 'aniqlovchi', 'qanday?'], ['kitob', 'toldiruvchi', 'nima?'], ["sovg'a qildi", 'kesim', 'nima qildi?']],
        navoiy: [['Navoiyning', 'aniqlovchi', 'kimning?'], ['asarlari', 'ega', 'nimalar?'], ['bizga', 'toldiruvchi', 'kimga?'], ['ilhom beradi', 'kesim', 'nima qiladi?']],
        bahor: [['Bahorda', 'hol', 'qachon?'], ['qirlar', 'ega', 'nimalar?'], ['lolazorga', 'toldiruvchi', 'nimaga?'], ['aylanadi', 'kesim', 'nima qiladi?']],
    };
    const COLORS = { ega: 0x3f63d8, kesim: 0xc9455e, toldiruvchi: 0x2f9e6b, aniqlovchi: 0xd9822b, hol: 0x8b5bd0 };
    wordStage();
    const row = sentence();
    const refresh = () => {
        const words = TEXTS[params.text];
        const items = words.map(([text, part, question], i) => {
            const chosen = params.part === part;
            return { id: `${params.text}${i}`, text, color: params.part === 'all' || chosen ? COLORS[part] : 0x4b5378, note: chosen || params.part === 'all' ? (chosen ? question : labels.parts[part][0]) : undefined, up: chosen ? 0.45 : 0 };
        });
        row.show(items);
        const found = words.filter(([, part]) => part === params.part);
        readout('sentence', `${spell(items)}.`);
        readout('found', params.part === 'all' ? '—' : found.length ? found.map(([text]) => text).join(', ') : labels.none);
        readout('count', String(words.length));
        const [title, text] = labels.parts[params.part];
        info(title, text);
    };
    refresh();
    return { change: refresh };
}
