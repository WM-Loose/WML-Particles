# WML Particles 1.1.2 – Bedienungsanleitung

Diese Anleitung beschreibt das Joomla-Paket **WML Particles 1.1.2**. Es enthält zwei eigenständig nutzbare Erweiterungen:

- **WML Particles** – ein eigenständiges Joomla-Modul mit eigenen Partikel- und Hintergrundoptionen.
- **System-WML-Particles** – ein System-Plugin, das die Partikelanimation auf normalen Joomla-Modulen aktiviert, wenn dort die CSS-Klasse `wml-particles` eingetragen ist.

**Wichtig:** Für die Plugin-Funktion wird die Klasse direkt im jeweiligen Joomla-Modul eingetragen. Eine Eintragung in Astroid-Sections oder Astroid-Modulpositionen ist nicht erforderlich. Astroid ist keine Voraussetzung.

## 1. Installation

1. Lade das Paket **WML-Particles-1.1.2.zip** aus dem Bereich [GitHub Releases](https://github.com/WM-Loose/WML-Particles/releases) herunter.
2. Öffne den Joomla-Administrator.
3. Gehe zu **System → Installieren → Erweiterungen**.
4. Lade die ZIP-Datei über **Paketdatei hochladen** hoch.
5. Warte auf die Erfolgsmeldung von Joomla.

Das Paket installiert das Modul **WML Particles** und das System-Plugin **System-WML-Particles**. Das Installationsskript aktiviert das System-Plugin. Beide Erweiterungen können unabhängig voneinander verwendet und konfiguriert werden.

## 2. System-Plugin auf normalen Joomla-Modulen verwenden

Mit dem System-Plugin lässt sich ein Partikelhintergrund hinter dem Inhalt eines vorhandenen Joomla-Moduls anzeigen. Der vorhandene Modulinhalt – beispielsweise Text, Bilder, Links, Buttons oder HTML – muss dafür nicht verändert werden.

### CSS-Klasse eintragen

1. Öffne **Inhalt → Website-Module**.
2. Bearbeite das gewünschte vorhandene Joomla-Modul.
3. Öffne den Reiter **Erweitert**.
4. Trage im Feld **Modulklasse** exakt diese CSS-Klasse ein: `wml-particles`.
5. Speichere das Modul.

Die Klasse wird am jeweiligen Joomla-Modul eingetragen – nicht in Astroid und nicht an der Modulposition. Sie kann bei jedem normalen Joomla-Modul verwendet werden, dessen Hintergrund mit Partikeln ergänzt werden soll.

### Plugin-Einstellungen öffnen

1. Öffne **System → Verwalten → Plugins**.
2. Suche nach **System-WML-Particles**.
3. Öffne das Plugin und passe die Partikeleinstellungen an.
4. Speichere die Einstellungen.

Das Plugin stellt die gemeinsame Konfiguration für die damit markierten Joomla-Module bereit. Die Animation wird hinter dem vorhandenen Modulinhalt dargestellt. Der HTML-Inhalt des Moduls muss nicht kopiert oder umgebaut werden.

### Darstellungsart: Standard oder Winter

Auch im System-Plugin kannst du zwischen **Standard** und **Winter** wählen:

- **Standard:** zeigt animierte Partikel mit Verbindungslinien.
- **Winter:** zeigt fallende Schneeflocken ohne Verbindungslinien.

Im Wintermodus werden die Einstellungen für Linienfarbe, Linien-Deckkraft und Linienstärke ausgeblendet. Beim Wechsel zurück zu Standard bleiben die zuvor gespeicherten Werte erhalten. Partikelanzahl, Farbe, Größe und Geschwindigkeit bleiben verfügbar. Eine Geschwindigkeit von **0** stoppt die Schneeflocken vollständig.

### Hintergrundtyp und Hintergrundfarbe

- **Farbe:** Die im Plugin ausgewählte Hintergrundfarbe wird als Hintergrund der Partikelfläche hinter dem Modulinhalt verwendet.
- **Transparent:** Das Plugin setzt keinen eigenen farbigen Hintergrund; der vorhandene Modul-/Template-Hintergrund bleibt sichtbar.

Für diese Funktion muss keine zusätzliche Hintergrundfarbe in Astroid eingetragen werden. Die Plugin-Integration funktioniert unabhängig von Astroid.

### Mausinteraktion

Die Mausinteraktion wird in den Plugin-Einstellungen festgelegt. Je nach Auswahl können Partikel bei gedrückter linker Maustaste gezogen werden, Verbindungslinien zum Mauszeiger erscheinen oder beide Effekte kombiniert werden. Bei deaktivierter Mausinteraktion reagiert die Animation nicht auf den Mauszeiger.

## 3. Eigenständiges WML Particles Modul verwenden

Das eigenständige Modul **WML Particles** erzeugt selbst einen Partikelhintergrund in einer Joomla-Modulposition. Es wird unabhängig vom System-Plugin verwendet.

### Modul anlegen

1. Öffne **Inhalt → Website-Module**.
2. Klicke auf **Neu**.
3. Wähle den Modultyp **WML Particles**.
4. Vergib einen Titel und wähle eine Modulposition.
5. Konfiguriere die gewünschten Partikel- und Hintergrundoptionen.
6. Lege die Menüzuweisung fest.
7. Setze den Status auf **Veröffentlicht** und speichere.

### Einstellungen des Moduls

### Darstellungsart: Standard oder Winter

In den Moduleinstellungen kannst du zwischen **Standard** und **Winter** wählen:

- **Standard:** zeigt die gewohnte Partikelanimation mit Verbindungslinien.
- **Winter:** zeigt fallende Schneeflocken ohne Verbindungslinien.

Im Wintermodus werden die Einstellungen für Linienfarbe, Linien-Deckkraft und Linienstärke ausgeblendet. Beim Wechsel zurück zu Standard bleiben die zuvor gespeicherten Werte erhalten. Die Partikelanzahl, Farbe, Größe, Geschwindigkeit und mobile Partikelanzahl bleiben nutzbar. Eine Geschwindigkeit von **0** stoppt die Schneeflocken vollständig.


| Einstellung | Bedeutung |
|---|---|
| Partikelanzahl | Anzahl der Partikel. |
| Partikelfarbe | Farbe der einzelnen Partikel. |
| Linienfarbe | Farbe der Verbindungslinien zwischen Partikeln. |
| Linien-Deckkraft | Transparenz der Verbindungslinien. |
| Linienstärke | Stärke der Verbindungslinien in Pixeln. |
| Maximale Partikelgröße | Obergrenze der Partikelgröße. |
| Bewegungsgeschwindigkeit | Geschwindigkeit der Partikelbewegung. |
| Verbindungsabstand | Maximaler Abstand, bei dem Partikel durch Linien verbunden werden. |
| Mindesthöhe | Mindesthöhe des Modulbereichs in Pixeln. |
| Hintergrundtyp | Legt fest, ob der Modulhintergrund eine Farbe, ein Bild oder transparent sein soll. |
| Hintergrundfarbe | Farbe des Modulhintergrunds, abhängig vom gewählten Hintergrundtyp. |
| Hintergrundbild | Bildauswahl aus dem Joomla-Verzeichnis `images`. |
| Bildgröße und Bildposition | Bestimmen die Darstellung und Position des Hintergrundbildes. |
| Mausinteraktion | Partikel ziehen, Grab-Linien, beide Effekte oder keine Mausinteraktion. |
| Beim Klicken Partikel hinzufügen | Fügt bei einem Klick zusätzliche Partikel hinzu, wenn aktiviert. |
| Ebene | Bestimmt die Canvas-Ebene innerhalb des Moduls. |
| Partikelanzahl auf Mobilgeräten | Separate Partikelanzahl für schmale/mobile Ansichten. |
| Bewegung reduzieren | Ermöglicht die Berücksichtigung der Betriebssystem-/Browser-Einstellung für reduzierte Bewegung. |

Die verfügbaren Optionen und ihre Bezeichnungen werden in den Modulparametern angezeigt.

## 4. Modul und Plugin unabhängig verwenden

Die beiden Erweiterungen erfüllen unterschiedliche Aufgaben:

| Anwendungsfall | Erweiterung |
|---|---|
| Partikelhintergrund in einem vorhandenen normalen Joomla-Modul | System-WML-Particles Plugin mit Modulklasse `wml-particles` |
| Eigenständiges Partikelmodul in einer Joomla-Modulposition | WML Particles Modul |
| Plugin-Hintergrundfarbe für ein vorhandenes Modul | System-WML-Particles Plugin |
| Eigenes Hintergrundbild und eigene Partikeleinstellungen eines Partikelmoduls | WML Particles Modul |

Beide Erweiterungen können auf derselben Website gleichzeitig verwendet werden. Achte darauf, nicht versehentlich mehrere Partikelhintergründe übereinander in derselben sichtbaren Fläche zu platzieren.

## 5. Fehlerbehebung

**Im normalen Joomla-Modul erscheinen keine Partikel.**
- Prüfe, ob das Plugin **System-WML-Particles** aktiviert ist.
- Prüfe, ob im Feld **Erweitert → Modulklasse** exakt `wml-particles` eingetragen ist.
- Prüfe, ob das Modul veröffentlicht ist und auf der aktuellen Seite angezeigt wird.
- Prüfe die Partikel- und Linienfarben sowie die Plugin-Einstellungen.
- Leere gegebenenfalls den Joomla-, Template- oder Browser-Cache.

**Die Plugin-Hintergrundfarbe erscheint nicht.**
- Prüfe, ob im Plugin als Hintergrundtyp **Farbe** ausgewählt ist.
- Prüfe, ob eine gewünschte Farbe eingestellt und gespeichert wurde.
- Bei **Transparent** wird absichtlich keine Plugin-Hintergrundfarbe gesetzt.

**Die Animation reagiert nicht auf die Maus.**
- Prüfe die Einstellung **Mausinteraktion** im System-Plugin.
- Stelle sicher, dass eine Interaktionsart aktiviert ist. Für das Ziehen von Partikeln muss die linke Maustaste gedrückt gehalten werden.

**Das eigenständige Modul zeigt keine Partikel.**
- Prüfe, ob das Modul veröffentlicht ist.
- Prüfe die Menüzuweisung und die gewählte Modulposition.
- Prüfe die Partikel- und Linienfarben, die Mindesthöhe und die Hintergrundoptionen.

**Änderungen werden nicht angezeigt.**
- Speichere die Modul- oder Plugin-Einstellungen.
- Leere gegebenenfalls den Joomla-, Template- oder Browser-Cache und lade die Seite erneut.

## 6. Deinstallation

Wenn WML Particles nicht mehr benötigt wird:

1. Erstelle vorsichtshalber eine aktuelle Datensicherung.
2. Öffne **System → Verwalten → Erweiterungen**.
3. Suche das Paket **WML Particles**.
4. Wähle den Paketeintrag aus und nutze **Deinstallieren**.
5. Prüfe anschließend, ob Modul und Plugin ebenfalls entfernt wurden.

Wenn nur das System-Plugin deinstalliert wird, bleibt das eigenständige WML Particles Modul installiert. Wird nur das Modul deinstalliert, bleibt das System-Plugin installiert. Bei der Paket-Deinstallation sollte anschließend geprüft werden, ob beide Paketbestandteile entfernt wurden.

## 7. Versionshinweis

Diese Anleitung bezieht sich auf **WML Particles 1.1.2**. Die sichtbaren Bezeichnungen in Joomla lauten:

- **System-WML-Particles** – System-Plugin
- **WML Particles** – Joomla-Modul
- **WML Particles** – Paket

Die für die Plugin-Integration vorgesehene CSS-Klasse lautet einheitlich **`wml-particles`**. Beide Erweiterungen bieten die Darstellungsarten **Standard** und **Winter**.

---

**Entwickelt von WM-Loose – Webdesign & Medien**  
https://www.wm-loose.de

---

# English

# WML Particles 1.1.2 – User Guide

This guide describes the **WML Particles 1.1.2** Joomla package. It contains two independently usable extensions:

- **WML Particles** – a standalone Joomla module with its own particle and background options.
- **System-WML-Particles** – a system plugin that enables the particle animation on regular Joomla modules when the CSS class `wml-particles` is added to them.

**Important:** For the plugin feature, add the class directly to the individual Joomla module. You do not need to add it to Astroid sections or Astroid module positions. Astroid is not required.

## 1. Installation

1. Download **WML-Particles-1.1.2.zip** from [GitHub Releases](https://github.com/WM-Loose/WML-Particles/releases).
2. Sign in to the Joomla administrator.
3. Open **System → Install → Extensions**.
4. Upload the ZIP file using **Upload Package File**.
5. Wait for Joomla to confirm successful installation.

The package installs the **WML Particles** module and the **System-WML-Particles** system plugin. The installation script enables the system plugin. Both extensions can be used and configured independently.

## 2. Using the system plugin on regular Joomla modules

The system plugin adds a particle background behind the content of an existing Joomla module. You do not need to change the module's existing content, such as text, images, links, buttons or HTML.

### Add the CSS class

1. Open **Content → Site Modules**.
2. Edit the existing Joomla module you want to enhance.
3. Open the **Advanced** tab.
4. Enter this exact CSS class in the **Module Class** field: `wml-particles`.
5. Save the module.

Add the class to the individual Joomla module – not to Astroid and not to the module position. It can be used on regular Joomla modules whose background should be enhanced with particles.

### Open the plugin settings

1. Open **System → Manage → Plugins**.
2. Search for **System-WML-Particles**.
3. Open the plugin and adjust the particle settings.
4. Save the settings.

The plugin provides the shared configuration for regular Joomla modules carrying the class. The animation is rendered behind the existing module content. There is no need to copy or rebuild the module's HTML.

### Display mode: Standard or Winter

The system plugin also lets you choose between **Standard** and **Winter**:

- **Standard:** displays animated particles with connecting lines.
- **Winter:** displays falling snowflakes without connecting lines.

In Winter mode, line color, line opacity and line width settings are hidden. Their previously saved values are retained when switching back to Standard. Particle count, color, size and speed remain available. A speed value of **0** stops the snowflakes completely.

### Background type and background color

- **Color:** The background color selected in the plugin is used behind the module content in the particle area.
- **Transparent:** The plugin does not apply its own solid background; the existing module/template background remains visible.

You do not need to set an additional background color in Astroid. The plugin integration works independently of Astroid.

### Mouse interaction

Mouse interaction is configured in the plugin settings. Depending on the selected option, particles can be dragged while holding the left mouse button, lines can be drawn to the pointer, or both effects can be combined. If mouse interaction is disabled, the animation does not respond to the pointer.

## 3. Using the standalone WML Particles module

The standalone **WML Particles** module creates its own particle background in a Joomla module position. It is used independently of the system plugin.

### Create the module

1. Open **Content → Site Modules**.
2. Click **New**.
3. Select the **WML Particles** module type.
4. Enter a title and select a module position.
5. Configure the desired particle and background options.
6. Set the menu assignment.
7. Set the status to **Published** and save.

### Module settings

### Display mode: Standard or Winter

The module settings let you choose between **Standard** and **Winter**:

- **Standard:** displays the familiar particle animation with connecting lines.
- **Winter:** displays falling snowflakes without connecting lines.

In Winter mode, line color, line opacity and line width settings are hidden. Their previously saved values are retained when switching back to Standard. Particle count, color, size, speed and mobile particle count remain available. A speed value of **0** stops the snowflakes completely.


| Setting | Description |
|---|---|
| Particle count | Number of particles. |
| Particle color | Color of individual particles. |
| Line color | Color of the lines connecting particles. |
| Line opacity | Opacity of connecting lines. |
| Line width | Width of connecting lines in pixels. |
| Maximum particle size | Upper limit for particle size. |
| Movement speed | Particle movement speed. |
| Link distance | Maximum distance at which particles are connected. |
| Minimum height | Minimum height of the module area in pixels. |
| Background type | Choose a color, an image, or a transparent module background. |
| Background color | Module background color, depending on the selected background type. |
| Background image | Select an image from Joomla's `images` directory. |
| Image size and position | Control the display and position of the background image. |
| Mouse interaction | Drag particles, Grab lines, both effects, or no mouse interaction. |
| Add particles on click | Adds extra particles when clicked, if enabled. |
| Layer | Determines the canvas layer within the module. |
| Particle count on mobile devices | Separate particle count for narrow/mobile views. |
| Reduced motion | Allows the operating system/browser reduced-motion preference to be respected. |

The available options and their labels are shown in the module parameters.

## 4. Using the module and plugin independently

The two extensions serve different purposes:

| Use case | Extension |
|---|---|
| Particle background on an existing regular Joomla module | System-WML-Particles plugin with the module class `wml-particles` |
| Standalone particle module in a Joomla module position | WML Particles module |
| Plugin background color for an existing module | System-WML-Particles plugin |
| Custom background image and individual particle settings for a particle module | WML Particles module |

Both extensions can be used on the same website at the same time. Avoid unintentionally placing multiple particle backgrounds on top of each other in the same visible area.

## 5. Troubleshooting

**No particles appear on the regular Joomla module.**
- Check that **System-WML-Particles** is enabled.
- Check that the exact class `wml-particles` is entered in **Advanced → Module Class**.
- Check that the module is published and displayed on the current page.
- Check the particle and line colors and the plugin settings.
- If necessary, clear the Joomla, template or browser cache.

**The plugin background color does not appear.**
- Check that **Color** is selected as the background type in the plugin.
- Check that the desired color has been selected and saved.
- With **Transparent**, no plugin background color is intentionally applied.

**The animation does not respond to the mouse.**
- Check the **Mouse interaction** setting in the system plugin.
- Make sure an interaction mode is enabled. To drag particles, hold down the left mouse button.

**The standalone module does not show particles.**
- Check that the module is published.
- Check the menu assignment and selected module position.
- Check the particle and line colors, minimum height and background options.

**Changes are not visible.**
- Save the module or plugin settings.
- If necessary, clear the Joomla, template or browser cache and reload the page.

## 6. Uninstallation

If WML Particles is no longer required:

1. Create a current backup as a precaution.
2. Open **System → Manage → Extensions**.
3. Search for the **WML Particles** package.
4. Select the package entry and choose **Uninstall**.
5. Check whether the module and plugin have also been removed.

If only the system plugin is uninstalled, the standalone WML Particles module remains installed. If only the module is uninstalled, the system plugin remains installed. After uninstalling the package, verify that both package components have been removed.

## 7. Version information

This guide applies to **WML Particles 1.1.2**. The visible Joomla extension names are:

- **System-WML-Particles** – system plugin
- **WML Particles** – Joomla module
- **WML Particles** – package

The CSS class for plugin integration is consistently **`wml-particles`**. Both extensions provide **Standard** and **Winter** display modes.

---

**Developed by WM-Loose – Webdesign & Medien**  
https://www.wm-loose.de
