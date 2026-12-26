/** Sodda gap turlari: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    short: [['Bahor', 'ega'], ['keldi', 'kes']],
    long: [['Yurtimizga', 'hol'], ["go'zal", 'ani'], ['bahor', 'ega'], ['keldi', 'kes']],
    noSubject: [['Bugun', 'hol'], ['erta', 'hol'], ['turishga', 'tol'], ["to'g'ri keldi", 'kes']],
    naming: [['Tun', 'kes'], ['.', '', true], ['Sokin', 'ani'], ["ko'cha", 'kes'], ['.', '', true]],
    partial: [['—'], ['Qayerga', 'hol'], ['ketyapsan', 'kes'], ['?', '', true], ['—'], ['Maktabga', 'hol'], ['.', '', true]],
    word: [['—'], ['Kitobni', 'tol'], ["o'qidingmi", 'kes'], ['?', '', true], ['—'], ['Ha', 'kes'], ['.', '', true]],
});
