# Mod4Comp

WordPress-Block-Theme für die Website der DFG-Forschungsgruppe **FOR 5880 Mod4Comp** (FAU Erlangen-Nürnberg, TU Dresden, Forschungszentrum Jülich).

Helles Design mit Glas-Elementen und Start-Animation, zweisprachig (EN/DE umschaltbar) und vollständig im Block-Editor bearbeitbar.

## Voraussetzungen

- WordPress 6.6+
- PHP 8.2+
- Node.js 18+ (nur zum Bearbeiten der Styles/Skripte und für den Testserver, nicht zum Betrieb der Seite)

## Inhalte bearbeiten (Anleitung für Einsteiger)

Die Website wird **direkt auf der Seite** bearbeitet, ohne Code. Alle Texte, Bilder, Buttons und Links sind normale WordPress-Blöcke.

**Seite bearbeiten:** Dashboard → **Seiten** → Seite öffnen. Text anklicken, tippen, **Speichern**.

**Zwei Sprachen:** Jeden Text gibt es zweimal, im Editor mit **EN** und **DE** markiert. Bitte immer **beide** pflegen.

**Bild austauschen:** Bild anklicken → **Ersetzen**. Leere Bildflächen zeigen **Hochladen / Mediathek**.

**Button oder Link ändern:** Button anklicken, Text ändern. Das Ziel ändert man über das Ketten-Symbol.

**Karten hinzufügen, verschieben oder löschen:** Karte anklicken → **⋮** → *Duplizieren* / *Löschen*. Umsortieren per Ziehen in der **Listenansicht**.

**Teilprojekte:** Dashboard → **Seiten** → Unterseite SP1–SP7 öffnen. Die Karten im Karussell bearbeitet man auf der Seite „Home“.

**Menü und Fußzeile:** **Design → Editor → Muster → Header / Footer**.

**Neue Seite oder Teamkarte aus der Vorlage:** **+** → *Muster* → Kategorie **Mod4Comp**.

## Styles bearbeiten

**`style.css` nicht direkt bearbeiten**, die Datei wird aus [`src/scss/`](src/scss) gebaut.

```bash
npm install        # einmalig
npm run watch:css  # baut style.css bei jeder Änderung neu
npm run build      # CSS + JS (js/*.min.js aus js/src/)
```

## Testen

**A) Ohne Installation, nur im Browser (am einfachsten, z. B. zum Vorzeigen)**
Link öffnen: [WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/MimiRolfes/Mod4Comp/main/blueprint.json)
Baut im Browser eine komplette WordPress-Seite mit dem Theme auf und meldet dich als Admin an. Zeigt den Stand von `main` auf GitHub. Zum Vorzeigen vorher öffnen und den Tab offen lassen.

**B) Auf dem eigenen Rechner (nur Node.js nötig)**
Im Theme-Ordner:
```bash
npm run dev
```
Danach läuft die Seite unter http://127.0.0.1:9488 (Dashboard: `/wp-admin`, Login `admin` / `password`). Zeigt den aktuellen Stand des Ordners, jeder Neustart beginnt frisch.

## Theme-Struktur (Block-Theme)

- `theme.json` — Farbpalette, Typografie, Layout-Einstellungen
- `templates/`, `parts/` — Seitenvorlagen, Kopf- und Fußzeile
- `patterns/` — Inhalt der Seiten, Menü, Footer, Teamkarten
- `inc/blocks.php` — Helfer, die Kernblöcke erzeugen
- `inc/subprojects.php` — Texte der Teilprojekte SP1–SP7 (EN/DE)
- `src/scss/`, `js/src/` — lesbare Styles und Skripte
- `fonts/` — Aldrich, Athiti, Inter, JetBrains Mono (SIL OFL)
- `images/` — Logo und Platzhalterbilder

## Stand der Seiten

| Seite | Stand |
| --- | --- |
| Home | ✅ fertig |
| Mission | ✅ fertig |
| Subprojects (Übersicht) | ⬜ angelegt, noch ohne Inhalt |
| SP1–SP7 | ⬜ angelegt, noch ohne Inhalt |
| Publications | ⬜ fehlt noch |
| News | ⬜ fehlt noch |
| Contact | ⬜ fehlt noch |
| Impressum, Datenschutz, Barrierefreiheit | ⬜ fehlt noch |

## FAU-Anforderungen

Quelle: [Vorgaben für Themes (RRZE)](https://www.wp.rrze.fau.de/entwicklung/vorgaben/themes/)

✅ erfüllt · 🟡 teilweise · ⬜ offen

| Anforderung | Stand | Anmerkung |
| --- | :---: | --- |
| Ansprechpartner vorhanden | ✅ | siehe unten |
| Block-Editor-Theme, kein eigener Pagebuilder | ✅ | |
| Keine Plugin-Funktionen, keine Installer | ✅ | |
| Läuft ohne zusätzliche Plugins | ✅ | |
| Öffentliches GitHub-Repository | ✅ | |
| Schriften, Icons und Skripte lokal, kein CDN | ✅ | |
| Sass-Build mit Autoprefixer | ✅ | |
| CSS und JS minifiziert, keine Source Maps | ✅ | |
| Aktuelle WordPress- und PHP-Version | ✅ | läuft mit WordPress 7.2, PHP 8.3 |
| CSS und JS nur laden, wo nötig | 🟡 | JS ja, CSS liegt in einer Datei |
| Versionsangaben und Dokumentation | 🟡 | `readme.txt` fehlt |
| Barrierefreiheit nach WCAG 2.2 AA | 🟡 | beim Bau berücksichtigt, Prüfung fehlt |
| Theme Check ohne Fehler | ⬜ | |
| Test mit Debug-Logging und Multisite | ⬜ | |

## Ansprechpartnerin für das Theme

Milena Rolfes — [GitHub](https://github.com/MimiRolfes) · [Portfolio](https://milenarolfes.framer.website)
