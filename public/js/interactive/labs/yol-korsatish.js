/** Yo'l so'rash va ko'rsatish: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['Excuse me'], [',', '', true], ['how do I get to', 'key'], ['the station', 'ask'], ['?', '', true]],
    b: [['Go straight on', 'key'], ['for two blocks', 'ans'], ['.', '', true]],
    c: [['Turn left', 'key'], ['at the traffic lights', 'ans'], ['.', '', true]],
    d: [['Go past', 'key'], ['the bank'], [',', '', true], ["it's"], ['on your right', 'ans'], ['.', '', true]],
    e: [['Take', 'key'], ['the number 5 bus'], ['and'], ['get off', 'key'], ['at the park', 'ans'], ['.', '', true]],
});
