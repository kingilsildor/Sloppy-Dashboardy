import type { Locale } from '@/i18n';
import { getDayNumber } from '@/widgets/dayNumber';

const FACTS_PER_DAY = 2;

const facts: Record<Locale, string>[] = [
    {
        nl: 'Een octopus heeft drie harten.',
        en: 'An octopus has three hearts.',
    },
    {
        nl: 'Een dag op Venus duurt langer dan een jaar op Venus.',
        en: 'A day on Venus lasts longer than a year on Venus.',
    },
    {
        nl: 'Een banaan is botanisch gezien een bes. Een aardbei niet.',
        en: 'Botanically, a banana is a berry. A strawberry is not.',
    },
    {
        nl: 'De poep van een wombat heeft de vorm van een blokje.',
        en: 'Wombat droppings are shaped like cubes.',
    },
    {
        nl: 'In de zomer is de Eiffeltoren een paar centimeter hoger, omdat ijzer uitzet.',
        en: 'The Eiffel Tower is a few centimetres taller in summer, because iron expands.',
    },
    {
        nl: 'Een baby heeft meer botten dan een volwassene.',
        en: 'A baby has more bones than an adult.',
    },
    {
        nl: 'Haaien bestonden al voordat er bomen waren.',
        en: 'Sharks existed before there were trees.',
    },
    {
        nl: 'Een bliksemflits is heter dan het oppervlak van de zon.',
        en: 'A bolt of lightning is hotter than the surface of the sun.',
    },
    {
        nl: 'De kortste oorlog ooit duurde minder dan een uur: Zanzibar tegen de Britten in 1896.',
        en: 'The shortest war ever took less than an hour: Zanzibar against the British in 1896.',
    },
    {
        nl: "Flamingo's zijn roze door wat ze eten.",
        en: 'Flamingos are pink because of what they eat.',
    },
    {
        nl: 'Vlinders proeven met hun poten.',
        en: 'Butterflies taste with their feet.',
    },
    {
        nl: 'In Nederland zijn meer fietsen dan mensen.',
        en: 'The Netherlands has more bicycles than people.',
    },
    {
        nl: 'De universiteit van Oxford is ouder dan het rijk van de Azteken.',
        en: 'The University of Oxford is older than the Aztec Empire.',
    },
    {
        nl: 'Water zet uit als het bevriest. Daarom drijft ijs.',
        en: 'Water expands when it freezes. That is why ice floats.',
    },
    {
        nl: 'Zonlicht doet er ruim acht minuten over om de aarde te bereiken.',
        en: 'Sunlight takes just over eight minutes to reach the earth.',
    },
    {
        nl: 'Zeeotters houden soms elkaars poot vast als ze slapen.',
        en: 'Sea otters sometimes hold paws while they sleep.',
    },
    {
        nl: 'Het nationale dier van Schotland is de eenhoorn.',
        en: 'The national animal of Scotland is the unicorn.',
    },
    {
        nl: 'De vingerafdruk van een koala lijkt sterk op die van een mens.',
        en: "A koala's fingerprint looks a lot like a human one.",
    },
    {
        nl: 'Een kolibrie kan achteruit vliegen.',
        en: 'A hummingbird can fly backwards.',
    },
    {
        nl: 'Saturnus heeft een lagere dichtheid dan water.',
        en: 'Saturn is less dense than water.',
    },
    {
        nl: 'Een giraffe heeft net zoveel nekwervels als jij: zeven.',
        en: 'A giraffe has as many neck bones as you do: seven.',
    },
    {
        nl: 'Onder zijn witte vacht heeft een ijsbeer een zwarte huid.',
        en: 'Under its white fur, a polar bear has black skin.',
    },
    {
        nl: 'Cleopatra leefde dichter bij de maanlanding dan bij de bouw van de piramide van Cheops.',
        en: 'Cleopatra lived closer to the moon landing than to the building of the Great Pyramid.',
    },
    {
        nl: 'Geluid gaat in water ruim vier keer zo snel als in lucht.',
        en: 'Sound travels more than four times faster in water than in air.',
    },
    {
        nl: 'De hoogste vulkaan van ons zonnestelsel staat op Mars: Olympus Mons.',
        en: 'The tallest volcano in our solar system is on Mars: Olympus Mons.',
    },
    {
        nl: 'De eerste gekweekte wortels waren paars en geel, niet oranje.',
        en: 'The first cultivated carrots were purple and yellow, not orange.',
    },
    {
        nl: 'Een koe heeft één maag met vier delen.',
        en: 'A cow has one stomach with four compartments.',
    },
    {
        nl: 'Vaticaanstad is het kleinste land ter wereld, met minder dan een halve vierkante kilometer.',
        en: 'Vatican City is the smallest country in the world, at less than half a square kilometre.',
    },
    {
        nl: 'Een slak kan duizenden tanden hebben.',
        en: 'A snail can have thousands of teeth.',
    },
    {
        nl: 'Paarden kunnen staand slapen.',
        en: 'Horses can sleep standing up.',
    },
    {
        nl: 'De grootste woestijn ter wereld is Antarctica.',
        en: 'The largest desert in the world is Antarctica.',
    },
    {
        nl: 'De maan komt elk jaar bijna vier centimeter verder van de aarde te staan.',
        en: 'The moon moves almost four centimetres further from the earth every year.',
    },
    {
        nl: 'Honingbijen dansen om elkaar te vertellen waar eten te vinden is.',
        en: 'Honeybees dance to tell each other where to find food.',
    },
    { nl: 'Rusland heeft elf tijdzones.', en: 'Russia has eleven time zones.' },
    {
        nl: 'Canada heeft meer meren dan enig ander land.',
        en: 'Canada has more lakes than any other country.',
    },
    {
        nl: 'Een uil kan zijn ogen niet draaien. Daarom draait hij zijn kop zo ver.',
        en: 'An owl cannot move its eyes. That is why it turns its head so far.',
    },
    {
        nl: 'Adéliepinguïns stelen steentjes uit elkaars nest.',
        en: "Adélie penguins steal pebbles from each other's nests.",
    },
    {
        nl: 'Licht kan in één seconde ruim zeven keer de aarde rond.',
        en: 'Light can circle the earth more than seven times in one second.',
    },
    {
        nl: 'De Chinese Muur is vanaf de maan niet met het blote oog te zien.',
        en: 'The Great Wall of China cannot be seen from the moon with the naked eye.',
    },
    {
        nl: 'Goudvissen kunnen iets maandenlang onthouden.',
        en: 'Goldfish can remember things for months.',
    },
    {
        nl: 'Een pinda is geen noot, maar een peulvrucht.',
        en: 'A peanut is not a nut but a legume.',
    },
    {
        nl: 'Een krokodil kan zijn tong niet uitsteken.',
        en: 'A crocodile cannot stick out its tongue.',
    },
    {
        nl: 'Een blauwe vinvis is het grootste dier dat ooit heeft geleefd, voor zover we weten.',
        en: 'The blue whale is the largest animal that ever lived, as far as we know.',
    },
    {
        nl: 'De eerste computermuis was van hout.',
        en: 'The first computer mouse was made of wood.',
    },
];

export const getFactsOfTheDay = (moment: Date, locale: Locale): string[] => {
    const start = (getDayNumber(moment) * FACTS_PER_DAY) % facts.length;

    return facts
        .slice(start, start + FACTS_PER_DAY)
        .map((fact) => fact[locale]);
};
