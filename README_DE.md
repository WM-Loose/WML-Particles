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
