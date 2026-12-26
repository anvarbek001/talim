/** Takroriylik ravishlari: always, never: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['She', 'sub'], ['always', 'adv'], ['gets up', 'verb'], ['early'], ['.', '', true]],
    b: [['We', 'sub'], ['usually', 'adv'], ['have', 'verb'], ['lunch at one'], ['.', '', true]],
    c: [['He', 'sub'], ['is', 'aux'], ['often', 'adv'], ['late'], ['.', '', true]],
    d: [['Sometimes', 'adv'], ['I', 'sub'], ['walk', 'verb'], ['to school'], ['.', '', true]],
    e: [['They', 'sub'], ['rarely', 'adv'], ['watch', 'verb'], ['TV'], ['.', '', true]],
    f: [['I', 'sub'], ['have', 'aux'], ['never', 'adv'], ['seen', 'verb'], ['snow'], ['.', '', true]],
});
