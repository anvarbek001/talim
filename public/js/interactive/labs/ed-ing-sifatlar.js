/** Zerikdimmi yoki zerikarlimi: -ed, -ing sifatlar: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['I', 'sub'], ['am'], ['bored', 'ed'], ['.', '', true]],
    b: [['The lesson', 'sub'], ['is'], ['boring', 'ing'], ['.', '', true]],
    c: [['We', 'sub'], ['are'], ['excited', 'ed'], ['about'], ['the exciting', 'ing'], ['trip'], ['.', '', true]],
    d: [['It was'], ['a tiring', 'ing'], ['day'], ['and'], ['I', 'sub'], ['feel'], ['tired', 'ed'], ['.', '', true]],
    e: [['She', 'sub'], ['is'], ['interested', 'ed'], ['in'], ['space'], ['.', '', true]],
});
