/** Ergashgan qo'shma gaplar: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    cause: [['Biz kechikdik', 'bosh'], [',', '', true], ['chunki', 'vos'], ['avtobus buzilib qoldi', 'erg']],
    cond: [["Yomg'ir yog'", 'erg'], ['sa', 'vos', true], [',', '', true], ["o'yin bo'lmaydi", 'bosh']],
    though: [["Kech bo'l", 'erg'], ['sa ham', 'vos', true], [',', '', true], ['u ishlayverdi', 'bosh']],
    pronoun: [['Shuni', 'vos'], ['bilingki', 'bosh'], [',', '', true], ['ilm boylikdan ustun', 'erg']],
    relative: [['Kim', 'vos'], ['mehnat qilsa', 'erg'], [',', '', true], ["o'sha", 'vos'], ["rohat ko'radi", 'bosh']],
    deb: [["Imtihondan o'tay", 'erg'], ['deb', 'vos'], [',', '', true], ["u tinmay o'qidi", 'bosh']],
});
