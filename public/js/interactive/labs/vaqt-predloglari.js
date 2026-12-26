/** Vaqt predloglari: in, on, at: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['I was born'], ['in', 'in'], ['2011'], ['.', '', true]],
    b: [['The match is'], ['on', 'on'], ['Sunday'], ['.', '', true]],
    c: [['School starts'], ['at', 'at'], ["8 o'clock"], ['.', '', true]],
    d: [['I saw him'], ['last', 'no'], ['week'], ['.', '', true]],
    e: [['We met'], ['at', 'at'], ['noon'], ['on', 'on'], ['Friday'], ['in', 'in'], ['March'], ['.', '', true]],
});
