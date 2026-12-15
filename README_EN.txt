WML Particles 2.0.0

The Joomla package contains two independently usable extensions:
- WML Particles: standalone Joomla module with individual particle and background settings.
- System-WML-Particles: enables particle backgrounds on regular Joomla modules through the CSS class wml-particles in Advanced → Module Class.

All functionality and behavior from version 1.1.2 have been preserved unchanged. The version number has been updated to 2.0.0.

Display mode:
Both the module and plugin offer Standard and Winter:
- Standard: particles with connecting lines.
- Winter: falling snowflakes without connecting lines.

Existing settings for count (including mobile count), size, speed, color, background and reduced-motion handling are retained. In Winter mode, line color, line width and link distance are not used. When a mouse interaction mode is enabled, holding the left mouse button gently swirls nearby snowflakes.

Changes in version 2.0.0:
- Preserved all functionality and behavior from version 1.1.2 unchanged.
- Improved uninstall cleanup: after package uninstall, the installer script removes only the two WML Particles media directories `media/plg_system_wmparticlessection` and `media/mod_wmparticles`.
- No other Joomla files, media directories or extensions are removed.
- Installer continues to require Joomla 5.0.0 and PHP 8.1.0.

Install via Joomla → System → Install → Extensions → WML-Particles-2.0.0.zip.

Create a full backup before installation. Test the uninstall process on a staging site first.

Developed by WM-Loose – Webdesign & Medien
https://www.wm-loose.de
