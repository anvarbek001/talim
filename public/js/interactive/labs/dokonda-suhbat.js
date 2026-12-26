/** Do'konda suhbat: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['Can I help you', 'ask'], ['?', '', true], ['—'], ["Yes, I'm looking for", 'key'], ['a jacket'], ['.', '', true]],
    b: [['How much', 'key'], ['is this shirt', 'ask'], ['?', '', true], ['—'], ["It's"], ['£15', 'ans'], ['.', '', true]],
    c: [['Have you got this', 'ask'], ['in a larger size', 'key'], ['?', '', true]],
    d: [['Can I', 'ask'], ['try it on', 'key'], ['?', '', true], ['—'], ['The changing rooms are over there', 'ans'], ['.', '', true]],
    e: [["It doesn't fit", 'ans'], ['.', '', true], ["I'll leave it", 'key'], ['.', '', true], ['·'], ["I'll take it", 'key'], ['!', '', true]],
});
