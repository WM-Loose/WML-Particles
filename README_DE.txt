WML Particles 1.1.2 – Prüfversion

Das Joomla-Paket enthält zwei unabhängig nutzbare Erweiterungen:
- WML Particles: eigenständiges Joomla-Modul mit individuellen Partikel- und Hintergrundeinstellungen.
- System-WML-Particles: aktiviert den Partikelhintergrund auf normalen Joomla-Modulen über die CSS-Klasse wml-particles im Feld Erweitert → Modulklasse.

Darstellungsart:
In Modul und Plugin kann zwischen Standard und Winter gewählt werden:
- Standard: Partikel mit Verbindungslinien.
- Winter: fallende Schneeflocken ohne Verbindungslinien.

Die vorhandenen Einstellungen für Anzahl (einschließlich Mobilgeräte), Größe, Geschwindigkeit, Farbe, Hintergrund und reduzierte Bewegung bleiben erhalten. Im Wintermodus werden Linienfarbe, Linienbreite und Verbindungsabstand nicht verwendet. Die Mausinteraktion wirkt im Wintermodus als sanfte Verwirbelung der Schneeflocken, solange eine Interaktion aktiviert ist und die linke Maustaste gehalten wird.

Änderungen in Version 1.1.2:
- System-Plugin verarbeitet ausschließlich HTML-Antworten.
- Bei einem PCRE-Fehler bleibt die ursprüngliche Seitenausgabe erhalten.
- Script-, Style-, Textarea- und Title-Inhalte sowie HTML-Kommentare werden von der Ersetzung ausgenommen.
- Plugin-CSS und -JavaScript werden nur geladen, wenn ein passendes Joomla-Modul gefunden wurde.
- Die Joomla-Media-Version wird zur Cache-Aktualisierung der Plugin-Assets verwendet.
- Mausinteraktion wird im Modul auf erlaubte Werte begrenzt.
- Joomla-Media-Metadaten werden vor der Verwendung des Hintergrundbildpfads bereinigt.
- Die Modulklasse wird nur einmal maskiert.
- Copyright-Angabe auf WM-Loose korrigiert.
- Installer prüft Mindestversionen: Joomla 5.0.0 und PHP 8.1.0.

Installation: Joomla → System → Installieren → Erweiterungen → WML-Particles-1.1.2.zip.

Bitte zunächst auf einer Testumgebung installieren und insbesondere Standardmodus, Wintermodus, Mobilansicht, Hintergrundfarbe/-bild, Mausinteraktion und die Plugin-Integration auf normalen Joomla-Modulen prüfen. Vor der Installation ein vollständiges Backup erstellen.

Entwickelt von WM-Loose – Webdesign & Medien
https://www.wm-loose.de
