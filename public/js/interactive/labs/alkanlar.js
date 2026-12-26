/** Alkanlar va sikloalkanlar: molekulalarning fazoviy modellari. */
export default ({ molecules }) => molecules({
    methane: 'C',
    ethane: 'CC',
    propane: 'CCC',
    butane: 'CCCC',
    iso: 'CC(C)C',
    hexane: 'CCCCCC',
    cycloprop: 'C1CC1',
    cyclohex: 'C1CCCCC1',
});
