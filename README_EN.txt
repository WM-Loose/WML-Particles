WML Particles 2.0.0

WML Particles consists of two independently usable Joomla extensions:
- WML Particles: standalone Joomla module with individual particle and background settings.
- System-WML-Particles: enables particle backgrounds on Joomla modules through the `wml-particles` CSS class in Advanced → Module Class.

## What's new in version 2.0.0?

Version 2.0.0 is based on the stable version 1.1.2. All existing module and plugin functionality, settings and behavior remain unchanged.

The only functional change concerns uninstall cleanup:
- During package uninstall, the package installer script additionally removes the two media directories used exclusively by WML Particles:
  - `media/plg_system_wmparticlessection`
  - `media/mod_wmparticles`
- No other Joomla files, media directories or extensions are specifically deleted by this cleanup.
- Joomla itself continues to handle removal of the installed extensions.

## Features
Both the module and plugin offer Standard and Winter modes:
- Standard: particles with connecting lines.
- Winter: falling snowflakes without connecting lines.

Existing settings for count (including mobile count), size, speed, color, background and reduced-motion handling are retained. In Winter mode, line color, line width and link distance are not used. When a mouse interaction mode is enabled, holding the left mouse button gently swirls nearby snowflakes.

## Requirements
- Joomla 5 or Joomla 6
- PHP 8.1 or later

## Installation
Joomla → System → Install → Extensions → `WML-Particles-2.0.0.zip`.

Create a full backup before installation and uninstall. Test the uninstall process on a staging site first.

Developed by WM-Loose – Webdesign & Medien
https://www.wm-loose.de
