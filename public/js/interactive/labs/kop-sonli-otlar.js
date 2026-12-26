/** Otlarning ko'plik shakli: o'zak va qo'shimcha. */
export default ({ phrases }) => phrases({
    s: [['book', 'stem'], ['s', 'ending', true], ['car', 'stem'], ['s', 'ending', true]],
    es: [['box', 'stem'], ['es', 'ending', true], ['watch', 'stem'], ['es', 'ending', true]],
    ies: [['cit', 'stem'], ['ies', 'ending', true], ['bab', 'stem'], ['ies', 'ending', true]],
    ys: [['boy', 'stem'], ['s', 'ending', true], ['key', 'stem'], ['s', 'ending', true]],
    ves: [['lea', 'stem'], ['ves', 'ending', true], ['kni', 'stem'], ['ves', 'ending', true]],
    irregular: [['man', 'stem'], ['→'], ['men', 'ending'], ['child', 'stem'], ['→'], ['children', 'ending']],
    same: [['sheep', 'stem'], ['→'], ['sheep', 'ending'], ['fish', 'stem'], ['→'], ['fish', 'ending']],
});
