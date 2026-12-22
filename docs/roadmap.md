# Roadmap

Alles wat er uiteindelijk in moet komen, verdeeld in losse features. Stand op 22 december 2026.

- Elke feature is apart op te pakken, met een eigen branch.
- Een `*` betekent: zowel individueel als voor het hele huishouden.
- 'Eerst af' noemt de features die er al moeten zijn. Een streepje betekent dat je meteen kunt beginnen.
- Diensten en koppelingen staan er niet als keuze in: die zoeken we per feature uit.

## Al klaar

- Weer, via Open-Meteo.
- Klok en datum.
- Een eigen dashboard per account.
- Gedeelde huishoudtaken: herhalen, toewijzen, om de beurt en geschiedenis.
- F1: een algemeen dashboard van het huishouden, naast dat van ieder account.

## F: Fundament

| Nr  | Feature                       | Af als                                                                                                   | Eerst af |
| --- | ----------------------------- | -------------------------------------------------------------------------------------------------------- | -------- |
| F2  | Quick profile switch          | Je wisselt op de tablet tussen de profielen en algemeen, zonder uit te loggen.                           | -        |
| F3  | Individueel en huishouden `*` | Er is één vaste manier om iets persoonlijk of gedeeld te maken, voor het eerst gebruikt in T1.           | -        |
| F4  | Meerdere schermen             | Een dashboard kan meer dan één scherm hebben, omdat niet alles in het grid van 12x6 past.                | -        |
| F5  | Meldingen                     | Er is een vaste plek voor meldingen op de tablet, en de server kan ze op een gepland moment klaarzetten. | -        |

## K: Klok

| Nr  | Feature                    | Af als                                                                                 | Eerst af |
| --- | -------------------------- | -------------------------------------------------------------------------------------- | -------- |
| K1  | Mede mogelijk gemaakt door | De klok toont elke keer een ander merk uit een eigen lijst.                            | -        |
| K2  | Screensaver                | Na een tijd zonder aanraking vullen klok en datum het scherm. Eén tik brengt je terug. | -        |
| K3  | Timers                     | Er kunnen meerdere timers tegelijk lopen, met geluid op de tablet.                     | F5       |
| K4  | Alarmen                    | Een alarm gaat af op een vast tijdstip, eenmalig of op gekozen dagen.                  | F5, K3   |

## T: Taken en huishouden

| Nr  | Feature                                | Af als                                                                                          | Eerst af |
| --- | -------------------------------------- | ----------------------------------------------------------------------------------------------- | -------- |
| T1  | TODO-lijst `*`                         | Je zet eenmalige items op een persoonlijke of gedeelde lijst. De huidige taken herhalen altijd. | F3       |
| T2  | Huishoudtaken per kamer (Sweepy)       | Taken horen bij een kamer, en je ziet per kamer hoe vies het is.                                | -        |
| T3  | Huishoudtaken per persoon `*` (Sweepy) | Iedereen ziet de eigen taken apart, naast die van het huishouden.                               | F3       |
| T4  | Planten water geven                    | Elke plant heeft een schema en geeft een melding als het tijd is.                               | F5       |
| T5  | Recepten                               | Er is een pagina met recepten en een widget die er een toont.                                   | -        |
| T6  | Agenda                                 | De afspraken van vandaag en de komende dagen staan in een widget.                               | -        |
| T7  | Afval(wijzer)                          | Je ziet welke bak wanneer buiten moet, met een melding de avond ervoor.                         | F5       |

## P: Punten en voortgang

| Nr  | Feature                             | Af als                                                                                                         | Eerst af    |
| --- | ----------------------------------- | -------------------------------------------------------------------------------------------------------------- | ----------- |
| P1  | Persoonlijke punten                 | Een taak heeft een zwaarte en levert punten op, berekend uit `task_completions` zodat eerdere taken meetellen. | -           |
| P2  | Achievements en goals (bereikt) `*` | Je stelt doelen in en ziet wat er behaald is.                                                                  | F3, P1      |
| P3  | Skill progress `*`                  | Je houdt de voortgang per skill bij.                                                                           | F3, vraag 1 |
| P4  | Days since last accident `*`        | Een teller met een resetknop en het record.                                                                    | F3          |

