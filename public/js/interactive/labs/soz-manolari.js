/** So'zlarning ma'no va shakl munosabatlari: sinonim, antonim, omonim, paronim. */
export default ({ phrases }) => phrases({
    face: [['yuz', 'base'], ['bet', 'synonym'], ['chehra', 'synonym'], ['aft', 'synonym'], ['bashara', 'synonym']],
    big: [['katta', 'base'], ['ulkan', 'synonym'], ['yirik', 'synonym'], ['bahaybat', 'synonym']],
    good: [['yaxshi', 'base'], ['yomon', 'antonym']],
    early: [['erta', 'base'], ['kech', 'antonym']],
    horse: [['ot', 'base'], ['ot', 'homonym'], ['ot', 'homonym']],
    apple: [['olma', 'base'], ['olma', 'homonym']],
    century: [['asr', 'base'], ['asir', 'paronym']],
    people: [['azm', 'base'], ['azim', 'paronym']],
});
