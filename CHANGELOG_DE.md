# Changelog – WML Particles

## Version 1.1.2

### Verbesserungen und Fehlerkorrekturen
- System-Plugin verarbeitet ausschließlich HTML-Antworten.
- Bei einem PCRE-Fehler bleibt die ursprüngliche Seitenausgabe erhalten.
- HTML-Kommentare sowie Inhalte von `script`, `style`, `textarea` und `title` werden nicht verändert.
- Plugin-CSS und -JavaScript werden nur bei passenden Joomla-Modulen geladen.
- Cache-Busting der Plugin-Assets über die Joomla-Media-Version beibehalten.
- Interaction-Werte im Modul werden auf erlaubte Werte begrenzt.
- Joomla-Media-Metadaten des Hintergrundbildes werden bereinigt.
- Doppelte Maskierung der Modulklasse beseitigt.
- Copyright-Angabe auf WM-Loose korrigiert.
- Mindestanforderungen im Installer: Joomla 5.0.0 und PHP 8.1.0.

### Beibehalten
- Eigenständiges WML Particles Modul.
- System-Plugin für normale Joomla-Module mit der CSS-Klasse `wml-particles`.
- Standard- und Winterdarstellung.
- Vorhandene Partikel-, Hintergrund-, Mobilgeräte- und Interaktionseinstellungen.
