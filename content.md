# content.md
Dit bestand dient voor je om te zien wat er op de site komt, voor wie, en in welke volgorde de bezoeker het nodig heeft.
Hoe het eruitziet en hoe jij het moet zien en moet werken: zie `AGENTS.md`. Waarom het er zo uitziet: zie `ontwerpverslag.md`.

- De teksten op de site zijn in het Engels (brontaal). Dit plan is in het Nederlands.
- Elke sectie heeft: **Doel** (wat moet ze doen), **Publiek** (voor wie vooral), **Kernboodschap** (de ene zin die moet blijven hangen).

---

## Brief

| | |
|---|---|
| **Voor wie** | 1. **Bedrijven** in de Kempen die software en industriële automatisering combineren (stage nu, job na 2027). Ze scannen kort, op laptop of gsm, en willen weten: kan hij iets, wat deed hij zelf, hoe contacteer ik hem. · 2. **Docenten en stagebegeleiders** die het e-portfolio beoordelen. Ze lezen langer en willen per project het vak, de context en mijn rol. |
| **Wat moet de bezoeker kunnen** | In 5 s weten wie ik ben → met 1 klik een echt project zien, mét mijn rol → contact opnemen of mijn cv downloaden |
| **Waarom deze site** | Om snel een overzicht te geven van wie ik ben en wat ik doe, beter dan een cv alleen. |
| **Kernboodschap (hele site)** | Ik kom uit de elektromechanica (Siemens-PLC, HMI-schermen bij DCM) en schrijf nu software. Ik wil software maken die echte machines en processen aanstuurt. En ik maak graag dingen: in code, op papier, in 3D en in de keuken. |
| **Gevoel** | Mijn schetsboek. Echt gemaakt door mij, niet uit een template. |
| **Toon** | Eerlijk, concreet, informeel, eerder zakelijk dan enthousiast (zie `AGENTS.md` → Schrijfstijl) |
| **Talen** | EN (bron) + NL, FR, DE, automatisch vertaald. Kay leest NL zelf na. FR en DE kan Kay zelf niet controleren (cv: Frans A1, geen Duits). |

---

## Sitemap

```
/                    Home
├─ /projects             Projecten: uitgelicht · AR · web · automatisering & IoT
│   └─ /projects/{slug}  Projectdetail, eigen URL (12 projecten)
├─ /creations            Dingen die ik maak: eten · tekenen & schilderen · 3D-print · tech
├─ /about                Over mij: wie ik ben · mijn verhaal (#journey) · buiten code · werk
│   └─ /hobbies          Mijn hobby's met foto's
└─ /cv                   CV + pdf (in de taal van de site)

Overal     header (naam = home, Projects, Creations, About Me, CV, taal, licht/donker)
           gsm: dezelfde pagina's in een balk onderaan, binnen bereik van de duim
           footer: e-mail, GitHub, LinkedIn, Facebook, Instagram, 🥚
Fouten     404 · 418 · 7xx (easter eggs), altijd met navigatie en een link terug
```

**Waarom deze volgorde.** De navigatie volgt de vragen van de bedrijven, in de volgorde waarin ze die stellen:
1. Kan hij iets? → **Projects** staat eerst, en op de home staan 3 uitgelichte projecten.
2. Wie is hij buiten de opdrachten? → **Creations** (wat ik maak) en **About** (wie ik ben).
3. Hoe zet ik dit door? → **CV** als laatste stap, plus contact onderaan  home en in de footer.

Projects en Creations zijn bewust twee pagina's: het serieuze werk wordt zo niet verdund met brownies, en de leuke dingen hoeven niet te doen alsof ze een project zijn. /hobbies hangt onder /about omdat het een verdieping is van "buiten code", geen hoofdbestemming.

---

## 1. Home

- **Publiek:** iedereen, maar vooral het bedrijf dat 30 seconden heeft.
- **Kernboodschap:** "Ik maak dingen, in code én in het echt. Kijk naar mijn projecten."

