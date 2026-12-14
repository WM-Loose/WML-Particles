WML Particles 1.0 – Joomla Extension

WML Particles provides an interactive particle background for Joomla 5 and Joomla 6. The installation package contains two independently usable extensions:

1. **WML Particles (mod_wmparticles):** Standalone Joomla module for module positions. Its settings are configured directly in the module.
2. **System-WML-Particles (plg_system_wmparticlessection):** Adds the particle animation to regular Joomla modules through a CSS class. Plugin settings are configured centrally in the plugin parameters.

## Unified CSS class

The CSS class for plugin integration is always `wml-particles`.

### Regular Joomla module

1. Open the Joomla module you want to enhance.
2. Open the **Advanced** tab.
3. Enter `wml-particles` in the **Module Class** field.
4. Save the module.

The particle animation is rendered behind the existing module content. The module HTML does not need to be changed. Configure the effect under **System → Plugins → System-WML-Particles**. When the background type is **Color**, the selected plugin background color is displayed behind the module content. With **Transparent**, the background remains transparent.

Astroid is not required. Add the class to the individual regular Joomla module, not to an Astroid module position.

## Standalone WML Particles module

Create and publish the **WML Particles** module like any other Joomla module. Its settings – including background image, minimum height, layer and mouse interaction – are configured directly in the module. It does not require the `wml-particles` CSS class.

## Independence

The system plugin contains its own copy of the full particle engine and required CSS. The plugin integration does not depend on files from the standalone module. The module and plugin can be used independently.

## Mouse interaction

Depending on the selected option, particles can be dragged while holding the left mouse button, connection lines can follow the pointer, or both effects can be enabled together.

## Installation

1. Create a full Joomla backup before installation.
2. Open **System → Install → Extensions** in Joomla.
3. Install `WML-Particles-1.0.zip`.
4. The package installs the Joomla module and the system plugin.
5. For plugin integration, enter `wml-particles` in the **Module Class** field of the desired regular Joomla module.

## License

GNU General Public License version 2 or later (GPL-2.0-or-later).
