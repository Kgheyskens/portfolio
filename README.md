# kgworks.be mijn UI/UX individuele opdracht

Portfolio: https://kgworks.be

| Map / bestand | Wat |
|---|---|
| `ontwerpverslag.md` | Het ontwerpverslag: de 4 vragen, de richtingen met screenshots, de gebruikte AI-tools |
| `content.md` | Inhoudsplan: sitemap en waarom die volgorde, doel/publiek/kernboodschap per sectie, wat nog ontbreekt, bronnen |
| `AGENTS.md` | Werkafspraken voor mij en AI-tools: schrijfstijl, design system (waar de tokens staan, welke component wanneer), checklist |
| `portfolio-schetsboek/` | De huidige site (schetsboekstijl), staat live op kgworks.be |
| `portfolio-origineel/` | De site zoals hij op kgworks.be stond vóór de redesign  (zonder info) |
| `portfolio-garage/` | Verkende richting: de garage-site met de 3D-auto die zichzelf print (stand van 1 december 2026, 18:00), volledig werkende PHP-site |
| `portfolio-hmi/` | Verkende richting: de home als HMI-bedieningspaneel (statische mockup, `index.html`) |
| `screenshots/` | Beide versies naast elkaar (home licht/donker/gsm, projecten, about, cv, creations) |
| `screenshots/verslag/` | Screenshots voor het verslag: toestanden (laden, fout, leeg), hover, focus, eindversie |
| `screenshots/richtingen/` | De verkende richtingen in volgorde: origineel → HMI-paneel → auto met schakelaar → clamshell → nachtgarage → garage-site → mockups A/B → schetsboek |

## Design system

- Alle waarden (kleuren, maten, fonts) zijn terug te vinden in `portfolio-schetsboek/css/tokens.css`
- Componenten vindt je terug in `portfolio-schetsboek/css/input.css` (CSS) en `portfolio-schetsboek/includes/components.php` (PHP)


## Over `portfolio-origineel`

Er was geen versiebeheer, dus deze versie is teruggezet uit back-ups die tijdens de redesign gemaakt werden.
Bijna alles is exact het origineel. Maar het is niet helemaal hoe het toen was:

- De coffee clicker (`/coffeegame`) en zijn leaderboard zijn niet meer terug te halen en ontbreken.
- Op de 418-foutpagina staat de gewone home-knop in plaats van de eigen knop van toen.
- Hobbyfoto's 5, 6 en 7 op /about zijn vervangen door gelijkaardige foto's (snowboarden, karten, muurschildering).
- De cv-knop wijst naar de huidige Engelse cv-pdf, omdat de oude pdf niet meer bestaat.
