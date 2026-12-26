/** Bor va yo'q: there is, there are: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['There is', 'key'], ['a park', 'obj'], ['near my house', 'pla'], ['.', '', true]],
    b: [['There are', 'key'], ['two banks', 'obj'], ['in this street', 'pla'], ['.', '', true]],
    c: [["There aren't", 'neg'], ['any shops', 'obj'], ['here', 'pla'], ['.', '', true]],
    d: [['Is there', 'key'], ['a museum', 'obj'], ['in your town', 'pla'], ['?', '', true]],
    e: [['There were', 'key'], ['a lot of people', 'obj'], ['at the concert', 'pla'], ['.', '', true]],
});
