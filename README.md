# Mod4Comp

WordPress-Block-Theme für die Website der DFG-Forschungsgruppe **FOR 5880 Mod4Comp** (FAU Erlangen-Nürnberg, TU Dresden, Forschungszentrum Jülich).

Helles Design mit Glas-Elementen und Start-Animation, zweisprachig (EN/DE umschaltbar) und vollständig im Block-Editor bearbeitbar.

## Voraussetzungen

- WordPress 6.6+
- PHP 8.2+
- Node.js 18+ (nur zum Bearbeiten der Styles/Skripte und für den Testserver, nicht zum Betrieb der Seite)

## Installation

1. Diesen Ordner als `mod4comp` nach `wp-content/themes/` kopieren.
2. Unter **Design → Themes** aktivieren und auf **Create pages** klicken. Das legt **Home**, **Mission** und **Subprojects** mit **SP1–SP7** an (nur was fehlt).
3. **Einstellungen → Permalinks:** „Beitragsname“ wählen.
4. **Einstellungen → Allgemein:** Website-Titel setzen (erscheint im Menü und im Footer).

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

## Die Seite ansehen und ausprobieren

**A) Ohne Installation, nur im Browser (am einfachsten, z. B. zum Vorzeigen)**
Link öffnen: [WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/MimiRolfes/Mod4Comp/main/blueprint.json)
Baut im Browser eine komplette WordPress-Seite mit dem Theme auf und meldet dich als Admin an. Zeigt den Stand von `main` auf GitHub. Zum Vorzeigen vorher öffnen und den Tab offen lassen.

**B) Auf dem eigenen Rechner (nur Node.js nötig)**
Im Theme-Ordner:
```bash
npm run dev
```
Danach läuft die Seite unter http://127.0.0.1:9488 (Dashboard: `/wp-admin`, Login `admin` / `password`). Zeigt den aktuellen Stand des Ordners, jeder Neustart beginnt frisch.

**C) In einem eigenen WordPress (Hosting, Local, XAMPP …)**
Siehe [Installation](#installation).

## Theme-Struktur (Block-Theme)

- `theme.json` — Farbpalette, Typografie, Layout-Einstellungen
- `templates/`, `parts/` — Seitenvorlagen, Kopf- und Fußzeile
- `patterns/` — Inhalt der Seiten, Menü, Footer, Teamkarten
- `inc/blocks.php` — Helfer, die Kernblöcke erzeugen
- `inc/subprojects.php` — Texte der Teilprojekte SP1–SP7 (EN/DE)
- `src/scss/`, `js/src/` — lesbare Styles und Skripte
- `fonts/` — Aldrich, Athiti, Inter, JetBrains Mono (SIL OFL)
- `images/` — Logo und Platzhalterbilder

## Stand bezüglich der FAU-RRZE-Theme-Vorgaben

Quelle: [Vorgaben an Themes (wp.rrze.fau.de)](https://www.wp.rrze.fau.de/entwicklung/einsatz-fremdplugins/vorgaben-an-themes/)

**Erfüllt**
- ✅ Block-Theme aus Kernblöcken, läuft ohne zusätzliche Plugins
- ✅ Schriften, Bilder und Skripte lokal, keine externen Anfragen
- ✅ CSS und JS minifiziert, Skripte nur dort geladen, wo sie gebraucht werden
- ✅ Seiten werden nur per Button angelegt, nicht automatisch
- ✅ Rechtstexte über das Menü `rrze-tos-menu` (Plugin *RRZE Legal*)

**Offen**
- ⚠️ Inhalte für Subprojects, SP1–SP7, Publications, News und Contact
- ⚠️ Teamfotos und Logos der Einrichtungen
- ⚠️ Theme Check, Barrierefreiheit (axe, Screenreader) und Test in der FAU-Instanz

## Ansprechpartnerin für das Theme

Milena Rolfes — [GitHub](https://github.com/MimiRolfes) · [Portfolio](https://milenarolfes.framer.website)
