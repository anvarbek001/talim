/** Bog'lovchisiz qo'shma gaplar: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    comma: [['Quyosh botdi', 'bir'], [',', 'bel', true], ["qushlar jim bo'ldi", 'iki']],
    semi: [['Osmon ochiq, havo iliq', 'bir'], [';', 'bel', true], ["dalada ish qizg'in, hamma band", 'iki']],
    colon: [['Shoshiling', 'bir'], [':', 'bel', true], ['poyezd ketyapti', 'iki']],
    dash: [['Mehnat qilding', 'bir'], ['—', 'bel'], ["natijasini ko'rding", 'iki']],
    contrast: [["Yetti o'lcha", 'bir'], ['—', 'bel'], ['bir kes', 'iki']],
});
