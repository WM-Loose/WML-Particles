WML Particles 2.0.0

WML Particles besteht aus zwei unabhängig nutzbaren Joomla-Erweiterungen:
- WML Particles: eigenständiges Joomla-Modul mit individuellen Partikel- und Hintergrundeinstellungen.
- System-WML-Particles: aktiviert Partikelhintergründe auf Joomla-Modulen über die CSS-Klasse `wml-particles` im Feld Erweitert → Modulklasse.

## Was ist neu in Version 2.0.0?

Version 2.0.0 basiert auf der stabilen Version 1.1.2. Die Funktionen, Einstellungen und das bisherige Verhalten von Modul und Plugin bleiben unverändert.

Die einzige funktionale Änderung betrifft die Deinstallation:
- Das Paket-Installationsskript entfernt bei der Deinstallation zusätzlich die beiden ausschließlich von WML Particles verwendeten Medienverzeichnisse:
  - `media/plg_system_wmparticlessection`
  - `media/mod_wmparticles`
- Andere Joomla-Dateien, Medienverzeichnisse oder Erweiterungen werden dabei nicht gezielt gelöscht.
- Die Deinstallation der Joomla-Erweiterungen selbst erfolgt weiterhin durch Joomla.

## Funktionen

In Modul und Plugin kann zwischen Standard und Winter gewählt werden:
- Standard: Partikel mit Verbindungslinien.
- Winter: fallende Schneeflocken ohne Verbindungslinien.

Die vorhandenen Einstellungen für Anzahl (einschließlich Mobilgeräte), Größe, Geschwindigkeit, Farbe, Hintergrund und reduzierte Bewegung bleiben erhalten. Im Wintermodus werden Linienfarbe, Linienbreite und Verbindungsabstand nicht verwendet. Die Mausinteraktion wirkt im Wintermodus als sanfte Verwirbelung der Schneeflocken, solange eine Interaktion aktiviert ist und die linke Maustaste gehalten wird.

## Voraussetzungen
- Joomla 5 oder Joomla 6
- PHP 8.1 oder höher

## Installation
Joomla → System → Installieren → Erweiterungen → `WML-Particles-2.0.0.zip`.

Vor Installation und Deinstallation ein vollständiges Backup erstellen. Die Deinstallation sollte zunächst auf einer Testumgebung geprüft werden.

Entwickelt von WM-Loose – Webdesign & Medien
https://www.wm-loose.de
