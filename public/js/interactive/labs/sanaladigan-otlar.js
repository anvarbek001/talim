/** Sanaladigan va sanalmaydigan otlar bilan miqdor so'zlari. */
export default ({ phrases }) => phrases({
    many: [['How many', 'amount'], ['apples', 'count'], ['do you need'], ['?', '', true]],
    much: [['How much', 'amount'], ['water', 'mass'], ['do you drink'], ['?', '', true]],
    some: [['There is'], ['some', 'amount'], ['bread', 'mass'], ['on the table']],
    any: [["There aren't"], ['any', 'amount'], ['chairs', 'count'], ['here']],
    few: [['I have'], ['a few', 'amount'], ['friends', 'count'], ['in London']],
    little: [['Add'], ['a little', 'amount'], ['salt', 'mass']],
    unit: [['Buy'], ['two bottles of', 'amount'], ['milk', 'mass']],
    lot: [['She has'], ['a lot of', 'amount'], ['books', 'count'], ['and'], ['homework', 'mass']],
});
