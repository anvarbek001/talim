/** Uyushiq bo'laklar: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    comma: [['Olma', 'uyu'], [',', 'bel', true], ["o'rik", 'uyu'], [',', 'bel', true], ['gilos', 'uyu'], ['gulladi']],
    and: [['Kitob', 'uyu'], ['va', 'bog'], ['daftar', 'uyu'], ['oldim']],
    but: [['U'], ['kichkina', 'uyu'], [',', 'bel', true], ['lekin', 'bog'], ['chaqqon', 'uyu'], ['edi']],
    before: [['Hamma', 'umu'], [':', 'bel', true], ['ota-onalar', 'uyu'], [',', 'bel', true], ['ustozlar', 'uyu'], ["yig'ildi"]],
    after: [["Tog'lar", 'uyu'], [',', 'bel', true], ['daryolar', 'uyu'], ['—', 'bel'], ['hammasi', 'umu'], ["go'zal"]],
});
