---
trigger: always_on
---

# Verbindliche Prozeduren & Deployment-Protokoll

Wiederkehrende Aufgaben werden nicht improvisiert, sondern streng nach diesen Checklisten abgearbeitet.

---

## 1. Prozedur: Wettkampf eintragen oder auf `Angemeldet` umstellen
Alle **5 Stellen** in `index.html` prüfen und konsistent pflegen:
1. `getPhase(mIdx, d)` — `'race'` (orange) für geplante/angemeldete Läufe, `'option'` (lila) für Optionen.
2. Kalender-Klick-Statuszeile — Datum ohne führende Null, Status exakt `Angemeldet` (kein `Fest angemeldet`), Link `Offizielle Website ↗`, `openRaceDrawer(...)`.
3. `seasonCardsData` — chronologisch im richtigen Quartal, `isConfirmed: true`, `isRegistered: true` (bei Anmeldung), korrektes Cover-Bild, `heroMetric` bei flachen Läufen.
4. `raceBriefings` — `isRegistered: true` (bei Anmeldung), `organizerLabel: 'Offizielle Website ↗'`, keine verbotenen Inhalte (keine Gels, Schuhe, Recovery, unaufgeforderte Zielzeiten).
5. `season_all` Drawer — chronologisch einsortieren, `<span class="badge-registered-inline">ANGEMELDET</span>` setzen.

**Pflicht-Check vor Commit:**
- `grep -n -i "fest angemeldet\|gel\|schuh" index.html` (darf keine Treffer in Briefings/Statuszeilen liefern).

## 2. Prozedur: Bild oder Streckenkarte austauschen
1. Vor dem Überschreiben immer beide bestehenden Dateien prüfen (`assets/<race>_cover.*` für Shelf-Foto vs. `assets/<race>_route_map.*` für Modal-Streckenkarte), damit niemals ein Foto durch eine Karte ersetzt wird (oder umgekehrt).
2. Datei nach `assets/` **und** `dist/assets/` speichern.
3. Cache-Buster `?v=X.Y` in `index.html` am Bildpfad setzen.

## 3. Prozedur: Realdaten / Lauf loggen
- Immer synchron in **beiden** Quellen verankern (nie nur lokal in einer Datei):
  - `app.js` (`defaultInitialRuns`)
  - `index.html` (`seedDefaultRuns` und `weeksData`)
- Keine medizinischen oder fremden Neben-Hinweise unaufgefordert in Fokus- oder Tageskarten schreiben.

## 4. Prozedur: Release, Git & Hosting (Anti-FTP & No-Althoster-CI/CD)
- **Live-System:** `https://gerhardschmal.de/trail/` (DomainFactory cPanel: `/public_html/gerhardschmal_de/page/trail/`).
- **Rollentrennung:** Git & GitHub (`origin/main`) dienen ausschließlich als Backup, Historie und SSOT.
- **Striktes Verbot:** Reines FTP (Cyberduck, FileZilla) sowie automatisierte GitHub-Action-Pipelines zu Althostern (DomainFactory, IONOS) sind untersagt.
- **Veto- & Mecker-Pflicht:** Fordert der Nutzer künftig FTP-Programme oder Git-to-FTP-Pipelines zu Althostern, sofort widersprechen und auf dieses Verbot verweisen.
- **Pflicht-Schritte bei jeder Code-Änderung:**
  1. `styles.css?v=X.Y` in `index.html` hochzählen (steuert automatisch die Header-Versionsanzeige).
  2. Synchronisieren: `cp index.html dist/index.html && cp app.js dist/app.js && cp styles.css dist/styles.css && cp tokens.css dist/tokens.css`
  3. Git Commit & Push auf `origin/main`.
  4. Dem Nutzer kurz und exakt nennen, welche Dateien per Drag & Drop in den cPanel File Manager gezogen werden müssen.

## 5. Regel-Pflege (Chat-übergreifendes Gedächtnis)
- Niemals „merke ich mir“ im Chat versprechen.
- Bei jeder grundsätzlichen Korrektur durch den Nutzer sofort einen konkreten 1-Zeilen-Vorschlag für die passende Datei unter `.agents/rules/` (`verhalten.md`, `training.md`, `ui-copy.md` oder `procedures.md`) vorlegen und nach Freigabe dort committen.
