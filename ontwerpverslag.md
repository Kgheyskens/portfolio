# Ontwerpverslag · kgworks.be

Kayn Gheyskens · UI/UX individuele opdracht · route: site in code
Live: https://kgworks.be · Code: deze repo (`portfolio-schetsboek/`), met de oude versie ernaast (`portfolio-origineel/`)

> **Kay:** dit is een ontwerp. Lees alles na en pas het aan in je eigen woorden. Vraag 4 heeft nog een stuk dat jij moet invullen na de test met je ouders (gemarkeerd met ✍️).

---

## 1. Voor wie is de site, en wat moet die bezoeker kunnen doen?

**Voor wie.** Twee soorten bezoekers, in deze volgorde:
1. **Bedrijven in de Kempen** die software en industriële automatisering combineren. Ze zoeken een stagiair nu en een junior na 2027. Ze hebben weinig tijd en kijken vaak op hun gsm, via een link op LinkedIn of in een mail.
2. **Docenten en stagebegeleiders** die mijn e-portfolio beoordelen. Zij lezen langer en willen per project het vak, de context en wat ik zelf deed.

**Wat moeten ze kunnen.** In 5 seconden weten wie ik ben → met 1 klik een echt project zien, mét mijn rol → contact opnemen of mijn cv downloaden.

