WML Particles 2.0.0

Das Joomla-Paket enthält zwei unabhängig nutzbare Erweiterungen:
- WML Particles: eigenständiges Joomla-Modul mit individuellen Partikel- und Hintergrundeinstellungen.
- System-WML-Particles: aktiviert den Partikelhintergrund auf normalen Joomla-Modulen über die CSS-Klasse wml-particles im Feld Erweitert → Modulklasse.

Die Funktionen und das Verhalten aus Version 1.1.2 wurden unverändert übernommen. Die Versionsnummer wurde auf 2.0.0 angehoben.

Darstellungsart:
In Modul und Plugin kann zwischen Standard und Winter gewählt werden:
- Standard: Partikel mit Verbindungslinien.
- Winter: fallende Schneeflocken ohne Verbindungslinien.

Die vorhandenen Einstellungen für Anzahl (einschließlich Mobilgeräte), Größe, Geschwindigkeit, Farbe, Hintergrund und reduzierte Bewegung bleiben erhalten. Im Wintermodus werden Linienfarbe, Linienbreite und Verbindungsabstand nicht verwendet. Die Mausinteraktion wirkt im Wintermodus als sanfte Verwirbelung der Schneeflocken, solange eine Interaktion aktiviert ist und die linke Maustaste gehalten wird.

Änderungen in Version 2.0.0:
- Funktionen und Verhalten aus Version 1.1.2 unverändert übernommen.
- Deinstallation verbessert: Das Paket-Installationsskript entfernt nach der Deinstallation ausschließlich die beiden WML-Particles-Medienverzeichnisse `media/plg_system_wmparticlessection` und `media/mod_wmparticles`.
- Andere Joomla-Dateien, Medienverzeichnisse und Erweiterungen werden nicht entfernt.
- Installer prüft weiterhin die Mindestversionen Joomla 5.0.0 und PHP 8.1.0.

Installation: Joomla → System → Installieren → Erweiterungen → WML-Particles-2.0.0.zip.

Vor der Installation ein vollständiges Backup erstellen. Die Deinstallation sollte zunächst auf einer Testumgebung geprüft werden.

Entwickelt von WM-Loose – Webdesign & Medien
https://www.wm-loose.de
