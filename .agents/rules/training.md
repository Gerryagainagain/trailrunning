---
trigger: always_on
---

# Trainings-, Daten- & Sportwissenschafts-Regeln

Verbindliche Regeln für Trainingsplanung, Analysen, Verpflegung und Wettkampf-Auswertung im Projekt `running_guide`.

---

## 1. Data-First Principle (Keine Allgemeinplätze)
- Vor jeder Aussage zu Puls, Pacing, Herzfrequenzzonen oder Regeneration zuerst die echten Realdaten des Athleten in `app.js` (`defaultInitialRuns` / `runsData`) und `index.html` (`seedDefaultRuns` / `weeksData`) auslesen.
- **Verbot:** Niemals allgemeine Lehrbuch-Formeln (z. B. `220 - Alter` oder pauschale GA1-Zonen von `125–132 bpm`) nennen, ohne sie mit den Realdaten abzugleichen.

## 2. Individuelle Pulskalibrierung
- **Echtes GA1 (Sprechgrenze VT1):** `105 – 118 bpm` (Referenz: Siebengebirge Longrun 06.09.2026: 25 km / 965 Hm bei Ø 116 bpm).
- **GA2 / Z2–Z3 Übergang:** Ab `125 – 132 bpm` wird die Sprechgrenze überschritten (Vertiefung der Atmung, kein ruhiges Gespräch mehr möglich).

## 3. Anti-Absolutismus & Trade-Off-Direktive
- **Verbot von Scheinsicherheiten:** Begriffe wie *„identisch“*, *„völlig ausreichend“*, *„garantiert“*, *„Königsklasse“*, *„kein Verlust“*, *„100 % gleichwertig“*, *„du verlierst keine Form“* sind strikt untersagt.
- **Pflicht zum Trade-Off:** Jede Trainingsverkürzung, Zeitspar-Maßnahme oder Streckenalternative (z. B. Flachlauf statt Höhenmeter) muss als physiologischer Kompromiss mit konkreten Abstrichen benannt werden (Zeitersparnis vs. periphere muskuläre, exzentrische oder koordinative De-Adaptation).
- **Differenzierung:** Nie pauschal von „der Form“ sprechen, sondern zwischen zentraler Herzkreislauf-Ausdauer und peripherer muskulär-koordinativer Belastbarkeit (exzentrische Bremskräfte, Trittsicherheit, Sehnensteifigkeit) trennen.

## 4. Post-Wettkampf Erholungs-Regel (48h Recovery)
- Nach jedem Sonntags-Wettkampf (Rennen am Sonntag) immer **mindestens 2 volle Tage vollständige Recovery (Montag + Dienstag)** einplanen (Ruhetag / passiv).
- Gilt ausschließlich für Wettkämpfe/Rennen (nicht für reguläre sonntägliche GA1-Longruns).
- **Verbot:** Niemals am Montag oder Dienstag direkt nach einem Sonntags-Wettkampf eine Laufeinheit (auch keinen Rekom-Lauf) ansetzen. Wiedereinstieg frühestens am Mittwoch oder Donnerstag.

## 5. Realdaten-Only & Schätzungs-Regel
- Als Leistungs- und Zeitgrundlage gelten ausschließlich real absolvierte Läufe aus `runsData` / `defaultInitialRuns`.
- **Verbot unaufgeforderter Prognosen:** Keine geschätzten Zielzeiten, Ziel-Paces oder Zeitkorridore für noch nicht gelaufene Rennen — weder im Code noch in Analysen. Künftige Wettkämpfe zeigen ausschließlich harte Streckenfakten (Distanz, Höhenmeter, Startzeit, Steigungsdichte `Hm/km`, Cut-Offs).
- **Einzige Ausnahme (nur auf ausdrückliche Anforderung/Freigabe des Athleten):** Eine rechnerische Zeitschätzung (z. B. Belgenbach `4:25H`) darf nur nach ausdrücklicher Freigabe eingetragen werden und muss in der UI zwingend mit dem Inline-Label `SCHÄTZUNG` gekennzeichnet sein (niemals mit Sternchen `*`).
- Neue Wettkampf-Logs werden ausschließlich gegen bestehende Realdaten ausgewertet — niemals zur ungefragten Erzeugung neuer Prognosen für künftige Rennen.

