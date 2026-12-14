WML Particles 1.1.2 – Test Version

The Joomla package contains two independently usable extensions:
- WML Particles: standalone Joomla module with individual particle and background settings.
- System-WML-Particles: enables particle backgrounds on regular Joomla modules through the CSS class wml-particles in Advanced → Module Class.

Display mode:
Both the module and plugin offer Standard and Winter:
- Standard: particles with connecting lines.
- Winter: falling snowflakes without connecting lines.

Existing settings for count (including mobile count), size, speed, color, background and reduced-motion handling are retained. In Winter mode, line color, line width and link distance are not used. When a mouse interaction mode is enabled, holding the left mouse button gently swirls nearby snowflakes.

Changes in version 1.1.2:
- The system plugin processes HTML responses only.
- If PCRE fails, the original page output is preserved.
- Script, style, textarea and title contents, as well as HTML comments, are excluded from replacement.
- Plugin CSS and JavaScript are loaded only when a matching Joomla module is found.
- The Joomla media version is retained as a cache-busting value for plugin assets.
- The module validates mouse interaction against the allowed values.
- Joomla Media metadata is cleaned before using the background image path.
- The module class is escaped only once.
- Copyright attribution corrected to WM-Loose.
- Installer checks minimum versions: Joomla 5.0.0 and PHP 8.1.0.

Install via Joomla → System → Install → Extensions → WML-Particles-1.1.2.zip.

Please install this version on a staging site first and check Standard mode, Winter mode, mobile display, background color/image, mouse interaction and the plugin integration on regular Joomla modules. Create a full backup before installation.

Developed by WM-Loose – Webdesign & Medien
https://www.wm-loose.de
