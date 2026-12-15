# Changelog – WML Particles

## 2.0.1 – Sicherheitsupdate und Stabilität

- **XSS-Sicherheitslücke behoben:** Das System-Plugin schreibt vorhandenes Seiten-HTML nicht mehr mit regulären Ausdrücken um und verändert keine bestehenden Attribute oder HTML-Elemente. Dadurch kann Text wie `class='wml-particles'` innerhalb eines anderen Attributs keine ausführbaren HTML-Elemente mehr einschleusen.
- Die Plugin-Konfiguration wird als JSON mit den Schutzoptionen `JSON_HEX_TAG`, `JSON_HEX_AMP`, `JSON_HEX_APOS` und `JSON_HEX_QUOT` ausgegeben.
- Partikelcontainer werden im JavaScript ausschließlich über DOM-Methoden initialisiert; vorhandene HTML-Inhalte werden nicht über `innerHTML` oder `insertAdjacentHTML` eingefügt.
- Bereits vom eigenständigen Modul initialisierte Container werden übersprungen.
- Das System-Plugin initialisiert höchstens 30 Partikelcontainer pro Seite.
- Das Installationsskript verwendet `Joomla\Filesystem\Folder` und fängt Fehler beim Löschen der eigenen Media-Verzeichnisse ab.
- Installationsarchive wurden aus dem korrigierten Quellcode neu erstellt.

## 2.0.0 – Final

- Eigenständiges WML Particles Modul und System-Plugin in einem Installationspaket.
- Unterstützung von Joomla 5 und Joomla 6; PHP 8.1 oder höher.
- System-Plugin unterstützt normale Joomla-Module sowie Astroid Sections und Modulpositionen über die CSS-Klasse `wml-particles`.
- Partikel- und Winterdarstellung mit zentralen Plugin-Einstellungen.
- Partikelanimation liegt sichtbar über vorhandenen Bildern und Hintergrundflächen.
- Inhalte, Links und Bedienelemente bleiben sichtbar und bedienbar.
- Partikel-Engine und Medien werden lokal ausgeliefert; kein externes CDN erforderlich.
- Paket-Installationsskript aktiviert das System-Plugin bei der Installation.
- Bereinigte Deinstallation mit Entfernung der beiden WML-Particles-eigenen Media-Verzeichnisse.
- Deutsche und englische Dokumentation.
