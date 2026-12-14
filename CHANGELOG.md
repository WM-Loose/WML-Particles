# WML Particles – Changelog / Änderungsprotokoll

## Version 1.1.2 – 2026-12-14

### English
- The system plugin processes HTML responses only and preserves the original response if PCRE processing fails.
- HTML comments and the contents of script, style, textarea and title elements are excluded from replacement.
- Plugin CSS and JavaScript are loaded only when a matching Joomla module is present.
- Interaction values are validated; Joomla Media metadata is cleaned from background image paths.
- Duplicate escaping of the module class was removed and the copyright attribution was corrected to WM-Loose.
- Installer minimum requirements are Joomla 5.0.0 and PHP 8.1.0.
- Existing Standard and Winter modes, module/plugin functionality and settings are retained.

### Deutsch
- Das System-Plugin verarbeitet ausschließlich HTML-Antworten und erhält bei einem PCRE-Fehler die ursprüngliche Seitenausgabe.
- HTML-Kommentare sowie Inhalte von Script-, Style-, Textarea- und Title-Elementen werden von der Ersetzung ausgenommen.
- Plugin-CSS und JavaScript werden nur geladen, wenn ein passendes Joomla-Modul vorhanden ist.
- Interaction-Werte werden geprüft; Joomla-Media-Metadaten werden aus Hintergrundbildpfaden bereinigt.
- Doppelte Maskierung der Modulklasse wurde entfernt und die Copyright-Angabe auf WM-Loose korrigiert.
- Mindestanforderungen des Installers: Joomla 5.0.0 und PHP 8.1.0.
- Die vorhandenen Darstellungsarten Standard und Winter sowie Funktionen und Einstellungen von Modul und Plugin bleiben erhalten.

---

## Version 1.1.1 – 2026-12-14

### English
- Added a display mode selector: **Standard** and **Winter** in both the standalone module and the system plugin.
- Winter mode displays falling snowflakes instead of particle nodes and connecting lines.
- Hid line color, line opacity and line width settings in Winter mode; their values are retained when switching back to Standard.
- Corrected Winter movement speed: **0** now means a complete standstill.
- Made low Winter speed values (1–10) increase more gradually.
- Kept the existing Standard mode and the independent module/plugin setup.

### Deutsch
- Auswahl der Darstellungsart **Standard** oder **Winter** sowohl im eigenständigen Modul als auch im System-Plugin ergänzt.
- Im Wintermodus fallen Schneeflocken anstelle von Partikelpunkten und Verbindungslinien.
- Linienfarbe, Linien-Deckkraft und Linienstärke werden im Wintermodus ausgeblendet. Beim Wechsel zu Standard bleiben die Werte erhalten.
- Bewegungsgeschwindigkeit im Wintermodus korrigiert: **0** bedeutet jetzt vollständigen Stillstand.
- Niedrige Geschwindigkeitswerte (1–10) steigen nun feiner und langsamer an.
- Der bisherige Standardmodus sowie die unabhängige Nutzung von Modul und Plugin bleiben erhalten.

---

## Version 1.0.0

### English
- Initial combined Joomla package with the standalone WML Particles module and System-WML-Particles plugin.
- Plugin integration for regular Joomla modules using the CSS class `wml-particles`.

### Deutsch
- Erstes gemeinsames Joomla-Paket mit dem eigenständigen WML Particles Modul und dem System-WML-Particles Plugin.
- Plugin-Integration für normale Joomla-Module über die CSS-Klasse `wml-particles`.
