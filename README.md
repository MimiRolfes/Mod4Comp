# Mod4Comp

WordPress-Block-Theme für die Website der DFG-Forschungsgruppe **FOR 5880 – Holistic Energy and Performance Modeling for Sustainable Computing (Mod4Comp)**, [www.mod4comp.de](https://www.mod4comp.de).

## Website zeigen (Präsentation)

Ohne Installation, nur Browser und Internet nötig. Diesen Link öffnen:

**<https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/MimiRolfes/Mod4Comp/main/blueprint.json>**

WordPress Playground baut im Browser eine komplette WordPress-Seite mit dem Theme aus GitHub auf und meldet dich als Admin an. Das dauert einen Moment, den Link deshalb vor der Präsentation öffnen und den Tab offen lassen. Änderungen im Editor bleiben nur im eigenen Browser. Gezeigt wird der Stand von `main` auf GitHub.

- Menü: oben auf die Leiste **MOD4COMP +** klicken. Sprache: oben rechts **EN / DE**.
- Lädt etwas nicht richtig: Link in einem neuen Tab öffnen, die Seite wird neu aufgebaut.

| Fertig | Noch leer (nur Kopf- und Fußzeile) |
| --- | --- |
| Home, Mission | Subprojects und SP1–SP7, Publications, News, Contact, Impressum, Datenschutz, Barrierefreiheit |

Alle Bilder sind Platzhalter.

## Voraussetzungen

- WordPress 6.6+
- PHP 8.2+
- Node.js 18+ (nur für Build und Tests)

## Lokal starten (Testserver)

Nur Node.js nötig, kein Docker:

```bash
npm install
npm run build   # style.css + js/*.min.js
npm run dev     # erster freier Port ab 9488, Link steht in der Ausgabe (Login admin / password)
```

`npm run dev` startet WordPress Playground mit diesem Theme, aktiviert es und legt Home, Mission und die Teilprojekt-Seiten an (`blueprint-local.json`). Der erste Start lädt WordPress herunter und braucht Internet. Jeder Neustart beginnt frisch. Beenden mit `Ctrl + C`. Erscheint „Internal Server Error“, den Server beenden und neu starten.

## Ansprechpartnerin für das Theme

Milena Rolfes — [GitHub](https://github.com/MimiRolfes)
