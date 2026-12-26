/** Kafeda buyurtma berish: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['A table for two', 'key'], [',', '', true], ['please'], ['.', '', true]],
    b: [['Are you ready to order', 'ask'], ['?', '', true], ['—'], ["I'd like", 'key'], ['the soup'], [',', '', true], ['please'], ['.', '', true]],
    c: [['What does it', 'ask'], ['come with', 'key'], ['?', '', true], ['—'], ['It comes with'], ['rice and salad', 'ans'], ['.', '', true]],
    d: [['Excuse me', 'key'], [',', '', true], ['this soup is'], ['cold', 'ans'], ['.', '', true]],
    e: [['Could we have', 'ask'], ['the bill', 'key'], [',', '', true], ['please'], ['?', '', true]],
});
