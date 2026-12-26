/** Gapning ifoda maqsadiga ko'ra turlari: bo'laklar turiga qarab ranglanadi. */
export default ({ phrases }) => phrases({
    tell: [['Ertaga'], ["ta'til"], ['boshlanadi'], ['.', 'bel', true]],
    ask: [['Sen'], ['kitobni'], ["o'qiding"], ['mi', 'vos', true], ['?', 'bel', true]],
    order: [['Eshikni'], ['yop'], ['ing', 'vos', true], ['.', 'bel', true]],
    wish: [['Koshki', 'vos'], ["yomg'ir"], ["yog'"], ['sa', 'vos', true], ['.', 'bel', true]],
    cry: [['Vatanimiz'], ['qanday', 'vos'], ["go'zal"], ['!', 'bel', true]],
});