**Wat mij anders maakt.** Ik kom uit de elektromechanica (Siemens-PLC's en HMI-schermen, stage bij DCM) en schrijf nu software. En ik maak graag dingen: in code, op papier, in 3D en in de keuken. Dat laatste wilde ik niet in een lijstje "hobby's" steken, maar het hele gevoel van de site laten bepalen.

De volledige brief en de sitemap staan in `content.md`.

---

## 2. Welke richtingen verkende ik, en waarom koos ik deze?

Mijn startpunt was mijn oude portfolio: blauw, glas-effect, "Hi, I am", een draaiende verlooprand rond mijn foto, sterren en Matrix-regen. Werkend, maar je kon het niet onderscheiden van duizend andere AI-gegenereerde portfolio's.

| Origineel (vóór 1 december 2026) |
|---|
| ![Origineel](screenshots/richtingen/0-origineel-home-light.jpg) |

Met Claude verkende ik daarna zeven richtingen, elk vanuit een ander idee:

| # | Richting | Idee | Screenshot | Waarom niet (of wel) |
|---|---|---|---|---|
| 1 | **HMI-paneel** | Mijn PLC-achtergrond: de 3D-auto in een bedieningspaneel met statusregels ("LAYER 269/269", "LIGHTS ON") | ![](screenshots/richtingen/1-hmi-paneel-light.png) | Het verhaal klopt, maar het zag eruit als elk portfolio. Mijn reactie toen: *"het moet geen standaard portfolio look hebben. Make it special like me."* |
| 2 | **Auto met schakelaar** | De auto groot in de hero, een tuimelschakelaar voor licht/donker | ![](screenshots/richtingen/2-auto-met-schakelaar-light.png) | De rij met monospaced statusregels en toetsen: *"dit ziet er bv heel AI uit"*. |
| 3 | **Clamshell / elektronica** | Mijn eigen idee: de auto klapt open, je ziet de bedrading, en elk onderdeel is een link naar een pagina | ![](screenshots/richtingen/3-clamshell-elektronica.png) | Leuk als idee, maar in het echt: *"de lichten zijn raar en ik wil meer zo'n echte leuke ervaring"*. Navigatie verstoppen in een 3D-model is ook slecht voor bedrijven met weinig tijd: de gewone navigatie moet er toch staan. |
| 4 | **Nachtgarage** | De auto in een donkere garage met tl-buizen, koplampen als lichtschakelaar | ![](screenshots/richtingen/4-nachtgarage-dark.jpg) | Mooi, maar zwaar (schaduwen, licht) en *"alles is best haperig"*. Het past ook niet bij de andere dingen die ik maak. |
| 5 | **Garage-site** | Dezelfde garage, maar uitgewerkt over de hele site | ![](screenshots/richtingen/5-garage-site-light.jpg) | Ik vond de werkplaats leuk, maar ik was *"echt niet overtuigd"*. De rest van de site werd een gewone site met een garage bovenaan. |
| 6A | **Mockup: HMI-mix** | Werkplaats + bedieningspaneel, donker, compacte kaarten | ![](screenshots/richtingen/6-mockup-A-hmi-mix.jpg) | Professioneel, maar koud. Mijn tekeningen, gerechten en de muurschildering passen er niet in. |
| 6B | **Mockup: schetsboek** | Mijn schetsboek: papier, tape, polaroids, handschrift. De auto print zich óp het papier. | ![](screenshots/richtingen/6-mockup-B-schetsboek.jpg) | **Gekozen.** *"dat schetsboek vindt ik ook wel cool"* → *"dan vindt ik het sketchbook leuker"*. |
| 7 | **Schetsboek v1 → eindversie** | De eerste uitwerking, daarna verfijnd (zie vraag 3) | ![](screenshots/richtingen/7-schetsboek-v1-light.png) | |

**Waarom het schetsboek.**
- **De brief:** "ik maak dingen" is mijn kern. Een schetsboek is de plek waar je dingen maakt. Code, tekeningen, 3D-prints en recepten horen er allemaal in thuis, zonder dat het serieuze werk verdwijnt: projecten krijgen een eigen pagina, de rest staat bij Creations.
- **Herkenbaar zonder logo:** puntjespapier, tape, polaroids, Caveat-handschrift en mijn eigen auto die zich laag per laag op het papier print. Geen enkel deel komt uit een template.
- **Mijn huisstijl blijft:** eerst lag het bladerenpatroon van mijn cv en motivatiebrief onder het papier. Toen mijn cv tandwielen kreeg, kwamen die ook op de site (zie 3.12).
- **Het verhaal van de auto blijft:** de printanimatie uit richting 2–5 (*"die 3D print animatie die je had was wel geweldig, die moet er wel in"*) zit nu op het papier, zonder HMI-kader.
- **Principe:** één kenmerkende animatie (de print, en beelden die zichzelf in potlood tekenen), de rest blijft rustig.

**Eindresultaat**

| Licht | Donker | Gsm (320 px) |
|---|---|---|
| ![](screenshots/verslag/eind-home-licht.png) | ![](screenshots/verslag/eind-home-donker.png) | ![](screenshots/verslag/eind-home-320.png) |

---

## 3. Welke keuzes maakte ik zelf?

Telkens wat de AI voorstelde (voor), wat ik besliste (na) en waarom.

### 3.1 Geen markeerstift en geen onderstreepte woorden
| Voor | Na |
|---|---|
| ![](screenshots/richtingen/7-schetsboek-v1-light.png) "code", "paper", "kitchen" met markeerstift en onderstreping | ![](screenshots/verslag/eind-home-licht.png) gewone tekst, alleen titels in handschrift |

*"die gemarkeerde teksten vind ik beetje vaag"* en *"die onderlijnde woorden vind ik ook vaag"*. Een onderstreept woord ziet eruit als een link. Wie erop klikt en niets ziet gebeuren, vertrouwt de rest ook minder. Nu is het handschrift voor titels, notities en jaartallen, en lopende tekst is gewoon tekst.

### 3.2 Een warmere achtergrond
| Voor | Na |
|---|---|
| ![](screenshots/origineel-home-1440-light.png) koel lichtblauw en wit | ![](screenshots/schetsboek-home-1440-light.png) warm crème papier |

Ik koos bewust voor een warmere achtergrondkleur in light mode: crème papier (`--kg-page: #f4efe4`, kaarten `#fbf8f0`) in plaats van het koele lichtblauw en wit van mijn oude site. Koel blauw-wit voelt als een standaard techsite. Warm papier voelt als een echt schetsboek, laat mijn foto's, tekeningen en gerechten warmer ogen, en past bij het bladerenpatroon uit mijn huisstijl. De inkt (`#22201c`) is ook warm zwart in plaats van puur zwart, zodat het contrast hoog blijft (ruim boven 4,5 : 1) zonder hard te zijn.

### 3.3 Mijn logo in inkt
| Voor | Opties | Na |
|---|---|---|
| ![](screenshots/verslag/logo-oud.png) blauw-groen verloop | ![](screenshots/logo-opties.png) | ![](screenshots/verslag/logo-nieuw-nav.png) |

Mijn KG-monogram had een blauw-groen verloop, en verlopen passen niet in een schetsboek (zie `AGENTS.md` → Anti-slop). Claude maakte vijf opties: het monogram in inkt, het monogram in 3D-printlagen, een nieuwe KG in potlood, een stempel en een opgeplakt label. Ik koos **het monogram in inkt**: het blijft mijn eigen, herkenbare logo, maar nu in dezelfde inkt als de rest van de site, met een licht ruwe pennenrand. Het neemt de kleur van het thema over (donkere inkt overdag, crème 's avonds) en staat ook als icoon in het browsertabblad.

### 3.4 Niets beweegt bij hover, er wordt getekend
| Voor | Na |
|---|---|
| Kaarten en knoppen kantelden, kwamen omhoog of krulden om (tilt, lift, peel). Ook de vlaggen kantelden. | ![](screenshots/verslag/hover-kaart.png) ![](screenshots/verslag/hover-knop.png) |

*"only add the drawing/arcering animation on the button, so it doesnt tilt anymore"*, *"die tilt animaties op de vlaggen van de talen moet ook niet, de hover op de project cards vind ik raar"*. Bewegende kaarten trekken de aandacht weg van de inhoud en voelen als een effect om het effect. Nu tekent een potlood een lijn rond een klikbare kaart, en een knop krijgt arcering. Alleen wat klikbaar is, krijgt een hover. Zo leert de bezoeker snel wat klikbaar is.

### 3.5 Mijn foto: een gearceerde ring in plaats van een draaiende rand
| Voor | Na |
|---|---|
| ![](screenshots/richtingen/0-origineel-home-light.jpg) draaiende verlooprand (origineel), daarna een getekende cirkel | ![](screenshots/verslag/eind-home-licht.png) |

De AI tekende eerst een cirkel rond mijn foto. *"de cirkel tekening erond vindt ik niet zo nice"* → *"ipv dat de cirkel rond gaat kan het niet schuin getekend worden zoals de lijnen het tonen?"* → *"een soort snelle krabbel over het papier"*. Nu wordt een ring van diagonale potloodlijnen gekrabbeld, tegelijk met de schets van mijn gezicht, en daarna krijgt de foto kleur. Het tekenen moest zichtbaar zijn, maar klaar voor de kleur komt: anders wacht je.

### 3.6 Getypte tekst die nooit achterloopt
De AI liet de tijdlijn infaden. Ik wilde echt typen (*"kan het meer echt een typ animatie worden?"*), maar *"heel snel naargelang hoever je scrolled, anders moet je bv wachten tot je verder kan lezen"*. De snelheid hangt nu af van het scrollen. De lezer wacht nooit, en met `prefers-reduced-motion` staat alle tekst er meteen.

### 3.7 De auto staat gewoon op het papier
| Voor | Na |
|---|---|
| ![](screenshots/richtingen/3-clamshell-elektronica.png) | ![](screenshots/verslag/toestand-auto-klaar.png) |

Geen HMI-kader, geen statusregels, geen openklappende auto. Wel handgeschreven notities met feiten ("the LEDs really work", "gold rims, 0.1 mm layers"). De interacties (koplampen = licht/donker, hartjes op de nummerplaat, een hupje) zijn extra's: *"de interacties zijn extra, dus die moet je niet specifiek vermelden"*.

### 3.8 Projecten en creaties apart
In mockup B stonden projecten en creaties onder elkaar op de home, en de projecten waren *"echt enorm groot op de home page"*. Nu kiest de bezoeker op de home tussen twee tabs: **Projects · the serious stuff** en **Creations · the fun stuff**. Een bedrijf vindt zo meteen het werk, en mijn brownies staan het niet in de weg.

### 3.9 De Star Wars-404 blijft
Bij het opruimen van "slop" wilde de AI de foutpagina's vereenvoudigen. *"mijn 404 moet wel die starwars blijven hebben!!"* De grappen op de foutpagina's zijn van mij, niet van een template. Ze kregen wel de gewone navigatie, de footer en een duidelijke weg terug.

![](screenshots/verslag/eind-404-donker.png)

### 3.10 Echte inhoud, en de inhoud blijft
De AI schreef eerst wervende zinnen ("passion for technology", "Tech Enthusiast") en liet bij een nieuw ontwerp soms functies weg. Ik schrapte die zinnen en legde vast: *"je moet nog altijd de originele dingen van het portfolio behouden"*. Teksten zijn volledige zinnen zonder puntkomma's, in mijn eigen stem (zie `AGENTS.md` → Schrijfstijl). Feiten heb ik zelf gecorrigeerd: pas in 2024 werkte ik met PLC's, eerst op school en daarna bij DCM met een klasgenoot; KVV Rauw was een team van zes; het vak van Feest op Tafel heette SKILLS.

### 3.11 Waar AI tekortschoot
- **Losse waarden.** De AI zette kleuren en maten rechtstreeks in componenten (`#f6e7a6`, `44px`, …). Ik liet alles naar één bestand verhuizen: `css/tokens.css`. De zoekopdracht naar `#`, `px` en `rem` buiten dat bestand geeft nu niets meer terug.
- **Haperen.** Effecten zoals bloom en realtime schaduwen maakten de home traag op een gewone laptop. Ik bleef melden dat het *"haperig"* was tot het vlot liep: geen post-processing, vaste schaduwen, de portretschets één keer getekend.
- **Dark mode.** De eerste dark mode was gewoon "donker": de tape was onzichtbaar en *"op darkmode heeft het ook niet echt dezelfde vibe"*. Nu is het hetzelfde schetsboek 's avonds: warm bruin papier, crèmekleurige polaroids, stevigere tape.

### 3.12 Tandwielen in plaats van bladeren
Mijn cv kreeg tandwielen, dus de bladeren op de site moesten weg. De AI tekende ze eerst in potlood, met een cirkel van tandwielen in het midden. *"ik wil die middencirkel van tandwielen niet zien, ik wil het zoals je toen bij je voorbeelden had getoond, 1 langs links en 2 langs rechts die gewoon in elkaar zitten en dan niet in de tekenstijl"*, en *"nu vind ik de tanden bv iets te lang en te dun"*. Nu zijn het strakke lijnen met echte tanden: ze zijn berekend, dus ze grijpen echt in elkaar en draaien mee als je scrolt. Op de tijdlijn wordt de lijn een tandheugel met een tandwiel dat naar beneden rolt, en *"het is leuk als het vanboven een verroest tandwiel is en naarmate je naar beneden gaat dat je een vernieuwd tandwiel ziet"*: mijn verhaal van oud naar nieuw.

### 3.13 Mijn vaardigheden als machine
De AI stelde eerst gekleurde labels voor, daarna kraftmappen met labeltape, en daarna een ringmap, een ladekast en een snijmat. *"Past niet bij de site"* en *"dit spreekt me gewoon niet echt aan, dat tandwiel idee lijkt me op zich wel nice"*. Nu is het één machine, in dezelfde lijnen als de rest:
- **een tandwieltrein:** elk tandwiel is iets wat ik kan bouwen, hoe groter hoe meer projecten. Tik erop en de trein draait, en ernaast staan de tools en de projecten;
- **een transportband** voor hoe ik werk (Git, Docker, …): die tools draaien onder elk project mee. *"als ik op zo'n tandwiel duw moet het ook blijven draaien"*, dus de tandwielen van de band zijn een aan/uit-knop;
- **tabbladen** voor de basis van school. De AI zette er "nog niet ingebouwd" bij, maar *"ik heb wel projecten hiervan maar hier ben ik gewoon niet echt trots op"*. Die zin is weg.

**Na de feedback van de leerkracht.** *"meeste gebruikers lezen de tekst niet, hoe kan je dan toch duidelijk maken dat men op een tandwiel moet klikken?"* Boven de trein staat nu een handgeschreven "tik op een tandwiel", met een pijl die naar een tandwiel wijst en af en toe kort wipt, zoals de notities bij mijn auto. Over de band: *"ik kan zelf het tempo niet bepalen, wat storend is"*. Nu beweeg je hem zelf (swipen of slepen), met een hint "sleep aan de band" die verdwijnt zodra je het deed, en de titel werd "Mijn tools". En "Basis op school" leek *"een oplijsting van vaardigheden/tools, waarom staan deze niet in een van de twee secties die daarvoor komen?"*: het staat nu bij mijn opleiding, als uitklapper "Hier ook geleerd, los van mijn projecten".

Een tool aanklikken stuurde je eerst naar een aparte pagina, *"maar ik heb bv geen back om terug te gaan"*. Nu opent een paneel over de pagina, en wie toch naar de projectenpagina gaat, krijgt een knop terug naar het cv of naar het project.

### 3.14 Alleen wat klikbaar is, lijkt klikbaar
Rechts in de navigatie stonden drie gekleurde tandwielen, als versiering. *"mensen gaan denken dat ze hierop kunnen klikken en dit is niet zo"*. Ze zijn weg. Omgekeerd kreeg elke knop het handje als cursor, en de tekst van een projectkaart wordt bij hover zwart (*"nu zie je die tekst amper donkerder worden"*). Dezelfde regel als bij 3.1: wat eruitziet als iets om op te klikken, moet ook iets doen.

---

## 4. Wat liep er mis, en hoe loste ik het op?

### 4.1 Zelf gevonden
| Probleem | Oplossing |
|---|---|
| Geen versiebeheer: na de redesign was mijn oude site weg. | Teruggezet uit back-ups die tijdens het werk gemaakt werden (`portfolio-origineel/`, met de afwijkingen in `README.md`). Nu staat alles in Git. |
| Een foto groot openen en dan sluiten om de volgende te zien. | De lightbox swipet door alle foto's van de huidige filter, met pijltjes, Escape en focus die terugkeert. |
| De carrousel sprong van foto 7 naar 9. | De teller rekent nu met de echte positie. |
| Op een 320 px-gsm botste mijn naam tegen de taalknop, en "About Me" brak af in de balk onderaan. | Kleiner logo en handschrift onder 352 px, de taalcode verdwijnt daar (de vlag en het label voor schermlezers blijven). |
| Kon de 3D-auto niet laden (geen WebGL), dan bleef er een lege plek. | Fouttoestand: een foto van de echte auto met een zin die zegt wat er gebeurt. |
| Een filter zonder resultaat (een oude link `?cat=video`) toonde niets. | Lege toestand met een knop "Show everything". |
| De 🥚 in de footer was verborgen voor schermlezers, maar wel bereikbaar met Tab. | Uit de tabvolgorde gehaald: hij blijft een easter egg voor wie hem ziet. |
| Op een 320 px-gsm liepen de home-tabs, de chips en de Wolf-foto's uit het scherm, en mijn e-mailadres werd afgeknipt. | Chips op één rij die je swipet, het e-mailadres schaalt mee en breekt voor de @, de Wolf-carrousel blijft binnen zijn kolom. Gemeten: 0 px horizontaal scrollen op 320 en 360 px. |
| Op de Wolf-foto's klikken opende de grote foto niet meer, sinds je ze kon slepen. | Slepen begint pas na 6 px beweging. Een gewone klik opent de foto weer groot. |
| De transportband haperde soms. | Na één ronde sprong hij terug, maar een ronde was een paar pixels te lang berekend. Nu wordt de lengte gemeten. |
| Het paneel met de projecten van een tool viel onder de navigatie. | Het paneel hangt nu buiten de inhoud van de pagina, boven alles. |
| Een tekst over een vak klopte niet (de AI verzon dat ik het netwerk van de gameroom opzette). | Herschreven volgens de leerdoelen en labs van de cursus Network Essentials. |
| De filters en de sprongen op /hobbies namen op de gsm veel hoogte in (leerkracht). | Eén rij die je swipet, met "swipe voor meer →" zolang er nog meer is. |

**Toestanden van het interactieve element** (de auto op de home en de filter op /creations):

| Laden | Printen | Fout | Leeg | Resultaat |
|---|---|---|---|---|
| ![](screenshots/verslag/toestand-auto-laden.png) | ![](screenshots/verslag/toestand-auto-printen.png) | ![](screenshots/verslag/toestand-auto-fout.png) | ![](screenshots/verslag/toestand-filter-leeg.png) | ![](screenshots/verslag/toestand-filter-resultaat.png) |

**Getest** (Playwright + axe-core 4, op 12 pagina's, licht en donker, 320 en 1440 px):
- 0 fouten van axe-core voor WCAG 2.2 AA, ook contrast (4,5 : 1) in beide thema's
- geen horizontaal scrollen op 320 px en op 200 % zoom
- elke pagina helemaal met Tab: overal een zichtbare focus, alle klikzones minstens 24 px (meestal 44)
- taalmenu en lightbox: Enter opent, Escape sluit, focus keert terug

![Focus](screenshots/verslag/focus-knop.png)

### 4.2 Test met iemand anders ✍️

**Opzet.** Twee mensen (mijn ouders) die de site nog niet zagen. Ze krijgen een gsm met https://kgworks.be. Ik kijk toe en help niet.

**Taak:** *"Je bent een bedrijf dat een stagiair zoekt. Zoek een project waaraan Kayn in team werkte, en zoek uit wat hij daar zelf deed. Neem daarna contact met hem op."*

| | Persoon 1 | Persoon 2 |
|---|---|---|
| Gelukt? Hoe lang? | ✍️ | ✍️ |
| Waar twijfelde die? | ✍️ | ✍️ |
| Wat zei die hardop? | ✍️ | ✍️ |
| Klikte die op iets wat niet klikbaar is? | ✍️ | ✍️ |

**Wat ik zag en wat ik aanpaste:** ✍️ (bv. "Mijn mama zocht het e-mailadres eerst bovenaan; ik zette … "). Zet er een voor/na-screenshot bij als je iets aanpast.

---

## Gebruikte (AI-)tools en modellen

| Tool | Model | Waarvoor |
|---|---|---|
| **Claude Code** (Anthropic) | Claude Opus `[CHECK: versie]` | De richtingen verkennen en als werkende previews bouwen, de code van de redesign, de 3D-printanimatie (three.js), vertalingen NL/FR/DE, `content.md` en `AGENTS.md` opstellen, testscripts, dit verslag in ontwerp |
| **unslop** (skill voor Claude Code, door Damir Sokolovsky, CC BY 4.0) | via Claude | Een checklist om "AI-look" in de oude site te vinden (verlopen, glow, emoji-iconen, …) |
| **Playwright** + **axe-core** | geen AI | Screenshots, toetsenbordtest, contrast- en toegankelijkheidstest |
| Tailwind CSS v4, three.js, Alpine.js | geen AI | Bouwen |

- **Geen AI-beelden.** Alle foto's, tekeningen, prints en gerechten zijn van mij. Het 3D-model van de auto is gemaakt van de STL- en gcode-bestanden van mijn eigen print `[CHECK: wie ontwierp het origineel?]`.
- **Persoonsgegevens:** enkel mijn eigen gegevens. Foto's van DCM staan online met hun toestemming.
- **Wat ik zelf deed:** de richting kiezen en alles afwijzen wat niet bij mij paste (zie vraag 3), alle inhoud en feiten aanleveren en verbeteren, foto's maken, en de site testen en online zetten.