### 1.1 Intro
- **Doel:** in 5 seconden weten wie ik ben en waar ik sta.
- **Inhoud:**
  - Kayn Gheyskens
  - Foto: `Kaynpfp.jpeg`. Tekent zichzelf in potlood, met een gearceerde ring rond het ovaal, en krijgt dan kleur.
  - "Creations, either in code, on paper, in 3D or in the kitchen."
  - "Applied Computer Science student at Thomas More Geel. I started in electromechanics, programming Siemens PLCs and HMI screens. Now I build applications and websites in different frameworks."
- **Actie:** primair → projecten · secundair → contact

### 1.2 De auto (signatuur, het interactieve element)
- **Doel:** in één beeld tonen dat ik software én echte, fysieke dingen maak.
- **Inhoud:** mijn eigen 3D-geprinte Porsche 911 (zwart, gouden velgen, echte leds) als 3D-model. Hij print zich laag per laag op het papier ("layer 120/269"). Handgeschreven notities wijzen naar de auto:
  - "my own model, printed & wired" · "the LEDs really work" · "gold rims, 0.1 mm layers" · "A ♥ K"
- **Toestanden:**
  - *laden:* "heating the nozzle…" (tot het model geladen is)
  - *leeg:* de printbed is leeg en de auto print zich laag per laag op; na het printen: "print it again"
  - *fout:* geen WebGL of het model laadt niet → een foto van de echte auto met "My printer is not drawing on this device (no 3D here), so here is the real one."
- **Verborgen extra's** (nergens aankondigen): koplampen = licht/donker, carrosserie = hupje + "beep beep", voorwiel = draaien, nummerplaat = hartjes, achterkant = remlichten.
- **Niet:** een HMI-kader rond de auto, statusregels, sturen of driften.

### 1.3 Twee plekken om rond te kijken
- **Doel:** de bezoeker kiest zelf: het serieuze werk of de leuke dingen.
- **Inhoud:** twee schetsboektabs: **Projects** · "The serious stuff" · "12 projects →" en **Creations** · "The fun stuff" · "32 creations →"

### 1.4 Uitgelichte projecten (3)
- **Doel:** bewijzen dat ik kan bouwen, zonder dat de bezoeker moet zoeken.
- **Inhoud:** StreetForge (nieuwste, AR en mijn eigen auto), PLC Screen System (mijn unieke hoek), GameScope (solo, full-stack). Elk met beeld, titel, wat het is, mijn rol en de stack.
- **Actie:** project openen · "All projects"

### 1.5 Achtergrond (kort)
- **Doel:** mijn verhaal in 3 stappen: electromechanics → software → software that drives machines.
- **Kernboodschap:** de richting waarin ik wil groeien.
- **Actie:** "Read my story" → /about#journey

### 1.6 Contact
- **Doel:** makkelijk contact opnemen.
- **Inhoud:** "Drop me a line" · gheyskens.kayn@gmail.com (klik = kopiëren, met de melding "Copied"; lukt kopiëren niet, dan opent je mailprogramma) · LinkedIn · GitHub · CV

---

## 2. Projecten (/projects en /projects/{slug})

