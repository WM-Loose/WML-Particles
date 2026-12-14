# WML-Particles – Bedienungsanleitung

Diese Anleitung beschreibt die Installation und Verwendung des gemeinsamen Joomla-Pakets mit dem **WM Particles Modul** und dem **WM Particles Section Plugin**.

- Das Modul erzeugt einen Partikel-Hintergrund in einer Joomla-Modulposition.
- Das System-Plugin erzeugt einen Partikel-Hintergrund in einer Astroid-Section.
- Beide Erweiterungen werden gemeinsam installiert, aber getrennt konfiguriert.

## 1. Installation

1. Lade die aktuelle ZIP-Datei im Bereich [Releases](https://github.com/WM-Loose/WML-Particles/releases) herunter. Für Version 1.0.0 lautet der Dateiname `pkg_wmparticles_1.0.0.zip`.
2. Öffne den Joomla-Administrator.
3. Gehe zu **System → Installieren → Erweiterungen**.
4. Wähle im Bereich **Paketdatei hochladen** die heruntergeladene ZIP-Datei aus oder ziehe sie in den Upload-Bereich.
5. Warte, bis Joomla die erfolgreiche Installation meldet.

Das Paket installiert das Modul und das System-Plugin. Das Installationsskript aktiviert das System-Plugin automatisch. Die beiden Erweiterungen behalten ihre eigenen Einstellungsbereiche.

Weitere Informationen zum Joomla-Installationsablauf: [Joomla-Benutzerhandbuch – Erweiterung installieren](https://guide.joomla.org/de/admin-seiten-referenzen/erweiterungen-de-de/erweiterungen-installieren).

## 2. WM Particles Modul verwenden

Das Modul eignet sich für Partikel-Hintergründe in regulären Joomla-Modulpositionen, beispielsweise in einem Header-, Hero- oder Inhaltsbereich.

### Modul anlegen

1. Öffne **Inhalt → Website-Module**.
2. Klicke auf **Neu**.
3. Wähle den Modultyp **WM Particles**.
4. Vergib einen Titel und wähle eine passende Modulposition.
5. Stelle die gewünschten Partikeloptionen ein.
6. Lege die Menüzuweisung fest, damit das Modul auf den gewünschten Seiten angezeigt wird.
7. Setze den Status auf **Veröffentlicht** und speichere.

Die genaue Bezeichnung einzelner Menüpunkte kann je nach Joomla-Version und Administrator-Menü leicht abweichen.

### Einstellungen des Moduls

| Einstellung | Bedeutung |
|---|---|
| Partikelanzahl | Anzahl der Partikel. Voreinstellung: 65; zulässiger Bereich: 10–180. |
| Partikelfarbe | Farbe der einzelnen Partikel. |
| Linienfarbe | Farbe der Verbindungslinien zwischen Partikeln. |
| Linien-Deckkraft | Transparenz der Verbindungslinien von 0 bis 1. |
| Linienstärke | Stärke der Verbindungslinien in Pixeln. |
| Maximale Partikelgröße | Obergrenze der Partikelgröße. |
| Bewegungsgeschwindigkeit | Geschwindigkeit der Partikelbewegung. Der Wert 0 stoppt die Bewegung. |
| Verbindungsabstand | Maximaler Abstand, bei dem Partikel durch Linien verbunden werden. |
| Mindesthöhe | Mindesthöhe des Modulbereichs in Pixeln. |
| Hintergrundtyp | Legt fest, ob der Modulhintergrund eine Farbe, ein Bild oder transparent sein soll. |
| Hintergrundfarbe | Bei Hintergrundtyp „Farbe“: dunkler Hintergrund, weißer Hintergrund oder eigene Farbe. |
| Eigene Hintergrundfarbe | Frei wählbare Farbe, wenn „Eigene Farbe“ ausgewählt ist. |
| Hintergrundbild | Bildauswahl aus dem Joomla-Verzeichnis `images`. Wird nur beim Hintergrundtyp „Bild aus dem Images-Ordner“ angezeigt. |
| Bildgröße | `Cover` füllt die Fläche; `Contain` zeigt das ganze Bild; `Auto` verwendet die Originalgröße. |
| Bildposition | Positioniert das Hintergrundbild, z. B. mittig, oben, unten, links oder rechts. |
| Mausinteraktion | `Ziehen`: Partikel mit gedrückter Maustaste bewegen. `Grab`: Verbindungslinien zum Mauszeiger anzeigen. `Beides`: beide Effekte. `Keine`: Mausinteraktion ausschalten. |
| Beim Klicken Partikel hinzufügen | Fügt bei einem Klick zusätzliche Partikel hinzu, wenn aktiviert. |
| Ebene | `Im Modul`: Canvas liegt über dem Modulhintergrund. `Hinter Modulinhalt`: Canvas wird hinter dem Modulinhalt angeordnet. Das Verhalten hängt auch vom umgebenden Layout und dessen CSS ab. |
| Partikelanzahl auf Mobilgeräten | Separate Partikelanzahl für schmale/mobile Ansichten. Voreinstellung: 30. |
| Animation bei „Bewegung reduzieren“ deaktivieren | Berücksichtigt die entsprechende Betriebssystem-/Browser-Einstellung, wenn aktiviert. |
| Zusätzliche CSS-Klasse | Optionaler eigener CSS-Klassenname für das Modul. |

### Hinweise zur Gestaltung

- Wähle eine Partikelfarbe und Linienfarbe, die sich deutlich genug vom Hintergrund abheben.
- Eine höhere Partikelanzahl und ein größerer Verbindungsabstand können die Darstellung dichter machen.
- Für mobile Ansichten ist eine geringere Partikelanzahl oft sinnvoll.
- Bei einem eigenen Hintergrundbild sollte der Kontrast geprüft werden, damit Partikel und Linien sichtbar bleiben.
- Die Mindesthöhe bestimmt die Untergrenze des Modulbereichs. Die tatsächliche Darstellung wird zusätzlich durch Modulposition und Template-Layout beeinflusst.

## 3. WM Particles Section Plugin mit Astroid verwenden

Das System-Plugin ist für Sections des **Astroid Template Frameworks** vorgesehen. Es kann einen Partikel-Hintergrund in einer ausgewählten Section darstellen, ohne Astroid-Core-Dateien zu verändern.

### Partikel-Hintergrund einer Section zuweisen

1. Öffne das Astroid-Template-Layout.
2. Bearbeite die gewünschte Section.
3. Suche das Feld für die benutzerdefinierte CSS-Klasse.
4. Trage exakt diese Klasse ein: `wm-particles`
5. Speichere das Template-Layout.

Das Plugin erkennt die CSS-Klasse und fügt den Partikel-Hintergrund in dieser Section ein.

### Plugin-Einstellungen öffnen

1. Öffne im Joomla-Administrator **System → Plugins** bzw. **System → Verwalten → Plugins**.
2. Suche nach **System – WM Particles Section**.
3. Öffne das Plugin und passe die Partikeleinstellungen an.
4. Speichere die Einstellungen.

Das Plugin wird durch die Paketinstallation automatisch aktiviert. Falls es deaktiviert wurde, muss es in der Plugin-Verwaltung wieder aktiviert werden.

### Einstellungen des Section-Plugins

| Einstellung | Bedeutung |
|---|---|
| Partikelanzahl | Anzahl der Partikel. Voreinstellung: 65; zulässiger Bereich: 10–180. |
| Partikelfarbe | Farbe der Partikel. |
| Linienfarbe | Farbe der Verbindungslinien. |
| Linien-Deckkraft | Transparenz der Verbindungslinien von 0 bis 1. |
| Linienstärke | Stärke der Verbindungslinien in Pixeln. |
| Maximale Partikelgröße | Obergrenze der Partikelgröße. |
| Bewegungsgeschwindigkeit | Geschwindigkeit der Partikelbewegung. |
| Verbindungsabstand | Maximaler Abstand, bei dem Partikel verbunden werden. |
| Hintergrundtyp | Transparenter Hintergrund oder farbiger Hintergrund. |
| Hintergrundfarbe | Bei Auswahl „Farbe“: dunkel, weiß oder eigene Farbe. |
| Mausinteraktion | Partikel ziehen, Grab-Linien, beide Effekte oder keine Mausinteraktion. Beim Ziehen ist die Interaktion auf den Section-Hintergrund beschränkt. |
| Beim Klicken Partikel hinzufügen | Fügt bei aktiviertem Wert zusätzliche Partikel hinzu. |
| Partikelanzahl auf Mobilgeräten | Separate Partikelanzahl für mobile Ansichten. Voreinstellung: 30. |
| Animation bei „Bewegung reduzieren“ deaktivieren | Berücksichtigt die entsprechende Betriebssystem-/Browser-Einstellung, wenn aktiviert. |

**Hintergrundbilder:** Das Plugin bietet keine eigene Bildauswahl. Ein Hintergrundbild für die Section wird weiterhin in den Astroid-Section-Einstellungen festgelegt. Der Partikel-Hintergrund kann transparent bleiben, sodass der Astroid-Hintergrund sichtbar ist.

Das Canvas liegt hinter dem Inhalt der Section. Links und Formularfelder sollen weiterhin bedienbar bleiben.

## 4. Modul oder Section-Plugin – was soll ich verwenden?

| Anwendungsfall | Geeignete Erweiterung |
|---|---|
| Partikel in einer Joomla-Modulposition | WM Particles Modul |
| Partikel direkt in einer Astroid-Section | WM Particles Section Plugin |
| Hintergrundbild direkt im Partikel-Modul auswählen | WM Particles Modul |
| Astroid-Section-Hintergrundbild weiter über Astroid verwalten | WM Particles Section Plugin |

Beide Erweiterungen können auf derselben Website verwendet werden. Achte darauf, nicht versehentlich mehrere Partikel-Hintergründe übereinander in derselben sichtbaren Fläche zu platzieren.

## 5. Fehlerbehebung

**Ich sehe keine Partikel im Modul.**
- Prüfe, ob das Modul veröffentlicht ist.
- Prüfe die Menüzuweisung und die gewählte Modulposition.
- Prüfe, ob die Partikel- und Linienfarben auf dem Hintergrund sichtbar sind.
- Prüfe, ob die Mindesthöhe und die umgebenden Layout-Einstellungen ausreichend Platz lassen.

**Ich sehe keine Partikel in der Astroid-Section.**
- Prüfe, ob das Plugin **System – WM Particles Section** aktiviert ist.
- Prüfe, ob in der gewünschten Section exakt die CSS-Klasse `wm-particles` eingetragen ist.
- Speichere das Astroid-Layout und lade die Seite neu.
- Prüfe, ob die Section eine sichtbare Höhe besitzt und ob die Partikelfarben erkennbar sind.

**Die Darstellung sieht auf Mobilgeräten anders aus.**
- Das Modul und das Plugin besitzen eine eigene Einstellung für die Partikelanzahl auf Mobilgeräten.
- Prüfe außerdem die responsive Darstellung der Modulposition bzw. Astroid-Section.

**Änderungen werden nicht angezeigt.**
- Speichere die Modul- oder Plugin-Einstellungen.
- Leere gegebenenfalls den Joomla-, Template- oder Browser-Cache und lade die Seite erneut.

## 6. Deinstallation

Wenn WML-Particles nicht mehr benötigt wird:

1. Erstelle vorsichtshalber eine aktuelle Datensicherung.
2. Öffne **System → Verwalten → Erweiterungen**.
3. Suche das Paket **WM Particles**.
4. Wähle das Paket aus und nutze **Deinstallieren**.
5. Prüfe anschließend in der Erweiterungsverwaltung, ob Modul und Plugin ebenfalls entfernt wurden.

Die Deinstallation entfernt die Erweiterungen. Vorhandene Modul- oder Template-Konfigurationen sollten anschließend kontrolliert werden.

## 7. Versionshinweis

Diese Anleitung bezieht sich auf WML-Particles Paketversion **1.0.0** mit:

- WM Particles Modul **1.0.0**
- WM Particles Section Plugin **0.2.5**

Die Bezeichnungen und Einstellmöglichkeiten in späteren Versionen können sich ändern.

---

**Entwickelt von WM-Loose – Webdesign & Medien**  
https://www.wm-loose.de

---

# English

# WML-Particles – User Guide

This guide explains how to install and use the combined Joomla package containing the **WM Particles Module** and the **WM Particles Section Plugin**.

- The module creates a particle background in a Joomla module position.
- The system plugin creates a particle background in an Astroid section.
- Both extensions are installed together but configured separately.

## 1. Installation

1. Download the latest ZIP file from the [Releases](https://github.com/WM-Loose/WML-Particles/releases) page. For version 1.0.0, the file is named `pkg_wmparticles_1.0.0.zip`.
2. Sign in to the Joomla administrator.
3. Open **System → Install → Extensions**.
4. In **Upload Package File**, select the downloaded ZIP file or drag it into the upload area.
5. Wait for Joomla to report that the installation was successful.

The package installs the module and the system plugin. The package installation script enables the system plugin automatically. The two extensions retain their own settings screens.

For Joomla's general installation procedure, see the [Joomla User Guide – Installing an Extension](https://guide.joomla.org/user-guide/extensions/extensions-installing-an-extension).

## 2. Using the WM Particles Module

Use the module to add particle backgrounds to regular Joomla module positions, for example in a header, hero area or content section.

### Create the module

1. Open **Content → Site Modules**.
2. Click **New**.
3. Select the **WM Particles** module type.
4. Enter a title and select a suitable module position.
5. Configure the particle options.
6. Set the menu assignment to determine which pages display the module.
7. Set the status to **Published** and save.

Exact menu labels may vary slightly depending on the Joomla version and administrator menu.

### Module settings

| Setting | Description |
|---|---|
| Particle count | Number of particles. Default: 65; allowed range: 10–180. |
| Particle color | Color of individual particles. |
| Line color | Color of the lines connecting particles. |
| Line opacity | Opacity of connecting lines, from 0 to 1. |
| Line width | Width of connecting lines in pixels. |
| Maximum particle size | Upper limit for particle size. |
| Movement speed | Particle movement speed. A value of 0 stops movement. |
| Link distance | Maximum distance at which particles are connected. |
| Minimum height | Minimum height of the module area in pixels. |
| Background type | Choose a color, an image, or a transparent module background. |
| Background color | For the color background type: dark, white, or custom color. |
| Custom background color | Select a custom color when the custom option is chosen. |
| Background image | Select an image from Joomla's `images` directory. Only shown for the image background type. |
| Image size | `Cover` fills the area; `Contain` shows the entire image; `Auto` uses the original size. |
| Image position | Positions the background image, for example center, top, bottom, left or right. |
| Mouse interaction | `Drag`: move particles while holding the mouse button. `Grab`: draw lines to the pointer. `Both`: enable both effects. `None`: disable mouse interaction. |
| Add particles on click | Adds extra particles when clicked, if enabled. |
| Layer | `Inside module`: canvas is placed above the module background. `Behind module content`: canvas is placed behind the module content. The final result also depends on the surrounding layout and its CSS. |
| Particle count on mobile devices | Separate particle count for narrow/mobile views. Default: 30. |
| Disable animation when reduced motion is enabled | Respects the operating system/browser reduced-motion preference when enabled. |
| Additional CSS class | Optional custom CSS class for the module. |

### Design tips

- Choose particle and line colors that are sufficiently visible against the background.
- A higher particle count and a larger link distance can create a denser appearance.
- A lower particle count is often useful on mobile devices.
- Check contrast when using a custom background image.
- The minimum height sets the lower limit of the module area. The actual appearance is also affected by the module position and template layout.

## 3. Using the WM Particles Section Plugin with Astroid

The system plugin is intended for sections in the **Astroid Template Framework**. It adds a particle background to a selected section without modifying Astroid core files.

### Assign a particle background to a section

1. Open the Astroid template layout.
2. Edit the desired section.
3. Find the custom CSS class field.
4. Enter this exact class: `wm-particles`.
5. Save the template layout.

The plugin detects the CSS class and adds the particle background to that section.

### Open the plugin settings

1. In the Joomla administrator, open **System → Plugins** or **System → Manage → Plugins**.
2. Search for **System – WM Particles Section**.
3. Open the plugin and adjust the particle settings.
4. Save the settings.

The plugin is enabled automatically by the package installation. If it has been disabled, enable it again in the Plugin Manager.

### Section plugin settings

| Setting | Description |
|---|---|
| Particle count | Number of particles. Default: 65; allowed range: 10–180. |
| Particle color | Color of the particles. |
| Line color | Color of connecting lines. |
| Line opacity | Opacity of connecting lines, from 0 to 1. |
| Line width | Width of connecting lines in pixels. |
| Maximum particle size | Upper limit for particle size. |
| Movement speed | Particle movement speed. |
| Link distance | Maximum distance at which particles are connected. |
| Background type | Transparent or colored background. |
| Background color | When color is selected: dark, white or custom color. |
| Mouse interaction | Drag particles, Grab lines, both effects, or no mouse interaction. Dragging is limited to the section background. |
| Add particles on click | Adds extra particles when enabled and clicked. |
| Particle count on mobile devices | Separate particle count for mobile views. Default: 30. |
| Disable animation when reduced motion is enabled | Respects the operating system/browser reduced-motion preference when enabled. |

**Background images:** The plugin does not provide its own image selector. A section background image is still configured in the Astroid section settings. The particle background can remain transparent so that the Astroid background remains visible.

The canvas is placed behind the section content. Links and form controls should remain interactive.

## 4. Module or Section Plugin – Which Should I Use?

| Use case | Extension |
|---|---|
| Particles in a Joomla module position | WM Particles Module |
| Particles directly in an Astroid section | WM Particles Section Plugin |
| Select a background image in the particle module | WM Particles Module |
| Continue managing an Astroid section background image in Astroid | WM Particles Section Plugin |

Both extensions can be used on the same website. Avoid placing multiple particle backgrounds on top of each other in the same visible area unintentionally.

## 5. Troubleshooting

**No particles are visible in the module.**
- Check that the module is published.
- Check the menu assignment and selected module position.
- Check that particle and line colors are visible against the background.
- Check that the minimum height and surrounding layout provide enough space.

**No particles are visible in the Astroid section.**
- Check that **System – WM Particles Section** is enabled.
- Check that the exact CSS class `wm-particles` is assigned to the desired section.
- Save the Astroid layout and reload the page.
- Check that the section has visible height and that the particle colors can be seen.

**The display looks different on mobile devices.**
- The module and plugin each have a separate particle count setting for mobile devices.
- Also check the responsive layout of the module position or Astroid section.

**Changes are not visible.**
- Save the module or plugin settings.
- If necessary, clear the Joomla, template or browser cache and reload the page.

## 6. Uninstallation

If WML-Particles is no longer required:

1. Create a current backup as a precaution.
2. Open **System → Manage → Extensions**.
3. Search for the **WM Particles** package.
4. Select the package and choose **Uninstall**.
5. Check the Extensions Manager to confirm that the module and plugin have also been removed.

After uninstallation, review any existing module or template configuration.

## 7. Version information

This guide applies to WML-Particles package version **1.0.0**, containing:

- WM Particles Module **1.0.0**
- WM Particles Section Plugin **0.2.5**

Labels and available settings may change in later versions.

---

**Developed by WM-Loose – Webdesign & Medien**  
https://www.wm-loose.de
