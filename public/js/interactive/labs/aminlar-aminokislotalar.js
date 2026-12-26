/** Aminlar, nitrobirikmalar, aminokislotalar: molekulalarning fazoviy modellari. */
export default ({ molecules }) => molecules({
    methylamine: 'CN',
    aniline: 'C1=CC=CC=C1N',
    nitro: 'C1=CC=CC=C1N(=O)=O',
    glycine: 'NCC(=O)O',
    alanine: 'CC(N)C(=O)O',
    cysteine: 'NC(CS)C(=O)O',
    dipeptide: 'NCC(=O)NCC(=O)O',
});
