WML Particles 1.0 – Joomla-Erweiterung

WML Particles bietet einen interaktiven Partikelhintergrund für Joomla 5 und Joomla 6. Das Installationspaket enthält zwei unabhängig nutzbare Erweiterungen:

1. **WML Particles (mod_wmparticles):** Eigenständiges Joomla-Modul für Modulpositionen. Die Einstellungen werden direkt im Modul vorgenommen.
2. **System-WML-Particles (plg_system_wmparticlessection):** Ergänzt die Partikelanimation bei normalen Joomla-Modulen über eine CSS-Klasse. Die Plugin-Einstellungen befinden sich zentral in den Plugin-Parametern.

## Einheitliche CSS-Klasse

Für die Plugin-Integration lautet die CSS-Klasse ausnahmslos `wml-particles`.

### Normales Joomla-Modul

1. Das gewünschte Joomla-Modul öffnen.
2. Den Reiter **Erweitert** öffnen.
3. Im Feld **Modulklasse** `wml-particles` eintragen.
4. Speichern.

Die Partikelanimation wird hinter dem vorhandenen Modulinhalt dargestellt. Der HTML-Inhalt des Moduls muss nicht verändert werden. Die Partikeleinstellungen werden unter **System → Plugins → System-WML-Particles** vorgenommen. Bei Hintergrundtyp **Farbe** wird die ausgewählte Plugin-Hintergrundfarbe hinter dem Modulinhalt angezeigt. Bei **Transparent** bleibt der Hintergrund durchsichtig.

Astroid ist nicht erforderlich. Die Klasse wird am jeweiligen normalen Joomla-Modul eingetragen, nicht an der Astroid-Modulposition.

## Eigenständiges WML-Particles-Modul

Das Modul **WML Particles** wird wie jedes Joomla-Modul erstellt und einer Modulposition zugewiesen. Seine Einstellungen – einschließlich Hintergrundbild, Mindesthöhe, Ebene und Mausinteraktion – werden direkt in den Moduleinstellungen vorgenommen. Es benötigt die CSS-Klasse `wml-particles` nicht.

## Unabhängigkeit

Das System-Plugin enthält eine eigene Kopie der vollständigen Partikel-Engine und der benötigten CSS-Datei. Es ist für die Plugin-Integration nicht auf die Dateien des eigenständigen Moduls angewiesen. Modul und Plugin können unabhängig voneinander verwendet werden.

## Mausinteraktion

Je nach gewählter Einstellung können Partikel mit gedrückter linker Maustaste gezogen, Verbindungslinien zum Mauszeiger angezeigt oder beide Effekte kombiniert werden.

## Installation

1. Vor der Installation ein vollständiges Joomla-Backup erstellen.
2. In Joomla **System → Installieren → Erweiterungen** öffnen.
3. `WML-Particles-1.0.zip` installieren.
4. Das Paket installiert das Joomla-Modul und das System-Plugin.
5. Für die Plugin-Integration `wml-particles` im Feld **Modulklasse** des gewünschten normalen Joomla-Moduls eintragen.

## Lizenz

GNU General Public License Version 2 oder höher (GPL-2.0-or-later).
