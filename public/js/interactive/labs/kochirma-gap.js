/** Ko'chirma va o'zlashtirma gap: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    before: [['Ustoz aytdi', 'mua'], [':', 'bel', true], ['“', 'bel'], ["Kitob o'qing", 'koc', true], ['!”', 'bel', true]],
    after: [['“', 'bel'], ['Men tayyorman', 'koc', true], ['”,', 'bel', true], ['—', 'bel'], ['dedi Aziz', 'mua']],
    middle: [['“', 'bel'], ['Ertaga', 'koc', true], [',', 'bel', true], ['—', 'bel'], ['dedi onam', 'mua'], [',', 'bel', true], ['—', 'bel'], ['mehmon keladi', 'koc'], ['”.', 'bel', true]],
    indirect: [['Ustoz', 'mua'], ["kitob o'qishimizni", 'ozl'], ['aytdi', 'mua']],
});
