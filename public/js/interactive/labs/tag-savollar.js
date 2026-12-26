/** Question tags: gap musbat bo'lsa, tag manfiy va aksincha. */
export default ({ phrases }) => phrases({
    be: [['It'], ['is', 'verb'], ['cold today'], [',', '', true], ["isn't", 'tag'], ['it', 'tag'], ['?', '', true]],
    present: [['You'], ['like', 'verb'], ['tea'], [',', '', true], ["don't", 'tag'], ['you', 'tag'], ['?', '', true]],
    past: [['He'], ['called', 'verb'], ['you'], [',', '', true], ["didn't", 'tag'], ['he', 'tag'], ['?', '', true]],
    negative: [['She'], ["can't", 'verb'], ['drive'], [',', '', true], ['can', 'tag'], ['she', 'tag'], ['?', '', true]],
    perfect: [['They'], ['have', 'verb'], ['left'], [',', '', true], ["haven't", 'tag'], ['they', 'tag'], ['?', '', true]],
    iam: [['I'], ['am', 'verb'], ['late'], [',', '', true], ["aren't", 'tag'], ['I', 'tag'], ['?', '', true]],
    lets: [["Let's", 'verb'], ['go home'], [',', '', true], ['shall', 'tag'], ['we', 'tag'], ['?', '', true]],
});
