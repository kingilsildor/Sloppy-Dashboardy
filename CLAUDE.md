# Sloppy Dashboardy

Huishouddashboard voor één huishouden met 2 à 3 accounts, op een gedeelde tablet die vaststaat. Zie `README.md` voor installatie, de werking van taken en het toevoegen van een widget.

## Altijd voor een liggende tablet

Elk scherm wordt ontworpen en nagekeken voor een tablet in landscape.

- Controleer op **1280x800** en **1024x600**, in licht en donker, in Nederlands en Engels.
- Het dashboard scrollt niet: het grid van 12 kolommen en 6 rijen vult precies het scherm. Past inhoud niet in een widget, toon dan wat past en verwijs naar een eigen pagina.
- Gebruik de breedte: zet onderdelen naast elkaar in plaats van onder elkaar. Geen horizontaal scrollen, ook niet bij lange teksten.
- Bediening is met de vinger: knoppen minstens 45px hoog, altijd `:active`-feedback, en niets dat alleen via hover bereikbaar is. Hover alleen via `mixins.hover`.
- Smallere schermen moeten bruikbaar blijven, maar zijn nooit het uitgangspunt.
- De tablet blijft dagenlang openstaan: gegevens verversen zichzelf (`usePolledJson` of `usePoll`) en de dag moet om middernacht vanzelf omslaan.
- De tablet wordt gedeeld: de ingelogde gebruiker is niet per se degene die iets doet. Vraag dus wie het was.

## Stack

Laravel 13, Fortify, Inertia v3, Vue 3 met TypeScript, Wayfinder, vue-i18n, reka-ui, @lucide/vue, grid-layout-plus en Bun. Lokaal SQLite, later PostgreSQL: schrijf queries die op beide werken.

## Code

- Geen comments in code. PHPDoc voor types mag, want PHPStan gebruikt die.
- Hergebruik eerst wat er is: `BaseButton`, `BaseDialog`, `TextField`, `ChoiceGroup` en de composables in `resources/js/composables`.
- Gebruik routes via Wayfinder (`@/routes/...`), geen losse URL's. Na een nieuwe route: `php artisan wayfinder:generate --with-form`.
- Alle teksten zijn vertaalbaar in nl (standaard) en en: `resources/js/locales` voor de frontend, `lang` voor meldingen en validatie.
- Widgets zijn per gebruiker, taken zijn gedeeld door het hele huishouden.
- De app bewaart tijden in UTC. Gebruik `app.household_timezone` voor alles wat over 'vandaag' gaat.
- `task_completions` is blijvende geschiedenis, waar later punten en een jaaroverzicht op komen. Verwijder of wijzig die niet, behalve via 'Herstel'.

### Styling

- Geen Tailwind, wel SCSS met BEM: één blok per bestand, 4 spaties, breakpoints genest in het element.
- Gebruik de kleuren en maten uit `resources/scss/_tokens.scss` en de mixins uit `_mixins.scss`. Maak geen onnodige variabelen.
- Maten zijn deelbaar door 5; margin en padding onder 45px mogen ook deelbaar door 4 zijn, en onder 12px door 2.

## Controles

Draai deze na elkaar, niet tegelijk:

1. `composer test`: Pint, PHPStan en de tests
2. `bun run lint`: opmaak, lint en types
3. `bun run build`

De build is meteen zichtbaar in een draaiende `php artisan serve`. Bouw dus alleen als de lint slaagt.

## Database

- `database/database.sqlite` bevat echte gegevens. Voer er nooit `migrate:fresh`, `db:wipe` of seeders op uit.
- Test in de browser met een aparte database en een eigen poort. Zonder `--no-reload` negeert `artisan serve` de variabele `DB_DATABASE`:

```bash
DB_DATABASE=/pad/naar/test.sqlite php artisan serve --no-reload --port=8123
```