## V: Vermaak en nieuws

| Nr  | Feature                                  | Af als                                                                                                                                                                                                            | Eerst af |
| --- | ---------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------- |
| V1  | Berenquote van de dag                    | Er staat elke dag een andere quote uit een eigen lijst.                                                                                                                                                           | -        |
| V2  | Random facts of today                    | Er staan elke dag andere feitjes.                                                                                                                                                                                 | -        |
| V3  | Nieuws                                   | De koppen uit gekozen bronnen verversen vanzelf.                                                                                                                                                                  | -        |
| V4  | Nieuwe films, series en anime (Plex) `*` | Je ziet wat er nieuw is op Plex, voor jezelf of voor iedereen.                                                                                                                                                    | F3       |
| V5  | Muziek challenge                         | Een widget toont [Muziek maand](https://voeryou.nl/muziek) in een iframe: elke dag een genre met de volgende letter van het alfabet. De pagina ververst na middernacht en het genre blijft de hele dag hetzelfde. | vraag 3  |

## O: Onderweg

| Nr  | Feature     | Af als                                                          | Eerst af |
| --- | ----------- | --------------------------------------------------------------- | -------- |
| O1  | OV `*`      | Je ziet de vertrektijden in de buurt en op je eigen route.      | F3       |
| O2  | Verkeer `*` | Je ziet de reistijd en drukte in de buurt en op je eigen route. | F3       |

## H: Huis en apparaten (later)

Deze groep wacht op Home Assistant, en dat duurt nog lang. Tot die tijd pakken we H1 t/m H8 niet op.

| Nr  | Feature                       | Af als                                                        | Eerst af |
| --- | ----------------------------- | ------------------------------------------------------------- | -------- |
| H1  | Temperatuur                   | Je ziet de temperatuur in huis, nu en over de dag.            | later    |
| H2  | CO2                           | Je ziet de CO2-waarde in huis en wanneer je moet luchten.     | later    |
| H3  | Elektriciteit                 | Je ziet het verbruik van nu en per dag.                       | later    |
| H4  | Water                         | Je ziet het verbruik per dag.                                 | later    |
| H5  | 3D-printer progress           | Je ziet de voortgang en resterende tijd van een print.        | later    |
| H6  | "And many more"               | Ook andere apparaten tonen hun voortgang, in dezelfde widget. | H5       |
| H7  | Automatiseringen quick on/off | Je zet automatiseringen en routines met één tik aan of uit.   | later    |
| H8  | Automatiseringen plannen      | Je plant wanneer een routine draait.                          | H7       |

## S: Server

| Nr  | Feature       | Af als                                                                       | Eerst af |
| --- | ------------- | ---------------------------------------------------------------------------- | -------- |
| S1  | Storage       | Je ziet hoeveel opslag vol en vrij is.                                       | -        |
| S2  | Cores used    | Je ziet het gebruik van de cores, en welk deel de simulaties van Tycho zijn. | S1       |
| S3  | Kostenplaatje | Je ziet wat de server kost.                                                  | S1       |

## Voorgestelde volgorde

1. F1, F2 en F3: de meeste features met een `*` wachten op F3.
2. T1 en F5, daarna K3, T4 en T7.
3. P1 en P2, omdat de geschiedenis van taken er al is.
4. H1 t/m H8 pas als Home Assistant er is.

K1, K2, V1 en V2 zijn klein en kunnen er altijd tussendoor. F4 is nodig zodra het scherm vol raakt.

## Aannames

- CO2 gaat over de luchtkwaliteit in huis, niet over uitstoot.
- Storage, kostenplaatje en cores used horen bij server stats.

## Open vragen

1. Welke skills volgen we bij skill progress, en hoe houd je de voortgang bij?
2. Moet wisselen van profiel (F2) een pincode vragen, of is één tik genoeg?
3. Kunnen we voeryou.nl aanpassen voor V5? Het genre is willekeurig en wordt onthouden in een cookie met `SameSite=Lax`, die een iframe op een ander domein niet meestuurt. Bij elke keer laden komt er dan een ander genre. De Spotify-link opent bovendien binnen de iframe en heeft `target="_blank"` nodig.
