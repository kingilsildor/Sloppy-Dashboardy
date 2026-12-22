import type { Locale } from '@/i18n';

const quotes: Record<Locale, string>[] = [
    {
        nl: 'Doe vandaag één ding goed. Een dutje telt ook.',
        en: 'Do one thing well today. A nap counts too.',
    },
    {
        nl: 'Wie honing wil, moet tegen een beetje gezoem kunnen.',
        en: 'If you want honey, learn to live with a little buzzing.',
    },
    {
        nl: 'Ik ben niet lui, ik ben aan het voorslapen.',
        en: 'I am not lazy, I am sleeping ahead.',
    },
    {
        nl: 'Geen boom is te hoog als er iets lekkers in hangt.',
        en: 'No tree is too tall when there is a snack in it.',
    },
    {
        nl: 'Brom gerust. Maar zeg daarna wat er is.',
        en: 'Growl all you like. Then say what is wrong.',
    },
    {
        nl: 'Een goede vacht verbergt een slechte haardag.',
        en: 'A good coat hides a bad hair day.',
    },
    {
        nl: 'De rivier haast zich al genoeg voor ons allebei.',
        en: 'The river is hurrying enough for both of us.',
    },
    {
        nl: 'Deel je zalm. Of eet sneller.',
        en: 'Share your salmon. Or eat faster.',
    },
    {
        nl: 'Maak je groot als het moet en klein als het kan.',
        en: 'Be big when you must and small when you can.',
    },
    {
        nl: 'Elke winter gaat voorbij, zeker als je hem overslaat.',
        en: 'Every winter passes, especially if you skip it.',
    },
    {
        nl: 'Schuur je rug aan een boom. Problemen lossen vanzelf op.',
        en: 'Scratch your back on a tree. Problems sort themselves out.',
    },
    {
        nl: 'Een opgeruimd hol is een opgeruimd hoofd.',
        en: 'A tidy den is a tidy mind.',
    },
    {
        nl: 'Je hoeft niet snel te zijn, als je maar bij de bessen komt.',
        en: 'You need not be fast, as long as you reach the berries.',
    },
    {
        nl: 'Sta op je achterpoten en kijk nog eens.',
        en: 'Stand on your hind legs and look again.',
    },
    {
        nl: 'Wie samen bromt, bromt minder lang.',
        en: 'Those who grumble together grumble less.',
    },
    {
        nl: 'Eerst eten, dan plannen maken.',
        en: 'Eat first, make plans later.',
    },
    {
        nl: 'Een bos is ook maar één boom tegelijk.',
        en: 'Even a forest is just one tree at a time.',
    },
    {
        nl: 'Mijn agenda is leeg tot maart.',
        en: 'My calendar is clear until March.',
    },
    {
        nl: 'Knuffelen is worstelen zonder haast.',
        en: 'Hugging is wrestling without the rush.',
    },
    {
        nl: 'Volg je neus. Hij weet waar de koelkast staat.',
        en: 'Follow your nose. It knows where the fridge is.',
    },
    {
        nl: 'Laat je poot staan waar je trots op bent.',
        en: 'Leave your paw print where you are proud of it.',
    },
    {
        nl: 'Niet elk geritsel is een avontuur.',
        en: 'Not every rustle is an adventure.',
    },
    {
        nl: 'Ook de grootste beer begon als een klein bolletje.',
        en: 'Even the biggest bear started as a little ball of fluff.',
    },
];

const DAY = 86_400_000;

export const getBearQuote = (moment: Date, locale: Locale): string => {
    const day =
        Date.UTC(moment.getFullYear(), moment.getMonth(), moment.getDate()) /
        DAY;

    return quotes[day % quotes.length][locale];
};
