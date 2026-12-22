# Sloppy-Dashboardy
Our home assist dashboard

Link to doc -> https://docs.google.com/document/d/1iEM39j7F7beZci3gcLaQqMAjLIx9UQcgp3_fqPbK5s0/edit?usp=sharing

Wat er nog komt en in welke volgorde staat in de [roadmap](docs/roadmap.md).

## Lokaal draaien

Nodig: PHP 8.4+, Composer, Node 22+ en Bun.

```bash
composer setup
composer dev
```

De app draait dan op http://localhost:8000. Lokaal gebruikt hij SQLite; resetmails komen in `storage/logs/laravel.log`.

### Op de tablet

Het dashboard is gemaakt voor een liggende tablet: 12 kolommen en 6 rijen vullen precies het scherm. Zo open je het op een tablet in hetzelfde netwerk:

```bash
bun run build
php artisan serve --host=0.0.0.0
```

Ga op de tablet naar `http://<ip-adres van je computer>:8000`. Als schermvullende app installeren kan alleen via HTTPS.

### Accounts

Registreren staat standaard uit. Zet `REGISTRATION_ENABLED=true` in `.env`, maak de accounts aan op `/register` en zet hem daarna terug op `false`. Draait de app met `php artisan config:cache`, voer dat commando na elke wijziging opnieuw uit.

### Controles

- `composer test`: Pint, PHPStan en de tests
- `bun run lint`: opmaak, lint en types van de frontend

SCSS staat in `resources/scss` (kleuren en maten in `_tokens.scss`) en in de `<style lang="scss">` van elk Vue-component. Vertalingen staan in `resources/js/locales` en `lang`.

### Dashboards

Het huishouden heeft een gedeeld dashboard en elk account een eigen. Bovenin wissel je met één tik tussen alle dashboards, zonder opnieuw in te loggen. Iedereen in huis kan elk dashboard bekijken en aanpassen; de accountinstellingen blijven die van de ingelogde gebruiker. De keuze blijft staan tot je weer wisselt. Een widget zonder `user_id` hoort bij het huishouden.

### Schermen

Een dashboard heeft maximaal tien schermen van 12x6. Je wisselt door te vegen of met de stippen onderin. Een nieuwe widget komt op het open scherm, of op het volgende als hij daar niet past. Bij Aanpassen verplaats je een widget met de pijlen naar een ander scherm; een scherm zonder widgets verdwijnt vanzelf.

### Individueel en huishouden

Alles wat van één persoon óf van het hele huishouden kan zijn, werkt op dezelfde manier:

1. Geef de tabel een `user_id` die leeg mag zijn: `$table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete()`. Leeg betekent: van het huishouden.
2. Gebruik de trait `App\Concerns\BelongsToProfile` in het model.
3. Haal gegevens op met `Model::query()->forProfile($profile)`. `Profile::active($request)` is het dashboard dat open staat.

### Screensaver

Na 15 minuten zonder aanraking vult de klok het scherm. Per apparaat aan te passen of uit te zetten bij Instellingen > Weergave.

### Taken

Taken zijn gedeeld: iedereen met een account ziet dezelfde lijst. Zo werkt de planning:

- Een taak is te laat vanaf de dag na de geplande dag. De dag volgt `HOUSEHOLD_TIMEZONE` uit `.env` (standaard `Europe/Amsterdam`).
- Een wekelijkse taak houdt zijn vaste weekdag, ook als je hem te laat doet. Bij 'om de zoveel dagen' telt de app vanaf de dag dat je hem doet.
- Bij 'om de beurt' is degene aan de beurt die de taak het langst niet heeft gedaan.
- Alleen de laatste keer van een taak kun je ongedaan maken. De geschiedenis staat in `task_completions` en blijft bewaard als je een taak of account verwijdert.

### Taken per persoon

De pagina Taken en de widget tonen alles van het huishouden of alleen wat van één persoon is: taken die vast op naam staan en taken waarvoor die persoon nu aan de beurt is. Taken voor 'wie tijd heeft' staan alleen bij het huishouden.

### Kamers

Een taak kan bij een kamer horen. Hoe vies een kamer is, wordt niet opgeslagen maar berekend uit de taken: een taak is schoon als hij net gedaan is en vies op de dag dat hij weer moet. Zware taken tellen zwaarder mee, met dezelfde punten als bij het scorebord.

### Recepten

In een recept is elke regel een ingrediënt of een stap. De widget toont elke dag een ander recept, en met de knop kies je een volgende.

### Punten

Een taak is licht (1 punt), normaal (3) of zwaar (5). De punten worden vastgelegd in `task_completions` op het moment dat iemand de taak doet, dus een andere zwaarte verandert de geschiedenis niet. Taken van voor de punten tellen als normaal. De week begint op maandag.

### Doelen en achievements

Een doel met punten telt vanaf het moment dat je het toevoegt; een doel zonder punten vink je zelf af. Achievements volgen uit `task_completions` en worden niet apart opgeslagen: herstel je een taak, dan klopt ook de achievement weer. Nieuwe achievements voeg je toe in `app/Enums/Achievement.php`.

### Skills

Een skill is van één persoon of van het hele huishouden. Tik op een skill om geoefende minuten toe te voegen; bij een skill van het huishouden kies je wie er geoefend heeft. Elke oefening is een eigen rij in `skill_practices`. Op de pagina Skills maak je de laatste tien ongedaan.

