/** Imlo qoidalari: so'zdagi qiyin harf alohida blokda. */
export default ({ phrases }) => phrases({
    xh: [['x', 'key'], ['at', '', true], ['x', 'key'], ['ona', '', true], ['h', 'key'], ['ayot', '', true], ['sha'], ['h', 'key', true], ['ar', '', true]],
    oa: [['b'], ['a', 'key', true], ['hor', '', true], ['s'], ['a', 'key', true], ['vol', '', true], ['z'], ['a', 'key', true], ['mon', '', true]],
    double: [['i'], ['kk', 'key', true], ['i', '', true], ['ka'], ['tt', 'key', true], ['a', '', true], ['a'], ['ll', 'key', true], ['a', '', true]],
    sign: [['ma'], ["'", 'key', true], ['no', '', true], ['san'], ["'", 'key', true], ['at', '', true], ['e'], ["'", 'key', true], ['lon', '', true]],
    hyphen: [['katta'], ['-', 'key', true], ['kichik', '', true], ['asta'], ['-', 'key', true], ['sekin', '', true], ['besh'], ['-', 'key', true], ['oltita', '', true]],
    capital: [['S', 'key'], ['amarqand', '', true], ['A', 'key'], ['lisher', '', true], ['N', 'key'], ['avoiy', '', true]],
    join: [['bel'], ["bog'", 'key', true], ["ko'z"], ['oynak', 'key', true], ["qo'l"], ['qop', 'key', true]],
    change: [['qishlo'], ["g'", 'key', true], ['im', '', true], ['yura'], ['g', 'key', true], ['im', '', true]],
});
