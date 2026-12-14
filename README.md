# WML-Particles

**Interaktive Partikel-Hintergründe für Joomla 5 und Joomla 6**

WML-Particles ist ein Joomla-Installationspaket, das zwei zusammengehörende Erweiterungen bündelt:

- **WM Particles Modul** – stellt einen animierten Partikel-Hintergrund in einer regulären Joomla-Modulposition bereit.
- **WM Particles Section Plugin** – ergänzt ausgewählte Sections des Astroid-Template-Frameworks um einen animierten Partikel-Hintergrund.

Beide Erweiterungen werden gemeinsam über ein Joomla-Paket installiert. Technisch bleiben sie eigenständige Joomla-Erweiterungen und behalten ihre getrennten Konfigurationsbereiche.

Entwickelt von **WM-Loose – Webdesign & Medien**.

## Funktionsweise

WML-Particles zeichnet animierte Partikel und Verbindungslinien im Browser mithilfe der HTML5-Canvas-API. JavaScript und CSS sind lokal in den Erweiterungen enthalten. Eine externe Partikelbibliothek oder ein CDN wird nicht benötigt.

### 1. WM Particles Modul

Das Modul eignet sich für Partikel-Hintergründe in regulären Joomla-Modulpositionen.

Einstellmöglichkeiten:

- Partikelanzahl, mit separater Anzahl für mobile Bildschirmbreiten
- Partikel- und Verbindungslinienfarbe
- Deckkraft und Stärke der Verbindungslinien
- Partikelgröße und Bewegungsgeschwindigkeit
- Maximaler Abstand verbundener Partikel
- Modulhintergrund: dunkel, weiß, eigene Farbe, transparent oder Bild aus dem Joomla-Ordner `images`
- Größe und Position des Hintergrundbildes
- Mausinteraktion: Partikel ziehen, Linien zum Mauszeiger (Grab), beide Funktionen kombinieren oder Mausinteraktion deaktivieren
- Beim Klicken eine kleine Gruppe zusätzlicher Partikel erzeugen
- Ebenenposition des Canvas innerhalb des Moduls
- Berücksichtigung der Betriebssystem-Einstellung „Bewegung reduzieren“
- Zusätzliche CSS-Klasse

Das Canvas befindet sich innerhalb des Modulcontainers. Die Ebeneneinstellung steuert die Reihenfolge innerhalb dieses Containers. Das Modul wird dadurch nicht automatisch zum Hintergrund beliebiger Template-Sections.

### 2. WM Particles Section Plugin

Das System-Plugin bringt Partikel-Hintergründe in Astroid-Template-Sections, ohne Änderungen an Astroid-Core-Dateien vorzunehmen.

**Verwendung:**

1. Gewünschte Section im Astroid-Template-Layout bearbeiten.
2. Im Feld für die benutzerdefinierte CSS-Klasse folgende Klasse eintragen: `wm-particles`.
3. Layout speichern.
4. Partikeleinstellungen in Joomla unter **System → Verwalten → Plugins → System – WM Particles Section** konfigurieren.

Das Plugin bietet Einstellungen für Partikel- und Linienfarben, Partikelanzahl (einschließlich separater Anzahl für Mobilgeräte), Größe, Geschwindigkeit, Verbindungsabstand, Linien-Deckkraft und -Stärke, Mausinteraktion, zusätzliche Partikel beim Klicken sowie die Berücksichtigung reduzierter Bewegung. Der Hintergrund kann transparent oder farbig sein. Hintergrundbilder werden weiterhin über die Astroid-Section-Einstellungen verwaltet.

Das Partikel-Canvas liegt hinter den Inhalten der Section. Links und Formularfelder bleiben bedienbar.

## Installation

Das gemeinsame Installationspaket wird im Bereich **Releases** dieses Repositorys veröffentlicht: [GitHub Releases](https://github.com/WM-Loose/WML-Particles/releases).

1. Die [Releases-Seite](https://github.com/WM-Loose/WML-Particles/releases) öffnen.
2. `pkg_wmparticles_1.0.0.zip` herunterladen.
3. Im Joomla-Administrator **System → Installieren → Erweiterungen** öffnen.
4. Das ZIP-Paket hochladen und installieren.
5. Das Paket installiert das WM Particles Modul und das WM Particles Section System-Plugin. Das Installationsskript aktiviert das System-Plugin.

Das Modul kann anschließend unter **Inhalt → Website-Module** erstellt und in einer geeigneten Modulposition veröffentlicht werden. Für die Astroid-Section-Funktion wird die CSS-Klasse `wm-particles` in die gewünschte Section eingetragen.

## Kompatibilität

- Joomla 5 und Joomla 6 (laut den Manifesten der Komponenten)
- Das Modul kann in regulären Joomla-Modulpositionen verwendet werden.
- Das Section-Plugin benötigt das Astroid-Template-Framework.

## Technische Hinweise

- Rendering über HTML5 Canvas
- Lokal eingebundene JavaScript- und CSS-Dateien
- Keine externe Partikelbibliothek und kein CDN erforderlich
- Modul und Plugin bleiben eigenständige Erweiterungen und werden in einem Joomla-Paket gebündelt
- Das Section-Plugin verändert keine Astroid-Core-Dateien

## Paketinhalt

- `mod_wmparticles` — Joomla-Site-Modul
- `plg_system_wmparticlessection` — Joomla-System-Plugin
- Joomla-Paketmanifest und Installationsskript

## Version 1.0.0

- Gemeinsames Installationspaket
- Modulversion: 1.0.0
- Section-Plugin-Version: 0.2.5

Die Versionshistorie steht in [CHANGELOG.md](CHANGELOG.md). Die englische Dokumentation befindet sich in [README_EN.md](README_EN.md).

## Wichtig

Vor der Installation auf einer produktiven Website bitte eine vollständige Datensicherung erstellen und das Paket zunächst auf einer Testumgebung prüfen. Das Paket wurde zusammengestellt und seine ZIP-/XML-Struktur geprüft, aber in diesem Projekt noch nicht durch eine laufende Joomla-Installation getestet.

## Lizenz

GPL-2.0-or-later. Lizenzhinweise befinden sich beim Modul. Weitere Informationen: [GNU General Public License](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html).

---

**Entwickelt von WM-Loose – Webdesign & Medien**  
https://www.wm-loose.de

---

**English documentation:** [README_EN.md](README_EN.md)
