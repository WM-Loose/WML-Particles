# Changelog – WML Particles

## Version 1.1.2

### Improvements and fixes
- The system plugin processes HTML responses only.
- The original page output is preserved if PCRE fails.
- HTML comments and the contents of `script`, `style`, `textarea` and `title` elements are left unchanged.
- Plugin CSS and JavaScript are loaded only when matching Joomla modules are found.
- Cache busting for plugin assets via the Joomla media version is retained.
- The module validates interaction values against the allowed options.
- Joomla Media metadata is cleaned from the background image path.
- Duplicate escaping of the module class has been removed.
- Copyright attribution corrected to WM-Loose.
- Installer minimum requirements: Joomla 5.0.0 and PHP 8.1.0.

### Preserved
- Standalone WML Particles module.
- System plugin for regular Joomla modules using the `wml-particles` CSS class.
- Standard and Winter display modes.
- Existing particle, background, mobile and interaction settings.
