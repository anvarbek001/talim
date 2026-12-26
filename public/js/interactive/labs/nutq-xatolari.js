/** Nutq xatolari: ortiqcha so'z va qo'shimcha: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    a: [['Eng', 'ort'], ['sevimliroq', 'xat'], ['→'], ['eng sevimli', 'tog']],
    b: [['beshta'], ['bola'], ['lar', 'ort', true], ['→'], ['beshta bola', 'tog']],
    c: [['Yosh', 'ort'], ['yigitcha'], ['→'], ['yigitcha', 'tog']],
    d: [['kitobni', 'xat'], ['muqovasi'], ['→'], ['kitobning muqovasi', 'tog']],
    e: [['abzal', 'xat'], ['jihozi'], ['→'], ['afzal'], ['emas'], [',', '', true], ['abzal', 'tog']],
});