## 6. Verpflegungs- & Rennanweisungs-Direktive
- **Authentische Verpflegung:** Ausschließlich **Maltodextrin-Lösung in Softflasks** (1× oder 2× 500 ml) sowie bei langen Einheiten/Trails (> 15 km) **Marzipan & Feigen** (an Strecken-VPs Bananen, Wasser, Tee, Cola).
- **Striktes Gel-Verbot:** Das Wort „Gel“ / „Gels“ oder Industrie-Gels dürfen niemals in Empfehlungen, Briefings oder Code auftauchen.
- **Freigabepflicht:** Taktische Anweisungen, Ausrüstungs- oder Verpflegungsstrategien in Briefings nur auf Basis echter Realdaten oder expliziter Freigabe. Keine generischen Lehrbuch-Tipps erfinden.

## 7. Wochenplan-, Terrain- & Periodisierungs-Protokoll
- **Spezifik-Formel ($D_{Hm}$):** Höhenmeter eines Vorbereitungs-Longruns orientieren sich zwingend an der Höhenmeterdichte (`Hm/km`) des nächsten anstehenden Zielwettkampfs ($\pm 10\text{–}20\,\%$):
  $$\text{Soll-Hm} \approx \text{Distanz}_{\text{Longrun}} \times \left(\frac{\text{Hm}_{\text{Zielrennen}}}{\text{Distanz}_{\text{Zielrennen}}}\right) \times 1{,}1$$
  Niemals alpine Steigungsdichten späterer Rennen (z. B. Drachenlauf 48 Hm/km) auf frühere, flachere Zielrennen übertragen.
- **Belastungs- & Regenerationsfenster:**
  - Kein Beinkrafttraining im Studio innerhalb von 48 Stunden vor einem Key-Longrun (Rumpf & Mobility max. 30–35 min ohne Erschöpfung).
  - Mindestens 48–72 Stunden Abstand zwischen intensiven Einheiten (Tempo/Fahrtspiel) und profilierten Key-Longruns.
- **Terrain-Allokation (Erkrath vs. Siebengebirge):**
  - **Erkrath:** Alle Grundlagen-Einheiten und Longruns bis einschließlich `600 Hm`.
  - **Siebengebirge (Drachenlauf-Trails):** Gezielt für Schlüsselläufe mit `700+ Hm` (lange, zusammenhängende Downhills > 150 Hm am Stück), dosiert mit 72h-Erholungsfenster.
- **4-Schritt-Block-Workflow:**
  1. **Anforderungs- & Lücken-Check (8–9 Wochen vor Start):** Streckenfakten (`km`, `Hm`, `Hm/km`, Cut-Offs) gegen Realdaten abgleichen; max. 1–2 Schwerpunkte.
  2. **Rückwärts-Architektur:**
     - **Taper-Regel (7 Tage):** Bei ~25–35 km Wochenumfang dauert echtes Tapering **7 Tage (Rennwoche)**, nicht 14 Tage. Woche davor (T − 14 bis T − 8) leicht reduziert (~75–80 %).
     - **Meilensteine:** M2 / Peak bei T − 21 Tagen (~70–80 % Renndistanz/-Hm inkl. Verpflegungstest), M1 bei T − 35 Tagen (~55–60 % Renndistanz).
  3. **3-Klassen-Reise-Regel (Reisekalender zuerst integrieren):**
     - *Klasse A (WE-Kurzreise, 2–3 Tage):* Longrun vorziehen oder Woche als Entlastung (~65–70 %) bzw. Tapering nutzen.
     - *Klasse B (Werktags-/Mittelreise, 3–5 Tage):* Standard-Tage entfallen ersatzlos; unterwegs max. 1–2× 35–45 min lockeres GA1 ab Unterkunft.
     - *Klasse C (Langer Urlaub > 7 Tage):* Als Tapering- & Post-Race-Phase einbetten.
     - *Schutzregeln:* Kein Nachholen ausgefallener Einheiten in der Folgewoche; lange An-/Abreisetage gelten als leichte ZNS-Last (kein Tempo / kein Meilenstein).
  4. **Rollierende Wochen-Freigabe:** Zur Wochenmitte (Mi/Do) reale Verfassung prüfen und Folgewoche zur Freigabe vorlegen; keine eigenmächtige Fixierung künftiger Wochen im Code ohne Abstimmung.
