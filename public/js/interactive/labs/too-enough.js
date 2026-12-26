/** Haddan ortiq yoki yetarli: too, enough: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['The tea is'], ['too', 'key'], ['hot', 'adj'], ['to drink', 'res'], ['.', '', true]],
    b: [['He is'], ['tall', 'adj'], ['enough', 'key'], ['to reach it', 'res'], ['.', '', true]],
    c: [['We have'], ['enough', 'key'], ['time', 'noun'], ['.', '', true]],
    d: [['There are'], ['too many', 'key'], ['cars', 'noun'], ['.', '', true]],
    e: [["Don't eat"], ['too much', 'key'], ['sugar', 'noun'], ['.', '', true]],
});
