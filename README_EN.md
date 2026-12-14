# WML-Particles

**Interactive particle backgrounds for Joomla 5 and Joomla 6**

WML-Particles is a Joomla installation package that combines two complementary extensions:

- **WM Particles Module** — adds an animated particle background to a regular Joomla site module position.
- **WM Particles Section Plugin** — adds an animated particle background to selected sections in the Astroid template framework.

Both extensions are installed together through one Joomla package. They remain separate Joomla extensions and retain their own configuration screens.

The project is developed by **WM-Loose – Webdesign & Medien**.

## What it does

WML-Particles renders animated particles and connecting lines in the browser using the HTML5 Canvas API. The JavaScript and CSS assets are included locally in the extensions; the animation does not depend on an external particle library or CDN.

### 1. WM Particles Module

Use the module when you want a particle background in a regular Joomla module position.

The module provides settings for:

- Particle count, with a separate count for mobile screen widths
- Particle color and connection-line color
- Connection-line opacity and width
- Particle size and movement speed
- Maximum distance between connected particles
- Module background: dark, white, custom color, transparent, or an image selected from Joomla's `images` directory
- Background image sizing and positioning
- Mouse interaction: drag particles, draw lines to the pointer (Grab), combine both, or disable mouse interaction
- Add a small group of particles when clicking
- Canvas layer position within the module
- Respect the operating system's reduced-motion preference
- Additional CSS class

The module's canvas is placed inside the module container. The layer setting affects stacking inside that container; it does not turn the module into a background for arbitrary template sections.

### 2. WM Particles Section Plugin

Use the system plugin to add particles to an Astroid template section without editing Astroid core files.

**How to use it:**

1. Edit the desired section in the Astroid template layout.
2. Add this class to the section's custom CSS class field: `wm-particles`.
3. Save the layout.
4. Configure the particle settings in Joomla under **System → Manage → Plugins → System – WM Particles Section**.

The plugin supports particle and line colors, particle count (including a separate mobile count), size, speed, connection distance, line opacity and width, mouse interaction, click-to-add particles, and reduced-motion handling. Its background can be transparent or use a configured color. Background images remain controlled by the Astroid section's own background settings.

The plugin places the particle canvas behind the section's content. Links and form controls remain interactive.

## Installation

The combined installation package is published in the repository's **Releases** section as `pkg_wmparticles_1.0.0.zip`.

1. Open the [Releases page](https://github.com/WM-Loose/WML-Particles/releases).
2. Download `pkg_wmparticles_1.0.0.zip`.
3. Sign in to the Joomla administrator and open **System → Install → Extensions**.
4. Upload and install the ZIP package.
5. The package installs the WM Particles module and the WM Particles Section system plugin. Its installation script enables the system plugin.

The module can then be created under **Content → Site Modules** and published in a suitable module position. The Astroid section feature is used by adding the `wm-particles` CSS class to a section.

## Compatibility

- Joomla 5 and Joomla 6 (as stated by the component manifests)
- The module can be used in regular Joomla module positions.
- The Section Plugin requires the Astroid template framework.

## Technical notes

- HTML5 Canvas rendering
- Locally bundled JavaScript and CSS
- No external particle library or CDN required
- The module and plugin are independent extensions bundled into one Joomla package
- The Section Plugin does not modify Astroid core files

## Package contents

- `mod_wmparticles` — Joomla site module
- `plg_system_wmparticlessection` — Joomla system plugin
- Joomla package manifest and installation script

## Version 1.0.0

- Combined installation package
- Module version: 1.0.0
- Section Plugin version: 0.2.5

See [CHANGELOG.md](CHANGELOG.md) for the project history and [README.md](README.md) for the German documentation.

## Important

Please create a full backup and test the package on a staging site before installing it on a production website. The package has been assembled and its ZIP/XML structure checked, but it has not yet been verified through a live Joomla installation in this project.

## License

GPL-2.0-or-later. See the license information included with the module and the [GNU General Public License](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html).

---

**Developed by WM-Loose – Webdesign & Medien**  
https://www.wm-loose.de

---

**Deutsche Dokumentation:** [README.md](README.md)
