# WML Particles 1.1.2

**Interaktive Partikel- und Schneeflocken-Hintergründe für Joomla 5 und Joomla 6**

WML Particles bündelt zwei unabhängig nutzbare Joomla-Erweiterungen:

- **WML Particles** – eigenständiges Joomla-Modul mit eigenen Partikel- und Hintergrundoptionen.
- **System-WML-Particles** – System-Plugin, das einen Partikelhintergrund auf normalen Joomla-Modulen aktiviert, wenn dort die CSS-Klasse `wml-particles` eingetragen ist.

## Darstellungsarten

Beide Erweiterungen bieten die Auswahl **Standard** oder **Winter**.

- **Standard:** animierte Partikel mit Verbindungslinien und den bekannten Mausinteraktionen.
- **Winter:** fallende Schneeflocken ohne Verbindungslinien. Partikelanzahl, Farbe, Größe, Geschwindigkeit, mobile Partikelanzahl und Hintergrundoptionen bleiben nutzbar.

Im Wintermodus werden die nicht benötigten Einstellungen für Linienfarbe, Linien-Deckkraft und Linienstärke ausgeblendet. Die Werte bleiben beim Wechsel zu Standard erhalten.

Die Bewegungsgeschwindigkeit **0** stoppt die Animation vollständig. Niedrige Werte von 1 bis 10 ermöglichen eine fein abgestufte, langsame Bewegung.

## System-Plugin auf normalen Joomla-Modulen

1. Gewünschtes Joomla-Modul unter **Inhalt → Website-Module** öffnen.
2. Reiter **Erweitert** öffnen.
3. Im Feld **Modulklasse** exakt `wml-particles` eintragen.
4. Speichern.
5. Die Darstellungsart und Partikeleinstellungen unter **System → Verwalten → Plugins → System-WML-Particles** konfigurieren.

Die Klasse wird direkt am Joomla-Modul eingetragen – nicht in Astroid-Sections oder an Astroid-Modulpositionen. Astroid ist nicht erforderlich. Der vorhandene Modulinhalt bleibt unverändert und die Partikel werden dahinter dargestellt.

Bei Hintergrundtyp **Farbe** wird die im Plugin ausgewählte Farbe verwendet. Bei **Transparent** bleibt der vorhandene Modul-/Template-Hintergrund sichtbar.

## Eigenständiges Modul

Das Modul **WML Particles** wird wie ein normales Joomla-Modul erstellt und einer Modulposition zugewiesen. Darstellungsart, Partikel, Hintergrund, Mindesthöhe, Ebene und Mausinteraktion werden direkt in den Moduleinstellungen konfiguriert. Für dieses eigenständige Modul ist die Klasse `wml-particles` nicht erforderlich.

## Funktionen

- Darstellungsarten Standard und Winter
- Partikel-/Schneeflockenanzahl und separate Anzahl für Mobilgeräte
- Farbe, Größe und Bewegungsgeschwindigkeit
- Linienfarbe, Deckkraft und Stärke im Standardmodus
- Hintergrundfarbe, Transparenz und – im eigenständigen Modul – Hintergrundbild
- Mausinteraktion und zusätzliche Partikel beim Klicken (je nach Darstellungsart)
- Unterstützung der Einstellung „Bewegung reduzieren“
- Eigenständige Nutzung von Modul und Plugin

## Installation

1. Vollständiges Joomla-Backup erstellen.
2. **System → Installieren → Erweiterungen** öffnen.
3. `WML-Particles-1.1.2.zip` installieren.
4. Für die Plugin-Funktion `wml-particles` im Feld **Erweitert → Modulklasse** des gewünschten normalen Joomla-Moduls eintragen.

## Lizenz

GPL-2.0-or-later. Entwickelt von **WM-Loose – Webdesign & Medien**: https://www.wm-loose.de

---

# English

**Interactive particle and snowfall backgrounds for Joomla 5 and Joomla 6**

WML Particles bundles two independently usable Joomla extensions:

- **WML Particles** – standalone Joomla module with its own particle and background options.
- **System-WML-Particles** – system plugin that enables a particle background on regular Joomla modules when the CSS class `wml-particles` is added to the module.

## Display modes

Both extensions offer **Standard** and **Winter** modes.

- **Standard:** animated particles with connecting lines and the existing mouse interactions.
- **Winter:** falling snowflakes without connecting lines. Particle count, color, size, speed, mobile particle count and background options remain available.

In Winter mode, the unused line color, line opacity and line width settings are hidden. Their values are retained when switching back to Standard.

A movement speed of **0** stops the animation completely. Low values from 1 to 10 provide finely graduated, slow movement.

## Using the system plugin on regular Joomla modules

1. Open the desired Joomla module under **Content → Site Modules**.
2. Open the **Advanced** tab.
3. Enter exactly `wml-particles` in the **Module Class** field.
4. Save the module.
5. Configure the display mode and particle settings under **System → Manage → Plugins → System-WML-Particles**.

Add the class directly to the Joomla module – not to Astroid sections or Astroid module positions. Astroid is not required. The existing module content remains unchanged and the particles are rendered behind it.

With background type **Color**, the color selected in the plugin is used. With **Transparent**, the existing module/template background remains visible.

## Standalone module

Create **WML Particles** like a regular Joomla module and assign it to a module position. Configure the display mode, particles, background, minimum height, layer and mouse interaction directly in the module settings. The standalone module does not require the `wml-particles` class.

## Features

- Standard and Winter display modes
- Particle/snowflake count and separate mobile count
- Color, size and movement speed
- Line color, opacity and width in Standard mode
- Background color, transparency and – in the standalone module – background image
- Mouse interaction and click-to-add particles (depending on display mode)
- Respects the reduced-motion preference
- Independent use of the module and plugin

## Installation

1. Create a full Joomla backup.
2. Open **System → Install → Extensions**.
3. Install `WML-Particles-1.1.2.zip`.
4. To use the plugin feature, enter `wml-particles` in **Advanced → Module Class** on the desired regular Joomla module.

## License

GPL-2.0-or-later. Developed by **WM-Loose – Webdesign & Medien**: https://www.wm-loose.de