Het level wordt niet opgeslagen maar berekend uit het totaal aan minuten, in `app/Support/SkillLevel.php`. Van level 1 naar 2 kost een uur, en elk volgend level kost een uur meer: level 3 bereik je na 3 uur in totaal, level 5 na 10 uur en level 10 na 45 uur.

### TODO-lijsten

TODO's zijn eenmalig, taken herhalen. Ieder account heeft een eigen lijst en het huishouden een gedeelde. Afgevinkte items blijven tot het einde van de dag zichtbaar. Op een persoonlijk dashboard kies je bij de widget welke lijst je ziet.

### Meldingen

Meldingen staan in de tabel `reminders` en verschijnen op elk scherm, ook over de screensaver. De tablet haalt ze elke 15 seconden op, inclusief wat eraan komt, en toont ze op tijd. Een geplande taak op de server is niet nodig.

Planten die water nodig hebben, geven één melding per dag vanaf 9:00, zonder geluid.

Moet er een container naar buiten, dan komt er de avond ervoor vanaf 19:00 één melding, zonder geluid. Die verdwijnt na de ophaaldag vanzelf.

Geluid duurt maximaal 5 minuten. Een browser speelt pas geluid af nadat de pagina één keer is aangeraakt: tik dus na het openen of herladen even op het scherm.

### Agenda

De agenda leest Google Agenda via het geheime iCal-adres, dus zonder Google-inlog en alleen-lezen. Koppel per agenda via Agenda in het menu, het makkelijkst vanaf een computer. Het adres staat in Google Agenda bij Instellingen, onder Agenda integreren. Wie dit adres heeft, kan de hele agenda lezen: het wordt daarom versleuteld opgeslagen en nooit meer getoond. Is het uitgelekt, stel het dan opnieuw in bij Google.

Een widget op een persoonlijk dashboard toont de eigen agenda's en die van het huishouden, of alle agenda's. Afspraken worden tien minuten bewaard; is Google niet bereikbaar, dan blijven ze nog een dag staan.

### Afval

De ophaaldagen komen van de openbare adrespagina op mijnafvalwijzer.nl, waar de gemeente Rotterdam zelf naar verwijst. Vul het adres in via Afval in het menu. Alleen adressen met een eigen container hebben ophaaldagen.

Rotterdam biedt daar geen kalenderlink aan, dus `app/Services/MijnAfvalwijzer.php` leest de pagina zelf uit, één keer per dag. Verandert de opmaak van die site, dan moet deze klasse mee. Tot die tijd blijven de laatst bekende dagen 60 dagen staan.

### Muziek challenge

De widget toont https://voeryou.nl/muziek in een iframe en laadt die na middernacht opnieuw. Vegen tussen schermen werkt niet op de iframe zelf; gebruik daar de stippen onderin.

### Nieuws

De koppen komen uit de RSS-feeds van NOS, NU.nl, Tweakers en BBC News en worden tien minuten bewaard. Per widget kies je de bronnen. Een bron voeg je toe in `app/Enums/NewsSource.php`, `resources/js/types/news.ts` en `resources/js/widgets/newsSources.ts`.

### OV

De widget toont wat er binnen 800 meter vertrekt en, als je een bestemming invult, je eigen route daarheen. Je stelt beide per widget in, dus ieder dashboard kan een eigen plek en route hebben. Een nieuwe widget begint op de plek uit `HOME_PLACE_NAME`, `HOME_PLACE_LATITUDE` en `HOME_PLACE_LONGITUDE` in `.env`.

De gegevens komen van [Transitous](https://transitous.org/sources/), gratis voor opensource zonder winstoogmerk. Vertrektijden worden één minuut bewaard en routes vijf minuten. Transitous vraagt om een contactadres bij elk verzoek: zet een e-mailadres of website in `TRANSITOUS_CONTACT`.

### Plex

De widget toont wat er nieuw is op Plex. Per widget kies je films, series en anime. Het zijn nu nog voorbeeldgegevens, herkenbaar aan het label 'Voorbeeld'. Voor een echte koppeling vervang je alleen de inhoud van `app/Services/PlexLibrary.php` en geef je `isExample` als `false` terug.

### Server

De widget toont de opslag, de cores in gebruik (met het deel voor de simulaties van Tycho) en de kosten per maand. Het zijn nu nog voorbeeldgegevens, herkenbaar aan het label 'Voorbeeld'. Voor een echte koppeling vervang je alleen de inhoud van `app/Services/ServerStats.php` en geef je `isExample` als `false` terug. Een schijf die voor minstens 90% vol is, kleurt rood.

### Een widget toevoegen

1. Voeg het type toe aan `app/Enums/WidgetType.php`: afmetingen, standaardinstellingen en validatie.
2. Voeg de instellingen toe aan `WidgetSettings` in `resources/js/types/widgets.ts`.
3. Maak in `resources/js/widgets` een component voor de widget en, als er iets in te stellen valt, een formulier voor de instellingen. Registreer ze in `registry.ts`.
4. Zet de titel en teksten in `resources/js/locales`.

Het weer komt van [Open-Meteo](https://open-meteo.com/) (gratis voor niet-commercieel gebruik, met bronvermelding).
