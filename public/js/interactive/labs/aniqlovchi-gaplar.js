/** Relative clauses: bosh ot, nisbiy so'z va aniqlovchi gap. */
export default ({ phrases }) => phrases({
    who: [['The girl', 'noun'], ['who', 'link'], ['lives next door', 'clause'], ['is my friend']],
    which: [['The book', 'noun'], ['which', 'link'], ['I bought', 'clause'], ['is great']],
    where: [['This is the school', 'noun'], ['where', 'link'], ['I study', 'clause']],
    whose: [['The boy', 'noun'], ['whose', 'link'], ['bike was stolen', 'clause'], ['called the police']],
    when: [['I remember the day', 'noun'], ['when', 'link'], ['we met', 'clause']],
    omit: [['The film', 'noun'], ['∅', 'link'], ['we watched', 'clause'], ['was long']],
    extra: [['My uncle', 'noun'], [',', '', true], ['who', 'link'], ['is a pilot', 'clause'], [',', '', true], ['lives in Bukhara']],
});
