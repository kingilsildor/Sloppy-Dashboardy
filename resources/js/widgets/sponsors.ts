const MINUTE = 60_000;

const sponsors = [
    'HEMA',
    'Calvé Pindakaas',
    'Douwe Egberts',
    'Tony’s Chocolonely',
    'Gamma',
    'Unox',
    'Philips',
    'Blokker',
    'De Ruijter',
    'Dopper',
    'IKEA',
    'Chocomel',
    'Bol',
    'Mora',
    'Gazelle',
    'Swiffer',
    'Hak',
    'Duyvis',
    'Kruidvat',
    'Venz',
];

export const getSponsor = (moment: Date): string =>
    sponsors[Math.floor(moment.getTime() / MINUTE) % sponsors.length];