- **Doel:** tonen wat ik kan, het sterkste eerst.
- **Publiek:** bedrijven (scannen de kaarten) en docenten (lezen de detailpagina).
- **Kernboodschap:** "Echte projecten, en je ziet precies wat ík deed."
- **Volgorde:** uitgelicht → AR → web → automatisering en IoT. Niet per schooljaar.
- **Kaart:** beeld · titel · 1 zin · rol (solo / team van N) · stack · jaar · status
- **Filter:** chips per soort. Op de gsm staan ze op één rij die je opzij swipet, met "swipe for more →" eronder zolang er nog meer is (ook bij Creations en de rij hobby's op /hobbies).
- **Detail:** op een laptop staan de foto's links (ze blijven staan als je scrolt) en de tekst rechts, op de gsm de foto's bovenaan. Groep · jaar → titel → wat het is → feiten (rol, vak, status, groter gezet) → **Built with** (de tools als onderstreepte woorden, een link als een ander project de tool ook gebruikt) → **Worked in** (editors) → "Part of {vaardigheid} on my CV →" → links en downloads → het verhaal. Beelden: klik = groot, swipen, pijltjes, Esc sluit.
- **Een tool of vaardigheid** (`/projects?tool=docker`, `/projects?stack=plc`): bovenaan wat het is, bij welke vaardigheid op mijn cv het hoort en welke tools er nog in zitten, daaronder de projecten ermee en een strook "My other projects". Wie van het cv of een project komt (`&from=cv` of `&from={slug}`), krijgt een knop terug: "← Back to my CV" of "← Back to {project}".

| # | Project | Wat | Vak, jaar | Rol | Stack | Links |
|---|---|---|---|---|---|---|
| 2.1 | **StreetForge** ★ | AR car configurator: scan my 3D-printed 911, customise it, race it on printed F1 circuits | Mobile Development, 3de jaar, 2026 | started as a duo, finished solo | Flutter · Unity 6.3 · Vuforia · Firebase | APK (versie zonder Disney-modellen) |
| 2.2 | **PLC Screen System (DCM)** ★ | Bag-filling machine moved from an old PLC to a new Siemens PLC, with a new HMI | Elektromechanica, Githo Nijlen, 2024 | team of 2: HMI + moving the code | TIA Portal V17 · Siemens PLC · Ladder · HMI | documentatie (pdf) · foto's van de HMI (toestemming DCM ok) |
| 2.3 | **GameScope** ★ | Game review platform, 280+ games via RAWG | Web Development, 2de jaar, 2025 | solo | Laravel · Livewire · Tailwind · MySQL | live site (schoolproject, geen publieke GitHub) |
| 2.4 | **AR-workshops** (3) | Happy Bday Card · Signal Lost · Genie in a Box | Mobile Development, 3de jaar, 2026 | solo | Unity · Vuforia · C# | GitHub + APK's |
| 2.5 | **Chess platform** (bezig) | Platform for the Belgian chess federation for primary school teachers | Software Engineering, 3de jaar, 2026 | team of 4: login, lessons import, translations | Angular · .NET · EF Core · PostgreSQL | chess-prod.pages.dev |
| 2.6 | **KVV Rauw** | Web app for a football club in Mol | Full Stack Essentials, 2de jaar, 2025 | team of 6: locations & opponents, agenda, trainings, shop | Laravel · Tailwind · MySQL | live site |
| 2.7 | **Feest op Tafel** | Business case, user research and a Figma prototype for a hobby baker | SKILLS, 2de jaar, 2024 | group: business case, research, admin prototype | Figma · ERD · URS | prototypes · URS |
| 2.8 | **The Vault** | IoT safe: face scan + keypad code | IoT Essentials, 1ste jaar, 2024 | group: all hardware | Orange Pi · Python · MQTT | demo video |
| 2.9 | **Circuit-Hack** | Site that helps teachers explain computer hardware | SKILLS, 1ste jaar, 2024 | group: design, JS components | HTML · CSS · JS | live site |
| 2.10 | **Breendonk Memorial** | Site about Fort Breendonk and my reflection | Communication Skills, 2de jaar, 2025 | solo | HTML · CSS | live site |


---

## 3. Creations (/creations)

- **Doel:** de "fun stuff". Tonen dat ik graag dingen maak, ook buiten de grote projecten.
- **Publiek:** vooral bedrijven die willen weten wie er achter de projecten zit.
- **Kernboodschap:** "Ik maak graag dingen, en ik maak ze af."
- **Inhoud:** 32 polaroids met een filter **Food · Drawing & paint · 3D print · Tech & setup**, elk met het aantal. Op de gsm één per rij, met de foto naast de tekst.
  - Print: de Porsche 911 op 1:20 (linkt naar de home), VW-houders, Toothless wobble head
  - Art: Monster Book, de engel-en-duivelmuur met schets, Warhammer-miniaturen
  - Tech: de foutpagina's (725, 218, 777), elk met een link naar de echte pagina, en de gameroom
  - Food: 15 gerechten en desserts
- **Lege toestand:** een filter zonder resultaat (bv. een oude link `/creations?cat=video`) toont "Nothing in this drawer (yet)." met een knop "Show everything".

---

## 4. Over mij (/about en /hobbies)

- **Doel:** wie ik ben buiten school en code. Persoonlijkheid, met bewijs.
- **Publiek:** bedrijven die een gesprek overwegen; docenten.
- **Kernboodschap:** "Een maker met een weg: van machines naar software, en terug."
- **Volgorde:** wie ik ben → mijn verhaal → buiten code → werk → Wolf
- **4.1 Wie ik ben:** draw, paint miniatures, 3D print, bake, karting, snowboarding, wakeboarding, consoles, Siberian husky Wolf.
- **4.2 Mijn verhaal (#journey):** tijdlijn met het nieuwste bovenaan (ook op de home en het cv), getypt tijdens het scrollen. De lijn is een tandheugel: een tandwiel rolt naar beneden terwijl je scrolt, bovenaan verroest en onderaan nieuw staal. Van oud naar nieuw: before 2018 → Githo Nijlen 2018–2024 (Industriële wetenschappen → Elektromechanica, DCM) → Thomas More 2024–2026 → stage Thermal Focus maart–mei 2027 → next: software and machines together. Max. 75 tekens per regel.
- **4.3 Buiten code:** op /about kort in kolommen, met "More about my hobbies →". Op /hobbies krijgt elke hobby een eigen layout: fotostrook (tekenen), grote foto + sticky note (miniaturen), raster (3D-prints), video (gameroom), drie kleine kaarten (snowboarden · karten · wakeboarden), een carrousel van polaroids die rond blijft gaan (Wolf): swipen of slepen, de volgende foto piept ernaast, klik = groot.
- **4.4 Werk:** De Boekt 2021–2022 (afwasser → sous-chef, weekends en vakanties), Trenta Sette 2022–nu (sous-chef, desserts), af en toe sushibar Kintsukuroi.

---

## 5. CV (/cv)

- **Doel:** alles op één plek, makkelijk te scannen en te downloaden.
- **Publiek:** HR en stagebegeleiders.
- **Kernboodschap:** "Dit is wat ik kan en wat ik deed, op één pagina."
- **Inhoud:** contact (e-mail, telefoon, LinkedIn en GitHub met hun icoon, 2250 Olen, rijbewijs B) · profiel · ervaring · opleiding (stage Thermal Focus 2027, Thomas More, Githo Nijlen) · vaardigheden (zie 5.1) · talen (Nederlands moedertaal, Engels B2, Frans A1) · pdf-download in de taal van de site.

### 5.1 Vaardigheden: één machine
- **Doel:** tonen wat ik kan bouwen, met het bewijs (de projecten) één klik verder, zonder dat de bezoeker de pagina verlaat.
- **Kernboodschap:** "Dit kan ik bouwen, en hier zie je waarmee."
- **De tandwieltrein:** boven de trein staat een handgeschreven "tap a gear" met een pijl die naar een tandwiel wijst en af en toe kort wipt. Na de eerste tik verdwijnt hij. Elk tandwiel is iets wat ik kan bouwen, hoe groter hoe meer projecten: Laravel · Full-stack (Angular & .NET) · AR · Mobiel · PLC · IoT · Web · Ontwerp. Tik op een tandwiel: de hele trein draait mee, en op een getapet blad ernaast staat wat ik ermee kan, de tools en de polaroids van de projecten. `/cv#stack-plc` opent meteen dat tandwiel.
- **Tools:** onderstreepte woorden. Een klik opent een paneel met de projecten van die tool (van rechts op een laptop, van onder op de gsm). ✕, Escape of ernaast klikken sluit het, en je staat waar je was. Onderaan: "See on the projects page".
- **My tools:** een transportband tussen twee tandwielen, met Git, GitHub Actions, Docker, Testing & debugging, Agile/Scrum, Linux/Bash, VS Code, Visual Studio, PhpStorm. Je beweegt hem zelf, op je eigen tempo: swipen, slepen of opzij scrollen. Hij gaat rond, en de tandwielen draaien mee met hoe ver je hem verschuift. Een hint "drag the belt" schuift hem één keer kort op en verdwijnt zodra je hem gebruikte.
- **Op school geleerd:** geen eigen sectie meer, maar een uitklapper bij de opleiding Thomas More: "Also learned here, outside my projects" (Java · React · MySQL · Postman · Network fundamentals, elk met wat ik ervan ken). Network fundamentals volgt de leerdoelen en labs van Network Essentials (OSI en TCP/IP, subnetten en VLSM, routers en switches in Packet Tracer).
- **Niet:** "nog niet ingebouwd" of iets anders dat zegt dat ik er projecten van heb: die zijn er, maar ik toon ze bewust niet.
- **Zonder JavaScript:** alle bladen staan onder elkaar, tools zijn gewone links naar /projects, de band is een rij die opzij scrollt.

---

## 6. Overal

- **Header:** logo + naam (link naar home) · Projects · Creations · About Me · CV · taal (één vlag, de andere talen bij klik) · licht/donker. Niets erachter dat klikbaar lijkt maar het niet is (de tandwielen die er stonden, zijn weg). Op de gsm staan de pagina's in een balk onderaan; daar verdwijnt de taalcode en schaalt mijn naam mee.
- **Achtergrond:** grote tandwielen die in elkaar grijpen: op de home één links en een paar rechts, op de andere pagina's klein in de hoeken. Ze draaien mee als je scrolt.
- **Footer:** e-mail, GitHub, LinkedIn, Facebook, Instagram, 🥚
- **Foutpagina's:** alle grappen blijven, ook de Star Wars-intro op de 404. Met de gewone navigatie, footer en schetsboekstijl.
- **Per pagina:** eigen `<title>`, `meta description`, `canonical`, en `og:`-tags voor LinkedIn/WhatsApp/Teams met een deelafbeelding (`images/og-image.png`: foto, naam, tagline, de auto).

---

## Beslissingen

- [x] **Stijl:** schetsboek. Papier met fijne puntjes, tape, polaroids, potloodlijnen. Dark mode = warm bruin papier, crèmekleurige polaroids.
- [x] **Font:** Instrument Sans om te lezen, Caveat als handschrift. Geen derde font.
- [x] **Talen:** EN, NL, FR, DE, automatisch vertaald.
- [x] **Decoratie:** tandwielen in strakke lijnen, echt berekend (ze grijpen in elkaar). Ze vervangen het bladerenpatroon, omdat mijn cv nu ook tandwielen heeft.
- [x] **Signatuur:** mijn 3D-geprinte auto die zich print in de hero. Beelden die zichzelf in potlood tekenen.
- [x] **Licht/donker:** zon/maan-knop op elke pagina, cross-fade van 600 ms. Koplampen aan in dark mode.
- [x] **Projectdetail:** eigen pagina per project.
- [x] **Projects en Creations:** twee aparte pagina's.
- [x] **Coffee clicker:** weg. De foutpagina's blijven.
- [x] **Socials:** GitHub, LinkedIn, Facebook, Instagram.

---

## Bronnen

**Inhoud** · alle teksten, foto's en projecten zijn van mij. Projectinfo komt uit de opdrachten en verslagen van Thomas More en Githo Nijlen, en de documentatie van de DCM-stage (`files/DCM-stage GIP.pdf`, foto's met toestemming van DCM).

**Beeld**
- Tandwielen: zelf berekend in `js/gears.js` (evolvente tanden), geen beeldbestand.
- Bladerenpatroon (niet meer gebruikt, het bestand staat nog in `images/`): Freepik, "Watercolor tropical leaves background" (bestand `watercolor-tropical-leaves-background_52683-64400`), in grijs omgezet.
- Foto's, tekeningen, 3D-prints, gerechten: eigen werk van Kay.
- 3D-model van de auto: `models/porsche.glb`, gemaakt van de STL- en gcode-bestanden van de auto die Kay zelf printte en bedraadde (`porsche_911_led_magneet`).
- Logo: mijn eigen KG-monogram (KgWorks), in inkt gezet voor deze site.
- Iconen (pijlen, zon/maan, sociale media): eigen inline SVG. Vlaggen: eigen "krijt"-tekening in SVG.

**Fonts** · Instrument Sans en Caveat via Google Fonts (SIL Open Font License).

**Code**
- Tailwind CSS v4 (MIT) · Alpine.js 3 (MIT) · three.js (MIT, `js/vendor/three/LICENSE`)
- AI: Claude (Anthropic) via Claude Code, zie `ontwerpverslag.md` → Gebruikte tools.

**Richtlijnen** · WCAG 2.2 AA (W3C) · Nielsen, "10 Usability Heuristics" · gecontroleerd met axe-core 4.

# AI gebruik
voor structuur en de inhoud van deze file te verduidelijken en beter te verwoorden om dit dan later mee te geven aan de AI agent.
