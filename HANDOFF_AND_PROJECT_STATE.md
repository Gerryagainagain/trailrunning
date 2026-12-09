# 🏃‍♂️ RUNNING GUIDE – HANDOFF & PROJECT STATE DOCUMENT

**Document Version:** 12.54 (Mobile-Modal-Fix: Dynamisches Race-Sheet, 3-Reiter-Mobile-Layout & Doppel-Häkchen bereinigt · v12.54)  
**Last Updated:** December 07, 2026  
**Repository:** `https://github.com/Gerryagainagain/trailrunning.git`  
**Live Application URLs:**
- **Eigene Domain (Produktiv):** [https://gerhardschmal.de/trail/](https://gerhardschmal.de/trail/) (DomainFactory cPanel: `/public_html/gerhardschmal_de/page/trail/`)
- **GitHub Pages:** `https://gerryagainagain.github.io/trailrunning/`  
**Local Workspace Path:** `/Users/Gerhard/Desktop/running_guide`

---

## 📌 0. Deployment, Git & Hosting Protocol (§ 4 GEMINI.md)
* **Produktiv-URL:** `https://gerhardschmal.de/trail/` (mit SSL Let's Encrypt bis 25.02.2027 und auto HTTPS-Redirect via `.htaccess`).
* **Kein FTP / Keine Althoster-CI/CD:** Reines FTP sowie automatisierte GitHub-Action-Pipelines zu Althostern (DomainFactory, IONOS) sind **strikt verboten**.
* **Git & GitHub:** Bleibt die reine SSOT für Backups, Versionierung und Diffs.
* **Live-Deployment:** Erfolgt pragmatisch via Drag & Drop im cPanel File Manager (`trail/`).
* **Mecker-Pflicht:** Verlangt der Nutzer künftig FTP-Einrichtung oder Althoster-CI/CD, hat der Assistent sofort zu widersprechen.

---

## 📌 1. Project Overview & Release Freeze State (v12.54)

- **Mobile-Modal-Audit & Bugfix (v12.54) + Systemregel § 8 verschärft:**
  - **GEMINI.md § 8 (Realdaten-Only):** Striktes Totalverbot für hypothetische Zielzeiten, Ziel-Paces und Zeitkorridore (auch mit `[HYPOTHESE]`-Tag) in Code, Briefings und Analysen verankert – Rechnungen nur noch auf ausdrückliche Anforderung des Athleten.
  - **Ursache behoben (`openSheet` in [index.html](file:///Users/Gerhard/Desktop/running_guide/index.html)):** Im Race-Bottom-Sheet waren Distanz/Start (`10,0 km · 11:45`), Ziel (`SUB 58:00`), Pacing (`Windschatten am U-See`) und Ausschreibungslink (`sfd.de/martinslauf`) fest auf den Martinslauf hartcodiert, sodass auch der `7G-HM` vom 06.12. fälschlich als 10k Martinslauf angezeigt wurde. Jetzt komplett dynamisch aus `raceBriefings[rKey]` und `log.notes` gespeist.
  - **Mobile 3-Reiter-Modal (`styles.css` `@media (max-width: 600px)`):** `.timeline-box-3col` auf 1-spaltiges Layout gestapelt (bisher 155px+160px Overflow auf schmalen iPhones), `.map-frame` auf fixe `230px` Höhe ohne `calc(100% - 76px)`-Kollaps gesetzt, `.setup-card`-Padding und Tab-Abstände mobil optimiert.
  - **Doppeltes Häkchen (`✓ ✓`) bereinigt:** `renderMobileWeek` und `openSheet` entfernen führende `✓ ` aus `day.tag` vor dem Rendern.

- **Null-Hypothesen-Bereinigung aller 2027er Race Briefings (v12.53):**
  - Auf ausdrückliche Vorgabe des Athleten wurden **alle geschätzten Zielzeiten (`[Hyp.]`)** aus den noch nicht gelaufenen 2027er Briefings (`belgenbach`, `ret22`, `ts16`, `drachenlauf`) vollständig entfernt.
  - Kachel 4 zeigt nun einheitlich bei allen 6 kommenden 2027er Läufen die reine, faktische **Steigungsdichte (`Hm/km`)**: Belgenbach `30.7 m/km`, RET22 `37.3 m/km`, TS16 `50.3 m/km`, UTHA `33.5 m/km`, Müllerthal `32.4 m/km`, Drachenlauf `48.1 m/km`.
  - Ausschließlich real absolvierte Läufe (wie `7ghm` mit `2:33:30 Finish [Real]`) tragen Zeitwerte im Briefing.

- **Alle Race Briefings an Realdaten vom 06.12.2026 kalibriert (v12.52):**
  - **`7ghm` (Realdaten):** Auf `✓ FINISHED · 2:33:30 h · 21,14 km · +429 m · Start 09:51 · 0 °C bedeckt` umgestellt (Modal & Kalender-Klick).
  - **2027er Korridore (`[HYPOTHESE · Basis 7G-HM]` nach Freigabe durch Athleten aktualisiert):**
    - `belgenbach`: `3:45 h` → **`4:15 h` (`4:10–4:25 [Hyp.]`)**
    - `ret22`: `2:45 h` → **`3:15 h` (`3:10–3:25 [Hyp.]`)**
    - `ts16`: `2:15 h` → **`2:40 h` (`2:35–2:50 [Hyp.]`)**
    - `drachenlauf`: `3:15 h` / `+1050 m` → **`4:05 h` (`3:55–4:15 [Hyp.]`) / `+1250 m`**
  - **V1-Telemetrie-Parser:** Erweitert auf `finish` / `[hyp.]` mit sauberem Flag-Icon und automatischer `HH:MM:SS`-Formatierung ohne doppelte `h`-Einheit.

- **Wettkampf Sonntag 06.12.2026 (Siebengebirgs-Halbmarathon) fest verankert (v12.51):**
  - **Realdaten (Kategorie A · Garmin Connect · Start 09:51 Uhr):**
    - Distanz: **21,14 km** (`21140` m)
    - Gesamtzeit: **2:33:30 h** *(Bewegung: 2:31:49 h · Verstrichen: 2:33:34 h)*
    - Pace: **Ø 7:16 min/km** *(Beste: 4:25 min/km · Ø GAP: 8,5 km/h ≈ 7:03 min/km)*
    - Höhenmeter: **429 Hm D+ / 430 Hm D-** *(Min 207 m / Max 329 m · Dichte 20,3 Hm/km · +69 Hm über Ausschreibung)*
    - Herzfrequenz: **Ø 138 bpm** · **Max 157 bpm** · **Erholungs-HF (HRR): 27 bpm**
    - Laufen / Gehen: **2:18:32 h Laufen** / **13:45 min Gehen** / **1:13 min Inaktivität**
    - Leistung & Effizienz: **Ø 288 W** (Max 469 W) · **Ø 148 spm** (Max 181 spm) · **Ø Schrittlänge 0,93 m**
    - Training Effect: **5,0 Aerob (Pace / Hoch Aerob)** / **0,2 Anaerob** · **Belastungswert: 263**
    - Energie / Wetter: **1.502 Aktiv-kcal** (1.718 gesamt) · Schweißverlust **2.174 ml** · **0 °C bedeckt, 4 km/h Wind**
  - **Impact-Check Saison 2027 (§ 8 GEMINI.md):**
    - Ausgehend von `25,43 E-km` in `153,5 min` (`6:02 min/E-km` bei voller Ausbelastung TE 5,0) weichen alle 4 bisherigen `[Hyp.]`-Zielzeiten im Code (`Belgenbach 3:45`, `RET22 2:45`, `TS16 2:15`, `Drachenlauf 3:15`) um **> 11–20 %** nach unten ab. Realistische Korridore zur Freigabe durch den Athleten vorgelegt (`Belgenbach 4:10–4:25 h`, `RET22 3:10–3:25 h`, `TS16 2:35–2:50 h`, `Drachenlauf 3:55–4:15 h`).
  - **Globale Verankerung:** Fest in `defaultInitialRuns` ([app.js](file:///Users/Gerhard/Desktop/running_guide/app.js)), `seedDefaultRuns` & `weeksData[49]` ([index.html](file:///Users/Gerhard/Desktop/running_guide/index.html) und [preview_jahres_dashboard.html](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html)).

- **Chalet du Tchession Cover-Bild ersetzt (v12.50):**
  - Bestehendes `assets/ardennen_cover.jpg` (und `dist/assets/ardennen_cover.jpg`) durch das Originalfoto des Chalets (`1920×1271`) ersetzt.
  - Ausschnitt in `seasonCardsData[0]` ([index.html](file:///Users/Gerhard/Desktop/running_guide/index.html)) auf `bgPosition: 'center 65%'` mit Cache-Buster `?v=12.50` justiert.

- **Realläufe KW 49 (Tapering 7G-HM) fest verankert (v12.49):**
  - **Dienstag, 01.12.2026 (`Locker GA1`):** **6,2 km** · **46:50 min** (Ø Pace **7:33 min/km**) · **28 Hm** · **Ø 116 bpm** (stabil im VT1-Basisfenster 105–118 bpm).
  - **Donnerstag, 03.12.2026 (`Aktivierung`):** **5,0 km** · **41:00 min** (Ø Pace **8:12 min/km**) · **29 Hm** · **Ø 119 bpm**.
  - **Globale Verankerung:** Fest in `defaultInitialRuns` ([app.js](file:///Users/Gerhard/Desktop/running_guide/app.js)), `seedDefaultRuns` & `weeksData[49]` ([index.html](file:///Users/Gerhard/Desktop/running_guide/index.html) und [preview_jahres_dashboard.html](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html)). KW-49-Zielumfang auf `32,6 km` synchronisiert.

- **Osterreise 2027 bestätigt: Chalet du Tchession (26.–30.03.2027, v12.48):**
  - Die beiden bisherigen März-Optionen (`12.–14.03.` und `26.–29.03.`) wurden durch die bestätigte Osterreise **26.–30. März 2027** ersetzt.
  - **Kalender & Q1-Shelf:** Neuer Trip `tchession` mit Titel **`Chalet du Tchession`**, Datum `26.–30.03.`, gelbem `REISE`-Badge und bestehendem Cover `assets/ardennen_cover.jpg`.

- **Blasse Versionsanzeige im Header integriert (v12.47):**
  - Direkt hinter `Trailrunning 2027` erscheint ein unauffälliges `v12.47` (`.brand-version`, `0.65rem`, `opacity: 0.24`, hellt beim Hover auf `0.55` auf).
  - **Auto-SSOT:** Liest die Versionsnummer beim Laden automatisch aus `<link href="styles.css?v=...">` aus, sodass sie künftig nie veraltet.

- **Ultra Trail Müllerthal [OPTION] Briefing-Modal & Trace-de-Trail-Karte hinterlegt (v12.46):**
  - **Realdaten (Trace de Trail #284388 · UTML Shorty):** Auf die exakten Track-Werte **20,9 km / +677 Hm D+ (32,4 Hm/km)** ab/an Heringer Millen aktualisiert (bisher `21,0 km / ~600 Hm`).
  - **Streckenkarte & Profil:** Hochgeladenes Karten-/Höhenprofil-Bild (`1024×588`) als `assets/muellerthal_route_map.jpg` (und `dist/assets/`) gespeichert und unbeschnitten via `mapFit: 'contain'` integriert.
  - **3-Reiter-Modal (`raceBriefings.muellerthal`):** V1-Telemetrie-Kacheln ohne geratene Zielzeit (§ 8), 4-Stufen-Roadbook entlang des Sägezahn-Sandsteinprofils (Consdorf, Scheidgen, Bech, Heringer Millen), Malto-Softflask-Verpflegung (§ 9) sowie Direktlink-Pill zu `https://tracedetrail.fr/fr/trace/284388`. Öffnet sich per Klick auf Q3-Karte `Müllerthal (Option)` und Tag `11.09.2027`.

- **Q3-Option Müllerthal konsistent angeglichen (v12.45):**
  - `muellerthal` in `seasonCardsData[2]` ([index.html](file:///Users/Gerhard/Desktop/running_guide/index.html)) um `Müllerthal (Option)` und `externalUrl: 'https://www.utml.lu/'` ergänzt → erhält damit automatisch dieselbe neutrale Apple-Glass-Pfeil-Pill wie `UTHA (Option)` und `Fantômes (Option)`.

- **Race-Card Pfeil-Pill (Variante A) & Modal-Typografie (V1 Compact Telemetry) ausgerollt (v12.44):**
  - **Shelf-Cards (Variante A · Apple Glass → Orange):** Alle klickbaren Karten (`.is-interactive`) zeigen unten rechts eine abgerundete Glas-Pill mit `→` Pfeil (`backdrop-filter: blur(10px)`). Beim Mouseover dreht der Pfeil smooth um `-45°` auf `↗`; bei bestätigten Hauptläufen (`.is-confirmed-race`) wechselt die Pill auf `var(--color-brand-orange)` mit dunklem Pfeil und orangenem Glow, bei klickbaren Optionen bleibt sie neutral hellglasig. Nicht-klickbare Reise-Cards bleiben ohne Pfeil.
  - **Modal-Metriken (V1 Compact 5er Telemetry):** `.metrics-bar-5` in allen 6 Renn-Briefings (`7ghm`, `belgenbach`, `ret22`, `ts16`, `utha15`, `drachenlauf`) auf 5 einzelne dunkle Telemetrie-Kacheln umgestellt: gesperrtes Uppercase-Micro-Label + orangenes Outline-SVG-Icon oben, ultrabreckige Display-Zahl (`900`, `tabular-nums`) + abgetrennte orangene Einheit (`km`, `m`, `Uhr`, `h`, `°C`, `m/km`) darunter. 0 px Höhenverlust für die Streckenkarte; responsives 2+2+1-Raster auf Mobilgeräten (`<= 600px`).

- **Juni-Urlaub 21.–24.06. korrigiert (v12.43):**
  - Tage `21.–24. Juni 2027` in [index.html](file:///Users/Gerhard/Desktop/running_guide/index.html) und [preview_jahres_dashboard.html](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html) von „Camping Kaub am Rhein“ auf **Bergurlaub Österreich · Aktive Erholung & Ausklang** korrigiert.
  - Kaub am Rhein (`Geschwistertreff Kaub`) bleibt sauber auf `25.–27.06.2027`.

- **Oranger Hover-Glow für bestätigte Läufe (v12.42):**
  - Bestätigte Saison-2027-Läufe (`belgenbach`, `ret22`, `ts16`, `drachenlauf`) erhalten via `isConfirmed: true` die Klasse `.is-confirmed-race` mit zusätzlichem orangenem Rahmen & Glow beim Mouseover (`--color-brand-orange`, `--phase-race-glow`, `--color-tint-orange-border`).
  - Klare 3-stufige UX-Hierarchie im Shelf: statische Reise-Cards (kein Hover) vs. klickbare Optionen (neutraler Hover) vs. bestätigte Hauptläufe (Hover + oranger Glow).

- **Hover & Pointer nur auf interaktiven Shelf-Cards (v12.41):**
  - `.shelf-card` nutzt standardmäßig `cursor: default;` ohne Hover-Anhebung.
  - Ausschließlich Karten mit hinterlegter Aktion (`raceKey` oder `externalUrl`) erhalten die Klasse `.is-interactive` mit `cursor: pointer;` und Hover-Effekt; nicht-klickbare Reise-Cards (z. B. Holland, Ardennen, Tirol, Kaub) bleiben statisch.

- **7G-HM Briefing an Frost-Wettervorhersage angepasst (v12.40):**
  - **Wetterdaten Sonntag 06.12.2026:** `-1 bis 0 °C` am Start (09:50 Uhr), `+2 °C` um 13:00 Uhr, durchgehend sonnig, `10 km/h` Mittelwind, kein Regen.
  - **Modal-Update (`raceBriefings['7ghm']`):** Metric auf `0–2°C · Sonne · 10 km/h`, Kleidung auf Funktions-Longsleeve/Merino + Windweste + lange Lauf-Tight + Handschuhe/Buff/Stirnband (keine Schuhe, keine Gels) sowie Hinweis auf Reifglätte im Schatten und lauwarm angemischte Malto-Softflask körpernah in der Weste.

- **Cover-Bild für beide August-Optionen hinterlegt (v12.39):**
  - Offizielles UTHA-Steilhang-Foto (`1920×1280` WebP) lokal als `assets/utha_cover.webp` (und `dist/assets/utha_cover.webp`) gespeichert.
  - In `seasonCardsData[2]` ([index.html](file:///Users/Gerhard/Desktop/running_guide/index.html)) für beide August-Optionen (`utha15` am 01.08. & `fantomes15` am 08.08.) mit `bgPosition: 'center 60%'` eingebunden.

- **Beide August-Optionen in Q3 integriert (v12.38):**
  - **Option 1 (So 01.08.2027):** UTHA 15KM (`15,0 km · 503 Hm · Baraque de Fraiture`, mit eigenem 3-Reiter-Modal & Höhenprofil).
  - **Option 2 (So 08.08.2027):** Trail des Fantômes 15KM (`15,0 km · ~600–740 Hm · > 90 % Singletrails · La Roche / Nisramont · ~280–380 Starter`) als lila gestrichelte Kalender-Option (`mIdx === 7, d === 8`) und klickbare Q3-Shelf-Karte (`https://www.trailrun.be/`).
  - **Chronologie in Q3:** `01.08. UTHA (Option)` → `08.08. Fantômes (Option)` → `11.09. Müllerthal` (Entweder-Oder-Auswahl für August, beide mit 2–3 Wochen Puffer vor dem Drachenlauf-Block ab `23.08.`).

- **UTHA 15KM [OPTION] Briefing-Modal & Höhenprofil hinterlegt (v12.37):**
  - **Asset:** Offizielles Höhenprofil (15,019 km / 503 m D+) bereinigt (fremder Close-Button oben rechts entfernt) und als `assets/utha15_route_map.png` (sowie `dist/assets/utha15_route_map.png`) gespeichert.
  - **3-Reiter-Modal (`raceBriefings.utha15`):** Vollwertiges Briefing mit Status `[OPTION]` (keine geschätzte Zielzeit gem. § 8, stattdessen echte Steigungsdichte `33.5 Hm/km` & Plateauhöhe `652m`), 4-Stufen-Roadbook für das invertierte Plateau-Profil (Auftakt-Downhill -200 Hm, VP `R1` bei KM 9,0, Schluss-Kick +75 Hm) sowie Malto-Softflask-Verpflegung (§ 9) und Camper-Basecamp-Infos.
  - **Darstellung (`.map-fit-contain`):** Unbeschnittene Anzeige des 1024×483-Breitformat-Höhenprofils auf Token-Basis (`var(--color-bg-node-dark)`).
  - **Trigger:** Öffnet sich direkt per Klick auf die Q3-Shelf-Karte `UTHA (Option)` sowie auf den `01.08.2027` im Jahreskalender.

- **Sommer-Option UTHA 15KM (01.08.2027) in Q3 integriert (v12.36):**
  - **Kalender-Markierung:** Sonntag, 01.08.2027 (`mIdx === 7, d === 1`) im Jahreskalender als lila gestrichelte Option (`.phase-option`) hinterlegt.
  - **Interaktive Info & Direktlink:** Klick auf den 01.08.2027 zeigt Eckdaten (15,0 km · 503 Hm · Rundkurs Baraque de Fraiture · Start 10:00 · Camper vor Ort) samt Link zu `https://utha.be/de/epreuves/15km`.
  - **Q3-Regal (Shelf):** Neue klickbare Option-Karte `UTHA (Option) · 15k / +503M` chronologisch vor Müllerthal eingepflegt (`externalUrl`-Support in `renderSeasonShelf`).
  - **Synchronisation:** [index.html](file:///Users/Gerhard/Desktop/running_guide/index.html) (`styles.css?v=12.36`), [preview_jahres_dashboard.html](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html) und `dist/` abgeglichen.

- **Multi-Map Pills & Alpenvereinaktiv Integration für TS16 (v12.35):**
  - **Zweite Karten-Pill im Modal:** Für den Tschirgant Sky Run TS16 (`ts16`) wurde neben dem bisherigen Track auf Trace de Trail eine zweite Pill für die offizielle Alpenvereinaktiv-Tour (`https://www.alpenvereinaktiv.com/de/tour/tschirgantskyrun-ts16/207466148/#caml=a14,1s2n7d,7t8fm9,0,0&dm=1`) integriert.
  - **Flexible Container-Architektur (`.map-overlays-container`):** Überlagert die Streckenkarte oben rechts mit konsistentem Apple-HIG-Styling (`gap: 8px`, flex-wrap, max-width Begrenzung gegen Überlappung auf Mobilgeräten).
  - **Single-Source-of-Truth:** Beide Links sind nun sowohl im Modal (`routeLinks`) als auch im interaktiven Kalender (Klick auf 12.06.2027) nahtlos erreichbar.
  - **Synchronisation:** `styles.css` auf v12.35 angehoben, nach `dist/` repliziert.

- **Apple HIG 3-Reiter Briefing-Modal global ausgerollt (v12.34):**
  - **Native Modal-Architektur:** Einzige, native Hülle (`.race-drawer`) ohne künstliche macOS-Window-Ampeln oder doppelte Rahmen.
  - **3 Segmentierte Reiter:**
    1. **Strecke:** Beinhaltet die 5 Key Metrics (`metrics-bar-5`) und die auf volle Breite skalierte Streckenkarte (`width: 100%; height: 100%; object-fit: cover;`) mit Komoot-Overlay oben rechts.
    2. **Raceplan:** Vollflächiges Timeline-Roadbook mit großer, klar lesbarer Typografie (KM 17.5 px, Taktik 15.5 px, VP 14.5 px). Redundanter Header entfernt.
    3. **Verpflegung:** Großzügige Setup-Cards für körpernahe Malto-Lösung und Wetter (Schriftgröße 15.5 px, Zeilenabstand 1.6). Keine Gels, keine Schuhe, keine Recovery.
  - **Viewport-Stabilität:** Feste Viewport-Höhe von 580 px (Desktop) verhindert jedes Springen der Modalhöhe beim Umschalten.
  - **Globaler Rollout:** Aktiv für alle Läufe (`7ghm`, `belgenbach`, `ret22`, `ts16`, `drachenlauf`).
  - **Checklisten-Audit:** Alle 10 Systemregeln aus `GEMINI.md` und `verhalten.md` zu 100 % erfüllt.

- **7G-HM Briefing bereinigt (v12.21):**
  - Schuhe komplett aus dem Ausrüstungs-Briefing entfernt (keine überflüssigen Angaben).

- **7G-HM Briefing an Witterung angepasst (v12.20):**
  - Startzeit auf **09:50 Uhr (Startgruppe 2)** synchronisiert.
  - Witterungs-Setup für **3 °C & Sonne**: Dünnes Longsleeve + Wind-/Laufweste; Dünnhandschuhe und Buff für die ersten 20 min; Allround-Trailschuhe für feste, griffige Forstwege; 1x 500ml Malto-Flask körpernah.

- **Reallauf Sonntag 29.11.2026 (Key Longrun Erkrath) fest verankert (v12.19):**
  - **Realdaten (Garmin Connect):**
    - Distanz: **15,27 km**
    - Zeit / Pace: **2:18:04 h** (Ø Pace: **9:02 min/km**, max: **4:54 min/km**)
    - Höhenmeter: **372 Hm** (Steigungsdichte: **24,4 Hm/km**)
    - Puls: **Ø 128 bpm** (Max: **152 bpm**)
    - Aufteilung: **1:52:06 h Laufen** / **24:16 min Gehen (Power-Hiking)**
    - Leistung: **237 W Schnitt** (Max: 433 W)
    - Training Effect: **3,8 Aerob** (Aufbau Tempohärte) / **0,2 Anaerob** (keine Azidose)
    - Leistungszustand: **+3 bis +5** nach Einlaufphase (ZNS erholt, hohe neuromuskuläre Frische)
  - **Sportwissenschaftliche Analyse & 7G-HM Abgleich:**
    - *Profil-Vergleich:* Erkrath forderte mit 24,4 Hm/km giftigere Rampen als der Siebengebirgs-HM (16,8 Hm/km auf rollenden Forstwegen). Gerhard bewältigte heute bereits **mehr absolute Höhenmeter (372 Hm)** als das gesamte Rennen (360 Hm) aufweist.
    - *Taktik:* 24 min konsequentes Power-Hiking an Steilstücken verhinderte Laktatakkumulation.
    - *Zielzeit-Korridor 7G-HM:* Der Korridor von **2:28 – 2:33 h** ist physiologisch voll bestätigt.
  - **Globale Verankerung:**
    - Fest in `defaultInitialRuns` ([app.js](file:///Users/Gerhard/Desktop/running_guide/app.js)), `seedDefaultRuns` & `weeksData[48]` ([index.html](file:///Users/Gerhard/Desktop/running_guide/index.html)) und [preview_jahres_dashboard.html](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html).

- **Monochrome Links im Saison-Briefing (v12.18):**
  - Signalfarben (Cyan/Orange) entfernt.
  - Buttons komplett monochrom und dezent gehalten (`rgba(255,255,255,0.65)`).

- **Minimalistische Links im Saison-Briefing (v12.17):**
  - Textballast und Zwischenüberschriften entfernt.
  - Nur zwei direkte Buttons: `UTMB ↗` und `my.raceresult ↗` unter den 5 Rennen.

- **Button-Label auf „Alle Läufe ›“ aktualisiert (v12.16):**
  - **Saison-Regal-Header:** Der Action-Button über dem Amazon-Shelf wurde von `Alle ›` auf `Alle Läufe ›` präzisiert.
  - Öffnet wie bisher den Slide-Over-Drawer `season_all` mit den 5 Saisonrennen und den Profilen UTMB Index & Race Result.

- **Offizielle Athleten-Profile in Saison-Historie integriert (v12.15):**
  - **Saison-Modal („Alle ›“ / `season_all`):** Um eine elegante zweite Sektion *„Offizielle Ergebnis-Archive & Profile“* unter den 5 Saisonrennen ergänzt.
  - **Verknüpfte Profile:**
    - **UTMB World Index:** `https://utmb.world/my-utmb/my-achievements` (mit cyanfarbenem UTMB-Badge und Leistungsindex-Untertitel).
    - **m:rr Race Result:** `https://my.raceresult.com/users/Gerryagain/` (mit orangefarbenem RR-Badge und Wettkampf-Archiv Gerryagain).
  - **Vorteil:** Hält den operativen Alltags-Kalender sauber und bindet die offiziellen Ergebnis-Datenbanken genau dort ein, wo die Wettkampf-Historie verortet ist.

- **Beide Ardennen-Wochenend-Optionen eingepflegt (v12.14):**
  - **Option 1 (12.–14.03.2027):** Post-Belgenbach Erholung (Fr–So).
  - **Option 2 (26.–29.03.2027):** Alternatives langes Wochenende (Fr–Mo).
  - **Kalender-Integration:** Beide Zeiträume im März 2027 (`mIdx: 2`) mit separaten Interaktions-Daten und `vacation-layer`-Streifen hinterlegt.
  - **Amazon-Shelf (Q1):** Beide Karten mit identischem Chalet-Cover (`assets/ardennen_cover.jpg`), gelbem `REISE`-Badge, Datum `12.–14.03.` bzw. `26.–29.03.` und Titel `Ardennen` chronologisch nebeneinander platziert.

- **Realdaten Freitag 27.11. & Samstag 28.11. fest im Quellcode verankert (v12.13):**
  - **Freitag, 27.11.2026 (KW 48):**
    - Einheit: **STUDIO · Leicht Rumpf & Mobility**
    - Dauer: **30–35 min** (Keine Beine)
    - Status: Absolviert (`✓ Leicht Rumpf & Mobility`)
    - Typ: `kraft` / `isStudio: true`
  - **Samstag, 28.11.2026 (KW 48):**
    - Einheit: **Leichtes Wandern** (Time on Feet vor dem Key-Longrun)
    - Distanz: **4,5 km**
    - Zeit: **1:11:00 h** (Ø Pace: **15:47 min/km**)
    - Höhenmeter: **110 Hm**
    - Status: Absolviert (`✓ Leichtes Wandern`)
    - Typ: `wandern` / `isHike: true`
  - **Globale Verankerung:**
    - Beide Einheiten fest in `seedDefaultRuns` ([index.html](file:///Users/Gerhard/Desktop/running_guide/index.html)), `defaultInitialRuns` ([app.js](file:///Users/Gerhard/Desktop/running_guide/app.js)) und [preview_jahres_dashboard.html](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html) eingetragen.
    - Synchronisiert nach `dist/` und per Git auf `origin/main` gesichert.

- **Terrain- & Höhenmeter-Allokation für Belgenbach 2027 verankert (v12.06):**
  - **Grundsatz (§ 10 GEMINI.md):**
    - **Erkrath (Hausstrecke):** Deckt alle Grundlagen-Läufe und Longruns bis einschließlich **600 Hm** ab (Düsseltal, Morper Bachtal, Neanderthal). Spart Fahrzeit und ZNS-Reisestress.
    - **Siebengebirge (Drachenlauf-Trails):** Wird gezielt für Schlüsselläufe mit **700+ Hm** angesteuert.
  - **Sportwissenschaftlicher Trade-Off:**
    - *Vorteil:* Lange, zusammenhängende Downhills (> 150 Hm am Stück) schulen die spezifische Bremskraft der Quadrizeps und Sehnensteifigkeit weit über das Belgenbach-Profil hinaus.
    - *Steuerungs-Regel:* Wegen der höheren Dichte (45–50 Hm/km vs. Belgenbach 30,6 Hm/km) und der Anreise nur als dosierte Key-Reize mit vollem 72h-Erholungsfenster einbetten.
- **KW 48 Harmonisiert & Verifiziert (v12.05):**
  - **Kilometer-Summe:** Plan-Kilometer auf exakt **36,0 km** kalibriert ($8\text{k Di} + 10\text{k Do} + 18\text{k So}$). Benchmark-Pill und ShortTitle synchronisiert.
  - **Tagesabfolge:**
    - MON 23.11: `Ruhe` (0 km geloggt)
    - DIE 24.11: `Hügel-Fahrtspiel` (7,1 km / 59:36 min / 81 Hm / 117 bpm geloggt)
    - MIT 25.11: `Ruhe` (passiv)
    - DON 26.11: `Locker GA1` (10,0 km / 1:18:00 h / 43 Hm / 116 bpm geloggt)
    - FRE 27.11: `STUDIO · Leicht Rumpf & Mobility` (Keine Beine · Max. 30–35 min)
    - SAM 28.11: `WANDERN · Leichtes Wandern` (1,5 Std. Erkrath · Time on Feet)
    - SON 29.11: `18.0 KM · Key Longrun` (Erkrath 350–400 Hm)
- **System-Regel GEMINI.md § 10 verankert (v12.04):**
  - **Spezifik-Pflicht:** Vor jeder Plan-Eintragung eines Longruns muss die Höhenmeterdichte ($D_{Hm}$) zwingend gegen den unmittelbar anstehenden Zielwettkampf gerechnet werden ($\pm 10\text{–}20\%$).
  - **Striktes Verbot:** Keine Übertragung von Höhenmeterprofilen späterer Rennen (wie Drachenlauf 48 Hm/km) auf frühere Wettkämpfe (wie 7G-HM 16,8 Hm/km).
  - **Regenerations- & Belastungsfenster:** Mind. 48–72h zwischen Tempo/Fahrtspiel und Key-Longrun; kein Beinkrafttraining 48h vor Key-Longruns.
  - **Rollierende Planung:** Vorlage der Folgewoche zur Wochenmitte (Mi/Do) mit physiologischer Begründung zur Freigabe durch den Athleten.
- **Höhenmeter-Korrektur Sonntag 29.11. (v12.03):**
  - **Physiologischer Befund & Bereinigung:**
    - Der Siebengebirgs-HM am 06.12. hat ein Streckenprofil von **21,4 km und 360 Hm** (Steigungsdichte: **16,8 Hm/km** auf breiten, rollenden Forstwegen).
    - Die Angabe von `500–600 Hm` auf 18 km (Steigungsdichte: 30–33 Hm/km) war ein Relikt der ursprünglichen Drachenlauf-Sommerplanung (wo 1.250 Hm anstanden). 7 Tage vor einem Halbmarathon mit 360 Hm wäre das ein physiologischer Overkill, der unnötige exzentrische Muskelschäden und Restermüdung erzeugt hätte.
    - **Spezifische Zielvorgabe:** 18,0 km mit **350–400 Hm** (ca. 20–22 Hm/km). Bildet den Wettkampf perfekt ab, ohne die Beine vor dem 06.12. zu zerstören.
  - **Plan-Aktualisierung:** In [index.html](file:///Users/Gerhard/Desktop/running_guide/index.html) und [preview_jahres_dashboard.html](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html) auf `Erkrath (350–400 Hm)` korrigiert.
- **Wochenplan KW 48 Re-Kalibrierung (v12.02):**
  - **Neue Struktur:**
    - Freitag (27.11.): `STUDIO · Leicht Rumpf & Mobility` (Keine Beine · Max. 30–35 min).
    - Samstag (28.11.): `WANDERN · Leichtes Wandern` (1,5 Std. Erkrath · Time on Feet).
    - Sonntag (29.11.): `18.0 KM · Key Longrun Erkrath` (+500–600 Hm mit Steilhängen).
  - **Sportwissenschaftliche Neubewertung:**
    - Durch die Verlegung des 18k-Longruns von Samstag auf Sonntag vergrößert sich der Erholungsabstand zum 10-km-Lauf von Donnerstag auf volle 72 Stunden.
    - Das 1,5-stündige leichte Wandern am Samstag wirkt als aktive Erholung (Durchblutungsförderung, Gelenk-Mobilisation ohne exzentrische Muskelkater-Gefahr), analog zur bewährten Kombination aus KW 47.
    - Das Studio am Freitag ist in dieser Konstellation völlig unkritisch, solange Beinkraftübungen weiterhin strikt vermieden werden.
- **Freitag KW 48: Leicht Rumpf & Mobility vor Key-Longrun (v12.01):**
  - **Sportwissenschaftliche Einordnung (Coach-Rolle & § 6 Trade-Off):**
    - Da am Samstag (28.11.) der **18,0 km Key-Longrun mit +500–600 Hm** ansteht, ist ein Studiobesuch am Vortag **NUR** unter strikter **No-Legs-Direktive** sinnvoll.
    - *Erlaubt:* 30–35 min leichtes Rumpf- und Mobility-Programm (Plank-Variationen, Deadbugs, Brustwirbelsäulen-/Hüftöffner, Faszien).
    - *Strikt untersagt:* Jede Form von Kniebeugen, Ausfallschritten, Waden- oder Beinpressenübungen, um neuromuskuläre Vorermüdung und Krampfanfälligkeit an den Erkrather Steilhängen auszuschließen.
  - **Plan-Anpassung:**
    - Freitag 27.11. von `Ruhe (Kein Studio vor Key)` umgestellt auf `{ d: 'FRE 27.11', val: 'STUDIO', tag: 'Leicht Rumpf & Mobility', sub: 'Keine Beine · Max. 30–35 min', isStudio: true }`.
- **Reallauf Donnerstag 26.11. & Wandertour 21.11. synchronisiert (v12.00):**
  - **Donnerstag, 26.11.2026 (KW 48):**
    - Einheit: **Locker GA1**
    - Distanz: **10,0 km**
    - Zeit / Pace: **1:18:00 h** (Ø Pace: **7:48 min/km**)
    - Höhenmeter: **43 Hm**
    - Puls: **Ø 116 bpm** (Perfekt stabil im aeroben Basisfenster < 118 bpm)
  - **Samstag, 21.11.2026 (KW 47):**
    - Einheit: **Wandertour**
    - Distanz: **10,0 km**
    - Zeit / Pace: **2:10:00 h** (Ø Pace: **13:00 min/km**, Time on Feet)
  - **Globale Verankerung:**
    - Beide Einheiten fest in `seedDefaultRuns` ([index.html](file:///Users/Gerhard/Desktop/running_guide/index.html)), `defaultInitialRuns` ([app.js](file:///Users/Gerhard/Desktop/running_guide/app.js)) und [preview_jahres_dashboard.html](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html) eingepflegt.
    - Synchronisiert nach `dist/` und auf GitHub Pages live bereitgestellt.
- **Reallauf Dienstag 24.11.2026 fest im Quellcode verankert (v11.99):**
  - **Realdaten aus lokalem Browser-Speicher extrahiert:**
    - Datum: **Dienstag, 24.11.2026 (KW 48)**
    - Distanz: **7,1 km**
    - Zeit / Pace: **59:36 min** (Ø Pace: **8:24 min/km**)
    - Höhenmeter: **81 Hm**
    - Puls: **Ø 117 bpm** (Präzise im aeroben GA1-Fundament unterhalb VT1 118 bpm)
    - Einheit: **Hügel-Fahrtspiel**
  - **Globale Verfügbarkeit für Mobile & Desktop:**
    - Fest hinterlegt in `seedDefaultRuns` ([index.html](file:///Users/Gerhard/Desktop/running_guide/index.html)), `defaultInitialRuns` ([app.js](file:///Users/Gerhard/Desktop/running_guide/app.js)) und [preview_jahres_dashboard.html](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html).
    - Dadurch ist der Lauf nun geräteunabhängig auf dem iPhone (Safari & PWA) sowie auf dem Desktop automatisch grün als absolviert (`✓ Erledigt · 7.1 km`) markiert, ohne dass manueller AirDrop-Sync erforderlich ist.
- **Kein modales Race-Briefing für parkrun 5k (v11.98):**
  - **Nutzeranforderung:** Kein modales Race-Fenster zum parkrun; die zu schlagende Bestzeit (28:40 min aus 2025) und die Racepace (5:45 ➔ 5:40 ➔ 5:35 min/km) verbleiben schlank in der Wochen- und Tageskarte.
  - **Wochenkarte KW 52 (`weeksData[52]`):**
    - Benchmark: `PB 28:40 schlagen · Pace < 5:44/km`
    - Summary: `Weihnachtswoche · Sa 26.12. (2. Weihnachtstag): Volksgarten parkrun 5k (9:00 Uhr) · Zu schlagende PB: 28:40 min (2025) · Racepace: 5:45 ➔ 5:40 ➔ 5:35 min/km.`
    - Samstag 26.12.: `main: true` entfernt (kein `Briefing ↗`-Pill-Button). Subcopy: `PB 28:40 · Pace < 5:44/km`.
  - **Klick- & Modal-Entkopplung (`renderWeek` & `openSheet`):**
    - `cardClick` und `footerHtml` rufen `openRaceDrawer` nur noch auf, wenn für den Wettkampf ein expliziter Schlüssel in `raceBriefings[rKey]` hinterlegt ist.
    - In `openSheet` öffnet der Klick auf den parkrun das normale Zen-Logging-Formular (5,0 km vorgefüllt) zum Eintragen der Ist-Werte nach dem Lauf – ohne Martinslauf-Ausschreibung oder modale Briefing-Links.
- **parkrun PB-Jagd in KW 52 integriert (v11.97):**
  - **Realdaten-Abgleich & Zielkorridor (§ 1 & § 8):** Bisherige Bestzeit aus 2025 beträgt **28:40 min** (Pace: **5:44 min/km**). Ziel für den Volksgarten parkrun am Samstag, 26.12.2026 (2. Weihnachtstag, 9:00 Uhr): **SUB 28:40 min** (< 5:44 min/km).
  - **Wochenkarte KW 52 (`weeksData[52]`):**
    - Benchmark-Badge: `SUB 28:40 · < 5:44 min/km` in markantem Race-Orange (`benchmarkType: 'race'`).
    - Mittwoch, 23.12.: 4,0 km GA1-Aktivierung mit 3 lockeren Steigerungen.
    - Samstag, 26.12.: Highlight-Rennmarkierung (`isRace: true, main: true`, Tag: `parkrun PB`, Sub: `SUB 28:40 (< 5:44/km)`).
    - Renntaktik / Pacing-Korridor: 5:45 min/km (km 1–1,5 zur Vermeidung von Früh-Azidose) ➔ 5:40 min/km (km 2–3,5) ➔ 5:35 min/km (km 4–5).
- **Einwort-Headlines für alle Reise-Karten im Amazon-Shelf (v11.96):**
  - **Typografie (`.shelf-card-title`):** Auf `clamp(1.85rem, 2.5vw, 2.45rem)` und `font-weight: 900` angehoben (Display-Schrift im Schweizer Akzidenz-Stil mit Schlagschatten).
  - **Konsequenter Aufbau (Datum + Einwort-HL):**
    - `31.12.–04.01.` · **`Holland`**
    - `12.–14.03.` · **`Ardennen`**
    - `10.–11.04.` · **`Sing!`**
    - `10.–12.05.` · **`re:publica`**
    - `05.–24.06.` · **`Tirol`**
    - `25.–27.06.` · **`Kaub`**
  - Schafft perfekte visuelle Balance und posterartige Klarheit gegenüber den monumentalen Race-Hero-Ziffern (`+1.250M`, `10K`).
- **Geschwistertreff Kaub am Rhein (25.–27. Juni 2027, v11.95):**
  - **Amazon-Shelf (Q2):** Neue Reisekarte mit gelbem `REISE`-Badge, Datum `25.–27.06.`, Titel `Geschwistertreff Kaub` und dem vom Nutzer hochgeladenen Rheintal-Foto (`assets/kaub_cover.jpg`).
  - **Kalender-Integration (Juni 2027):** Der Tirol-Urlaub wurde auf `05.–24.06.` kalibriert; ab dem 25.06. schließt nahtlos der `Geschwistertreff Kaub (25.–27.06.)` an. Klick auf Tage 25–27 blendet `25.–27. Juni 2027: Geschwistertreff Kaub am Rhein` im Status-Dock ein.
- **Wochenende an der Maas (12.–14. März 2027, v11.94):**
  - **Kalender-Integration (Q1):** Im Monat März 2027 (`mIdx: 2`) als Trip hinterlegt (`12.–14.03.`). Bei aktiviertem Reise-Layer wird der gestreifte Erholungsbalken (`vacation-layer`) über der akuten Belgenbach-Regenerationsphase angezeigt. Tapping blendet `12.–14. März 2027: Wochenende in den Ardennen (Post-Belgenbach Erholung)` im Status-Dock ein.
  - **Amazon-Shelf (Q1):** Neue Reisekarte mit gelbem `REISE`-Badge, Datum `12.–14.03.`, Titel `Ardennen` und dem Chalet-Cover (`assets/ardennen_cover.jpg` via ardennes-etape Houffalize).
- **Kalenderwochen-Korrektur Dezember 2026 (v11.93):**
  - **KW 50 bereinigt:** Korrekte Realdaten `07. – 13. Dezember 2026` (MON 07.12 bis SON 13.12). Der Sprung auf den 26.12. wurde vollständig entfernt.
  - **KW 51 hinzugefügt:** `14. – 20. Dezember 2026` (Saisonpause & Winterruhe).
  - **KW 52 kalendrisch exakt platziert:** `21. – 27. Dezember 2026`. Der `parkrun 5k` (Volksgarten Düsseldorf · 9:00 Uhr) liegt nun auf dem korrekten Wochentag `SAM 26.12.2026` (2. Weihnachtstag).
  - **Pills im Wochenwähler:** Nahtlose Segmentierung `KW 45, 46, 47, 48, 49 (7G-HM), 50, 51, 52 (parkrun)`.
  - Der Saisonkalender 2027 bleibt davon vollständig unberührt (kein 2026er Kalender).
- **parkrun 5k in Trainingswoche KW 50 integriert (v11.92):**
  - In der operativen Trainingswoche KW 50 (Saisonpause & Jahresausklang) wurde für Samstag der `parkrun 5k` (26.12.2026, Volksgarten Düsseldorf, 9:00 Uhr) als 5,0 km Highlight-Einheit eingetragen.
  - Der Pill-Button im Wochenwähler zeigt nun `KW 50 · parkrun`.
  - Es wurde strikt **kein neuer Kalender für 2026** geöffnet; der 3-Monats-Kalender bleibt unverändert auf die Saison 2027 fokussiert.
- **Authentisches re:publica Bühnenfoto als Cover (v11.91):**
  - Das vom Nutzer hochgeladene Originalfoto der re:publica-Bühne (mit kreisrunden Lichttürmen und re:publica26-Säule) wurde als offizielles Cover `assets/republica_cover.jpg` (und in `dist/`) übernommen.
  - Karten-Ausrichtung `bgPosition: 'center 40%'` mit dezent abgestimmtem Dunkelblau-Gradient-Fallback `linear-gradient(135deg, #182030, #0a0e17)`.
- **Reise-Karte für re:publica Berlin im Shelf (v11.90):**
  - Die fehlende Karte für die re:publica Berlin (`10.–12.05.`) wurde in `seasonCardsData[1]` (Q2) chronologisch zwischen RET22 (`17.04.`) und Bergurlaub Tirol (`05.–25.06.`) ergänzt.
  - Mit gelbem `REISE`-Badge (`badge-yellow`), Datumszeile `10.–12.05.`, Titel `re:publica Berlin` und atmosphärischem Cover (`assets/republica_cover.jpg`).
- **Vollständiges Feiertags-System mit gelben 5px Micro-Dots (v11.89):**
  - **Dot-Styling:** Dot-Größe auf 5px angehoben und in den authentischen Apple-Gelbton (`var(--apple-yellow, #FFD60A)`) umgestellt, mit sanfter gelber Aura (`box-shadow: 0 0 3px rgba(255, 214, 10, 0.55)`).
  - **Alle NRW-Feiertage 2027 integriert:**
    - `01.01.`: Neujahr (Fr)
    - `26.03.`: Karfreitag (Fr)
    - `29.03.`: Ostermontag (Mo)
    - `01.05.`: Tag der Arbeit (Sa)
    - `06.05.`: Christi Himmelfahrt (Do) · *Brückentag Fr 07.05.*
    - `17.05.`: Pfingstmontag (Mo)
    - `27.05.`: Fronleichnam (Do) · *Brückentag Fr 28.05.*
    - `03.10.`: Tag der Deutschen Einheit (So)
    - `01.11.`: Allerheiligen (Mo)
    - `25.12.`: 1. Weihnachtstag (Sa)
    - `26.12.`: 2. Weihnachtstag (So)
  - **Interaktion:** Klick auf einen Feiertag blendet im Status-Dock (`quarterKeyEvent`) die Feiertagsbezeichnung inklusive Brückentag-Hinweisen und eventuell aktiven Reisedaten ein.
- **Modal-Bereinigung season_all (v11.88):**
  - Der überflüssige Sektionstitel `Wettkampf-Kalender 2027 (Tippen für Detail-Briefing)` wurde im Modal vollständig entfernt.
  - Das Modal zeigt nun oben ausschließlich den monumentalen Header `SAISON 2027`, unmittelbar gefolgt von der interaktiven Liste der Saison-Wettkämpfe ohne Textballast.
  - `openRaceDrawer` prüft nun `if (sec.title)`, sodass Abschnitte ohne Titel kein leeres Überschriftenelement im DOM erzeugen.
- **Feiertags-Indikator Variante A (Apple HIG Micro-Dot, v11.87):**
  - Implementierung eines subtilen 3,5px Micro-Dots (`.cal-cell.has-holiday::before`) zentriert über der Kalenderziffer.
  - Vorerst strikt reduziert aktiv für **29.03.2027 (Ostermontag)** im Monat März (Q1).
  - Beim Klick auf den 29. März wird der Tag selektiert und das Status-Dock (`quarterKeyEvent`) blendet nüchtern ein:
    `Mo 29.03.2027 · Ostermontag (Gesetzlicher Feiertag)`.
  - Desktop-Hover zeigt zusätzlich den Tooltip `title="Ostermontag (Gesetzlicher Feiertag)"`.
  - Modulare Lookup-Tabelle `HOLIDAYS_2027` für künftige Erweiterungen vorbereitet.
- **Martinslauf Shelf-Karte: Höhenmeter entfernt (v11.86):**
  - Zeile 3 zeigt nun ausschließlich den Titel `Martinslauf` ohne Höhenmeterangabe.
  - Zeile 1: `07.11.` · Zeile 2: `10K` · Zeile 3: `Martinslauf`.
- **Wettkampf-Übersicht Modal-Header bereinigt (v11.85):**
  - In der Gesamtübersicht der Saison-Wettkämpfe (`season_all` Drawer) wurden Subtitel und Target-Pill entfernt.
  - Der Kopfbereich zeigt nun ausschließlich den puristischen, klaren Titel: **`SAISON 2027`**.
  - Die Drawer-Logik (`openRaceDrawer`) blendet Untertitel und Target-Pill bei leeren Werten automatisch via `display: none` aus, sodass kein Leerraum verbleibt.
- **Martinslauf Shelf-Karte angepasst (v11.84):**
  - Für den flachen Seelauf Martinslauf (nur 30 Hm) wurde die Hero-Metrik spezifisch auf **`10K`** umgestellt (statt unpassender `+30M`).
  - Zeile 1: `07.11.` · Zeile 2: `10K` · Zeile 3: `Martinslauf · 30 Hm`.
- **Favorit A im Amazon-Shelf umgesetzt (v11.83):**
  - **Monumentale Höhenmeter als Hero-Typo (`.shelf-card-hero-num`):** Ziffern im Schweizer Akzidenz-Stil in `2.85rem` fetter Apple Cyan (`+1.250M`, `+941M`, `+851M`, `+850M`, `+600M`, `+30M`).
  - **Puristische Typo-Hierarchie ohne Badge:** 
    - Zeile 1: Datum (`24.10.`)
    - Zeile 2: Höhenmeter (`+1.250M`)
    - Zeile 3: Laufname & Distanz (`Drachenlauf · 26k`, `Belgenbach · 30,7k`, etc.)
    - Anmelde-Badges auf den Wettkampfkarten komplett weggelassen für ein ungestörtes kinoreifes Postergefühl.
  - **Dunkel-Fading um 10 % reduziert:** Schwarzverlauf `.shelf-card-gradient` von maximal `0.82` auf `0.72` abgeschwächt (`rgba(0,0,0,0.12) 35% -> rgba(0,0,0,0.72) 80%`), sodass Fotos heller, natürlicher und lebendiger bleiben.
- **Datumsformatierung in Amazon-Shelf-Karten gestrafft (v11.82):**
  - Alle Wettkampfkarten zeigen nun einheitlich und kompakt das Datum ohne redundante Jahreszahl (`07.03.`, `17.04.`, `12.06.`, `11.09.`, `24.10.`, `07.11.`), harmonisiert mit den bereits jahreslosen Reise- und Urlaubskarten (`31.12.–04.01.`, `10.–11.04.`, `05.–25.06.`).
- **Drachenlauf Anmelde-Pill im Amazon-Shelf ergänzt (v11.81):**
  - **Drachenlauf Königswinter (Q4):** Neue Eck-Pille mit `14.6. ANMELDUNG` (`badge-cyan`) oben rechts hinterlegt (Anmeldestart am 14. Juni).
- **Anmelde-Pills im Amazon-Shelf aktualisiert (v11.80):**
  - **Ultra Trail Müllerthal (Q3):** Badge von `OPTION` auf `1.2. ANMELDUNG` geändert (Registrierungsstart am 01. Februar).
  - **Belgenbachtrail (Q1):** Neue obere rechte Eck-Pille mit `7.12. ANMELDUNG` (`badge-cyan`) integriert (Anmeldefenster nach 7G-HM am 07. Dezember).
- **Above-the-Fold Optimierung: Variante 2 "Nav-Pager Integration" umgesetzt (v11.79):**
  - **Nav-Pager in Master-Header integriert (`.season-nav-pager`):** Die freistehende Pager-Leiste (`‹ Jan – März 2027 ›`) wurde aus `#tab-season` entfernt und direkt in den `<header>` fusioniert. Erscheint nahtlos zentriert, sobald der Tab „Saison 2027“ aktiv ist (`body.season-active .season-nav-pager { display: inline-flex; }`).
  - **Freistehende `.season-header`-Zeile eliminiert:** Spart volle **60 px** vertikale Leerhöhe im Saisonkalender ein.
  - **Wochenzeilen-Kompaktierung (`.week-row`):** Zeilenhöhe von `56px` auf `44px` reduziert (-60 px über 5 Kalenderwochen).
  - **Monatskarten-Feinschliff (`.month-block`, `.month-header`, `.cal-cell`):**
    - Padding von `1.5rem 1.5rem 1.25rem` auf `0.95rem 0.95rem 0.85rem` gestrafft.
    - Border-Radius auf Apple-konforme `18px` angepasst.
    - Tagesziffern `.cal-cell` von `1.25rem` auf `1.08rem` skaliert für harmonische Proportionen.
    - Header-Titel `.month-title` von `1.35rem` auf `1.15rem` justiert.
  - **Meta-Strip & Shelf-Abstände gestrafft (`.quarter-meta-strip`, `.season-shelf-section`):**
    - Meta-Strip von `min-height: 48px; padding: 0.65rem 110px;` auf `min-height: 40px; padding: 0.45rem 90px; margin-top: 0.85rem; border-radius: 12px;` gestrafft.
    - Shelf-Sektion `margin-top` von `1.25rem` auf `0.85rem` reduziert.
  - **Gesamtersparnis:** **ca. 160 px vertikale Höhe**. Die Amazon-Shelf-Karten („Hauptläufe & Reisen“) sind nun auf Standard-Desktop- und Notebook-Bildschirmen (820 px Fold) sofort zu ca. 60–65 % Above-the-Fold sichtbar, ohne dass der Nutzer scrollen muss.
- **Aufhellung der Shelf-Coverbilder (v11.78):**
  - Bild-Transparenz `.shelf-card-bg` von `opacity: 0.65` auf `0.75` angehoben (+10 % Helligkeit/Lichtdurchlässigkeit; Hover von `0.80` auf `0.88`).
  - Vertikaler Abdunklungs-Verlauf `.shelf-card-gradient` optimiert: Statt harter vorzeitiger Abdunklung ab Bildmitte (`rgba(0,0,0,0.1) 0% -> 0.88 bei 80%`) greift nun ein weicherer Verlauf (`rgba(0,0,0,0) 0% -> 0.18 bei 45% -> 0.82 bei 85%`).
  - Gesichter, Landschaften und Details im oberen/mittleren Bilddrittel bleiben dadurch natürlich hell und kontrastreich, während der untere Metriken-Bereich für 100 % Lesbarkeit tief dunkel bleibt.
- **Bildausschnitt Bergurlaub Tirol justiert (v11.77):**
  - Für die Kachel `Bergurlaub Tirol` (Camping FiNK, 05.–25.06.) in `Apr – Juni 2027` wurde der vertikale Bildfokus via `bgPosition: 'center 35%'` um 15 % gegenüber dem Default (20 %) nach oben geschoben, sodass Zeltwiese und Campinggelände unterhalb des Bergpanoramas optimal im Bild stehen.
- **Bildausschnitt-Justierung Drachenlauf & Martinslauf (v11.76):**
  - Für `Drachenlauf Königswinter` wurde `bgPosition: 'center 85%'` konfiguriert, sodass die Läufergruppe auf dem Weg sauber im sichtbaren oberen Bereich der Kachel positioniert ist statt vom dunklen unteren Textgradienten verdeckt zu werden.
  - Für `Martinslauf U-See` wurde `bgPosition: 'center 75%'` hinterlegt, wodurch die Gesichter beider Läufer aus dem unteren Rand nach oben in das Hauptblickfeld der Kachel wandern und nicht mehr abgeschnitten werden.
  - Dynamischer `bgPosition`-Support in der Rendering-Schleife für den Amazon-Shelf implementiert.
- **Martinslauf Unterbacher See Cover eingebunden (v11.75):**
  - Das hochgeladene Original-Foto vom Martinslauf am Unterbacher See wurde als `assets/martinslauf_cover.jpg` hinterlegt.
  - In `Okt – Dez 2027` besitzt die Karte `Martinslauf U-See` (07.11.2027 · Option · 10,0 km · 30 Hm) nun ihr authentisches Foto als Cover-Hintergrundbild mit Gradienten-Overlay.
- **Bergurlaub Tirol Cover eingebunden (v11.74):**
  - Das Originalfoto von Camping FiNK Tirol (`3P9A6125.jpg`) wurde heruntergeladen, auf 1600 px web-optimiert (383 KB) und als `assets/tirol_cover.jpg` hinterlegt.
  - In `Apr – Juni 2027` besitzt die Reise-Kachel `Bergurlaub Tirol` (05.–25.06.) nun ihr authentisches Foto als Cover-Hintergrundbild mit Gradienten-Overlay.
- **Ultra Trail Müllerthal Cover eingebunden (v11.73):**
  - Das hochgeladene Originalfoto der Müllerthal-Felsformationen im Nebelwald wurde als `assets/muellerthal_cover.jpg` hinterlegt.
  - In `Jul – Sep 2027` besitzt die Karte `Ultra Trail Müllerthal` (11.09.2027 · Option · 21,0 km · 600 Hm) nun ihr authentisches Foto als Cover-Hintergrundbild mit Gradienten-Overlay.
- **Barbershop Apeldoorn Cover eingebunden (v11.72):**
  - Das hochgeladene Originalfoto (`IMG_5269.heic`) für die Holland-Reise nach Apeldoorn (Sing Festival, 10.–11.04.2027) wurde via nativer Hardware-Dekodierung in ein 1600x1200 JPEG konvertiert (`assets/barbershop_cover.jpg`).
  - In `Apr – Juni 2027` besitzt die Reise-Kachel `Barbershop Apeldoorn` nun ihr authentisches Foto als Cover-Hintergrundbild mit Gradienten-Overlay.
- **Drachenlauf-Cover eingebunden (v11.71):**
  - Das hochgeladene Gruppenfoto der Siebengebirge-Community / Probedrachen wurde als `assets/drachenlauf_cover.jpg` hinterlegt.
  - In `Okt – Dez 2027` ziert das Bild nun fest die Karte `Drachenlauf Königswinter` (24.10.2027 · 26,0 km · 1.250 Hm).
- **Vollständiges Apple HIG & Accessibility Audit:**
  - **Touch-Targets (§ 5):** `season-shelf-all-btn` auf vollwertige 44 × 44 px Mindesthöhe nach Apple HIG Spezifikation angehoben inklusive `:focus-visible` Tastatur-Fokusring.
  - **Accessibility (A11y):** Alle Klick-Karten mit `role="button"`, `tabindex="0"`, `aria-label` und Tastatur-Support (`Enter`/`Space`) ausgestattet.
  - **Kein Büro-Sprech:** Alle Q-Bezeichnungen (Q1–Q4) vollständig eliminiert.
  - **GEMINI.md Compliance:** Strikte Trennung von Realdaten (§ 1), Pulskalibrierung 105–118 bpm (§ 2), Schätzungsverbot (§ 8) und Verpflegungs-SSOT (§ 9: nur Malto, Marzipan & Feigen, 0x Gels) verifiziert.

---

## 📌 2. Vorherige Meilensteine

- **Büro-Sprech Bereinigung: Sämtliche Q-Zahlen Q1–Q4 aus Benutzeroberfläche verbannt (v11.69):**
  - Sämtliche Unternehmens-/Büro-Bezeichnungen („Q1 bis Q4“, „Q1“, „Q2“, etc.) wurden aus den Badges, Headern und Kacheln des `season_all`-Drawers entfernt.
  - Anstelle künstlicher Quartalskürzel treten natürliche Datums- und Saisonbezeichnungen („5 WETTKÄMPFE · SAISON 2027“, „07. März 2027“, „24. Oktober 2027 · Saisonfinale“).

---

## 📌 2. Vorherige Meilensteine

- **Rücknahme der Custom Domain `trail.gerhardschmal.de` (v11.62):**
  - Die `CNAME`-Datei wurde aus dem Repository-Root sowie dem `dist/`-Verzeichnis restlos gelöscht.
  - Die Anwendung wird damit wieder ohne externe Weiterleitung direkt unter der Standard-GitHub-Pages-Adresse bereitgestellt:
    `https://gerryagainagain.github.io/trailrunning/`

---

## 📌 2. Vorherige Meilensteine

- **Reise Halle an der Saale (04.–08.02.2027) entfernt (v11.61):**
  - Der Reise-Eintrag `{ id: 'halle', label: 'Kulturhauptstadt Halle (04.–08.02.)', startDay: 4, endDay: 8 }` wurde aus `quartersData[0].months[1]` (Februar) in `index.html` und `preview_jahres_dashboard.html` restlos entfernt (`trips: []`).
  - Der Februar 2027 wird nun im Kalender und in den Tagesdetails als reine Vorbereitungsphase ohne Reise-Overlay dargestellt.

- **Vorbereitung Custom Subdomain `trail.gerhardschmal.de` (v11.60):**
  - **CNAME-Konfiguration:**
    - `CNAME`-Datei im Projekt-Root sowie im `dist/`-Verzeichnis angelegt mit dem Inhalt `trail.gerhardschmal.de`.
    - Assets und Skripte in `index.html` verwenden relative Pfade und funktionieren sowohl im GitHub-Pages-Unterverzeichnis (`/trailrunning/`) als auch nahtlos auf der Root-Ebene der Custom Subdomain (`/`).
  - **DNS-Anbindung beim Hoster:**
    - Subdomain: `trail`
    - Record-Typ: `CNAME`
    - Ziel: `gerryagainagain.github.io.`
  - **GitHub Pages:**
    - Custom Domain hinterlegt; automatisches Let's Encrypt SSL-Zertifikat wird nach DNS-Propagierung via GitHub Pages bereitgestellt („Enforce HTTPS“).

---

## 📌 2. Vorherige Meilensteine

- **Bereinigung der Vorbelegung im Log-Modal (GEMINI.md § 8 Daten-Separation · v11.59):**
  - **Problem & Ursache:**
    - Nach der v11.57-Anpassung wurden `ZEIT` und `BPM` mit errechneten Heuristik-Werten (z. B. `2:24` bei 18 km via pauschalen 8:00 min/km sowie `114 bpm`) vorab in die Input-Felder geschrieben.
    - Das täuschte vor dem Lauf Realdaten vor, verfälschte die reale Trail-Pace (da profilierte 500–600 Hm Longruns bei 9:30–10:00 min/km liegen) und widersprach dem Schätzungsverbot in `GEMINI.md` § 8.
  - **Lösung & saubere Trennung:**
    - **KM und HM:** Bleiben als Vorgabe aus dem Plan vorausgefüllt (z. B. 18,0 km / 600 Hm), da sie das Trainingsziel definieren.
    - **ZEIT und BPM:** Bleiben bei ungelaufenen Einheiten standardmäßig **leer** (`value=""`, nur dezente Platzhalter `00:00` bzw. `0`).
    - Erst nach dem Lauf trägt der Athlet seine echten Nettozeiten und Durchschnittspulswerte ein.
    - Bereits geloggte Einheiten zeigen weiterhin ihre echten Realdaten.

---

## 📌 2. Vorherige Meilensteine

- **Wandertour-Metriken & Erfassung (SAM 21.11.2026 · v11.58):**
  - **Erfassung der Samstags-Wanderung:**
    - Die Wandertour vom Samstag (21.11.) ist mit **10,0 km** (`type: 'wandern'`, `isErsatz: true`) fest im Realspeicher verbucht.
    - Sportwissenschaftliche Einordnung: Aerobe Basiskonservierung und Time-on-Feet ohne exzentrische Bremsbelastung.
  - **Modal-Freigabe für Wandertage (`isHike`):**
    - `openSheet` öffnet für `day.isHike` ab sofort ebenfalls das vollwertige 2x2-Modal (KM, HM, ZEIT, BPM) statt der starren 0-Werte-Box.
    - Athleten können Wandertouren jederzeit mit genauer Distanz, Höhenmetern und Dauer erfassen und nachkorrigieren.

- **Mobile Log Modal Root-Cause Fix & Smart Input (v11.57):**
  - **Problem 1 (Browser-Validierungsfehler „Nächstliegende gültige Werte sind 375 und 380“):**
    - Ursache: Das Höhenmeter-Feld war mit `type="number" step="5"` definiert. Bei Eingabe krummer Realdaten wie `376 Hm` verweigerte der mobile Browser das Absenden des Formulars und blendete ein störendes Standard-Tooltip ein.
    - Lösung: `step="5"` restlos entfernt; Umstellung auf `type="text" inputmode="numeric"` und Ergänzung von `novalidate` am `<form>`. Jeder ganzzahlige Höhenmeter-Wert ist nun ohne Browser-Blockade speicherbar.
  - **Problem 2 (Mühsame Zeit-Eingabe ohne Doppelpunkt auf mobiler Zifferntastatur):**
    - Ursache: Die mobile Zehnertastatur bietet primär Ziffern und ein Komma/Punkt, aber keinen Doppelpunkt. Zudem interpretierte der alte Parser zweistellige Eingaben wie `2:12` starr als Minuten:Sekunden (2 min 12 s statt 2 h 12 min).
    - Lösung:
      - **Intelligente Stunden/Minuten-Erkennung:** Da kein Ausdauerlauf unter 6 Minuten dauert, werden Werte wie `2:12`, `2,12` oder `212` automatisch als **2 Stunden 12 Minuten** (`02:12:00`, 132 min) interpretiert.
      - **Flexibles Format:** Komma `,`, Punkt `.` oder reine Zifferneingabe ohne Trennzeichen (`212`) werden sofort akzeptiert und automatisch zu sauberem Zeitformat normalisiert.
  - **Problem 3 (Leere Eingabefelder / Mangelndes Pre-Loading):**
    - Lösung: Alle 4 Felder (KM, HM, ZEIT, BPM) werden beim Öffnen des Modals mit realistischen Plan- und Erfahrungswerten vorbelegt.
    - **One-Tap-Overwrite:** Über `this.select()` und automatisches Selection-Range-Handling auf iOS wird bei Antippen sofort der gesamte Wert markiert, sodass er mit einem einzigen Tastendruck überschrieben werden kann.
  - **Sonntags-Longrun geloggt (SON 22.11.2026):**
    - Einheit `Longrun Erkrath` (13,3 km · 376 Hm · 2:12:00 h · Ø 119 bpm · Pace 9:55 min/km) fest im Realspeicher (`seedDefaultRuns`, `defaultInitialRuns`) verankert.

- **Reisen-Toggle im Meta-Dock per Default aktiv (`isTravelLayerActive = true` · v11.56):**
  - **Problem-Analyse:**
    - Ursprünglich war die Variable `isTravelLayerActive` im Script auf `false` initialisiert (`let isTravelLayerActive = false;`) und das HTML-Element `#travelMasterBtn` trug `aria-pressed="false"` ohne die Klasse `.active`.
    - Dadurch wurden bei jedem Neuladen der Anwendung die Urlaubs- und Reisezeiträume (z. B. Zoutelande im Januar, Bergurlaub / TS16 im Juni) ausgeblendet und der Button blieb inaktiv grau, bis der Nutzer ihn manuell anklickte.
  - **Lösung & Konsistenz:**
    - `isTravelLayerActive` fest auf `true` initialisiert: `let isTravelLayerActive = true; // Standard: AKTIV`.
    - HTML-Element `#travelMasterBtn` standardmäßig mit `.active` und `aria-pressed="true"` gerendert.
    - Die gelbe Schraffur und der aktive Reise-Layer im Quartalskalender sind damit ab sofort beim Start und bei Quartalswechseln immer direkt sichtbar. Nutzer können die Ebene bei Bedarf weiterhin jederzeit per Klick temporär ausblenden.
    - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **KW 47 Wochenplan-Update (Wandern Sa 21.11. & Longrun So 22.11. · v11.55):**
  - **Planungs-Anpassungen auf Athleten-Vorgabe:**
    - **FRE 20.11:** Studio absolviert (`✓ Rumpf & Mobility`, keine Beinkraft). Realspeicher und UI auf erledigt gesetzt.
    - **SAM 21.11:** Umgestellt auf `WANDERN` (`Wandertour · Aerobe Basis · Vorbelastung`, `isHike: true`).
    - **SON 22.11:** `16.0 KM · Longrun Erkrath` (350–400 Hm · 105–118 bpm GA1 Sprechgrenze VT1, `isLongrun: true`).
  - **Physiologische Bewertung & Trade-Off (GEMINI.md § 6):**
    - *Vorteil / Aerobe Basis:* Die Wandertour am Samstag sorgt für eine sanfte aerobe Grundaktivierung und längere Zeit auf den Beinen (Time on Feet), ohne das Herzkreislauf-System hochzujagen.
    - *Trade-Off / Vorermüdung:* Durch das mehrstündige Gehen am Vortag entsteht eine spürbare Vorbelastung der Fußgewölbe-, Waden- und Stützmuskulatur. Für den 16k Longrun am Sonntag bedeutet das: Posturale Ermüdung setzt früher ein als nach einem Ruhetag.
    - *Empfehlung für Sonntag:* Bergabpassagen am Sonntag bewusst technisch sauber und trittsicher laufen, Tempo deckeln und keine abrupten exzentrischen Bremskräfte erzwingen.
  - **Code- & UI-Verbesserungen:**
    - Studio-Einheiten (`isStudio`) werden in Desktop-Karten und mobiler Wochenliste bei Abschluss sauber mit `✓` und grünem Styling gerendert (ohne fälschliches `0.0 KM`).
    - Realdaten für 17.11 (5,6 km / 80 Hm) und 20.11 (Studio) fest im Seed-Speicher (`seedDefaultRuns`, `defaultInitialRuns`) hinterlegt.

- **Belgenbachtrail Anmeldestand-Update (Stand 19.11.2026 · v11.54):**
  - **Realdaten der Anmeldephase:**
    - `30,7 km Strong-Trail de Luxe` (09:30 Uhr): **125 von max. 300 Plätzen gebucht (41,7 % Belegung)**.
      - Zuwachs von lediglich +2 Anmeldungen in 4 Tagen (von 123 auf 125). Sehr stabile, flache Nachfragekurve auf der langen Distanz.
      - Noch 175 Plätze verfügbar. Keinerlei akuter Handlungs- oder Buchungsdruck.
    - `18,7 km Strong-Trail plus` (10:00 Uhr): **184 von max. 300 Plätzen gebucht (61,3 % Belegung)**.
      - Zuwachs von +11 Anmeldungen in 4 Tagen (von 173 auf 184). Zügigerer Abverkauf auf der kürzeren Einsteiger-/Volksdistanz.
  - **Strategische Einordnung & Trigger:**
    - Die 30,7 km Distanz bleibt bis nach dem Siebengebirgs-HM (06.12.) entspannt beobachtbar.
    - Empfohlener Buchungs-Trigger: Sobald ~200 Plätze bei den 30k erreicht sind (oder direkt nach erfolgreicher 7G-HM Auswertung).
  - **App-Synchronisation:**
    - Header-Kalenderdock für 07. März aktualisiert: `07. März 2027 · Belgenbachtrail (30,7 km · 941 Hm · 125/300 gebucht)`.
    - `raceBriefings.belgenbach` Metadaten & Textblock `Anmeldedynamik & Kontingent` auf Stand 19.11. synchronisiert.

- **Trainingsplan-Anpassung KW 47 (Impf-Pause am DON 19.11.2026 · v11.53):**
  - **Sportwissenschaftliche & physiologische Begründung:**
    - Nach erfolgter Impfung (18.11.) steht das Immunsystem unter hoher akuter Synthese- und Aktivierungsbelastung.
    - Der geplante 10.0 km GA1-Lauf am Donnerstag (19.11.) wurde gestrichen und in einen Ruhetag (`Ruhe · Impf-Pause · Schonung`) umgewandelt.
  - **Planungs- & Wochenumfangs-Update in `weeksData[47]`:**
    - **DON 19.11:** `{ d: 'DON 19.11', val: '—', tag: 'Ruhe', sub: 'Impf-Pause · Schonung' }`
    - **Wochen-Benchmark:** Reduziert von 34,0 km auf 24,0 km (`shortTitle: 'HM-Aufbau 24 km'`).
    - **Ruhepuls-Kontrolle (19.11. morgens):** Liegend im Bett gemessener RHR stabil bei ~40 bpm (Normalwert / Baseline). Bestätigt optimale Verträglichkeit ohne systemische Entzündungsreaktion.
    - **Schwerpunkt:** Komplette Schonung an Do + Fr (Studio nur Rumpf/Mobility, null Beinkraft), um voll regeneriert in den Schlüssel-Longrun am Samstag (21.11., 16 km / 350–400 Hm Erkrath) zu starten.

- **Apple HIG Subcopy 2-Line Key-Value Stack (Auslassungspunkte `...` restlos beseitigt · v11.52):**
  - **Problem-Analyse:**
    - Die Subcopy der Tageskarten (`.hero-sub-micro`) war mit `white-space: nowrap; overflow: hidden; text-overflow: ellipsis;` belegt.
    - Sobald mehr als zwei Metadaten vorlagen (z. B. geloggte Einheiten mit Puls + Dauer + Hm: `Ø 118 bpm · 45:48 min · 80 Hm`), wurde der Text auf den Karten horizontal abgeschnitten (`45:48 mi...` oder `41:00 min...`), während über 50 % der vertikalen Kartenhöhe (215px) komplett leer blieb.
    - Bei Plan-Läufen (z. B. `350–400 Hm · 105–118 bpm`) schnitt zudem ein fehlerhafter Regex `118 bpm` weg, sodass ein verstümmeltes `350–400 Hm · 105–` stehen blieb.
  - **Apple HIG Best Practice & Lösung:**
    - Apple verlangt im HIG, Text niemals mit Ellipsen (`...`) abzuschneiden, wenn im Container ausreichend vertikaler Freiraum vorhanden ist.
    - **Architektur des 2-Zeilen-Stacks:**
      - **Geloggte Realläufe:**
        - Zeile 1: Dauer & Höhenmeter (`45:48 min · 80 Hm` bzw. `41:00 min · 15 Hm`)
        - Zeile 2: Puls & Physiologie (`Ø 118 bpm`)
      - **Plan-Vorgaben:**
        - Zeile 1: Gelände / Streckendetail (`350–400 Hm` bzw. `Flach am Rhein` bzw. `+80 Hm`)
        - Zeile 2: Zielzone / Herzfrequenz (`105–118 bpm` bzw. `GA1`)
      - **Ruhetage / Studio:** Kompakte, unbeschnittene Einzeiler (`Regeneration`, `Passiv`, `Keine Beinkraft`).
    - **Höhen-Integrität:** `.hero-sub-micro` nutzt `min-height: 2.7em` und Flexbox-Spaltenausrichtung. Dadurch stehen alle Fußzeilen, Badges und Header über alle 7 Wochentage hinweg exakt auf derselben horizontalen Fluchtlinie.

- **Apple HIG Equal-Width Grid Fix (Strikte 1/7-Gleichverteilung · v11.51):**
  - **Problem-Analyse:**
    - Die Tageskarten im Hauptkalender wurden mit `grid-template-columns: repeat(7, 1fr)` gerendert. Im CSS-Grid-Standard expandiert `1fr` implizit zu `minmax(auto, 1fr)`.
    - Tage mit längeren Textinhalten (z. B. `DIE` mit `Ø 118 bpm · 45:48 min · 80 Hm` oder `SON` mit Longrun-Details) forderten eine größere `auto`-Mindestbreite an, während Ruhetage (`MON`, `MIT`, `SAM` mit kurzem `CHILL`) gestaucht wurden.
    - Zudem waren Ruhetage mit `background: rgba(255,255,255,0.015)` und `border: rgba(255,255,255,0.04)` visuell fast unsichtbar und wirkten optisch wie „Löcher“ im Raster.
  - **Apple HIG Konformität & Lösung:**
    - Laut Apple HIG verlangt ein linearer Wochenkalender eine strikte **Equal-Width-Homogenität**: Jeder der 7 Wochentage hat denselben kalendarischen Wert und muss exakt 1/7 der Rasterbühne einnehmen.
    - **CSS-Architektur:** `.days-grid` nutzt nun `grid-template-columns: repeat(7, minmax(0, 1fr))` in Kombination mit `min-width: 0; width: 100%;` auf `.apple-day-card`. Dadurch wird die intrinsische Content-Breite entkoppelt und jeder Tag mathematisch pixelgenau auf die exakt gleiche Breite fixiert.
    - **Visuelle Kontur für Ruhetage:** `.card-rest` erhält eine saubere, dezent gedämpfte Apple-Dark-Surface (`background: rgba(20, 22, 34, 0.40)` und `border: 1px solid rgba(255, 255, 255, 0.06)`). Ruhetage bleiben klar als passive Tage erkennbar, halten aber die architektonische Rhythmik der 7-Tage-Bühne stabil aufrecht.

---

## 📌 2. Vorherige Meilensteine

- **Wochenplan-Anpassung KW 47 (Longrun zurück auf Samstag 21.11. · v11.50):**
  - **Änderung:** Auf Wunsch des Athleten wurde der 16,0 km Schlüssel-Longrun (`Longrun Erkrath`, 350–400 Hm, GA1 105–118 bpm) wieder auf **Samstag (`SAM 21.11.`)** gelegt.
  - **Samstag (`SAM 21.11.`):** `16.0 KM · Longrun Erkrath` (350–400 Hm · 105–118 bpm Sprechgrenze VT1 · `isLongrun: true`).
  - **Sonntag (`SON 22.11.`):** `Ruhetag · Volle Erholung`.
  - **Wochenzusammenfassung:** Aktualisiert auf `Umfangserweiterung auf 34 km · Di 8k Hügel, Do 10k Rhein flach · Sa 16k Longrun Erkrath (+350–400 Hm).`
  - **Regenerations- & Belastungsgefüge:**
    - Freitag (`FRE 20.11.`): Reines Studio Rumpf/Mobility ohne Beinkraft zur Schonung vor dem Longrun.
    - Samstag (`SAM 21.11.`): 16k Longrun Erkrath.
    - Sonntag (`SON 22.11.`) & Montag (`MON 23.11.`, KW 48): **Zwei volle Erholungstage (48+ Stunden)** nach dem Longrun, bevor am Dienstag (`DIE 24.11.`) das anspruchsvolle Hügel-Fahrtspiel (8,0 km mit Schüben bis 132 bpm) ansteht.

---

## 📌 2. Vorherige Meilensteine

- **Pure Zen Modal 2x2 Ergonomie-Upgrade (Auto-Maskierung & Pure White ZEIT · v11.49):**
  - **Farb-Harmonisierung (Pure White `#FFFFFF` für ZEIT):**
    - Das bisherige Apple Yellow (`#FFD60A`) erzeugte mit Cyan, Orange, Gelb und Grün vier konkurrierende Buntfarben (Quadrant-Bunt-Effekt) und lag zu nah an Höhenmeter-Orange (`#FF9F0A`).
    - Umstellung von Ziffer und Label auf **Pure White (`#FFFFFF` / `rgba(255,255,255,0.70)`)** nach Vorbild der Apple-Watch-Stoppuhr und Apple-Fitness-Chronometrie. Sorgt für maximale Lesbarkeit und ein ruhiges, nobles Cockpit.
  - **Live Auto-Maskierung & Komma-Konvertierung (`formatDurInputLive`):**
    - **Keine Komma-Eingabe mehr nötig:** Auf der iPhone-Zifferntastatur (die keinen Doppelpunkt hat) wird ein getipptes Komma `,` oder ein Punkt `.` sofort und nahtlos in einen Doppelpunkt `:` gewandelt (z. B. `48,45` ➔ direkt `48:45`).
    - **Reine Ziffern-Eingabe (Auto-Colon):** Wer auf der Zehnertastatur einfach vier Ziffern eintippt (z. B. `4845`), erhält vollautomatisch die formatierte Zeit `48:45`. Bei drei Ziffern (z. B. `530`) wird `5:30` formatiert. Bei fünf Ziffern (`11500`) wird `1:15:00` formatiert.
    - **Reine Minuten-Eingabe (`normalizeDurOnBlur`):** Wer nur Minuten eingibt (z. B. `48`), erhält beim Verlassen des Felds oder Abschicken automatisch `48:00`.
    - **One-Tap Overwrite:** Beim Antippen des Felds wird der bestehende Inhalt mit `this.select()` direkt markiert und kann sofort ohne vorheriges Löschen überschrieben werden.

---

## 📌 2. Vorherige Meilensteine

- **Pure Zen Modal 2x2 Grid (Zeit-/Dauer-Eingabe `ZEIT` reintegriert · v11.48):**
  - **Problem:** Beim Redesign auf das Pure Zen Modal (v11.42) war das Zeit-Eingabefeld entfallen. Beim Erfassen von Realläufen (z. B. heutige Einheit: 5,6 km / 80 Hm / 114 bpm) fehlte dem Athleten die Möglichkeit, die absolvierte Nettozeit einzutragen, wodurch auch keine reale Pace berechnet werden konnte.
  - **Lösung:** Vollständige Harmonisierung des Modals in ein symmetrisches **2x2-Grid** mit den 4 maßgeblichen Trailrunning-Währungen:
    - **Zeile 1 (Distanz & Gelände):**
      - Links: **`KM`** (Apple Cyan `#64D2FF`, `step="0.1"`, `inputmode="decimal"`)
      - Rechts: **`HM`** (Apple Orange `#FF9F0A`, `step="5"`, `inputmode="numeric"`)
    - **Zeile 2 (Dauer & Physiologie):**
      - Links: **`ZEIT`** (Apple Yellow `#FFD60A`, `name="dur"`, `inputmode="decimal"`, Placeholder `00:00` bzw. Soll-Dauer)
      - Rechts: **`BPM`** (Apple Green `#30D158`, dynamischer Farbwechsel auf Apple Orange bei Überschreitung von VT1 > 118 bpm bzw. Wettkampf > 148 bpm)
  - **Typographie & Layout-Integrität:**
    - Trennung beider Zeilen durch eine dezente horizontale Hairline (`border-bottom: 1px solid rgba(255,255,255,0.08)`).
    - Vertikale Trennung durch zentrierte Hairlines (`border-right: 1px solid rgba(255,255,255,0.08)` in beiden Zeilen).
    - Tabular Figures (`font-feature-settings: "tnum"`) mit `clamp(2.3rem, 7vw, 2.9rem)` und `max-width: 150px` verhindern Textumbruch auch bei mehrstelligen Zeiteingaben (z. B. `1:35:00`).
  - **Eingabe-Flexibilität:** Das Feld verarbeitet nahtlos Ganzzahlen (`41` ➔ 41 Min.), Standard-Notation (`41:00`, `41:25`), Dezimal-/Punktnotation (`41.25`, `41,25` ➔ 41:25) und Stundenformate (`1:35:41`). Die Pace wird im Datenmodell automatisch via `paceFrom(dist, seconds)` berechnet.

---

## 📌 2. Vorherige Meilensteine

- **Wochenplan-Anpassung KW 47 (Longrun von Samstag auf Sonntag morgen umgelegt · v11.47):**
  - **Änderung:** Der 16,0 km Schlüssel-Longrun (`Longrun Erkrath`, 350–400 Hm, GA1 105–118 bpm) wurde im Stammplan von `SAM 21.11` auf `SON 22.11` (Sonntag morgen) verschoben.
  - **Samstag (`SAM 21.11`):** Wird zum Ruhetag (`Ruhetag · Volle Erholung`).
  - **Sonntag (`SON 22.11`):** Erhält die Longrun-Spezifikation (`16.0 KM · Longrun Erkrath · Sonntag morgen · 350–400 Hm · 105–118 bpm`, `isLongrun: true`).
  - **Wochenzusammenfassung:** Text in `summary` aktualisiert auf `Umfangserweiterung auf 34 km · Di 8k Hügel, Do 10k Rhein flach · So 16k Longrun Erkrath (+350–400 Hm).`
  - **Regenerations- & Belastungskontext:**
    - Durch den Tausch entsteht nach dem Studio-Training am Freitag (Rumpf & Mobility) ein voller Ruhetag am Samstag, sodass der 16k-Lauf mit vollständig regenerierter Beinmuskulatur angegangen werden kann.
    - Am darauffolgenden Montag (`MON 23.11`, KW 48) steht regulär ein Ruhetag an, sodass bis zum Hügel-Fahrtspiel am Dienstag (`DIE 24.11`) rund 48 Stunden Erholungsabstand gewährleistet sind.

---

## 📌 2. Vorherige Meilensteine

- **Bugfix Modal Trigger (`openSheet` ReferenceError · v11.46):**
  - **Ursache:** Bei der Vereinfachung des Modal-Headers auf `${dn} · ${day.tag}` wurde in `openSheet(kwNum, i)` zwar `${dn}` in den Template-Strings verwendet, in Zeile 4168 war jedoch nur `const dd = day.d.split(' ')[1];` deklariert. Dies führte beim Anklicken einer beliebigen Tageskarte zu einem JavaScript-Laufzeitfehler `ReferenceError: dn is not defined`, wodurch die Ausführung vor `mSheet.classList.add('open')` abbrach und das Modal nicht getriggert wurde.
  - **Korrektur:** Deklaration in Zeile 4168 auf `const [dn, dd] = day.d.split(' ');` korrigiert. Das Modal triggert nun wieder sofort und fehlerfrei beim Antippen einer beliebigen Trainingseinheit.

---

## 📌 2. Vorherige Meilensteine

- **Beseitigung des doppelten Schließen-Buttons (v11.45):**
  - **Ursache:** Im Desktop-Modus (> 600px) wurde sowohl der statische Button `<button class="s-modal-close">✕</button>` auf der `<aside class="m-sheet">` gerendert als auch der dynamisch generierte `.sheet-close-btn` im `.sheet-head`. Durch leichten Versatz (16px vs Header-Flow) überlagerten sich beide Buttons mit einem Ghost-/Schatten-Effekt.
  - **Lösung:** Der redundante statische Button in `<aside class="m-sheet">` wurde entfernt. Auf allen Geräten (Desktop wie Mobile) existiert nun exakt ein einziger Schließen-Button in `.sheet-head`.

- **Prägnante Beschriftung der Tausch-Aktion (v11.45):**
  - Der lange Text `⇄ Einheit verschieben / Tag tauschen` wurde prägnant auf **`⇄ Tag tauschen`** gekürzt.

---

## 📌 2. Vorherige Meilensteine

- **Modal Header Vereinfachung (v11.44):**
  - **Beseitigung redundanter Doppel-Zeilen:** Die gestapelten zwei Zeilen (Zeile 1: `SAM · 21.11 · KW 47` + Zeile 2: `Longrun Erkrath` in 1.15rem Fett) wurden durch eine einzige, extrem kompakte und aufgeräumte Kopfzeile ersetzt: `${dn} · ${day.tag || 'Lauf'}` (z. B. `SAM · Longrun`) neben dem `✕`-Schließen-Button.
  - **Keine überdimensionierten Zwischentitel:** Spart über 40 px vertikale Bauhöhe, wodurch das Modal direkt auf die wesentlichen Werte (KM, HM, BPM) fokussiert.

- **Beseitigung von Ziffernabschneiden bei 3- und 4-stelligen Werten (v11.44):**
  - **Problem gelöst:** Die harte Begrenzung auf `width: 110px` bei `3.4rem` führte auf Mobilgeräten bei 3-stelligen HM-Werten (`400`, `941`) und 4-Zeichen-KM-Werten (`16,0`) zum horizontalen Überlaufen und Abschneiden der linken Ziffer.
  - **Flexible Skalierung:** Eingabefelder nutzen nun `font-size: clamp(2.3rem, 7vw, 2.9rem)`, `width: 100%`, `max-width: 140px`, `letter-spacing: -1px` und `padding: 2px 4px; box-sizing: border-box;`, wodurch auch mehrstellige Zahlen (`400`, `1250`, `16,0`) mit sicherem Randabstand dargestellt werden.
  - **BPM-Ziffer:** Auf `width: 75px` und `2.0rem` optimiert.

---

## 📌 2. Vorherige Meilensteine

- **Pure Zen BPM-Feld ohne Box & Erklärungstexte (v11.43):**
  - **Beseitigung der störenden BPM-Box:** Der graue Containerblock mit `Ø PULS` und `Vorgabe: 115–118 bpm (+80 Hm)` wurde restlos entfernt.
  - **Reines Zahlenfeld:** Wie bei KM und HM gibt es nur noch das zentrierte, schlanke Ziffernfeld mit der Einheit **`BPM`** (`zen-bpm-num` + `zen-bpm-unit`).
  - **Automatische Farbrückmeldung:** Bleibt bei `< 118 bpm` im Apple Green und wechselt bei Überschreitung auf Apple Orange.

---

## 📌 2. Vorherige Meilensteine

- **Pure Zen 1A Workout Modal (`index.html` & `dist/index.html` · v11.42):**
  - **Radikale Entrümpelung des Modals:** Beseitigung aller 8 redundanten Kacheln zugunsten der puren typographischen Dominanz der beiden echten Trail-Währungen: **`KM`** und **`HM`**.
  - **Browser-Pfeile (Spinner) strikt unterdrückt:** Native HTML5-Browser-Pfeile (`::-webkit-inner-spin-button`) wurden per CSS vollständig deaktiviert.
  - **Direkte Touch-Editierbarkeit:** Die großen Ziffern (3.4rem tabular figures) sind selbst direkt antipp- und editierbare Eingabefelder mit `inputmode="decimal"` und `inputmode="numeric"`. Wer planmäßig gelaufen ist, muss nichts tippen; wer abweicht (z. B. 7,9 km / 75 Hm), tippt einfach kurz auf die Zahl.
  - **Schlanke BPM-Zeile:** Ein einziges, dezentes Feld für Ø Puls mit Live-Farbwechsel (Grün bei `< 118 bpm VT1`, Orange bei Überschreitung).
  - **Etablierte Kurzeinheiten:** Ausschließlich **`KM`** und **`HM`** in Kurzform (keine ausgeschriebenen Wörter).
  - **1-Tap Action:** Prominenter Primary CTA `[ ✓ EINHEIT LOGGEN ]`. Darunter sitzt eingeklappt das Accordion `[ ⇄ Einheit verschieben / Tag tauschen ▼ ]`.

---

## 📌 2. Vorherige Meilensteine

- **Optimierte Mobile-Wochenheader ohne Textabschneiden (v11.41):**
  - **Problem gelöst:** Auf Mobilgeräten (375–390 px) wurden lange Wochentitel zwischen den beiden Pager-Buttons mit Auslassungspunkten abgeschnitten (z. B. `Siebengebirgs-HM Renn...`).
  - **Präzise `shortTitle`-SSOT in `weeksData`:**
    - KW 45: `Martinslauf 10k`
    - KW 46: `Post-Race Erholung`
    - KW 47: `HM-Aufbau 34 km`
    - KW 48: `HM-Peak 38 km`
    - KW 49: `7G-HM Rennwoche`
    - KW 50: `Saisonpause`
  - **Adaptive Darstellung:** Mobile greift automatisch auf `shortTitle` zu (einzeilig, zentriert, kein Clipping). Desktop behält den ausführlichen Langtitel.

---

## 📌 2. Vorherige Meilensteine

- **Mobile Day-Swapping & Dynamic Schedule Reordering (v11.40):**
  - **Ergonomische Reihenfolge im Bottom Sheet („Erst loggen, danach tauschen“):**
    1. Kopfzeile mit Wochentag, Datum, KW und Einheitentitel.
    2. Vorgaben & Pacing-Spezifikationen (Distanz, Puls, Physiologie/VT1 bzw. Wettkampf-Briefing).
    3. Schnelleingabe-Formular für Ist-Werte (Distanz, Dauer, HF, Hm, RPE, Speichern-Button) + Zurücksetzen-Aktion.
    4. Darunter die zusammengefaltete Accordion-Leiste `[ ⇄ Einheit verschieben / Tag tauschen ▼ ]`.
  - **Funktionsweise des Tag-Tauschs:**
    - Beim Aufklappen werden die anderen 6 Wochentage der aktuellen Trainingswoche mit Datum und geplantem Inhalt angezeigt.
    - Ein Fingertipp tauscht die Trainingsinhalte (Vorgaben, Kilometer, Tags, Ruhetage/CHILL) zwischen dem aktiven und dem ausgewählten Tag.
    - **Datums-Integrität:** Die Kalenderdaten und Wochentage (`d`, z. B. `MON 16.11`, `DIE 17.11`) verbleiben unverrückbar an ihren Positionen; ausschließlich die Einheiten-Objekte rotieren.
  - **Lokale Persistenz & Reversion:**
    - Gespeichert in `localStorage` unter `rg_schedule_overrides_v1`.
    - Bei angepassten Wochen erscheint in der Tausch-Leiste die Option `[ ↺ Originalplan für KW wiederherstellen ]`.
  - **Nahtlose Desktop- & Mobile-Synchronisation (AirDrop / Clipboard / URL Sync Envelope v2):**
    - Die Übertragungsfunktion (`shareRunsToMac()`) packt sowohl absolvierte Realläufe (`runs`) als auch aktive Plan-Verschiebungen (`scheduleOverrides`) in einen abwärtskompatiblen v2-Envelope.
    - Beim Öffnen auf dem MacBook via AirDrop-Link oder bei Zwischenablage-Sync (`pasteFromClipboardSync()`) übernimmt der Desktop-Browser die Verschiebungen vollautomatisch in seine Wochenansicht.

---

## 📌 2. Vorherige Meilensteine

- **30 Echte, Radikal Differenzierte Landing Architectures (`preview_30_landing_views.html` · v11.39):**
  - **Bruch mit dem statischen 7-Karten-Raster:** Jedes einzelne der 30 Konzepte (#01 bis #30) besitzt eine **vollkommen eigenständige DOM-Struktur, Informationshierarchie und ein individuelles mentales Modell** für die Startansicht:
    1. *#01 (Temporal Horizon Matrix):* 3-Ebenen-Zoom (Mikro 24h Großansicht ➔ Meso-Wochenstreifen ➔ Makro-Saisonpfad bis Drachenlauf).
    2. *#02 (Metabolic Heatmap Clustered):* Gruppierung nach 3 Energiesystemen (Zone 1: VT1 Fettoxidation 105–118 bpm, Zone 2: Kraft & Stabi, Zone 3: ZNS-Erholung) statt nach Wochentagen.
    3. *#03 (Topographic Hypsometric Pyramid):* Vertikale Höhenstufen-Staffelung nach Hm/km (Talsohle flach ➔ Mittelgebirge +120 Hm ➔ Gipfelzone Key Longrun +380 Hm).
    4. *#04 (Strategic Race Funnel):* Konvergierender Trichter (Wochenbasis KW 47 ➔ B-Rennen 7G-HM ➔ Apex A-Rennen Drachenlauf).
    5. *#05 (Apple Watch Ultra Modular):* 2x2 Großdisplay-Complications (Longrun-Gauge, Volume-Dial, VT1-Zone-Lock, Recovery-Balance).
    6. *#06 (Vintage Alpine Field Journal):* Zweiseitiges Expeditions-Notizbuch (Links Tagebuch-Chronik, Rechts topographische Routenskizze mit Ausrüstungs-Inventar).
    7. *#07 (Astronomical Astrolabe & Polar Radar):* Zirkuläres Koordinatensystem (Zentraler Athleten-Hub, 7 orbitale Satelliten-Knoten auf Kreisbahnen).
    8. *#08 (Split-Pane Master-Detail):* Desktop Pro 2-Spalten-Split (Links kompakte Liste, Rechts weiträumiger Detail-Inspektor für das ausgewählte Training).
    9. *#09 (Terminal CLI Shell):* Reines Monospace-Prompt (`agy-coach --status --week 47`) mit gepipter ASCII-Tabelle und Kernel-Telemetrie (keine UI-Kacheln).
    10. *#10 (Multi-Column Kanban Pipeline):* 4 Prozess-Spalten (`[ERLEDIGT]`, `[HEUTE AKTIV]`, `[GEPLANT]`, `[RECOVERY]`).
    11. *#11 (Bio-Chem Laboratory Report):* Substrat-Oxidations-Kurve (82% Lipid bei 115 bpm) & Osmolaritäts-Formeln (280 mOsm/L).
    12. *#12 (Mass Transit Metro Line):* Durchgehende topologische U-Bahn-Linie mit Umsteigestationen.
    13. *#13 (Cyanotype Blueprint):* Technischer CAD-Bauplan mit Bemaßungspfeilen und Lastannahmen.
    14. *#14 (Analog Audio Mixing Console):* 7 vertikale Faderzüge mit VU-Metern und Gain-Potis.
    15. *#15 (Mystical Tarot Spread):* Triptychon aus drei Großen Arkana-Karten (Vergangenheit, Gegenwart, Bergdrache).
    16. *#16 (Synoptic Weather Radar):* Meteorologischer Lagebericht mit Doppler-Sweep und Niederschlagsfenstern.
    17. *#17 (Sunday Sports Gazette):* Klassischer Zeitungsdruck im 3-Spalten-Bleisatz mit großer Aufmacher-Schlagzeile.
    18. *#18 (Fighter Jet Flight HUD):* Kollimiertes Head-Up Display mit Steigbändern und Waypoint Target Lock.
    19. *#19 (Japanese Wabi-Sabi Bento):* Asymmetrisch ausbalancierte Hinoki-Holzfächer (Yin & Yang) mit Hanko-Siegeln.
    20. *#20 (Cyber-RPG Quest Terminal):* 16-Bit Charakterbogen mit HP/Mana und S-Rank Raidboss-Quest.
    21. *#21 (Anti-Design Punk Fanzine):* Ripped-Paper-Collage mit Paketband-Kreuzen und schrägen Marker-Fragmenten.
    22. *#22 (Salomon S/LAB Gorpcore):* Modulare Ripstop-Pockets mit Seam-Sealed Nahtbändern und Barcodes.
    23. *#23 (Russian Constructivism):* Rodtschenko-45°-Diagonalkeil mit monumentalem Stoßpfeil.
    24. *#24 (Y2K Liquid Chrome Rave):* Diagonales 3D-Flyer-Mesh mit schwebenden Chrom-Modulen.
    25. *#25 (NASA Apollo 11 Manual):* Ringbuch-Checkliste mit T-Minus Timetags und Freigabestempeln.
    26. *#26 (8-Bit Nintendo GameBoy):* 1989 RPG-Screen mit Dot-Matrix-Dialogbox und Aktionsauswahl.
    27. *#27 (Forensic Autopsy File):* Manila-Akte mit Büroklammer und geschwärzten Zensurbalken.
    28. *#28 (Swiss Monumental Bill-Poster):* 140pt Typo-Explosion mit dramatischem Randanschnitt.
    29. *#29 (Synthwave 1984 Retrowave):* 3D-Perspektivnetz mit neonbeleuchteten Highway-Meilensteinen.
    30. *#30 (David Carson Ray Gun):* Dekonstruierte Typo-Überlappung ohne herkömmliche Leserichtung.
  - **Single View Page:** Nahtloses Durchscrollen aller 30 echten Architekturen untereinander mit Sticky-Header und Direktsprüngen.
  - Gespiegelt nach `dist/preview_30_landing_views.html`.

- **3 Separate Volume-Showcase-Seiten + Master-Index (`v11.37`):**
  - **Teil 1 (`preview_layouts_01_10.html`):** Konzepte #01 bis #10 (Klassische & fundamentale Gestaltungs-Systeme: Swiss Brutalism, Cyber-Biometrie, Alpin-Kartographie, Tactical Mission, Apple Watch Ultra, Moleskine Sepia, Polar-Astrolabium, Nordic Glass, Retro CRT VT220, macOS Pro Studio).
  - **Teil 2 (`preview_layouts_11_20.html`):** Konzepte #11 bis #20 (Metaphorische Themen-Welten: Bio-Chem Laboratory, Transit Metro Liniennetz, Cyanotype Bauplan, Analog Audio Mixing Console, Gold-Foil Tarot, Synoptic Weather Radar, Sunday Sports Gazette, Fighter Jet HUD, Wabi-Sabi Bento, Cyber-RPG Questlog).
  - **Teil 3 (`preview_layouts_21_30.html`):** Konzepte #21 bis #30 (Extreme Avantgarde & Anti-Design: Anti-Design Punk Fanzine 1977, Salomon S/LAB Acronym Gorpcore, Russischer Konstruktivismus 1925, Y2K Liquid Chrome Rave, NASA Apollo 11 Manual, 8-Bit Nintendo GameBoy, Gerichtsmedizinische Autopsie-Akte, Swiss 120pt Mega-Plakat, Outrun Synthwave 1984, David Carson Ray Gun Grunge).
  - **Master-Index (`preview_10_layouts.html`):** Enthält alle 30 Konzepte auf einer einzigen Seite.
  - **Globaler Volume-Switcher Header:** Jede der 4 Seiten verfügt über eine globale Top-Navigation mit Direkt-Umschaltern zwischen `Teil 1 (#01–10)`, `Teil 2 (#11–20)`, `Teil 3 (#21–30 Extrem)` und `Alle 30` sowie seitenspezifischen Sprungmarken-Pills.
  - Alle Seiten sind zu 100% nach `dist/` gespiegelt und synchronisiert.

- **30 Radikal Differenzierte Architektur- & Extreme Avantgarde Design-Konzepte (`preview_10_layouts.html` · v11.36):**
  - **Erweiterung um 10 extreme, unkonventionelle Avantgarde-Stile (#21 bis #30):**
    21. *Konzept 21 (Anti-Design Punk Fanzine 1977):* Roh fotokopierter Zine-Look, abgerissene Papierfetzen, Text unter -3° rotiert, Paketklebeband, Marker-Typo (*Permanent Marker*), rohe Street-Energie.
    22. *Konzept 22 (Salomon S/LAB Acronym Gorpcore):* Radikale High-Tech Outdoor-Ästhetik, Nahtversiegelungs-Tapes (Seam-Sealed), Laser-Neon `#CCFF00`, maschinelle Barcodes, Geokoordinaten und Material-Gewebe-Codes.
    23. *Konzept 23 (Russian Constructivism Agitprop 1925):* Monumentale Alexander-Rodtschenko-Winkel (45°-Diagonalen), scharfes Rot `#D90429`, Tiefschwarz und Reines Weiß, monumentale Blockschrift (*Bebas Neue*).
    24. *Konzept 24 (Y2K Acid Liquid Chrome Rave):* 2000er Liquid-Metal-Optik, metallisch changierender Textverlauf, Acid-Magenta `#FF00D4`, 3D-Drahtgitter-Draufsichten und Rave-Flyer-Typografie.
    25. *Konzept 25 (NASA Apollo 11 Flight Operations Manual):* Locher-Stanzungen (Ring-Binder), roter Gummistempel "FLIGHT CRITICAL", vergilbtes Missionspapier `#F2EBD9`, mechanische Monospace-Schreibmaschine (*Special Elite*).
    26. *Konzept 26 (8-Bit Nintendo GameBoy 1989):* Original 4-Ton-Grün LCD-Farbpalette (`#8BAC0F`), Pixel-Art-Schrift (*Press Start 2P*), Scanlines, RPG-Dialogbox mit blinkendem Cursor und 8-Bit-Stats.
    27. *Konzept 27 (Forensic Autopsy & Morgue Casefile):* Manila-Aktenordner `#D8C3A5`, Büroklammer-Optik, Zensur-Balken (Redacted Blackout), Stempel "CASE CLASSIFIED: PHYSIOLOGICAL AUTOPSY", pathologische Befundung.
    28. *Konzept 28 (Swiss Alpine Monumental Bill-Poster):* Monumentale 120pt-Typografie mit brutalem Beschnitt am Kantenrand, riesige Ziffern, rohes Plakatgelb `#FFF000` und radikaler Editorial-Grotesk-Druck.
    29. *Konzept 29 (Synthwave 1984 Outrun Retrowave):* Sonnenuntergangs-Horizont-Drahtgitter in 3D-Perspektive, glühendes Laser-Pink `#FF007F` & Cyber-Cyan `#00F0FF`, 80s-Chrom-Kalligrafie (*Righteous*).
    30. *Konzept 30 (David Carson Ray Gun Deconstruction):* Radikale 90er-Jahre-Grunge-Typografie, überlappende Schriftebenen, rotierte Wortfragmente, gebrochene Lesbarkeit und emotionale Dekonstruktion.
  - **Single View Page:** Nahtloses Durchscrollen aller 30 Layouts (#01–#30) auf einer einzigen Seite mit Sticky-Header und Direktsprüngen für alle 30 Konzepte.
  - Gespiegelt nach `dist/preview_10_layouts.html`.

- **20 Vorherige Architektur- & Design-Konzepte (#01–#20):**
  - #01 (Temporal Matrix / Swiss Brutalism), #02 (Metabolic Heatmap / Cyber Cockpit), #03 (Topographic Gradient / Alpine Slate), #04 (Race Hierarchy / Aerospace Mission Control), #05 (Apple Watch Ultra OLED), #06 (Vintage Alpine Journal), #07 (Astronomical Astrolabe), #08 (Nordic Minimalist SaaS), #09 (CRT Terminal VT220), #10 (macOS Pro Studio), #11 (Bio-Chemical Lab), #12 (Mass Transit Metro), #13 (Cyanotype Blueprint), #14 (Audio Mixing Console), #15 (Tarot Deck), #16 (Weather Radar), #17 (Sports Gazette), #18 (Fighter Jet HUD), #19 (Wabi-Sabi Bento), #20 (Cyber-RPG Quest).

- **10 Distinkte Gestaltungs-Stile & visuelle Identitäten (`preview_10_layouts.html` · v11.34):**
  - **Individuelle Ästhetik je Konzept:** Jedes der 10 Layouts wurde mit einer eigenständigen visuellen DNA, Farbpalette, Oberflächenmaterialität und Typografie ausgestattet:
    1. *Stil 01 (Swiss Brutalism):* Monolithisches Schwarz-Weiß, reiner Papierkontrast (#F4F4F6), 2px Rahmen, Space Grotesk.
    2. *Stil 02 (Cyber-Biometrics Cockpit):* Deep Space Void (#040507), Phosphor-Neon (#00FF88), Orbitron-Typo, EKG-Glow-Linien.
    3. *Stil 03 (Alpine Topographic Cartography):* Schiefergrau (#141619), Topo-Gold (#C49B55), Stollenprofil, Syne-Schrift.
    4. *Stil 04 (Aerospace Tactical Mission Control):* Stealth Graphite (#0D0F13), Gefahren-Warnstreifen, Status-Beacons, JetBrains Mono.
    5. *Stil 05 (Apple Watch Ultra OLED):* Pure Black (#000000), leuchtendes Titanium-Orange (#FF5500), 32px Squircle-Kacheln, Riesenziffern.
    6. *Stil 06 (Vintage Alpine Field Journal):* Warmes Moleskine-Sepia (#181512), handgesetzte Initialen (Newsreader & Cinzel), literarische Depeschen.
    7. *Stil 07 (Astronomical Astrolabe & Polar Radar):* Kosmisches Indigo (#101426), sphärische Orbit-Bahnen, Himmels-Knotenpunkte.
    8. *Stil 08 (Nordic Minimalist Linear SaaS):* Frosted Glassmorphism, 1px-Lichtkanten, DM Sans, weiche Pastell-Badges.
    9. *Stil 09 (Phosphor CRT Terminal VT220):* Grün auf Schwarz (#33FF33), Röhren-Scanlines, VT323-Retrofont, reines ASCII.
    10. *Stil 10 (macOS Pro Studio Workstation):* Titan-Anthrazit (#111216), Sidebar mit SF Symbols, weiträumiger Detail-Inspektor.
  - **Single-View Scroll:** Nahtlose Betrachtung aller 10 Styles untereinander mit Sticky-Header zur Schnellauswahl.
  - Gespiegelt nach `dist/preview_10_layouts.html`.

- **10 Differenzierte Architektur-Konzepte auf einer Single-View-Scrollseite (`preview_10_layouts.html` · v11.33):**
  - **Single View Page:** Erstellung von [`preview_10_layouts.html`](file:///Users/Gerhard/Desktop/running_guide/preview_10_layouts.html) mit fixierter Sticky-Navigation (`01` bis `10`) für nahtloses Durchscrollen und One-Click-Sprünge.
  - **10 fundamentale Organisationsprinzipien (jedes Konzept bricht mit dem vorherigen):**
    1. *Layout 01 – Temporal Horizon Matrix:* Semantic Time-Zoom (Mikro: Nächste 24h / Heute ➔ Meso: Wochenstruktur KW 47 ➔ Makro: Saisonpfad bis Drachenlauf).
    2. *Layout 02 – Physiological Strain & Metabolic Heatmap:* Sortierung nach Energiesystemen und Herzfrequenz (GA1 VT1 105–118 bpm, Kraftausdauer 125–132 bpm, Schwelle 145–151 bpm, ZNS-Recovery).
    3. *Layout 03 – Topographic Elevation & Trail Gradient:* Vertikale Steigungs-Dichte (Hm/km) und Untergrund (Flach 1 Hm/km ➔ Wellig 17 Hm/km ➔ Mittelgebirge 31–37 Hm/km ➔ Alpin 48–50 Hm/km).
    4. *Layout 04 – Race Hierarchy & Milestone Funnel (A / B / C):* Strategische Wettkampf-Pyramide (A-Apex: Drachenlauf & Belgenbach ➔ B-Tier: 7G-HM, RET22, TS16 ➔ C-Base: Benchmarks & Optionen).
    5. *Layout 05 – Apple Watch Ultra Infographic Modular:* Neomorphe Complication-Kacheln mit massiven Zahlen, Nachtmodus-Kontrasten und Kreis-Ringen.
    6. *Layout 06 – Expedition Logbook & Narrative Field Notes:* Chronologisches alpines Expeditionsjournal mit Depeschen, Wetterbeobachtungen und Telemetrie.
    7. *Layout 07 – Radial 365-Day Seasonal Clock:* 360-Grad-Polar-Uhr mit 4 Jahreszeiten-Quadranten und kreisenden Renn-Meilensteinen um den aktuellen Positionskern (KW 46/47).
    8. *Layout 08 – Workflow Kanban Pipeline Board:* State-basierter Board-Ablauf (Backlog ➔ Geplant KW 47 ➔ Aktiv Heute ➔ Done & Verified).
    9. *Layout 09 – Terminal / CLI Telemetry Stream:* Radikale Reduktion auf ASCII-Telemetrie und Entwickler-Monospace (Zero Fluff, reine Statusvariablen und Logs).
    10. *Layout 10 – Spatial Split-View Master-Detail:* macOS/iPadOS Split-View Architektur mit fester Navigations-Sidebar links und weiträumiger Detail-Leinwand rechts.
  - **Design System Adhärenz:** Vollständige Bindung an `tokens.css` und `DESIGN.md`.
  - Gespiegelt nach `dist/preview_10_layouts.html`.

- **Belgenbachtrail Anmeldestand & Kontingente hinterlegt (v11.32 / State 11.32):**
  - **Realdaten der Anmeldephase (Stand 15.11.2026 nach 1 Woche):**
    - `30,7 km Strong-Trail de Luxe` (09:30 Uhr): **123 von max. 300 Plätzen gebucht (41,0 % Belegung)**.
    - `18,7 km Strong-Trail plus` (10:00 Uhr): **173 von max. 300 Plätzen gebucht (57,7 % Belegung)**.
  - **Race Drawer & Kalender-Dock:**
    - `raceBriefings.belgenbach`: `Teilnehmerlimit: Max. 300 Starter je Distanz` und `Anmeldestand (15.11.): 30,7k: 123/300 (41 %) · 18,7k: 173/300 (58 %)` im Eckdaten-Grid ergänzt.
    - Eigener Infoblock `Anmeldedynamik & Kontingent` integriert, der auf das strikte 300er Limit hinweist.
    - Kalenderdock (07. März) zeigt Status direkt im Header: `07. März 2027 · Belgenbachtrail (30,7 km · 941 Hm · 123/300 gebucht)`.
  - **Strategische Empfehlung für den Athleten:**
    - Die 18,7k-Distanz ist nach 7 Tagen bereits zu fast 60 % vergriffen; die angestrebte 30,7k-Distanz zu über 40 %.
    - Buchungs-Trigger: Die Entwicklung sollte wöchentlich beobachtet werden. Spätestens bei Erreichen von ~200 Anmeldungen (oder unmittelbar nach der 7G-HM Auswertung Anfang Dezember) sollte die Anmeldung fixiert werden, um einen vorzeitigen Meldeschluss zu vermeiden.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Desktop Progressbar auf pure Dual-Zahl ohne Redundanz reduziert (v11.31 / State 11.31):**
  - **Radikale Bereinigung:** Die doppelte Nennung des Ziel-km-Wertes auf der rechten Seite wurde vollständig entfernt.
  - **Puristisches Apple-Design:** Die Anzeige beschränkt sich nun exakt auf `0.0 / 34.0 km` (bzw. `12.0 / 15.0 km`) direkt über dem feinen 3px-Fortschrittsbalken.
  - **Kein visueller Ballast:** Maximale Ruhe im Header ohne überflüssige Wiederholungen.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Micro-Progressbar Benchmarks auf minimalistische km-Werte gestrafft (v11.30 / State 11.30):**
  - **Reduktion der Benchmark-Strings (`weeksData`):** Um Überfrachtung in der Micro-Headerzeile zu vermeiden, wurden die Labels auf die reine Ziel-Distanz gestrafft:
    - KW 47: von `34,0 km · 16k Erkrath (+350 Hm)` ➔ **`34,0 km`**
    - KW 48: von `38,0 km · Key 18k Erkrath (+500–600 Hm)` ➔ **`38,0 km`**
    - KW 49: von `31,4 km · 21,4k (360 Hm)` ➔ **`31,4 km`**
    - KW 50: von `12,0 km · Regeneration` ➔ **`12,0 km`**
  - **Resultat:** Die Header-Anzeige lautet nun ultrakompakt `0.0 / 34.0 km` (links) und `34,0 km` (rechts) über dem 3px feinen grünen Fortschrittsbalken.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Dezente Desktop-Fortschrittsanzeige & Wochenbalken integriert (v11.29 / State 11.29):**
  - **Platzierung im `.calendar-header` (oben rechts):** Direkt auf Höhe der Wochen-Headline (`Diese Woche KW 46 • ...`) rechtsbündig als minimalistisches Apple HIG Element (`.week-desktop-progress`).
  - **Anzeige:** Tabellarischer Wert (`12.0 / 15.0 km`), Wochen-Benchmark (`7,0 km GA1 (geloggt)`) sowie ein 3px feiner, abgerundeter grüner Fortschrittsbalken (`var(--apple-green)`).
  - **Dynamische Berechnung in `renderWeek()`:** Exakt synchron zur mobilen Logik (`planned` vs. `done`), reagiert in Echtzeit auf alle geloggten Ist-Werte und Wochenwechsel.
  - **Do 12.11. Lauf (5,0 km in 41 min bei Maja) fest geseedet:** Übernommen aus dem Mobile-Log in `seedDefaultRuns` (`index.html`) und `defaultInitialRuns` (`app.js`). Damit stehen für KW 46 mobil wie desktop identisch 12,0 / 15,0 km auf der Uhr.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Lauf vom Sonntag 15.11.2026 geloggt & fest synchronisiert (v11.28 / State 11.28):**
  - **Realdaten des Laufs:** Sonntag 15.11.2026 (KW 46 Rückreise): `7,0 km / 56:00 min / Pace 8:00 min/km / Ø 118 bpm / 33 Hm`.
  - **Physiologische Bewertung (GEMINI.md § 1 & § 2):** Punktgenaue Einhaltung der aeroben VT1-Sprechgrenze (105–118 bpm GA1). Bestätigt die vollständige aerobe Erholung nach dem Martinslauf 10k (08.11.).
  - **SSOT-Seed verankert:** In `seedDefaultRuns` (`index.html`) und `defaultInitialRuns` (`app.js`) fest hinterlegt. Der Lauf wird auf allen Endgeräten (Mobile & Desktop) automatisch mit grünem Häkchen (`✓ Locker GA1 · 7,0 km in 56 min · Ø 118 bpm · 33 Hm`) gerendert.
  - **Wochenplan-Harmonisierung:** `weeksData[46]` auf `7,0 km GA1 (geloggt)` angepasst.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Hard Reload Funktion auf Brand-Title integriert (v11.27 / State 11.27):**
  - **Funktion `forceHardReload()`:** Klick auf „Trailrunning 2027“ oben links im Master-Header leert eventuell gecachte Daten in der Cache Storage API (`caches.keys()`) und erzwingt einen frischen Netzwerk-Abruf über einen Timestamp-Parameter (`_t=${Date.now()}`), wodurch aggressive Browser- und PWA-Caches vollständig umgangen werden.
  - **UI/UX & Accessibility:** Cursor-Pointer, Hover- und Active-Feedback, Tastatur-Bedienbarkeit (`Enter` / `Space`) sowie Tooltip `Hard Reload erzwingen (Cache leeren & neu laden)`.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Belgenbachtrail Race Drawer: Historisches Wettermittel hinterlegt (v11.26 / State 11.26):**
  - **Präzise 5-Jahres-Recherche (2020–2025):** Monschau-Konzen (550 m ü. NHN).
  - **Ultrakurzform im Drawer:** `Erwartetes Temperatur- und Wettermittel: 2–9 °C (Spannweite -2 bis 15 °C) · Oft wechselhaft/nasskalt · Waldboden & Bachtäler durchgehend tief und morastig.`
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **TS16 Race Drawer: Trace de Trail Strecken-Track #224096 integriert (v11.25 / State 11.25):**
  - **Trace de Trail Verlinkung:** Der offizielle GPX/Höhenprofil-Track [`https://tracedetrail.fr/en/trace/224096`](https://tracedetrail.fr/en/trace/224096) wurde als primärer Strecken-Track (`routeUrl`) im Tschirgant Sky Run TS16 Race Drawer hinterlegt (`Strecken-Track (Trace de Trail #224096) ↗`).
  - **Doppelte Verlinkung im Fließtext:** In der Sektion *Rennstrategie & Streckenprofil* sind sowohl der interaktive Trace de Trail Track als auch das offizielle Streckenplan & Höhenprofil PDF direkt abrufbar.
  - **Meta-Dock Kalender (12.06.2027):** Beim Klick auf den Renntag im Quartalskalender Q2 wird der Trace de Trail Link direkt in der Detailzeile angezeigt.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Trainingsplan KW 47 & KW 48 vom Athleten kalibriert (v11.24 / State 11.24):**
  - **Dienstag KW 48 (24.11.):** Auf spezifisches **Hügel-Fahrtspiel (8,0 km)** festgelegt: 4–5 dynamische Bergauf-Schübe nach Gefühl mit Pulsdeckel an der Kuppe bis max. 132 bpm (Option B).
  - **Samstag KW 47 (21.11.):** Longrun Erkrath auf **16,0 km / 350–400 Hm** im GA1-Bereich (105–118 bpm) bestätigt als Vorstufe zur Peak-Woche KW 48 (Sonntag 22.11. als Ruhetag).
  - **Freitag KW 47 (20.11.):** Studio-Einheit präzisiert als **reines Rumpf/Oberkörper/Mobility-Training (keine Beinkraft)** zur Schonung der Beine vor dem 16-km-Lauf.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Audit & Neutralisierung generischer Lehrbuch-Muster (v11.23 / State 11.23):**
  - **Umfassender Codebase-Audit (`audit_generische_muster.md`):** Alle Artefakte aus früheren KI-Generierungen wurden systematisch identifiziert und neutralisiert:
    1. *Zielzeiten & Pacing zukünftiger Wettkämpfe:* Für Belgenbachtrail (`[HYPOTHESE – Abstimmung offen]`) und Drachenlauf (`[HYPOTHESE – Abstimmung im Spätsommer 2027]`) wurden ungeprüfte Sub-Zielzeiten und Pacing-Splits restlos entfernt.
    2. *Permanente Streichung von Stöcken (No-Poles-Direktive):* Im TS16-Briefing wurde „Stockeinsatz an steilen Rampen“ gelöscht. Feste Athleten-Regel: Der Athlet läuft ohne Stöcke („bis jetzt nicht und habe ich auch nicht vor“).
    3. *Bereinigung von Carboloading:* Generische „Carboloading“-Verweise für 10-km-Läufe (KW 45) wurden durch „Ruhetag & Vorbereitung“ ersetzt.
    4. *Pauschale Tapering-Floskeln eliminiert:* Mechanische Formulierungen wie „Umfang -40%“ in den Quartals-Phasentexten wurden durch neutrale Beschreibungen („Frische & Beinspannung sichern“) ersetzt.
    5. *KW 48 Dienstags-Einheit neutralisiert:* Von „3k im HM-Renntempo“ auf „Tempo / Fahrtspiel (Inhalte zur Abstimmung)“ umgestellt.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Verpflegungs-SSOT bereinigt & Bann von „Gels“ (v11.22 / State 11.22):**
  - **Audit aller Race-Briefings (`index.html`):** Generische Lehrbuch-Floskeln („1 Gel bei KM 12“ im 7G-HM und „3–4 Gels“ im Belgenbachtrail) wurden restlos entfernt.
  - **Reale Athleten-SSOT verankert:** Ausschließlich **leichte Maltodextrin-Lösung in Softflasks** (500 ml) sowie bei langen Einheiten/Trails (> 15 km) **Marzipan & Feigen** (bzw. an Strecken-VPs Bananen, Wasser/Tee, Cola).
  - **Feste Systemregel (GEMINI.md § 9):**
    1. *Striktes Verbot von „Gels“:* Das Wort „Gel“ / „Gels“ oder herkömmliche Industrie-Gels dürfen niemals verwendet werden.
    2. *Freigabepflicht für Rennanweisungen:* Jede Verpflegungs- und Taktikanweisung in Briefings bedarf der expliziten Ableitung aus den Realdaten oder der Freigabe durch den Athleten.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Siebengebirgs-HM: Zielkorridor 2:28 – 2:33 Std. vom Athleten freigegeben (v11.21 / State 11.21):**
  - **Verbindliche Zielzeit-Festlegung (GEMINI.md § 8):** Der Athlet hat sich für Szenario A (Engagierter Wettkampf Z2 mit ~128–132 bpm wie an der Côte d'Opale) entschieden.
  - **UI-Synchronisation (`index.html`):**
    - `raceBriefings['7ghm'].targetPill`: Auf `Zielkorridor 2:28–2:33 h · 360 Hm` gesetzt.
    - Pacing-Tabelle kalibriert: Flach zügig 6:35–6:50 min/km (128–132 bpm), Anstiege 8:45–9:30 min/km (Pulsdeckel 132–136 bpm), Downhills 6:00–6:25 min/km.
    - `weeksData[49]`: Zusammenfassung und Sonntags-Card auf `360 Hm · 2:28–2:33 h` harmonisiert.
    - Meta-Dock (06.12.): `06. Dezember 2026 · Siebengebirgs-HM (21,4 km · 360 Hm · Zielkorridor 2:28–2:33 h) · Komoot-Route ↗`.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **KW 48 Key Longrun (Sa 28.11.): Erkrath Höhenmeter-Profil auf bis zu 600 Hm kalibriert (v11.20 / State 11.20):**
  - **Reales Terrain-Potential Erkrath:** Auf 18 km sind in Erkrath durch die Einbindung der Steilhänge (Neanderthal, Morper Bachtal, Düsseltal-Rampen) problemlos **500 bis 600 Hm** erreichbar (bestätigt durch die Realdaten: 10.10.2026 wies 400 Hm auf lediglich 12 km auf = 33,3 Hm/km Dichte).
  - **Anpassung `weeksData[48]`:**
    - Benchmark: `38,0 km · Key 18k Erkrath (+500–600 Hm)`
    - Zusammenfassung: `Schlüsselwoche vor Siebengebirgs-HM · Di 8k mit 3k HM-Renntempo · Sa 18k Key-Longrun Erkrath (+500–600 Hm mit Steilhängen).`
    - Samstag 28.11.: `sub: 'Erkrath (+500–600 Hm)'`
  - **Präzisierte physiologische Bewertung (GEMINI.md § 6):**
    - *Höhenmeter & Exzentrik:* Mit bis zu 600 Hm übertrifft der Trainingslauf das Höhenprofil des 7G-HM (+360 Hm) deutlich. Die steilen Auf- und Abstiege sichern den vollen spezifischen Bremskraftreiz (exzentrische Quadrizeps-Belastung) und Trittsicherheit.
    - *Vorteil:* Volle Streckenspezifik bei 100% Entfall von Fahrzeit und Anreise-Stress direkt vor der Haustür.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Siebengebirgs-HM Komoot Strecken-Tour #3389646526 integriert (v11.18 / State 11.18):**
  - **Komoot-Streckenlink:** Tour [`https://www.komoot.com/de-de/tour/3389646526`](https://www.komoot.com/de-de/tour/3389646526) direkt in `raceBriefings['7ghm'].routeUrl` als Action-Button `[ Komoot Strecken-Route ↗ ]` hinterlegt.
  - **Meta-Dock Kalender (06.12.2026):** Direkte Verlinkung der Komoot-Tour beim Klick auf den Renntag.
  - **Target-Pill Bereinigung:** Die vormalige Reißbrett-Vorgabe `Sub 2:20 h` auf `Zielzeit: Abstimmung offen · 360 Hm` gesetzt, bis der Athlet seine Entscheidung zum Zielkorridor getroffen hat.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Zielzeit- & Prognose-Protokoll (Kombination 3+1) verbindlich implementiert (v11.17 / State 11.17):**
  - **Feste Systemregel (GEMINI.md § 8):**
    1. *Strikte Daten-Separation:* Nur real absolvierte Läufe aus `runsData` / `defaultInitialRuns` gelten als Primärdaten (SSOT). Zukünftige Zielzeiten oder Pläne tragen zwingend den Status `[HYPOTHESE]`.
    2. *Schätzungs- & Proklamationsverbot für den Assistenten:* Der Assistent darf niemals eigenmächtig eine Zielzeit oder Pace festlegen. Er darf ausschließlich physikalisch-mathematische Korridore aus den Primärdaten herleiten.
    3. *Entscheidungshoheit beim Athleten:* Die Festlegung einer Zielzeit im Code (`raceBriefings`, `targetPill`, `weeksData`) erfolgt ausschließlich nach expliziter Bestätigung durch den Athleten.
    4. *Obligatorischer Impact-Check:* Bei jedem neuen Wettkampf- oder Benchmark-Log (z. B. 10k Martinslauf) werden bestehende Zielzeiten der Folge-Wettkämpfe automatisch auf mathematische Plausibilität auditiert.
  - **Status 7G-HM (06.12.2026):** Die historische Reißbrett-Schätzung `Sub 2:20 h` wurde auf `[HYPOTHESE - REVISION ANHÄNGIG]` gesetzt; Neu-Evaluation durch den Athleten anhängig.

- **Reise Kulturhauptstadt Halle (04.–08. Feb 2027) im Saisonkalender integriert (v11.16 / State 11.16):**
  - **Reise-Eintrag:** Do 04. – Mo 08. Februar 2027 als aktiver Trip `{ id: 'halle', label: 'Kulturhauptstadt Halle (04.–08.02.)', startDay: 4, endDay: 8, details: '04.–08. Februar 2027: Kulturhauptstadt Halle' }` in `quartersData[0].months[1]` (Februar) hinterlegt.
  - **Visualisierung & Interaktion:** Bei aktiviertem Master-Reiseschalter überlagert die gelbe Diagonalschraffur (`.vacation-layer`) die Tage 4 bis 8 im Februar; Klick auf die Tage zeigt im Meta-Dock die Reisedetails.
  - **Klarstellung Post-Wettkampf Erholungs-Regel (GEMINI.md § 7):** Die 48h-Regel (Montag + Dienstag vollständige Erholung / Ruhetag) gilt **ausschließlich für Wettkämpfe/Rennen am Sonntag**, nicht für reguläre sonntägliche GA1-Longruns.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Post-Sonntag Erholungs-Regel (48h Recovery Mo + Di) in Systemregeln verankert (v11.15 / State 11.15):**
  - **Feste Systemregel (GEMINI.md § 7):** Nach jedem Sonntags-Lauf (Wettkampf oder intensiver/langer Lauf am Sonntag) müssen zwingend **2 volle Tage vollständige Regeneration (Montag + Dienstag)** eingeplant werden (Ruhetag / CHILL / passiv).
  - **Laufverbot Mo + Di:** Es darf an diesen beiden Tagen kein Lauf (auch kein Rekom-Lauf) angesetzt werden. Frühester Wiedereinstieg ist Mittwoch oder Donnerstag.
  - **Abgleich Bestandswochen:**
    - KW 46 (nach Martinslauf): Montag 09.11. und Dienstag 10.11. beide auf Ruhetag / Recovery gesetzt.
    - KW 50 (nach 7G-HM): Montag 07.12. und Dienstag 08.12. beide auf Ruhetag / Pause gesetzt.
    - Belgenbachtrail (07.03.2027) & Drachenlauf (24.10.2027): Montag und Dienstag liegen jeweils in der akuten Post-Race Regenerationsphase (`rekom-acute`).

- **KW 46 Dienstags-Lauf entfallen zugunsten Post-Race Recovery (v11.14 / State 11.14):**
  - **Status Dienstag 10.11.2026:** Der geplante 6,0 km Rekom-Lauf entfiel infolge von Erholungsbedarf nach dem All-Out 10k Martinslauf (08.11., Ø 151 bpm, TE 5.0).
  - **Anpassung `weeksData[46]`:** 
    - Dienstag 10.11. von `6.0 KM` auf `—` gesetzt (`tag: 'Recovery'`, `sub: 'Ausgefallen (Erholung)'`).
    - Wochen-Benchmark auf `8,0 km Lauf + Wandern` angepasst.
    - Zusammenfassung aktualisiert: Fokus auf vollständige ZNS- und Muskelreparatur vor dem Donnerstag-Lauf (8 km GA1 bei Maja) und dem Wander-Wochenende in Geseke.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Rureifel Trail RET22 Periodisierung & Blautöne kalibriert (v11.13 / State 11.13):**
  - **Nahtlose Trainings-Periodisierung März/April 2027:** Die 4-wöchige Lücke zwischen der Belgenbach-Regeneration (Ende 21. März) und dem Rureifel Trail RET22 (17. April) wurde mit den gestuften Cycling-Phasen (Apple Cyan Blautöne) geschlossen:
    - *22.–28. März (KW 12):* `build-light` (8% Cyan) – Re-Aktivierung & Grundlagenausdauer GA1 (VT1 105–118 bpm).
    - *29. März – 04. April (KW 13):* `build` (18% Cyan) – Spezifischer Aufbau RET22, Einstieg Hügel-/Trailläufe Erkrath (250–350 Hm).
    - *05.–11. April (KW 14):* `build-peak` (32% Cyan) – Peak-Woche RET22 mit Schlüsseltraining & wettkampfspezifischer Belastung (überlagert am 10.–11.04. vom *Sing Barbershop Festival Apeldoorn* via Reise-Layer).
    - *12.–16. April (KW 15):* `taper` (12% Cyan) – Tapering vor RET22 (Umfang -40%, Beinspannung & Frische).
    - *17. April (Samstag):* `race` (Apple Orange) – Rureifel Trail RET22 (22,8 km · 851 Hm D+).
    - *18. April (Sonntag):* `rekom-acute` (28% Grün) – Post-Race Tag, ZNS-Ruhe.
    - *19.–25. April (KW 16):* `rekom-light` (8% Grün) – Aktive Erholung RET22 mit leichten GA1-Lockertrabs (VT1 105–118 bpm).
    - *26. April – 02. Mai (KW 17):* `build-light` (8% Cyan) – Frühjahrs-Reaktivierung vor dem TS16-Bergblock (ab 03. Mai).
  - **Meta-Dock & Klick-Handler:** Sämtliche Tagesklicks in KW 12 bis KW 17 liefern nun präzise, trainingsspezifische Erläuterungen im Statusdock.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Rureifel Trail RET22: Status von Option auf festen Wettkampf (Orange) umgestellt (v11.12 / State 11.12):**
  - **Offizielle Anmeldung erfolgt (11.11.2026):** Der Rureifel Trail RET22 (22,8 km · 851 Hm D+ am 17.04.2027) ist verbindlich angemeldet und im Saisonkalender 2027 von einer violetten Option (`.phase-option`) zu einem festen Hauptwettkampf (`.phase-race`, Apple Orange Solid) erhoben.
  - **Quartals-Header Q2:** Aktualisiert auf `17. April · Rureifel Trail RET22 & 12. Juni · Tschirgant Sky Run TS16`.
  - **Kalender-Zelle & Klick-Handler:** 17. April triggert nun direkt `openRaceDrawer('ret22')` und zeigt im Meta-Dock: `17. April 2027 · Rureifel Trail RET22 (22,8 km · 851 Hm D+ · Fest angemeldet) · Strecken-Track (Trace de Trail) ↗`.
  - **Apple HIG Drawer (`raceBriefings.ret22`):** Badge auf `Wettkampf: 22,8 km · 851 Hm D+` aktualisiert; Status: `Fest angemeldet am 11.11.2026`.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Rureifel Trail RET22 Strecken-Track & Briefing integriert (v11.11 / State 11.11):**
  - **Offizieller Strecken-Track:** [`https://tracedetrail.fr/fr/trace/275720`](https://tracedetrail.fr/fr/trace/275720) (Trace de Trail #275720: 22,8 km · 851 Hm D+ / 852 Hm D-) im System hinterlegt.
  - **Meta-Dock & Klick-Handler (17. April 2027):** Direkte Verlinkung von Anmelde-Portal (`rureifel-trail.com`), Strecken-Track (`tracedetrail.fr`) sowie Aufruf des Apple HIG Slide-Over Drawers (`openRaceDrawer('ret22')`).
  - **Apple HIG Drawer Briefing:** Spezifische Sektionen für RET22 (Eckdaten, Steigungsdichte 36–45 Hm/km, Uphills Burgberg/Waldkapelle, Pflichtausrüstung, Anmeldetermin 11.11. 00:00 Uhr) in `raceBriefings.ret22` hinterlegt.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **48. SFD Martinslauf 10k Realdaten eingepflegt (v11.10 / State 11.10):**
  - **Rennergebnis (08.11.2026):** 10,0 km in **58:25 min Netto** (Brutto 59:04 min / 39s Startverzögerung im Pulk); Pace **5:50 min/km**; Ø Herzfrequenz **151 bpm** (Max **166 bpm**); Leistung **Ø 346 W** (Max 441 W); Schrittfrequenz **Ø 156 spm** (Max 167 spm); Training Effect **5,0 Aerob / 0,2 Anaerob**; Höhenmeter 10 Hm.
  - **Vergleich 2025 vs. 2026:** Verbesserung um **-1:02 min** gegenüber dem Martinslauf 2025 (59:27 min @ 5:55 min/km). Ohne den Verpflegungsstopp bei KM 6 (~15s) lag die reine Bewegungs-Pace bei 5:47–5:48 min/km (Soll-Pace Sub 58 exakt getroffen).
  - **Persistenz:** Fest in `defaultInitialRuns` (`app.js`), `seedDefaultRuns` (`index.html`) und `preview_jahres_dashboard.html` hinterlegt, nach `dist/` gespiegelt und in `localStorage` verankert.

- **Mobile Log-Sheet Dauer-Eingabe (v11.09 / State 11.09):**
  - **Problembehebung:** Das Input-Feld für die Dauer war zuvor auf `type="number"` beschränkt, wodurch weder Doppelpunkte (`:`) noch Dezimaltrennzeichen eingegeben werden konnten und Sekunden abgeschnitten wurden.
  - **Präzise Zeiterfassung:** Das Feld akzeptiert nun `MM:SS` (z. B. `57:42` oder `00:00`), `HH:MM:SS` (z. B. `1:15:30`), Dezimalwerte (`57.42` / `57,42`) sowie reine Minuten (`58`).
  - **Sekundengenaue Pace-Berechnung:** `paceFrom` rechnet nun exakt auf Sekundenbasis herunter, wodurch die Pace bei krummen Zeiten (z. B. 10 km in 57:45 min -> 5:47 min/km) fehlerfrei ermittelt wird.
  - **Kompakte Darstellung:** Bereits geloggte Einheiten zeigen in der Liste und in den Karten präzise `57:42 min` (bzw. `1:15:30 h`) statt pauschal gerundeter Ganzzahlen.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Martinslauf 10k: Renn-Anweisung & Wetterkalibrierung (v11.08 / State 11.08):**
  - **Mobile Log-Sheet (`openSheet`):** Das Sonntags-Modal (08.11) zeigt nun direkt auf dem Smartphone neben Distanz, Startzeit und Sub 58:00 Zielzeit die konkreten Rennbedingungen (7–9 °C, trocken, 10 km/h Wind) sowie die exakte Renntaktik und Bekleidungsempfehlung (Brustschutz: Windweste nur mit offenem Mesh-Rücken zwecks Thermoregulation oder Baselayer; KM 0–3 strikt < 118 bpm VT1; Windschatten am See; Endbeschleunigung ab KM 7).
  - **Slide-Over Drawer & Wochenfokus:** `raceBriefings.martinslauf` und `weeksData[45].summary` mit den kalibrierten Wetterdaten synchronisiert.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Wochen-Reiter bereinigt (v11.07 / State 11.07):**
  - **Segmented Control (`.week-pill-selector`):** Reine Trainingswochen (KW 46, KW 47, KW 48) zeigen nun minimalistisch ausschließlich die Kennzeichnung `KW XX` (ohne Phasenuntertitel wie `Post-Race`, `Aufbau I`, `Peak 38k`).
  - **Wettkampfwochen unberührt:** Wettkampfwochen behalten ihre Orange-Auszeichnung und den Rennnamen (`KW 45 Martinslauf` und `KW 49 7G-HM`).
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Saison-Dashboard Default-Quartal auf Januar 2027 kalibriert (v11.06 / State 11.06):**
  - **Problembehebung:** Die Initialisierungsfunktion `getCurrentQuarterNum()` rechnete zuvor strikt `Math.floor(m / 3)` auf Basis des heutigen Monats November 2026 (`m = 10`), wodurch das Saison-Dashboard 2027 fälschlicherweise in Q4 (Okt – Dez 2027) mit November 2027 startete.
  - **Kalibrierung:** Vor und bis einschließlich Beginn der Saison 2027 (`now.getFullYear() < 2027`) öffnet das Saison-Dashboard standardmäßig immer im **1. Quartal (Januar – März 2027)** mit **Januar 2027**. Ab Erreichen der Saison 2027 steuert die Monatsdynamik regulär durch die Quartale (Q1 bis März, Q2 ab April, etc.).
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Mobile Vertikales Spacing final um 2% gestrafft (v11.05 / State 11.05):**
  - **Tageskarten (`.m-row`):** Min-Height präzise von 60px auf **58px** reduziert, Innenabstand auf `0.52rem 0.85rem` austariert, Spaltenbreite links 54px, Eckenradius 14px.
  - **Typografie feinkalibriert:** Distanzwerte (`.m-num`) 1.48rem, Aktivitäten (`.m-word`) 1.08rem, Sub-Copy (`.m-tag`) 0.94rem, Tagesdatum 0.96rem, Chevrons 1.18rem.
  - **Listenrhythmus (`.m-list`):** Kartenabstand auf **7px** gestrafft (vorher 8px).
  - **Header & Progress:** Stepper-Buttons 42px, Titel 1.18rem; Progress-Box mit `0.60rem 0.95rem` Innenabstand und 4px Balkenhöhe.
  - **Sync-Pille (`.m-sync-wrap`):** Gestraffter vertikaler Abstand (`margin: 1.5rem 0 1.0rem`), Button-Höhe 42px mit `0.52rem 1.35rem` Padding.
  - **Body Padding Mobile:** `padding: max(10px, env(safe-area-inset-top)) 12px max(20px, env(safe-area-inset-bottom))`.
  - Vollständig synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Mobile Vertikales Spacing feinkalibriert (v11.04 / State 11.04):**
  - Vorherige Zwischenstufe: Min-Height 60px, Gap 8px.

- **Wochenkalender-Header bereinigt (v11.01 / State 11.01):**
  - Die redundante Benchmark-Pille (`.week-benchmark-pill` / `#currentWeekBenchmark`, z. B. `SUB 58:00 · 5:48 min/km · Start 11:45 Uhr`) wurde aus dem Desktop-Wochenkalender-Header (`.calendar-header`) entfernt.
  - Sämtliche Renn- und Benchmark-Informationen sind bereits in den Sonntag-Tageskarten (`mainDaysGrid`) sowie im Wochenfokus-Text enthalten; die Kopfzeile zeigt nun sauber und ruhig nur noch die `.week-headline`.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

**Der Code- und Architekturstand ist hiermit offiziell eingefroren (Release Freeze / Golden Master).**  
Sämtliche Komponenten, Datenmodelle, Ansichten (Desktop, Mobile, Drawer, Sync) und Dokumente sind 100% konsistent, synchronisiert und im Workspace sowie im GitHub-Repository gesichert.

### 🎯 Kern-Features & SSOT-Architektur im Überblick

1. **Saison-Dashboard 2027 (`index.html` & `dist/index.html`):**
   - **3-Monats-Quartalskalender:** Zeigt synchronisierte Trainingsphasen, Hauptwettkämpfe (Orange), Trainingsläufe (Lila gestrichelt mit direkten Anmeldelinks) und Urlaube/Reisen (Gelbe Schraffur).
   - **Meta-Dock mit integriertem Reise-Toggle:** Der Button `[ • Reisen ]` (`#travelMasterBtn`) sitzt rechtsbündig direkt im Meta-Dock (`#quarterMetaStrip`).
     - **Keine Icons:** Reines Apple-Glass-Pill-Design mit Status-Dot und Typografie.
     - **Farbsynchronität:** Nutzt strikt **Apple Yellow (`#FFD60A`)**, exakt synchron zur gelben Schraffur im Kalender.
     - **Ausrichtung:** Textzeile (`#quarterKeyEvent`) bleibt über symmetrisches Innenpadding (`0.65rem 100px`) zentriert.
   - **Dynamische Initialisierung:** Öffnet beim Laden immer direkt im aktuellen Quartal (`getCurrentQuarterNum`).

2. **Apple HIG Slide-Over Drawer (Wettkampf-Briefings):**
   - **Header:** Schlank ohne redundante Tag-Pillen; Schließen-Button (`✕`) rechtsbündig.
   - **Wettkampf-Action-Buttons:**
     - **Drachenlauf:** Ausschreibung & Komoot-Route; 2026er kalibrierte Zielzeit (3:50–4:05 h, Sub 4:00 h) & Split-Korridor; bereinigte Sektion `Verpflegung & Versorgung`.
     - **TS16:** Offizielle Ausschreibung & verlinktes Strecken- und Höhenprofil PDF (`de-tschirgantskyrun-ts16.pdf`).
     - **Belgenbachtrail:** Offizielle Anmeldung & integrierter [Peak Flow Rennrechner](https://www.peak-flow.app/?rennen=79ad147d-c935-4c51-a356-6efd4af7edff).
     - **Martinslauf & 7G-HM:** Spezifische Pacing-Tabellen, Profile und Logistik.

3. **Mobile Wochenansicht (≤ 600px):**
   - Direkte, ergonomische Anzeige der aktuellen Woche (`getCurrentTrainingKw`).
   - Gestraffte einzeilige Fokus-Texte (`.week-summary-text`).
   - Am Ende der Wochenliste sitzt die elegante Apple-Pille mit AirDrop-Symbol und Beschriftung `Sync`.

4. **Cloudless Peer-to-Peer Sync (AirDrop & LocalStorage):**
   - Export/Import via nativem Web Share API (AirDrop JSON-Datei an MacBook) oder manuellem Drag & Drop.
   - Gemeinsamer Speicher-Key `drachenlauf_runs` identisch zwischen Dashboard und Detailansichten.

- **Reisen-Toggle im Meta-Dock korrigiert & bereinigt (v10.15 / State 10.15):**
  - **Keine Icons:** Das unpassende Flugzeug-Icon wurde vollständig entfernt; die App verwendet im Kalender keine Icons, der Button besteht rein aus Status-Punkt und Typografie (`[ • Reisen ]`).
  - **Farbliche Synchronität mit Kalender:** Das deplatzierte Cyan wurde komplett entfernt. Der Button nutzt strikt **Apple Yellow (`#FFD60A` / `#FFF3C4`)**, exakt synchron zur gelben Schraffur und Umrandung der Reisezeiträume im Kalender.
  - **Design & Material:** Ruhiges Apple Glass (`background: rgba(255, 255, 255, 0.06)`, `border: 1px solid rgba(255, 255, 255, 0.14)`), bei Aktivierung sanftes Gelbgold (`rgba(255, 214, 10, 0.15)` / `border: 1px solid rgba(255, 214, 10, 0.50)`).
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Belgenbach Race Drawer: Peak Flow Rennrechner verlinkt (v10.13 / State 10.13):**
  - Tool-Link `https://www.peak-flow.app/?rennen=79ad147d-c935-4c51-a356-6efd4af7edff` eingebunden:
    - Als zweiter Hero-Action-Button: `[ Peak Flow Rennstrategie ↗ ]` (`routeUrl` & `routeLabel`).
    - Als direkter Textlink in der Sektion „Pacing- & Rennstrategie“.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **TS16 Race Drawer: Offizielles Strecken- und Höhenprofil PDF integriert (v10.12 / State 10.12):**
  - PDF-Link `https://tschirgant-sky.run/wp-content/uploads/2025/06/de-tschirgantskyrun-ts16.pdf` eingebunden:
    - Als primärer Strecken-Action-Button im Drawer-Hero: `[ Streckenplan & Profil (PDF) ↗ ]` (`routeUrl` & `routeLabel`).
    - Als direkter Textlink in der Sektion „Rennstrategie & Streckenprofil“.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Reisen-Toggle im Meta-Dock integriert (Variante A, v10.11 / State 10.11):**
  - Die separate, isolierte Leiste `#seasonTravelBar` unter dem Kalender wurde vollständig entfernt.
  - Der `[ • Reisen ]`-Button (`#travelMasterBtn`) sitzt nun rechtsbündig direkt innerhalb der Dock-Leiste (`#quarterMetaStrip`).
  - Der Event-Text (`#quarterKeyEvent`) bleibt über symmetrisches Innenpadding (`0.65rem 95px`) exakt mittig im Kalender zentriert; kein Überlappen bei langen Texten.
  - Responsive Fallback: Unter 860px bricht der Dock flexibel um.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Drachenlauf Race Drawer: Redundante Ausrüstungs-Zeile entfernt (v10.10 / State 10.10):**
  - Die Zeile `Ausrüstung: Tiefes Stollenprofil Pflicht` wurde entfernt; die Sektion ist nun auf `Verpflegung & Versorgung` (`2 × 500 ml Malto · 6 Strecken-VPs (Bananen ab KM 11, Cola)`) fokussiert.
  - Synchronisiert in allen HTML-Views und `dist/`.

- **Mobile Sync Button gestrafft (AirDrop-Symbol + „Sync“, v10.09 / State 10.09):**
  - Der mobile Sync-Button am Ende der Wochenansicht wurde von der langen Bezeichnung `An MacBook senden (AirDrop)` auf eine zentrierte, elegante Apple-HIG-Pille mit AirDrop-Symbol und Beschriftung `Sync` verkürzt.
  - Button-Styling: `display: inline-flex`, zentriert in `.m-sync-wrap`, `border-radius: 999px`, kompaktes Padding.
  - Anleitung im Desktop-Sync-Modal entsprechend angepasst.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Race Drawer: Redundante Kopf-Pille entfernt (v10.08 / State 10.08):**
  - Die überflüssige obere Tag-Pille (`WETTKAMPF-BRIEFING · XX KM` / `.race-drawer-tag`) wurde aus dem Race Drawer Header vollständig entfernt.
  - Der Header schließt nun bündig mit dem Close-Button (`✕`) rechts ab (`justify-content: flex-end`).
  - Bereinigt in `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Drachenlauf Race Drawer: Kalibrierte 2026er Zielzeit & Rennkorridor integriert (v10.07 / State 10.07):**
  - **Target-Pill:** Auf `Zielzeit 3:50–4:05 h (Sub 4:00 h) · 1.250 Hm` kalibriert (einheitlich mit Belgenbach und Martinslauf).
  - **Sektion „Zielzeit & Rennkorridor (2026er Kalibrierung)“:** Als oberste Sektion im Drawer platziert:
    - Zielkorridor: `3:50:00 – 4:05:00 Std. (Zielkorridor Sub 4:00 h)`
    - Kalibrierte Durchgangszeiten: `KM 5 @ 0:45 h · KM 11 @ 1:38 h · KM 18,5 @ 2:45 h · KM 23,3 @ 3:30 h (Referenz Probedrachen 18k / 710 Hm in 03:02:59 h)`.
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Drachenlauf Race Drawer gestrafft (Eckdaten & 7-Gipfel entfernt, v10.06 / State 10.06):**
  - Die redundanten Sektionen „Eckdaten“ (Startort, Distanz, Höhenmeter, Terrain) und „Streckenverlauf (7 Gipfel)“ wurden aus dem Drachenlauf-Modal-Drawer entfernt.
  - Der Drawer fokussiert nun direkt auf die sportlich entscheidenden Blöcke:
    - **Pacing & Herzfrequenz** (KM 0–16, KM 16–19 Drachenfels, KM 19–23,3 Petersberg, KM 23,3–26 Zielabstieg)
    - **Versorgung & Ausrüstung** (Malto, VPs, Stollenprofil).
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Wochenfokus Sub-Copy streng einzeilig gestrafft (v10.05 / State 10.05):**
  - **Typografie & CSS:** `.week-summary-text` mit `white-space: nowrap; overflow: hidden; text-overflow: ellipsis;` ausgestattet, um Mehrzeilenumbrüche im Desktop-Wochenkalender technisch auszuschließen.
  - **Textverdichtung in `weeksData`:**
    - **KW 45:** `Frische für Martinslauf sichern. 10 km am Unterbacher See, Start 11:45 Uhr · Pacing: 5:50 ➔ 5:45 ➔ 5:35 min/km · Samstag: Ruhetag vor dem Rennen.`
    - **KW 46:** `Laktat abbauen nach dem 10er · 12.–13.11. Bei Maja zum bday · 14.11. Wandern Geseke (aerobe Basis, kein Longrun).`
    - **KW 47:** `Umfangserweiterung auf 34 km · Di 8k Hügel, Do 10k Rhein flach · Sa 16k Longrun Erkrath (+350 Hm).`
    - **KW 48:** `Schlüsselwoche vor Siebengebirgs-HM · Di 8k mit 3k HM-Renntempo · Sa 18k Key-Longrun Siebengebirge (+500 Hm).`
    - **KW 49:** `Tapering & Wettkampf · Di 6k locker, Do 4,5k Aktivierung · So 21,4 km / 360 Hm Siebengebirgs-HM (Sub 2:20 h).`
    - **KW 50:** `Vollständige Erholung nach Halbmarathon · Lockere Bewegung nach Lust und Laune vor Belgenbach-Start im Januar.`
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Statusdock-Texte gestrafft („Ziel:“ entfernt, v10.04 / State 10.04):**
  - Präfix „Ziel:“ aus allen Quartals-KeyEvents im Meta-Dock entfernt:
    - **Q1 (Jan–März):** `07. März · Belgenbachtrail (30,7 km · 941 Hm)`
    - **Q2 (Apr–Juni):** `12. Juni · Tschirgant Sky Run TS16 & Option: Rureifel Trail RET22`
    - **Q3 (Juli–Sept):** `Drachenlauf-Aufbau & Option: Trail Müllerthal`
    - **Q4 (Okt–Dez):** `24. Oktober · Drachenlauf (26,0 km · 1.250 Hm)`
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Master-Button Beschriftung auf „Reisen“ gestrafft (v10.03 / State 10.03):**
  - Der Master-Toggle-Button unter dem Saisonkalender wurde von `[ • Reisen & Termine ]` auf `[ • Reisen ]` verkürzt (maximale typografische Klarheit, Apple HIG).
  - Synchronisiert in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Dynamische Default-Initialisierung für Trainingswoche & Quartal (v10.02 / State 10.02):**
  - **Automatischer Wochen-Fokus (`getCurrentTrainingKw`):**
    - Ermittelt beim Start der Anwendung (`Trailrunning 2027`) tagesaktuell anhand des Datums (`todayPattern = DD.MM`) die aktive Trainingswoche aus `weeksData` (mit DIN/ISO 8601-Fallback).
    - Hardcodierte Initialisierung auf KW 45 entfernt: Die App öffnet im Reiter „Training“ sowie in der mobilen Wochenansicht (`.mobile-week`) immer direkt auf der aktuellen Trainingswoche.
    - Bereinigung der „Heute“-Kennzeichnung: Das statische `isToday: true` auf Dienstag 03.11. wurde entfernt; `isDayToday` hebt nun strikt den echten heutigen Wochentag hervor.
  - **Automatisches Saison-Quartal (`getCurrentQuarterNum`):**
    - Der 3-Monats-Kalender (Reiter „Saison 2027“) öffnet als Default nicht mehr starr in Q0, sondern dynamisch im Quartal des aktuellen Kalendermonats (`Math.floor(now.getMonth() / 3)`).
  - **URL-Steuerung bleibt vorrangig:** Manuelle Direktlinks via `?kw=X` oder `?tab=season&q=Y` überschreiben die automatische Erkennung gezielt für Archiv- und Analysezwecke.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Master Reise-Schalter (Variante B) & Apple-Kalender ICS-Synchronisation (v10.01 / State 10.01):**
  - **Single Master Toggle:** Die mehrspaltigen Einzel-Chips unter dem Saisonkalender wurden durch einen zentrierten, eleganten Master-Schalter `[ • Reisen & Termine ]` (`.layer-chip-btn` mit Apple Yellow Glow) ersetzt.
  - **Globale 1-Klick-Steuerung:** Ein Klick schaltet alle privaten Termine und Reisen gleichzeitig ein oder aus. Beim Navigieren durch die Quartale (Q1–Q4) bleibt der Layer-Zustand wie in Apple Kalender konsistent erhalten. Quarters ohne Reisen blenden den Schalter automatisch aus.
  - **Vollständige Realdaten-Synchronisation aus `Training_und_Reisen.ics`:**
    - *31.12.2026 – 04.01.2027:* Holland Gangelt Zoutelande (Ende in Q1 Jan 01.–04.)
    - *10.–11. April 2027:* Sing Barbershop Festival Apeldoorn (Sa–So, exakte iCal-Tage)
    - *10.–12. Mai 2027:* re:publica Berlin (Mo–Mi)
    - *05.–25. Juni 2027:* Urlaub Bergfrühsommer Imst (Standlager Camping FiNK + Sa 12.06 TS16)
    - *25.–27. Juni 2027:* Geschwistertreff Kaub am Rhein
    - *KW 46 (09.–15. Nov 2026):* 12.–13.11. Bei Maja zum bday & 14.11. Exzentersteine Geseke in die Desktop- und Mobile-Wochenübersicht (`weeksData[46]`) integriert.
  - **Interaktives Statusdock:** Klick auf einen beliebigen schraffierten Tag im Kalenderblatt zeigt sofort die genauen Reisedetails.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Sing Barbershop Festival (09.–11. April 2027) im Saisonkalender Q2 verankert (v10.00 / State 10.00):**
  - **Reise-Eintrag:** Fr 09. – So 11. April 2027 als aktiver Trip `{ id: 'barbershop', label: 'Barbershop Festival (09.–11.04.)', startDay: 9, endDay: 11, details: '09.–11. April 2027: Sing Barbershop Festival' }` in `quartersData[1].months[0]` (April).
  - **3-Spalten-Reise-Leiste & Interaktion:**
    - Erzeugt in der linken April-Spalte der Reise-Leiste den Toggle-Button `[• Barbershop Festival (09.–11.04.)]`.
    - Beim Aktivieren überlagert die gestrichelte Diagonalschraffur (`.vacation-layer`) exakt die Tage 9, 10 und 11 im April-Kalenderblatt.
    - Klick auf die Tage 9–11 oder den Button schaltet das Statusdock auf: `09.–11. April 2027: Sing Barbershop Festival`.
  - **Terminliche Einbettung:** Liegt eine Woche vor der Rennoption *Rureifel Trail RET22* (17. April 2027) und kollidiert weder mit Trainingsphasen noch mit den Juni-Trips (*Bergurlaub* 05.–25.06. / *Geschwister Kaub* 25.–27.06.).
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Rureifel Trail RET22 (17. April 2027) im Saisonkalender Q2 verankert (v9.99 / State 9.99):**
  - **Laufoption:** Samstag, 17. April 2027 als violett gestrichelte `.phase-option`-Zelle integriert.
  - **Meta-Dock & Klick-Handler:**
    - `Option: 17. April 2027 · Rureifel Trail RET22 (22 km · ~800 Hm · Nideggen) · <a href="https://www.rureifel-trail.com/" target="_blank" rel="noopener noreferrer" class="option-reg-link">Zur Anmeldung / Infos ↗</a>`
    - Status-Leiste für Q2 aktualisiert: `Ziel: 12. Juni · Tschirgant Sky Run TS16 & Option: 17. April · Rureifel Trail RET22`.
  - **Physiologischer Brückenschlag:** Schließt die frühere April-Lücke exakt 6 Wochen nach Belgenbach und 8 Wochen vor TS16 (36–45 Hm/km Steigungsdichte, Buntsandsteintrails Nideggen).
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Drachenlauf-Aufbau 2027 exakt ab KW 34 kalibriert (v9.98 / State 9.98):**
  - **Realdaten-Treue:** Der Drachenlauf-Block startet nun exakt wie in den 2026er Realdaten erst ab **Montag, 23. August 2027 (KW 34)**:
    - *01.–22. August (KW 31–33):* Vollständig neutral (Reiner Grundlagenerhalt & Sommerreisen in Erkrath bis 450 Hm ohne Drachenlauf-Drill).
    - *23. Aug – 05. Sep (KW 34–35):* `build-light` (8% Cyan) – Phase 2: Einstieg Höhenmeteraufbau Drachenlauf (GA1 VT1 105–118 bpm).
    - *06. Sep – 03. Okt (KW 36–39):* `build` (18% Cyan) – Phase 2/3: Spezifischer Siebengebirgsaufbau (Treppen, 7 Gipfel, Steilhänge, inkl. 11.09. UTML 21k).
    - *04.–10. Okt (KW 40):* `build-peak` (32% Cyan) – Drachenlauf Peak-Woche (Schlüssel-Longrun Siebengebirge 22–24 km · 900–1.100 Hm).
    - *11.–23. Okt (KW 41–42):* `taper` (12% Cyan) – Finales 2-Wochen-Tapering vor dem Drachenlauf (Umfang -40%, Frische sichern).
    - *24. Oktober:* `race` (Apple Orange) – 26. Drachenlauf Siebengebirge.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Entfernung des Siebengebirgs-Halbmarathons (05.12.2027) & Realdaten-Klarstellung (v9.97 / State 9.97):**
  - **Saisonkalender Q4 bereinigt:**
    - Die Option für den 05. Dezember 2027 (*25. Siebengebirgs-HM*) wurde aus `getPhase` und `onPhaseClick` vollständig entfernt. Der 5. Dezember 2027 wird als regulärer, neutraler Sonntag geführt.
  - **Realdaten-Abgleich Herbstblock 2026 (`app.js` Master-Daten):**
    - Die Periodisierung entstammt nicht allgemeinen Lehrbüchern, sondern exakt Gerhards 2026er Realdaten:
      - *Phase 1 (KW 30–33 / 20.07.–16.08.2026):* Grundlagenerhalt & Reisen (Target 30 km / 450 Hm, alle Läufe bis 500 Hm in Erkrath; London & Jurassic Coast).
      - *Phase 2 (KW 34–36 / 17.08.–06.09.2026):* Spezifischer Höhenmeteraufbau im Siebengebirge (Steigerung auf 20 km / 950 Hm bzw. 25 km / 965 Hm bei 116 bpm).
      - *Phase 3 (KW 37–39 / 07.09.–27.09.2026):* Peak & Probedrachenlauf (19 km / 710 Hm).
      - *Phase 4 (KW 40–42 / 28.09.–18.10.2026):* Tapering (Target 30 km / 400 Hm).
      - *Phase 5 (KW 43):* Drachenlauf.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Mobile Race Drawer Ergonomie & iOS Safe-Area-Integration (v9.96 / State 9.96):**
  - **Shared Architecture:** Die gestraffte Informationshierarchie (horizontale `.race-phase-card` Pacing-Karten, 7-Gipfel-Sequenz, 2×2 Eckdaten-Grid, getrennte Versorgung) wird dynamisch aus `raceBriefings` befüllt und ist auf Desktop und Mobile identisch aktiv.
  - **Mobile-spezifische Perfektion (≤ 600px):**
    - *Full-Width Layout:* `.race-drawer` öffnet vollflächig (`width: 100% !important; max-width: 100vw; left: 0; right: 0`).
    - *iOS Safe Areas:* Oben `max(1.25rem, calc(env(safe-area-inset-top) + 0.6rem))` (Freiraum unter Dynamic Island / Notch) und unten `max(2.5rem, calc(env(safe-area-inset-bottom) + 1.8rem))` (Schutz vor Home-Indicator-Kollisionen).
    - *Touch Target Schließen:* Schließen-Button `.race-drawer-close` auf 38×38px vergrößert für komfortable Daumenbedienung.
    - *Touch-optimierte Action-Buttons:* `.race-drawer-org-btn` und `.race-drawer-route-btn` mit `min-height: 42px` und zentrierter Ausrichtung.
    - *Adaptive Typografie:* Titel-Skalierung via `clamp(1.35rem, 6vw, 1.65rem)` gegen unschöne Wortumbrüche auf 375px-Bildschirmen.
    - *Momentum Scrolling:* `-webkit-overflow-scrolling: touch` für butterweiches Scrollen.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Vollständige Ganzjahres-Periodisierung 2027 mit abgestufter Intensitäts-Welle (v9.95 / State 9.95):**
  - **Konsistente monochrome Intensitäts- und Erholungs-Dramaturgie über alle 4 Quartale:**
    - **Q1 (Januar – März 2027 · Ziel Belgenbachtrail 30,7 km · 941 Hm):**
      - *06.–17. Jan (KW 1–2):* `build-light` (8% Cyan) – Re-Aktivierung & sanfte Basis (GA1 VT1 105–118 bpm).
      - *18. Jan – 14. Feb (KW 3–6):* `build` (18% Cyan) – Spezifischer Aufbau (Erkrath 350–450 Hm).
      - *15.–21. Feb (KW 7):* `build-peak` (32% Cyan) – Peak-Woche Schlüsseltraining (20–22 km Trail).
      - *22. Feb – 06. März (KW 8–9):* `taper` (12% Cyan) – Tapering vor Belgenbach (Umfang -40%, Frische sichern).
      - *07. März:* `race` (Apple Orange) – Belgenbachtrail.
      - *08.–14. März (Post-Race W1):* `rekom-acute` (28% Green) – Akute Reparatur & ZNS-Ruhe.
      - *15.–21. März (Post-Race W2):* `rekom-light` (8% Green) – Aktive Erholung & Übergangstrabs.
      - *22.–31. März:* Neutraler Basiszustand.
    - **Q2 (April – Juni 2027 · Ziel Tschirgant Sky Run TS16 · 16,9 km · ~850 Hm):**
      - *01.–18. Apr:* Neutral (Frühjahrs-Basis & passive Erholung).
      - *19. Apr – 02. Mai (KW 16–17):* `build-light` (8% Cyan) – Frühjahrs-Reaktivierung & GA1-Umfangseinstieg.
      - *03.–23. Mai (KW 18–20):* `build` (18% Cyan) – Spezifischer Bergaufbau TS16 (Höhenmeter-Gewöhnung 400–600 Hm, Kraftausdauer).
      - *24.–30. Mai (KW 21):* `build-peak` (32% Cyan) – Peak-Woche TS16 (spezifische Hangsimulation & exzentrische Bergab-Bremskraft).
      - *31. Mai – 11. Juni (KW 22–23):* `taper` (12% Cyan) – Tapering & Frische vor TS16 (inkl. Standlager Camping FiNK Imst ab 05.06.).
      - *12. Juni:* `race` (Apple Orange) – Tschirgant Sky Run TS16.
      - *13.–20. Juni (Post-Race W1):* `rekom-acute` (28% Green) – Akute alpine Erholung im Standlager Camping FiNK Imst (Null Laufbelastung, Familienwandern).
      - *21.–27. Juni (Post-Race W2):* `rekom-light` (8% Green) – Aktive Erholung Kaub am Rhein (lockere GA1-Flachtrabs).
      - *28.–30. Juni:* Neutraler Quartalsausklang.
    - **Q3 (Juli – September 2027 · Drachenlauf-Fundament & Vorbereitung):**
      - *01. Juli – 08. Aug:* Neutral (Sommerpause & freie Grundlagenerhaltung VT1).
      - *09.–29. Aug (KW 32–34):* `build-light` (8% Cyan) – Sommer-Basis & sanfter Wiedereinstieg vor dem Drachenlauf-Zyklus.
      - *30. Aug – 30. Sep (KW 35–39):* `build` (18% Cyan) – Spezifischer Siebengebirgs-Aufbau (Treppen, Steilhänge, 7-Gipfel-Simulation).
      - *11. September:* `option` (gestrichelt) – Vorbereitungslauf Ultra Trail Müllerthal (21 km · ~600 Hm).
    - **Q4 (Oktober – Dezember 2027 · Saison-Hauptziel Drachenlauf 26,0 km · 1.250 Hm · 7 Gipfel):**
      - *01.–03. Okt:* `build` (18% Cyan) – Abschluss spezifischer Aufbau.
      - *04.–10. Okt (KW 40):* `build-peak` (32% Cyan) – Drachenlauf Peak-Woche (Schlüssel-Longrun Siebengebirge 22–24 km · 900–1.100 Hm).
      - *11.–23. Okt (KW 41–42):* `taper` (12% Cyan) – Finales 2-Wochen-Tapering vor dem Drachenlauf (Umfang -40%, Beine lockern, ZNS entlasten).
      - *24. Oktober:* `race` (Apple Orange) – 26. Drachenlauf Siebengebirge.
      - *25.–31. Okt (Post-Race W1):* `rekom-acute` (28% Green) – Akute Quadrizeps-Reparatur nach 1.250 Hm, ZNS-Ruhe.
      - *01.–06. Nov (Post-Race W2):* `rekom-light` (8% Green) – Aktiver Übergang & sanfte GA1-Lockertrabs.
      - *07. November:* `option` (gestrichelt) – Option 49. SFD Martinslauf 5,8k Seerunde Unterbacher See.
      - *08.–30. Nov:* Neutral (Saisonpause & regenerative Basis).
      - *05. Dezember:* `option` (gestrichelt) – Option 25. Siebengebirgs-HM 21,4k.
      - *06.–31. Dez:* Neutral (Winterruhe & Jahresausklang).
  - **Kontextsensitive Statusdock-Führung (`onPhaseClick`):** Klick auf jeden einzelnen Tag des Jahres liefert exakte physiologische Kontextinformationen (Spezifik, Pulskorridor GA1 VT1 105–118 bpm, Belastungssteuerung) ohne Phrasen.
  - **Synchronisiert:** In `tokens.css`, `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Gestufte Periodisierungs-Welle für den Q1-Aufbau & Post-Race-Regeneration (v9.94 / State 9.94):**
  - **Monochrome Intensitäts-Gradienten statt statischer Monoblöcke:**
    - *Phase 1 · Re-Aktivierung (KW 1–2 / 06.–17. Jan):* `.phase-build-light` (8% Cyan-Deckkraft, sanfter Einstieg nach Jahreswechsel, Fokus GA1 VT1 105–118 bpm).
    - *Phase 2 · Spezifischer Aufbau (KW 3–6 / 18. Jan – 14. Feb):* `.phase-build` (18% Cyan-Deckkraft, Erkrath-Longruns 350–450 Hm, neuromuskuläre Bergauf-Spezifik).
    - *Phase 3 · Peak-Woche (KW 7 / 15.–21. Feb):* `.phase-build-peak` (32% Cyan-Deckkraft mit markanterem Rand, Schlüsseltraining 20–22 km Trail, maximale Spezifik).
    - *Phase 4 · Tapering (KW 8–9 / 22. Feb – 06. März):* `.phase-taper` (12% Cyan-Deckkraft, geplante Entlastung: Umfang -40%, kurze Reize zur Erhaltung des Muskeltonus).
    - *Hauptwettkampf (07. März):* `.phase-race` (Belgenbachtrail 30,7 km · 941 Hm, Apple Orange mit Signal-Glow).
    - *Post-Race Woche 1 (08.–14. März):* `.phase-rekom-acute` (28% Apple Green, akute muskuläre Reparatur, ZNS-Ruhe, Null Trainingsbelastung).
    - *Post-Race Woche 2 (15.–21. März):* `.phase-rekom-light` (8% Apple Green, sanftes Ausklingen, erste kurze GA1-Lockertrabs im Flachen).
    - *Ab 22. März:* Neutraler Zustand vor Beginn des Frühjahrszyklus.
  - **Perfekte Balkengeometrie (`bar-start` / `bar-end`):**
    - Nahtlose Verbindung bei identischer Phase; automatische Kantenabrundung bei Phasenübergängen und Wochenenden.
  - **Synchronisiert:** In `tokens.css`, `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Rennphasen-Layout & ergonomische Drawer-Hierarchie (v9.93 / State 9.93):**
  - **Perfekte Passung für die 600px Drawer-Breite:**
    - *01 · Header:* Titel, Datum, Ziel-Pill `SAISON-HAUPTZIEL · 26 KM · 1.250 HM · 7 GIPFEL`, `Ausschreibung ↗` & `Komoot-Route ↗` kompakt als Hero-Buttons ohne Dopplung im Text.
    - *02 · Eckdaten (2 Spalten × 2 Zeilen):* `Startort` (Thomasberg), `Distanz` (26,0 km), `Höhenmeter` (1.250 Hm), `Terrain` (Trails, Stufen, Schotter).
    - *03 · Strecke:* Kompakte Gipfel-Sequenz mit dezenten Apple-Cyan-Wegweisern (`Großer Ölberg › Löwenburg › Schallenberg › Geisberg › Jungfernhardt › Drachenfels › Petersberg`).
    - *04 · Pacing & Herzfrequenz (Rennphasen-Ansicht statt Tabelle):* 4 horizontale `.race-phase-card`-Elemente. Herzfrequenz als prominenter visueller Anker rechts (`120–125 bpm`, `130–135 bpm`, `Deckel 140`, `< 130 bpm`), Taktik darunter ohne Zeilenkollision. Redundante Strategie-Zusammenfassung eliminiert.
    - *05 · Versorgung & Ausrüstung (2 kompakte Zeilen):* Versorgung (Malto & 6 VPs) und Ausrüstung (Stollenprofil-Pflicht) sauber getrennt ohne Fließtext.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Drachenlauf Briefing-Card radikal gestrafft (v9.92 / State 9.92):**
  - **Fokussierung auf echten Briefing-Standard ohne Redundanzen:**
    - *Header:* Tag `WETTKAMPF-BRIEFING · 26 KM`, Ziel-Pill `SAISON-HAUPTZIEL · 26 KM · 1.250 HM · 7 GIPFEL`.
    - *Aktions-Buttons:* Ausschreibung (`Ausschreibung ↗`) und Komoot-Route (`Komoot-Route ↗`) exklusiv oben im Hero-Bereich (keine doppelte Verlinkung im Textkörper).
    - *Eckdaten:* 3-zeilig linksbündig (Start: Thomasberg / Strecke: 26,0 km · 1.250 Hm · 7 Gipfel / Terrain: Trails, Stufen, Schotter).
    - *Streckenverlauf:* Rein auf die 7 Gipfel begrenzt (`Großer Ölberg · Löwenburg · Schallenberg · Geisberg · Jungfernhardt · Drachenfels · Petersberg`).
    - *Pacing & HF:* 3 Spalten (Abschnitt, Taktik, HF). Kein starres Pace-Korsett im Zielabstieg (`Zielabstieg · kontrolliert rollen` bei `< 130 bpm`); Verzicht auf Fachjargon (`bergab entlasten` statt `Downhill Flush`).
    - *Strategie:* 3-Phasen-Kernsatz (Glykogen sichern, Petersberg investieren, kontrolliert ins Ziel).
    - *Verpflegung & Ausrüstung:* Auf 4 Kernzeilen (Flüssigkeit, Verpflegung, VPs, Schuhe) formatiert.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Option Dolomiti Trail (03.07.2027) aus Saisonkalender entfernt (v9.91 / State 9.91):**
  - **Saisonkalender Q3 (Juli – Sept 2027):**
    - Die gestrichelte Laufoption für den 03. Juli 2027 (*Primiero Dolomiti Marathon*) wurde aus der Phasen-Logik (`getPhase`) und dem Klick-Handler (`onPhaseClick`) entfernt.
    - Der 3. Juli wird als regulärer Samstag/Sommertag ohne Wettkampfoption geführt.
    - Die einzige verbleibende September-Option in Q3 ist der **11. September 2027** (*Ultra Trail Müllerthal 21 km*).
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, gespiegelt nach `dist/`.

- **Belgenbachtrail Direkt-Anmeldelink via race result (v9.90 / State 9.90):**
  - **Offizielle Registrierungs-URL aktualisiert:**
    - Ersetzt bisherige Homepage-URL durch den direkten Anmeldelink: `https://my.raceresult.com/417090/registration`.
    - Im Wettkampf-Briefing Drawer (`raceBriefings.belgenbach.organizerUrl`) als **`Offizielle Anmeldung · my.raceresult.com ↗`** hinterlegt.
    - In der interaktiven Monatsziel-Zeile des Saisonkalenders Q1 (Klick auf 07. März 2027) ebenfalls mit klickbarem Direktlink (`Zur Anmeldung ↗`) versehen.
  - **Synchronisiert:** Gespiegelt nach `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html` und `dist/`.

- **Drachenlauf Komoot-Route im Detail-Drawer verlinkt (v9.89 / State 9.89):**
  - **Direkte Verknüpfung der offiziellen Komoot-Tour (26 km · 1.250 Hm · Königswinter):**
    - Komoot-Tour-URL: `https://www.komoot.com/de-de/tour/1882550924?share_token=aKlmkGGP9QBKIGBYNofjmXhqYJ5YwPvvoWl2QgWkmoCSU36YTz&ref=wtd&t_s=referral&t_cid=route_share&t_ref_username=5238953605179`.
    - Im Header des Detail-Drawers (`#raceDrawer`) neben der Ausschreibung ein cyanfarbener Aktions-Button **`Komoot Strecken-Route ↗`** (`.race-drawer-route-btn`) integriert.
    - Im Drawer-Inhalt eine eigene Sektion *Streckenverlauf & Komoot-Tour* mit Inline-Link ergänzt.
    - Vollständiges Briefing für den Drachenlauf geschärft: 4 Eckdaten, Streckenabschnitt-Übersicht (7 Gipfel), 4-stufige Pacing-Matrix (KM 0–16 @ 120–125 bpm, Drachenfels & Petersberg Freigabe 130–135 bpm, Zielabstieg Easy Rolling) und Verpflegung/Ausrüstung.
    - In `app.js` (Workout Details Modal) den Komoot-Link parallel hinterlegt.
  - **Synchronisiert:** Gespiegelt nach `dist/`.

- **Minimalistisches Apple-Orange App-Icon & Manifest (v9.88 / State 9.88):**
  - **Neues PWA- & iOS-Home-Screen-Icon:**
    - `apple-touch-icon.png` (512 × 512 px) vollständig neu generiert.
    - Tiefschwarzer Obsidian-Canvas (`#0B0B10`) mit zentriertem, randscharf antialiastem Punkt im Apple-Orange-Ton (`#FF9F0A`).
    - Auf dem iPhone-Display bildet die native Squircle-Maske einen edlen, minimalistischen App-Auftritt (entsprechend Swiss Design & Apple HIG).
  - **Manifest & Titel:** `manifest.json` auf `Trailrunning 2027` (Short Name: `Coach`) und 512px Icon-Größe angepasst. Titel in `index.html` und `preview_jahres_dashboard.html` synchronisiert.
  - **Synchronisiert:** Gespiegelt nach `dist/`.

- **Repository- & URL-Umstellung auf `trailrunning` (v9.87 / State 9.87):**
  - **Erfolgreiche Umbenennung auf GitHub:**
    - GitHub Repository umbenannt in `trailrunning`.
    - Neue Live Web Application URL: **`https://gerryagainagain.github.io/trailrunning/`**.
    - Durch `index.html` als Einstiegspunkt öffnet der Aufruf ohne Unterpfad direkt das Master Dashboard.
    - Lokale Git Remote Origin URL erfolgreich umgestellt auf `git@github.com:Gerryagainagain/trailrunning.git`.
    - SSH-Authentifizierung via Port 443 mit `IdentityFile ~/.ssh/id_ed25519` fest in SSH-Konfiguration verankert und Verbindung verifiziert.

- **Crawler- & Suchmaschinen-Schutz (v9.86 / State 9.86):**
  - **Umfassender Schutz vor Web-Crawlern, Suchmaschinen & KI-Scrapern verifiziert und gehärtet:**
    1. *`robots.txt` (Root & `dist/`):* Sperrt universal alle Crawler (`User-agent: * / Disallow: /`) und blockt namentlich alle bekannten KI- & LLM-Scraper (GPTBot, ChatGPT-User, Google-Extended, GoogleOther, ClaudeBot, Claude-Web, Meta, Applebot-Extended, PerplexityBot, Bytespider, Cohere etc.).
    2. *HTML-Meta-Tags:* In `index.html`, `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html` und `preview_2wochen.html` wurden `<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">` und `<meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">` nachgerüstet (wie bereits in `archive_drachenlauf_index.html` und `strategie.html`). Verhindert URL-Indexierung, Snippet-Generierung und Cache-Archivierung in Suchmaschinen.
    3. *Auth Gate:* Zusätzliche Barriere im DOM durch das Passwort-Modal (`#authGateModal`).
  - **Synchronisiert:** Gespiegelt nach `dist/`.

- **Martinslauf Wetter-, Windchill- & Renntaktik-Synchronisation (v9.85 / State 9.85):**
  - **Reale Wetterprognose für Sonntag, 08. November 2026 (Start 11:45 Uhr) eingepflegt:**
    - *Temperatur:* 10 °C (physiologisches Thermoregulations-Optimum, minimale kardiovaskuläre Drift).
    - *Wind & Böen:* 10 km/h Grundwind, Böen bis 19 km/h (~5,3 m/s) am Unterbacher See.
    - *Windchill:* An offenen Seeufer-Passagen gefühlt wie ca. 7–8 °C.
  - **Physiologische & taktische Konsequenz:**
    - Bei 19 km/h Gegenwind kein stures Forcieren der 5:48 min/km GPS-Pace (vermeidet anaerobe Laktatanreicherung vor KM 7). Striktes Einordnen im Läuferfeld zur Windschattennutzung (4–8 % Kraftersparnis).
    - Pulsdeckel (< 118 bpm KM 0–3, 120–125 bpm KM 3–7) hat strikten Vorrang vor der momentanen Geschwindigkeit.
  - **Bekleidungsempfehlung im Race Briefing:**
    - Kurz/Kurz oder Shirt/dünnes Longsleeve. Leichtes Frösteln am Start (11:35–11:45 Uhr) ist das physiologische Soll. Optionale dünne Handschuhe für die ersten 2–3 km.
  - **Synchronisiert:** Eingepflegt in `raceBriefings.martinslauf` in `index.html` und `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **System & Design Freeze (v9.84 / State 9.84):**
  - **Vollständiger System-Audit & Produktions-Freeze erfolgreich abgeschlossen:**
    1. *Design- & UI-Integrität:* Strikte Einhaltung des Swiss Design Standards (keinerlei Schmuck-Icons oder Emojis in Schaltern, Statusdocks oder Buttons; ausschließlich funktionale Typografie und dezente Status-Dots).
    2. *Saison- & Quartalskalender:* 
       - Pager führt direkt Kalenderspannen (`Jan – März 2027`, `Apr – Juni 2027`, `Juli – Sept 2027`, `Okt – Dez 2027`).
       - Zielzeile ist zentrierter horizontaler Anker direkt unter der 3-Monats-Matrix.
       - Reiseliste (`.season-month-cols-grid`) fluchtet im 3-Spalten-Raster linksbündig exakt unter dem jeweiligen Kalendermonat (Q1: Januar Zoutelande; Q2: Juni Bergurlaub & Geschwister Kaub; Q3/Q4 ohne Reisen automatisch geschlossen).
       - Option Trail Côte d’Opale (05.09.2027) vollständig entfernt; 11.09.2027 (UTML Müllerthal) bleibt als gesetzte September-Option erhalten.
    3. *Race Drawer (Wettkampf-Briefing):*
       - Desktop-Dimensionierung auf `clamp(460px, 35vw, 540px)` mit `1.75rem` Innenpadding entzerrt.
       - 3-spaltige Pacing- und Herzfrequenzmatrix sowie geschärfte Briefing-Texte für den Martinslauf (10k) fehlerfrei gerendert.
    4. *Deployment & Synchronisation:* 
       - `index.html` und `dist/index.html` zu 100 % identisch.
       - `preview_jahres_dashboard.html` und `dist/preview_jahres_dashboard.html` zu 100 % identisch.
       - `app.js`, `styles.css`, `tokens.css` synchron in Quellverzeichnis und `dist/`.
       - Arbeitsbaum sauber, lokaler Stand vollständig mit GitHub Remote (`origin/main`) synchronisiert.
    5. *Aktueller physiologischer Athletenstatus (Stand 04.11.2026):*
       - Gestern (03.11.): 5,5 km GA1 @ Ø 117 bpm (40 min / 10 Hm) sauber an der VT1-Sprechgrenze absolviert.
       - Heute Morgen (04.11.): Parasympathischer Erholungs-Rebound bestätigt (nächtliche HFV springt von 41 ms Wochentiefstwert auf 51 ms Wochenhöchstwert; Sleep Score 86).
       - Nächste Schritte KW 45: Mi 04.11. Passiv schonen, Do 05.11. 4,0 km Aktivierung (< 115 bpm), Fr/Sa Chill & Vorbereitung, So 08.11. Martinslauf 10k (Sub 58:00, 5:48 min/km).

- **Dolomiten-Standortoptionen für Sommerurlaub 2027 hinterlegt (v9.83):**
  - Für den zweiten Teil des 21-Tage-Bogens (nach dem TS16 in Imst) wurden zwei passende Dolomiten-Kandidaten für Naturcamping, moderate Höhe und Seilbahn-Höhenwandern (T2, schwindelfrei) evaluiert und in Sektion 4.C2 hinterlegt:
    1. *Hochpustertal (Camping Toblacher See, 1.200 m):* Natursee, ebener Talradweg auf alter Bahntrasse für GA1-Lockerungsläufe (105–115 bpm), Gondelbahnen auf Helm (2.050 m) und Haunold (1.500 m).
    2. *Seiser Alm / Schlern (Camping Seiser Alm, Völs, 880 m):* Ruhig nahe Völser Weiher, Europas größte Hochalm (1.680–2.000 m, Seilbahn ab Seis) mit sanften Almwegen ohne Steilabbrüche.

- **Laufoption Trail Côte d’Opale (05.09.2027) entfernt (v9.74 / State 9.82):**
  - **Saisonkalender Q3 (Juli – Sept 2027):**
    - Die Option für den 05. September 2027 (*Trail Côte d’Opale 24 km*) wurde aus der Phasenlogik (`getPhase`) und den Klick-Details (`onPhaseClick`) entfernt.
    - Der 5. September wird wieder als regulärer Ruhetag/Sonntag geführt.
    - Als einzige gesetzte Option im September 2027 verbleibt der **11. September 2027** (*Ultra Trail Müllerthal 21 km*).
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Wettkampf-Briefing Martinslauf: Text- & Datenstruktur aktualisiert (v9.73 / State 9.81):**
  - **Inhalte im Race Drawer für den 48. SFD Martinslauf synchronisiert:**
    - Button-Label gestrafft: `Ausschreibung & Infos ↗`.
    - Logistik-Eckdaten: Label auf `Distanz / Höhenmeter` angepasst (`10,0 km · flach · ca. 10 Hm`).
    - Pacing-Tabelle KM 7–10: Tempovorgabe von „nach Gefühl steigern“ auf `progressiv steigern` geschärft.
    - Rennstrategie: `Strategie: Kontrolliert starten, Rhythmus halten, ab KM 7 steigern.`.
    - Strecken- & Verpflegungsnotiz: `Flache Natur- und Parkwege. An offenen Wasserpassagen kann Wind bremsen. Keine Eigenverpflegung erforderlich. Im Ziel: Traditioneller Weckmann.`.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Race Drawer Dimensionierung & Horizontale Entspannung (v9.72 / State 9.80):**
  - **Breite auf Desktop & Tablet optimiert (`.race-drawer`):**
    - Die bisherige panel-Breite `clamp(380px, 32vw, 480px)` mit `2.25rem` (36px) Randabstand wirkte bei dreispaltigen Tabellen und längeren Badge-Texten komprimiert.
    - Neue Dimensionierung: `width: clamp(460px, 35vw, 540px);` mit `padding: 2rem 1.75rem;`.
    - **Ergebnis:** Rund 90–110px mehr Netto-Inhaltsbreite. Die Pacing-Matrix (`ABSCHNITT` | `PACE` | `HERZFREQUENZ`), lange Ziel-Pills (`SUB 58:00 · 5:48 min/km · Start 11:45 Uhr`) und Ausschreibungs-Links haben spürbar Raum; mehrzeilige Umbrüche bei Tempovorgaben entfallen.
    - Auf MacBook-Screens bleiben weiterhin > 60 % der Hauptansicht orientierbar hinter dem dezenten Backdrop-Blur sichtbar.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Monatsspalten-Reiseliste & Multi-Trip Integration (v9.71 / State 9.79):**
  - **Ergonomisches 3-Spalten-Raster unter der Zielzeile (`.season-month-cols-grid`):**
    - Die Zielzeile (`quarter-meta-strip`: `Ziel: 12. Juni · Tschirgant Sky Run TS16...`) sitzt als ruhiger horizontaler Anker zentriert unter der 3-Monats-Matrix.
    - Unmittelbar darunter erstreckt sich ein 3-spaltiges Raster (`repeat(3, 1fr)` mit 1.25rem Gaps), das exakt mit den 3 Monatsspalten fluchtet.
    - Reise- und Ferientermine füllen sich **linksbündig pro Monatsspalte** auf:
      - *Q1 (Jan – März 2027):* Spalte 1 (Januar) führt `[• Zoutelande (02.–05.01.)]`; Spalten 2 & 3 bleiben leer.
      - *Q2 (Apr – Juni 2027):* Spalte 1 (April) und 2 (Mai) bleiben ruhig; Spalte 3 (Juni) führt `[• Bergurlaub (05.–25.06.)]` und `[• Geschwister Kaub (25.–27.06.)]`.
      - *Q3 & Q4:* Ohne Termine schließt die Leiste automatisch (`display: none`).
    - Das Wort „Ebene“ entfällt vollständig. Strikte Icon- und Emoji-Freiheit gewahrt.
  - **Dynamische Multi-Trip Steuerung:**
    - Reisetage können unabhängig voneinander aktiviert werden (`activeTripIds = new Set()`).
    - Kalendertage (z. B. 02.–05. Januar in Zeeland oder 25.–27. Juni in Kaub) erhalten bei Aktivierung die goldene Schraffur (`.vacation-layer`); Klick auf den Tag blendet die Reisedetails im Meta-Dock ein.
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Design-Bereinigung Saison-Kalender: Pager-Spannen, Layer-Dock unter Kalender & Icon-Freiheit (v9.70 / State 9.78):**
  - **Quartals-Pager direkt auf Kalenderspannen umgestellt:**
    - Die früheren saisonalen Überschriften („Winter“, „Frühling“, „Sommer“, „Herbst“) und die redundante Unterzeile wurden abgelöst.
    - Der zentrierte Pager zeigt nun direkt die exakten Zeitspannen: `Jan – März 2027`, `Apr – Juni 2027`, `Juli – Sept 2027`, `Okt – Dez 2027`.
  - **Unaufdringliche Layer-Leiste unter dem 3-Monats-Kalender (`.season-layer-bar`):**
    - Der Layer-Toggle wurde aus der Kopfzeile entfernt, um die Pager-Navigation vollkommen ruhig und zentriert zu halten.
    - Die Leiste sitzt dezent unterhalb des Kalenderblocks vor dem Statusdock und wird dynamisch gesteuert (`q.layers`).
    - *Q1, Q3, Q4:* Völlig unsichtbar (`display: none`), da keine Reisen hinterlegt sind.
    - *Q2 (Apr – Juni 2027):* Zeigt dezent `EBENE` mit taktilem Chip-Button `• Bergurlaub (05.–25.06.)`. Bei Aktivierung leuchtet der Punkt warm bernsteinfarben und der 21-Tage-Balken überlagert die Tage 05.–25. Juni.
  - **Strikte Icon-Freiheit (Swiss Design Standard):**
    - Sämtliche Emojis und Schmuck-Icons (`⛺`, `🏁`, `📋`) wurden aus Buttons, Statuszeilen, Zwischenablage-Schaltflächen und Etappentexten entfernt.
    - Typografische Klarheit mit Akzentfarben (Orange für Rennen, Cyan für Navigation, Gelb/Bernstein für Ebenen).
  - **Synchronisiert:** In `index.html`, `preview_jahres_dashboard.html`, `dist/index.html` und `dist/preview_jahres_dashboard.html`.

- **Interaktiver Bergurlaub-Layer (05.–25. Juni 2027) zuschaltbar (v9.69 / State 9.77):**
  - **An-/Ausschaltbarer Reise- & Urlaubs-Layer:**
    - Im Saisonkalender 2027 (`tab-season`) wurde oben rechts im Header ein taktiler Apple HIG Toggle-Button **`[ • ⛺ Bergurlaub ]`** integriert.
    - **Modus AUS (Standard):** Der Kalender zeigt die reine Sportphysiologie (Aufbau 01.–11.06., 🏁 TS16 Rennen 12.06., Rekom 13.–26.06.).
    - **Modus AN (Layer aktiviert):**
      - Der 21-Tage Bergurlaub (05.–25. Juni 2027: Imst Standlager Camping FiNK & Kaub am Mittelrhein) legt sich als warmer, goldener Overlay-Layer (`.vacation-layer` mit goldenem Top-Rail und dezentem Diagonalschliff `repeating-linear-gradient`) über die Kalendertage.
      - **Trainingsphysiologie bleibt sichtbar:** Die darunterliegenden Phasenbalken (Blau für Aufbau, Grün für Rekom) scheinen durch; das Rennen am 12. Juni (TS16) leuchtet im Zentrum des Urlaubs strahlend orange hervor.
      - **Interaktive Reise-Stationen:** Klick auf einen Urlaubstag zeigt die genaue Etappe im Meta-Dock (05.06. Anreise Bodensee, 06.–11.06. Tapering Camping FiNK, 12.06. 🏁 TS16, 13.–20.06. Erholung & Hüttenwandern, 21.–25.06. Kaub am Rhein / Mittelrhein-Ausklang).
    - URL-Steuerung für Direktaufruf: `?tab=season&q=1&layer=urlaub`.
  - Synchronisiert: In `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Veranstalter-Link Tschirgant Sky Run TS16 aktualisiert (v9.68 / State 9.76):**
  - Korrektur der Ziel-URL im Wettkampf-Briefing (`raceBriefings.ts16`):
    - Alt: `https://www.tschirgant-skyrun.at/`
    - Neu: `https://tschirgant-sky.run/trailrun-tirol-ts16-adventure/`
    - Label angepasst: `Offizielle Ausschreibung · tschirgant-sky.run ↗`
  - Synchronisiert: In `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Bugfix: Desktop Modal Zentrierung & Wochenfokus-Leiste repariert (v9.67 / State 9.75):**
  - **Desktop Modaldialog (`.m-sheet`) wieder präzise zentriert:**
    - Ursache identifiziert: Ein doppeltes Style-Fragment außerhalb des Media-Queries überschrieb die Desktop-Positionierung mit `transform: translateY(0) !important;`, blendete den Schließen-Button `✕` aus und zeigte fälschlich den mobilen Swipe-Griff (`.m-grab`).
    - Korrektur: Stray-Block entfernt. Das Dialogfenster auf macOS MacBook Pro sitzt wieder perfekt zentriert im Viewport (`translate(-50%, -50%) scale(1)`), Schließen-Button `✕` oben rechts ist voll aktiv und der mobile Swipe-Pill ausgeblendet.
  - **Wochenfokus-Zeile auf Landing Page stabilisiert:**
    - Bisheriges Layout litt unter unstrukturiertem Zeilenumbruch und fehlendem Container-Rahmen.
    - Neu formatiert als zusammenhängende, geschlossene Apple HIG Fokus-Pille (`background: rgba(255,255,255,0.025); border: 1px solid rgba(255,255,255,0.06); border-radius: 14px;`).
    - Der cyanfarbene `FOKUS`-Badge sitzt sauber links; der zweigeteilte Inhalt fließt harmonisch durch einen dezenten Trennpunkt (`·`) getrennt ohne störende Leerzeilen.
  - **Synchronisiert:** Umgesetzt in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Design-Reduktion & Beseitigung von „Flächen in Flächen“ (v9.66 / State 9.74):**
  - **Beseitigung von Nested Card-itis (Box-in-Box-Muster):**
    - *Desktop-Wochenrahmen:* Die schwere äußere `.calendar-week-card`-Hülle (dunkler Kasten mit Rand) wurde entfernt (`background: transparent; border: none; box-shadow: none; padding: 0;`). Die 7 Tageskarten schweben nun direkt auf dem Canvas.
    - *Ruhetage (`card-rest` & `.m-row.rest`):* Alle Ruhetage (MON, MIT, FRE, SAM) wurden visuell zurückgenommen (`rgba(255, 255, 255, 0.015)` Hintergrund, hauchdünne `0.04`-Kontur). Dadurch stechen die aktiven Trainingstage (DIE 5.5k GA1, DON 4.0k Aktivierung, SON 10.0k Martinslauf) mit klarem Kontrast hervor.
    - *Wochenfokus Strip:* Der graue Kasten und das blaue Badge-Kästchen wurden durch ein elegantes, rahmenloses Editorial-Layout mit oberer Haarlinie (`border-top: 1px solid rgba(255, 255, 255, 0.08)`) und cyanfarbener Typografie ersetzt.
    - *Sonntag Race-Karte:* Die gedrängten Doppel-Buttons wurden durch einen einzigen, aufgeräumten `Briefing ↗`-Button ersetzt.
  - **Wettkampf-Briefing Drawer (Race Briefing):**
    - Die separaten Kasten-Container (`.race-section` mit Hintergrund und Rahmen) wurden aufgelöst. Die Sektionen (*Strecke & Logistik*, *Pacing & Herzfrequenz*, *Strecke & Verpflegung*) sind nun durch feine Haarlinien gegliedert. Ein sauberes, redaktionelles Apple-Briefing-Dokument ohne Box-in-Box-Effekt.
  - **Logging Drawer & Modal Abhebung vom Hintergrund:**
    - Das Logging-Feld (`.m-sheet`) hebt sich nun mit einer eleganten, angehobenen Oberfläche (`#202334`), oberer Lichtkante (`border-top: 1.5px solid rgba(255, 255, 255, 0.28)`) und tiefem Weichzeichner-Schatten deutlich vom schwarzen Hintergrund ab.
    - Eingabefelder (`.s-field`) sind als dezente Vertiefungen (`#151722`) mit feiner Kontur gestaltet, die beim Fokussieren cyanfarben aufleuchten.
  - **Keine BPM-Vollanzeige in der Wochenübersicht:**
    - Raw BPM-Werte wurden aus den Übersichtskarten entfernt. Die Wochenansicht bleibt ruhig.
    - Erst beim Antippen eines Tages zeigt der Drawer die vollständigen physiologischen Spezifikationen (Pulsdeckel, Sprechgrenze VT1 105–118 bpm, Kilometer und Fokus).
  - **7-Tage-Passung auf iPhone 13 mini Screen:**
    - Zeilenhöhe (`.m-row`) auf 48 px und Abstände auf 5 px optimiert, Fortschrittsbalken gestrafft.
    - Alle 7 Wochentage plus der AirDrop-Sync-Button passen vollständig ohne vertikales Scrollen auf das iPhone 13 mini Display.
  - **Synchronisiert:** Umgesetzt in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Automatisierte AirDrop & Peer-to-Peer 1-Click Synchronisation (v9.65 / State 9.73):**
  - **Reines Mobile-Logging-Paradigma:** Der Athlet nutzt das iPhone als einziges Eingabemedium für Trainingseinheiten; das MacBook Pro dient ausschließlich der passiven Wochen- und Saisonanalyse.
  - **AirDrop 1-Click Export auf dem iPhone:**
    - Unter der Wochenliste (`#mList`) wurde der Button **`📡 An MacBook senden (AirDrop)`** integriert.
    - Tippt der Athlet darauf, öffnet sich das native iOS-Share-Sheet (`navigator.share`). Ein Fingertipp auf das MacBook Pro in der AirDrop-Reihe überträgt den komprimierten Datensatz direkt.
  - **Vollautomatischer Empfang auf dem MacBook Pro:**
    - macOS empfängt den Link per AirDrop und öffnet die Web-App.
    - Die Funktion `checkUrlImport()` erkennt den `?import=`-Parameter, decodiert die Läufe, merged sie verlustfrei in den Mac-`localStorage` (`drachenlauf_runs`), bereinigt die URL und rendert die Wochenansicht neu.
    - Ein nativer Apple HIG Toast-Banner (`#appToast`, grün leuchtend mit Weichzeichner) bestätigt den Import: `✓ X Läufe vom iPhone erfolgreich synchronisiert!`.
  - **Zusätzlicher Desktop Sync-Hub:**
    - In der Desktop-Kopfzeile wurde ein dezenter Button `[ 📡 Sync ]` ergänzt.
    - Öffnet bei Bedarf ein macOS-Modalfenster mit Einblick in die Anzahl gespeicherter Läufe und der Option, Datensätze direkt aus der Apple *Universellen Zwischenablage* (`navigator.clipboard`) einzufügen.
  - **PWA & Web-App-Vollbild:** Apple Touch Icon (`apple-touch-icon.png`) und `manifest.json` für saubere Home-Screen-Integration hinterlegt.
  - **Synchronisiert:** Umgesetzt in `index.html`, `preview_jahres_dashboard.html`, gespiegelt nach `dist/`.

- **Single Master Coach Deployment, Desktop Modal & Mobile Feinschliff (v9.64 / State 9.72):**
  - **Single Master Coach als `index.html` auf GitHub Pages:**
    - Das bisherige Jahres-Dashboard (`preview_jahres_dashboard.html`) wurde zum alleinigen Hauptsystem (`index.html`) befördert.
    - Der alte Drachenlauf-Coach wurde sicher als `archive_drachenlauf_index.html` archiviert.
    - **Apple HIG Auth Gate integriert:** Passwortschutz (`#authGateModal`, Frage: *„Was riss Hermännsche am Strand von Charita?“*, Passwörter: `achilles` / `achillessehne`) fest im neuen Coach verankert. Sowohl `coach_authenticated` als auch die bestehende `drachenlauf_authenticated` Session werden akzeptiert, sodass aktive Browser-Sessions ohne erneute Passworteingabe entsperrt bleiben.
  - **Desktop vs. Mobile Modal-Differenzierung:**
    - *Desktop MacBook Pro (> 600 px):* Klick auf einen Wochentag oder Loggen öffnet ein zentriertes macOS Apple HIG Modaldialog-Fenster (`.m-sheet`) mit runden Ecken (`border-radius: 20px`), Schließen-Button `✕` (`.s-modal-close`) oben rechts und abgedunkeltem Glas-Backdrop (`backdrop-filter: blur(14px)`). Die mobile Swipe-Pille (`.m-grab`) wird auf dem Desktop vollständig ausgeblendet.
    - *Mobile iPhone 13 mini (≤ 600 px):* Bleibt als nativer iOS Bottom Sheet erhalten, der vom unteren Bildschirmrand einfährt (`bottom: 0`, `border-radius: 20px 20px 0 0`), mit Swipe-Pille (`.m-grab`), Schließen per Tap auf das Backdrop oder Swipe.
  - **Dynamische Tages- & Datumskalibrierung (Dienstag 03.11):**
    - `isToday` ist nicht mehr statisch an Montag gebunden.
    - Neue Hilfsfunktion `isDayToday(day)` gleicht das reale Systemdatum (`new Date()`, z. B. `03.11`) dynamisch ab.
    - Dienstag, 03.11.2026 ist nun auf Desktop (`card-today`, `HEUTE`-Badge) und Mobile (`m-row today`, cyanfarbene Umrandung) aktiv als aktueller Tag hervorgehoben. Montag 02.11 ist als normaler Ruhetag/Regeneration dargestellt.
  - **Mobile Typografie & Navigations-Pfeile deutlich verstärkt:**
    - *Navigations-Pfeile (`.m-step`):* Auf 42 × 42 px vergrößert, Hintergrund `#222534`, Kontur `1.5px solid rgba(255, 255, 255, 0.28)`, weiße Chevrons `‹` / `›` mit Drop-Shadow (`0 4px 12px rgba(0,0,0,0.45)`). Im Außenbereich sofort erkennbar und haptisch sicher bedienbar.
    - *Subcopy Typografie (`.m-tag`):* Auf **`0.96rem` (~15.4px)** vergrößert, Schriftgewicht auf `700` angehoben und Farbe auf `#E5E5EA` (Hochkontrast-Hellgrau) gesetzt. Einheitenbezeichnungen wie `✓ Locker GA1 · 40 min`, `Regeneration`, `Aktivierung` sind gestochen scharf lesbar.
    - *Vertikaler Platz & Zeilenhöhe:* Zeilen-Min-Height auf **56 px** erweitert (`padding: 0.45rem 0.85rem`, Abstand 6 px). Alle 7 Tage passen weiterhin perfekt auf das iPhone 13 mini Display (812 px Gesamthöhe), nutzen aber die vertikale Achse großzügig aus.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `index.html`, `archive_drachenlauf_index.html`, gespiegelt nach `dist/`.

- **Briefing Drawer Verdichtung & Neuer Fokus-Text (v9.63 / State 9.71):**
  - **Verdichtung der Martinslauf Briefing Card:**
    - Hero oben: `SUB 58:00 · 5:48 min/km · Start 11:45 Uhr` mit Direktlink-Button `Offizielle Ausschreibung & Infos ↗`.
    - Sektion *Strecke & Logistik*: 10,0 km · flach · ca. 10 Hm / Start: Strandbad Süd, Unterbacher See / Adresse: Am Kleinforst 275, Düsseldorf.
    - Sektion *Pacing & Herzfrequenz*: Saubere 3-spaltige Matrix (`Abschnitt` | `Pace` | `Herzfrequenz`):
      - KM 0–3: 5:50–5:55 min/km | < 118 bpm (bewusst auf individuelle VT1 kalibriert)
      - KM 3–7: ca. 5:45 min/km | 120–125 bpm
      - KM 7–10: nach Gefühl steigern | Endbeschleunigung
      - Klare Rennanweisung: *Rennstrategie: Kontrolliert anlaufen, Rhythmus finden, ab KM 7 beschleunigen.*
    - Sektion *Strecke & Verpflegung*: Flache Natur- und Parkwege, Windfaktor an offenen Wasserpassagen, keine Eigenverpflegung nötig, Zielverpflegung: Weckmann.
  - **Neuer Fokus-Text auf der Startseite (KW 45):**
    - Zweizeiliger Text:
      *Frische für den 48. Martinslauf am Sonntag sichern. 10 km am Unterbacher See, Start 11:45 Uhr. Pacing: 5:50 → 5:45 → 5:35 min/km.*
      *Samstag, 07. November: Ruhetag & Vorbereitung.*
    - Integriert in Desktop-Strip (`weekSummaryStrip`), Mobile-Header (`mFocus`) und `weeksData[45]`.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `index.html` (Script-Version `v=9.63`), gespiegelt nach `dist/`.

- **Mobile View Optimierung (iPhone 13 mini), Kontrast & Veranstalter-Link (v9.62 / State 9.70):**
  - **7 Tage Screen-Fit & BPM-Entschlackung in der Wochenübersicht:**
    - BPM-Vorgaben wurden aus den mobilen Zeilen (`.m-row`) entfernt, um visuelle Überladung zu verhindern. Zeilen zeigen sauber Tag/Datum, Distanz/CHILL (`5.5 KM`, `CHILL`) und Subcopy (`Locker GA1`, `Regeneration`, `Aktivierung`).
    - Rechts wird bei geloggten Läufen ein dezenter grüner Haken `✓` angezeigt, bei anstehenden Läufen ein dezenter Chevron `›` bzw. heute `Loggen`.
    - Durch Ausblenden der mehrzeiligen Textzusammenfassung (`.m-focus`) mobil und Justierung der Zeilenhöhe auf 48 px passen alle 7 Wochentage (MON bis SON) vollständig auf das iPhone 13 mini Display (375 × 812 px) ohne vertikales Scrollen unter die Safari-Adressleiste.
  - **Typografie Subcopy angehoben:**
    - `.m-tag` wurde von 0.72rem auf **`0.85rem` (~13.6px, Apple HIG `sm` Token)** angehoben, um die Lesbarkeit im Freien zu garantieren.
  - **Veranstalter-Link zum Martinslauf (SFD '75 Unterbacher See):**
    - Prominenter Button `Offizielle Ausschreibung · sfd.de/martinslauf ↗` ([https://www.sfd.de/martinslauf/](https://www.sfd.de/martinslauf/)) direkt im Hero-Bereich des Race Drawers und als Aktion im Tages-Detail-Sheet am Renntag integriert.
  - **Erhöhter Drawer- & Sheet-Kontrast:**
    - Bottom Sheet (`.m-sheet`) und Race Drawer (`.race-drawer`) auf `#1E202C` angehoben mit hellem Kontur-Rand (`1.5px solid rgba(255, 255, 255, 0.22)`) und 60px Drop-Shadow.
    - Eingabefelder (`.s-field`) und Infokarten (`.s-cell`) heben sich mit `#26293A`, weißer Eingabetypografie (`#FFFFFF`, `1.30rem`) und Cyan-Fokus-Glow deutlich vom schwarzen Hintergrund ab.
  - **Tages-Detail-Sheet mit BPM & VT1-Spezifikation:**
    - Beim Antippen eines Tages öffnet sich das Sheet und zeigt die vollständigen Vorgaben: Distanz, Puls-Vorgabe (BPM), Fokus sowie physiologische Referenz (`VT1 Sprechgrenze: 105–118 bpm`).
  - **Lauf vom 03.11 fest hinterlegt:**
    - Die heute morgen auf dem Smartphone geloggte Einheit (5,5 km, 40 min, 10 Hm, 117 bpm, Locker GA1) wurde in `app.js` (`defaultInitialRuns`) und `preview_jahres_dashboard.html` (`loadRuns()`) dauerhaft eingespeist und erscheint somit auch auf dem Desktop sofort als erledigt.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `app.js`, `index.html` (Script-Version `v=9.62`), gespiegelt nach `dist/`.

- **Korrektur Martinslauf: 48. SFD '75 Martinslauf am Unterbacher See in Düsseldorf (v9.61 / State 9.69):**
  - **Präzisierung Veranstaltungsort & Logistik:**
    - Zuvor war fälschlicherweise der Bonner Martinslauf hinterlegt. Korrigiert auf den realen Lauf: **48. SFD '75 Martinslauf am Unterbacher See in Düsseldorf** ([sfd.de/martinslauf](https://www.sfd.de/martinslauf/)).
    - **Eckdaten & Logistik im Race Briefing:**
      - Startzeit: Sonntag, 08. November 2026 um **11:45 Uhr** (10 km Hauptlauf / Volkslauf).
      - Startort: Strandbad Süd, Unterbacher See (Am Kleinforst 275, 40627 Düsseldorf).
      - Strecke: 10,0 km flach (~10 Hm), schnelle Natur- und Parkwege rund um den See, offene Passagen windanfällig.
      - Verpflegung & Besonderheit: Traditioneller Weckmann im Ziel.
    - Direkte Link-Verknüpfung zur offiziellen SFD '75 Ausschreibung im Slide-Over Drawer und in der Saison-Meta-Zeile.
    - Wochenkarte KW 45 und Tageskarte (SON 08.11) auf `Martinslauf (U-See D'dorf)` aktualisiert.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, `index.html` (Script-Version `v=9.61`), gespiegelt nach `dist/`.
- **Responsive Mobile View (≤ 500px, iPhone 13 mini) & Quick-Log Bottom Sheet (v9.60 / State 9.68):**
  - **Ergonomische Mobile-Wochenbühne (≤ 500 px Viewport):**
    - Bei Viewport-Breiten bis 500 px (z. B. iPhone 13 mini, 375 × 812 px) schaltet das Dashboard automatisch vom 7-Spalten-Desktop-Grid auf die vertikale Apple-Fitness-Kompaktliste um.
    - Alle 7 Tage der Woche liegen als 64 px schlanke Zeilen komplett ohne vertikales Scrollen im Sichtbereich.
    - Kompakter Header mit KW-Stepper (`‹ KW 47 ›`), Titel und Datumsbereich. Saison-/Quartalsansicht wird mobil ausgeblendet.
    - Fortschrittsbalken mit dynamischer Ist/Soll-Berechnung (`8.2 / 34.0 km`) direkt aus den realen Logs.
  - **Apple HIG Quick-Log Bottom Sheet & Datensynchronisation:**
    - Ein Tap auf eine beliebige Tageskarte (Desktop oder Mobile) öffnet das von unten einschiebbare Bottom Sheet mit Vorgaben (Puls, Hm, VT1 105–118 bpm) und 4 nummerischen Schnellfeldern (`Distanz`, `Dauer in Min`, `Ø HF`, `Hm`).
    - Gespeicherte Läufe werden direkt in den gemeinsamen Speicher `drachenlauf_runs` (identisch zu `app.js`) geschrieben und schlagen sofort auf Desktop und Mobile durch (`✓ Erledigt`, `✓ 116 bpm`, Kilometerfortschritt).
    - Schließen per Swipe-Down, Backdrop-Tap oder Escape.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `index.html` (Script-Version `v=9.60`), gespiegelt nach `dist/`.
- **Longrun-Auszeichnung in Apple Blue (#0A84FF) & Card-Akzentuierung (v9.59 / State 9.67):**
  - **Behebung des CSS-Fallbacks:**
    - Zuvor war `--apple-blue` in `:root` nicht deklariert, weshalb `var(--apple-blue)` bei Einheiten mit `isLongrun: true` auf den Standardwert `inherit` zurückfiel und die Distanzziffern (`16.0`, `18.0`) in Weiß erschienen.
    - `--apple-blue: #0A84FF;` (Apple HIG Dark Mode System Blue) wurde in `:root` von `tokens.css`, `styles.css` und `preview_jahres_dashboard.html` integriert.
  - **Farbliche Hierarchie der Longrun-Karten:**
    - Longrun-Distanzziffern (`hero-val`) und Einheit (`hero-unit`) leuchten nun in Apple Blue (`#0A84FF`), kongruent zur Benchmark-Pille oben rechts (`34,0 km · 16k Erkrath (+350 Hm)`).
    - Longrun-Tags (`Longrun Erkrath`, `Key Longrun`) tragen die gleiche blaue Typografie.
    - Neue Klasse `.apple-day-card.card-longrun`: Subtiler blauer Rahmen (`border: 1.5px solid rgba(10, 132, 255, 0.35)`) und dezenter Blauschimmer im Gradienten heben die Schlüsseleinheiten optisch klar über die grünen GA1-Werktagsläufe (8k/10k) heraus, ohne mit dem orangen Alarm/Fokus eines Renntags zu konkurrieren.
  - **Synchronisiert:** Umgesetzt in `tokens.css`, `styles.css`, `preview_jahres_dashboard.html`, `index.html` (Script-Version `v=9.59`), gespiegelt nach `dist/`.
- **Harmonisierung der Wort-Labels (CHILL, STUDIO, WANDERN) & Vertikale Fluchtung (v9.58 / State 9.66):**
  - **Typografische Vereinheitlichung auf 1.15rem:**
    - Zuvor wiesen die verbalen Kartenlabels unterschiedliche Schriftgrößen auf: `STUDIO` (1.85rem), `WANDERN` (1.65rem) und `CHILL` (1.45rem), was zu einer optischen Überbetonung von Ruhetagen und Alternativtrainings gegenüber den eigentlichen Lauftagen führte.
    - Alle drei Wörter wurden über die neue Klasse `.hero-word-val` (sowie harmonisiertes `.hero-rest-txt`) strikt auf **`1.15rem` (~18.4px, `font-weight: 800`, `letter-spacing: 0.05em`, Apple HIG Token `lg` aus `DESIGN.md`)** vereinheitlicht.
  - **Baseline-Fixierung (.hero-val-wrap):**
    - Durch `min-height: 38px; display: flex; align-items: baseline; gap: 0.25rem;` sitzen alle Text- und Distanzlabels (`CHILL`, `STUDIO`, `WANDERN`, `6.0 KM`, `10.0 KM`) auf der identischen horizontalen Grundlinie.
    - Die darunterliegenden Badges/Tags (`Ruhe`, `Locker GA1`, `Rumpf & Stabi`, `Wandertour`) fluchten tagübergreifend perfekt ohne vertikales Springen.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `styles.css`, `index.html` (Script-Version `v=9.58`), gespiegelt nach `dist/`.
- **Option A (Apple HIG Slide-Over Drawer) & Sanftere Sonntags-Ziffern (v9.57 / State 9.65):**
  - **Option A (Slide-Over Drawer) implementiert:**
    - Klick auf eine Race-Card in der 7-Tage-Bühne (`SON 08.11 Martinslauf`, `SON 06.12 7G-HM`) oder auf einen gesetzten Renntag im Saisonkalender (z. B. 07. März Belgenbach, 12. Juni TS16, 24. Okt Drachenlauf) öffnet ein dezent von rechts einschwebendes Apple Inspector-Panel (`race-drawer`, 420 px breit, Glassmorphism `rgba(20, 20, 28, 0.95)`, `backdrop-filter: blur(32px)`).
    - Enthält das vollständige operative Briefing ohne Layout-Bruch: Eckdaten & Logistik (Startzeit, Startort, Distanz, Wetter), Pacing- & HF-Zonenvorgabe (negativer Split, Anstiege strikter Gehschritt), Verpflegungs- & Rennmorgen-Plan sowie Ausrüstung.
    - Schließt flüssig per Klick auf `✕`, Klick auf den Backdrop oder `Escape`-Taste.
  - **Sanftere Sonntags-Auszeichnungsfarbe im Kalender:**
    - Der aggressive rote System-Alarmton (`#FF453A`) für Sonntagsziffern wurde durch eine weiche, gedämpfte Terracotta-Rose-Nuance (`rgba(255, 140, 130, 0.70)`) ersetzt.
    - Bewahrt die kalendarische Wochenend-Unterscheidung gegenüber den Werktagen (`#A1A1A6`), eliminiert jeglichen optischen Alarm-Charakter und lässt die echten Renntage in Orange (`#FF9F0A`) ungestört hervortreten.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, `index.html` (Script-Version `v=9.57`) und nach `dist/` gespiegelt.
- **Klickbare linierte Race-Optionen mit Anmeldelinks & KW 46 Wander-Anpassung (v9.56 / State 9.64):**
  - **Interaktive Race-Optionen:**
    - Die gestrichelten Tageszellen im Saisonkalender (3. Juli Primiero, 5. Sept Opale, 11. Sept Müllerthal, 7. Nov U-See, 5. Dez 7G-HM) sind voll interaktiv klickbar.
    - Im Initialzustand des Sommers bleibt die Fokus-Leiste neutral (`Vielleicht gibt es noch Laufoptionen hier`).
    - Bei Klick auf das jeweilige gestrichelte Datum erscheint in der zentrierten Zeile darunter sofort die konkrete Beschreibung inklusive Direktlink zur Anmeldung (z. B. `Option: 03. Juli 2027 · Primiero Dolomiti Marathon (26 km · 1.200 Hm Downhill) · Zur Anmeldung / Infos ↗`).
  - **KW 46 Anpassung (14./15. Nov Wochenende):**
    - Kein 14k Longrun in Erkrath am Samstag 14.11., da der Athlet am Wochenende verreist beim Wandern ist.
    - Samstag 14.11.: `WANDERN` (Tag: `Wandertour`, Sub: `Verreist · Aerobe Basis`, grün).
    - Sonntag 15.11.: `WANDERN` (Tag: `Wandertour`, Sub: `Verreist · Aktive Erholung`, grün).
    - Wochen-Benchmark: Angepasst auf `14,0 km Lauf + Wandern` (Di 6k Rekom, Do 8k Locker).
    - Wochenfokus: Auf die schonende aerobe Basiskomponente des Wanderns nach dem Martinslauf ausgerichtet.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, `index.html` (Script-Version `v=9.56`) und nach `dist/` gespiegelt.
- **Restlose Icon-Eliminierung & Race-Color Harmonisierung (Orange) (v9.55 / State 9.63):**
  - **Typografische Ruhe (Alle Icons/Emojis entfernt):** Sämtliche Icons (`⏱️`, `🧭`, `🏁`, `💡`, `🔵`, `🟢`) wurden aus dem gesamten Interface entfernt:
    - Master-Header: `Training` | `Saison 2027` (ohne Uhr/Kompass).
    - Week-Pills: `KW 45 Martinslauf` und `KW 49 7G-HM` (ohne Zielflaggen).
    - Meta-Fokusleiste & Tooltips: `Ziel: 07. März · Belgenbachtrail`, `Vielleicht gibt es noch Laufoptionen hier`, `Zuspitzung & Tapering...`, `Post-Race Erholung...` rein als präziser Apple SF Text.
    - Day-Cards: `SON 08.11` Tag `Martinslauf`, Badge `Martinslauf`.
  - **Farbsemantik Renntag (Rot ➔ Orange):**
    - Rot (`#FF453A`) signalisiert in Sport-Dashboards Gefahr, Überlastung oder Warnung. Renntage wurden daher einheitlich auf **Apple Orange** (`var(--apple-orange, #FF9F0A)`) umgestellt.
    - Vollständige Harmonisierung zwischen Wochen- und Saisonansicht:
      - Wochenkarte: Orange Rahmen, dezenter Orange-Gradient, orangefarbene `10.0 KM` Typografie, orangefarbene Benchmark-Pille `Zielzeit Sub 58 min` und oranger Status-Dot.
      - Saisonkalender: Die Ziffern der gesetzten Renntage (z. B. 7. März Belgenbach, 12. Juni TS16, 24. Okt Drachenlauf) leuchten in Orange (`var(--phase-race-bg: #FF9F0A)` mit Orange Glow `rgba(255, 159, 10, 0.40)`), 100% kongruent zur orangefarbenen Zielzeile darunter.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html`, `index.html` (Script-Version `v=9.55`) und nach `dist/` gespiegelt.
- **Campingurlaub entfernt & Optionen neutralisiert (v9.54):**
  - **Juni rein sportlich (Weg 1):** Der gelbe Urlaubsstreifen (`phase-vacation`) wurde ersatzlos gestrichen. Der Juni bildet rein die Sportphysiologie ab: 01.–11. Juni (🔵 Tapering / Feinschliff), 12. Juni (🔴 🏁 TS16 Sky Run 16,9 km / 850 Hm) und 13.–26. Juni (🟢 2 Wochen Rekom & Regeneration).
  - **Optionen ohne Namensnennung:** In der unteren Fokus-Leiste werden keine potenziellen Wettkämpfe mehr namentlich vorweggenommen. Im Sommer steht neutral: `💡 Vielleicht gibt es noch Laufoptionen hier`. Auch bei Klick auf optionale Tage wird rein dieser Hinweis eingeblendet.
  - **Herbst:** Zeigt in der Leiste ausschließlich das gesetzte Hauptziel `🏁 Ziel: 24. Oktober · Drachenlauf (26,0 km · 1.250 Hm)`.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html` und `dist/`.
- **Saison 2027: Reine 4-Jahreszeiten-Architektur (Lösung A) umgesetzt (v9.53):**
  - **Beseitigung der Januar-Dopplung:** Der logische Fehler (Januar 2027 als Verlegenheits-Platzhalter im „Finale '26“ und parallel im „Winter“) wurde vollständig behoben.
  - **4 reine Jahreszeiten für 2027:** `Finale '26` wurde aus dem Saison-2027-Tab gestrichen. Das operative Restjahr 2026 ist bereits zu 100% im *Training-Tab* (KW 45–49) verankert.
  - **Der Saison-Pager umfasst nun exakt 4 Quartale:**
    1. **Winter:** Januar – März 2027 *(🏁 Ziel: 07. März · Belgenbachtrail 30,7 km / 941 Hm)*
    2. **Frühling:** April – Juni 2027 *(🏁 Ziel: 12. Juni · Tschirgant Sky Run TS16 16,9 km / 850 Hm)*
    3. **Sommer:** Juli – September 2027 *(💡 Vielleicht gibt es noch Laufoptionen hier)*
    4. **Herbst:** Oktober – Dezember 2027 *(🏁 Ziel: 24. Okt · Drachenlauf 26,0 km / 1.250 Hm)*
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html`, `preview_klassischer_3monats_kalender.html` und `dist/`.
- **Pixel-perfekte Harmonisierung & Zero-Layout-Shift (v9.52):**
  - **Typografie angeglichen:** Sowohl `.week-headline` (Training) als auch `.month-title` (Saison) besitzen exakt dieselben typografischen Parameter: `1.35rem` (SF Pro Display, 800er Schnitt, `-0.015em` Letter-Spacing, `#FFFFFF`).
  - **Container-Geometrie 1:1 deckungsgleich:** `body` Padding (`1.75rem 2rem`), `.app-container` Gap (`1.25rem`), `header` Padding-Bottom (`1.25rem`) und `.view-panel` Gap (`1.25rem`) sind tab-übergreifend absolut identisch.
  - **Sub-Navigations-Höhe harmonisiert:** Beide Steuerleisten (`.week-selector-bar` und `.season-header`) haben exakt `44px` Containerhöhe und `margin-bottom: 0`. Die Kapseln und Pager-Buttons (`44px` Höhe / Durchmesser) sitzen auf derselben vertikalen Y-Koordinate.
  - **Karten-Container angeglichen:** `.calendar-week-card` und die 3 `.month-block` Kacheln teilen denselben `border-radius: 24px`, dieselbe Rahmenfarbe, Schattenwurf und Hintergrund-Blur.
  - **Beseitigung aller Tab-Jumps (Zero-Shift):** Sämtliche sprunghaften `body.season-active` Overrides wurden restlos entfernt. Die `translateY(3px)` Animation wurde durch einen reinen Opacity-Crossfade ersetzt und `overflow-y: scroll` fixiert, sodass beim Umschalten zwischen *Training* und *Saison 2027* kein Element mehr vertikal oder horizontal verspringt.
- **Training-Tab Header-Symmetrie (Lösung 1) & Zentrierung (v9.51):**
  - **Symmetrie über der 7-Tage-Bühne:** Die 5 Wochen-Pills (`[KW 45 🏁 Martinslauf]` bis `[KW 49 🏁 7G-HM]`) wurden auf `justify-content: center` umgestellt.
  - **Beseitigung des „Schwarzen Lochs“:** Das 800 px breite Leerraum-Phänomen links sowie das visuelle „Stacked Segmented Controls“-Anti-Pattern (zwei Pillenleisten rechts übereinander) wurden vollständig aufgelöst.
  - **Einheitliche UX-Architektur über beide Tabs:** Sowohl der *Training-Tab* (Wochen-Pills) als auch der *Saison-Tab* (Apple Kalender Pager) besitzen nun exakt dieselbe visuelle Balance: Oben rechts der Master-Switcher, auf der Sub-Ebene die Navigation mittig im Schwerpunkt über dem Content-Grid.
- **Apple Kalender Pager (Lösung B) & 5-Wochen-Fokus (v9.50):**
  - **Saison-Tab Pager (Lösung B):** Die 5 gestapelten Quartals-Pills in der rechten Ecke wurden durch einen zentrierten Apple-Kalender Pager (`‹` `Frühling · Apr – Juni 2027` `›`) ersetzt. Behebt das „Stacked Controls“-Anti-Pattern nach Apple HIG und stellt die optische Symmetrie über den 3 Monatsblöcken her. Pfeiltastennavigation (Links/Rechts) aktiv.
  - **5-Wochen-Trainingsbogen:** KW 50 (Saisonpause) aus der Trainingsleiste entfernt. Der Plan fokussiert sich exakt auf den 5-Wochen-Bogen von KW 45 (Martinslauf) bis KW 49 (Siebengebirgs-HM).
- **Vorwochen-Rückblick entfernt & Periodisierungs-Logik 2027 geklärt (v9.49):**
  - **Bereinigung:** Das untere Dropdown für die Vorwoche (`.retro-details` KW 44) wurde ersatzlos gestrichen. Die Trainingsansicht endet nun bündig mit der Wochenfokus-Leiste der Hauptbühne.
  - **Periodisierungs-Architektur für Januar 2027:** Die Pill-Leiste der Hauptbühne ist kampagnenbezogen. Aktuell umfasst sie den Block *Finale '26* (KW 45 bis KW 50). Ab dem 04. Januar 2027 schaltet sie nahtlos auf die 9 spezifischen Aufbauwochen des *Belgenbachtrails* (KW 1 bis KW 9 · 30,7 km / 941 Hm am 07.03.2027) um.
  - **Architektur-Entscheid (Weg A bestätigt):** Strikt getrennte Abstraktionsebenen. Der Saisonkalender bleibt reine Makro-Planung (Klicks auf Tage/Phasen aktualisieren die zentrierte Meta-Leiste mit Event-Details und Anmeldelink, kein automatisches Teleportieren zwischen Tabs). Der Ebenenwechsel erfolgt ausschließlich bewusst über den Master-Header (`Training` vs. `Saison 2027`).
- **Radikale Bereinigung: „Single Stage“-Architektur im Training-Tab (v9.48):**
  - **Eliminierung aller Sub-Tabs & Schachtelungen:** Der bisherige Umschalter `[14-Tage Fokus]` vs. `[6-Wochen-Plan]`, alle verschachtelten Accordions und 42 Mini-Tageskarten wurden komplett entfernt.
  - **Feste Hauptbühne:** Es gibt auf dem gesamten Screen nur noch **EINE** 7-Tage-Ansicht in voller Apple-Größe (210 px hohe Karten, große Ziffern, keine geschachtelten Kacheln).
  - **Schlanke Wochenauswahl (Pill-Leiste):** Direkt über der 7-Tage-Woche liegt die Wochen-Pill-Leiste (`KW 45 · Martinslauf`, `KW 46 · Post-Race`, `KW 47 · Aufbau I`, `KW 48 · Peak 38k`, `KW 49 · 7G-HM`, `KW 50 · Pause`). 1 Klick wechselt sofort die 7 Tage, den Header und das Wochenziel.
  - **Visuelle Symmetrie:** Training-Tab und Saison-Tab besitzen nun exakt denselben Aufbau: Oben rechts eine elegante Segmented Control, darunter die ruhige Hauptbühne ohne überladenes UI-Rauschen.
- **Inline-Accordion (Option A) & Saison-Header Bereinigung (v9.47):**
  - **6-Wochen-Plan als Inline-Accordion:** Das bisherige Overlay-Modal (`#weekModalBackdrop`) wurde vollständig entfernt. Klick auf eine Woche (KW 45–50) klappt die 7 Tage und den Wochenfokus direkt unter der Zeile als schlankes Inline-Accordion auf. KW 45 (Martinslauf-Rennwoche) ist standardmäßig aufgeklappt.
  - **Saison-Headline eliminiert (Lösung 1):** Die redundante linke Überschrift (`Winter`, `Frühling` etc.) im 3-Monats-Kalender wurde ersatzlos gestrichen. Die Segmented Control (`Finale '26`, `Winter`, `Frühling`, `Sommer`, `Herbst`) ist rechtsbündig ausgerichtet und bildet dieselbe saubere vertikale Achse wie der Trainingsmodus-Umschalter im Nachbartab.
  - **Synchronisiert:** Umgesetzt in `preview_jahres_dashboard.html` und `preview_klassischer_3monats_kalender.html`.
- **Bereinigung UI & Saison-Namen harmonisiert (v9.46):**
  - **Hero-Strip entfernt:** Die redundante Banner-Box im Training-Tab wurde komplett entfernt. Die Benchmark (`Zielzeit Sub 58 min`) sitzt jetzt dezent und bündig direkt rechts in der Wochen-Header-Zeile (`Diese Woche KW 45 • Martinslauf`).
  - **Quartals-Button-Namen:** Buttons im 3-Monats-Kalender auf die 5 klaren Bezeichnungen harmonisiert: `Finale '26`, `Winter`, `Frühling`, `Sommer`, `Herbst` (technische Q-Codes und Eventnamen entfernt).
- **Hero-Strip Typografie angepasst (v9.45):**
  - Datum prominent und groß: `So. 8.11.` (1.75rem / 800)
  - Event als Akzent-Subline: `10k Martinslauf` (1.05rem / Cyan)
- **Anmelde-URLs für optionale Wettkämpfe aktualisiert (v9.44):**
  - Primiero Dolomiti Marathon: `https://primierodolomitimarathon.it/en/entry/`
  - Ultra Trail Müllerthal (UTML): `https://www.utml.lu/`
  - Siebengebirgs-Halbmarathon: `https://siebengebirgsmarathon.net/`
- **Korrektur Martinslauf U-See 2027 & Klickbare Anmeldelinks (v9.43):**
  - **Datumskorrektur:** Die Option „Martinslauf Unterbacher See (5,8 km Seerunde)“ ist exakt auf das Jahr 2027 (Sonntag, 07. November 2027) in Q4 verortet. Samstag 07.11.2026 bleibt reiner Pre-Race Ruhetag für den 10k Hauptlauf am 08.11.2026.
  - **Klickbare Anmeldelinks bei optionalen Läufen:** Bei Klick auf einen optionalen Lauf im 3-Monats-Kalender (Dolomiti, Opal, UTML, Martinslauf U-See 2027, 7G-HM 2027) wird der offizielle Anmeldelink/Info-Link direkt klickbar in der zentrierten Zielzeile gerendert.
  - **UI-Reduktion:** Überflüssige „Ruhe“-Pills und Dots wurden entfernt, die Tag-Zeilen harmonisiert und der Haupt-Header auf „Diese Woche KW 45 • Martinslauf“ reduziert.
- **Viewport-adaptive Saison-Ansicht (v9.42):** Die Zeilenhöhe der 3-Monats-Kalender skaliert per CSS-Variable (--cal-row-h = clamp(32px, (100vh - 435px) / 6, 56px)) mit der Fensterhöhe. Alle Monatskarten reservieren 6 Wochenzeilen (einheitliche Kartenhöhe), sodass auch Monate mit 6 Zeilen (z. B. Mai 2027) die Ereigniszeile ohne Scrollen zeigen. Getestet bei 1440x720 und 1280x600.
- **Design System & Martinslauf U-See Synchronisation (v9.41):**
  - **Option 07. Nov (Martinslauf Unterbacher See):** Als Option (5.8 KM · Seerunde / Vorbereitung) in KW 45 und im Finale '26 3-Monats-Kalender (lila gestrichelt, interaktive Bubble) harmonisiert.
  - **Typografie & Farbpalette (Coach-Konsistenz):** Alle Day-Cards im Jahres-Dashboard und Detail-Modal wurden exakt auf die Coach-Designsprache (.apple-day-card, .hero-val-wrap mit .hero-val 2.35rem und .hero-unit 0.65rem KM, CHILL für Ruhetage, #30D158 Apple Green für absolvierte Läufe, #64D2FF Apple Cyan für Heute-Badges und #FF453A für Renntage) umgestellt.
  - **3-Monats-Kalender Layout:** Großzügiges Desktop-Layout (2rem Gap, 26px Border-Radius, 56px Zeilenhöhe, 1.25rem Schriftgröße) konsistent und ohne Clipping layoutet.


- **Kampagnenabschluss Drachenlauf 2026 (v9.35):** Am 24.10.2026 offiziell mit **DNS (Did Not Start)** abgeschlossen. Rationale Entscheidung nach überstandenem respiratorischen Infekt: Der Schutz von Herz-Kreislauf-System und Bronchien steht über dem Rennstart.
- **Gesamtertrag der Kampagne 2026:** **50 Einheiten · 422,4 km · 8.179 Hm** geloggt (Soll-Hm über 12.000). Die aerobe Grundausdauer (VT1 105–118 bpm), das Power-Hiking-Fundament und die intakte Sehnenstruktur wurden zu 100 % erhalten und unbeschadet für die Saison 2027 konserviert.
- **Nächste Saisonziele (Spätherbst 2026 & Saison 2027):**
  1. **Herbst-Abschluss 1 (10k Martinslauf Düsseldorf · 08.11.2026):** **Status: Fest angemeldet am 27.10.2026.** Ziel: **Sub 58:00 min** (Pace: 5:47 min/km, Ø 145–147 bpm, Max 166 bpm) auf Basis der Realdaten von 2025 (59:27 / 5:55 min/km).
  2. **Herbst-Abschluss 2 (Siebengebirgs-Halbmarathon Aegidienberg · 06.12.2026):** **Status: Fest angemeldet am 27.10.2026.** 21,4 km / 360 Hm (Komoot-Streckenprofil [#3389646526](https://www.komoot.com/de-de/tour/3389646526)). **Ziel: Zielkorridor 2:28 – 2:33 Std.** (Pace ~6:55–7:10 min/km @ Ø 128–132 bpm) auf Basis der Realdaten von Erkrath (13,3 km / 333 Hm in 7:12 min/km @ 115 bpm) und Trail Côte d'Opale (24,9 km / 290 Hm in 8:16 min/km @ 129 bpm). Vom Athleten am 11.11.2026 freigegeben.
  3. **Frühjahrs-Anker (07.03.2027 · TV Konzen):** **Belgenbachtrail 30,7 km Strong-Trail de Luxe** (941 Hm · Limit 300 Starter) als primäres sportliches Ziel zur Abrufung der erarbeiteten Langstrecken-Form. Buchungsfenster: Mitte Dezember 2026 nach 7G HM. Nach 7G HM folgt eine 4-wöchige Reset-Phase (Dezember bis 04.01.2027), gezielter 9-Wochen-Aufbauplan startet am 05./06.01.2027.
  4. **Sommerurlaubs-Trail (05.06. – 25.06.2027 · Imst, 2. Standlager & Kaub):** 21-Tage-Rundreise mit Camping-Kraftwagen. Hinfahrt Sa 05.06. via Bodensee ➔ **7 Nächte Standlager Campingpark FiNK (06.–13.06.)** mit Tschirgant Sky Run **TS16 Adventure** (16,9 km · ~850 Hm) am Sa 12.06.2027 ➔ **Lagerwechsel ab So 13.06.** in ein 2. Naturcamping-Standlager (Kandidaten: Hochpustertal/Toblacher See, Seiser Alm/Völs, Lechtal oder Pitztal) ➔ Rückreise-Etappe bis **Kaub am Rhein** am Fr 25.06.2027. Buchung: TS16 bis 31.12.2026 (Frühbucher), **Campingpark FiNK ab 01.02.2027** (Buchungsstart).
  5. **Herbst-Anker (Oktober 2027):** Drachenlauf 2027 (26 km / 1.250 Hm · Revanche auf bekannter Strecke).
  6. **Spätsommer-Kandidat (Mitte September 2027 · Heringer Millen / Luxemburg):** **Ultra-Trail du Mullerthal (UTML · Shorty-Trail: 21 km · ~700 Hm)** (`https://www.utml.lu/`). Reine Felsen-, Sandstein- und Wurzelschluchten der Kleinen Luxemburger Schweiz. 100 % im Sweet Spot (2:15–2:45 h). Fahrtzeit ab Ddorf nur ~2:15 h. Ideale natürliche Klimaanlage in schattigen Moosschluchten.
- **Plan KW 44 (26.10. – 01.11.2026):** Sanfte Wiedereinstiegswoche nach Infekt. Strikt tiefes GA1 (105–115 bpm), 3 kurze Läufe (5–7 km, max. 18–20 km gesamt), Beine lockern, volle Schleimhautregeneration.
- **Archivierung & Reuse-Status (v9.35):** Vollständiger JSON-Export unter `archive/drachenlauf_2026_campaign_data.json` hinterlegt; In-App-Backup-Button (`exportCampaignData()`) im Header aktiv.
- **Athletenprofil & Verletzungshistorie:** Der Athlet hatte **nie** einen Achillessehnen-Vorfall oder Sehnenschäden (die Sicherheitsfrage *„Was riss Hermännsche am Strand von Charita?“* bezog sich historisch auf Hermännsche, nicht auf den Athleten Gerhard!). Sehnen- und Wadenkomplex sind vollständig intakt, beschwerdefrei und voll belastbar. Krafttraining dient der reinen allgemeinen Prävention/Sarkopenie-Prophylaxe, keinerlei Reha.
- **Current Script Version:** `app.js?v=9.46` (in `index.html` and `dist/index.html`).
- **Auth Gate Status:** Active (Apple HIG Modal: *"Was riss Hermännsche am Strand von Charita?"* / Passwort: `achilles`).
- **UI & Modal Design:** Apple HIG flat card architecture (`1.25rem` padding, `16px` border-radius, single merged metric header cards).
- **Data Persistence:** 2-way automatic synchronization between `defaultInitialRuns` (code defaults) and `localStorage` (`drachenlauf_runs`), preventing data loss or missing weekly elevation totals.
- **Tapering Principle Integration (v9.8):** Core rule *„Bewegung erhalten, Beine lockern, Laufgefühl prüfen, keine Ermüdung erzeugen“* active across KW 40–43 phase descriptions, coach headlines, and workout modal popups.
- **Soll- vs. Ist-Architektur (v9.10):** Die ursprünglichen Soll-Planwerte in `appleScheduleData` sowie in der Progressionstabelle bleiben als Planvorgaben unberührt. Die absolvierten Daten sind in `defaultInitialRuns` / `runsData` gespeichert. In den Modals wird dadurch der direkte Soll-Ist-Vergleich korrekt dargestellt.
- **KW 41 Auftakt geloggt (v9.11):** Di 06.10 Rampen Ddorf (8,2 km · 106 Hm · 01:08:00 h · 116 bpm Ø) erfasst und synchronisiert.
- **KW 41 Wochenend-Tausch (v9.12):** Samstag (10.10) auf 12,0 km / 400 Hm Longrun Erkrath und Sonntag (11.10) auf 6,0 km / 0 Hm Locker getauscht. Hero-Bar und Progressionstabelle synchronisiert.
- **KW 41 Zweiter Lauf geloggt (v9.13):** Do 08.10 Locker Rhein (8,0 km · 13 Hm · 01:02:00 h · 105 bpm Ø · 7:45 min/km) erfasst und synchronisiert. Ideal im tiefen GA1-Regenerationsfenster.
- **KW 41 Kern-Longrun geloggt (v9.14):** Sa 10.10 Longrun Erkrath (12,0 km · 400 Hm · 01:52:00 h · 115 bpm Ø · 9:20 min/km) erfasst und synchronisiert. Exakt im GA1-Soll (105–118 bpm), 400 Hm ohne kardiovaskuläre Drift absolviert.
- **KW 41 Abschluss geloggt (v9.15):** So 11.10 Wandern als Ersatz-Einheit (4,5 km · 100 Hm · 100 bpm Ø) erfasst und synchronisiert. Gelenkschonender Ausklang der Tapering-Woche 41 bei regenerativer Herzfrequenz.
- **KW 42 Auftakt geloggt (v9.16):** Di 13.10 Rampen Ddorf (8,0 km · 88 Hm · 01:02:00 h · 117 bpm Ø · 7:45 min/km) erfasst und synchronisiert. Sauber im GA1-Fenster (105–118 bpm) absolviert.
- **KW 42 Zweiter Lauf geloggt (v9.17):** Do 15.10 Locker Rhein (6,0 km · 0 Hm · 00:43:42 h · 113 bpm Ø · 7:17 min/km) erfasst und synchronisiert. Tief im GA1-Bereich (105–118 bpm) absolviert. Tapering-Zustand stabil.
- **Raceday Modal Bekleidungstipp integriert (v9.18):** Im Detail-Modal für den Drachenlauf (KW 43 So 25.10) den Wetter- und Bekleidungshinweis (7–13 °C Prognose: „Vor dem Start nicht zu warm einpacken – leicht frösteln am Start ist die richtige Betriebstemperatur“) sowie Zielzeitkorridor (3:45–4:15 h) und korrekte Distanzangabe (26 km / 1.250 Hm) ergänzt.
- **KW 42 Wochenend-Tausch & KT-Spezifikation (v9.19):** Freitag (16.10) auf „Stabi & Rumpf (Oberkörper)“ ohne Beinbelastung präzisiert. Samstag (17.10) auf 10,0 km / 300 Hm Longrun Erkrath und Sonntag (18.10) auf 4,0 km / 0 Hm Lockertrab getauscht. Hero-Bar und Progressionstabelle synchronisiert.
- **Drachenlauf Modal Fueling-Setup (Lösung A) & Sonnenschutz-Entfernung (v9.20):** Im Detail-Modal für den Drachenlauf (KW 43 So 25.10) das Verpflegungs-Setup auf Lösung A (2× 500 ml Malto-Flasks mit je 40–45 g Malto + Prise Salz am Körper, Wasser an den 6 VPs) festgelegt. Snack-Reserve auf 3–4 Feigen & 30–40 g Marzipan angepasst. Sonnenspray-Hinweis für den Herbstlauf vollständig entfernt.
- **Drachenlauf Zielzeit-Harmonisierung (v9.21):** Im Workout-Modal für den Drachenlauf (KW 43 So 25.10) die Schätzdauer (`estDur`) von veralteten 4:15–4:30 Std. auf die aktuelle Realdaten-Kalkulation (3:45–4:00 Std. bei 7–13 °C und trockenem Geläuf; Puffer bis 4:15 Std.) korrigiert. Soll-Einheiten-Card, Tips-Liste und Rennspielplan synchronisiert.
- **Drachenlauf 4-Phasen-Rennstrategie-Block im Modal integriert (v9.22):** Vollwertigen interaktiven Rennstrategie-Block (`drachenlaufStrategyBlockHtml`) mit Streckenabschnitten, Zeitmarken (3:45–4:00 h Zielkorridor), VP-Stationen, Witterungs-Banner und Siebengebirge-Panorama ins Detail-Modal für Sonntag 25.10. eingebaut.
- **Drachenlauf Wetterprognose auf 7–10 °C sonnig geschärft (v9.23):** Witterungs- und Bekleidungsparameter im Drachenlauf-Modal, Tips-Array und Rennstrategieblock präzisiert (7–10 °C sonnig statt 7–13 °C trocken; Sonnenmaximum ~10 °C am Petersberg-Schlussanstieg). Optimale physiologische Bedingungen ohne kardiovaskuläre Hitzedrift.
- **System-Regel GEMINI.md Sektion 6 implementiert (v9.24):** Anti-Absolutismus & Trade-Off-Direktive fest verankert (Verbot von Scheinsicherheiten wie „identisch“, „völlig ausreichend“, „Königsklasse“, „kein Verlust“; strikte Pflicht zum Ausweisen des physiologischen Preises/Kompromisses bei Vereinfachungen).
- **Strategischer Rahmen 2027–2029 in Sektion 4.D verankert (v9.25):** Verbindlicher 3+1-Wochenrhythmus (3 Läufe / 25–30 km + 1 Studio-Krafttraining), 50/50-Longrun-Modell (Erkrath vs. Rhein ab Haustür), 2+1-Event-Gerüst (Belgenbach, Alpentrail im Familienurlaub, Drachenlauf + lokale 10er) und Trade-Off-/Periodisierungsregeln dokumentiert.
- **KW 42 Kern-Longrun Erkrath geloggt (v9.27):** Sa 17.10 Longrun Erkrath (13,3 km · 333 Hm · 01:35:00 h · 116 bpm Ø · 7:09 min/km) erfasst, synchronisiert und in `defaultInitialRuns` / `runsData` hinterlegt. Wochenstand KW 42: 27,3 km · 421 Hm in 3 Einheiten.
- **KW 42 Garmin-Präzisierung Sa 17.10 Longrun Erkrath (v9.28):** Realdaten anhand von Garmin-Aktivitätsdiagramm nachjustiert: Exakte Nettozeit 01:35:41 h (Pace 7:12 min/km), Ø 115 bpm (GA1), Max 158 bpm (isolierter Peak bei 1:16:33 h), Training Effect: 3,1 Aerob / 0,0 Anaerob.
- **Drachenlauf Modal 2-Phasen-Rennspielplan & Pacing-Freigabe (v9.29):** Detail-Modal für den Drachenlauf (KW 43 So 25.10) auf finalen Rennplan aktualisiert: KM 0–16 kontrolliert bei 120–125 bpm (Glykogensicherung an Ölberg & Löwenburg); Drachenfels-Uphill Freigabe 130–135 bpm; Drachenfels-Downhill als Laktat-Flush (<120 bpm); Petersberg-Schlussanstieg All-in im Power-Hiking (130–135 bpm, Deckel <140 bpm); 2,7 km sanfter Zielabstieg als Easy Rolling mit 5:30–5:45 min/km.
- **Drachenlauf Modal Tape-Cheatsheet mit Durchgangszeiten (v9.30):** Neues, hochkontrastiges Unterarm- / Flask-Tape-Widget mit den 4 Schlüssel-Split-Korridoren (KM 5 @ 0:45 h, KM 11 @ 1:38 h, KM 18,5 @ 2:45 h, KM 23,3 @ 3:30 h, Ziel < 4:00 h) direkt ins Detail-Modal für den Renntag eingebunden. Ergänzt um die goldene Regel: *„Der Puls hat immer Vorrang vor der Uhr!“*
- **Drachenlauf Wetterprognose auf 8–12 °C, bewölkt & ggf. Nieselregen aktualisiert (v9.31):** Witterungs- und Bekleidungsparameter im Drachenlauf-Modal, Tips-Array und Rennstrategieblock präzisiert (8–12 °C, bewölkt, ggf. etwas Nieselregen statt 7–10 °C sonnig). Taktischer Fokus: Optimale Hautkühlung, Kappe gegen Niesel, erhöhte Aufmerksamkeit auf nassen Wurzeln/Steinen.
- **Drachenlauf Wetterprognose auf Herbsttief & Böen 7–8 Bft aktualisiert (v9.32):** Superforecast Königswinter für So 25.10. eingepflegt: 10–11 °C (Windchill gefühlt ~7 °C), Wind 4 Bft mit Böen bis 74 km/h auf exponierten Kuppen (Ölberg/Löwenburg), einsetzender Regen ab 10h (mittags bis 7 mm). Tips-Array, Rennspielplan und Witterungsbanner im Modal aktualisiert: Profilschuhe mit Stollen (Schlamm/Traktionsverlust), winddichte Weste/Jacke, Kappe, leichte Handschuhe. Zielzeitkorridor mit Wind- und Bodenpuffer auf 3:50–4:05 h (max. 4:15 h) angepasst.
- **Drachenlauf Wetter- & Bodenkorrektur auf tiefen Schlamm nach 15–20 l Vorregen (v9.34):** Differenzierung zwischen Himmels- und Bodenlage eingepflegt: Am Lauftag trocken von oben (12–13 °C, 50 % Sonne, Böen 50–70 km/h), aber der Untergrund ist durch 15–20 l/m² Vorregen in der Nacht seifig, tief und stark aufgeweicht! Zwingend Schuhe mit tiefem Stollenprofil erforderlich (erhöhter Schlupf bergauf, Bremskräfte bergab). Zielzeitkorridor realistisch auf 3:50:00 – 4:05:00 Std. (Puffer bis 4:15:00 Std.) korrigiert.

---

---

---

## 🛠️ 2. Operational Modus & Deployment Workflows

### Standard Code Modification & Push Cycle
Whenever modifying code (`app.js`, `index.html`, `styles.css`, or `tokens.css`), ALWAYS execute the following sequence:

1. **Apply Changes** in root workspace files.
2. **Bump Script Version Tag** in `index.html` (e.g. `app.js?v=8.8`).
3. **Synchronize Distribution Directory:**
   ```bash
   cp index.html dist/index.html && cp app.js dist/app.js && cp styles.css dist/styles.css && cp tokens.css dist/tokens.css
   ```
4. **Commit & Push to GitHub:**
   ```bash
   git commit -am "Detailed descriptive commit message (vX.Y)" && git push
   ```
   *(Note: SSH over port 443 with `MacBook Pro` key is fully configured; `git push` runs seamlessly without password prompts).*

### Local Storage & LevelDB Data Extraction Protocol
If the user logs a run or workout via Chrome browser that needs to be permanently baked into `defaultInitialRuns`:
- Inspect `/Users/Gerhard/Library/Application Support/Google/Chrome/Default/Local Storage/leveldb`.
- Parse log files (`.log` / `.ldb`) for `drachenlauf_runs` JSON objects.
- Add extracted objects to `defaultInitialRuns` in `app.js` and mark `appleScheduleData[KW]` entries as `done: true`.

---

## 🎨 3. Best Practices & Design Directives

- **Modal Links:** Always format external links (Komoot, Google Maps, Trace de Trail) using cyan brand styling (`var(--color-brand-cyan)`), SVG icons, `target="_blank"`, and `rel="noopener noreferrer"`.
- **Cumulative Elevation Aggregation:** Ensure `renderCleanHeroBar` and `renderCoachWidget` sum up both `actWkm` and `actWhm` from the merged `runsData` array across all run types.
- **1-Page Document Generation:** For Race Day Cheatsheets or Decision Reminders, use `python-docx` with 0.5-inch margins, 8.5–10pt typography, and styled table borders to guarantee output fits on exactly **1 single printed page**.
- **Coach Communication & Tone Directive:** Niemals übertreiben, keine absoluten Schein-Garantien oder Hyperbeln („100% perfekt“, „Lehrbuch-Beispiel“, „exakt 14 Tage“). Analysen stets sachlich, realistisch, nuanciert und mit Blick auf individuelle Variablen (Restermüdung, Belastungssteuerung, Tagesform) formulieren.

---

## 🏔️ 4. Coach Findings & Race Analysis Summary

### A2. Probedrachenlauf Siebengebirge (27.09.2026 – KW 39)
- **Ergebnis:** **18,0 km · 710 Hm in 03:02:59 h** (Ø Pace: 10:10 min/km, Laufzeit: 1:45:12 h [57.5%], Gehzeit: 1:17:47 h [42.5%]).
- **Herzfrequenz & Belastung:** **Ø 126 bpm** (Max 156 bpm). 75 % der Zeit in Z3 (120–137 bpm), 4 % in Z4 (138–154 bpm), 0 % in Z5. Punktgenaue Einhaltung der Power-Hiking-Vorgabe (120–125 bpm) an den Anstiegen.
- **Leistung & Kadenz:** **209 W Ø Leistung** (Max 518 W), **123 spm Ø Cadence**.
- **Physiologischer Training Effect:** Aerob 4,0 (Starker aerober Ausdauerreiz), Anaerob 0,0. Stabile Homöostase ohne späten Leistungseinbruch.

### A3. KW 40 Zoutelande & Tapering (28.09 – 04.10.2026)
- **Einheiten:**
  - 29.09 (Di): 7,0 km · 116 Hm in 00:57:08 h (Pace: 8:10 min/km, Ø 120 bpm) – Rampen Ddorf
  - 01.10 (Do): 8,0 km · 40 Hm in 01:07:00 h (Pace: 8:23 min/km, Ø 111 bpm) – Locker Rhein
  - 03.10 (Sa): 17,0 km · 409 Hm in 02:45:00 h (Pace: 9:42 min/km, Ø 115 bpm) – Trail Zoutelande Dünen Longrun
  - 04.10 (So): 5,0 km · 79 Hm in 00:44:18 h (Pace: 8:52 min/km, Ø 105 bpm) – Strand & Dünen Auslaufen Zoutelande
- **Wochensumme:** **37,0 km · 644 Hm** (alle 4 Läufe absolviert).
- **Physiologische Analyse:** Strikte Einhaltung des GA1-Fensters (105–115 bpm) beim Dünen-Longrun und Auslaufen. Keine ZNS- oder periphere Überlastung; vollständige Umsetzung des Tapering-Prinzips.

### A4. KW 41 Tapering Erkrath (05.10 – 11.10.2026)
- **Einheiten:**
  - 06.10 (Di): 8,2 km · 106 Hm in 01:08:00 h (Pace: 8:18 min/km, Ø 116 bpm) – Rampen Ddorf
  - 08.10 (Do): 8,0 km · 13 Hm in 01:02:00 h (Pace: 7:45 min/km, Ø 105 bpm) – Locker Rhein
  - 10.10 (Sa): 12,0 km · 400 Hm in 01:52:00 h (Pace: 9:20 min/km, Ø 115 bpm) – Longrun Erkrath
  - 11.10 (So): 4,5 km · 100 Hm in 01:00:00 h (Ø 100 bpm) – Wandern (Ersatz-Einheit)
- **Wochensumme:** **32,7 km · 619 Hm** (alle Einheiten im tiefen bis mittleren GA1 absolviert).
- **Physiologische Analyse:** Exakte Einhaltung des GA1-Fensters (105–118 bpm) bei allen Einheiten. Reiz gesetzt, ohne ZNS- oder Muskelermüdung zu generieren.

### A5. KW 42 Tapering Erkrath (12.10 – 18.10.2026)
- **Einheiten:**
  - 13.10 (Di): 8,0 km · 88 Hm in 01:02:00 h (Pace: 7:45 min/km, Ø 117 bpm) – Rampen Ddorf
  - 15.10 (Do): 6,0 km · 0 Hm in 00:43:42 h (Pace: 7:17 min/km, Ø 113 bpm) – Locker Rhein
  - 17.10 (Sa): 13,3 km · 333 Hm in 01:35:41 h (Pace: 7:12 min/km, Ø 115 bpm, Max 158 bpm, TE 3,1 Aerob / 0,0 Anaerob) – Longrun Erkrath (easy Wald, bisschen nass)
  - 18.10 (So): Lockertrab (4,0 km · 0 Hm) – *steht noch aus*.
- **Zwischenstand KW 42:** **27,3 km · 421 Hm** in 3 Läufen absolviert.
- **Physiologische Analyse (Garmin-Diagramm-Verifikation):**
  - **Kardiovaskuläre Baseline:** **Ø 115 bpm** über 13,3 km und 333 Hm (Pace 7:12 min/km) liegt mitten im kalibrierten GA1-Kernbereich (105–118 bpm VT1).
  - **Spitzen & Belastungsdynamik:** Der Maximalpuls von 158 bpm trat als isolierte Nadelspitze bei 1:16:33 h auf (kurzer steiler Rampenimpuls bzw. Kadenz-Kopplung), gefolgt von sofortiger Rückkehr auf das Grundniveau. Ansonsten blieb das Profil stabil zwischen 110 und 125 bpm gedeckelt.
  - **Vagale Erholung & Drift-Freiheit:** In Bergabpassagen und Geh-/Lockerungsphasen fällt der Puls zügig auf unter 100–105 bpm ab. Keine kardiovaskuläre Drift gegen Ende der Einheit erkennbar.
  - **Training Effect:** Mit **3,1 Aerob** und **0,0 Anaerob** wurde exakt der beabsichtigte Formerhaltungs-Reiz gesetzt, ohne jegliche Laktat-Schuld oder metabolischen Ermüdungsrückstand für die finale Rennwoche (KW 43) zu hinterlassen.

### B. Drachenlauf 2026 (25.10.2026 – KW 43)
- **GPX Track Analysis (`2026-07-10_3098880682_Drachenlauf OG.gpx`):** 24,82 km · 847,6 Hm (GPX) ➔ 1.050 Hm (Offizielles DEM-Höhenmodell).
- **4 Key Climb Blocks:**
  1. KM 3–4: +107.6 Hm auf 1 km
  2. KM 8–13: +211.8 Hm Wellenklettern
  3. KM 17–19: +175.6 Hm Anstieg nach Tiefpunkt (78m)
  4. KM 22–24: +238.2 Hm Drachenfels-Schlussanstieg *(KM 22–23: +147.1 Hm auf 1 km!)*
- **Target Time Plan & Uphill Strategy (2-Phasen-Pacing & Easy Rolling):** **3:45 bis 4:00 Std. (bei 8–12 °C & bewölkt/feucht; Puffer bis 4:15 Std.)** 
  - **Phase 1 (KM 0–16 · Ölberg & Löwenburg):** Uphill Power-Hiking kontrolliert bei **120–125 bpm** (Glykogenspeicher schonen, Laktat-Gleichgewicht wahren).
  - **Drachenfels-Uphill (KM 16–18):** Erste Freigabe auf **130–135 bpm** im Power-Hiking.
  - **Drachenfels-Downhill (KM 18–19):** Moderater, gut laufbarer Abstieg – als **„Laktat-Flush“** nutzen (Puls aktiv auf **<120 bpm** fallen lassen, Beine mit hoher Trittfrequenz rollen lassen, aerob Laktat abbauen). An VP 3 (km 16,5) und VP 4 (Drachenfels) Cola & Salzstangen tanken!
  - **Phase 2 (KM 19–23,3 · Petersberg-Schlussanstieg):** Scharfrichter-Uphill mit **130–135 bpm** im maximalen Power-Hiking (Hand auf Oberschenkel). Energetisch den Tank leerfahren, aber **Pulsdeckel <140 bpm** strikt einhalten, um anaerobe Muskelkrämpfe/Blockaden zu verhindern.
  - **Finish-Phase (KM 23,3–26 · Zielabstieg):** **Easy Rolling** – harmloses Gefälle (4–5 %) ohne Bremskräfte mit **5:30–5:45 min/km** aktiv und schmerzfrei ins Ziel laufen.
  - **6 Verpflegungsstationen (VPs) & Fueling (Lösung A):** VPs bei km 5, 11, 16.5, 18.5, 22.5 & 24. **Taktik:** 2x 500ml Flasks mit Malto (je 40–45g) in der Weste + Wasser & VP-Snacks (Bananen ab km 11, Salzstangen am Drachenfels, Cola ab km 16.5). Minimales Eigengewicht tragen!
  - **Tapering-Philosophie & Nuancierung (KW 41–43):**
    - **Prinzip:** Konservieren statt Aufbauen. Das Risiko am Renntag ist nicht ein Mangel an Höhenmetern, sondern Restermüdung in den Beinen.
    - **KW 41 (Übergangswoche, 35 km / 480 Hm):** Hohe Kontrolle! Die 12 km / 400 Hm Key-Einheit darf KEIN kleiner Probedrachenlauf werden (kein Tempojagen, keine harten Downhills).
    - **KW 42 (Echter Taper, 27 km / 300 Hm):** 10 km / 300 Hm nur als kurzer spezifischer Reiz (mit kurzen zügigen Abschnitten) ohne Muskelermüdung.
    - **KW 43 (Rennwoche):** Frische maximieren, Muskeln locker halten.
- **Individuelle Pulskalibrierung (Athleten-Feedback):**
  - **Echtes GA1 / Sprechgrenze (VT1):** **105–118 bpm** (in diesem Fenster ist flüssige Unterhaltung problemlos möglich, siehe 110 bpm Läufe).
  - **GA2 / Übergangsbereich:** Ab **125–132 bpm** wird die Sprechgrenze überschritten (Vertiefung der Atmung, kein ruhiges Gespräch mehr).
  - **Renntag-Pacing:** Flachpassagen bei **115–125 bpm** halten, Steilanstiege Phase 1 bei **120–125 bpm**, Phase 2 (Drachenfels & Petersberg) bei **130–135 bpm** (Deckel <140 bpm).

### C. Belgenbachtrail 30k (März 2027)
- **GPX Track Analysis (`2026-BBT-StrongTrailDeluxe.gpx`):** 30,39 km · 941 Hm.
- **Timeline Strategy:** 5 Monate nach dem Drachenlauf. Peak-Ausdauer aus dem Drachenlauf überträgt sich direkt; nur moderates Erhaltungstraining (25–35 km/Woche) im Winter erforderlich.
- **Cut-Off & Buffer Table:**
  - Cut-Off 1 (km 18 @ 12:25 Uhr): Target 12:05 Uhr (**+20 Min. Puffer**).
  - Cut-Off 2 (km 26,7 @ 13:35 Uhr): Target 13:22 Uhr (**+13 Min. Puffer**).
  - Zielschluss (km 30,4 @ 14:15 Uhr): Target 13:55 Uhr (**+20 Min. Puffer**).
- **Recommendation:** Bedenkenlos buchen (Grünes Licht).
- **Realdaten-Meilensteine für Cut-Off-Prüfung (Beschluss 07.12.2026 · Start 09:30 / Zielschluss 14:15 / 2026er Schlussläufer TV Konzen 4:50:38):**
  - *Trainingsfokus:* Dauerbelastung bei moderater, laufbarer Profilierung (~30–33 Hm/km) statt kurzer übersteiler Rampenrunden; kein reines GA1-Bummeln (GA1 9:41/km reicht nicht für Cut-Off 2 bei 9:11/km).
  - *Meilenstein 1 (So 31.01.2027 · ISO KW 04 · Erkrath):* **16–18 km / ~550 Hm** bei kontrolliertem Wettkampf-Puls (**Ø 125–132 bpm**) + 20-Min-Trinkalarm (`500 ml / 70 g Malto` + feste Ergänzung). Prüfung gegen Cut-Off 1 (2:55 h / 9:43 min/km) & ~7:00 min/E-km sowie Pulsdrift.
  - *Meilenstein 2 (So 14.02.2027 · ISO KW 06 · Siebengebirge):* **22–24 km / ~700–750 Hm** (km 0–15 bei **122–128 bpm**, letztes Drittel aktiv **130–136 bpm** als Simulation von km 18–26,7 auf müden Beinen) + komplettes **2-Flask-Setup** (Malto + Wasser + Marzipan/Feigen). Prüfung gegen Cut-Off 2 (~7:00 min/E-km), Magenverträglichkeit & späte Downhill-Stabilität.
  - *Regenerations- & KT-Regel:* Vor beiden Meilensteinen am Freitag kein schweres Beinkrafttraining (48h-Fenster); danach 48–72 h Entlastung (Di danach kein Tempoblock an der Fleher Brücke).
  - *Wochen-Leiste Block 1 (Umschaltung ab Mo 04.01.2027 · ISO KW 01–09):* 9 Pills (`KW 01 parkrun` bis `KW 09 Belgenbach` inkl. `KW 04 M1`, `KW 06 M2`, `KW 08 Taper`); Detailplanung rollierend für aktuelle + nächste Woche, spätere Blockwochen als Rahmenplan-Anker. Dezember-Laufpause 09.–22.12. wegen kleiner Haut-OP am Arm (Studio-Beinarbeit an geführten Maschinen ohne Armzug/Stütz bleibt aktiv).

### C2. Sommerurlaubs-Trail Imst & Mittelrhein 2027 (05.06. – 25.06.2027)
- **Reiseroute & 21-Tage-Bogen:**
  - *Etappe 1 (Sa 05.06. – So 06.06.):* Düsseldorf ➔ Lindau am Bodensee (5,5 Std. Fahrt, Einkehr/Rast) ➔ Imst (1,5 Std.).
  - *Etappe 2 (So 06.06. – So 13.06. · 7 Nächte):* Standlager Campingpark FiNK zu Imst (Tiroler Oberland). Vor den Sommerferien (NRW startet erst am 19.07.2027), milde Temperaturen 18–22 °C im Tal, kühle Nächte um 10 °C.
  - *Renntermin TS16:* **Samstag, 12. Juni 2027** (Start Sportzentrum Imst).
  - *Etappe 2b (So 13.06. – ca. Mo 21.06. · Lagerwechsel):* Umzug ins 2. Naturcamping-Standlager (Favoriten: Hochpustertal / Camping Toblacher See, Seiser Alm / Völs, Lechtal / Vorderhornbach oder Pitztal / Jerzens) zur alpinen Erholung und Seilbahn-Höhenwanderungen ohne Rennfokus.
  - *Etappe 3 (ca. Mo 21.06. – Fr 25.06.):* Rückreise gen Norden mit Wohnmobil bis **Kaub am Rhein** (Eintreffen Fr 25.06.2027).
  - *Etappe 4 (Fr 25.06. – So 27.06.):* Ausklang am Mittelrhein (Loreley/Pfalzgrafenstein, bekanntes Trainingsrevier: 15 km / 223 Hm Realdaten-Basis). Finale Heimreise nach Düsseldorf nur noch 160 km (~1:45 h, stressfrei ohne Urlauberstau).
- **Buchungs- & Anmeldefahrplan:**
  - *TS16 Startplatz (`time2win.at` / `my.raceresult.com`):* Frühbuchertarif aktiv bis 31.12.2026. Buchung Mitte Dezember 2026 nach 7G HM.
  - *Campingpark FiNK (`campingfink.tirol`):* **7 Nächte (So 06.06. – So 13.06.2027)** reservieren (Beschluss 08.12.2026). **Buchungsstart erst am 01.02.2027** – direkt am 01.02.2027 buchen.
  - *2. Standlager (ab So 13.06.2027):* Zielauswahl (Dolomiten Toblacher See / Seiser Alm oder Nachbartal) bis Ende Januar 2027 klären und im Februar 2027 parallel zu FiNK buchen.
  - *Kaub am Rhein (25.–27.06.2027):* Camping-Stellplatz am Mittelrhein für 2 Nächte zum Ausklang.
- **Event-Steckbrief TS16:** 16,9 km · ca. 850 Hm (Start/Ziel: Sportzentrum Imst fußläufig vom Campingpark).
- **Streckenverlauf:** Gurgltal-Flachpassage (km 0–3) ➔ sanfter Anstieg Richtung Karrösten ➔ Waldsteig hinauf zur Karrösteralm (Apex ~1.450 m) ➔ Geolehrpfad & Forstwegpassage ➔ Singletrail-Abstieg zurück ins Sportzentrum Imst. Moderate alpine Trails (T2-Niveau), keine ausgesetzten Grate (im Gegensatz zu TS26/TS42 über den Tschirgant-Kamm).
- **Pacing & Pulskorridore (Realdaten-Kalibrierung):**
  - *Anlauf flach (km 0–3):* Strikt GA1 **105–118 bpm** (kein Überzocken im Starterfeld).
  - *Uphill Karrösteralm (km 3–8):* Kontrolliertes Power-Hiking im aeroben Übergangsbereich **120–125 bpm** (maximal 130 bpm).
  - *Downhill (km 8–16,9):* Kontrolliertes Rollen mit hoher Schrittfrequenz, **Pulsdeckel <125 bpm**. Bewusste Tempobremse auf steilen Schotterstücken zum Schutz des Quadrizeps.
  - *Zielzeitkorridor:* **01:45:00 bis 02:05:00 h**. Vormittags beendet; Mittagsjause mit der Familie.
- **Familien- & Wandersynchronisation:** 2-wöchiges Standlager mit täglichen Wanderungen (4–5 Std., 500–700 Hm, T2: Rosengartenschlucht / Muttekopfhütte, Piburger See, Hochzeiger Zirbenweg) und Kultur (Piller Sattel, Ötzi-Dorf, Innsbruck). Null Transfer- oder Trennungsaufwand.
- **Kulturhistorische Anker & Naturpark-Routen:**
  - *Naturpark Kaunergrat (`https://www.kaunergrat.at/`):* Naturparkhaus am Piller Sattel (1.600 m), architektonische Aussichtsplattform „Gacher Blick“ (Tiefblick ins Inntal), 3.500 Jahre alter prähistorischer Brandopferplatz an der Via Claudia Augusta & barrierefreies Piller Moor (Moor-Rundweg mit Holzturm, null Steigung).
  - *Naturpark Ötztal – Archäologische Wege Nord-/Südtirol (`https://www.naturpark-oetztal.at/besuchen/wandern/themenwandern/archaeologische-wege/archaeologische-wege-zwischen-nord-und-suedtirol/`):* Historische Pfade der Gletschermumie Ötzi (Fundstelle Tisenjoch 1991, 5.300 Jahre alte Übergänge nach Südtirol). Gekennzeichnet durch Kupferstelen; u. a. der Archäologische Rundwanderweg Obergurgl (Zirbenwald / Beilsteinalm) und die Steinzeitjäger-Station „Hohler Stein“ bei Vent (Mesolithikum ~8.000 v. Chr.).
- **Dolomiten-Optionen für 2. Standlager / Naturcamping (Woche 2):**
  - *Favorit 1: Hochpustertal / Sextner Dolomiten (Camping Toblacher See):* 205 km / ~2:40 h Fahrt ab Imst via Brenner/Brixen. Camping direkt am Ufer des geschützten Natursees (1.200 m). Direkter Zugang zu Gondelbahnen (Helm auf 2.050 m, Haunold auf 1.500 m) mit sanften, aussichtsreichen Höhenwegen (T2, schwindelfrei). Optimales, flaches GA1-Terrain für Gerhard (ehemalige Bahntrasse im Talboden entlang von Rienz/Drau).
  - *Favorit 2: Seiser Alm / Schlerngebiet (Camping Seiser Alm, Völs):* 175 km / ~2:20 h Fahrt ab Imst. Terrassiert am Fuß des Schlern nahe Völser Weiher (880 m). Seiser Alm als größte Hochalm Europas (1.680–2.000 m, Seilbahn ab Seis) mit weitläufigen, trittsicheren Wirtschaftswegen ohne Absturzrisiko.
- **Physiologischer Trade-Off:** Im Düsseldorfer Flachland können im Vorfeld keine 800-Hm-Abstiege am Stück trainiert werden. Das Studio-Krafttraining (exzentrische Beinpresse/Split Squats) federt den Stoß ab, ersetzt jedoch nicht die periphere Sehnenschlaghärte auf Schotter. Daher ist nach dem TS16 mit moderater exzentrischer Quadrizeps-Ermüdung (DOMS für 48–72 h) zu rechnen; die Downhill-Pace im Wettkampf muss strikt defensiv gewählt werden. Durch die 21-Tage-Architektur steht für die muskuläre Erholung in den Bergen volle Zeit zur Verfügung.
- **Entscheidungs-Gate TS16 vs. TS26 (Beschluss 07.12.2026):** **TS16 (16,9 km · ~850 Hm)** bleibt bis nach dem **Belgenbachtrail (07.03.2027 · 30,7 km · 941 Hm)** der gesetzte Plan. Ein eventuelles Upgrade auf den **TS26 (~26 km · ~1.900 Hm · Grat 2.370 m)** wird erst auf Basis echter Frühjahrs-Realdaten geprüft – und nur unter den Bedingungen: (1) saubere Regeneration nach Belgenbach, (2) Zeitbudget im April/Mai für 2–3 Siebengebirge-Einheiten mit 1.100–1.300 Hm inkl. gezieltem Stock-Training und exzentrischer Beinkraft, (3) bewusster Urlaubs-Trade-Off (höheres DOMS-/Erholungsrisiko für die 2. Urlaubswoche).

### D. Strategischer 4-Jahres-Rahmen 2027–2030 (Sustainable Longevity & Familien-Sync)
- **Kern-Fundament (3+1-Formel):** 3 Laufeinheiten (25–30 km/Woche) + 1 festes Studio-Krafttraining (45–60 Min.).
  - *Dienstag (früh):* **Rampe Fleher Brücke (Düsseldorf)** · 7–8 km (Schrittfrequenz, Uphill-Kraft; vor der Familie/Arbeit beendet um 07:15 Uhr). **Ab 18.01.2027 (Belgenbach-Aufbau):** 1× alle 7–10 Tage gezielter Tempohärte-Block bei **135–142 bpm** (20–25 Min. Rampen-Wiederholungen oder 2× 12 Min. Tempoblock nach 15 Min. Einlaufen < 118 bpm). Trade-Off: präzise HF-Steuerung und sichere Beleuchtung, aber keine technische Trail-Trittsicherheit (bleibt Wochenend-Longrun in Erkrath/Siebengebirge).
  - *Mittwoch:* Ruhetag / passive Erholung.
  - *Donnerstag (früh):* 7–8 km flach am Rhein, strikt GA1 (105–115 bpm). Null Impact auf den Tag.
  - *Freitag:* **Krafttraining Studio (45–60 Min.):**
    - Sehnenpanzerung via Heavy Slow Resistance (HSR) an Waden/Beinpresse (Achillessehnenschutz).
    - Exzentrische Quadrizeps-Konditionierung (Bulgarian Split Squats / Slow Leg Press) als Downhill-Ersatz im Flachland.
    - Becken-/Rumpfstabilität (Gluteus medius, Planks, Rücken) gegen Ermüdungseinbrüche ab km 15.
  - *Samstag / Sonntag:* Longrun 12–15 km (GA1 105–118 bpm, Start frühmorgens vor dem Familienfrühstück).
  - *Montag:* Fester Ruhetag nach dem Wochenende. Mindestens 48h Regenerationsfenster zwischen allen Einheiten für Sehnen und ZNS.
- **Wochenend-Logistik (Das 50/50-Modell):**
  - *Woche A (Erkrath / Neandertal):* 12–14 km mit 250–350 Hm (Fahrzeit 2×20 Min.). Erhalt der Trittsicherheit und Steigmuskulatur.
  - *Woche B (Rhein ab Haustür):* 12–14 km flach (0 Min. Fahrzeit). Reiner aerober Zeit-auf-den-Beinen-Reiz. Bei Bedarf 2–3 Brückenquerungen (60–100 Hm).
- **Event-Gerüst („2+1“-Modell):**
  1. *Frühjahrs-Anker (Anfang März):* Belgenbachtrail (18,7 km / 600 Hm oder 30 km / 940 Hm).
  2. *Sommerurlaubs-Trail (Juni):* 21 Tage Rundreise Düsseldorf ➔ Imst (TS16 am 12.06.) ➔ Kaub am Rhein (25.06.).
  3. *Herbst-Anker (Ende Oktober):* Drachenlauf (26 km / 1.250 Hm) oder adäquater Mittelgebirgstrail.
  4. *Spontane lokale Temporeize:* 1–2 lokale 10-km-Läufe im Raum Düsseldorf (z. B. Martinslauf Unterbacher See, Neanderthal-Lauf) unvorbereitet aus dem Training mitgenommen (2,5 h Gesamtabwesenheit).
- **Periodisierungs- & Trade-Off-Regeln:**
  - *Basis-Modus (Sommer/Winter):* 14-tägiger Erkrath-Rhythmus schont Familienzeit, führt jedoch zu schrittweisem Abbau der exzentrischen Bergab-Härte (>800 Hm).
  - *Peak-Modus (6–8 Wochen vor Belgenbach & Drachenlauf):* Erkrath wird wöchentlich gelaufen und auf 14–18 km mit 350–450 Hm gesteigert, um die nötige muskuläre Bremskraft und Sehnensteifigkeit rechtzeitig aufzubauen.
  - *KT-Timing-Regel:* Wenn der Longrun samstags stattfindet, freitags kein schweres Bein-KT (nur Rumpf/Oberkörper) oder KT auf Mittwoch vorziehen.
- **Sommerpausen-Format (vorgemerkt für Juli – Mitte August):**
  - *Lockeres „Swim & Run“:* 5–6 km locker zum See traben (z. B. Unterbacher See, strikt GA1 < 118 bpm), 15–20 Min. ins Wasser zur Abkühlung und Gelenkentlastung (Zero Impact), danach entspannt zurück oder am See ausklingen lassen. Dient dem Motivationserhalt und der aktiven Regeneration ohne Trainingsdruck (ersetzt keine exzentrische Trail-Belastung).
- **Verpflegungs-Basis 2027 (abgeleitet aus 7G-HM Realdaten 06.12.2026):**
  - *Bewährte Mischung:* **70 g Maltodextrin auf 500 ml Softflask** (14%-Lösung; bei Ø 138 bpm magenverträglich getestet; Konzentration nicht weiter erhöhen). Realaufnahme 7G-HM: ~2/3 Flask (~330 ml / ~45 g KH) + 4× ~70 ml Tee + 4× ~30 g Banane + max. 2× 30 ml Cola ab VP 3 ≈ ~670 ml (~260 ml/h) und ~76 g KH (~30 g/h) bei 0 °C.
  - *Trinkrhythmus:* **20-Minuten-Trinkalarm (Garmin Vibration)** mit 2–3 kräftigen Schlucken pro Signal, um die 500-ml-Flask zuverlässig in 1,5–2 h zu leeren.
  - *2-Flask-Setup (ab ~30 km / Belgenbachtrail):* Flask 1 mit 500 ml / 70 g Malto + Flask 2 mit 500 ml klarem Wasser (zum Nachspülen der 14%-Lösung) + ab der 2. Stunde Ergänzung über **Marzipan/Feigen** bzw. VP-Banane/Tee/Cola auf Zielkorridor ~45–55 g KH/h und ~400–500 ml/h (temperaturabhängig).
  - *Praxistest:* Ab Ende Januar bei 2 langen Einheiten (> 18 km) unter Belastung testen.

---

## 📂 5. Key File Locations

- `HANDOFF_AND_PROJECT_STATE.md` ➔ `/Users/Gerhard/Desktop/running_guide/HANDOFF_AND_PROJECT_STATE.md`
- `archive/drachenlauf_2026_campaign_data.json` ➔ `/Users/Gerhard/Desktop/running_guide/archive/drachenlauf_2026_campaign_data.json` (Vollständiges Kampagnen-Backup)
- `preview_2wochen.html` ➔ `/Users/Gerhard/Desktop/running_guide/preview_2wochen.html` (Akzeptierter 14-Tage Apple-Minimal Blueprint für Nov/Dez)
- `Trail_Cote_dOpale_Race_Day_Cheatsheet.docx` ➔ `/Users/Gerhard/Desktop/running_guide/Trail_Cote_dOpale_Race_Day_Cheatsheet.docx`
- `Belgenbachtrail_30k_Decision_Reminder.docx` ➔ `/Users/Gerhard/Desktop/running_guide/Belgenbachtrail_30k_Decision_Reminder.docx`
- `Die_Reise_der_zwei_Neandertaler.pages` ➔ `/Users/Gerhard/Desktop/running_guide/Die_Reise_der_zwei_Neandertaler.pages`
- `Die_Reise_der_zwei_Neandertaler.docx` ➔ `/Users/Gerhard/Desktop/running_guide/Die_Reise_der_zwei_Neandertaler.docx`
- `2026-07-10_3098880682_Drachenlauf OG.gpx` ➔ `/Users/Gerhard/Desktop/running_guide/2026-07-10_3098880682_Drachenlauf OG.gpx`
- `belgenbachtrail.gpx` ➔ `/Users/Gerhard/Desktop/running_guide/scratch/belgenbachtrail.gpx`
- `strategie.html` (Web-Präsentation) ➔ `https://gerryagainagain.github.io/trailrunning/strategie.html`

---

## 🔄 6. Multi-Race Reuse & Archiving Blueprint (Saison 2027+)

Die Codebase ist vollständig modularisiert und dafür vorbereitet, für neue Zielwettkämpfe (z. B. Belgenbachtrail 30k Ende März 2027 oder Drachenlauf Oktober 2027) adaptiert oder geklont zu werden:

### A. Gesicherte Datenbasis 2026
1. **JSON-Archivdatei:** Unter `archive/drachenlauf_2026_campaign_data.json` liegt der unveränderliche Export aller 50 Einheiten, Zonen, Metriken und Phasen.
2. **In-App Backup:** Der Header-Button `Backup 💾` triggert die Funktion `exportCampaignData()` und generiert jederzeit einen frischen JSON-Download.
3. **Persistenz in `app.js`:** Alle 50 Läufe verbleiben fest in `defaultInitialRuns`, sodass auch bei geleertem Browser-Cache kein Datenverlust auftritt.

### B. Leitfaden zur Umschaltung auf einen neuen Wettkampf (z. B. Belgenbach 2027)
Wenn ein neuer Trainingszyklus gestartet wird, sind in `app.js` nur 4 zentrale Konfigurationsobjekte anzupassen:
1. **`phaseData` (Zeilen 6–67):** Definition der Trainingsphasen (z. B. Phase 1: Winter-Grundlage, Phase 2: Hügel & Kraft, Phase 3: Spezifischer Belgenbach-Aufbau, Phase 4: Tapering).
2. **`kwMap` (Zeilen 69–84):** Zuordnung der Kalenderwochen zum Zieltermin (z. B. KW 02 bis KW 12 für Ende März).
3. **`appleScheduleData` (Zeilen 1350ff.):** Soll-Wochenpläne mit Distanz-, Höhenmeter- und Ruhetagsvorgaben.
4. **`defaultInitialRuns` (Zeilen 86ff.):** Entweder die 2026er Läufe als historische Baseline behalten oder neue Einheiten für 2027 chronologisch oben anfügen.
5. **Rennstrategie-Block (`workoutDetailsModal`):** Tausch der Durchgangszeiten und Streckenabschnitte gegen das Belgenbachtrail-Profil (bereits voranalysiert: 30,4 km / 941 Hm / Cut-Offs bei km 18 und km 26,7).

### C. Akzeptierter v10.5 Layout-Blueprint (Der finale Master-Standard)
Vom Athleten am 31.10.2026 final abgenommener und freigegebener UI-Standard:
1. **Master-Referenzdateien:** 
   - [`preview_klassischer_3monats_kalender.html`](file:///Users/Gerhard/Desktop/running_guide/preview_klassischer_3monats_kalender.html) (Der finale 3-Monats-Kalender im 1.440px-Maximalformat mit 2.2rem Monats-Headlines, roten Sonntagsziffern, durchgehenden Farb-Balken und zentrierter Ziel-Bubble)
   - [`preview_jahres_dashboard.html`](file:///Users/Gerhard/Desktop/running_guide/preview_jahres_dashboard.html) (Master-Dashboard mit Segmented Control & luftigem Wochenkalender)
2. **Apple HIG Segmented Control Header:**
   - Schlanker, satinierter Umschalter im Kopf: `[ 📅 Diese Woche ]` vs. `[ 🧭 Saison 2027 ]`.
   - *State Persistence:* Standardmäßig landet der Athlet immer auf der aktuellen Woche.
3. **Reiter 1 (`Diese Woche` · Luftiger Wochenkalender / Reiner Alltag):**
   - **Großzügige Kalenderspalten:** 160 px Mindesthöhe pro Tag (`Mo 26` bis `So 01`) mit spürbarem Weißraum.
   - **Klare visuelle Hierarchie:**
     - Tag & Datum oben links, Status-Check (`✓ Absolviert`) bei geloggten Läufen.
     - Große Hero-Ziffern (`4,0 km`, `Studio`, `6,0 km · +3 Steigerungen` / Ruhetag: feiner Strich `—`).
     - Aktueller Tag subtil mit Cyan-Glow akzentuiert.
     - Unten: Art der Einheit (`Locker GA1`, `Rumpf & Stabi`).
   - **Vorschau-Woche:** Liegt als ruhiges, kompaktes Grid darunter (`opacity: 0.65`), dient als Orientierung für den anstehenden Wettkampf (Martinslauf).
4. **Reiter 2 (`Saison 2027` · Der klassische 3-Monats-Kalender):**
   - **Maximales Desktop-Format (1.440 px):** Monumentale Monats-Headlines (`April`, `Mai`, `Juni`) in 2.2rem zentriert.
   - **Radikale Reduktion (Null Subcopies):** Keine Fußnoten, keine Wochentags-Header (`MO...SO` entfernt), keine Tagesanzahl (`30 Tage` entfernt).
   - **Rote Sonntagsziffern:** Nur die Ziffern der Sonntagsspalte sind in markantem Rot (`#FF453A`) gefärbt für sofortige intuitive Wochenorientierung.
   - **Echte durchgehende Periodisierungs-Balken:**
     - *Blau durchgehend:* Spezifischer Aufbau (ab 06. Jan in Q1 bis Anfang März).
     - *Rot leuchtend (🏁):* Gesetzte Renntage (07.03. Belgenbach 30k, 12.06. TS16 Imst, 24.10. Drachenlauf).
     - *Grün durchgehend:* 2-wöchige Regenerationsbalken nach den Hauptläufen.
     - *Gelb durchgehend (in Q2):* Der 21-Tage Campingurlaub (05.–25.06.) in Tirol & Kaub.
     - *Lila gestrichelt:* Unverbindliche Optionen (03.07. Primiero Dolomiti Marathon 26k, 05.09. Opal, 11.09. UTML Müllerthal, 05.12. 7G HM).
   - **Minimaler Header & Ziel-Bubble:**
     - Oben links nur das einzelne Wort der Jahreszeit: `Winter`, `Frühling`, `Sommer`, `Herbst`.
     - In der Bubble unter den Kalendern zentriert nur das Ziel: z. B. `🏁 Ziel: 07. März · Belgenbachtrail (30,7 km · 941 Hm)`.
5. **Vollständig entfallene Altlasten:** Keine Landkarte, kein iCal-Export, kein SVG-Expeditionspfad, kein OCR-Screenshot-Import, keine Footer-Legende.











