# WML Particles 1.1.1

**Interactive particle and snowfall backgrounds for Joomla 5 and Joomla 6**

WML Particles bundles two independently usable Joomla extensions:

- **WML Particles** – standalone Joomla module with its own particle and background options.
- **System-WML-Particles** – system plugin that enables a particle background on regular Joomla modules when the CSS class `wml-particles` is added to the module.

## Display modes

Both extensions offer **Standard** and **Winter** modes.

- **Standard:** animated particles with connecting lines and the existing mouse interactions.
- **Winter:** falling snowflakes without connecting lines. Particle count, color, size, speed, mobile particle count and background options remain available.

In Winter mode, the unused line color, line opacity and line width settings are hidden. Their values are retained when switching back to Standard.

A movement speed of **0** stops the animation completely. Low values from 1 to 10 provide finely graduated, slow movement.

## Using the system plugin on regular Joomla modules

1. Open the desired Joomla module under **Content → Site Modules**.
2. Open the **Advanced** tab.
3. Enter exactly `wml-particles` in the **Module Class** field.
4. Save the module.
5. Configure the display mode and particle settings under **System → Manage → Plugins → System-WML-Particles**.

Add the class directly to the Joomla module – not to Astroid sections or Astroid module positions. Astroid is not required. The existing module content remains unchanged and the particles are rendered behind it.

With background type **Color**, the color selected in the plugin is used. With **Transparent**, the existing module/template background remains visible.

## Standalone module

Create **WML Particles** like a regular Joomla module and assign it to a module position. Configure the display mode, particles, background, minimum height, layer and mouse interaction directly in the module settings. The standalone module does not require the `wml-particles` class.

## Features

- Standard and Winter display modes
- Particle/snowflake count and separate mobile count
- Color, size and movement speed
- Line color, opacity and width in Standard mode
- Background color, transparency and – in the standalone module – background image
- Mouse interaction and click-to-add particles (depending on display mode)
- Respects the reduced-motion preference
- Independent use of the module and plugin

## Installation

1. Create a full Joomla backup.
2. Open **System → Install → Extensions**.
3. Install `WML-Particles-1.1.1.zip`.
4. To use the plugin feature, enter `wml-particles` in **Advanced → Module Class** on the desired regular Joomla module.

## License

GPL-2.0-or-later. Developed by **WM-Loose – Webdesign & Medien**: https://www.wm-loose.de
