/** Undalma va kirish so'zlar gap bo'lagi bo'lmaydi va vergul bilan ajraladi. */
export default ({ phrases }) => phrases({
    friend: [["Do'stim", 'address'], [',', '', true], ['ertaga'], ['bizga'], ['kel']],
    land: [['Ona yurtim', 'address'], [',', '', true], ['senga'], ['sodiqman']],
    middle: [['Yaxshi'], ["o'qi"], [',', '', true], ["o'g'lim", 'address']],
    maybe: [['Ehtimol', 'intro'], [',', '', true], ["yomg'ir"], ["yog'adi"]],
    sorry: [['Afsuski', 'intro'], [',', '', true], ['u'], ['kelmadi']],
    first: [['Birinchidan', 'intro'], [',', '', true], ['bu'], ['foydali'], ['ish']],
    mine: [['Menimcha', 'intro'], [',', '', true], ['sen'], ['haqsan']],
});
