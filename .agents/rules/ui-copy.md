---
trigger: always_on
---

# UI-, Copy- & Design-Konventionen

Verbindliche Gestaltungs- und Textregeln für das gesamte Frontend (`index.html`, `styles.css`, `tokens.css`, `app.js`).

---

## 1. Design-System & Tokens
- Bei allen UI- und CSS-Änderungen strikt die Tokens aus `DESIGN.md` und `tokens.css` verwenden.
- Keine Hartcodierung fremder Farb-Hex-Codes oder unvollständiger Inline-Styles außerhalb der definierten Tokens.

## 2. Status, Begriffe & Copy
- **Wettkampf-Status (genau 3 Stufen):**
  1. `Option` — lila gestrichelt im Kalender (`'option'`), `isConfirmed` nicht gesetzt, lila Akzent.
  2. Geplant — orange im Kalender (`'race'`), `isConfirmed: true`, ohne `ANGEMELDET`-Badge.
  3. `Angemeldet` — orange im Kalender (`'race'`), `isConfirmed: true`, `isRegistered: true`, `ANGEMELDET`-Badge.
  - **Verbot:** Niemals Zusätze wie `Fest angemeldet` verwenden — immer nur `Angemeldet`.
- **Keine Feiertags-Texte auf Trainingswochenkarten:** Auf Wochen- und Tageskarten (`weeksData`) keine Feiertags-Bezeichnungen wie `Heiligabend`, `1./2. Feiertag`, `Silvester` oder `Neujahr` verwenden (gelbe Feiertags-Micro-Dots im Jahreskalender 2027 bleiben unberührt).
- **Kein Büro-Sprech in der UI:** Keine `Q1`–`Q4`-Labels in sichtbaren Texten; immer Monatsbereiche (`Jan – März 2027`, etc.).
- **Datumsformat (genau 2 Formen, immer ohne führende Nullen und ohne `2027` im laufenden Saisonjahr):**
  - *Kompakt* (Shelf-Karten, kurze Querverweise): `7.3.`, `16.1.`, `1.8.`, `26.–30.3.` (nie `07.03.` oder `01.08.`).
  - *Ausgeschrieben* (`SAISON 2027`-Liste, Modal-Untertitel, Kalender-Statuszeilen): `16. Januar`, `7. März`, `Samstag, 16. Januar` — **ohne** redundantes `2027`.
  - *Jahreszahl nur bei Abweichung:* Ausschließlich für andere Jahre (z. B. 2026er Rückblicke wie `8. November 2026`, `6. Dezember 2026`) sowie in übergeordneten Kontext-Überschriften (`Trailrunning 2027`, `SAISON 2027`, `Jan – März 2027`).
  - *Kein doppeltes Datum* in Detailzeilen (z. B. `Startzeit: 14:00 Uhr`).
- **Reise-Karten im Shelf:** Einwort-Headlines (`Holland`, `Halle`, `Sing!`, `re:publica`, `Tirol`, `Kaub`; Ausnahme: konkrete Orts-/Hausnamen wie `Chalet du Tchession`).
- **Organisator-Link im Modal & Kalender:** Einheitliches Label `Offizielle Website ↗` (keine Mischformen wie `Offizielle Ausschreibung ↗`, `Offizielle Infos ↗` oder `Ausschreibung & Infos ↗`).
- **Schätzungen:** Nur nach ausdrücklicher Freigabe des Athleten; dann zwingend mit Inline-Label `SCHÄTZUNG` (nie Sternchen `*`).

## 3. Shelf-Karten-Hierarchie (3 Stufen)
- **Reise-Cards (`isTrip: true`):** Statisch (`cursor: default`), kein Hover-Effekt, keine Pfeil-Pill, gelbes `REISE`- oder `URLAUB`-Badge.
- **Option-Races:** Klickbar, lila Datum/Akzent, neutrale Apple-Glass-Pfeil-Pill.
- **Geplante / angemeldete Races:** Klickbar, oranger Hover-Glow (`.is-confirmed-race`), Pfeil-Pill wechselt bei Hover auf Brand-Orange, Hero-Höhenmeter in Brand-Orange.
- **Flache Läufe ohne relevante Hm** (z. B. Martinslauf, Straberger Cross): Distanz als Hero-Metrik (`10K`, `5,75K`) statt `+10M`.

## 4. Hero-Typografie & Einheiten
- Große Einheiten (`K`, `M`, `H`) auf Desktop-Wochenkarten und Race-Hero-KPIs; proportionale Ziffern mit engem Kerning bei Hero-Zahlen.
- Im Race-Modal-Header: reine, rahmenlose 3-Werte-Hero-Reihe (`Distanz`, `+Hm` in Weiß, `Startzeit` bzw. freigegebene `Schätzung`) — keine 5er-Kachel-Leiste.

## 5. Race-Modal & Höhenprofil-SVG
- **3 Reiter mit fester Höhe:** `Strecke` · `Raceplan` · `Verpflegung` (kein vertikales Springen beim Umschalten).
- **Strikt verboten im Briefing:** Schuhe/Schuhwerk, Recovery-Blöcke, Gels, `Master Cockpit`-Wording, Fake-macOS-Fensterrahmen/Ampeln.
- **Höhenprofil-SVG (`renderRaceModalElevation`):**
  - VPs und Abschnitt-Distanzen stehen oben.
  - Steilstücke `> 10 %` sind in der Kurve rot markiert.
  - Nur **Strecken-Cut-Offs** (kein Zielschluss) werden als gestrichelte rote Vertikallinie (`var(--color-brand-red)`) mit kompaktem Zeit-Label unten auf der KM-Achsen-Ebene dargestellt (inkl. Kollisionsschutz zu nahen KM-Ticks).
- **Option-Races (kein Modal):** Reine Optionen erhalten **kein** eigenes Briefing-Modal und kein Höhenprofil; Shelf-Karte (`externalUrl`), Kalender-Statuszeile und `SAISON 2027`-Liste verlinken direkt auf `Offizielle Website ↗`.
- **Kleine / flache Läufe (z. B. Straberg, Martinslauf):** Nutzen das kompakte Text-Modal (`sections`) ohne Streckenkarte, GPX-Profil und 3-Reiter-Navigation.
- **Kein Modal für parkrun:** Bleibt schlank auf Tageskarte + normalem Logging-Sheet.

## 6. Strecken-Tab & Sekundär-UI
- **Strecken-Vergleich-Tab:** Rahmenloses Single-Surface-Layout; Default-Modus kumulatives `D+`; Profil-Modus auf tiefsten Track-Punkt = `0 m` normiert; Default-Tabelle auf relevante Vergleichstracks begrenzt (Rest im Pool).
- **Monochrome Sekundär-Links:** Externe Profil-Links (`UTMB ↗`, `my.raceresult ↗`) im `SAISON 2027`-Modal strikt monochrom ohne Signalfarben.
- **Saubere Status-Marker:** Keine doppelten Häkchen (`✓ ✓`) auf mobilen Wochenkarten.
