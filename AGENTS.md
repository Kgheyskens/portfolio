# AGENTS.md

Regels voor elke AI die aan deze site werkt. Lees dit volledig voor je iets aanpast.
**Wat** er op de site komt, staat in `content.md`. Dit bestand zegt **hoe**.

---

## Project

Persoonlijk portfolio van Kayn (Kay) Gheyskens, student Toegepaste Informatica aan Thomas More Geel.

- **Lezers** (volgorde = belangrijkheid, zie brief in `content.md`):
  1. bedrijven die software en industriële automatisering combineren (stage nu, job later)
  2. docenten en stagebegeleiders die het e-portfolio beoordelen
- **Wat een bezoek moet opleveren:** binnen 5 seconden weten wie ik ben, met 1 klik bij een echt project zijn, en zonder zoeken contact kunnen opnemen.
- **Wat mij anders maakt:** ik kom uit de elektromechanica (Siemens-PLC's en HMI bij DCM) en schrijf nu software. Die combinatie moet je overal terugzien. Een generiek "developer-portfolio" is niet de bedoeling.
- **Hoe het moet aanvoelen:** als mijn schetsboek. Ik maak graag dingen: in code, op papier, in 3D en in de keuken. Persoonlijk en speels in de vorm, eerlijk en zakelijk in de inhoud.

Structuur en teksten: zie `content.md`. De volgorde daar is de volgorde op de site.

## Stack

- Gewone PHP, zonder framework. Elke pagina is een `.php`-bestand in de root. Gedeelde delen (header, navigatie, footer, componenten, vertaalfunctie `__()`) staan in `includes/`.
- Inhoud staat in data-bestanden en niet in de templates: `includes/projects_data.php`, `creations_data.php`, `hobbies_data.php` en `cv_data.php`. De foto's van een hobby worden automatisch gelezen uit `images/hobbies/{slug}/`, zodat ik er een foto bij zet door gewoon een bestand in de map te zetten.
- Nette URL's via `.htaccess` (`/about`, `/projects/{slug}`, geheime easter-egg-URL's).
- Tailwind CSS v4 via de CLI. **Waarden** (kleuren, maten, fonts) staan alleen in `css/tokens.css`. **Componenten** staan in `css/input.css` en gebruiken alleen tokennamen. De site laadt `css/app.css`. Bouw opnieuw na elke wijziging: `npx @tailwindcss/cli -i css/input.css -o css/app.css --minify`.
- Alpine.js voor kleine interacties (taalmenu, foutpagina's). Animatie: eigen scripts in `js/` (`sketch.js`, `portrait.js`, `garage.js`), CSS-transities en de View Transitions API. Geen animatielibrary.
- three.js (lokaal in `js/vendor/three`) voor de 3D-auto in de hero. Dat is de enige zware library.
- Talen: EN (bron), NL, FR, DE in `lang/*.json`, gekozen via `lang-switch.php`.
- Easter eggs: eigen foutpagina's (`error.php`, 4xx + fictieve 7xx-codes) en de 🥚 in de footer.
- Licht- en donkermodus.

Voeg geen libraries, frameworks of fonts toe zonder dat eerst te vragen.

## Werkwijze

- Pas alleen aan wat gevraagd is. Geen "kleine extra verbeteringen" in andere bestanden.
- Zeg eerst in 3 à 5 regels wat je gaat doen en welke bestanden je aanraakt. Pas daarna schrijf je code.
- Teksten komen uit `content.md`. Verzin er geen bij. Ontbreekt er iets? Zet dan `[ONTBREEKT: …]` in de UI en meld het.
- Een nieuwe tekst krijgt een sleutel in alle vier de `lang/*.json`-bestanden. Markeer de vertalingen die Kay nog moet nalezen.
- Een ontwerpkeuze (font, stijl, layout, animatie) beslis je niet zelf. Toon eerst 2 à 4 opties als echte preview, zodat Kay ze kan zien, en laat hem kiezen.
- Herhaalt iets zich 2 keer of meer, maak er dan een component van in `includes/components.php`. Gebruik bestaande componenten voor je nieuwe maakt.
- Een nieuw ontwerp vervangt de vorm, nooit de inhoud. Alle bestaande teksten, projecten en features blijven, tenzij `content.md` zegt dat iets weg mag.
- Na elke wijziging loop je de **checklist** onderaan af.

---

## UI-principes (uit de lessen UI-principes en Accessibility & Design Systems)

### Hiërarchie
- Squint test: knijp je ogen half dicht. Volgorde van wat opvalt: naam + wat ik doe → projecten → de rest.
- Hiërarchie maak je met grootte, gewicht, positie en witruimte. Niet met extra kleuren of fonts.
- Eén primaire actie per scherm. Op de home is dat "projecten bekijken", op een projectdetail "live / GitHub / video / APK".

### Spacing
- Eén stap van 4 px: `--spacing: 0.25rem` in `css/tokens.css`. In HTML gebruik je de Tailwind-klassen (`p-4` = 16 px, `gap-6` = 24 px), in CSS de functie `--spacing(n)`. Voorkeur: **4 · 8 · 12 · 16 · 24 · 32 · 48 · 64 px** (`1 · 2 · 3 · 4 · 6 · 8 · 12 · 16`). Geen arbitrary values zoals `p-[18px]` of `mt-[27px]`.
- Afstand drukt een relatie uit (wet van nabijheid):
  - 4 px tussen een icoon en zijn label
  - 8 à 16 px tussen blokken binnen een kaart
  - 24 px tussen kaarten
  - 48 à 64 px tussen secties

### Uitlijning en grid
- Lopende tekst staat links uitgelijnd op één rand. Centreer alleen een korte, losse regel, zoals één knop onder een sectie of een onderschrift onder een polaroid. Alinea's, kaartinhoud en lijsten centreer je nooit.
- Gebruik zo weinig mogelijk uitlijnlijnen. Binnen één pagina hebben alle kaarten dezelfde uitlijning.
- Grid: mobiel 4 kolommen, 16 px marge, 16 px gutter · tablet 8 / 24 / 24 · desktop 12 / ≥ 32 / 24.
- Regellengte voor lopende tekst: 45 à 75 tekens (`max-w-prose` of ± `65ch`), ook in brede kaarten.

### Typografie
- Maximaal 2 lettertypes (zie *Beslissingen* in `content.md`):
  - **Instrument Sans** voor alles wat je leest
  - **Caveat** als handschrift, alleen voor accenten: titels, notities, onderschriften, jaartallen. Nooit voor lopende tekst.
- Elk element krijgt een expliciete font: nergens mag de browser terugvallen op Times.
- Typescale voor Instrument Sans (basis 16, ratio 1.25, afgerond op 4 px):

  | Stijl | Grootte | Regelhoogte | Gebruik |
  |---|---|---|---|
  | Display | 48 | 1.1 | alleen mijn naam in de hero |
  | H1 | 32 | 1.2 | paginatitel |
  | H2 | 24 | 1.25 | sectietitel |
  | H3 | 20 | 1.3 | kaart- of projecttitel |
  | Body | 16 | 1.5 | lopende tekst |
  | Small | 12 | 1.4 | alleen tags en labels, nooit voor zinnen |

- Elk niveau heeft één vaste grootte. Alle H2's zijn even groot.

### Kleur
- Elke kleur komt uit `css/tokens.css`. Gebruik geen losse hex-codes en geen Tailwind-kleuren buiten de tokens (`purple-*`, `indigo-*`, `green-*` of `red-*` als versiering).
- 60-30-10: papier en inkt domineren, potloodblauw draagt de identiteit, rood en geel (marker) gebruik je spaarzaam.
- Kleur is informatie en geen versiering: één kleur heeft één betekenis. Geef categorieën (schooljaar, type project) dus geen eigen kleur.
- Informatie zit nooit alleen in kleur. Een label staat er altijd ook als tekst.

### Consistentie
- Wat hetzelfde doet, ziet er hetzelfde uit: één linkstijl, één primaire en één secundaire knop, één kaartcomponent, één tagcomponent.
- De navigatie staat op elke pagina op dezelfde plek en in dezelfde volgorde. De knop voor licht en donker staat op elke pagina, ook op de foutpagina's.

### Toegankelijkheid (WCAG 2.2, niveau AA)
- Contrast:
  - tekst minstens 4,5 : 1
  - grote tekst (≥ 24 px, of ≥ 18,66 px bold) minstens 3 : 1
  - iconen, randen van invoervelden en de focusring minstens 3 : 1
  - meet in dark én light mode
- Klikzones zijn minstens 44 × 44 px. Dat geldt ook voor de taalkeuze, de sociale iconen, de carrouselpijlen en de sluitknop.
- Iets klikbaars is een `<a href>` (naar een andere URL) of een `<button>` (een actie op de pagina). **Nooit** een `div` of `span` met `@click`.
- Alles wat klikbaar is, krijgt een zichtbare focus: de klasse `kg-focus` (of een component die hem al heeft: `kg-btn`, `kg-chip`, `kg-jump`, …). Ring = `--focus-ring` in `--kg-action`.
- Een lightbox, drawer of modal heeft:
  - `role="dialog"` en `aria-modal="true"`
  - een titel, gekoppeld via `aria-labelledby`
  - focus die erin springt bij openen, en een Escape-toets die hem sluit
  - focus die terugkeert naar het element dat hem opende
- Alt-teksten beschrijven wat je ziet, bv. "Kayn Gheyskens" of "Muurschildering van een engel en een duivel". Een decoratief beeld krijgt `alt=""`.
- Linkteksten zeggen waar je terechtkomt. Geen "Click here" en geen losse "Read more".
- `lang` op `<html>` volgt de gekozen taal.
- `prefers-reduced-motion` wordt gerespecteerd: geen printanimatie, geen tekenanimatie en geen getypte tekst. Alles staat er meteen.
- Elke pagina werkt via een rechtstreekse URL (deep link), ook als je de home niet eerst geopend hebt.

---

## Anti-slop (uit de slop-lijst van de klas, toegepast op deze site)

### Visueel
- Geen verlopen. Ook niet in tekst (`bg-clip-text`), knoppen, randen, pills of rond de profielfoto. Gebruik effen tokenkleuren.
- Geen paars of indigo. Die kleuren zitten niet in de KgWorks-huisstijl.
- Geen rij van drie gelijke kaarten als standaardoplossing. Vraag eerst wat de sectie moet doen. Een lijst of één uitgelicht item werkt vaak beter.
- Geen kaart in een kaart: geen sectiepaneel met kaarten erin.
- Geen icoon voor elke titel als versiering. Een icoon komt er alleen als het iets uitlegt.
- Geen emoji als icoon. De enige uitzondering is de 🥚-link in de footer: die is een bewuste easter egg.
- Maximaal één decoratieve laag per pagina: het schetsboekpapier met daarop de tandwielen in strakke lijnen (die van mijn cv). Geen sterren, geen Matrix-regen, geen glass-effect, geen glow.
- Eén kenmerkende animatie voor de hele site: de auto die zich print in de hero, en in dezelfde geest beelden die zichzelf in potlood tekenen. De rest blijft rustig (korte fades, ≤ 200 ms). Geen draaiende randen, geen tilt, geen flitsende effecten.
- Hoeken: de handgetekende tokens `--radius-pen`, `--radius-pen-alt`, `--radius-sketch`, `--radius-frame`, `--radius-tab`, `--radius-portrait`. Daarnaast enkel Tailwinds `rounded-lg` voor kleine knoppen en `rounded-full` voor ronde knoppen. Schaduwen: alleen de `--shadow-*`-tokens.
- Geen "AI-look": geen rijen met mono-statusregels, geen keycaps, geen HMI-kader rond de hero.

### Hover
- Alleen wat klikbaar is, krijgt een hover.
  - Een klikbare kaart krijgt een potloodlijn die er rond getekend wordt.
  - Een knop krijgt een potloodlijn met arcering die erin getekend wordt.
  - Niets beweegt bij hover: geen tilt, geen lift, geen peel.
- Wat niet klikbaar is, mag er niet uitzien als een opgeplakte kaart. Gebruik dan gewone kolommen met stippellijnen.
- Geen onderstreping of markeerstift achter losse woorden in een tekst.

### Inhoud
- Verzin geen projecten, cijfers, klanten, logo's, quotes, reviews, skill-percentages of jaartallen.
- Elk project toont, duidelijk gelabeld (**What it is / My role / Built with / Course / Year / Status**):
  - wat het is, in 1 zin
  - mijn rol: solo of team van N, en wat ík deed
  - de stack
  - het vak en het jaar
  - of het af is of nog bezig
  - een beeld
  - een link (live, GitHub, video, pdf of APK)

  Ontbreekt iets daarvan? Zet dan `[ONTBREEKT]` en vul het niet zelf in.
- Geen soft skills als losse woorden ("Teamwork", "Quick learner"). Toon ze in een project, of laat ze weg.
- Geen marketingclichés (zie *Schrijfstijl*).
- Klopt het? Een kaart mag niet meer beloven dan de detailtekst. Bijvoorbeeld: niet "a real client" schrijven als de klant door een docent gespeeld werd.
- Verborgen interacties (klikken op de auto, de 🥚, geheime URL's) worden nergens aangekondigd. Geen hints als "try clicking the car".

### Werking
- Elke pagina werkt op 390 px breed zonder horizontaal te scrollen. Ook de foutpagina's en de hero met de 3D-auto.
- Geen links die nergens heen gaan (`href="#"`, of een lege `href`).
- Alles wat laadt (3D-model, galerij, lightbox) heeft een laad- en een foutstatus.
- Alles moet vlot blijven: meet frametijden, geen bloom of post-processing, statische schaduwen. Getypte tekst is snel en loopt nooit achter op het scrollen: de lezer wacht nooit.
- Een easter egg mag een gewone bezoeker nooit blokkeren of op een foutpagina zetten.
- Elke pagina heeft een eigen `<title>` en `meta description`. De home heeft een `og:image`, zodat een link op LinkedIn een voorbeeld toont.

---

## Schrijfstijl

**Taal:** Engels is de brontaal. NL, FR en DE worden automatisch vertaald. Markeer elke vertaling die Kay nog moet nalezen.

**Stem:** eerlijk, niet onzeker · concreet, niet opschepperig · informeel, in de ik-vorm · af en toe droge humor, nooit geforceerd.
**Toon:** eerder zakelijk dan enthousiast. Zeg wat ik deed en hoe groot het was, zonder het groter of kleiner te maken.
**Vorm:** volledige zinnen die een klein verhaal vertellen. Geen puntkomma's.

### Schrijf zoals deze zinnen (van mijn eigen site)
- "This was the first project where we worked with an actual external stakeholder (although the client is played by a teacher)."
- "For now it's mostly printing free designs from MakerWorld, but I've already redesigned one file myself to better fit what I actually needed."
- "We didn't really split things up as 'you do this, I do that'."
- "Now that I think about it, I'd like to grab myself some coffee."

### Zeg dit, niet dat
| Wel | Niet |
|---|---|
| "I built" | "I crafted", "I created innovative solutions" |
| "works on mobile" | "a seamless, responsive experience" |
| "7 school projects, 2 of them in Laravel" | "countless projects", "a wide range of solutions" |
| "I did the HMI screens and ported the old code to the new PLC" | "combined industrial automation with practical problem-solving" |
| "I built the agenda, the shop manager and the training planner" | "taught me how to collaborate effectively in a team" |
| "I like making things, in code and on paper" | "a passion for both technology and creativity" |
| "Intern at Thermal Focus from March 2027" | "Tech Enthusiast" |

**Woorden die eruit moeten:** passion / passionate, enthusiast, journey, spark, chapter, seamless, innovative, cutting-edge, ultimate, "more than meets the eye", "everything came together", "that changed everything", "fast and fun", "accessible to everyone", "clean, modern design", "fully functional", "work under pressure".

Lees elke tekst hardop. Klinkt het niet als Kay? Herschrijf het dan of vraag het.

---

## Design system: schetsboek

Light mode is een pagina uit mijn schetsboek, dark mode is hetzelfde boek 's avonds.

### Waar staat wat
| Bestand | Wat | Regel |
|---|---|---|
| `css/tokens.css` | **alle** waarden: kleuren per thema, fonts, spacing, typeschaal voor handschrift, lijndiktes, hoeken, schaduwen, componentmaten, vlaggen, auto, foutpagina's | het enige bestand met `#`, `px` of `rem` |
| `css/input.css` | componenten (`.kg-*`), lightbox, foutpagina's | alleen `var(--…)`, `--spacing(n)` en `@variant sm/md/lg/max-sm` |
| `includes/components.php` | PHP-componenten: `photo_carousel()`, `lang_flag()`, `lights_switch()`, `sketch_img()` (in `projects.php`) | alleen Tailwind-klassen die uit tokens komen (`text-ink`, `bg-surface`, …) |
| `js/*.js` | gedrag | kleuren lezen ze uit de tokens met `getComputedStyle(…).getPropertyValue('--…')` |

Controle (de docent doet dezelfde): dit mag niets teruggeven buiten `tokens.css`, `app.css` (gebouwd) en `js/vendor/`:
```
grep -rnE "#[0-9a-fA-F]{3,8}\b|[0-9.]+(px|rem)\b" --include=*.php --include=*.css --include=*.js .
```

### Drie lagen
1. **Palet per thema** (`:root` en `.dark`): `--kg-page`, `--kg-ink`, `--kg-tape`, …
2. **Semantische tokens** (`@theme`): `--color-ink` → Tailwind maakt er `text-ink`, `bg-ink`, `border-ink` van. Componenten gebruiken alleen deze laag.
3. **Componentmaten** (`:root`): `--size-tap` (44 px), `--size-tape-w`, `--size-portrait`, `--focus-ring`, …

### Kleur
| Token | Light | Dark | Gebruik |
|---|---|---|---|
| `page` | `#f4efe4` | `#221d17` | paginaachtergrond: papier met fijne puntjes |
| `surface` | `#fbf8f0` | `#2c261e` | kaarten, header, footer |
| `line` | inkt 16 % | crème 28 % | scheidingslijnen (decoratief) |
| `ink` | `#22201c` | `#f0e6d2` | titels, lopende tekst |
| `ink-2` | `#4a453c` | `#d4c8b0` | tweede tekstkleur, navigatie |
| `muted` | `#6b665c` | `#a89c86` | metadata, datums |
| `action` | `#2c5f8a` | `#a8c8e8` | links, primaire knop, focusring |
| `on-action` | `#ffffff` | `#221d17` | tekst op de primaire knop |
| `pencil` | `#2c5f8a` | `#a8c8e8` | handgeschreven notities, potloodlijnen |
| `red` | `#b7362c` | `#e8a196` | spaarzaam: jaartallen, actieve navigatie |
| `paper` | `#ffffff` | `#f0e6d2` | fotopapier van een polaroid |
| `marker`, `tape`, `sticky` | geel | geel | tape, tabs en sticky notes, nooit achter tekst |
| `ink-strong` | `#000000` | `#ffffff` | tekst van een projectkaart bij hover |
| `gear-on` | geel, 55 % | geel, 35 % | het gekozen tandwiel, de lopende band |
| `belt-rib` | inkt 14 % | crème 12 % | de ribbels van de transportband |
| `rust-*`, `steel-*` | | | het tandwiel op de tijdlijn: verroest bovenaan, nieuw onderaan |

Alle tekstkleuren halen 4,5 : 1 op `page` en `surface`, in beide thema's (gemeten met axe-core).

### Typografie
- `--font-sans` Instrument Sans (lezen) · `--font-hand` Caveat (accenten). `--font-mono` alleen voor de grappen op 710 en 727.
- Instrument Sans gebruikt Tailwinds schaal (`text-sm` … `text-5xl`).
- Caveat loopt klein, dus heeft een eigen schaal: `text-hand-xs` 18 · `-s` 20 · `-m` 22 · `-l` 24 · `-xl` 26 · `-2xl` 44 px.

### Componenten: wanneer gebruik je wat
| Component | Wanneer | Niet voor |
|---|---|---|
| `.kg-btn` (+ `.kg-btn-ink` = primair) | een actie of een belangrijke link (projecten, contact, cv) | links in lopende tekst |
| `.kg-more` | "meer"-link onder een sectie ("12 projects →") | primaire acties |
| `.kg-link-btn` | kleine actie in handschrift ("print it again") | navigatie |
| `.kg-jump` | sprong naar een deel van dezelfde pagina (/hobbies) | naar een andere pagina |
| `.kg-chip` | filterknoppen met `aria-pressed` | navigatie |
| `.kg-sheet` (+ `a.kg-sheet`) | een kaart; als `<a>` krijgt ze de potloodlijn bij hover | iets wat niet klikbaar is en geen kaart hoeft te zijn → `.kg-columns` |
| `.kg-pola` | een foto als polaroid, met onderschrift | tekstblokken |
| `.kg-sticky` | één korte tekst bij een foto (/hobbies) | lange tekst |
| `.kg-tab` | de twee "deuren" op de home | andere navigatie |
| `.kg-timeline`, `.kg-year`, `.kg-details` | tijdlijnen (cv, about) | |
| `.kg-facts` | gelabelde feiten op een projectpagina | |
| `.kg-empty` | lege toestand (filter zonder resultaat, carrousel zonder foto's) | |
| `.kg-logo` | het KG-monogram (een masker, de kleur volgt het thema); favicon: `favicon.svg` | een ander logo of een kleur buiten `--kg-ink` |
| `.kg-note`, `.kg-h` | handschrift: notitie, titel | lopende tekst |
| `.kg-draw` (`sketch_img()`) | een projectbeeld dat zichzelf tekent | foto's in een raster van 30 |
| `photo_carousel()` | meerdere foto's naast elkaar, swipen + pijlen | één foto |
| `.kg-loop` (`data-loop`) | een carrousel die rond blijft gaan, de volgende foto piept ernaast (Wolf) | foto's met een vaste volgorde of een teller |
| `.kg-chips` (+ `data-swipe-hint`) | een rij filterchips of sprongen (`.is-jumps` op /hobbies): één swipebare rij op de gsm met "swipe for more →", vanaf sm in meerdere rijen | |
| `.kg-tool`, `.kg-toolwords` (`tool_word()` in `includes/stacks.php`) | een tool als onderstreept woord: een link naar `/projects?tool=…` als een project hem gebruikt | markeerstift of gekleurde labels |
| `.kg-case`, `.kg-case-facts`, `.kg-case-folder` | de projectpagina: foto's links, tekst rechts, de link naar de vaardigheid op het cv | |
| `.kg-focus-head`, `.kg-focus-card`, `.kg-others` | `/projects?tool=` en `?stack=`, met een knop terug als `&from=` meekomt | |
| `.kg-skillgears` (`data-skillgears`) | de vaardigheden op het cv: de tandwieltrein en het blad ernaast | ergens anders, het is één machine |
| `.kg-belt` (`data-belt`) | "My tools": een rij die opzij scrollt en rondgaat, de gebruiker bepaalt het tempo (swipen, slepen, Tab). De tandwielen aan de zijkant draaien mee, het zijn geen knoppen | iets wat vanzelf beweegt |
| `.kg-swipe-hint`, `.kg-gear-hint` | een handgeschreven hint met een pijl ("swipe for more", "drag the belt", "tap a gear") die verdwijnt zodra hij gebruikt is | uitleg die blijft staan |
| `.kg-learned` | wat ik op school leerde zonder project, als uitklapper (`<details>`) bij de opleiding | een eigen sectie bij de vaardigheden |
| `.kg-drawer` | een paneel over de pagina (de projecten van een tool). Sluit met ✕, Escape of ernaast, de focus keert terug | navigatie naar een andere pagina |
| `js/gears.js` (`window.kgGear`) | alles met tandwielen: de vorm (`outline`), de plaats (`layout`, middelpunten r1 + r2 uit elkaar) en de draaihoek (`angles`) | tandwielen die niet echt in elkaar grijpen |

### Toestanden
Alles wat laadt of filtert, heeft een laad-, leeg- en fouttoestand. Voorbeelden: de auto op de home (`heating the nozzle…` → print → bij een fout een foto van de echte auto), de filter op /creations (`.kg-empty` met "Show everything"), de carrousel (`.kg-empty`), het e-mailadres kopiëren ("Copied", anders opent het mailprogramma).

### Uitzonderingen (bewust)
- **Foutpagina's:** de grappen gebruiken luide kleuren (`--egg-*`: vuur, hologram, Matrix-groen). Ze staan wél in `tokens.css`, maar horen niet bij het palet van de site.
- **De 3D-auto:** three.js heeft eigen kleuren voor licht en materiaal (`--car-*`). `js/garage.js` leest ze uit `tokens.css`.
- **Posities die JavaScript berekent** (stuiterende 703-knop, ontploffing op 788, plaats van de notities bij de auto) zijn runtime-getallen, geen ontwerpwaarden.
- **Bewegingen in `@keyframes`** gebruiken `em`, `%` of `vh`, zodat ze meeschalen met de tekst.
- **Tandwielen** (`js/gears.js`, `js/skills.js`): de module (tandgrootte) en het aantal tanden zijn meetkunde, geen ontwerpwaarden. Ze staan in de code, bij de berekening.

**Elementen:** tape, polaroids, sticky notes, potloodlijnen, handgeschreven notities in Caveat, tandwielen in strakke lijnen.
**Licht en donker:** een gewone zon/maan-knop. Wisselen is een rustige cross-fade van 600 ms. In dark mode staan de koplampen van de auto aan, in light mode uit.

---

## Checklist voor je "klaar" zegt

- [ ] Squint test: naam → wat ik doe → projecten
- [ ] Alle afstanden komen uit de 4/8-schaal, en de grep hierboven geeft niets terug buiten `tokens.css`
- [ ] Tekst staat links uitgelijnd, met maximaal 75 tekens per regel
- [ ] Alleen tekststijlen uit de typescale, maximaal 2 fonts
- [ ] Laad-, leeg- en fouttoestand bekeken
- [ ] Alleen tokenkleuren: geen verlopen, geen paars
- [ ] Alleen klikbare dingen hebben een hover, en niets beweegt
- [ ] Alles wat klikbaar lijkt, is ook klikbaar (en heeft het handje als cursor)
- [ ] Elk feit over een vak of project komt van mij of uit de cursus, nooit verzonnen
- [ ] Bekeken op 320, 390 en 1440 px en op 200 % zoom: geen horizontale scroll
- [ ] Met Tab door de pagina gelopen: alles bereikbaar, focus zichtbaar, Escape sluit de lightbox
- [ ] Contrast gemeten in dark en light mode
- [ ] Getest met `prefers-reduced-motion`
- [ ] Elke pagina getest via haar rechtstreekse URL (in een incognitovenster)
- [ ] Geen verzonnen tekst: alles komt uit `content.md`

---

## Regels die je fout doet en ik aangepast wil hebben

- dec. 2026 · de hero kreeg een HMI-kader met statusregels en keycaps: "ziet eruit als elk portfolio" en "heel AI" · geen HMI-kader, geen mono-statusregels, geen keycaps
- dec. 2026 · lichten die openklapten als een klamboe rond de auto: "raar" · de auto staat gewoon op het papier
- dec. 2026 · kaarten kantelden, kwamen omhoog of krulden om bij hover · niets beweegt bij hover, er wordt alleen een potloodlijn getekend
- dec. 2026 · markeerstift en onderstrepingen achter losse woorden · nooit, titels in handschrift zijn genoeg
- dec. 2026 · een nieuw ontwerp liet functies weg · een ontwerp vervangt de vorm, nooit de inhoud (Star Wars-404 en alle foutpagina's blijven)
- dec. 2026 · losse hex- en px-waarden in componenten · alle waarden in `css/tokens.css`, de grep moet leeg zijn
- dec. 2026 · het bladerenpatroon bleef onder het papier terwijl mijn cv tandwielen kreeg · tandwielen in strakke lijnen (geen potlood), echt in elkaar grijpend, zonder zichtbare naaf; de tanden niet te lang en te dun
- dec. 2026 · knoppen zonder het handje als cursor · elke knop en klikbare zone krijgt `cursor: pointer`
- dec. 2026 · de vaardigheden als kraftmappen met labeltape: "past niet bij de site" · één machine van tandwielen in de stijl van de site
- dec. 2026 · een tool opende een aparte pagina zonder weg terug · een paneel over de pagina, en op `/projects?tool=` een knop "terug naar mijn cv" of "terug naar het project"
- dec. 2026 · "Basis op school" als hangende labeltjes, met "nog niet ingebouwd" · tabbladen, en niets wat zegt dat ik er geen projecten van heb (ik toon ze bewust niet)
- dec. 2026 · een verzonnen feit (het netwerk van de gameroom) · alleen wat ik vertelde of wat in de cursus staat
- dec. 2026 · tandwielen in de navbar die alleen versiering waren: "mensen gaan denken dat ze hierop kunnen klikken" · geen versiering die klikbaar lijkt
- dec. 2026 · een tandwiel dat maar één tik ver draaide · wat je aanzet, blijft lopen tot je het weer uitzet
- dec. 2026 · de transportband bewoog vanzelf mee met het scrollen: "ik kan zelf het tempo niet bepalen" (leerkracht) · wat beweegt, beweegt op het tempo van de gebruiker
- dec. 2026 · "op een tandwiel klikken" stond alleen in de tekst: "meeste gebruikers lezen de tekst niet" (leerkracht) · toon het: een handgeschreven notitie met een pijl naar het tandwiel
- dec. 2026 · "Basis op school" als eigen sectie na de vaardigheden leek een derde lijst tools · bij de opleiding, als uitklapper
