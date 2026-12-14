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

Die Versionshistorie steht in [CHANGELOG.md](CHANGELOG.md).

## Wichtig

Vor der Installation auf einer produktiven Website bitte eine vollständige Datensicherung erstellen und das Paket zunächst auf einer Testumgebung prüfen. Das Paket wurde zusammengestellt und seine ZIP-/XML-Struktur geprüft, aber in diesem Projekt noch nicht durch eine laufende Joomla-Installation getestet.

## Lizenz

GPL-2.0-or-later. Lizenzhinweise befinden sich beim Modul. Weitere Informationen: [GNU General Public License](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html).

---

**Bedienungsanleitung:** [Deutsch und Englisch – Installation, Modul und Astroid-Plugin](BEDIENUNGSANLEITUNG.md)

**Entwickelt von WM-Loose – Webdesign & Medien**  
https://www.wm-loose.de

---

# English

**Interactive particle backgrounds for Joomla 5 and Joomla 6**

WML-Particles is a Joomla installation package that combines two complementary extensions:

- **WM Particles Module** — adds an animated particle background to a regular Joomla site module position.
- **WM Particles Section Plugin** — adds an animated particle background to selected sections in the Astroid template framework.

Both extensions are installed together through one Joomla package. They remain separate Joomla extensions and retain their own configuration screens.

The project is developed by **WM-Loose – Webdesign & Medien**.

## What it does

WML-Particles renders animated particles and connecting lines in the browser using the HTML5 Canvas API. The JavaScript and CSS assets are included locally in the extensions; the animation does not depend on an external particle library or CDN.

### 1. WM Particles Module

Use the module when you want a particle background in a regular Joomla module position.

The module provides settings for:

- Particle count, with a separate count for mobile screen widths
- Particle color and connection-line color
- Connection-line opacity and width
- Particle size and movement speed
- Maximum distance between connected particles
- Module background: dark, white, custom color, transparent, or an image selected from Joomla's `images` directory
- Background image sizing and positioning
- Mouse interaction: drag particles, draw lines to the pointer (Grab), combine both, or disable mouse interaction
- Add a small group of particles when clicking
- Canvas layer position within the module
- Respect the operating system's reduced-motion preference
- Additional CSS class

The module's canvas is placed inside the module container. The layer setting affects stacking inside that container; it does not turn the module into a background for arbitrary template sections.

### 2. WM Particles Section Plugin

Use the system plugin to add particles to an Astroid template section without editing Astroid core files.

**How to use it:**

1. Edit the desired section in the Astroid template layout.
2. Add this class to the section's custom CSS class field: `wm-particles`.
3. Save the layout.
4. Configure the particle settings in Joomla under **System → Manage → Plugins → System – WM Particles Section**.

The plugin supports particle and line colors, particle count (including a separate mobile count), size, speed, connection distance, line opacity and width, mouse interaction, click-to-add particles, and reduced-motion handling. Its background can be transparent or use a configured color. Background images remain controlled by the Astroid section's own background settings.

The plugin places the particle canvas behind the section's content. Links and form controls remain interactive.

## Installation

The combined installation package is published in the repository's **Releases** section as `pkg_wmparticles_1.0.0.zip`.

1. Open the [Releases page](https://github.com/WM-Loose/WML-Particles/releases).
2. Download `pkg_wmparticles_1.0.0.zip`.
3. Sign in to the Joomla administrator and open **System → Install → Extensions**.
4. Upload and install the ZIP package.
5. The package installs the WM Particles module and the WM Particles Section system plugin. Its installation script enables the system plugin.

The module can then be created under **Content → Site Modules** and published in a suitable module position. The Astroid section feature is used by adding the `wm-particles` CSS class to a section.

## Compatibility

- Joomla 5 and Joomla 6 (as stated by the component manifests)
- The module can be used in regular Joomla module positions.
- The Section Plugin requires the Astroid template framework.

## Technical notes

- HTML5 Canvas rendering
- Locally bundled JavaScript and CSS
- No external particle library or CDN required
- The module and plugin are independent extensions bundled into one Joomla package
- The Section Plugin does not modify Astroid core files

## Package contents

- `mod_wmparticles` — Joomla site module
- `plg_system_wmparticlessection` — Joomla system plugin
- Joomla package manifest and installation script

## Version 1.0.0

- Combined installation package
- Module version: 1.0.0
- Section Plugin version: 0.2.5

See [CHANGELOG.md](CHANGELOG.md) for the project history.

## Important

Please create a full backup and test the package on a staging site before installing it on a production website. The package has been assembled and its ZIP/XML structure checked, but it has not yet been verified through a live Joomla installation in this project.

## License

GPL-2.0-or-later. See the license information included with the module and the [GNU General Public License](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html).

---

**Developed by WM-Loose – Webdesign & Medien**  
https://www.wm-loose.de
