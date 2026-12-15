# Changelog – WML Particles

## 2.0.1 – Security update and stability

- **Fixed an XSS vulnerability:** The system plugin no longer rewrites existing page HTML with regular expressions or modifies existing attributes or elements. Text such as `class='wml-particles'` inside another attribute can therefore no longer inject executable HTML elements.
- Plugin configuration is emitted as JSON using the protection flags `JSON_HEX_TAG`, `JSON_HEX_AMP`, `JSON_HEX_APOS`, and `JSON_HEX_QUOT`.
- Particle containers are initialized exclusively through DOM methods; existing HTML is not inserted through `innerHTML` or `insertAdjacentHTML`.
- Containers already initialized by the standalone module are skipped.
- The system plugin initializes no more than 30 particle containers per page.
- The installer script uses `Joomla\Filesystem\Folder` and catches errors when deleting its own media directories.
- Installation archives have been rebuilt from the corrected source code.

## 2.0.0 – Final

- Bundled the standalone WML Particles module and system plugin in one installer package.
- Supports Joomla 5 and Joomla 6; PHP 8.1 or later.
- System plugin supports regular Joomla modules as well as Astroid sections and module positions through the `wml-particles` CSS class.
- Standard particle and winter display modes with central plugin settings.
- Particle animation is visible above existing images and background surfaces.
- Content, links and controls remain visible and usable.
- Particle engine and assets are served locally; no external CDN is required.
- Package installer script enables the system plugin during installation.
- Clean uninstallation removes the two WML Particles-owned media directories.
- German and English documentation.
