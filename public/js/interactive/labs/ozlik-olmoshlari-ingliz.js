/** O'zlik va egalik olmoshlari: myself, mine: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['I', 'sub'], ['cut'], ['myself', 'ref'], ['.', '', true]],
    b: [['She', 'sub'], ['made it'], ['herself', 'ref'], ['.', '', true]],
    c: [['This pen is'], ['mine', 'pos'], [',', '', true], ['that is'], ['yours', 'pos'], ['.', '', true]],
    d: [['They', 'sub'], ['help'], ['each other', 'rec'], ['.', '', true]],
    e: [['He', 'sub'], ['lives'], ['by himself', 'ref'], ['.', '', true]],
});
