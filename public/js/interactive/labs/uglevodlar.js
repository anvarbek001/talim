/** Uglevodlar: glukoza, fruktoza, saxaroza: molekulalarning fazoviy modellari. */
export default ({ molecules }) => molecules({
    chain: 'O=CC(O)C(O)C(O)C(O)CO',
    ring: 'OCC1OC(O)C(O)C(O)C1O',
    fruct: 'OCC1OC(O)(CO)C(O)C1O',
    ribose: 'OCC1OC(O)C(O)C1O',
    sucrose: 'OCC1OC(OC2(CO)OC(CO)C(O)C2O)C(O)C(O)C1O',
});
